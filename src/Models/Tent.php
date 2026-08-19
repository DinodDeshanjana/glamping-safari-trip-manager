<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Tent extends Model
{
    protected static string $table = 'tents';
    protected static array $fillable = ['tent_type_id', 'tent_number', 'status'];

    public static function withType(int|string $id): ?array
    {
        return static::db()->fetch(
            'SELECT t.*, tt.name AS tent_type_name, tt.capacity, tt.base_price_per_night, tt.has_ac,
                    tt.has_private_bath, tt.has_private_pool
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE t.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function allWithTypeAndActiveBooking(): array
    {
        return static::db()->fetchAll(
            'SELECT t.*, tt.name AS tent_type_name, tt.capacity, tt.has_ac,
                    tt.has_private_bath, tt.has_private_pool,
                    (SELECT b.id FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                       AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                     ORDER BY b.id DESC LIMIT 1) AS active_booking_id,
                    (SELECT b.booking_reference FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                       AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                     ORDER BY b.id DESC LIMIT 1) AS active_booking_reference
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id
             ORDER BY tt.name ASC, t.tent_number ASC'
        );
    }
}