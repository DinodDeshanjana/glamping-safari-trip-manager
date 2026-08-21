<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;
use App\Models\Booking;
use App\Models\EmailLog;
use App\Models\Payment;
use App\Models\User;
use App\Services\BookingService;
use App\Services\EmailService;

Config::load();

echo "========================================================\n";
echo " Starting Email Notification System Verification Tests\n";
echo "========================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $name, bool $condition, string $details = ''): void
{
    global $passCount, $failCount;
    if ($condition) {
        echo "  [PASS] {$name}\n";
        if ($details) echo "         {$details}\n";
        $passCount++;
    } else {
        echo "  [FAIL] {$name}\n";
        if ($details) echo "         Details: {$details}\n";
        $failCount++;
    }
}

$testUserId = null;
$badUserId = null;
$createdBookingIds = [];

try {
    $uniq = bin2hex(random_bytes(4));
    $testEmail = 'test.' . $uniq . '@example.com';
    $testUserId = User::create([
        'full_name' => 'Test Customer ' . $uniq,
        'email' => $testEmail,
        'phone' => '0779998888',
        'password_hash' => password_hash('Secret@123', PASSWORD_BCRYPT),
        'role_id' => 1,
    ]);

    $bookingService = new BookingService();
    $checkIn = '2029-06-10';
    $checkOut = '2029-06-12';

    // -------------------------------------------------------------
    // Test 1: Booking Submitted (pre_booking -> payment_pending)
    // -------------------------------------------------------------
    echo "Test 1: Booking Submitted Event (Payment Pending)\n";
    $bookingId = $bookingService->createPreBooking($testUserId, 1, $checkIn, $checkOut, 2);
    $createdBookingIds[] = $bookingId;
    $booking = Booking::find($bookingId);
    assertTest('Pre-booking created with reference ' . $booking['booking_reference'], $booking['status'] === 'pre_booking');

    // Confirm booking in Step 5 (moves to payment_pending)
    $bookingService->confirmBooking($bookingId, null);
    $booking = Booking::find($bookingId);
    assertTest('Booking status progressed to payment_pending', $booking['status'] === 'payment_pending');

    $logs = EmailLog::allForBooking($bookingId);
    $submittedLog = null;
    $adminLog = null;
    foreach ($logs as $l) {
        if ($l['email_type'] === 'booking_submitted') $submittedLog = $l;
        if ($l['email_type'] === 'admin_new_booking') $adminLog = $l;
    }
    assertTest('Customer booking_submitted email recorded in email_logs', $submittedLog !== null, 'Status: ' . ($submittedLog['status'] ?? 'none'));
    assertTest('Admin new booking alert email recorded in email_logs', $adminLog !== null, 'Status: ' . ($adminLog['status'] ?? 'none'));

    // -------------------------------------------------------------
    // Test 2: Upload Payment Slip (payment_pending -> payment_slip_uploaded)
    // -------------------------------------------------------------
    echo "\nTest 2: Payment Slip Upload Event\n";
    $paymentId = Payment::create([
        'booking_id' => $bookingId,
        'payment_type' => 'deposit',
        'amount' => (float) $booking['deposit_amount'],
        'payment_method' => 'bank_transfer',
        'payment_date' => date('Y-m-d'),
        'status' => 'pending',
    ]);
    Booking::update($bookingId, ['status' => 'payment_slip_uploaded']);
    $booking = Booking::find($bookingId);
    assertTest('Booking status progressed to payment_slip_uploaded', $booking['status'] === 'payment_slip_uploaded');

    $confirmedLogsBefore = EmailLog::hasSent($bookingId, 'booking_confirmed');
    assertTest('No confirmation email sent prematurely upon slip upload', !$confirmedLogsBefore);

    // -------------------------------------------------------------
    // Test 3: Finance / Admin Verifies Payment (payment_slip_uploaded -> confirmed)
    // -------------------------------------------------------------
    echo "\nTest 3: Verification & Confirmation Event\n";
    Payment::update($paymentId, ['status' => 'verified']);
    Booking::update($bookingId, ['status' => 'confirmed']);

    // Trigger EmailService::sendBookingConfirmed
    EmailService::sendBookingConfirmed($bookingId);
    $booking = Booking::find($bookingId);
    assertTest('Booking status is confirmed in database', $booking['status'] === 'confirmed');

    $confirmedLog = null;
    foreach (EmailLog::allForBooking($bookingId) as $l) {
        if ($l['email_type'] === 'booking_confirmed') {
            $confirmedLog = $l;
            break;
        }
    }
    assertTest('Customer booking_confirmed email recorded in email_logs', $confirmedLog !== null, 'Status: ' . ($confirmedLog['status'] ?? 'none'));

    // -------------------------------------------------------------
    // Test 4: Rejection Event (payment_slip_uploaded -> payment_pending)
    // -------------------------------------------------------------
    echo "\nTest 4: Payment Rejection Event\n";
    $rejectedBookingId = $bookingService->createPreBooking($testUserId, 2, '2029-07-01', '2029-07-03', 2);
    $createdBookingIds[] = $rejectedBookingId;
    $bookingService->confirmBooking($rejectedBookingId, null);
    $reason = 'Bank transfer reference illegible on receipt image';
    EmailService::sendPaymentRejected($rejectedBookingId, $reason);

    $rejectionLog = null;
    foreach (EmailLog::allForBooking($rejectedBookingId) as $l) {
        if ($l['email_type'] === 'booking_rejected') {
            $rejectionLog = $l;
            break;
        }
    }
    assertTest('Payment rejection email recorded in email_logs with reason', $rejectionLog !== null, 'Subject: ' . ($rejectionLog['subject'] ?? ''));

    // -------------------------------------------------------------
    // Test 5: Cancellation Event
    // -------------------------------------------------------------
    echo "\nTest 5: Booking Cancellation Event\n";
    $cancelReason = 'Customer changed travel itinerary';
    $bookingService->cancelBooking($rejectedBookingId, $cancelReason);
    $cancelledBooking = Booking::find($rejectedBookingId);
    assertTest('Booking cancelled in database', $cancelledBooking['status'] === 'cancelled');

    $cancelLog = null;
    foreach (EmailLog::allForBooking($rejectedBookingId) as $l) {
        if ($l['email_type'] === 'booking_cancelled') {
            $cancelLog = $l;
            break;
        }
    }
    assertTest('Cancellation email recorded in email_logs', $cancelLog !== null);

    // -------------------------------------------------------------
    // Test 6: Duplicate Email Prevention
    // -------------------------------------------------------------
    echo "\nTest 6: Duplicate Prevention Mechanism\n";
    EmailLog::create([
        'booking_id' => $bookingId,
        'recipient_email' => $testEmail,
        'email_type' => 'test_dedup_type',
        'subject' => 'Test Subject',
        'status' => 'sent',
        'sent_at' => date('Y-m-d H:i:s'),
    ]);

    assertTest('EmailLog::hasSent accurately detects already sent email', EmailLog::hasSent($bookingId, 'test_dedup_type'));

    // -------------------------------------------------------------
    // Test 7: Error / Failure Handling (Invalid recipient or SMTP issue)
    // -------------------------------------------------------------
    echo "\nTest 7: Error & Failure Resilience\n";
    $badEmail = 'invalid-email-' . $uniq;
    $badUserId = User::create([
        'full_name' => 'Bad Email User',
        'email' => $badEmail,
        'phone' => '0770000000',
        'password_hash' => password_hash('Secret@123', PASSWORD_BCRYPT),
        'role_id' => 1,
    ]);
    $badBookingId = $bookingService->createPreBooking($badUserId, 3, '2029-08-01', '2029-08-02', 1);
    $createdBookingIds[] = $badBookingId;

    $failResult = EmailService::sendBookingConfirmed($badBookingId);

    assertTest('Invalid email handled gracefully (returned false without crashing)', $failResult === false);
    $badBooking = Booking::find($badBookingId);
    assertTest('Database booking record remains intact and not rolled back', $badBooking !== null);

    $failedLog = null;
    foreach (EmailLog::allForBooking($badBookingId) as $l) {
        if ($l['status'] === 'failed') {
            $failedLog = $l;
            break;
        }
    }
    assertTest('Failed attempt logged in email_logs table', $failedLog !== null, 'Error: ' . ($failedLog['error_message'] ?? ''));

} finally {
    // Robust cleanup in correct foreign-key dependency order
    if (!empty($createdBookingIds)) {
        $in = implode(',', array_map('intval', $createdBookingIds));
        Database::instance()->execute("DELETE FROM email_logs WHERE booking_id IN ({$in})");
        Database::instance()->execute("DELETE FROM payments WHERE booking_id IN ({$in})");
        Database::instance()->execute("DELETE FROM safaris WHERE booking_id IN ({$in})");
        Database::instance()->execute("DELETE FROM booking_meals WHERE booking_id IN ({$in})");
        Database::instance()->execute("DELETE FROM booking_guests WHERE booking_id IN ({$in})");
        Database::instance()->execute("DELETE FROM bookings WHERE id IN ({$in})");
    }
    if ($testUserId) {
        Database::instance()->execute("DELETE FROM users WHERE id = ?", [$testUserId]);
    }
    if ($badUserId) {
        Database::instance()->execute("DELETE FROM users WHERE id = ?", [$badUserId]);
    }
}

echo "\n========================================================\n";
echo " Test Suite Summary: {$passCount} Passed, {$failCount} Failed.\n";
echo "========================================================\n";
exit($failCount === 0 ? 0 : 1);