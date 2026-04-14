#!/bin/bash

# Script de déploiement automatisé avec redémarrage du worker Messenger
# Usage: ./bin/deploy.sh [branch]

set -e  # Arrêter en cas d'erreur

# Configuration
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BRANCH="${1:-preprod}"  # Par défaut: preprod
LOG_FILE="$APP_DIR/var/log/deploy.log"

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

log() {
    echo -e "${GREEN}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" >> "$LOG_FILE"
}

error() {
    echo -e "${RED}[$(date '+%Y-%m-%d %H:%M:%S')] ERROR: $1${NC}"
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] ERROR: $1" >> "$LOG_FILE"
}

warning() {
    echo -e "${YELLOW}[$(date '+%Y-%m-%d %H:%M:%S')] WARNING: $1${NC}"
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] WARNING: $1" >> "$LOG_FILE"
}

cd "$APP_DIR" || exit 1

log "=========================================="
log "Starting deployment from branch: $BRANCH"
log "=========================================="

# 1. Arrêter le worker Messenger
log "Step 1/7: Stopping Messenger worker..."
if [ -f "$APP_DIR/bin/messenger-worker-stop.sh" ]; then
    bash "$APP_DIR/bin/messenger-worker-stop.sh"
    log "Worker stopped"
else
    warning "messenger-worker-stop.sh not found, skipping..."
fi

# 2. Sauvegarder le commit actuel (pour rollback si besoin)
CURRENT_COMMIT=$(git rev-parse HEAD)
log "Current commit: $CURRENT_COMMIT (saved for potential rollback)"

# 3. Pull du code
log "Step 2/7: Pulling code from $BRANCH..."
git fetch origin
git checkout "$BRANCH"
git pull origin "$BRANCH"
NEW_COMMIT=$(git rev-parse HEAD)
log "Updated to commit: $NEW_COMMIT"

# 4. Install dependencies
log "Step 3/7: Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# 5. Migrations (si nécessaires)
log "Step 4/7: Running database migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --env=prod || {
    error "Migration failed!"
    warning "To rollback: git checkout $CURRENT_COMMIT && composer install"
    exit 1
}

# 6. Clear cache
log "Step 5/7: Clearing cache..."
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod

# 7. Build assets (si npm est disponible et package.json existe)
if [ -f "package.json" ] && command -v npm &> /dev/null; then
    log "Step 6/7: Building assets..."
    npm run build || warning "Asset build failed (non-critical)"
else
    log "Step 6/7: Skipping asset build (npm or package.json not found)"
fi

# 8. Redémarrer le worker
log "Step 7/7: Restarting Messenger worker..."
if [ -f "$APP_DIR/bin/messenger-worker-start.sh" ]; then
    bash "$APP_DIR/bin/messenger-worker-start.sh"
    sleep 2

    # Vérifier que le worker tourne
    if ps aux | grep "messenger:consume" | grep -v grep > /dev/null; then
        log "Worker restarted successfully"
    else
        error "Worker did not start! Check var/log/messenger-worker.log"
        exit 1
    fi
else
    warning "messenger-worker-start.sh not found, skipping..."
fi

log "=========================================="
log "Deployment completed successfully!"
log "From: $CURRENT_COMMIT"
log "To:   $NEW_COMMIT"
log "=========================================="

# Afficher l'état final
echo ""
echo -e "${GREEN}Worker status:${NC}"
ps aux | grep "messenger:consume" | grep -v grep || echo "No worker running"

echo ""
echo -e "${GREEN}Recent worker logs:${NC}"
if [ -f "$APP_DIR/var/log/messenger-worker.log" ]; then
    tail -5 "$APP_DIR/var/log/messenger-worker.log"
fi

echo ""
log "Deployment log saved to: $LOG_FILE"