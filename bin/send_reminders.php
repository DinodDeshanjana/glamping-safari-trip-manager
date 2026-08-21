<?php

declare(strict_types=1);

/**
 * CLI Command: Send 24-hour pre-arrival check-in reminder emails
 * Usage: php bin/send_reminders.php
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Models\Booking;
use App\Models\EmailLog;
use App\Services\EmailService;
use App\Services\NotificationService;

Config::load();

$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

echo "========================================================\n";
echo " Yala Green Trails - 24-Hour Check-in Reminder Runner\n";
echo " Execution Time: " . date('Y-m-d H:i:s') . "\n";
echo " Target Check-in Date: " . $tomorrow . "\n";
echo "========================================================\n";

$bookings = Booking::db()->fetchAll(
    'SELECT b.id, b.booking_reference, b.user_id, b.check_in, u.full_name, u.email
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     WHERE b.check_in = ?
       AND b.status = "confirmed"',
    [$tomorrow]
);

$count = count($bookings);
echo "Found {$count} confirmed booking(s) arriving tomorrow.\n\n";

$sentCount = 0;
$skippedCount = 0;
$failedCount = 0;

foreach ($bookings as $b) {
    $bookingId = (int) $b['id'];
    $ref = (string) $b['booking_reference'];
    $name = (string) $b['full_name'];

    // Check duplicate prevention
    if (EmailLog::hasSent($bookingId, 'checkin_reminder')) {
        echo " - [SKIPPED] Booking {$ref} ({$name}): Reminder already sent.\n";
        $skippedCount++;
        continue;
    }

    echo " - [SENDING] Booking {$ref} ({$name}) ... ";
    $success = EmailService::sendCheckinReminder($bookingId);

    if ($success) {
        NotificationService::notifyUser(
            (int) $b['user_id'],
            'checkin_reminder',
            'Your Yala safari glamping stay begins tomorrow! Check-in starts at 2:00 PM.',
            $bookingId
        );
        echo "SUCCESS (Sent & Logged)\n";
        $sentCount++;
    } else {
        echo "FAILED (Check email.log or email_logs table)\n";
        $failedCount++;
    }
}

echo "\n========================================================\n";
echo " Summary: {$sentCount} sent, {$skippedCount} skipped, {$failedCount} failed.\n";
echo "========================================================\n";
exit(0);