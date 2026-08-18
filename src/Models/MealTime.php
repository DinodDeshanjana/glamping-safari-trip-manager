<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealTime extends Model
{
    protected static string $table = 'meal_times';
    protected static array $fillable = ['meal_name', 'start_time', 'end_time'];

    public static function allWithRange(string $orderBy = 'id ASC'): array
    {
        $rows = static::all($orderBy);

        foreach ($rows as &$row) {
            $row['label'] = $row['meal_name'] . ' (' . substr((string) $row['start_time'], 0, 5) . ' - ' . substr((string) $row['end_time'], 0, 5) . ')';
        }

        return $rows;
    }
}