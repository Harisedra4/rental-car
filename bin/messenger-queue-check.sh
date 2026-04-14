#!/bin/bash

# Script de monitoring de la queue Messenger
# Vérifie si la queue grossit anormalement

# Configuration
APP_DIR="/path/to/app"  # MODIFIER avec le chemin réel
PHP_BIN="php"
LOG_FILE="$APP_DIR/var/log/messenger-queue.log"
ALERT_THRESHOLD=100  # Alerte si plus de 100 messages en attente

cd "$APP_DIR" || exit 1

# Requête SQL pour compter les messages en attente
QUEUE_SIZE=$(mysql -h localhost -u DB_USER -p'DB_PASSWORD' -D DB_NAME -se \
    "SELECT COUNT(*) FROM messenger_messages WHERE queue_name='async_notifications' AND delivered_at IS NULL;" 2>/dev/null)

if [ -z "$QUEUE_SIZE" ]; then
    echo "[$(date)] ERROR: Could not query database" >> "$LOG_FILE"
    exit 1
fi

echo "[$(date)] Queue size: $QUEUE_SIZE messages" >> "$LOG_FILE"

# Alerter si trop de messages
if [ "$QUEUE_SIZE" -gt "$ALERT_THRESHOLD" ]; then
    echo "[$(date)] WARNING: Queue has $QUEUE_SIZE pending messages (threshold: $ALERT_THRESHOLD)" >> "$LOG_FILE"

    # Vous pouvez ajouter une notification par email ici
    # echo "Queue alert: $QUEUE_SIZE messages" | mail -s "Messenger Alert" admin@example.com
fi

# Afficher les messages en échec
FAILED_COUNT=$($PHP_BIN bin/console messenger:failed:show --env=prod 2>/dev/null | grep -c "class")

if [ "$FAILED_COUNT" -gt 0 ]; then
    echo "[$(date)] WARNING: $FAILED_COUNT failed messages" >> "$LOG_FILE"
fi