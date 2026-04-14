# Scripts Messenger Worker (pour cPanel)

Ces scripts permettent de gérer le worker Messenger sans accès sudo.

## Configuration

**IMPORTANT** : Avant utilisation, éditer les scripts et remplacer :

```bash
APP_DIR="/path/to/app"  # Chemin réel de votre application
PHP_BIN="php"           # ou /usr/bin/php7.3 selon votre serveur
```

Puis rendre exécutables :
```bash
chmod +x bin/messenger-worker-*.sh
chmod +x bin/messenger-queue-check.sh
```

## Scripts disponibles

### `messenger-worker-start.sh`
Démarre le worker Messenger s'il ne tourne pas déjà.

**Usage** :
```bash
./bin/messenger-worker-start.sh
```

**Automatiser** (cron cPanel - toutes les minutes) :
```
* * * * * /home/username/public_html/app/bin/messenger-worker-start.sh
```

### `messenger-worker-stop.sh`
Arrête proprement le worker Messenger.

**Usage** :
```bash
./bin/messenger-worker-stop.sh
```

### `messenger-queue-check.sh`
Vérifie la taille de la queue et alerte si trop de messages.

**Usage** :
```bash
./bin/messenger-queue-check.sh
```

**Automatiser** (cron cPanel - toutes les 5 minutes) :
```
*/5 * * * * /home/username/public_html/app/bin/messenger-queue-check.sh
```

**IMPORTANT** : Éditer le script et configurer les identifiants MySQL (lignes 14-15).

## Vérification

```bash
# Le worker tourne-t-il ?
ps aux | grep "messenger:consume"

# Voir les logs
tail -f var/log/messenger-worker.log

# Voir la queue
tail -f var/log/messenger-queue.log
```

## Guide complet

Voir `documentation/messenger-cpanel-setup.md` pour la configuration complète.