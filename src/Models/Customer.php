<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Customer extends Model
{
    protected static string $table = 'customers';
    protected static array $fillable = ['user_id', 'nationality', 'passport_number', 'address'];

    public static function findByUserId(int $userId): ?array
    {
        return static::firstWhere('user_id', $userId);
    }
}