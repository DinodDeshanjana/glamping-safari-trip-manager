<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
Config::load();

use App\Core\Database;
use App\Models\Booking;
use App\Models\Tent;
use App\Models\Safari;
use App\Models\SafariAssignment;
use App\Models\Vehicle;
use App\Models\Payment;
use App\Models\PaymentEvidence;
use App\Models\Notification;
use App\Models\EmailLog;
use App\Services\BookingService;
use App\Services\CancellationPolicyService;
use App\Services\AvailabilityEngine;
use App\Services\ResourceAllocationService;

$db = Database::instance();
echo "==================================================\n";
echo "TESTING REAL-WORLD CUSTOMER CANCELLATION FLOW\n";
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

$policyService = new CancellationPolicyService();
$bookingService = new BookingService();
$availEngine = new AvailabilityEngine();
$allocService = new ResourceAllocationService();

$user = $db->fetch('SELECT * FROM users WHERE role_id = (SELECT id FROM roles WHERE role_name = "Customer" LIMIT 1) LIMIT 1');
$tent = $db->fetch('SELECT * FROM tents WHERE status = "available" LIMIT 1');
$pkg = $db->fetch('SELECT * FROM safari_packages LIMIT 1');
$vehicle = $db->fetch('SELECT * FROM vehicles LIMIT 1');

if (!$user || !$tent || !$pkg || !$vehicle) {
    echo "Test prerequisites missing in database.\n";
    exit(1);
}

$userId = (int) $user['id'];
$tentId = (int) $tent['id'];
$pkgId = (int) $pkg['id'];
$vehId = (int) $vehicle['id'];

function createTestBooking(int $userId, int $tentId, string $status, string $checkIn, string $checkOut): int {
    $ref = 'TEST-' . strtoupper(bin2hex(random_bytes(4)));
    return (int) Booking::create([
        'booking_reference' => $ref,
        'user_id' => $userId,
        'tent_id' => $tentId,
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'number_of_guests' => 2,
        'total_amount' => 50000.00,
        'balance_amount' => 50000.00,
        'status' => $status,
        'expires_at' => $status === 'pre_booking' ? date('Y-m-d H:i:s', time() + 1200) : null,
    ]);
}

// TEST 1: Policy evaluation for pre_booking
$b1Id = createTestBooking($userId, $tentId, 'pre_booking', date('Y-m-d', strtotime('+5 days')), date('Y-m-d', strtotime('+7 days')));
$b1 = Booking::find($b1Id);
$p1 = $policyService->canCustomerCancel($b1);
assertTest('1. Policy allows pre_booking cancellation', $p1['allowed'] === true && $p1['refund_tier'] === 'NOT_APPLICABLE');

// TEST 2: Cancel pre_booking and verify reason & expires_at cleared
$bookingService->cancelBooking($b1Id, 'Changed my mind', true);
$b1After = Booking::find($b1Id);
assertTest('2. cancelBooking updates pre_booking to cancelled with reason', $b1After['status'] === 'cancelled' && strpos($b1After['cancellation_reason'], 'Cancelled by customer:') === 0 && $b1After['expires_at'] === null);

// TEST 3: Double cancellation throws DomainException
try {
    $bookingService->cancelBooking($b1Id, 'Second cancel attempt', true);
    assertTest('3. Double cancellation rejected', false, 'Should have thrown DomainException');
} catch (\DomainException $e) {
    assertTest('3. Double cancellation rejected safely', true);
}

// TEST 4: Policy evaluation for payment_verified > 48h before check-in
$b4Id = createTestBooking($userId, $tentId, 'payment_verified', date('Y-m-d', strtotime('+5 days')), date('Y-m-d', strtotime('+7 days')));
$b4 = Booking::find($b4Id);
$p4 = $policyService->canCustomerCancel($b4);
assertTest('4. Policy allows >48h verified booking cancellation with FULL_REFUND', $p4['allowed'] === true && $p4['refund_tier'] === 'FULL_REFUND' && $p4['refund_percentage'] === 100);

// TEST 5: Policy evaluation for confirmed 24h-48h before check-in
$b5Id = createTestBooking($userId, $tentId, 'confirmed', date('Y-m-d', strtotime('+36 hours')), date('Y-m-d', strtotime('+60 hours')));
$b5 = Booking::find($b5Id);
$p5 = $policyService->canCustomerCancel($b5);
assertTest('5. Policy allows 24-48h confirmed cancellation with PARTIAL_REFUND (50%)', $p5['allowed'] === true && $p5['refund_tier'] === 'PARTIAL_REFUND' && $p5['refund_percentage'] === 50);

// TEST 6: Policy evaluation for confirmed < 24h before check-in
$b6Id = createTestBooking($userId, $tentId, 'confirmed', date('Y-m-d', strtotime('+10 hours')), date('Y-m-d', strtotime('+34 hours')));
$b6 = Booking::find($b6Id);
$p6 = $policyService->canCustomerCancel($b6);
assertTest('6. Policy allows <24h cancellation with NO_REFUND', $p6['allowed'] === true && $p6['refund_tier'] === 'NO_REFUND' && $p6['refund_percentage'] === 0);

// TEST 7: Customer cannot cancel checked_in booking
$b7Id = createTestBooking($userId, $tentId, 'checked_in', date('Y-m-d'), date('Y-m-d', strtotime('+2 days')));
try {
    $bookingService->cancelBooking($b7Id, 'I am in tent', true);
    assertTest('7. Customer cancellation of checked_in blocked', false, 'Should have blocked checked_in');
} catch (\DomainException $e) {
    assertTest('7. Customer cancellation of checked_in blocked safely', true);
}

// TEST 8: Customer cannot cancel checked_out booking
$b8Id = createTestBooking($userId, $tentId, 'checked_out', date('Y-m-d', strtotime('-5 days')), date('Y-m-d', strtotime('-3 days')));
try {
    $bookingService->cancelBooking($b8Id, 'Cancel old trip', true);
    assertTest('8. Customer cancellation of checked_out blocked', false, 'Should have blocked checked_out');
} catch (\DomainException $e) {
    assertTest('8. Customer cancellation of checked_out blocked safely', true);
}

// TEST 9: Customer cannot cancel completed booking
$b9Id = createTestBooking($userId, $tentId, 'completed', date('Y-m-d', strtotime('-5 days')), date('Y-m-d', strtotime('-3 days')));
try {
    $bookingService->cancelBooking($b9Id, 'Cancel completed trip', true);
    assertTest('9. Customer cancellation of completed blocked', false, 'Should have blocked completed');
} catch (\DomainException $e) {
    assertTest('9. Customer cancellation of completed blocked safely', true);
}

// TEST 10: Safari and Vehicle Allocation Release on Booking Cancellation
$b10Id = createTestBooking($userId, $tentId, 'confirmed', date('Y-m-d', strtotime('+10 days')), date('Y-m-d', strtotime('+12 days')));
$safariDate = date('Y-m-d', strtotime('+11 days'));
$safariId = (int) Safari::create([
    'booking_id' => $b10Id,
    'safari_package_id' => $pkgId,
    'safari_date' => $safariDate,
    'guest_count' => 2,
    'status' => 'assigned',
]);
SafariAssignment::create([
    'safari_id' => $safariId,
    'vehicle_id' => $vehId,
    'status' => 'assigned',
    'assigned_at' => date('Y-m-d H:i:s'),
]);

// Verify vehicle is initially busy
$isFreeBefore = $allocService->isVehicleFree($vehId, $safariDate, (string) $pkg['start_time'], (string) $pkg['end_time']);
assertTest('10a. Vehicle is initially busy before cancellation', $isFreeBefore === false);

// Now cancel booking
$bookingService->cancelBooking($b10Id, 'Family emergency', true);
$safariAfter = Safari::find($safariId);
$assignmentAfter = SafariAssignment::forSafari($safariId);
$isFreeAfter = $allocService->isVehicleFree($vehId, $safariDate, (string) $pkg['start_time'], (string) $pkg['end_time']);

assertTest('10b. Safari status transitioned to cancelled', $safariAfter['status'] === 'cancelled');
assertTest('10c. Safari assignment vehicle released (pending, null)', $assignmentAfter['status'] === 'pending' && $assignmentAfter['vehicle_id'] === null);
assertTest('10d. Vehicle is immediately free after booking cancellation', $isFreeAfter === true);

// TEST 11: Tent calendar availability released immediately
$checkInDate = date('Y-m-d', strtotime('+20 days'));
$checkOutDate = date('Y-m-d', strtotime('+22 days'));
$b11Id = createTestBooking($userId, $tentId, 'confirmed', $checkInDate, $checkOutDate);
$availBefore = $availEngine->isTentAvailable($tentId, $checkInDate, $checkOutDate);
assertTest('11a. Tent unavailable while active booking exists', $availBefore === false);

$bookingService->cancelBooking($b11Id, 'Re-availability check', true);
$availAfter = $availEngine->isTentAvailable($tentId, $checkInDate, $checkOutDate);
assertTest('11b. Tent available immediately after booking cancellation', $availAfter === true);

// TEST 12: Tent under maintenance is NOT overwritten to available
$origStatus = $tent['status'];
Tent::update($tentId, ['status' => 'maintenance']);
$b12Id = createTestBooking($userId, $tentId, 'pre_booking', date('Y-m-d', strtotime('+30 days')), date('Y-m-d', strtotime('+32 days')));
$bookingService->cancelBooking($b12Id, 'Cancel on maintenance tent', true);
$tentCheck = Tent::find($tentId);
assertTest('12. Maintenance tent status preserved on cancellation', $tentCheck['status'] === 'maintenance');
Tent::update($tentId, ['status' => $origStatus]);

// TEST 13: In-app notification created
$notifs = Notification::latestForUser($userId, 5);
$foundCancelNotif = false;
foreach ($notifs as $n) {
    if ($n['type'] === 'booking_cancelled') {
        $foundCancelNotif = true;
        break;
    }
}
assertTest('13. In-app notification generated for cancelled booking', $foundCancelNotif === true);

// Clean up test bookings
$db->execute('DELETE FROM safari_assignments WHERE safari_id = ?', [$safariId]);
$db->execute('DELETE FROM safaris WHERE booking_id IN (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [$b1Id, $b4Id, $b5Id, $b6Id, $b7Id, $b8Id, $b9Id, $b10Id, $b11Id, $b12Id, 0]);
$db->execute('DELETE FROM bookings WHERE booking_reference LIKE "TEST-%"');

echo "\n==================================================\n";
echo "TEST RESULTS: Passed: $passCount, Failed: $failCount\n";
echo "==================================================\n";
