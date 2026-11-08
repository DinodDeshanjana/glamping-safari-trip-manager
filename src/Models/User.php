<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['full_name', 'email', 'phone', 'password_hash', 'role_id', 'is_active'];

    public static function findByEmail(string $email): ?array
    {
        return static::firstWhere('email', $email);
    }

    public static function isActive(array $user): bool
    {
        return (int) ($user['is_active'] ?? 1) === 1;
    }

    /**
     * Count active accounts for a role, optionally ignoring one user.
     */
    public static function activeCountForRole(int $roleId, int $excludeUserId = 0): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c FROM users WHERE role_id = ? AND is_active = 1 AND id <> ?',
            [$roleId, $excludeUserId]
        );

        return (int) ($row['c'] ?? 0);
    }

    public static function roleIdByName(string $roleName): int
    {
        $row = static::db()->fetch(
            'SELECT id FROM roles WHERE role_name = ? LIMIT 1',
            [$roleName]
        );

        return (int) ($row['id'] ?? 0);
    }

    public static function withRole($id): ?array
    {
        return static::db()->fetch(
            'SELECT u.*, r.role_name FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function allWithRoles(string $orderBy = 'u.id ASC', ?string $search = null, ?int $roleId = null): array
    {
        $sql = 'SELECT u.*, r.role_name FROM users u
                JOIN roles r ON r.id = u.role_id';
        $params = [];

        $conditions = [];
        $params = [];
        if ($search !== null && $search !== '') {
            $conditions[] = '(u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        if ($roleId !== null) {
            $conditions[] = 'u.role_id = ?';
            $params[] = $roleId;
        }
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        return static::db()->fetchAll($sql . ' ORDER BY ' . $orderBy, $params);
    }

    public static function countByRole(): array
    {
        return static::db()->fetchAll(
            'SELECT r.id AS id, r.id AS role_id, r.role_name AS role_name, r.role_name AS name, COUNT(u.id) AS cnt
             FROM roles r
             LEFT JOIN users u ON u.role_id = r.id
             GROUP BY r.id, r.role_name
             ORDER BY r.id'
        );
    }
}