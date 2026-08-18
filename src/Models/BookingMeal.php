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
            'SELECT bm.*, mp.name AS plan_name, mp.plan_type, mp.base_price_per_person, mt.meal_name
             FROM booking_meals bm
             JOIN meal_plans mp ON mp.id = bm.meal_plan_id
             LEFT JOIN meal_times mt ON mt.id = mp.meal_time_id
             WHERE bm.booking_id = ?
             ORDER BY bm.id ASC',
            [$bookingId]
        );
    }
}