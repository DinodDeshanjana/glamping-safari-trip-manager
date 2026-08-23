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
            // Redirect staff to their own home instead of generic customer dashboard
            switch ($role) {
                case 'Front Office Officer':
                    $home = '/staff/front_office';
                    break;
                case 'Operations Coordinator':
                    $home = '/staff/operations_coordinator';
                    break;
                case 'Finance Officer':
                    $home = '/staff/finance';
                    break;
                default:
                    $home = '/dashboard';
                    break;
            }
            redirect_to($home);
        }
    }

    public static function requireAdmin(): void
    {
        self::requireRole(['System Administrator']);
    }
}