<?php

declare(strict_types=1);

namespace App\Middleware;

/**
 * Guards routes that require an authenticated session.
 */
final class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (auth_id() === null) {
            start_session();

            $uri = $_SERVER['REQUEST_URI'] ?? '/dashboard';
            $base = base_path();
            if ($base !== '' && str_starts_with($uri, $base)) {
                $uri = substr($uri, strlen($base));
            }
            $_SESSION['intended'] = $uri;

            redirect_to('/auth/login');
        }
    }

    public static function requireGuest(): void
    {
        if (auth_id() !== null) {
            redirect_to('/dashboard');
        }
    }
}