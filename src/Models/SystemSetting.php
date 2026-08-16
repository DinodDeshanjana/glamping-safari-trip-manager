<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class SystemSetting extends Model
{
    protected static string $table = 'system_settings';
    protected static array $fillable = ['setting_key', 'setting_value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $row = static::firstWhere('setting_key', $key);

        return $row['setting_value'] ?? $default;
    }

    public static function set(string $key, string $value): void
    {
        $existing = static::firstWhere('setting_key', $key);

        if ($existing) {
            static::update((int) $existing['id'], ['setting_value' => $value]);
        } else {
            static::create(['setting_key' => $key, 'setting_value' => $value]);
        }
    }
}