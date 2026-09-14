<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Safari extends Model
{
    protected static string $table = 'safaris';
    protected static array $fillable = [
        'booking_id', 'safari_package_id', 'safari_date', 'guest_count', 'status',
    ];

    public static function withRelations($id): ?array
    {
        return static::db()->fetch(
            'SELECT s.*, sp.name AS package_name, sp.base_price_per_person,
                    sp.safari_type AS slot_name, sp.safari_type, sp.start_time, sp.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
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
                    sp.safari_type AS slot_name, sp.safari_type, sp.start_time, sp.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE s.booking_id = ?
             ORDER BY s.safari_date ASC, sp.start_time ASC',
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
                    sp.safari_type AS slot_name, sp.safari_type, sp.start_time, sp.end_time,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone,
                    t.tent_number,
                    tt.name AS tent_type_name
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN bookings b ON b.id = s.booking_id
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE ' . implode(' AND ', $conditions) . '
             ORDER BY s.safari_date ' . $orderBy . ', sp.start_time ASC',
            $params
        );
    }

    public static function unassigned(int $limit = 0): array
    {
        $sql = 'SELECT s.*, sp.name AS package_name, b.booking_reference,
                        sp.safari_type AS slot_name, sp.safari_type, sp.start_time, sp.end_time
                 FROM safaris s
                 JOIN safari_packages sp ON sp.id = s.safari_package_id
                 JOIN bookings b ON b.id = s.booking_id
                 WHERE s.status IN (\'scheduled\', \'assigned\')
                   AND b.status IN (\'confirmed\',\'checked_in\',\'payment_verified\',\'checked_out\',\'completed\')
                   AND s.safari_date >= CURDATE()
                   AND NOT EXISTS (
                       SELECT 1 FROM safari_assignments sa
                       WHERE sa.safari_id = s.id AND sa.status = \'assigned\'
                   )
                 ORDER BY s.safari_date ASC, sp.start_time ASC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return static::db()->fetchAll($sql);
    }

    public static function scheduleForDate(string $date): array
    {
        return static::db()->fetchAll(
            'SELECT s.*, sp.name AS package_name, sp.duration,
                    sp.safari_type AS slot_name, sp.safari_type, sp.start_time, sp.end_time,
                    b.booking_reference, u.full_name AS guest_name,
                    sa.id AS assignment_id, sa.vehicle_id, sa.status AS assignment_status,
                    v.name AS vehicle_name, v.license_plate, v.driver_name, v.driver_phone
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN bookings b ON b.id = s.booking_id
             JOIN users u ON u.id = b.user_id
             LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
             LEFT JOIN vehicles v ON v.id = sa.vehicle_id
             WHERE s.safari_date = ?
             ORDER BY sp.start_time ASC, s.id ASC',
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

    /**
     * Upcoming 7-day scheduled safari drives with session split.
     */
    public static function upcoming7DaysSchedule(?string $referenceDate = null): array
    {
        $ref = $referenceDate ? date('Y-m-d', strtotime($referenceDate)) : date('Y-m-d');
        $end = date('Y-m-d', strtotime($ref . ' +6 days'));

        $schedule = [];
        for ($i = 0; $i < 7; $i++) {
            $d = date('Y-m-d', strtotime($ref . " +$i days"));
            $schedule[$d] = [
                'date' => $d,
                'label' => date('D, j M', strtotime($d)),
                'short_label' => date('D', strtotime($d)),
                'safaris' => 0,
                'guests' => 0,
                'morning' => 0,
                'evening' => 0,
            ];
        }

        $rows = static::db()->fetchAll(
            "SELECT s.safari_date, sp.safari_type, COUNT(*) as safari_count, SUM(s.guest_count) as guest_count
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             WHERE s.safari_date BETWEEN ? AND ?
               AND s.status != 'cancelled'
             GROUP BY s.safari_date, sp.safari_type",
            [$ref, $end]
        );

        foreach ($rows as $r) {
            $d = (string) $r['safari_date'];
            if (isset($schedule[$d])) {
                $schedule[$d]['safaris'] += (int) $r['safari_count'];
                $schedule[$d]['guests'] += (int) ($r['guest_count'] ?? 0);
                if (str_contains(strtolower((string) $r['safari_type']), 'morning')) {
                    $schedule[$d]['morning'] += (int) $r['safari_count'];
                } else {
                    $schedule[$d]['evening'] += (int) $r['safari_count'];
                }
            }
        }

        return array_values($schedule);
    }

    /**
     * Past 30-day recorded game drive dispatch activity and guest flow.
     */
    public static function past30DaysHistory(?string $referenceDate = null): array
    {
        $ref = $referenceDate ? date('Y-m-d', strtotime($referenceDate)) : date('Y-m-d');
        $start = date('Y-m-d', strtotime($ref . ' -29 days'));

        $history = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime($ref . " -$i days"));
            $history[$d] = [
                'date' => $d,
                'label' => date('j M', strtotime($d)),
                'short_date' => date('d/m', strtotime($d)),
                'safaris' => 0,
                'guests' => 0,
            ];
        }

        $rows = static::db()->fetchAll(
            "SELECT s.safari_date, COUNT(*) as safari_count, SUM(s.guest_count) as guest_count
             FROM safaris s
             WHERE s.safari_date BETWEEN ? AND ?
               AND s.status != 'cancelled'
             GROUP BY s.safari_date",
            [$start, $ref]
        );

        foreach ($rows as $r) {
            $d = (string) $r['safari_date'];
            if (isset($history[$d])) {
                $history[$d]['safaris'] += (int) $r['safari_count'];
                $history[$d]['guests'] += (int) ($r['guest_count'] ?? 0);
            }
        }

        return array_values($history);
    }
}