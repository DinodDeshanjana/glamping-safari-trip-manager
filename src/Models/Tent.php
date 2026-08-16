<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Tent extends Model
{
    protected static string $table = 'tents';
    protected static array $fillable = ['tent_type_id', 'tent_number', 'status'];

    public static function withType(int|string $id): ?array
    {
        return static::db()->fetch(
            'SELECT t.*, tt.name AS tent_type_name, tt.capacity, tt.base_price_per_night, tt.has_ac,
                    tt.has_private_bath, tt.has_private_pool
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE t.id = ? LIMIT 1',
            [$id]
        );
    }
}