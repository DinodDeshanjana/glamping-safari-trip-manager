<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Guide extends Model
{
    protected static string $table = 'guides';
    protected static array $fillable = ['name', 'skill', 'phone'];
}