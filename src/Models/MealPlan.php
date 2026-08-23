<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealPlan extends Model
{
    protected static string $table = 'meal_plans';
    protected static array $fillable = ['name', 'plan_type', 'base_price_per_person', 'description', 'meal_time_id'];

    public static function allWithMealTime(string $orderBy = 'name ASC', ?string $q = null): array
    {
        $sql = 'SELECT mp.*, mt.meal_name, mt.start_time, mt.end_time
             FROM meal_plans mp
             LEFT JOIN meal_times mt ON mt.id = mp.meal_time_id';
        $params = [];

        if ($q !== null && trim($q) !== '') {
            $sql .= ' WHERE mp.name LIKE ? OR mp.description LIKE ? OR mp.plan_type LIKE ? OR mt.meal_name LIKE ?';
            $like = '%' . trim($q) . '%';
            $params = [$like, $like, $like, $like];
        }

        $sql .= ' ORDER BY ' . $orderBy;

        return static::db()->fetchAll($sql, $params);
    }
}