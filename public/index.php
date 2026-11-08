<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Front controller - Web-Based Glamping and Wildlife Safari Trip Management System
|--------------------------------------------------------------------------
| public/ is the only web-accessible directory.
*/

use App\Config\Config;
use App\Controllers\Admin\AdminController;
use App\Controllers\Admin\MealPlanController;
use App\Controllers\Admin\PromotionController;
use App\Controllers\Admin\SafariPackageController;
use App\Controllers\Admin\SeasonalPricingController;
use App\Controllers\Admin\TentController;
use App\Controllers\Admin\TentTypeController;
use App\Controllers\Admin\UserController;
use App\Controllers\AuthController;
use App\Controllers\Customer\BookingController;
use App\Controllers\HomeController;
use App\Controllers\NotificationController;
use App\Controllers\Staff\FinanceController;
use App\Controllers\Staff\FrontOfficeController;
use App\Controllers\Staff\OperationsCoordinatorController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}
if (!defined('APP_START')) {
    define('APP_START', microtime(true));
}

/* Autoloader (Composer preferred, with a lightweight fallback) */
$autoload = APP_ROOT . '/vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (str_starts_with($class, $prefix)) {
            $file = APP_ROOT . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
    require APP_ROOT . '/src/Helpers/functions.php';
}

Config::load();

/* Session (started here; helpers guarantee idempotency) */
start_session();

/* Release expired reservation holds (throttled to once per minute). */
\App\Models\Booking::cleanupExpiredHoldsThrottled();

/* Routes */
$router = make_router();

/* Public */
$router->get('/', [HomeController::class, 'index']);
$router->get('/search', [HomeController::class, 'search']);
$router->post('/search', [HomeController::class, 'submitSearch']);

/* Auth */
$router->get('/auth/login', [AuthController::class, 'showLogin'], [[AuthMiddleware::class, 'requireGuest']]);
$router->post('/auth/login', [AuthController::class, 'login'], [[AuthMiddleware::class, 'requireGuest']]);
$router->get('/auth/register', [AuthController::class, 'showRegister'], [[AuthMiddleware::class, 'requireGuest']]);
$router->post('/auth/register', [AuthController::class, 'register'], [[AuthMiddleware::class, 'requireGuest']]);
$router->post('/auth/logout', [AuthController::class, 'logout']);

/* Customer */
$router->get('/dashboard', [BookingController::class, 'dashboard'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step1', [BookingController::class, 'step1'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step1', [BookingController::class, 'postStep1'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step2', [BookingController::class, 'step2'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step2', [BookingController::class, 'postStep2'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step3', [BookingController::class, 'step3'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step3', [BookingController::class, 'postStep3'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step4', [BookingController::class, 'step4'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step4', [BookingController::class, 'postStep4'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step5', [BookingController::class, 'step5'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step5', [BookingController::class, 'postStep5'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step6', [BookingController::class, 'step6'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/step6', [BookingController::class, 'postStep6'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/step7/{reference}', [BookingController::class, 'step7'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/booking/{id}', [BookingController::class, 'details'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/{id}/cancel', [BookingController::class, 'cancel'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/booking/{id}/upload-slip', [BookingController::class, 'uploadSlip'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/invoice/{id}', [BookingController::class, 'invoice'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/profile', [BookingController::class, 'profile'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/profile', [BookingController::class, 'updateProfile'], [[AuthMiddleware::class, 'requireLogin']]);

/* Notifications */
$router->get('/notifications', [NotificationController::class, 'index'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'], [[AuthMiddleware::class, 'requireLogin']]);
$router->post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'], [[AuthMiddleware::class, 'requireLogin']]);
$router->get('/notifications/unread-count', [NotificationController::class, 'unreadCount'], [[AuthMiddleware::class, 'requireLogin']]);

/* Staff - Front Office */
$router->get('/staff/front_office', [FrontOfficeController::class, 'dashboard'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/check_in/{id}', [FrontOfficeController::class, 'showCheckIn'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->post('/staff/front_office/check_in/{id}', [FrontOfficeController::class, 'checkIn'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/check_out/{id}', [FrontOfficeController::class, 'showCheckOut'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->post('/staff/front_office/check_out/{id}', [FrontOfficeController::class, 'checkOut'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->post('/staff/front_office/payment/{id}', [FrontOfficeController::class, 'recordPayment'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/invoice/{id}', [FrontOfficeController::class, 'invoice'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/walkin', [FrontOfficeController::class, 'walkInForm'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->post('/staff/front_office/walkin', [FrontOfficeController::class, 'walkInCreate'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/arrivals', [FrontOfficeController::class, 'arrivals'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/departures', [FrontOfficeController::class, 'departures'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/in-house', [FrontOfficeController::class, 'inHouse'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/tent-status', [FrontOfficeController::class, 'tentStatus'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/safari-schedule', [FrontOfficeController::class, 'safariSchedule'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer', 'Operations Coordinator']]]);
$router->get('/staff/front_office/reports', [FrontOfficeController::class, 'reports'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/search', [FrontOfficeController::class, 'search'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);
$router->get('/staff/front_office/booking/{id}', [FrontOfficeController::class, 'viewBooking'], [[RoleMiddleware::class, 'requireRole', ['Front Office Officer']]]);

/* Staff - Operations Coordinator */
$router->get('/staff/operations_coordinator', [OperationsCoordinatorController::class, 'dashboard'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/staff/operations_coordinator/daily-report', [OperationsCoordinatorController::class, 'dailyReport'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/staff/operations_coordinator/meals', [OperationsCoordinatorController::class, 'meals'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/staff/operations_coordinator/assign/{id}', [OperationsCoordinatorController::class, 'showAssign'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/assign/safari', [OperationsCoordinatorController::class, 'assignSafari'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/assign/booking', [OperationsCoordinatorController::class, 'assignBooking'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/update-status', [OperationsCoordinatorController::class, 'updateStatus'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);

/* Staff - Operations Coordinator: vehicle management */
$router->get('/staff/operations_coordinator/vehicles', [OperationsCoordinatorController::class, 'vehicles'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/staff/operations_coordinator/vehicles/create', [OperationsCoordinatorController::class, 'createVehicle'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/vehicles/store', [OperationsCoordinatorController::class, 'storeVehicle'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/staff/operations_coordinator/vehicles/{id}/edit', [OperationsCoordinatorController::class, 'editVehicle'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/vehicles/{id}/update', [OperationsCoordinatorController::class, 'updateVehicle'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/staff/operations_coordinator/vehicles/{id}/delete', [OperationsCoordinatorController::class, 'destroyVehicle'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);

/* Staff - Finance */
$router->get('/staff/finance', [FinanceController::class, 'dashboard'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/pending', [FinanceController::class, 'pending'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/slip/{id}', [FinanceController::class, 'viewSlip'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->post('/staff/finance/verify/{id}', [FinanceController::class, 'verify'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->post('/staff/finance/reject/{id}', [FinanceController::class, 'reject'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/payments', [FinanceController::class, 'payments'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/booking/{id}', [FinanceController::class, 'bookingDetails'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/invoice/{id}', [FinanceController::class, 'invoice'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/reports', [FinanceController::class, 'reports'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->get('/staff/finance/refund/{id}', [FinanceController::class, 'refundForm'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);
$router->post('/staff/finance/refund', [FinanceController::class, 'refund'], [[RoleMiddleware::class, 'requireRole', ['Finance Officer']]]);

/* Admin */
$router->get('/admin', [AdminController::class, 'dashboard'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/bookings', [AdminController::class, 'bookings'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/in-house', [AdminController::class, 'inHouse'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/bookings/{id}/quick-view', [AdminController::class, 'quickView'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/bookings/cancel', [AdminController::class, 'cancelBooking'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/dispatch', [AdminController::class, 'dispatch'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/dispatch/assign/{id}', [AdminController::class, 'showDispatchAssign'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/dispatch/assign/safari', [AdminController::class, 'assignSafari'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/dispatch/assign/booking', [AdminController::class, 'assignBooking'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/dispatch/update-status', [AdminController::class, 'updateSafariStatus'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/revenue', [AdminController::class, 'revenue'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/reports', [AdminController::class, 'reports'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/reports/export', [AdminController::class, 'exportReport'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/payments', [AdminController::class, 'payments'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/payments/slip/{id}', [AdminController::class, 'viewPaymentSlip'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/payments/verify/{id}', [AdminController::class, 'verifyPayment'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/payments/reject/{id}', [AdminController::class, 'rejectPayment'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/settings', [AdminController::class, 'settings'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/settings', [AdminController::class, 'saveSettings'], [[RoleMiddleware::class, 'requireAdmin']]);

$router->get('/admin/tent-types', [TentTypeController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/tent-types/create', [TentTypeController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tent-types/store', [TentTypeController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/tent-types/{id}/edit', [TentTypeController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tent-types/{id}/update', [TentTypeController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tent-types/{id}/delete', [TentTypeController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tent-types/{id}/images/{imageId}/delete', [TentTypeController::class, 'destroyImage'], [[RoleMiddleware::class, 'requireAdmin']]);

$router->get('/admin/tents', [TentController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/tents/create', [TentController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tents/store', [TentController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/tents/{id}/edit', [TentController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tents/{id}/update', [TentController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/tents/{id}/delete', [TentController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);

$router->get('/admin/safari-packages', [SafariPackageController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/safari-packages/create', [SafariPackageController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/safari-packages/store', [SafariPackageController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/safari-packages/{id}/edit', [SafariPackageController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/safari-packages/{id}/update', [SafariPackageController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/safari-packages/{id}/delete', [SafariPackageController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/safari-packages/{id}/images/{imageId}/delete', [SafariPackageController::class, 'destroyImage'], [[RoleMiddleware::class, 'requireAdmin']]);

/* Meal plans - managed by the Operations Coordinator (safari + meals role); admin always allowed */
$router->get('/admin/meal-plans', [MealPlanController::class, 'index'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/admin/meal-plans/create', [MealPlanController::class, 'create'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/admin/meal-plans/store', [MealPlanController::class, 'store'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->get('/admin/meal-plans/{id}/edit', [MealPlanController::class, 'edit'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/admin/meal-plans/{id}/update', [MealPlanController::class, 'update'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/admin/meal-plans/{id}/delete', [MealPlanController::class, 'destroy'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);
$router->post('/admin/meal-plans/{id}/images/{imageId}/delete', [MealPlanController::class, 'destroyImage'], [[RoleMiddleware::class, 'requireRole', ['Operations Coordinator']]]);

$router->get('/admin/seasonal-pricing', [SeasonalPricingController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/seasonal-pricing/create', [SeasonalPricingController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/seasonal-pricing/store', [SeasonalPricingController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/seasonal-pricing/{id}/edit', [SeasonalPricingController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/seasonal-pricing/{id}/update', [SeasonalPricingController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/seasonal-pricing/{id}/delete', [SeasonalPricingController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);

$router->get('/admin/promotions', [PromotionController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/promotions/create', [PromotionController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/promotions/store', [PromotionController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/promotions/{id}/edit', [PromotionController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/promotions/{id}/update', [PromotionController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/promotions/{id}/delete', [PromotionController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);

$router->get('/admin/users', [UserController::class, 'index'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/users/create', [UserController::class, 'create'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/users/store', [UserController::class, 'store'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->get('/admin/users/{id}/edit', [UserController::class, 'edit'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/users/{id}/update', [UserController::class, 'update'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/users/{id}/delete', [UserController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/users/{id}/deactivate', [UserController::class, 'destroy'], [[RoleMiddleware::class, 'requireAdmin']]);
$router->post('/admin/users/{id}/activate', [UserController::class, 'activate'], [[RoleMiddleware::class, 'requireAdmin']]);

/* Dispatch */
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');