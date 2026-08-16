<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class MealPlan extends Model
{
    protected static string $table = 'meal_plans';
    protected static array $fillable = ['name', 'plan_type', 'base_price_per_person', 'description'];
}