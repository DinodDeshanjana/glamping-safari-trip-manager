<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;

Config::load();
$db = Database::instance();

echo "=== APPLYING DATABASE INTEGRITY HARDENING MIGRATION ===\n";

// 1. Foreign Key RESTRICT on payments
try {
    $db->pdo()->exec("ALTER TABLE `payments` DROP FOREIGN KEY `fk_payments_booking`");
    $db->pdo()->exec("ALTER TABLE `payments` ADD CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT");
    echo "[OK] fk_payments_booking updated to ON DELETE RESTRICT.\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] fk_payments_booking: " . $e->getMessage() . "\n";
}

// 2. Foreign Key RESTRICT on invoices
try {
    $db->pdo()->exec("ALTER TABLE `invoices` DROP FOREIGN KEY `fk_invoices_booking`");
    $db->pdo()->exec("ALTER TABLE `invoices` ADD CONSTRAINT `fk_invoices_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE RESTRICT");
    echo "[OK] fk_invoices_booking updated to ON DELETE RESTRICT.\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] fk_invoices_booking: " . $e->getMessage() . "\n";
}

// 3. Unique key on vehicles.license_plate
try {
    $db->pdo()->exec("ALTER TABLE `vehicles` ADD UNIQUE KEY `uq_vehicles_license_plate` (`license_plate`)");
    echo "[OK] Added UNIQUE KEY uq_vehicles_license_plate on vehicles(license_plate).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] uq_vehicles_license_plate: " . $e->getMessage() . "\n";
}

// 4. CHECK constraint on bookings (check_in < check_out)
try {
    $db->pdo()->exec("ALTER TABLE `bookings` ADD CONSTRAINT `chk_booking_dates` CHECK (`check_in` < `check_out`)");
    echo "[OK] Added CHECK constraint chk_booking_dates on bookings(check_in < check_out).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] chk_booking_dates: " . $e->getMessage() . "\n";
}

// 5. CHECK constraint on bookings amounts
try {
    $db->pdo()->exec("ALTER TABLE `bookings` ADD CONSTRAINT `chk_bookings_amounts` CHECK (`total_amount` >= 0 AND `deposit_amount` >= 0 AND `balance_amount` >= 0)");
    echo "[OK] Added CHECK constraint chk_bookings_amounts on bookings.\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] chk_bookings_amounts: " . $e->getMessage() . "\n";
}

// 6. CHECK constraint on payments amount
try {
    $db->pdo()->exec("ALTER TABLE `payments` ADD CONSTRAINT `chk_payments_amount` CHECK (`amount` > 0)");
    echo "[OK] Added CHECK constraint chk_payments_amount on payments(amount > 0).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] chk_payments_amount: " . $e->getMessage() . "\n";
}

// 7. CHECK constraint on invoices amounts
try {
    $db->pdo()->exec("ALTER TABLE `invoices` ADD CONSTRAINT `chk_invoices_amounts` CHECK (`total_amount` >= 0 AND `tax_amount` >= 0)");
    echo "[OK] Added CHECK constraint chk_invoices_amounts on invoices.\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] chk_invoices_amounts: " . $e->getMessage() . "\n";
}

// 8. CHECK constraint on seasonal_pricing dates
try {
    $db->pdo()->exec("ALTER TABLE `seasonal_pricing` ADD CONSTRAINT `chk_seasonal_dates` CHECK (`start_date` <= `end_date`)");
    echo "[OK] Added CHECK constraint chk_seasonal_dates on seasonal_pricing(start_date <= end_date).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] chk_seasonal_dates: " . $e->getMessage() . "\n";
}

// 9. Composite index on payments(payment_date, status)
try {
    $db->pdo()->exec("ALTER TABLE `payments` ADD INDEX `idx_payments_date_status` (`payment_date`, `status`)");
    echo "[OK] Added INDEX idx_payments_date_status on payments(payment_date, status).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] idx_payments_date_status: " . $e->getMessage() . "\n";
}

// 10. Composite index on safaris(safari_date, status)
try {
    $db->pdo()->exec("ALTER TABLE `safaris` ADD INDEX `idx_safaris_date_status` (`safari_date`, `status`)");
    echo "[OK] Added INDEX idx_safaris_date_status on safaris(safari_date, status).\n";
} catch (\Throwable $e) {
    echo "[ERR/SKIP] idx_safaris_date_status: " . $e->getMessage() . "\n";
}

echo "=== MIGRATION APPLICATION COMPLETE ===\n";
