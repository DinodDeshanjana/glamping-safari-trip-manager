<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;
use App\Models\Booking;
use App\Models\Safari;
use App\Models\SafariAssignment;
use App\Models\SafariTimeSlot;
use App\Models\Vehicle;
use App\Services\ResourceAllocationService;

Config::load();

echo "====================================================\n";
echo "   VEHICLE ASSIGNMENT VALIDATION LOGIC TEST SUITE   \n";
echo "====================================================\n\n";

$db = Database::instance();
$pdo = $db->pdo();
$allocationService = new ResourceAllocationService();

// Ensure test data requirements
$morningSlot = SafariTimeSlot::find(1); // 06:00 - 09:00
$eveningSlot = SafariTimeSlot::find(2); // 15:00 - 18:00

if (!$morningSlot || !$eveningSlot) {
    echo "[-] Error: Required time slots (Morning=1, Evening=2) not found in database.\n";
    exit(1);
}

// Find or ensure a test vehicle
$vehicles = Vehicle::all('id ASC');
if (empty($vehicles)) {
    echo "[-] Error: No vehicles found in database.\n";
    exit(1);
}
$testVehicle = $vehicles[0];
$testVehicleId = (int) $testVehicle['id'];
$testVehicleCapacity = (int) $testVehicle['capacity'];

// Find existing valid booking
$existingBooking = Booking::all('id ASC')[0] ?? null;
if (!$existingBooking) {
    echo "[-] Error: No existing bookings in database to attach test safaris.\n";
    exit(1);
}
$bookingId = (int) $existingBooking['id'];

echo "[i] Using Test Vehicle: {$testVehicle['name']} (ID: {$testVehicleId}, Capacity: {$testVehicleCapacity})\n";
echo "[i] Using Test Booking ID: {$bookingId} ({$existingBooking['booking_reference']})\n";
echo "[i] Morning Slot: {$morningSlot['start_time']} - {$morningSlot['end_time']}\n";
echo "[i] Evening Slot: {$eveningSlot['start_time']} - {$eveningSlot['end_time']}\n\n";

$today = '2026-09-01';
$tomorrow = '2026-09-02';

$passedCount = 0;
$totalTests = 0;

function assertCondition(bool $condition, string $testName, string $failureDetails = ''): void {
    global $passedCount, $totalTests;
    $totalTests++;
    if ($condition) {
        $passedCount++;
        echo "  [PASS] {$testName}\n";
    } else {
        echo "  [FAIL] {$testName}\n";
        if ($failureDetails) {
            echo "         Details: {$failureDetails}\n";
        }
    }
}

// Wrap in transaction so database remains clean after test
$pdo->beginTransaction();

try {
    // Safari 1: Today, Morning (Slot 1), 2 guests
    $s1Id = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 1,
        'time_slot_id' => 1,
        'safari_date' => $today,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);

    // Safari 2: Today, Morning (Slot 1 - Same as Safari 1), 2 guests
    $s2Id = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 1,
        'time_slot_id' => 1,
        'safari_date' => $today,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);

    // Safari 3: Today, Evening (Slot 2 - Different time from Safari 1), 2 guests
    $s3Id = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 2,
        'time_slot_id' => 2,
        'safari_date' => $today,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);

    // Safari 4: Tomorrow, Morning (Slot 1 - Different date from Safari 1), 2 guests
    $s4Id = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 1,
        'time_slot_id' => 1,
        'safari_date' => $tomorrow,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);

    echo "--- TEST CASE 1: Same Date + Same Time Slot (Conflict) ---\n";
    // Assign vehicle to Safari 1
    $res1 = $allocationService->assignToSafari($s1Id, $testVehicleId);
    assertCondition($res1['ok'] === true, "Assign Vehicle {$testVehicleId} to Safari 1 (Today Morning)");

    // Attempt to assign the SAME vehicle to Safari 2 (Today Morning) -> MUST FAIL
    $res2 = $allocationService->assignToSafari($s2Id, $testVehicleId);
    assertCondition($res2['ok'] === false, "Reject assigning same Vehicle {$testVehicleId} to Safari 2 (Today Morning Overlap)", $res2['message'] ?? '');

    // Check busy IDs list for Safari 2
    $busyIdsTodayMorning = $allocationService->getBusyVehicleIds($today, 1, $s2Id);
    assertCondition(in_array($testVehicleId, $busyIdsTodayMorning, true), "Vehicle {$testVehicleId} is listed in busy IDs for Today Morning");

    echo "\n--- TEST CASE 2: Same Date + Different Time Slot (Re-usable / Non-overlapping) ---\n";
    // Attempt to assign the SAME vehicle to Safari 3 (Today Evening) -> MUST SUCCEED
    $res3 = $allocationService->assignToSafari($s3Id, $testVehicleId);
    assertCondition($res3['ok'] === true, "Assign same Vehicle {$testVehicleId} to Safari 3 (Today Evening)", $res3['message'] ?? '');

    // When excluding s3Id, the vehicle is free for the evening slot
    assertCondition(!in_array($testVehicleId, $allocationService->getBusyVehicleIds($today, 2, $s3Id), true), "Vehicle {$testVehicleId} is NOT busy for Evening slot when editing Safari 3");

    echo "\n--- TEST CASE 3: Different Dates + Same Time Slot (Available) ---\n";
    // Attempt to assign the SAME vehicle to Safari 4 (Tomorrow Morning) -> MUST SUCCEED
    $res4 = $allocationService->assignToSafari($s4Id, $testVehicleId);
    assertCondition($res4['ok'] === true, "Assign same Vehicle {$testVehicleId} to Safari 4 (Tomorrow Morning)", $res4['message'] ?? '');

    echo "\n--- TEST CASE 4: Capacity & Status Edge Cases ---\n";
    // Safari 5 with high guest count exceeding vehicle capacity
    $s5Id = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 1,
        'time_slot_id' => 1,
        'safari_date' => '2026-09-10',
        'guest_count' => $testVehicleCapacity + 5,
        'status' => 'scheduled'
    ]);
    $res5 = $allocationService->assignToSafari($s5Id, $testVehicleId);
    assertCondition($res5['ok'] === false, "Reject vehicle when guest count exceeds capacity ({$testVehicleCapacity})", $res5['message'] ?? '');

    // Safari 6: Cancelled safari releases the vehicle
    // Cancel Safari 1 and verify Safari 2 can now take Vehicle 1
    Safari::update($s1Id, ['status' => 'cancelled']);
    $res2AfterCancel = $allocationService->assignToSafari($s2Id, $testVehicleId);
    assertCondition($res2AfterCancel['ok'] === true, "After Safari 1 cancelled, Safari 2 can now be assigned Vehicle {$testVehicleId}", $res2AfterCancel['message'] ?? '');

    echo "\n--- TEST CASE 5: Full Day (06:00-18:00) vs Morning & Evening Overlaps ---\n";
    // Safari 7: Full Day slot (Slot 3: 06:00 - 18:00) on a new date
    $fullDayDate = '2026-09-15';
    $sFullDayId = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 3,
        'time_slot_id' => 3, // Full Day
        'safari_date' => $fullDayDate,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);
    $resFullDay = $allocationService->assignToSafari($sFullDayId, $testVehicleId);
    assertCondition($resFullDay['ok'] === true, "Assign Vehicle {$testVehicleId} to Full Day Safari (06:00-18:00)");

    // Safari 8: Morning slot (06:00 - 09:00) on the same date -> MUST FAIL
    $sMorningOnFullDayId = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 1,
        'time_slot_id' => 1,
        'safari_date' => $fullDayDate,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);
    $resMorningOnFullDay = $allocationService->assignToSafari($sMorningOnFullDayId, $testVehicleId);
    assertCondition($resMorningOnFullDay['ok'] === false, "Reject assigning same Vehicle {$testVehicleId} to Morning Safari when Full Day is assigned", $resMorningOnFullDay['message'] ?? '');

    // Safari 9: Evening slot (15:00 - 18:00) on the same date -> MUST FAIL
    $sEveningOnFullDayId = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 2,
        'time_slot_id' => 2,
        'safari_date' => $fullDayDate,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);
    $resEveningOnFullDay = $allocationService->assignToSafari($sEveningOnFullDayId, $testVehicleId);
    assertCondition($resEveningOnFullDay['ok'] === false, "Reject assigning same Vehicle {$testVehicleId} to Evening Safari when Full Day is assigned", $resEveningOnFullDay['message'] ?? '');

    // Safari 10: Night slot (Slot 4: 19:00 - 21:00) on the same date -> MUST SUCCEED (starts after Full Day ends at 18:00)
    $sNightOnFullDayId = Safari::create([
        'booking_id' => $bookingId,
        'safari_package_id' => 9,
        'time_slot_id' => 4, // Night
        'safari_date' => $fullDayDate,
        'guest_count' => 2,
        'status' => 'scheduled'
    ]);
    $resNightOnFullDay = $allocationService->assignToSafari($sNightOnFullDayId, $testVehicleId);
    assertCondition($resNightOnFullDay['ok'] === true, "Assign same Vehicle {$testVehicleId} to Night Safari (19:00-21:00) after Full Day finishes at 18:00", $resNightOnFullDay['message'] ?? '');

} finally {
    // Rollback so no test entries remain in database
    $pdo->rollBack();
    echo "\n[i] Test database changes rolled back cleanly.\n";
}

echo "\n====================================================\n";
echo "SUMMARY: {$passedCount} / {$totalTests} tests passed.\n";
echo "====================================================\n";

if ($passedCount === $totalTests) {
    exit(0);
} else {
    exit(1);
}
