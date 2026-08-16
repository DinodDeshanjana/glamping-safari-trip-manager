<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Simple .env loader (no dependencies).
 */
final class Config
{
    private static array $items = [];

    public static function load(): void
    {
        $envFile = dirname(__DIR__, 2) . '/.env';

        if (is_file($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$key, $value] = array_map('trim', explode('=', $line, 2));
                    $value = trim($value, "\"'");
                    self::$items[$key] = $value;
                }
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$items[$key] ?? $default;
    }
}