<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class TentType extends Model
{
    protected static string $table = 'tent_types';
    protected static array $fillable = [
        'name', 'capacity', 'has_ac', 'has_private_bath', 'has_private_pool', 'base_price_per_night', 'description',
    ];
}