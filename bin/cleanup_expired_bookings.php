<?php

declare(strict_types=1);

/**
 * CLI Command: Clean up expired pre-booking holds (20-minute TTL)
 * Usage: php bin/cleanup_expired_bookings.php
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Models\Booking;

Config::load();

echo "========================================================\n";
echo " Yala Green Trails - Expired Pre-Booking Cleanup Runner\n";
echo " Execution Time: " . date('Y-m-d H:i:s') . "\n";
echo "========================================================\n";

$count = Booking::cleanupExpiredPreBookings();

echo "Cancelled {$count} expired pre-booking reservation(s).\n";
echo "========================================================\n";
exit(0);
