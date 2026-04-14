# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

iDrive CRM is a **vehicle rental management system** built on **Symfony 4.4** with a **Vue.js 2** frontend. It manages the complete rental lifecycle: booking creation, vehicle assignment, pickup/return processing, payment collection, and notification delivery. The system serves four distinct user roles (Admin, Renter, Vendor, Rep) with separate interfaces and workflows.

## Technology Stack

- **Backend**: Symfony 4.4 (PHP 7.1.3+), Doctrine ORM 2.10, MySQL 5.7+
- **Frontend**: Vue.js 2.5+, Stimulus 3.0, Webpack Encore
- **PDF Generation**: DOMPDF 3.1, KNP Snappy (wkhtmltopdf)
- **Notifications**: Twilio SDK 8.7 (WhatsApp), Symfony Mailer
- **Testing**: PHPUnit 8.5

## Common Commands

### Development

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Build assets for development (with source maps)
npm run dev

# Watch mode (auto-rebuild on file changes)
npm run watch

# Build for production (minified, versioned)
npm run build

# Start development server
npm run dev-server
```

### Database

```bash
# Run migrations
php bin/console doctrine:migrations:migrate

# Generate a new migration after entity changes
php bin/console make:migration

# Load fixtures (seed test data)
php bin/console doctrine:fixtures:load

# Import legacy WordPress database (for development)
docker exec -i crm_idrive_db mysql -u root --password=root wp_drive < idrive_wp.sql
```

### Testing

```bash
# Run all tests
php bin/phpunit

# Run specific test file
php bin/phpunit tests/Repository/Vehicle/VehicleRepositoryTest.php

# Run with coverage
php bin/phpunit --coverage-html coverage/
```

### Code Quality

```bash
# Lint JavaScript
npx eslint assets/

# Clear Symfony cache
php bin/console cache:clear
```

### Docker

```bash
# Start containers (MySQL, phpMyAdmin)
docker-compose up -d

# Stop containers
docker-compose down
```

## Architecture

### Dual Database Setup

The application uses **two separate databases**:

1. **Primary CRM Database** (`crm`) - Main application data
   - Managed via `default` entity manager
   - All new bookings, vehicles, users, payments

2. **Legacy WordPress Database** (`wp_drive`) - Historical data
   - Managed via `wp` entity manager (read-only)
   - Accessed via entities in `src/Legacy/Entity/` and `src/Wp/Entity/`
   - Connected through `HasLegacyRelationInterface`

When working with legacy data, always use the appropriate entity manager and never attempt write operations.

### Two Booking Types

The system handles two distinct booking types with different workflows:

1. **Regular Bookings** - Created from external systems/API
   - Provider: `RegularBookingInfoProvider`
   - Validators: `RegularBookingPickupValidator`, `RegularBookingCheckinValidator`
   - Payment Initializer: `RegularBookingPaymentItemInitializer`

2. **Manual Bookings** - Created in admin interface
   - Entity: `ManualBooking`
   - Provider: `ManualBookingInfoProvider`
   - Validators: `ManualBookingPickupValidator`, `ManualBookingCheckinValidator`
   - Payment Initializer: `ManualBookingPaymentItemInitializer`

The **resolver pattern** automatically selects the correct implementation at runtime based on booking type. When adding new booking-related features, check if separate logic is needed for each type.

### Service Architecture Patterns

#### Resolver/Strategy Pattern

Services use **tagged service injection** for runtime polymorphism:

```yaml
# services.yaml example
App\Service\Booking\Provider\RegularBookingInfoProvider:
    tags: ['app.booking_info_provider']

App\Service\Booking\Resolver\BookingInfoResolver:
    arguments:
        $providers: !tagged app.booking_info_provider
```

Common resolver tags:
- `app.booking_info_provider` - Booking type handlers
- `app.payment_item_initializer` - Payment initialization strategies
- `app.pickup_validator` - Pickup validation rules
- `app.checkin_validator` - Return/check-in validation rules
- `app.notification_channel` - Notification delivery channels
- `app.interface_provider` - UI interface providers (admin/renter/vendor/rep)

When creating new implementations, register them with the appropriate tag.

#### Manager Pattern

Business logic is encapsulated in manager services:
- `SaveBookingManager` - Booking persistence
- `RetrieveBookingManager` - Booking retrieval with relationships
- `PaymentManager` - Payment processing
- `RenterManager` - Renter data operations

Managers coordinate between repositories, validators, and domain entities.

### Multi-Interface Architecture

The application serves **four user roles** with separate routing, controllers, and templates:

| Role | Path Prefix | Controllers | Templates | User Provider |
|------|-------------|-------------|-----------|---------------|
| Admin | `/admin` | `src/Controller/Admin/` | `templates/admin/` | Default (User entity) |
| Renter | `/renter` | `src/Controller/Renter/` | `templates/renter/` | `RenterUserProvider` (legacy WP) |
| Vendor | `/vendor` | `src/Controller/Vendor/` | `templates/vendor/` | `VendorUserProvider` |
| Rep | `/rep` | `src/Controller/Rep/` | `templates/rep/` | Default (User entity) |

Each interface has its own firewall in `config/packages/security.yaml` with custom authenticators.

### Frontend Architecture

#### Vue.js Integration

- **Delimiters**: `[{ }]` (to avoid Twig conflicts)
- **Main App**: `assets/app.js` → Mounts to admin/vendor/rep interfaces
- **Booking Form**: `assets/manual-booking-form.js` → Standalone booking modal

Components communicate via:
- Props (parent → child)
- Events (child → parent via `$emit`)
- Axios for API calls (centralized in `assets/plugins/`)

#### Stimulus Controllers

Lightweight interactivity for non-Vue interfaces:
- Located in `assets/controllers/`
- Auto-discovered via `assets/bootstrap.js`
- Use `data-controller`, `data-action`, `data-target` attributes

#### Asset Build

Two entry points in `webpack.config.js`:
1. `app` - Main application bundle
2. `manual-booking-form` - Booking modal bundle

Output: `public/build/` (versioned in production)

### Validation Strategy

Validators implement interfaces and are resolved at runtime:

**Pickup Validators** (`PickupValidatorInterface`):
- Validate pickup prerequisites (documents, payment, vehicle availability)
- Resolved via `PickupValidatorResolver`

**Check-in Validators** (`CheckinValidatorInterface`):
- Validate return conditions (damage, mileage, payment settlement)
- Resolved via `CheckinValidatorResolver`

Both have separate implementations for regular vs manual bookings.

### Notification System

Notifications are dispatched through **channels** implementing `NotificationChannelInterface`:

- `JobAssignmentWhatsAppChannel` / `JobAssignmentEmailChannel` - Job assignments to reps
- `PlanningWhatsAppChannel` / `PlanningEmailChannel` - Planning notifications
- `PaymentLinkWhatsAppChannel` / `PaymentLinkEmailChannel` - Payment collection

The `NotificationChannelResolver` selects appropriate channels based on event type and user preferences.

## Key Business Workflows

### Booking Lifecycle

```
1. CREATION
   ├─ Regular Booking (external API/system)
   └─ Manual Booking (admin creates in interface)

2. VEHICLE ASSIGNMENT
   ├─ Check availability via VehicleOccupation
   ├─ Avoid blocking periods (VehicleBlockingPeriod)
   └─ Update vehicle status

3. PICKUP
   ├─ Validate via PickupValidator
   ├─ Document condition (photos, notes)
   ├─ Collect payment/deposit
   └─ Create Pickup entity

4. RENTAL PERIOD
   ├─ Vehicle status: 'booked'
   └─ Job assignments to reps

5. RETURN
   ├─ Validate via CheckinValidator
   ├─ Document condition (damage, mileage)
   ├─ Calculate final charges
   ├─ Process payment settlement
   └─ Create Returns entity

6. CLOSURE
   ├─ Generate invoice (InvoiceNumberGeneratorService)
   ├─ Send payment link if balance due
   └─ Free vehicle for next booking
```

### Vehicle Status Management

Vehicle statuses (in `src/Entity/Vehicle/Vehicle.php`):
- `free` - Available for booking
- `partially_free` - Partially available (some dates blocked)
- `booked` - Currently rented
- `blocked` - Temporarily unavailable (maintenance)
- `out_of_service` - Permanently unavailable

The `VehicleOccupationListener` automatically updates occupation records on booking changes.

### Payment Processing

1. **Payment Items** initialized via strategy pattern (`PaymentItemInitializer`)
2. **Invoice Number** generated (`InvoiceNumberGeneratorService`)
3. **Payment Link** created for online collection (`PaymentLinkService`)
4. **Notifications** sent via WhatsApp/Email with payment link
5. **Transaction** recorded in `Payment` entity

Payments support partial/split payments (multiple payment records per booking).

## Important Conventions

### Entity Relationships

- **One-to-One**: `Booking ↔ Pickup`, `Booking ↔ Returns`, `Booking ↔ Payment`
- **One-to-Many**: `Booking ← Driver`, `Supplier ← Vehicle`, `User ← JobAssignment`
- Relationships use **UUID** as primary keys (auto-generated via `UuidSubscriber`)

### Traits

Common entity traits:
- `TimeTraceableTrait` - Adds `created_at`/`updated_at` timestamps
- `UrlGeneratorAwareTrait` - Injects URL generation into services

### Naming Conventions

- **Controllers**: `{Domain}Controller.php` (e.g., `BookingController`, `VehicleController`)
- **Repositories**: `{Entity}Repository.php`
- **Services**: `{Purpose}Manager|Service|Resolver.php`
- **Forms**: `{Entity}FormType.php`
- **Validators**: `{Purpose}Validator.php` implementing appropriate interface
- **DTOs**: `{Purpose}DTO.php`

### Code Organization

- **By domain**: Entities, repositories, services organized by business domain (Booking, Vehicle, Payment, etc.)
- **By interface**: Controllers and templates organized by user interface (Admin, Renter, Vendor, Rep)
- **By responsibility**: Clear separation between controllers (HTTP), services (business logic), repositories (data access)

## Development Workflow

### Adding a New Feature

1. **Entities**: Create/modify in `src/Entity/`, generate migration
2. **Repository**: Add custom queries in corresponding repository
3. **Service**: Implement business logic in `src/Service/`
4. **Form**: Create form type in `src/Form/` if needed
5. **Controller**: Add endpoint in appropriate interface controller
6. **Template**: Create Twig template with Vue mount point if needed
7. **Frontend**: Add Vue component in `assets/components/` if needed
8. **Tests**: Write PHPUnit tests in `tests/`

### Modifying Booking Logic

If the change affects booking processing:
1. Check if it applies to **both** regular and manual bookings
2. If type-specific, create separate implementations
3. Tag services appropriately for resolver pattern
4. Update validators if validation rules change
5. Test both booking flows

### Working with Legacy Data

When accessing WordPress data:
1. Use entities in `src/Legacy/Entity/` or `src/Wp/Entity/`
2. Access via `wp` entity manager (not `default`)
3. Never write to legacy database
4. Use `ManualBookingImportService` for importing legacy bookings
5. Check for `HasLegacyRelationInterface` on related entities

## Environment Variables

Key variables in `.env`:

```bash
APP_ENV=dev                    # dev, test, prod
DATABASE_URL=                  # Primary CRM database
WP_DATABASE_URL=               # Legacy WordPress database
WKHTMLTOPDF_PATH=              # PDF generation binary path
TWILIO_ACCOUNT_SID=            # WhatsApp notifications
TWILIO_AUTH_TOKEN=
TWILIO_WHATSAPP_NUMBER=
MAILER_URL=                    # Email notifications
```

## Git Workflow

- **Main Branch**: `master`
- **Pre-production**: `preprod` (current development branch)
- Recent focus: Booking date changes, pickup/return workflows, manual booking enhancements

## Additional Notes

### Custom Doctrine Functions

Custom DQL functions available (registered in `config/packages/doctrine.yaml`):
- `MONTH()`, `YEAR()`, `DATE()` - MySQL date functions
- `JSON_CONTAINS()` - JSON field querying

### File Uploads

File handling via **Vich Uploader Bundle**:
- Configuration: `config/packages/vich_uploader.yaml`
- Upload mappings for documents, vehicle images, etc.
- Storage abstraction via **Flysystem**

### Console Commands

Custom commands in `src/Command/` - run with:
```bash
php bin/console app:your-command
```

### Deployment

Production deployment via `deploy.sh`:
1. `composer install --no-dev --optimize-autoloader`
2. `npm run build`
3. Database migrations (automatic via `symfony-cmd`)
4. Cache clear and asset installation