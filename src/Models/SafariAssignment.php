<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SafariAssignment extends Model
{
    protected static string $table = 'safari_assignments';
    protected static array $fillable = ['safari_id', 'guide_id', 'vehicle_id', 'status', 'assigned_at'];

    public static function forSafari(int $safariId): ?array
    {
        return static::firstWhere('safari_id', $safariId);
    }
}