<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SafariPackage extends Model
{
    protected static string $table = 'safari_packages';
    protected static array $fillable = ['name', 'duration', 'base_price_per_person', 'description'];
}