<?php

declare(strict_types=1);

/**
 * CLI Command: Clean up expired reservation holds
 * (20-minute wizard hold + 20-minute deposit-slip payment window)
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

echo "Cancelled {$count} expired reservation hold(s).\n";
echo "========================================================\n";
exit(0);
