<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SafariPackage extends Model
{
    protected static string $table = 'safari_packages';
    protected static array $fillable = ['name', 'duration', 'base_price_per_person', 'description', 'time_slot_id'];

    public static function allWithSlot(string $orderBy = 'name ASC', ?string $q = null): array
    {
        $sql = 'SELECT sp.*, st.slot_name, st.start_time, st.end_time
             FROM safari_packages sp
             LEFT JOIN safari_time_slots st ON st.id = sp.time_slot_id';
        $params = [];

        if ($q !== null && trim($q) !== '') {
            $sql .= ' WHERE sp.name LIKE ? OR sp.description LIKE ? OR st.slot_name LIKE ?';
            $like = '%' . trim($q) . '%';
            $params = [$like, $like, $like];
        }

        $sql .= ' ORDER BY ' . $orderBy;

        return static::db()->fetchAll($sql, $params);
    }
}