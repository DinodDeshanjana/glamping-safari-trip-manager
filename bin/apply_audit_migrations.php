<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;

Config::load();
$db = Database::instance();

echo "Running system database migrations...\n";

// 1. Create invoice_sequences table
$db->pdo()->exec('
CREATE TABLE IF NOT EXISTS `invoice_sequences` (
    `sequence_date` DATE NOT NULL,
    `last_number` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`sequence_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
');
echo "[OK] Table invoice_sequences ensured.\n";

// 2. Create login_attempts table
$db->pdo()->exec('
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `identifier` VARCHAR(191) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_login_attempts_lookup` (`identifier`, `ip_address`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
');
echo "[OK] Table login_attempts ensured.\n";

// 3. Update invoices.status ENUM
$db->pdo()->exec("ALTER TABLE `invoices` MODIFY COLUMN `status` ENUM('draft','issued','paid','cancelled') NOT NULL DEFAULT 'draft';");
echo "[OK] invoices.status modified to ENUM('draft','issued','paid','cancelled').\n";

// 4. Add index on invoices.invoice_date
try {
    $db->pdo()->exec('ALTER TABLE `invoices` ADD INDEX `idx_invoices_invoice_date` (`invoice_date`);');
    echo "[OK] Added idx_invoices_invoice_date on invoices(invoice_date).\n";
} catch (\Throwable $e) {
    echo "[SKIP] idx_invoices_invoice_date already exists or skipped.\n";
}

// 5. Clean orphan booking_id in notifications and add FK
$db->pdo()->exec('UPDATE `notifications` SET `booking_id` = NULL WHERE `booking_id` IS NOT NULL AND `booking_id` NOT IN (SELECT `id` FROM `bookings`);');
echo "[OK] Cleaned orphan booking_id references in notifications.\n";

try {
    $db->pdo()->exec('ALTER TABLE `notifications` ADD KEY `idx_notifications_booking` (`booking_id`);');
    echo "[OK] Added idx_notifications_booking on notifications(booking_id).\n";
} catch (\Throwable $e) {
    echo "[SKIP] idx_notifications_booking already exists.\n";
}

try {
    $db->pdo()->exec('ALTER TABLE `notifications` ADD CONSTRAINT `fk_notifications_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL;');
    echo "[OK] Added fk_notifications_booking constraint on notifications.\n";
} catch (\Throwable $e) {
    echo "[SKIP] fk_notifications_booking already exists.\n";
}

echo "Database migrations completed successfully.\n";
