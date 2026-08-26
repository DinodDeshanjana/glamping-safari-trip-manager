<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SafariPackage extends Model
{
    protected static string $table = 'safari_packages';
    protected static array $fillable = ['name', 'safari_type', 'start_time', 'end_time', 'duration', 'base_price_per_person', 'description'];

    public static function allWithSlot(string $orderBy = 'name ASC', ?string $q = null): array
    {
        $sql = 'SELECT sp.*, sp.safari_type AS slot_name
             FROM safari_packages sp';
        $params = [];

        if ($q !== null && trim($q) !== '') {
            $sql .= ' WHERE sp.name LIKE ? OR sp.description LIKE ? OR sp.safari_type LIKE ?';
            $like = '%' . trim($q) . '%';
            $params = [$like, $like, $like];
        }

        $sql .= ' ORDER BY ' . $orderBy;

        return static::db()->fetchAll($sql, $params);
    }
}