<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Role-based access control.
 * The System Administrator role always has access to every area.
 */
final class RoleMiddleware
{
    public static function requireRole(array $roles): void
    {
        AuthMiddleware::requireLogin();

        $role = auth_role();

        if ($role === 'System Administrator') {
            return;
        }

        if ($role === null || !in_array($role, $roles, true)) {
            set_flash('error', 'You do not have permission to access that area.');
            redirect_to('/dashboard');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireRole(['System Administrator']);
    }
}