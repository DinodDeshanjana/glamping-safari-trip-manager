<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealPlan extends Model
{
    protected static string $table = 'meal_plans';
    protected static array $fillable = ['name', 'plan_type', 'base_price_per_person', 'description', 'meal_time_id'];

    public static function allWithMealTime(string $orderBy = 'name ASC'): array
    {
        return static::db()->fetchAll(
            'SELECT mp.*, mt.meal_name, mt.start_time, mt.end_time
             FROM meal_plans mp
             LEFT JOIN meal_times mt ON mt.id = mp.meal_time_id
             ORDER BY ' . $orderBy
        );
    }
}