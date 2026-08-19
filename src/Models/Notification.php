<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    protected static string $table = 'notifications';
    protected static array $fillable = ['user_id', 'type', 'message', 'booking_id', 'is_read'];

    public static function unreadCount(int $userId): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0',
            [$userId]
        );

        return (int) ($row['c'] ?? 0);
    }

    public static function latestForUser(int $userId, int $limit = 5): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM notifications
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC
             LIMIT ?',
            [$userId, $limit]
        );
    }

    public static function allForUser(int $userId): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM notifications
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC',
            [$userId]
        );
    }

    public static function markAsRead(int $id, int $userId): void
    {
        static::db()->execute(
            'UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?',
            [$id, $userId]
        );
    }

    public static function markAllAsRead(int $userId): void
    {
        static::db()->execute(
            'UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0',
            [$userId]
        );
    }
}