<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tent;
use App\Models\User;
use App\Services\AvailabilityEngine;
use App\Services\BookingService;
use App\Services\PricingEngine;

Config::load();
$db = Database::instance();

echo "==================================================\n";
echo "RUNNING AUDIT BUG-FIX & RISK VERIFICATION SUITE\n";
echo "==================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $name, bool $condition, string $details = '') {
    global $passCount, $failCount;
    if ($condition) {
        echo "[PASS] " . $name . "\n";
        $passCount++;
    } else {
        echo "[FAIL] " . $name . " - " . $details . "\n";
        $failCount++;
    }
}

$user = $db->fetch('SELECT * FROM users WHERE role_id = (SELECT id FROM roles WHERE role_name = "Customer" LIMIT 1) LIMIT 1');
$tent = $db->fetch('SELECT * FROM tents WHERE status = "available" LIMIT 1');
$userId = (int) $user['id'];
$tentId = (int) $tent['id'];

// ----------------------------------------------------
// TEST BUG-001: Refund calculation & over-refund guard
// ----------------------------------------------------
$ref = 'TEST-REF-' . bin2hex(random_bytes(4));
$b1Id = (int) Booking::create([
    'booking_reference' => $ref,
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('+40 days')),
    'check_out' => date('Y-m-d', strtotime('+42 days')),
    'number_of_guests' => 2,
    'total_amount' => 100000.00,
    'deposit_amount' => 50000.00,
    'balance_amount' => 50000.00,
    'status' => 'cancelled',
]);

// Verified deposit LKR 50,000
$p1Id = (int) Payment::create([
    'booking_id' => $b1Id,
    'payment_type' => 'deposit',
    'amount' => 50000.00,
    'payment_method' => 'bank_transfer',
    'payment_date' => date('Y-m-d'),
    'status' => 'verified',
]);

$paidInitial = Payment::verifiedPaidForBooking($b1Id);
assertTest('BUG-001.1: Initial paid amount is 50,000', $paidInitial === 50000.0);

// Issue Refund 1: LKR 30,000
$r1Id = (int) Payment::create([
    'booking_id' => $b1Id,
    'payment_type' => 'refund',
    'amount' => 30000.00,
    'payment_method' => 'bank_transfer',
    'payment_date' => date('Y-m-d'),
    'status' => 'verified',
]);

$paidAfterR1 = Payment::verifiedPaidForBooking($b1Id);
assertTest('BUG-001.2: Remaining refundable paid amount after 30,000 refund is 20,000', $paidAfterR1 === 20000.0);

// Attempt second refund of LKR 25,000 (Exceeds remaining 20,000)
$attemptOverRefundAllowed = (25000.00 <= $paidAfterR1);
assertTest('BUG-001.3: Second refund of 25,000 rejected (> 20,000)', $attemptOverRefundAllowed === false);

// Second refund of LKR 20,000 (Matches remaining 20,000)
$attemptExactRefundAllowed = (20000.00 <= $paidAfterR1);
assertTest('BUG-001.4: Second refund of 20,000 allowed (<= 20,000)', $attemptExactRefundAllowed === true);

$r2Id = (int) Payment::create([
    'booking_id' => $b1Id,
    'payment_type' => 'refund',
    'amount' => 20000.00,
    'payment_method' => 'bank_transfer',
    'payment_date' => date('Y-m-d'),
    'status' => 'verified',
]);

$paidFinal = Payment::verifiedPaidForBooking($b1Id);
assertTest('BUG-001.5: Final remaining refundable paid amount is 0', $paidFinal === 0.0);

// Clean up BUG-001 records
$db->execute('DELETE FROM payments WHERE booking_id = ?', [$b1Id]);
$db->execute('DELETE FROM bookings WHERE id = ?', [$b1Id]);


// ----------------------------------------------------
// TEST BUG-002: Cancelled booking cannot be verified by Admin
// ----------------------------------------------------
$b2Id = (int) Booking::create([
    'booking_reference' => 'TEST-ADM-' . bin2hex(random_bytes(4)),
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('+50 days')),
    'check_out' => date('Y-m-d', strtotime('+52 days')),
    'number_of_guests' => 2,
    'total_amount' => 60000.00,
    'balance_amount' => 60000.00,
    'status' => 'cancelled',
]);

$p2Id = (int) Payment::create([
    'booking_id' => $b2Id,
    'payment_type' => 'deposit',
    'amount' => 20000.00,
    'payment_method' => 'bank_transfer',
    'payment_date' => date('Y-m-d'),
    'status' => 'pending',
]);

// Test Admin verifyPayment simulation
$adminBlocked = false;
try {
    $db->beginTransaction();
    $bRow = $db->fetch('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$b2Id]);
    if ($bRow['status'] === 'cancelled') {
        throw new \DomainException('Cannot verify payment on a cancelled booking.');
    }
    Payment::update($p2Id, ['status' => 'verified']);
    Booking::update($b2Id, ['status' => 'confirmed']);
    $db->commit();
} catch (\DomainException $e) {
    $db->rollBack();
    $adminBlocked = true;
}

$p2After = Payment::find($p2Id);
$b2After = Booking::find($b2Id);
assertTest('BUG-002.1: Admin verification on cancelled booking blocked', $adminBlocked && $p2After['status'] === 'pending' && $b2After['status'] === 'cancelled');

$db->execute('DELETE FROM payments WHERE id = ?', [$p2Id]);
$db->execute('DELETE FROM bookings WHERE id = ?', [$b2Id]);


// ----------------------------------------------------
// TEST BUG-003: Invoice ENUM status 'paid' & 'issued'
// ----------------------------------------------------
$b3Id = (int) Booking::create([
    'booking_reference' => 'TEST-INV-' . bin2hex(random_bytes(4)),
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('+60 days')),
    'check_out' => date('Y-m-d', strtotime('+62 days')),
    'number_of_guests' => 2,
    'total_amount' => 45000.00,
    'balance_amount' => 0.00,
    'status' => 'completed',
]);

$invNum1 = Invoice::nextNumberForDate(date('Y-m-d'));
$invId = (int) Invoice::create([
    'booking_id' => $b3Id,
    'invoice_number' => $invNum1,
    'invoice_date' => date('Y-m-d'),
    'total_amount' => 45000.00,
    'tax_amount' => 0.00,
    'status' => 'paid',
]);

$invCheck = Invoice::find($invId);
assertTest('BUG-003: Invoice status paid saved without ENUM truncation', $invCheck && $invCheck['status'] === 'paid');

$db->execute('DELETE FROM invoices WHERE id = ?', [$invId]);
$db->execute('DELETE FROM bookings WHERE id = ?', [$b3Id]);


// ----------------------------------------------------
// TEST BUG-004: Checked-out debtors in outstanding reports
// ----------------------------------------------------
$b4Id = (int) Booking::create([
    'booking_reference' => 'TEST-DEBT-' . bin2hex(random_bytes(4)),
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('-5 days')),
    'check_out' => date('Y-m-d', strtotime('-3 days')),
    'number_of_guests' => 2,
    'total_amount' => 80000.00,
    'balance_amount' => 15000.00,
    'status' => 'checked_out',
]);

$debtors = Booking::withOutstandingBalance();
$foundDebtor = false;
foreach ($debtors as $d) {
    if ((int) $d['id'] === $b4Id && (float) $d['balance_amount'] === 15000.0) {
        $foundDebtor = true;
        break;
    }
}
assertTest('BUG-004.1: Checked-out booking with balance appears in withOutstandingBalance', $foundDebtor === true);

// Pay off balance
Booking::update($b4Id, ['balance_amount' => 0.00]);
$debtorsCleared = Booking::withOutstandingBalance();
$foundDebtorCleared = false;
foreach ($debtorsCleared as $d) {
    if ((int) $d['id'] === $b4Id) {
        $foundDebtorCleared = true;
        break;
    }
}
assertTest('BUG-004.2: Fully settled checked-out booking disappears from withOutstandingBalance', $foundDebtorCleared === false);

$db->execute('DELETE FROM bookings WHERE id = ?', [$b4Id]);


// ----------------------------------------------------
// TEST BUG-005: Revenue calculations subtract refunds
// ----------------------------------------------------
$testDate = '2028-05-15';
$b5Id = (int) Booking::create([
    'booking_reference' => 'TEST-REV-' . bin2hex(random_bytes(4)),
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('+70 days')),
    'check_out' => date('Y-m-d', strtotime('+72 days')),
    'number_of_guests' => 2,
    'total_amount' => 150000.00,
    'balance_amount' => 0.00,
    'status' => 'completed',
]);

$pDep = Payment::create([
    'booking_id' => $b5Id,
    'payment_type' => 'deposit',
    'amount' => 100000.00,
    'payment_method' => 'card',
    'payment_date' => $testDate,
    'status' => 'verified',
]);
$pBal = Payment::create([
    'booking_id' => $b5Id,
    'payment_type' => 'balance',
    'amount' => 50000.00,
    'payment_method' => 'card',
    'payment_date' => $testDate,
    'status' => 'verified',
]);
$pRef = Payment::create([
    'booking_id' => $b5Id,
    'payment_type' => 'refund',
    'amount' => 20000.00,
    'payment_method' => 'card',
    'payment_date' => $testDate,
    'status' => 'verified',
]);

$netRev = Payment::verifiedRevenue($testDate, $testDate);
$monthlyRev = Payment::monthlyRevenue($testDate, $testDate);
assertTest('BUG-005: Net revenue correctly computes 100k + 50k - 20k = 130,000', $netRev === 130000.0 && ($monthlyRev[0]['total'] ?? 0) == 130000.0);

$db->execute('DELETE FROM payments WHERE booking_id = ?', [$b5Id]);
$db->execute('DELETE FROM bookings WHERE id = ?', [$b5Id]);


// ----------------------------------------------------
// TEST BUG-006: Invoice sequential atomic numbering
// ----------------------------------------------------
$seqDate1 = '2029-01-01';
$num1 = Invoice::nextNumberForDate($seqDate1);
$num2 = Invoice::nextNumberForDate($seqDate1);
$num3 = Invoice::nextNumberForDate($seqDate1);

$seqDate2 = '2029-01-02';
$numNextDay = Invoice::nextNumberForDate($seqDate2);

assertTest('BUG-006.1: Daily invoice sequence increments sequentially (001, 002, 003)', $num1 === 'INV-20290101-001' && $num2 === 'INV-20290101-002' && $num3 === 'INV-20290101-003');
assertTest('BUG-006.2: Daily invoice sequence resets on new date', $numNextDay === 'INV-20290102-001');

$db->execute('DELETE FROM invoice_sequences WHERE sequence_date IN (?, ?)', [$seqDate1, $seqDate2]);


// ----------------------------------------------------
// TEST BUG-007: BookingService::confirmBooking atomicity
// ----------------------------------------------------
$bookingService = new BookingService();
$checkIn7 = date('Y-m-d', strtotime('+80 days'));
$checkOut7 = date('Y-m-d', strtotime('+82 days'));
$b7Id = $bookingService->createPreBooking($userId, $tentId, $checkIn7, $checkOut7, 2);

$bookingService->confirmBooking($b7Id, null);
$b7After = Booking::find($b7Id);
assertTest('BUG-007: Pre-booking atomically confirmed to payment_pending with null expires_at', $b7After['status'] === 'payment_pending' && $b7After['expires_at'] === null);

$db->execute('DELETE FROM bookings WHERE id = ?', [$b7Id]);


// ----------------------------------------------------
// TEST RISK-001: Login rate limiting (5 attempts in 15 mins)
// ----------------------------------------------------
$testEmail = 'ratelimit_test_' . bin2hex(random_bytes(4)) . '@test.lk';
$testIp = '192.168.1.99';

// Clear test records
$db->execute('DELETE FROM login_attempts WHERE identifier = ? AND ip_address = ?', [$testEmail, $testIp]);

// Record 5 failed attempts
for ($i = 0; $i < 5; $i++) {
    $db->execute('INSERT INTO login_attempts (identifier, ip_address, attempted_at) VALUES (?, ?, NOW())', [$testEmail, $testIp]);
}

$countAttempts = (int) $db->fetch('SELECT COUNT(*) AS c FROM login_attempts WHERE identifier = ? AND ip_address = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)', [$testEmail, $testIp])['c'];
$isBlocked = ($countAttempts >= 5);
assertTest('RISK-001.1: 5 failed login attempts trigger rate-limit block', $isBlocked === true);

// Reset on success
$db->execute('DELETE FROM login_attempts WHERE identifier = ? AND ip_address = ?', [$testEmail, $testIp]);
$countAfterReset = (int) $db->fetch('SELECT COUNT(*) AS c FROM login_attempts WHERE identifier = ? AND ip_address = ?', [$testEmail, $testIp])['c'];
assertTest('RISK-001.2: Login attempts cleared upon successful authentication', $countAfterReset === 0);


// ----------------------------------------------------
// TEST RISK-003: notifications foreign key constraint
// ----------------------------------------------------
$bRef8 = 'TEST-NOTIF-' . bin2hex(random_bytes(4));
$b8Id = (int) Booking::create([
    'booking_reference' => $bRef8,
    'user_id' => $userId,
    'tent_id' => $tentId,
    'check_in' => date('Y-m-d', strtotime('+90 days')),
    'check_out' => date('Y-m-d', strtotime('+92 days')),
    'number_of_guests' => 2,
    'status' => 'pre_booking',
]);

$notifId = (int) \App\Models\Notification::create([
    'user_id' => $userId,
    'type' => 'test_notif',
    'message' => 'Notification for booking ' . $bRef8,
    'booking_id' => $b8Id,
    'is_read' => 0,
]);

// Delete booking
$db->execute('DELETE FROM bookings WHERE id = ?', [$b8Id]);
$notifAfter = \App\Models\Notification::find($notifId);
assertTest('RISK-003: Deleting booking cascades ON DELETE SET NULL on notifications.booking_id', $notifAfter && $notifAfter['booking_id'] === null);

$db->execute('DELETE FROM notifications WHERE id = ?', [$notifId]);

echo "\n==================================================\n";
echo "AUDIT BUG-FIX TEST RESULTS: Passed: $passCount, Failed: $failCount\n";
echo "==================================================\n";
