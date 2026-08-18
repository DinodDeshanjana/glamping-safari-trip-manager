<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SafariPackageImage extends Model
{
    protected static string $table = 'safari_package_images';
    protected static array $fillable = ['safari_package_id', 'image_path', 'sort_order'];

    /** @return array<int, array<string, mixed>> */
    public static function forPackage(int $packageId): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM `safari_package_images`
             WHERE `safari_package_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC',
            [$packageId]
        );
    }

    /** URL of the first image for a package, or null when the package has no gallery. */
    public static function firstUrl(int $packageId): ?string
    {
        $row = static::db()->fetch(
            'SELECT `image_path` FROM `safari_package_images`
             WHERE `safari_package_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC LIMIT 1',
            [$packageId]
        );

        return $row === null ? null : (string) $row['image_path'];
    }
}