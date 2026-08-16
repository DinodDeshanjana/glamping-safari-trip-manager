<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Promotion extends Model
{
    protected static string $table = 'promotions';
    protected static array $fillable = ['code', 'discount_type', 'value', 'valid_from', 'valid_to', 'min_nights'];

    public static function findByCode(string $code): ?array
    {
        return static::firstWhere('code', strtoupper($code));
    }

    public static function validByCode(string $code, int $nights, string $date = null): ?array
    {
        $date = $date ?? date('Y-m-d');

        return static::db()->fetch(
            'SELECT * FROM promotions
             WHERE code = ? AND valid_from <= ? AND valid_to >= ? AND min_nights <= ?
             LIMIT 1',
            [strtoupper($code), $date, $date, $nights]
        );
    }
}