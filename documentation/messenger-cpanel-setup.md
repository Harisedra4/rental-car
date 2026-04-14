# Messenger - Configuration avec cPanel (sans sudo)

## Vue d'ensemble

Cette configuration utilise **cron jobs** pour maintenir le worker Messenger actif sans avoir besoin de Supervisor ou systemd.

**Principe** : Un cron vérifie toutes les minutes si le worker tourne, et le relance si nécessaire.

---

## 1. Installation - Permissions des scripts

Sur le serveur, rendre les scripts exécutables :

```bash
cd /path/to/app
chmod +x bin/messenger-worker-start.sh
chmod +x bin/messenger-worker-stop.sh
chmod +x bin/messenger-queue-check.sh
```

---

## 2. Configuration des scripts

Éditer les 3 scripts et remplacer les valeurs :

### `bin/messenger-worker-start.sh`

```bash
APP_DIR="/home/username/public_html/app"  # Chemin réel de votre application
PHP_BIN="php"  # ou /usr/bin/php7.3, /usr/local/bin/php, etc.
```

### `bin/messenger-queue-check.sh`

```bash
APP_DIR="/home/username/public_html/app"
PHP_BIN="php"

# Configuration base de données (ligne 14-15)
mysql -h localhost -u YOUR_DB_USER -p'YOUR_DB_PASSWORD' -D YOUR_DB_NAME
```

**Important** : Remplacez `YOUR_DB_USER`, `YOUR_DB_PASSWORD`, `YOUR_DB_NAME` par les vraies valeurs.

---

## 3. Configuration cPanel - Cron Jobs

### Accéder aux Cron Jobs

1. Se connecter à cPanel
2. Chercher **"Cron Jobs"** dans l'interface
3. Descendre à **"Add New Cron Job"**

### Cron Job #1 : Maintenir le worker actif

**Fréquence** : Toutes les minutes

```
Minute:  * (Every minute)
Hour:    *
Day:     *
Month:   *
Weekday: *

Command:
/home/username/public_html/app/bin/messenger-worker-start.sh
```

**Explication** : Ce cron vérifie chaque minute si le worker tourne. Si non, il le relance. Si oui, il ne fait rien.

### Cron Job #2 : Monitoring de la queue (optionnel mais recommandé)

**Fréquence** : Toutes les 5 minutes

```
Minute:  */5
Hour:    *
Day:     *
Month:   *
Weekday: *

Command:
/home/username/public_html/app/bin/messenger-queue-check.sh
```

**Explication** : Surveille la taille de la queue et alerte si trop de messages s'accumulent.

### Cron Job #3 : Réessayer les messages en échec (optionnel)

**Fréquence** : Toutes les heures

```
Minute:  0
Hour:    *
Day:     *
Month:   *
Weekday: *

Command:
cd /home/username/public_html/app && php bin/console messenger:failed:retry --env=prod >> var/log/messenger-retry.log 2>&1
```

**Explication** : Réessaie automatiquement les messages qui ont échoué.

---

## 4. Vérification

### Tester les scripts manuellement

```bash
# Démarrer le worker
./bin/messenger-worker-start.sh

# Vérifier qu'il tourne
ps aux | grep "messenger:consume"

# Voir les logs
tail -f var/log/messenger-worker.log

# Arrêter le worker
./bin/messenger-worker-stop.sh
```

### Vérifier les cron jobs

Après quelques minutes, vérifier que :

1. Le worker tourne :
   ```bash
   ps aux | grep "messenger:consume"
   ```

2. Les logs sont créés :
   ```bash
   tail -20 var/log/messenger-worker.log
   ```

3. La queue est traitée :
   ```bash
   mysql -u user -p db_name -e "SELECT COUNT(*) FROM messenger_messages WHERE queue_name='async_notifications' AND delivered_at IS NULL;"
   ```

---

## 5. Déploiement en production

### Première fois

```bash
# 1. Créer les tables Messenger
php bin/console messenger:setup-transports --env=prod

# 2. Configurer les scripts (chemins)
nano bin/messenger-worker-start.sh
nano bin/messenger-queue-check.sh

# 3. Rendre les scripts exécutables
chmod +x bin/messenger-worker-start.sh
chmod +x bin/messenger-worker-stop.sh
chmod +x bin/messenger-queue-check.sh

# 4. Configurer les cron jobs dans cPanel (voir section 3)

# 5. Démarrer manuellement la première fois
./bin/messenger-worker-start.sh

# 6. Vérifier que ça tourne
ps aux | grep "messenger:consume"
tail -f var/log/messenger-worker.log
```

### Déploiements suivants

```bash
# 1. Arrêter le worker
./bin/messenger-worker-stop.sh

# 2. Déployer le code
git pull origin preprod
composer install --no-dev --optimize-autoloader
php bin/console cache:clear --env=prod

# 3. Le cron va automatiquement redémarrer le worker dans 1 minute
# Ou le redémarrer manuellement :
./bin/messenger-worker-start.sh
```

---

## 6. Monitoring

### Voir les logs du worker

```bash
# Logs en temps réel
tail -f var/log/messenger-worker.log

# Dernières 50 lignes
tail -50 var/log/messenger-worker.log
```

### Voir la taille de la queue

```bash
mysql -u user -p db_name -e "
    SELECT 
        COUNT(*) as total,
        SUM(delivered_at IS NULL) as pending,
        SUM(delivered_at IS NOT NULL) as delivered
    FROM messenger_messages 
    WHERE queue_name='async_notifications';
"
```

### Voir les messages en échec

```bash
php bin/console messenger:failed:show --env=prod
```

---

## 7. Troubleshooting

### Le worker ne démarre pas

**Vérifier les logs** :
```bash
tail -50 var/log/messenger-worker.log
```

**Tester manuellement** :
```bash
cd /path/to/app
php bin/console messenger:consume async -vv --env=prod
```

**Causes communes** :
- Mauvais chemin dans `APP_DIR`
- Mauvaise version de PHP (`PHP_BIN`)
- Permissions insuffisantes sur `var/log/`
- Base de données inaccessible

### Le worker s'arrête tout seul

**Normal** : Le worker s'arrête après 1 heure (`--time-limit=3600`) pour éviter les memory leaks. Le cron le relance automatiquement dans la minute qui suit.

**Si ça crash avant 1h** :
```bash
# Voir l'erreur
tail -100 var/log/messenger-worker.log

# Augmenter la mémoire dans le script
# --memory-limit=256M au lieu de 128M
```

### Les messages s'accumulent en queue

**Vérifier que le worker tourne** :
```bash
ps aux | grep "messenger:consume"
```

**Si oui, vérifier les erreurs** :
```bash
tail -100 var/log/messenger-worker.log
php bin/console messenger:failed:show --env=prod
```

**Si beaucoup de messages** : Lancer temporairement un 2ème worker :
```bash
# En SSH
nohup php bin/console messenger:consume async --time-limit=600 --env=prod >> var/log/messenger-extra.log 2>&1 &
```

### Les cron jobs ne se lancent pas

**Vérifier les logs cPanel** : cPanel → Cron Jobs → View Cron Jobs Logs

**Vérifier l'email cPanel** : Les erreurs cron sont envoyées par email

**Tester le chemin du script** :
```bash
# En SSH
/home/username/public_html/app/bin/messenger-worker-start.sh
```

---

## 8. Optimisations

### Ajuster la fréquence du rate limiting

Si Wasender permet plus de 10s entre les envois, modifier `SendWhatsAppMessageHandler.php` :

```php
// Ligne 34 : Changer 10 par la valeur souhaitée (en secondes)
if ($elapsed < 5) {  // 5 secondes au lieu de 10
    sleep((int) ceil(5 - $elapsed));
}
```

### Lancer 2 workers en parallèle (si beaucoup de volume)

**Modifier `messenger-worker-start.sh`** pour utiliser des lock files différents :

```bash
# Worker 1
LOCK_FILE="$APP_DIR/var/messenger-worker-1.lock"

# Worker 2 (copier le script en messenger-worker-start-2.sh)
LOCK_FILE="$APP_DIR/var/messenger-worker-2.lock"
```

**Ajouter un 2ème cron** :
```
*/1 * * * * /home/username/public_html/app/bin/messenger-worker-start-2.sh
```

**Attention** : Avec 2 workers, vous envoyez 2x plus vite. Vérifiez les limites de Wasender.

---

## 9. Alternative : Utiliser screen/tmux (si accès SSH)

Si vous avez accès SSH mais pas sudo, vous pouvez utiliser `screen` :

```bash
# Démarrer une session screen
screen -S messenger

# Lancer le worker
cd /path/to/app
php bin/console messenger:consume async --env=prod

# Détacher avec Ctrl+A puis D

# Réattacher plus tard
screen -r messenger
```

**Inconvénient** : Si la connexion SSH se ferme ou le serveur redémarre, le worker s'arrête.  
**Recommandation** : Toujours utiliser la méthode cron + script (plus robuste).

---

## 10. Checklist de déploiement

- [ ] Tables Messenger créées : `messenger:setup-transports`
- [ ] Scripts configurés (chemins, DB, PHP)
- [ ] Scripts rendus exécutables : `chmod +x bin/*.sh`
- [ ] Cron jobs configurés dans cPanel (au moins le #1)
- [ ] Worker démarré manuellement : `./bin/messenger-worker-start.sh`
- [ ] Vérification : `ps aux | grep messenger:consume`
- [ ] Test avec un booking réel
- [ ] Logs vérifiés : `tail -f var/log/messenger-worker.log`

---

## Support

Si problème, fournir :
- Logs : `var/log/messenger-worker.log`
- Logs queue : `var/log/messenger-queue.log`  
- Sortie de : `ps aux | grep messenger:consume`
- Taille de la queue (SQL query)