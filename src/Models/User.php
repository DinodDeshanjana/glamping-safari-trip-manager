<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['full_name', 'email', 'phone', 'password_hash', 'role_id'];

    public static function findByEmail(string $email): ?array
    {
        return static::firstWhere('email', $email);
    }

    public static function withRole(int|string $id): ?array
    {
        return static::db()->fetch(
            'SELECT u.*, r.role_name FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function allWithRoles(string $orderBy = 'u.id ASC'): array
    {
        return static::db()->fetchAll(
            'SELECT u.*, r.role_name FROM users u
             JOIN roles r ON r.id = u.role_id
             ORDER BY ' . $orderBy
        );
    }
}