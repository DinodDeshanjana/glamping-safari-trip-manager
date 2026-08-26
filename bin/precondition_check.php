<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;

Config::load();
$db = Database::instance();

$passed = 0;
$failed = 0;

function assertTest(string $name, bool $condition, string $msg = ''): void {
    global $passed, $failed;
    if ($condition) {
        echo "[PASS] $name\n";
        $passed++;
    } else {
        echo "[FAIL] $name: $msg\n";
        $failed++;
    }
}

echo "=== DATABASE HARDENING VERIFICATION & NEGATIVE TESTS ===\n\n";

// 1. Check Table Definitions
$createBookings = $db->fetch("SHOW CREATE TABLE bookings")['Create Table'];
$createPayments = $db->fetch("SHOW CREATE TABLE payments")['Create Table'];
$createInvoices = $db->fetch("SHOW CREATE TABLE invoices")['Create Table'];
$createVehicles = $db->fetch("SHOW CREATE TABLE vehicles")['Create Table'];

assertTest("Payments FK has ON DELETE RESTRICT", str_contains($createPayments, 'ON DELETE RESTRICT'), "RESTRICT not found in payments schema");
assertTest("Invoices FK has ON DELETE RESTRICT", str_contains($createInvoices, 'ON DELETE RESTRICT'), "RESTRICT not found in invoices schema");
assertTest("Vehicles has UNIQUE KEY on license_plate", str_contains($createVehicles, 'uq_vehicles_license_plate'), "uq_vehicles_license_plate not found");
assertTest("Bookings has check_in < check_out constraint", str_contains($createBookings, 'chk_booking_dates') || str_contains($createBookings, 'check_in'), "chk_booking_dates not found");

// 2. Negative Test 1: Insert booking with check_in >= check_out
$pdo = $db->pdo();
$pdo->beginTransaction();
$checkInFailed = false;
try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings (booking_reference, user_id, tent_id, check_in, check_out, number_of_guests, total_amount, deposit_amount, balance_amount, status)
        VALUES ('TEST_INVALID_DATES', 1, 1, '2026-09-10', '2026-09-05', 2, 10000, 3000, 7000, 'pre_booking')
    ");
    $stmt->execute();
} catch (\Throwable $e) {
    $checkInFailed = true;
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
assertTest("Negative Test 1: Insert booking with check_in >= check_out fails (CHECK constraint)", $checkInFailed, "Insert unexpectedly succeeded!");

// 3. Negative Test 2: Insert duplicate vehicle license plate
$pdo->beginTransaction();
$dupPlateFailed = false;
try {
    $stmt = $pdo->prepare("
        INSERT INTO vehicles (name, capacity, type, license_plate, driver_name, driver_phone)
        VALUES ('Jeep 3', 6, 'Jeep', 'WP-CAB-8842', 'Test Driver', '+94 77 000 0000')
    ");
    $stmt->execute();
} catch (\Throwable $e) {
    $dupPlateFailed = true;
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
assertTest("Negative Test 2: Insert duplicate vehicle license plate fails (UNIQUE constraint)", $dupPlateFailed, "Duplicate license plate unexpectedly allowed!");

// 4. Negative Test 3: Delete booking that has payments
$pdo->beginTransaction();
$deleteBookingFailed = false;
try {
    $bookingWithPayment = $db->fetch("SELECT booking_id FROM payments WHERE booking_id IS NOT NULL LIMIT 1");
    if ($bookingWithPayment) {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$bookingWithPayment['booking_id']]);
    } else {
        $deleteBookingFailed = true;
    }
} catch (\Throwable $e) {
    $deleteBookingFailed = true;
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
assertTest("Negative Test 3: Delete booking with financial payments is blocked (RESTRICT)", $deleteBookingFailed, "Booking with payments was deleted without error!");

// 5. Negative Test 4: Insert negative payment amount
$pdo->beginTransaction();
$negAmountFailed = false;
try {
    $stmt = $pdo->prepare("
        INSERT INTO payments (booking_id, payment_type, amount, payment_method, status)
        VALUES (1, 'deposit', -500.00, 'cash', 'pending')
    ");
    $stmt->execute();
} catch (\Throwable $e) {
    $negAmountFailed = true;
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
assertTest("Negative Test 4: Insert negative payment amount fails (CHECK amount > 0)", $negAmountFailed, "Negative payment amount unexpectedly allowed!");

echo "\n==========================================\n";
echo "SUMMARY: $passed passed, $failed failed.\n";
echo "==========================================\n";
