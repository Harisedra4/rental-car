#!/bin/bash

# Script d'arrêt du worker Messenger

# Configuration
APP_DIR="/path/to/app"  # MODIFIER avec le chemin réel
LOCK_FILE="$APP_DIR/var/messenger-worker.lock"
LOG_FILE="$APP_DIR/var/log/messenger-worker.log"

if [ ! -f "$LOCK_FILE" ]; then
    echo "[$(date)] No worker running (no lock file)" >> "$LOG_FILE"
    exit 0
fi

PID=$(cat "$LOCK_FILE")

if ps -p $PID > /dev/null 2>&1; then
    echo "[$(date)] Stopping worker (PID: $PID)..." >> "$LOG_FILE"
    kill $PID
    sleep 2

    # Forcer si nécessaire
    if ps -p $PID > /dev/null 2>&1; then
        echo "[$(date)] Forcing kill..." >> "$LOG_FILE"
        kill -9 $PID
    fi

    rm -f "$LOCK_FILE"
    echo "[$(date)] Worker stopped" >> "$LOG_FILE"
else
    echo "[$(date)] Worker not running, removing stale lock" >> "$LOG_FILE"
    rm -f "$LOCK_FILE"
fi