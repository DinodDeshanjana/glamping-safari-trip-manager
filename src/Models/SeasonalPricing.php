<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SeasonalPricing extends Model
{
    protected static string $table = 'seasonal_pricing';
    protected static array $fillable = ['season_name', 'start_date', 'end_date', 'multiplier'];

    public static function forDate(string $date): ?array
    {
        return static::db()->fetch(
            'SELECT * FROM seasonal_pricing
             WHERE ? BETWEEN start_date AND end_date
             ORDER BY id DESC LIMIT 1',
            [$date]
        );
    }
}