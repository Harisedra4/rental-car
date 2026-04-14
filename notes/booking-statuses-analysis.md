# Analyse des Statuts de Booking

Ce document décrit les différents statuts de booking dans le système iDrive CRM et leurs contextes d'utilisation.

## Vue d'ensemble

Le système utilise **deux approches différentes** pour gérer les statuts de booking selon la page :

1. **Page Booking List** (`templates/admin/page/bookings/list.html.twig`) - Statuts calculés dynamiquement
2. **Page Planning** (`templates/admin/page/bookings/planning/list.html.twig`) - Statuts stockés en base de données

---

## 1. Statuts de la Page Booking List

Location : `templates/admin/page/bookings/list.html.twig` (lignes 116-133)

Les statuts sont **calculés dynamiquement** basés sur des conditions en cascade.

### Statuts Possibles

| Statut | Condition | Priorité | Label CSS | Description |
|--------|-----------|----------|-----------|-------------|
| **Blocked** | `booking.isBlock == true` | 1 | `label-danger` (rouge) | La réservation est marquée comme bloquée |
| **Canceled** | `booking.isCancelled == true` | 2 | `label-warning` (orange) | La réservation a été annulée |
| **Completed** | `date(bookingReturn.date) < date()` | 3 | `label-success` (vert) | La date de retour est passée |
| **Out** | `date(bookingPickup.date) < date()` | 4 | `label-primary` (bleu) | Véhicule actuellement en location (pickup passé, retour futur) |
| **New** | `date(bookingDate) > date('-2days')` | 5 | `label-info` (bleu clair) | Réservation créée il y a moins de 2 jours |
| **Upcoming** | `else` (défaut) | 6 | `label-default` (gris) | Réservation future (créée il y a plus de 2 jours) |

### Ordre de Priorité

L'ordre des conditions est **critique** car elles sont évaluées en cascade (if/elseif) :

```
1. Si booking.isBlock       → Blocked
2. Sinon si isCancelled     → Canceled
3. Sinon si returnDate < now → Completed
4. Sinon si pickupDate < now → Out
5. Sinon si bookingDate > -2days → New
6. Sinon                    → Upcoming
```

### Exemples de Scénarios

| Scénario | Statut Affiché | Raison |
|----------|----------------|--------|
| Réservation bloquée ET annulée | **Blocked** | isBlock a la priorité sur isCancelled |
| Réservation annulée hier | **Canceled** | isCancelled = true |
| Date retour = il y a 3 jours | **Completed** | returnDate dans le passé |
| Date pickup = hier, retour = demain | **Out** | pickupDate passé, returnDate futur |
| Réservation créée aujourd'hui, pickup dans 1 semaine | **New** | bookingDate récent (< 2 jours) |
| Réservation créée il y a 5 jours, pickup dans 1 mois | **Upcoming** | Défaut (aucune autre condition remplie) |
| Réservation bloquée avec date retour passée | **Blocked** | isBlock prioritaire sur Completed |

### Actions Disponibles

Tous les statuts ont les mêmes actions disponibles :
- **Edit** - Modifier la réservation
- **View** - Voir les détails
- **Send QR Code** - Envoyer le code QR

---

## 2. Statuts de la Page Planning

Location : `templates/admin/page/bookings/planning/list.html.twig` et `_actions_column.html.twig`

Les statuts sont **stockés dans la base de données** (`bookingStatus`).

### Statuts Possibles

| Statut | Description | Label CSS |
|--------|-------------|-----------|
| `pending` | Réservation en attente d'acceptation | Variable |
| `accepted` | Réservation acceptée | Variable |
| `checked out` | Véhicule récupéré (pickup effectué) | Variable |
| `checked in` | Véhicule retourné (return effectué) | Variable |
| `canceled` | Réservation annulée | Variable |
| `lapsed` | Réservation expirée/caduque | Variable |

### Cycle de Vie d'une Réservation

```
pending → accepted → checked out → checked in
    ↓         ↓           ↓
  canceled  canceled    lapsed (si date dépassée sans checkout)
```

### Actions par Statut et Type d'Action

#### Pour `actionType == "Pickup"` :

| Statut | Actions Disponibles |
|--------|---------------------|
| `pending` | View, Edit, Accept, Reject |
| `accepted` (sans véhicule) | View, Edit, Assign, Cancel, Send WhatsApp, Send Email |
| `accepted` (avec véhicule) | View, Edit, Unassign, Cancel, Send WhatsApp, Send Email |
| `checked out` | View, Send PDF/QR Code, Send WhatsApp, Send Email |
| `checked in` | View, Send PDF/QR Code, Send WhatsApp, Send Email |
| `canceled` | View, Accept |
| `lapsed` | **View, Edit, Cancel** |

#### Pour `actionType == "Return"` :

| Statut | Actions Disponibles |
|--------|---------------------|
| `pending` | Bouton désactivé (message: "booking is still pending") |
| `accepted` (sans véhicule) | Bouton désactivé (message: "vehicle not yet assigned") |
| `accepted` (avec véhicule, pas prêt) | Bouton désactivé (message: "booking is awaiting check-out") |
| `accepted` (prêt pour check-in) | View, Edit, Send WhatsApp, Send Email |
| `checked in` | View, Send PDF/QR Code, Send WhatsApp, Send Email |
| `canceled` | Bouton désactivé (message: "booking has been canceled") |
| `lapsed` | **Bouton désactivé (message: "booking has lapsed")** |

### Scénarios Détaillés - Planning

#### Scénario 1: Nouvelle Réservation
1. Statut initial : `pending`
2. Actions Pickup : View, Edit, Accept, Reject
3. Actions Return : Désactivé

#### Scénario 2: Réservation Acceptée Sans Véhicule
1. Admin clique "Accept"
2. Statut : `accepted` + `vehicle is empty`
3. Actions Pickup : View, Edit, Assign, Cancel, Send notifications
4. Actions Return : Désactivé

#### Scénario 3: Réservation Acceptée Avec Véhicule
1. Admin assigne un véhicule
2. Statut : `accepted` + `vehicle is not empty`
3. Actions Pickup : View, Edit, Unassign, Cancel, Send notifications
4. Actions Return : Désactivé (jusqu'au checkout)

#### Scénario 4: Après Checkout
1. Rep effectue le checkout
2. Statut : `checked out`
3. Actions Pickup : View, Send PDF/QR Code, Send notifications
4. Actions Return : View, Edit, Send notifications (si `isReadyForCheckIn`)

#### Scénario 5: Après Checkin
1. Rep effectue le checkin
2. Statut : `checked in`
3. Actions Pickup : View, Send PDF/QR Code, Send notifications
4. Actions Return : View, Send PDF/QR Code, Send notifications

#### Scénario 6: Réservation Annulée
1. Admin annule la réservation
2. Statut : `canceled`
3. Actions Pickup : View, Accept (pour réactiver)
4. Actions Return : Désactivé

#### Scénario 7: Réservation Lapsed (Nouveau - 2025-11-08)
1. La réservation devient caduque (date dépassée sans action)
2. Statut : `lapsed`
3. Actions Pickup : **View, Edit, Cancel**
4. Actions Return : **Désactivé avec message "booking has lapsed"**

---

## Différences Clés Entre les Deux Systèmes

| Aspect | Booking List | Planning |
|--------|--------------|----------|
| **Calcul du statut** | Dynamique (conditions) | Stocké en base |
| **Nombre de statuts** | 6 | 6 |
| **Noms des statuts** | Blocked, Canceled, Completed, Out, New, Upcoming | pending, accepted, checked out, checked in, canceled, lapsed |
| **Contexte d'utilisation** | Vue d'ensemble des réservations | Gestion opérationnelle quotidienne |
| **Actions disponibles** | Uniformes (Edit, View, Send QR) | Variables selon statut et actionType |
| **Type d'action** | N/A | Pickup vs Return |

---

## Notes Importantes

1. **Priorité des Conditions (Booking List)**
   - L'ordre des if/elseif est crucial
   - Une réservation bloquée ET annulée affichera "Blocked" (priorité au blocage)
   - Une réservation annulée avec date passée affichera "Canceled" (pas "Completed")

2. **Différence Planning vs Booking List**
   - La page Booking List affiche les réservations créées via l'API externe (WordPress)
   - La page Planning affiche à la fois les réservations régulières ET manuelles

3. **Statut "lapsed"**
   - Ajouté le 2025-11-08
   - Permet de gérer les réservations expirées
   - Actions limitées pour éviter les opérations sur des réservations caduques

4. **actionType dans Planning**
   - Chaque booking a 2 lignes : une pour "Pickup" et une pour "Return"
   - Les actions disponibles diffèrent selon le type
   - "Return" est généralement désactivé jusqu'à ce que le checkout soit effectué

---

## Fichiers Concernés

### Booking List
- Template : `templates/admin/page/bookings/list.html.twig`
- Contrôleur : `src/Controller/Admin/BookingController.php`

### Planning
- Template principal : `templates/admin/page/bookings/planning/list.html.twig`
- Template actions : `templates/admin/page/bookings/planning/_actions_column.html.twig`
- Template bouton désactivé : `templates/admin/page/bookings/planning/_disabled_action_button.html.twig`
- Contrôleur : `src/Controller/Admin/PlanningController.php`

---

**Dernière mise à jour** : 2025-11-08
**Auteur** : Documentation générée par Claude Code