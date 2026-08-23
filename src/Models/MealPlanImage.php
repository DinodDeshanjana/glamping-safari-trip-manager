<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealPlanImage extends Model
{
    protected static string $table = 'meal_plan_images';
    protected static array $fillable = ['meal_plan_id', 'image_path', 'sort_order'];

    /** @return array<int, array<string, mixed>> */
    public static function forPlan(int $planId): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM `meal_plan_images`
             WHERE `meal_plan_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC',
            [$planId]
        );
    }

    /** URL of the first image for a meal plan, or null when the plan has no gallery. */
    public static function firstUrl(int $planId): ?string
    {
        $row = static::db()->fetch(
            'SELECT `image_path` FROM `meal_plan_images`
             WHERE `meal_plan_id` = ?
             ORDER BY `sort_order` ASC, `id` ASC LIMIT 1',
            [$planId]
        );

        return $row === null ? null : (string) $row['image_path'];
    }
}
