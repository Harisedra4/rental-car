# Analyse Détaillée des Statuts dans la Page Planning

Ce document analyse en profondeur comment les statuts sont gérés dans la page Planning (`templates/admin/page/bookings/planning/list.html.twig`) pour les **deux types de booking** : Regular (legacy WordPress) et Manual.

---

## Vue d'ensemble

La page Planning affiche les réservations de **deux sources** différentes :

1. **Regular Bookings** (type = `'regular'`) - Réservations legacy provenant de WordPress
2. **Manual Bookings** (type = `'manual'`) - Réservations créées dans l'interface admin

Chaque réservation apparaît **deux fois** dans le tableau :
- Une ligne avec `actionType = "Pickup"` (pour le ramassage/sortie du véhicule)
- Une ligne avec `actionType = "Return"` (pour le retour du véhicule)

---

## 1. Regular Bookings (Type = 'regular')

### Source des Données
- **Entité Legacy** : `App\Legacy\Entity\Booking\Booking` (base de données WordPress)
- **Model** : `App\Model\Booking\RegularBookingInfo`
- **Repository** : `App\Legacy\Repository\Booking\BookingRepository`

### Statuts Possibles

Les statuts sont **calculés dynamiquement** basés sur des conditions en cascade :

| Statut | Condition | Priorité | Description |
|--------|-----------|----------|-------------|
| `blocked` | `$booking->isBlock() == true` | 1 | Réservation bloquée |
| `canceled` | `$booking->isCancelled() == true` | 2 | Réservation annulée |
| `completed` | `returnDate < now()` | 3 | Date de retour passée |
| `out` | `pickupDate < now()` | 4 | Véhicule en location (pickup passé, return futur) |
| `new` | `bookingDate > now() - 2 days` | 5 | Réservation créée récemment (< 2 jours) |
| `upcoming` | Défaut | 6 | Réservation future |

### Code de Calcul du Statut

Fichier : `src/Model/Booking/RegularBookingInfo.php` (lignes 20-24)

```php
$itemStatus = $itemStatus ?? (
    $booking->isBlock() ? 'blocked' :
    ($booking->isCancelled() ? 'canceled' :
    ($booking->getBookingReturn()->getDate() < new \DateTime() ? 'completed' :
    ($booking->getBookingPickup()->getDate() < new \DateTime() ? 'out' :
    ($booking->getBookingDate() > (new \DateTime())->modify('-2 days') ? 'new' : 'upcoming'))))
);
```

### Label de Statut Affiché

Le label affiché dans le template est transformé par la méthode `getBookingStatusLabel()` de `BookingInfo` :

| Statut Stocké | ActionType | Label Affiché | Couleur |
|--------------|------------|---------------|---------|
| `blocked` | Pickup/Return | `Blocked` | `danger` (rouge) |
| `canceled` | Pickup | `Cancel out` | `warning` (orange) |
| `canceled` | Return | `Cancel in` | `warning` (orange) |
| `completed` | Pickup/Return | `Completed` | `success` (vert) |
| `out` | Pickup/Return | `Out` | `primary` (bleu) |
| `new` | Pickup/Return | `New` | `info` (bleu clair) |
| `upcoming` | Pickup/Return | `Upcoming` | `default` (gris) |

### Exemples de Scénarios (Regular Bookings)

| Scénario | Statut Calculé | Label Pickup | Label Return |
|----------|---------------|--------------|--------------|
| Réservation bloquée | `blocked` | Blocked | Blocked |
| Réservation annulée | `canceled` | Cancel out | Cancel in |
| Date retour = il y a 3 jours | `completed` | Completed | Completed |
| Pickup = hier, Return = demain | `out` | Out | Out |
| Réservation créée aujourd'hui | `new` | New | New |
| Réservation créée il y a 5 jours, pickup dans 1 mois | `upcoming` | Upcoming | Upcoming |

---

## 2. Manual Bookings (Type = 'manual')

### Source des Données
- **Entité** : `App\Entity\Booking\ManualBooking`
- **Model** : `App\Model\Booking\ManualBookingInfo`
- **Repository** : `App\Repository\Booking\ManualBookingRepository`
- **Statut stocké dans** : `App\Entity\Booking\BookingStatus` (table séparée)

### Statuts Possibles

Fichier : `src/Entity/Booking/ManualBooking.php` (lignes 26-42)

| Constante          | Valeur        | Description              |
|--------------------|---------------|--------------------------|
| `STATUS_PENDING`   | `'pending'`   | En attente d'acceptation |
| `STATUS_ACCEPTED`  | `'accepted'`  | Acceptée                 |
| `STATUS_DECLINED`  | `'declined'`  | Refusée                  |
| `STATUS_CANCELLED` | `'cancelled'` | Annulée                  |
| `STATUS_COMPLETED` | `'completed'` | Terminée                 |
| `STATUS_UPCOMING`  | `'upcoming'`  | À venir                  |
| `STATUS_LAPSED`    | `'lapsed'`    | Expirée/Caduque          |
| `STATUS_COSED`     | `'closed'`    | cloturée                 |

**Total** : 7 statuts possibles

### Récupération du Statut

Fichier : `src/Model/Booking/ManualBookingInfo.php` (ligne 26)

```php
->setBookingStatus($booking->getBookingStatus() ? $booking->getBookingStatus()->getStatus() : 'pending')
```

Le statut provient de la table `BookingStatus` liée à la réservation, ou `'pending'` par défaut.

### Label de Statut Affiché

Les labels sont également transformés par `getBookingStatusLabel()` :

| Statut Stocké | ActionType | Label Affiché | Couleur |
|---------------|------------|---------------|---------|
| `pending`     | Pickup/Return | `Pending`     | `default` (gris) |
| `accepted`    | Pickup | `Out`         | `primary` (bleu) |
| `accepted`    | Return | `In`          | `primary` (bleu) |
| `declined`    | Pickup/Return | `Declined`    | `danger` (rouge) |
| `cancelled`   | Pickup | `Cancel out`  | `warning` (orange) |
| `cancelled`   | Return | `Cancel in`   | `warning` (orange) |
| `completed`   | Pickup/Return | `Completed`   | `success` (vert) |
| `upcoming`    | Pickup/Return | `Upcoming`    | `default` (gris) |
| `lapsed`      | Pickup/Return | `Lapsed`      | `warning` (orange) |
| `checked out` | Pickup/Return | `Checked out` | `success` (vert) |
| `checked in`  | Pickup/Return | `Checked in`  | `success` (vert) |
| `closed`      | Pickup/Return | `closed`      | `success` (vert) |

### Statuts Supplémentaires (BookingStatus entity)

Le système utilise également `checked out` et `checked in` qui ne sont **pas** dans `ManualBooking::ALL_STATUSES` mais sont gérés dans `BookingStatus` :

- `checked out` - Véhicule récupéré par le client (pickup effectué)
- `checked in` - Véhicule retourné par le client (return effectué)

### Exemples de Scénarios (Manual Bookings)

| Scénario             | Statut Stocké | Label Pickup | Label Return |
|----------------------|---------------|--------------|--------------|
| Nouvelle réservation | `pending`     | Pending      | Pending      |
| Réservation acceptée | `accepted`    | Out          | In           |
| Réservation refusée  | `declined`    | Declined     | Declined     |
| Réservation annulée  | `cancelled`   | Cancel out   | Cancel in    |
| Véhicule récupéré    | `checked out` | Checked out  | Checked out  |
| Véhicule retourné    | `checked in`  | Checked in   | Checked in   |
| Réservation expirée  | `lapsed`      | Lapsed       | Lapsed       |
| Réservation cloturée   | `closed`      | closed       | closed       |

---

## 3. Transformation des Labels (Pour les Deux Types)

Fichier : `src/Model/Booking/BookingInfo.php` (lignes 260-279)

La méthode `getBookingStatusLabel()` transforme certains statuts selon `actionType` :

```php
public function getBookingStatusLabel(): string
{
    $status = $this->getBookingStatus();

    // Transformation pour "accepted"
    if ($status === 'accepted') {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            $status = 'out';
        } else {
            $status = 'in';
        }
    }
    // Transformation pour "rejected"
    else if ($status === 'rejected') {
        $status = 'declined';
    }
    // Transformation pour "canceled"
    else if ($status === 'canceled') {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            $status = 'cancel out';
        } else {
            $status = 'cancel in';
        }
    }

    return ucfirst(strtolower($status));
}
```

---

## 4. Couleurs des Statuts

Fichier : `src/Service/Booking/MergedBookingService.php` (lignes 89-124)

La méthode statique `getStatusColor()` détermine la couleur du badge :

| Label                                                             | Classe Bootstrap | Couleur |
|-------------------------------------------------------------------|------------------|---------|
| `Rejected`, `Declined`, `Blocked`                                 | `label-danger` | Rouge |
| `Canceled`, `Lapsed`, `Cancel out`, `Cancel in`                   | `label-warning` | Orange/Jaune |
| `Completed`,`closed`, `Checked out`, `Checked in`                 | `label-success` | Vert |
| `Out`, `In`, `Accepted`, `Vehicle assigned`, `Vehicle unassigned` | `label-primary` | Bleu |
| `New`                                                             | `label-info` | Bleu clair |
| `Upcoming` (et défaut)                                            | `label-default` | Gris |

### Code de la Méthode

```php
public static function getStatusColor(string $itemStatus): string
{
    switch ($itemStatus) {
        case 'Rejected':
        case 'Declined':
        case 'Blocked':
            $bookingStatusColor = 'danger';
            break;
        case 'Canceled':
        case 'Lapsed':
        case 'Cancel out':
        case 'Cancel in':
            $bookingStatusColor = 'warning';
            break;
        case 'Completed':
        case 'Checked out':
        case 'Checked in':
        case 'Closed':
            $bookingStatusColor = 'success';
            break;
        case 'Out':
        case 'In':
        case 'Accepted':
        case 'Vehicle assigned':
        case 'Vehicle unassigned':
            $bookingStatusColor = 'primary';
            break;
        case 'New':
            $bookingStatusColor = 'info';
            break;
        case 'Upcoming':
        default:
            $bookingStatusColor = 'default';
            break;
    }
    return $bookingStatusColor;
}
```

---

## 5. Affichage dans le Template

Fichier : `templates/admin/page/bookings/planning/list.html.twig` (lignes 204-206)

```twig
<td class="booking-status">
    <span class="label label-table label-{{ item.bookingStatusColor }}">
        {{ item.bookingStatusLabel|capitalize }}
    </span>
</td>
```

- `item.bookingStatusLabel` - Le label transformé (Out, In, Cancel out, etc.)
- `item.bookingStatusColor` - La classe de couleur (danger, warning, success, etc.)

### Affichage du Nom du Renter selon le Type

Fichier : `templates/admin/page/bookings/planning/list.html.twig` (lignes 179-187)

```twig
<td class="renter">
    {% if item.renter %}
        {% if item.type == 'regular' %}
            {{ item.renter.lastName }} {{ item.renter.firstName }}
        {% else %}
            {{ item.renter.surname }} {{ item.renter.otherName }}
        {% endif %}
    {% endif %}
</td>
```

Les Regular Bookings utilisent `lastName`/`firstName`, les Manual Bookings utilisent `surname`/`otherName`.

---

## 6. Cycle de Vie Complet

### Regular Bookings (Automatique)

```
1. Création → new (si < 2 jours)
             → upcoming (si ≥ 2 jours)

2. Dates évoluent → out (si pickup passé)
                  → completed (si return passé)

3. Actions admin → canceled (si annulé)
                 → blocked (si bloqué)
```

### Manual Bookings (Géré manuellement)

```
1. Création → pending

2. Admin accepte → accepted
   └─ Affichage : Out (Pickup) / In (Return)

3. Admin refuse → declined

4. Véhicule récupéré → checked out

5. Véhicule retourné → checked in

6. Admin annule → cancelled
   └─ Affichage : Cancel out (Pickup) / Cancel in (Return)

7. Date expirée → lapsed
```

---

## 7. Différences Clés entre Regular et Manual

| Aspect | Regular Bookings | Manual Bookings |
|--------|------------------|-----------------|
| **Source** | WordPress (legacy) | Base CRM (nouvelle) |
| **Calcul du statut** | Dynamique (basé sur dates et flags) | Stocké en base (table `BookingStatus`) |
| **Nombre de statuts** | 6 (blocked, canceled, completed, out, new, upcoming) | 7 + 2 (pending, accepted, declined, cancelled, completed, upcoming, lapsed + checked out/in) |
| **Modification** | Read-only (données legacy) | Modifiable par admin |
| **Workflow** | Automatique | Manuel avec approbation |
| **Champs renter** | `lastName`, `firstName` | `surname`, `otherName` |
| **Route edit** | `admin_bookings_edit` | `admin_manual_booking_edit` |

---

## 8. Actions Disponibles par Statut et Type

Voir `templates/admin/page/bookings/planning/_actions_column.html.twig`

### Pour actionType = "Pickup"

| Statut                     | Regular | Manual | Actions |
|----------------------------|---------|--------|---------|
| `pending`                  | ❌ | ✅ | View, Edit, Accept, Reject |
| `accepted` (sans véhicule) | ✅ | ✅ | View, Edit, Assign, Cancel, Send notifications |
| `accepted` (avec véhicule) | ✅ | ✅ | View, Edit, Unassign, Cancel, Send notifications |
| `checked out`              | ❌ | ✅ | View, Send PDF/QR, Send notifications |
| `checked in`               | ❌ | ✅ | View, Send PDF/QR, Send notifications |
| `canceled`                 | ✅ | ✅ | View, Accept (réactiver) |
| `lapsed`                   | ❌ | ✅ | View, Edit, Cancel |
| `blocked`                  | ✅ | ❌ | (Même que canceled) |
| `completed`                | ✅ | ✅ | (Même que checked in) |
| `new`                      | ✅ | ❌ | (Même que accepted) |
| `upcoming`                 | ✅ | ✅ | (Même que accepted) |
| `closed`                   | ✅ | ✅ | (Même que checked in) |

### Pour actionType = "Return"

| Statut | Regular | Manual | Actions |
|--------|---------|--------|---------|
| `pending` | ❌ | ✅ | Désactivé |
| `accepted` (checkout fait) | ✅ | ✅ | View, Edit, Send notifications |
| `accepted` (pas checkout) | ✅ | ✅ | Désactivé |
| `checked in` | ❌ | ✅ | View, Send PDF/QR, Send notifications |
| `canceled` | ✅ | ✅ | Désactivé |
| `lapsed` | ❌ | ✅ | Désactivé |

---

## 9. Filtres Disponibles

Fichier : `src/Controller/Admin/Booking/PlanningController.php` (lignes 131)

```php
$bookingStatusOptions = ManualBooking::ALL_STATUSES;
```

Le filtre "Booking Status" utilise les statuts de `ManualBooking::ALL_STATUSES` :
- pending
- accepted
- declined
- cancelled
- completed
- upcoming
- lapsed

**Note** : Les Regular Bookings peuvent avoir des statuts différents (blocked, new, out) qui ne sont pas dans cette liste de filtres.

---

## 10. Résumé des Statuts Possibles

### Tous les Statuts Uniques (Regular + Manual)

| Statut        | Source | Affiché Comme | Couleur |
|---------------|--------|---------------|---------|
| `pending`     | Manual | Pending | Gris |
| `accepted`    | Manual | Out (Pickup) / In (Return) | Bleu |
| `declined`    | Manual | Declined | Rouge |
| `cancelled`   | Manual | Cancel out / Cancel in | Orange |
| `completed`   | Both | Completed | Vert |
| `upcoming`    | Both | Upcoming | Gris |
| `lapsed`      | Manual | Lapsed | Orange |
| `checked out` | Manual | Checked out | Vert |
| `checked in`  | Manual | Checked in | Vert |
| `blocked`     | Regular | Blocked | Rouge |
| `canceled`    | Regular | Cancel out / Cancel in | Orange |
| `out`         | Regular | Out | Bleu |
| `new`         | Regular | New | Bleu clair |
| `closed`      | Both | Completed | Vert |

**Total** : 13 statuts uniques

---

## Fichiers Impliqués

### Backend
- `src/Entity/Booking/ManualBooking.php` - Statuts Manual
- `src/Entity/Booking/BookingStatus.php` - Stockage des statuts
- `src/Legacy/Entity/Booking/Booking.php` - Entité Regular (WordPress)
- `src/Model/Booking/BookingInfo.php` - Classe abstraite
- `src/Model/Booking/RegularBookingInfo.php` - Model Regular
- `src/Model/Booking/ManualBookingInfo.php` - Model Manual
- `src/Service/Booking/MergedBookingService.php` - Service de fusion
- `src/Controller/Admin/Booking/PlanningController.php` - Contrôleur

### Frontend
- `templates/admin/page/bookings/planning/list.html.twig` - Template principal
- `templates/admin/page/bookings/planning/_actions_column.html.twig` - Actions par statut

---

**Dernière mise à jour** : 2025-11-08
**Auteur** : Documentation générée par Claude Code