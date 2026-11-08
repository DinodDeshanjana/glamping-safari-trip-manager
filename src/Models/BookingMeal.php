<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class BookingMeal extends Model
{
    protected static string $table = 'booking_meals';
    protected static array $fillable = ['booking_id', 'meal_plan_id', 'meal_date', 'guest_count'];

    public static function allForBooking(int $bookingId): array
    {
        return static::db()->fetchAll(
            'SELECT bm.*, mp.name AS plan_name, mp.plan_type, mp.base_price_per_person, mp.meal_type AS meal_name, mp.meal_type, mp.start_time, mp.end_time
             FROM booking_meals bm
             JOIN meal_plans mp ON mp.id = bm.meal_plan_id
             WHERE bm.booking_id = ?
             ORDER BY bm.id ASC',
            [$bookingId]
        );
    }

    /**
     * Meal service schedule used by the Operations Coordinator area.
     *
     * Recurring plans (meal_date NULL) are expanded to one row per night of the
     * stay, matching how they are priced (price x nights). Cancelled bookings
     * are excluded.
     *
     * @param int|null    $bookingId Limit to a single booking.
     * @param string|null $dateFrom  Inclusive lower bound on the effective meal date.
     * @param string|null $dateTo    Inclusive upper bound on the effective meal date.
     * @return array<int, array<string, mixed>>
     */
    public static function serviceSchedule(?int $bookingId = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $where = ["x.booking_status <> 'cancelled'"];
        $params = [];

        if ($bookingId !== null) {
            $where[] = 'x.booking_id = ?';
            $params[] = $bookingId;
        }
        if ($dateFrom !== null) {
            $where[] = 'x.meal_date >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo !== null) {
            $where[] = 'x.meal_date <= ?';
            $params[] = $dateTo;
        }

        return static::db()->fetchAll(
            "WITH RECURSIVE stay_nights AS (
                 SELECT b.id AS booking_id, b.check_in AS night_date
                 FROM bookings b
                 WHERE b.check_out > b.check_in
                 UNION ALL
                 SELECT sn.booking_id, sn.night_date + INTERVAL 1 DAY
                 FROM stay_nights sn
                 JOIN bookings b2 ON b2.id = sn.booking_id
                 WHERE sn.night_date + INTERVAL 1 DAY < b2.check_out
             )
             SELECT x.*
             FROM (
                 SELECT bm.id, bm.booking_id, bm.meal_plan_id,
                        COALESCE(bm.meal_date, sn.night_date) AS meal_date,
                        bm.guest_count,
                        mp.name AS plan_name, mp.plan_type,
                        mp.meal_type AS meal_name, mp.meal_type, mp.start_time, mp.end_time,
                        b.booking_reference, b.status AS booking_status,
                        b.check_in, b.check_out,
                        u.full_name AS customer_name,
                        u.email AS customer_email,
                        u.phone AS customer_phone,
                        t.tent_number,
                        tt.name AS tent_type_name,
                        (SELECT GROUP_CONCAT(DISTINCT g.dietary_notes SEPARATOR '; ')
                         FROM booking_guests bg
                         JOIN guests g ON g.id = bg.guest_id
                         WHERE bg.booking_id = b.id
                           AND g.dietary_notes IS NOT NULL
                           AND g.dietary_notes <> '') AS special_requests
                 FROM booking_meals bm
                 JOIN meal_plans mp ON mp.id = bm.meal_plan_id
                 JOIN bookings b ON b.id = bm.booking_id
                 JOIN users u ON u.id = b.user_id
                 LEFT JOIN tents t ON t.id = b.tent_id
                 LEFT JOIN tent_types tt ON tt.id = t.tent_type_id
                 LEFT JOIN stay_nights sn ON sn.booking_id = bm.booking_id AND bm.meal_date IS NULL
             ) x
             WHERE " . implode(' AND ', $where) . "
             ORDER BY x.meal_date ASC, x.start_time ASC, x.customer_name ASC",
            $params
        );
    }
}