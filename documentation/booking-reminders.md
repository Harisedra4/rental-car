# Rappels pickup / retour

## Configuration

Paramètres dans `config/packages/booking_reminder.yaml` :

- `booking_reminder.timezone` : fuseau métier pour les jours calendaires (ex. `Indian/Mauritius`).
- `booking_reminder.batch_hour` : heure du run cron (ex. `8`).
- `booking_reminder.calendar_days_before_event` : décalage en jours (ex. `3` → le matin du 1er janvier, rappels pour les événements du 4 janvier).

## Batch planifié

La commande `app:send-booking-reminders` (ou `app:send-pickup-reminder` / `app:send-return-reminder`) sélectionne les réservations dont la date de pickup ou de retour tombe **dans la journée calendaire** « run + N jours » dans le fuseau configuré.

Le cron doit s’exécuter **à l’heure locale** correspondant à `batch_hour` dans ce fuseau (pas nécessairement l’heure UTC du serveur).

## Envoi instantané

- **Création** (`ManualBooking`) : si la réservation est créée **après** l’instant du batch J−N prévu pour ce jour d’événement, les rappels manqués sont envoyés (mêmes templates/canaux que le batch).
- **Modification de dates** : rappel immédiat pour le type concerné ; si au moins un canal rappel a été envoyé au client, l’email/WhatsApp « dates modifiées » (flux existant) est omis pour éviter le doublon côté client ; fournisseurs / reps restent notifiés.
