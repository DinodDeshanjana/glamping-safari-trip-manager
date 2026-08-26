<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Safari extends Model
{
    protected static string $table = 'safaris';
    protected static array $fillable = [
        'booking_id', 'safari_package_id', 'time_slot_id', 'safari_date', 'guest_count', 'status',
    ];

    public static function withRelations($id): ?array
    {
        return static::db()->fetch(
            'SELECT s.*, sp.name AS package_name, sp.base_price_per_person,
                    st.slot_name, st.start_time, st.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN safari_time_slots st ON st.id = s.time_slot_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE s.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function allForBooking(int $bookingId): array
    {
        return static::db()->fetchAll(
            'SELECT s.*, sp.name AS package_name, sp.base_price_per_person,
                    st.slot_name, st.start_time, st.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN safari_time_slots st ON st.id = s.time_slot_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE s.booking_id = ?
             ORDER BY s.safari_date ASC, st.start_time ASC',
            [$bookingId]
        );
    }

    public static function pendingByDate(string $orderBy = 'ASC', ?string $dateFrom = null, ?string $dateTo = null): array
    {
        // Show safaris for bookings that are dispatch-ready (deposit verified/confirmed)
        $conditions = ["s.status IN ('scheduled', 'assigned', 'ready', 'in_progress', 'completed')", "b.status IN ('confirmed','checked_in','payment_verified','checked_out','completed')"];
        $params = [];

        if ($dateFrom !== null) {
            $conditions[] = 's.safari_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo !== null) {
            $conditions[] = 's.safari_date <= ?';
            $params[] = $dateTo;
        }

        return static::db()->fetchAll(
            'SELECT s.*, sp.name AS package_name, b.booking_reference, b.check_in, b.check_out,
                    u.full_name AS customer_name,
                    st.slot_name, st.start_time, st.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone,
                    t.tent_number,
                    tt.name AS tent_type_name
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN safari_time_slots st ON st.id = s.time_slot_id
             JOIN bookings b ON b.id = s.booking_id
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE ' . implode(' AND ', $conditions) . '
             ORDER BY s.safari_date ' . $orderBy . ', st.start_time ASC',
            $params
        );
    }

    public static function unassigned(int $limit = 0): array
    {
        $sql = 'SELECT s.*, sp.name AS package_name, b.booking_reference,
                        st.slot_name, st.start_time, st.end_time
                 FROM safaris s
                 JOIN safari_packages sp ON sp.id = s.safari_package_id
                 JOIN safari_time_slots st ON st.id = s.time_slot_id
                 JOIN bookings b ON b.id = s.booking_id
                 WHERE s.status IN (\'scheduled\', \'assigned\')
                   AND b.status IN (\'confirmed\',\'checked_in\',\'payment_verified\',\'checked_out\',\'completed\')
                   AND s.safari_date >= CURDATE()
                   AND NOT EXISTS (
                       SELECT 1 FROM safari_assignments sa
                       WHERE sa.safari_id = s.id AND sa.status = \'assigned\'
                   )
                 ORDER BY s.safari_date ASC, st.start_time ASC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return static::db()->fetchAll($sql);
    }

    public static function scheduleForDate(string $date): array
    {
        return static::db()->fetchAll(
            'SELECT s.*, sp.name AS package_name, sp.duration,
                    st.slot_name, st.start_time, st.end_time,
                    b.booking_reference, u.full_name AS guest_name,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN safari_time_slots st ON st.id = s.time_slot_id
             JOIN bookings b ON b.id = s.booking_id
             JOIN users u ON u.id = b.user_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE s.safari_date = ?
             ORDER BY st.start_time ASC, s.id ASC',
            [$date]
        );
    }

    public static function unassignedCount(): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c
             FROM safaris s
             JOIN bookings b ON b.id = s.booking_id
             WHERE s.status IN (\'scheduled\', \'assigned\')
               AND b.status IN (\'confirmed\',\'checked_in\',\'payment_verified\',\'checked_out\',\'completed\')
               AND s.safari_date >= CURDATE()
               AND NOT EXISTS (
                   SELECT 1 FROM safari_assignments sa
                   WHERE sa.safari_id = s.id AND sa.status = \'assigned\'
               )'
        );

        return (int) ($row['c'] ?? 0);
    }
}