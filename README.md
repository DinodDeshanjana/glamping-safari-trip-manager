# Sri Lanka Yala Safari — Glamping & Wildlife Safari Trip Management System

A complete, production-ready web application built with **PHP 8+ (vanilla, no framework)** and **MySQL 8** for a glamping and wildlife safari operator in Sri Lanka (Yala National Park). Customers book glamping tents, wildlife safaris and meal plans through a guided wizard; staff and administrators manage availability, resources, payments and operations.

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
- Booking dashboard with statuses and cancellation
- Pricing engine: seasonal multipliers, per-night accommodation, per-guest safari pricing, recurring meals, promo codes (percent/fixed/minimum nights), configurable deposit percentage

### Staff
- **Front Office Officer**: dashboard of today's check-ins/check-outs, check-in, check-out with invoice generation, balance payment recording, walk-in bookings, printable invoice
- **Operations Coordinator**: combined safari + meals role — dispatch dashboard of scheduled safaris, manual guide/vehicle assignment with date + time-slot conflict detection (a guide/vehicle can only be on one safari per slot), plus full meal plan management
- **Finance Officer**: dashboard of pending slip-uploaded payments, verify/reject with bank evidence image, revenue reports (verified totals, monthly revenue, deposit collection)

### Admin (System Administrator)
- Dashboard with bookings, payments and settings (deposit %, tax rate, extra-guest fee, currency)
- Full CRUD: tent types, tents, safari packages, meal plans, seasonal pricing, promotions, users (with role assignment)
- Payment override workflow for stale (older than 24h) pending payments
- Booking cancellation with automatic resource release

## Technology Stack

- PHP 8.0+ (no Composer dependencies required; PSR-4-style autoloader with fallback)
- MySQL 8 (PDO, prepared statements)
- Tailwind CSS via CDN, vanilla JS
- Custom minimal router, MVC-style controllers, models, services and middleware

## Requirements

- PHP >= 8.0 with `pdo_mysql`, `fileinfo`, `gd` (optional) extensions
- MySQL >= 8.0
- Any Apache/Nginx/`php -S` setup where the document root points at `public/`

## Installation (WAMP / XAMPP / LAMP)

1. Copy the project into your web root, e.g. `C:\wamp64\www\Web-Based Glamping and Wildlife Safari Trip Management System`.
2. Create the database and import the schema (includes demo seed data):
   ```
   mysql -u root -p
   CREATE DATABASE yala_safari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit;
   mysql -u root -p yala_safari < database/schema.sql
   ```
   (Windows: use `Get-Content -Raw database\schema.sql | mysql -u root yala_safari` — do **not** use `source` from inside paths containing spaces.)
3. Configure the database connection: copy `.env.example` to `.env` and adjust:
   ```
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=yala_safari
   DB_USER=root
   DB_PASS=
   ```
4. Point your web server at the **`public/`** directory (never the project root).
   - Apache vhost: `DocumentRoot "C:/wamp64/www/Web-Based Glamping and Wildlife Safari Trip Management System/public"`
   - Or run PHP's built-in server from the project root:
     ```
     php -S 127.0.0.1:8000 -t public public/index.php
     ```
5. Ensure `storage/uploads/payment_slips/` is writable (payment-slip uploads are stored there; paths are never exposed via URL).
6. Open the site. Default demo accounts (all passwords are bcrypt-hashed in the seed data):

   | Role                  | Email                          | Password     |
   |-----------------------|--------------------------------|--------------|
   | System Administrator  | `admin@srilankayalasafari.lk`  | `Admin@123`  |
   | Front Office Officer  | `frontoffice@demo.lk`          | `Demo@123`   |
   | Operations Coordinator | `operations@demo.lk`           | `Demo@123`   |
   | Finance Officer       | `finance@demo.lk`              | `Demo@123`   |
   | Customer              | `customer@demo.lk`             | `Customer@123` |

## Demo Workflows (with seeded data)

1. **Customer**: log in → create a booking for `2026-09-05` to `2026-09-07` (Standard Safari Tent is free) → add the Morning Safari + a meal plan → apply promo code `WILD10` (10% off, min 2 nights) → confirm → upload any image as the deposit slip → wait for finance verification.
2. **Finance Officer**: the pending slip payment appears on the dashboard → Verify → booking becomes `confirmed`, tent marked occupied.
3. **Operations Coordinator**: assign a guide and vehicle to the scheduled safaris; also create/edit meal plans under **Meal Plans**; trying to assign the same guide to a second safari in the same date/slot is rejected.
4. **Front Office**: booking `BK2026081602` checks in today → check in, then check out (invoice generated automatically), record the balance payment.
5. **Admin**: manage everything in the `/admin` area; the seeded payment for `BK2026082001` is older than 24h so the payment can be overridden there.

## Project Structure

```
├── public/                  # Web root (only public files)
│   ├── index.php            # Front controller + route table
│   └── .htaccess            # Apache rewrites to index.php
├── src/
│   ├── config/config.php    # .env loader
│   ├── Core/                # Database, Router, Controller, Model
│   ├── Helpers/functions.php# sessions, CSRF, auth, views, formatting
│   ├── Middleware/          # AuthMiddleware, RoleMiddleware
│   ├── Models/              # 22 models (1 per table)
│   ├── Services/            # PricingEngine, AvailabilityEngine,
│   │                        # ResourceAllocationService, BookingService
│   └── Controllers/         # Auth, Home, Customer\Booking,
│                            # Staff\*, Admin\*
├── templates/               # Views (layouts, customer, staff, admin)
├── database/schema.sql      # Full schema + demo seed data
├── storage/uploads/payment_slips/  # Uploaded payment evidence
├── .env.example             # Copy to .env
└── composer.json            # Optional autoloader (not required to run)
```

## Key Business Rules

- **Pricing**: accommodation = nightly rate x nights x seasonal multiplier; safaris = price per guest x guests x seasonal multiplier; meals = price x nights x guests (no seasonal multiplier for recurring plans). Promo codes are applied before the deposit is computed.
- **Deposit**: 30% of the total by default (configurable in Admin → Settings). Deposit payment must be verified (slip + finance/admin review) before the booking is confirmed.
- **Availability**: a tent is unavailable if any non-cancelled booking (pre-booking through completed) overlaps its date range; the wizard re-checks availability at confirmation to prevent double-booking.
- **Resource allocation**: a guide/vehicle may only be assigned to one safari per date + time slot.
- **Cancellation**: cancelling a booking releases its tent immediately (safaris are marked cancelled).

## Security

- PDO prepared statements everywhere (SQL injection safe)
- Session-based CSRF tokens on all POST forms
- Bcrypt password hashing; role-based access via middleware
- Uploads validated by MIME type/extension and stored outside the web root
- XSS-safe output (`e()` helper escapes all dynamic HTML)
