<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Notification;

/**
 * In-app notification helpers: insert notifications for a user or a whole
 * role, and query/mark the current user's notifications.
 */
class NotificationService
{
    public static function notifyUser(int $userId, string $type, string $message, ?int $bookingId = null): void
    {
        if ($userId < 1) {
            return;
        }

        Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => mb_substr($message, 0, 255),
            'booking_id' => $bookingId,
            'is_read' => 0,
        ]);
    }

    /**
     * Inserts a notification for every user holding the given role.
     */
    public static function notifyRole(string $roleName, string $type, string $message, ?int $bookingId = null): void
    {
        $users = Notification::db()->fetchAll(
            'SELECT u.id FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE r.role_name = ?',
            [$roleName]
        );

        foreach ($users as $user) {
            self::notifyUser((int) $user['id'], $type, $message, $bookingId);
        }
    }

    public static function unreadCountForCurrentUser(): int
    {
        return Notification::unreadCount((int) auth_id());
    }

    public static function latestForCurrentUser(int $limit = 5): array
    {
        return Notification::latestForUser((int) auth_id(), $limit);
    }

    public static function allForCurrentUser(): array
    {
        return Notification::allForUser((int) auth_id());
    }

    public static function markAsRead(int $notificationId): void
    {
        Notification::markAsRead($notificationId, (int) auth_id());
    }

    public static function markAllAsReadForCurrentUser(): void
    {
        Notification::markAllAsRead((int) auth_id());
    }
}