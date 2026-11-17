# Sri Lanka Yala Safari — Glamping & Wildlife Safari Trip Management System

A complete, production-ready web application built with **PHP (vanilla, no framework)** and **MySQL 8** for a glamping and wildlife safari operator in Sri Lanka (Yala National Park). Customers book glamping tents, wildlife safaris and meal plans through a guided wizard and receive in-app/email updates; staff and administrators manage availability, resources, payments and operations.

## Features

### Customer
- Browse tent types and check live availability by date range (`/search`)
- Guided 6-step booking wizard:
  1. Choose dates, guests and tent type/tent
  2. Add safari packages (morning/evening slots) and meal plans
  3. Enter guest details (passport/NIC, nationality, dietary needs)
  4. Review the full price breakdown, apply promo codes, confirm
  5. Upload the bank deposit payment slip
  6. Confirmation page with booking reference
- Booking dashboard with statuses, cancellation (with reason), re-upload of payment slip, invoice view and profile management (`/profile`)
- In-app notification centre (`/notifications`) with unread badge and mark-as-read
- Pricing engine: seasonal multipliers, per-night accommodation, per-guest safari pricing, recurring meals, promo codes (percent/fixed/minimum nights), configurable deposit percentage

### Staff
- **Front Office Officer**: dashboard of today's check-ins/check-outs, check-in, check-out with invoice generation, balance payment recording, walk-in bookings, printable invoice — plus arrivals/departures/in-house lists, a tent status board, booking search and reports
- **Operations Coordinator**: combined safari + meals role — an **Operations Center** opening page with two equal workstreams (Safari Operations and Meal Operations), a prioritised action list, a single dispatch queue with date/status filters, daily report, manual guide/vehicle assignment with date + time-slot conflict detection (a guide/vehicle can only be on one safari per slot), full meal plan management **and vehicle fleet CRUD**
- **Finance Officer**: dashboard of pending slip-uploaded payments, verify/reject with bank evidence image, payment ledger, refund recording for cancelled bookings, revenue reports (verified totals, monthly revenue, deposit collection)

### Everyone
- Email notifications (booking confirmation, payment verification, cancellation, etc.) via PHPMailer + SMTP, with duplicate prevention and an admin-visible email log

### Admin (System Administrator)
- Dashboard with bookings, payments and settings (deposit %, tax rate, extra-guest fee, currency)
- Full CRUD: tent types, tents, safari packages, meal plans, seasonal pricing, promotions, users (with role assignment and deactivate/reactivate instead of destructive delete) — with **multi-image gallery upload** for tent types, safari packages and meal plans
- Payment verification for any pending payment (Finance is the primary verifier; admin can verify or reject at any time as a fallback)
- Safari Dispatch (`/admin/dispatch`) with the same vehicle/capacity/slot-conflict rules as the Operations Coordinator, plus per-booking assignment pages — the administrator never leaves the admin layout
- Booking cancellation with automatic resource release
- Email log viewer

## Technology Stack

- PHP 7.4+ (8.0+ recommended; vanilla, no framework) with Composer for the PSR-4 autoloader and **PHPMailer**
- MySQL 8 (PDO, prepared statements)
- Tailwind CSS via CDN, vanilla JS
- Custom minimal router, MVC-style controllers, models, services and middleware

## Requirements

- PHP >= 7.4 (8.0+ recommended) with `pdo_mysql`, `fileinfo`, `mbstring` extensions (`gd` optional)
- Composer (to install PHPMailer)
- MySQL >= 8.0
- Any Apache/Nginx/`php -S` setup where the document root points at `public/`

## Installation (WAMP / XAMPP / LAMP)

1. Copy the project into your web root, e.g. `C:\wamp64\www\Web-Based Glamping and Wildlife Safari Trip Management System`.
2. Install dependencies:
   ```
   composer install
   ```
3. Create the database and import **one** file — use `database/yala_safari_FULL_IMPORT.sql` (schema + all migrations + demo seed data merged):
   ```
   mysql -u root -p
   CREATE DATABASE yala_safari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit;
   mysql -u root -p yala_safari < database/yala_safari_FULL_IMPORT.sql
   ```
   Alternatively import `database/schema.sql` directly.
4. Configure the database connection: copy `.env.example` to `.env` and adjust:
   ```
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=yala_safari
   DB_USER=root
   DB_PASS=
   ```
5. Point your web server at the **`public/`** directory (never the project root).
   - Apache vhost: `DocumentRoot "C:/wamp64/www/Web-Based Glamping and Wildlife Safari Trip Management System/public"`
   - Or run PHP's built-in server from the project root:
     ```
     php -S 127.0.0.1:8000 -t public public/index.php
     ```
6. Ensure `storage/uploads/` is writable (payment-slip and gallery uploads are stored there; paths are never exposed via URL).
7. Open the site. Default demo accounts (all passwords are bcrypt-hashed in the seed data):

   | Role                  | Email                          | Password     |
   |-----------------------|--------------------------------|--------------|
   | System Administrator  | `admin@srilankayalasafari.lk`  | `Admin@123`  |
   | Front Office Officer  | `frontoffice@demo.lk`          | `Demo@123`   |
   | Operations Coordinator | `operations@demo.lk`           | `Demo@123`   |
   | Finance Officer       | `finance@demo.lk`              | `Demo@123`   |
   | Customer              | `customer@demo.lk`             | `Customer@123` |

## Demo Workflows (clean database — no bookings seeded)

The database ships with login accounts, tent types, tents, safari packages, meal plans, vehicles, promotions, seasonal pricing and settings — but **no bookings or payments**, so the client starts with a clean transaction history. Run the full workflow from scratch:

1. **Customer**: log in as `customer@demo.lk` → create a booking for any future date range (the Standard Safari Tent is free) → add the Morning Safari + a meal plan → apply promo code `WILD10` (10% off, min 2 nights) → confirm → upload any image as the deposit slip → wait for finance verification.
2. **Finance Officer**: the pending slip payment appears on the dashboard → Verify → booking becomes `confirmed`, tent marked occupied.
3. **Operations Coordinator**: assign a guide and vehicle to the scheduled safaris; also create/edit meal plans under **Meal Plans**; trying to assign the same guide to a second safari in the same date/slot is rejected.
4. **Front Office**: the confirmed booking checks in on its check-in date → check in, then check out (invoice generated automatically), record the balance payment.
5. **Admin**: manage everything in the `/admin` area; pending payment slips are listed at **Payments** with the booking age, and the admin can verify or reject any of them (Finance remains the primary verifier). Safari dispatch is available at **Safari Dispatch** (`/admin/dispatch`) using the same allocation rules as the Operations Coordinator.

## Project Structure

```
├── public/                  # Web root (only public files)
│   ├── index.php            # Front controller + route table
│   └── .htaccess            # Apache rewrites to index.php
├── src/
│   ├── Config/config.php    # .env loader
│   ├── Core/                # Database, Router, Controller, Model
│   ├── Helpers/functions.php# sessions, CSRF, auth, views, formatting
│   ├── Middleware/          # AuthMiddleware, RoleMiddleware
│   ├── Models/              # 27 models (1 per table)
│   ├── Services/            # PricingEngine, AvailabilityEngine,
│   │                        # ResourceAllocationService, DispatchService, BookingService,
│   │                        # CancellationPolicyService, EmailService,
│   │                        # NotificationService
│   └── Controllers/         # Auth, Home, Notification, Customer\Booking,
│                            # Staff\*, Admin\*
├── templates/               # Views (layouts, customer, staff, admin)
├── database/
│   ├── yala_safari_FULL_IMPORT.sql  # Schema + all migrations + clean seed data (import this one)
│   ├── schema.sql           # Base schema + clean seed data
│   ├── clear_old_data.sql   # Utility: wipe bookings/payments, keep accounts & catalog
│   └── migrations/          # Incremental migrations for existing installations
├── storage/
│   ├── uploads/             # Payment slips & gallery images
│   ├── logs/                # Application logs
│   └── backups/             # DB backups
├── tests/test_email_system.php  # Manual email system test script
├── .env.example             # Copy to .env
└── composer.json            # Autoloader + PHPMailer dependency
```

## Key Business Rules

- **Pricing**: accommodation = nightly rate x nights x seasonal multiplier; safaris = price per guest x guests x seasonal multiplier; meals = price x nights x guests (no seasonal multiplier for recurring plans). Promo codes are applied before the deposit is computed.
- **Deposit**: 30% of the total by default (configurable in Admin → Settings). Deposit payment must be verified (slip + finance/admin review) before the booking is confirmed.
- **Availability**: a tent is unavailable if a non-cancelled booking overlaps its date range. Wizard holds (`pre_booking`) and post-confirmation payment windows (`payment_pending`) only block while their `expires_at` deadline is in the future; expired holds are released automatically.
- **Resource allocation**: a guide/vehicle may only be assigned to one safari per date + time slot.
- **Cancellation policy**: refund eligibility depends on hours until check-in — more than 48h = 100% deposit refund, 24–48h = 50% partial refund, less than 24h = non-refundable. Finance records approved refunds against the booking.
- **Expiration & concurrency**: the booking wizard holds a tent for 20 minutes; after step 5 the customer has 24 hours to upload the deposit slip before the hold is released. Confirmation and finance verification both re-check availability inside a DB transaction to prevent double-booking races.
- **Checkout & invoicing**: the front desk settles the outstanding balance by default, or explicitly releases the guest with a balance (Finance is notified). Invoice numbers are allocated once per booking from a race-safe daily sequence (`INV-YYYYMMDD-NNN`), so re-opening checkout never burns a number.
- **User accounts**: accounts with booking/payment history are deactivated instead of deleted, preserving invoices and audit data. Deactivated users cannot sign in (existing sessions are revoked on their next request) and can be reactivated by an administrator. The last active System Administrator cannot be deactivated or demoted.

## Notifications & Email

- Every meaningful event (booking submitted/confirmed, payment rejected, booking cancelled, check-in reminder) creates an **in-app notification** for the customer and/or staff role.
- The same events trigger **HTML emails** through PHPMailer over SMTP (Gmail-ready), guarded by a duplicate-prevention log (`email_logs` table). Configure SMTP credentials in `src/Services/EmailService.php` or your environment before relying on live delivery.

## Security

- PDO prepared statements everywhere (SQL injection safe)
- Session-based CSRF tokens on all POST forms
- Bcrypt password hashing; role-based access via middleware
- Uploads validated by MIME type/extension and stored outside the web root
- XSS-safe output (`e()` helper escapes all dynamic HTML)
