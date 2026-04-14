#!/bin/bash

# Script de déploiement automatique pour iDrive CRM
# Usage: ./deploy_preprod.sh

set -e  # Arrêter le script en cas d'erreur

# Configuration
PROJECT_PATH="/home/idrive/preprod/crm"
LOG_FILE="/home/idrive/preprod/deploy.log"

# Couleurs pour les messages
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonction pour logger les messages
log_message() {
    echo -e "${BLUE}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1" | tee -a "$LOG_FILE"
}

log_success() {
    echo -e "${GREEN}[$(date '+%Y-%m-%d %H:%M:%S')] SUCCESS:${NC} $1" | tee -a "$LOG_FILE"
}

log_error() {
    echo -e "${RED}[$(date '+%Y-%m-%d %H:%M:%S')] ERROR:${NC} $1" | tee -a "$LOG_FILE"
}

log_warning() {
    echo -e "${YELLOW}[$(date '+%Y-%m-%d %H:%M:%S')] WARNING:${NC} $1" | tee -a "$LOG_FILE"
}

# Fonction pour vérifier si le répertoire existe
check_directory() {
    if [ ! -d "$PROJECT_PATH" ]; then
        log_error "Le répertoire $PROJECT_PATH n'existe pas!"
        exit 1
    fi
}

# Fonction pour sauvegarder la base de données (optionnel)
backup_database() {
    log_message "Sauvegarde de la base de données..."
    # Décommentez et adaptez selon votre configuration
    # mysqldump -u username -p database_name > /home/idrive/preprod/backup_$(date +%Y%m%d_%H%M%S).sql
    log_warning "Sauvegarde de la base de données non configurée - à implémenter selon vos besoins"
}

# Fonction pour arrêter le worker Messenger
stop_messenger_worker() {
    log_message "Arrêt du worker Messenger..."
    cd "$PROJECT_PATH"

    if [ -f "bin/messenger-worker-stop.sh" ]; then
        bash bin/messenger-worker-stop.sh 2>&1 | tee -a "$LOG_FILE"
        log_success "Worker Messenger arrêté"
    else
        log_warning "Script messenger-worker-stop.sh non trouvé - passage en mode manuel"

        # Arrêt manuel via lock file
        if [ -f "var/messenger-worker.lock" ]; then
            WORKER_PID=$(cat var/messenger-worker.lock)
            if ps -p $WORKER_PID > /dev/null 2>&1; then
                kill $WORKER_PID 2>/dev/null || true
                sleep 2
                if ps -p $WORKER_PID > /dev/null 2>&1; then
                    kill -9 $WORKER_PID 2>/dev/null || true
                fi
                rm -f var/messenger-worker.lock
                log_success "Worker arrêté manuellement (PID: $WORKER_PID)"
            else
                rm -f var/messenger-worker.lock
                log_warning "Lock file trouvé mais processus inexistant"
            fi
        else
            log_warning "Aucun worker actif détecté"
        fi
    fi
}

# Fonction pour redémarrer le worker Messenger
start_messenger_worker() {
    log_message "Démarrage du worker Messenger..."
    cd "$PROJECT_PATH"

    if [ -f "bin/messenger-worker-start.sh" ]; then
        bash bin/messenger-worker-start.sh 2>&1 | tee -a "$LOG_FILE"
        sleep 2

        # Vérifier que le worker tourne
        if ps aux | grep "messenger:consume" | grep -v grep > /dev/null; then
            log_success "Worker Messenger démarré avec succès"
        else
            log_error "Le worker Messenger n'a pas démarré correctement"
            log_warning "Vérifiez les logs: var/log/messenger-worker.log"
            # Ne pas arrêter le déploiement pour autant
        fi
    else
        log_warning "Script messenger-worker-start.sh non trouvé"
        log_warning "Le worker sera redémarré automatiquement par le cron dans 1 minute"
    fi
}

# Fonction pour mettre le site en maintenance
enable_maintenance() {
    log_message "Activation du mode maintenance..."
    cd "$PROJECT_PATH"
    if [ -f "public/.maintenance" ]; then
        log_warning "Le mode maintenance est déjà activé"
    else
        echo "Site en maintenance - Déploiement en cours" > public/.maintenance
        log_success "Mode maintenance activé"
    fi
}

# Fonction pour désactiver le mode maintenance
disable_maintenance() {
    log_message "Désactivation du mode maintenance..."
    cd "$PROJECT_PATH"
    if [ -f "public/.maintenance" ]; then
        rm public/.maintenance
        log_success "Mode maintenance désactivé"
    fi
}

# Fonction principale de déploiement
deploy() {
    log_message "=== Début du déploiement ==="

    # Vérification du répertoire
    check_directory

    # Sauvegarde de la base de données
    backup_database

    # NOUVEAU: Arrêt du worker Messenger
    stop_messenger_worker

    # Activation du mode maintenance
    enable_maintenance

    # Changement vers le répertoire du projet
    cd "$PROJECT_PATH"

    # Sauvegarde de l'état actuel
    log_message "Sauvegarde de l'état actuel..."
    git stash push -m "Auto-stash before deployment $(date '+%Y-%m-%d %H:%M:%S')"

    # Récupération des dernières modifications
    log_message "Récupération des dernières modifications depuis Git..."
    git pull origin preprod 2>&1 | tee -a "$LOG_FILE"
    if [ ${PIPESTATUS[0]} -eq 0 ]; then
        log_success "Git pull réussi"
    else
        log_error "Échec du git pull"
        disable_maintenance
        start_messenger_worker  # NOUVEAU: Redémarrer le worker même en cas d'échec
        exit 1
    fi

    # Installation des dépendances PHP
    log_message "Installation des dépendances PHP..."
    if [ -f "composer.phar" ]; then
        php composer.phar install 2>&1 | tee -a "$LOG_FILE"
        if [ ${PIPESTATUS[0]} -eq 0 ]; then
            log_success "Installation des dépendances PHP réussie"
        else
            log_error "Échec de l'installation des dépendances PHP"
            disable_maintenance
            start_messenger_worker  # NOUVEAU: Redémarrer le worker même en cas d'échec
            exit 1
        fi
    else
        log_error "composer.phar non trouvé dans $PROJECT_PATH"
        disable_maintenance
        start_messenger_worker  # NOUVEAU: Redémarrer le worker même en cas d'échec
        exit 1
    fi

    # Mise à jour de la base de données
    log_message "Mise à jour de la base de données..."
    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration 2>&1 | tee -a "$LOG_FILE"

    if [ ${PIPESTATUS[0]} -eq 0 ]; then
        log_success "Mise à jour de la base de données réussie"
    else
        log_error "Échec de la mise à jour de la base de données"
        disable_maintenance
        start_messenger_worker  # NOUVEAU: Redémarrer le worker même en cas d'échec
        exit 1
    fi

    # Nettoyage du cache
    log_message "Nettoyage du cache..."
    php bin/console cache:clear 2>&1 | tee -a "$LOG_FILE"
    if [ ${PIPESTATUS[0]} -eq 0 ]; then
        log_success "Cache nettoyé"
    else
        log_warning "Échec du nettoyage du cache"
    fi

    # NOUVEAU: Redémarrage du worker Messenger
    start_messenger_worker

    # Désactivation du mode maintenance
    disable_maintenance

    # NOUVEAU: Afficher l'état final
    log_message "Vérification finale..."
    if ps aux | grep "messenger:consume" | grep -v grep > /dev/null; then
        WORKER_PID=$(ps aux | grep "messenger:consume" | grep -v grep | awk '{print $2}' | head -1)
        log_success "Worker Messenger actif (PID: $WORKER_PID)"
    else
        log_warning "Aucun worker Messenger détecté - sera démarré par le cron"
    fi

    log_success "=== Déploiement terminé avec succès ==="
}

# Fonction pour afficher l'aide
show_help() {
    echo "Script de déploiement automatique pour iDrive CRM"
    echo ""
    echo "Usage: $0 [OPTIONS]"
    echo ""
    echo "Options:"
    echo "  -h, --help     Afficher cette aide"
    echo "  -d, --dry-run  Mode simulation (ne pas exécuter les commandes)"
    echo "  -v, --verbose  Mode verbeux"
    echo ""
    echo "Le script effectue les opérations suivantes:"
    echo "  1. Arrêt du worker Messenger"
    echo "  2. Activation du mode maintenance"
    echo "  3. Sauvegarde de l'état Git actuel"
    echo "  4. Git pull des dernières modifications"
    echo "  5. Installation des dépendances PHP (composer.phar install)"
    echo "  6. Mise à jour de la base de données (doctrine:migrations:migrate)"
    echo "  7. Nettoyage du cache"
    echo "  8. Redémarrage du worker Messenger"
    echo "  9. Désactivation du mode maintenance"
    echo ""
    echo "Logs: $LOG_FILE"
    echo "Logs Messenger: $PROJECT_PATH/var/log/messenger-worker.log"
}

# Fonction pour le mode simulation
dry_run() {
    log_message "=== MODE SIMULATION ==="
    log_message "Le script simulerait les opérations suivantes:"
    log_message "  - Arrêt du worker Messenger"
    log_message "  - Activation du mode maintenance"
    log_message "  - Changement vers $PROJECT_PATH"
    log_message "  - Git stash"
    log_message "  - Git pull origin preprod"
    log_message "  - php composer.phar install"
    log_message "  - php bin/console doctrine:migrations:migrate --no-interaction"
    log_message "  - php bin/console cache:clear"
    log_message "  - Redémarrage du worker Messenger"
    log_message "  - Désactivation du mode maintenance"
    log_message "=== FIN SIMULATION ==="
}

# Traitement des arguments
DRY_RUN=false
VERBOSE=false

while [[ $# -gt 0 ]]; do
    case $1 in
        -h|--help)
            show_help
            exit 0
            ;;
        -d|--dry-run)
            DRY_RUN=true
            shift
            ;;
        -v|--verbose)
            VERBOSE=true
            shift
            ;;
        *)
            log_error "Option inconnue: $1"
            show_help
            exit 1
            ;;
    esac
done

# Exécution principale
if [ "$DRY_RUN" = true ]; then
    dry_run
else
    deploy
fi

log_message "=== Fin du script ==="