<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Vehicle extends Model
{
    protected static string $table = 'vehicles';
    protected static array $fillable = ['name', 'capacity', 'type', 'license_plate', 'driver_name', 'driver_phone'];
}