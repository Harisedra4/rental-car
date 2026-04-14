#!/bin/bash

# Script de démarrage/maintien du worker Messenger
# Compatible cPanel (sans sudo)

# Configuration
APP_DIR="/path/to/app"  # MODIFIER avec le chemin réel
PHP_BIN="php"           # ou /usr/bin/php7.3 selon l'environnement
LOCK_FILE="$APP_DIR/var/messenger-worker.lock"
LOG_FILE="$APP_DIR/var/log/messenger-worker.log"
TIME_LIMIT=3600  # 1 heure

# Créer le dossier var/log s'il n'existe pas
mkdir -p "$APP_DIR/var/log"

# Vérifier si un worker tourne déjà
if [ -f "$LOCK_FILE" ]; then
    PID=$(cat "$LOCK_FILE")

    # Vérifier si le processus existe encore
    if ps -p $PID > /dev/null 2>&1; then
        echo "[$(date)] Worker already running (PID: $PID)" >> "$LOG_FILE"
        exit 0
    else
        echo "[$(date)] Stale lock file found, removing..." >> "$LOG_FILE"
        rm -f "$LOCK_FILE"
    fi
fi

# Démarrer le worker en arrière-plan
echo "[$(date)] Starting messenger worker..." >> "$LOG_FILE"

cd "$APP_DIR" || exit 1

nohup $PHP_BIN bin/console messenger:consume async \
    --time-limit=$TIME_LIMIT \
    --memory-limit=128M \
    --env=prod \
    >> "$LOG_FILE" 2>&1 &

WORKER_PID=$!

# Sauvegarder le PID
echo $WORKER_PID > "$LOCK_FILE"

echo "[$(date)] Worker started (PID: $WORKER_PID)" >> "$LOG_FILE"