<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class BookingGuest extends Model
{
    protected static string $table = 'booking_guests';
    protected static array $fillable = ['booking_id', 'guest_id'];

    public static function allForBooking(int $bookingId): array
    {
        return static::db()->fetchAll(
            'SELECT bg.id AS pivot_id, g.*
             FROM booking_guests bg
             JOIN guests g ON g.id = bg.guest_id
             WHERE bg.booking_id = ?
             ORDER BY bg.id ASC',
            [$bookingId]
        );
    }
}