<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Tent extends Model
{
    protected static string $table = 'tents';
    protected static array $fillable = ['tent_type_id', 'tent_number', 'status'];

    public static function withType($id): ?array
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
            'SELECT t.*, tt.name AS tent_type_name, tt.capacity, tt.base_price_per_night, tt.has_ac,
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
                     ORDER BY b.id DESC LIMIT 1) AS active_booking_reference,
                    (SELECT u.full_name FROM bookings b JOIN users u ON u.id = b.user_id
                     WHERE b.tent_id = t.id
                       AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                       AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                     ORDER BY b.id DESC LIMIT 1) AS active_guest_name,
                    (SELECT b.check_out FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                       AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                     ORDER BY b.id DESC LIMIT 1) AS active_check_out,
                    -- Next upcoming reservation (any non-cancelled booking with future check-in)
                    (SELECT b.id FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_booking_id,
                    (SELECT b.booking_reference FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_booking_reference,
                    (SELECT b.status FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_booking_status,
                    (SELECT b.check_in FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_booking_check_in,
                    (SELECT b.check_out FROM bookings b
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_booking_check_out,
                    (SELECT u.full_name FROM bookings b JOIN users u ON u.id = b.user_id
                     WHERE b.tent_id = t.id
                       AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                       AND b.check_in > CURDATE()
                     ORDER BY b.check_in ASC LIMIT 1) AS next_guest_name
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id
             ORDER BY t.tent_number ASC'
        );
    }

    /**
     * Occupancy snapshot for an arbitrary date range – used by the PMS filter.
     * For each physical tent we attach the single overlapping booking (if any)
     * that blocks the tent for [$checkIn, $checkOut). Maintenance tents are
     * never considered available even without a booking.
     *
     * @return array<int, array<string,mixed>>
     */
    public static function allWithOccupancyForRange(string $checkIn, string $checkOut): array
    {
        return static::db()->fetchAll(
            'SELECT t.*, tt.name AS tent_type_name, tt.capacity, tt.base_price_per_night, tt.has_ac,
                    tt.has_private_bath, tt.has_private_pool,
                    -- In-house right now (for Occupied pill when viewing today)
                    (SELECT b.id FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                        AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                      ORDER BY b.id DESC LIMIT 1) AS active_booking_id,
                    (SELECT b.booking_reference FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status IN (\'payment_verified\', \'confirmed\', \'checked_in\')
                        AND b.check_in <= CURDATE() AND b.check_out > CURDATE()
                      ORDER BY b.id DESC LIMIT 1) AS active_booking_reference,
                    -- Overlapping booking for the selected range (any blocking status)
                    (SELECT b.id FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_booking_id,
                    (SELECT b.booking_reference FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_booking_reference,
                    (SELECT b.status FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_booking_status,
                    (SELECT b.check_in FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_booking_check_in,
                    (SELECT b.check_out FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_booking_check_out,
                    (SELECT u.full_name FROM bookings b JOIN users u ON u.id = b.user_id
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in < ? AND b.check_out > ?
                      ORDER BY b.check_in ASC LIMIT 1) AS range_guest_name,
                    -- Keep next upcoming for the non-filtered footer hint
                    (SELECT b.id FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_booking_id,
                    (SELECT b.booking_reference FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_booking_reference,
                    (SELECT b.status FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_booking_status,
                    (SELECT b.check_in FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_booking_check_in,
                    (SELECT b.check_out FROM bookings b
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_booking_check_out,
                    (SELECT u.full_name FROM bookings b JOIN users u ON u.id = b.user_id
                      WHERE b.tent_id = t.id
                        AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
                        AND b.check_in > CURDATE()
                      ORDER BY b.check_in ASC LIMIT 1) AS next_guest_name
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id
             ORDER BY t.tent_number ASC',
            // 6×2 params for the range sub-queries (12 values)
            [$checkOut, $checkIn, $checkOut, $checkIn, $checkOut, $checkIn, $checkOut, $checkIn, $checkOut, $checkIn, $checkOut, $checkIn]
        );
    }

    /**
     * Get counts of tents grouped by status (available, occupied, maintenance).
     *
     * @return array{available: int, occupied: int, maintenance: int}
     */
    public static function statusCounts(): array
    {
        $rows = static::db()->fetchAll('SELECT status, COUNT(*) AS c FROM tents GROUP BY status');
        $counts = [
            'available' => 0,
            'occupied' => 0,
            'maintenance' => 0,
        ];
        foreach ($rows as $r) {
            $status = (string) ($r['status'] ?? '');
            if (isset($counts[$status])) {
                $counts[$status] = (int) ($r['c'] ?? 0);
            }
        }

        return $counts;
    }
}