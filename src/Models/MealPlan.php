<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealPlan extends Model
{
    protected static string $table = 'meal_plans';
    protected static array $fillable = ['name', 'meal_type', 'start_time', 'end_time', 'plan_type', 'base_price_per_person', 'description'];

    public static function allWithMealTime(string $orderBy = 'name ASC', ?string $q = null): array
    {
        $sql = 'SELECT mp.*, mp.meal_type AS meal_name
             FROM meal_plans mp';
        $params = [];

        if ($q !== null && trim($q) !== '') {
            $sql .= ' WHERE mp.name LIKE ? OR mp.description LIKE ? OR mp.plan_type LIKE ? OR mp.meal_type LIKE ?';
            $like = '%' . trim($q) . '%';
            $params = [$like, $like, $like, $like];
        }

        $sql .= ' ORDER BY ' . $orderBy;

        return static::db()->fetchAll($sql, $params);
    }
}