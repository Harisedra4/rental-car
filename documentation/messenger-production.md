# Messenger - Guide de mise en production

## ✅ Checklist de déploiement

### 1. Prérequis base de données

```bash
# Sur le serveur de production, créer les tables Messenger
php bin/console messenger:setup-transports
```

Cela crée la table `messenger_messages` pour stocker les messages en queue.

**Vérification** :
```sql
SHOW TABLES LIKE 'messenger_messages';
```

---

### 2. Variables d'environnement

Vérifier que ces variables existent dans `.env.prod` ou `.env.local` :

```bash
# API Wasender
WASENDERAPI_API_KEY=your_production_api_key

# Base de données (déjà existant normalement)
DATABASE_URL=mysql://user:password@host:3306/crm
```

---

### 3. Déploiement du code

```bash
# 1. Pull du code
git pull origin preprod  # ou master selon votre branche de prod

# 2. Installation des dépendances
composer install --no-dev --optimize-autoloader

# 3. Build des assets (si nécessaire)
npm run build

# 4. Migrations (si de nouvelles migrations existent)
php bin/console doctrine:migrations:migrate --no-interaction

# 5. Setup Messenger tables (première fois uniquement)
php bin/console messenger:setup-transports

# 6. Clear cache
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
```

---

### 4. Configuration du worker (CRITIQUE)

Le worker doit tourner **en permanence** en production.

**Choisir selon votre environnement** :
- **cPanel / hébergement partagé** → Voir `documentation/messenger-cpanel-setup.md` (avec cron jobs)
- **VPS avec accès root** → Utiliser Supervisor (option A) ou systemd (option B)
- **Docker** → Utiliser Docker Compose (option C)

---

#### Option A : Supervisor (recommandé si accès root)

**Installation** :
```bash
sudo apt-get install supervisor
```

**Configuration** : Créer `/etc/supervisor/conf.d/messenger-worker.conf`

```ini
[program:messenger-worker]
command=php /path/to/app/bin/console messenger:consume async --time-limit=3600 --memory-limit=128M
directory=/path/to/app
user=www-data
numprocs=2
autostart=true
autorestart=true
startsecs=0
process_name=%(program_name)s_%(process_num)02d
stdout_logfile=/var/log/messenger-worker.log
stderr_logfile=/var/log/messenger-worker.error.log
```

**Explication** :
- `numprocs=2` : 2 workers en parallèle (ajustez selon la charge)
- `--time-limit=3600` : Le worker redémarre toutes les heures (évite les memory leaks)
- `autorestart=true` : Redémarre automatiquement en cas de crash
- `user=www-data` : Même utilisateur que le serveur web (permissions)

**Démarrage** :
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start messenger-worker:*
```

**Commandes utiles** :
```bash
# Voir le statut
sudo supervisorctl status

# Arrêter
sudo supervisorctl stop messenger-worker:*

# Redémarrer
sudo supervisorctl restart messenger-worker:*

# Voir les logs
tail -f /var/log/messenger-worker.log
```

#### Option B : systemd

**Configuration** : Créer `/etc/systemd/system/messenger-worker.service`

```ini
[Unit]
Description=Symfony Messenger Worker
After=mysql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=/path/to/app
ExecStart=/usr/bin/php /path/to/app/bin/console messenger:consume async --time-limit=3600
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

**Démarrage** :
```bash
sudo systemctl daemon-reload
sudo systemctl enable messenger-worker
sudo systemctl start messenger-worker
```

**Commandes utiles** :
```bash
# Voir le statut
sudo systemctl status messenger-worker

# Redémarrer
sudo systemctl restart messenger-worker

# Voir les logs
sudo journalctl -u messenger-worker -f
```

#### Option C : Docker Compose

Si vous utilisez Docker, ajoutez un service dédié :

```yaml
# docker-compose.yml
services:
  messenger-worker:
    build: .
    command: php bin/console messenger:consume async --time-limit=3600 --memory-limit=128M
    depends_on:
      - db
    restart: always
    environment:
      - APP_ENV=prod
      - DATABASE_URL=${DATABASE_URL}
      - WASENDERAPI_API_KEY=${WASENDERAPI_API_KEY}
```

```bash
docker-compose up -d messenger-worker
```

---

### 5. Monitoring et alerting

#### Vérifier que le worker tourne

```bash
# Via Supervisor
sudo supervisorctl status messenger-worker:*

# Via systemd
sudo systemctl status messenger-worker

# Via processus
ps aux | grep "messenger:consume"
```

#### Surveiller les messages en queue

```bash
# Nombre de messages en attente
mysql -u user -p crm -e "SELECT COUNT(*) as pending FROM messenger_messages WHERE queue_name='async_notifications' AND delivered_at IS NULL;"

# Messages en échec
php bin/console messenger:failed:show
```

#### Alerting (optionnel mais recommandé)

**Script de monitoring** (`/usr/local/bin/check-messenger-queue.sh`) :

```bash
#!/bin/bash
QUEUE_SIZE=$(mysql -u user -p'password' -D crm -se "SELECT COUNT(*) FROM messenger_messages WHERE queue_name='async_notifications' AND delivered_at IS NULL;")

if [ "$QUEUE_SIZE" -gt 100 ]; then
    echo "WARNING: Messenger queue has $QUEUE_SIZE pending messages"
    # Envoyer une alerte (email, Slack, etc.)
fi
```

**Cron pour vérifier toutes les 5 minutes** :

```cron
*/5 * * * * /usr/local/bin/check-messenger-queue.sh
```

---

### 6. Logs et debug

#### Voir les logs du worker

```bash
# Supervisor
tail -f /var/log/messenger-worker.log

# systemd
sudo journalctl -u messenger-worker -f

# Docker
docker logs -f messenger-worker
```

#### Voir les logs applicatifs

```bash
tail -f /path/to/app/var/log/prod.log | grep -E "(WhatsApp|Messenger)"
```

---

### 7. Gestion des messages en échec

Les messages qui échouent après 3 tentatives vont dans la queue `failed`.

```bash
# Voir les messages en échec
php bin/console messenger:failed:show

# Réessayer tous les messages en échec
php bin/console messenger:failed:retry

# Supprimer un message en échec
php bin/console messenger:failed:remove <id>
```

**Monitoring automatique** :

```bash
# Cron qui réessaie automatiquement les messages échoués toutes les heures
0 * * * * cd /path/to/app && php bin/console messenger:failed:retry >> /var/log/messenger-retry.log 2>&1
```

---

### 8. Performance et scaling

#### Ajuster le nombre de workers

Si vous avez beaucoup de notifications à envoyer :

**Supervisor** :
```ini
numprocs=4  # 4 workers au lieu de 2
```

**systemd** :
```bash
# Créer plusieurs instances
sudo systemctl enable messenger-worker@{1..4}.service
```

**Attention** : Le rate limiting de 10s s'applique **par worker**. Si vous avez 4 workers, vous pouvez théoriquement envoyer 4 WhatsApp toutes les 10 secondes, mais cela peut violer les limites de Wasender. Surveillez et ajustez.

#### Utiliser Redis au lieu de Doctrine (optionnel)

Pour plus de performance, remplacez le transport Doctrine par Redis :

```yaml
# config/packages/messenger.yaml
framework:
    messenger:
        transports:
            async:
                dsn: 'redis://localhost:6379/messages'
```

---

### 9. Tests de smoke en production

Après le déploiement, vérifiez que tout fonctionne :

```bash
# 1. Le worker tourne
sudo supervisorctl status

# 2. Pas d'erreurs dans les logs
tail -20 /var/log/messenger-worker.log

# 3. La base de données est accessible
mysql -u user -p crm -e "SELECT COUNT(*) FROM messenger_messages;"

# 4. Créer un booking de test et vérifier les notifications
```

---

### 10. Rollback en cas de problème

Si vous devez revenir en arrière :

```bash
# 1. Arrêter les workers
sudo supervisorctl stop messenger-worker:*

# 2. Revenir au code précédent
git checkout <previous-commit>
composer install --no-dev --optimize-autoloader
php bin/console cache:clear --env=prod

# 3. Purger la queue (si nécessaire)
mysql -u user -p crm -e "TRUNCATE TABLE messenger_messages;"

# 4. Redémarrer les workers
sudo supervisorctl start messenger-worker:*
```

---

## Résumé : Checklist de déploiement

- [ ] Créer les tables Messenger : `php bin/console messenger:setup-transports`
- [ ] Vérifier les variables d'environnement (`.env.prod`)
- [ ] Déployer le code : `git pull`, `composer install`, `cache:clear`
- [ ] Configurer Supervisor/systemd pour le worker
- [ ] Démarrer le worker : `sudo supervisorctl start messenger-worker:*`
- [ ] Vérifier que le worker tourne : `sudo supervisorctl status`
- [ ] Tester avec un booking réel
- [ ] Configurer le monitoring (optionnel mais recommandé)

---

## Support et debugging

### Le worker ne démarre pas

```bash
# Vérifier les erreurs
sudo supervisorctl tail -f messenger-worker stdout
sudo supervisorctl tail -f messenger-worker stderr

# Lancer manuellement pour voir l'erreur
cd /path/to/app
php bin/console messenger:consume async -vv
```

### Les messages s'accumulent en queue

```bash
# Vérifier que le worker tourne
sudo supervisorctl status

# Vérifier les erreurs dans les logs
tail -50 /var/log/messenger-worker.error.log

# Augmenter le nombre de workers
sudo nano /etc/supervisor/conf.d/messenger-worker.conf
# numprocs=4
sudo supervisorctl update
```

### Les WhatsApp ne partent pas

```bash
# Vérifier l'API key Wasender
php bin/console debug:container --parameter=wasender.api_key

# Voir les messages en échec
php bin/console messenger:failed:show

# Tester manuellement un envoi
php bin/console messenger:consume async --limit=1 -vv
```

---

## Contact

En cas de problème, consultez les logs et ouvrez un ticket avec :
- Logs du worker (`/var/log/messenger-worker.log`)
- Logs applicatifs (`var/log/prod.log`)
- Statut du worker (`sudo supervisorctl status`)
- Queue size (SQL query)