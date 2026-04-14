# 🚀 Mise en prod avec cPanel - Guide rapide

## Étape 1 : Préparer les scripts (une seule fois)

### Sur votre serveur via SSH ou File Manager

1. **Rendre les scripts exécutables** :
   ```bash
   cd /home/username/public_html/app
   chmod +x bin/messenger-worker-start.sh
   chmod +x bin/messenger-worker-stop.sh
   chmod +x bin/messenger-queue-check.sh
   ```

2. **Configurer les chemins dans les scripts** :

   Éditer `bin/messenger-worker-start.sh` :
   ```bash
   APP_DIR="/home/username/public_html/app"  # ← Votre chemin réel
   PHP_BIN="php"  # ou /usr/bin/php7.3
   ```

   Éditer `bin/messenger-queue-check.sh` :
   ```bash
   APP_DIR="/home/username/public_html/app"
   # Ligne 14-15 : Configurer MySQL
   mysql -h localhost -u VOTRE_USER -p'VOTRE_PASSWORD' -D VOTRE_DB
   ```

---

## Étape 2 : Créer les tables Messenger (une seule fois)

```bash
cd /home/username/public_html/app
php bin/console messenger:setup-transports --env=prod
```

---

## Étape 3 : Configurer les cron jobs dans cPanel

### 1. Se connecter à cPanel → Chercher **"Cron Jobs"**

### 2. Ajouter le cron principal (OBLIGATOIRE)

**Fréquence** : Toutes les minutes

```
Common Settings: Every Minute (* * * * *)

Command:
/home/username/public_html/app/bin/messenger-worker-start.sh
```

Cliquer sur **"Add New Cron Job"**

### 3. Ajouter le monitoring (optionnel mais recommandé)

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

---

## Étape 4 : Démarrer manuellement (première fois)

```bash
cd /home/username/public_html/app
./bin/messenger-worker-start.sh
```

---

## Étape 5 : Vérifier que ça tourne

### En SSH :

```bash
# Le worker tourne ?
ps aux | grep "messenger:consume"

# Voir les logs
tail -20 var/log/messenger-worker.log
```

### Exemple de sortie OK :

```
username  12345  0.0  1.2  php bin/console messenger:consume async
[2026-04-09 22:00:01] Worker started (PID: 12345)
```

---

## ✅ C'est prêt !

Le cron va maintenant :
- ✅ Vérifier chaque minute si le worker tourne
- ✅ Le relancer automatiquement s'il s'arrête
- ✅ Surveiller la taille de la queue (toutes les 5 minutes)

---

## ⚠️ Déploiements futurs : TOUJOURS redémarrer le worker !

Le worker charge le code **une seule fois en mémoire**. Si vous déployez sans redémarrer, il continuera d'utiliser l'ancien code !

```bash
# 1. Arrêter le worker
./bin/messenger-worker-stop.sh

# 2. Déployer le code
git pull origin preprod
composer install --no-dev --optimize-autoloader
php bin/console doctrine:migrations:migrate --no-interaction --env=prod
php bin/console cache:clear --env=prod

# 3. Redémarrer le worker
./bin/messenger-worker-start.sh
# OU attendre 1 minute que le cron le relance automatiquement

# 4. Vérifier que le worker tourne avec le nouveau code
ps aux | grep "messenger:consume"
tail -20 var/log/messenger-worker.log
```

**Downtime** : Quelques secondes entre stop et start. Les messages s'accumulent en queue et sont traités dès le redémarrage.

📚 **Guide complet** : Voir `DEPLOY.md` pour toutes les procédures de déploiement.

---

## Monitoring

### Voir si le worker tourne

```bash
ps aux | grep "messenger:consume" | grep -v grep
```

### Voir les logs

```bash
# Worker
tail -50 var/log/messenger-worker.log

# Queue monitoring
tail -50 var/log/messenger-queue.log
```

### Taille de la queue

```bash
mysql -u user -p db -e "SELECT COUNT(*) FROM messenger_messages WHERE queue_name='async_notifications' AND delivered_at IS NULL;"
```

---

## Troubleshooting

### Le worker ne démarre pas

```bash
# Tester manuellement
cd /home/username/public_html/app
php bin/console messenger:consume async -vv --env=prod
```

Vérifier :
- Les chemins dans les scripts sont corrects
- Les permissions (`chmod +x`)
- PHP est accessible (`which php`)
- Les logs d'erreurs : `tail -50 var/log/messenger-worker.log`

### Les cron ne fonctionnent pas

- Vérifier dans cPanel → Cron Jobs que les jobs sont listés
- Vérifier l'email associé au compte cPanel (les erreurs y sont envoyées)
- Tester le script manuellement : `./bin/messenger-worker-start.sh`

---

## 📚 Documentation complète

Voir `documentation/messenger-cpanel-setup.md` pour le guide détaillé.