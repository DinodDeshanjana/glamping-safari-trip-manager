<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;

/* Align PHP date()/MySQL NOW() on Sri Lanka time (email logs, reminders, etc.)
   Overrides php.ini's UTC default so logged times match local business hours. */
date_default_timezone_set('Asia/Colombo');

/* Polyfills for PHP < 8.0 compatibility */
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        return $needle === '' || (strlen($haystack) >= strlen($needle) && substr_compare($haystack, $needle, -strlen($needle)) === 0);
    }
}
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

/* ---------------------------------------------------------------------
 | Session
 | --------------------------------------------------------------------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $name = (string) (App\Config\Config::get('SESSION_NAME', 'yala_safari_session'));
    session_name($name);
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']),
    ]);
    session_start();

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/* ---------------------------------------------------------------------
 | Output escaping
 | --------------------------------------------------------------------- */

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/* ---------------------------------------------------------------------
 | URLs
 | --------------------------------------------------------------------- */

function base_path(): string
{
    static $base = null;

    if ($base !== null) {
        return $base;
    }

    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $base = rtrim(str_replace('\\', '/', dirname($script)), '/');

    return $base;
}

function url(string $path = ''): string
{
    return base_path() . $path;
}

function redirect_to(string $path): never
{
    if (!str_starts_with($path, 'http')) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

/* ---------------------------------------------------------------------
 | CSRF
 | --------------------------------------------------------------------- */

function csrf_token(): string
{
    start_session();

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? null;

    return is_string($sent) && is_string($expected) && hash_equals($expected, $sent);
}

/* ---------------------------------------------------------------------
 | Flash messages
 | --------------------------------------------------------------------- */

function set_flash(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'][$type][] = $message;
}

function flash(string $type): array
{
    start_session();
    $messages = $_SESSION['flash'][$type] ?? [];
    unset($_SESSION['flash'][$type]);

    return $messages;
}

function has_flash(string $type): bool
{
    start_session();

    return !empty($_SESSION['flash'][$type]);
}

/**
 * Returns the first flash message for a type (and clears the queue).
 * Provided for legacy templates that call get_flash() – e.g. auth/login.php:76, auth/register.php:81.
 * Use flash() when you need all messages.
 */
function get_flash(string $type): string
{
    $messages = flash($type);

    return $messages[0] ?? '';
}

/**
 * Returns all flash messages for a type as a single string joined by line breaks.
 * Useful when multiple validation errors were queued (AuthController::register).
 */
function get_all_flash(string $type, string $separator = "\n"): string
{
    $messages = flash($type);

    return implode($separator, $messages);
}

/* ---------------------------------------------------------------------
 | Auth helpers
 | --------------------------------------------------------------------- */

function auth_id(): ?int
{
    start_session();

    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function auth_role(): ?string
{
    start_session();

    return $_SESSION['role_name'] ?? null;
}

/**
 * True if the current user has the given role, or is the System Administrator.
 */
function can(?string $role): bool
{
    $current = auth_role();

    if ($current === null) {
        return false;
    }

    if ($current === 'System Administrator') {
        return true;
    }

    return $role !== null && $current === $role;
}

function auth_user(): ?array
{
    $id = auth_id();

    if ($id === null) {
        return null;
    }

    static $cache = [];
    if (isset($cache[$id])) {
        return $cache[$id];
    }

    $user = Database::instance()->fetch(
        'SELECT u.*, r.role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? LIMIT 1',
        [$id]
    );

    $cache[$id] = $user ?: null;

    return $cache[$id];
}

function login_user(array $user): void
{
    start_session();
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role_name'] = $user['role_name'];
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];
    session_destroy();
}

/* ---------------------------------------------------------------------
 | Old input
 | --------------------------------------------------------------------- */

function set_old(array $data): void
{
    start_session();
    $_SESSION['old_input'] = $data;
}

function old(string $key, string $default = ''): string
{
    start_session();

    return (string) ($_SESSION['old_input'][$key] ?? $default);
}

function clear_old(): void
{
    start_session();
    unset($_SESSION['old_input']);
}

/* ---------------------------------------------------------------------
 | System settings
 | --------------------------------------------------------------------- */

function settings(string $key, $default = null)
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        $rows = Database::instance()->fetchAll('SELECT setting_key, setting_value FROM system_settings');
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }

    return $cache[$key] ?? $default;
}

function currency(): string
{
    return (string) settings('currency', 'LKR');
}

function lkr($amount = 0): string
{
    return currency() . ' ' . number_format((float) ($amount ?? 0), 2);
}

function format_date(?string $date): string
{
    if (!$date) {
        return '-';
    }

    $ts = strtotime($date);

    return $ts ? date('d M Y', $ts) : $date;
}

function format_datetime(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }

    $ts = strtotime($datetime);

    return $ts ? date('d M Y H:i', $ts) : $datetime;
}

function nights_between(string $checkIn, string $checkOut): int
{
    $diff = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);

    return max(0, $diff);
}

/* ---------------------------------------------------------------------
 | Tent type gallery images
 | --------------------------------------------------------------------- */

/**
 * URL of the main gallery image for a tent type, or null when none is set.
 */
function tent_type_image(int $tentTypeId): ?string
{
    $url = \App\Models\TentTypeImage::firstUrl($tentTypeId);

    return $url === null ? null : url($url);
}

/**
 * All gallery image URLs for a tent type.
 *
 * @return array<int, string>
 */
function tent_type_images(int $tentTypeId): array
{
    $images = \App\Models\TentTypeImage::forType($tentTypeId);
    $validUrls = [];
    $publicDir = dirname(__DIR__, 2) . '/public';

    foreach ($images as $img) {
        $path = (string) ($img['image_path'] ?? '');
        if ($path === '') {
            continue;
        }
        $rel = ltrim($path, '/\\');
        if (strpos($path, 'http') === 0 || file_exists($publicDir . '/' . $rel)) {
            $validUrls[] = url($path);
        }
    }

    if (empty($validUrls)) {
        $validUrls[] = url('/assets/images/Tent/279124493.jpg');
    }

    return $validUrls;
}

/* ---------------------------------------------------------------------
 | Safari package gallery images
 | --------------------------------------------------------------------- */

/**
 * URL of the main gallery image for a safari package, or null when none is set.
 */
function safari_package_image(int $packageId): ?string
{
    $url = \App\Models\SafariPackageImage::firstUrl($packageId);
    if ($url === null || $url === '') {
        return null;
    }
    $publicDir = dirname(__DIR__, 2) . '/public';
    $rel = ltrim($url, '/\\');
    if (strpos($url, 'http') !== 0 && !file_exists($publicDir . '/' . $rel)) {
        return null;
    }

    return url($url);
}

/**
 * All gallery image URLs for a safari package.
 *
 * @return array<int, string>
 */
function safari_package_images(int $packageId): array
{
    $images = \App\Models\SafariPackageImage::forPackage($packageId);
    $validUrls = [];
    $publicDir = dirname(__DIR__, 2) . '/public';

    foreach ($images as $img) {
        $path = (string) ($img['image_path'] ?? '');
        if ($path === '') {
            continue;
        }
        $rel = ltrim($path, '/\\');
        if (strpos($path, 'http') === 0 || file_exists($publicDir . '/' . $rel)) {
            $validUrls[] = url($path);
        }
    }

    return $validUrls;
}

/* ---------------------------------------------------------------------
 | Meal plan gallery images
 | --------------------------------------------------------------------- */

/**
 * URL of the main gallery image for a meal plan, or null when none is set.
 */
function meal_plan_image(int $planId): ?string
{
    $url = \App\Models\MealPlanImage::firstUrl($planId);
    if ($url === null || $url === '') {
        return null;
    }
    $publicDir = dirname(__DIR__, 2) . '/public';
    $rel = ltrim($url, '/\\');
    if (strpos($url, 'http') !== 0 && !file_exists($publicDir . '/' . $rel)) {
        return null;
    }

    return url($url);
}

/**
 * All gallery image URLs for a meal plan.
 *
 * @return array<int, string>
 */
function meal_plan_images(int $planId): array
{
    $images = \App\Models\MealPlanImage::forPlan($planId);
    $validUrls = [];
    $publicDir = dirname(__DIR__, 2) . '/public';

    foreach ($images as $img) {
        $path = (string) ($img['image_path'] ?? '');
        if ($path === '') {
            continue;
        }
        $rel = ltrim($path, '/\\');
        if (strpos($path, 'http') === 0 || file_exists($publicDir . '/' . $rel)) {
            $validUrls[] = url($path);
        }
    }

    return $validUrls;
}

/* ---------------------------------------------------------------------
 | View helper
 | --------------------------------------------------------------------- */

/**
 * Best-effort URL for a notification's related booking, based on the
 * current user's role. Falls back to /notifications when no booking link.
 */
function notification_url(array $notification): string
{
    $bookingId = (int) ($notification['booking_id'] ?? 0);

    if ($bookingId < 1) {
        return url('/notifications');
    }

    $role = auth_role();
    switch ($role) {
        case 'Front Office Officer':
            return url('/staff/front_office/booking/' . $bookingId);
        case 'Finance Officer':
            return url('/staff/finance/booking/' . $bookingId);
        case 'Operations Coordinator':
            return url('/staff/operations_coordinator/assign/' . $bookingId);
        case 'System Administrator':
            return url('/admin/bookings');
        default:
            return url('/booking/' . $bookingId);
    }
}

function view(string $template, array $data = []): void
{
    $file = dirname(__DIR__, 2) . '/templates/' . $template . '.php';

    if (!is_file($file)) {
        http_response_code(500);
        exit('View not found: ' . e($template));
    }

    extract($data, EXTR_SKIP);
    require $file;
}

/* ---------------------------------------------------------------------
 | Generic route helpers (used by index.php)
 | --------------------------------------------------------------------- */

function make_router(): Router
{
    return new Router();
}

function env(string $key, $default = null)
{
    return App\Config\Config::get($key, $default);
}