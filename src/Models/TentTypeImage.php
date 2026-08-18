<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class TentTypeImage extends Model
{
    protected static string $table = 'tent_type_images';
    protected static array $fillable = ['tent_type_id', 'image_path', 'sort_order'];

    /** @return array<int, array<string, mixed>> */
    public static function forType(int $tentTypeId): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM `tent_type_images`
             WHERE `tent_type_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC',
            [$tentTypeId]
        );
    }

    /** URL of the first image for a tent type, or null when the type has no gallery. */
    public static function firstUrl(int $tentTypeId): ?string
    {
        $row = static::db()->fetch(
            'SELECT `image_path` FROM `tent_type_images`
             WHERE `tent_type_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC LIMIT 1',
            [$tentTypeId]
        );

        return $row === null ? null : (string) $row['image_path'];
    }
}