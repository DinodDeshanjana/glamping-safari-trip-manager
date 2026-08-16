<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Thin base controller: loads views, redirects, validates CSRF.
 */
abstract class Controller
{
    protected function view(string $template, array $data = []): void
    {
        $file = dirname(__DIR__, 2) . '/templates/' . $template . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            exit('View not found: ' . e($template));
        }

        extract($data, EXTR_SKIP);
        require $file;
    }

    protected function redirect(string $path): never
    {
        redirect_to($path);
    }

    protected function back(string $fallback = '/'): never
    {
        redirect_to($_SERVER['HTTP_REFERER'] ?? $fallback);
    }

    protected function requireCsrf(): void
    {
        if (!csrf_check()) {
            set_flash('error', 'Invalid security token. Please try again.');
            $this->back();
        }
    }
}