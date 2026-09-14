<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\BookingMeal;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\Vehicle;
use App\Services\NotificationService;
use App\Services\ResourceAllocationService;

class OperationsCoordinatorController extends Controller
{
    public function dashboard(): void
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $dateParam = (string) ($_GET['date'] ?? '');
        $dateFrom = null;
        $dateTo = null;
        $viewDate = $today;

        // 1. Calculate Resort-Wide Global Operational Metrics (Always Real-Time)
        $allActionableSafaris = Safari::pendingByDate('ASC', $today, null);
        $globalPendingCount = 0;
        $todaySafarisCount = 0;
        $tomorrowSafarisCount = 0;
        $upcomingSafarisCount = count($allActionableSafaris);
        $activeDrivesToday = 0;

        foreach ($allActionableSafaris as $as) {
            $sDate = (string) $as['safari_date'];
            $sStatus = (string) ($as['status'] ?? '');
            $sAssign = (string) ($as['assignment_status'] ?? '');

            if (empty($as['vehicle_id']) || $sAssign !== 'assigned') {
                $globalPendingCount++;
            }
            if ($sDate === $today) {
                $todaySafarisCount++;
                if (in_array($sStatus, ['ready', 'in_progress'], true)) {
                    $activeDrivesToday++;
                }
            } elseif ($sDate === $tomorrow) {
                $tomorrowSafarisCount++;
            }
        }

        // 2. Determine Selected Mode
        if ($dateParam === 'pending') {
            $mode = 'pending';
            $safaris = array_filter($allActionableSafaris, function ($s) {
                return empty($s['vehicle_id']) || ($s['assignment_status'] ?? '') !== 'assigned';
            });
            $viewDate = null;
        } elseif ($dateParam === 'all') {
            $mode = 'all';
            $safaris = Safari::pendingByDate('ASC', null, null);
            $viewDate = null;
        } elseif ($dateParam === 'tomorrow') {
            $mode = 'tomorrow';
            $dateFrom = $tomorrow;
            $dateTo = $tomorrow;
            $viewDate = $tomorrow;
            $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
        } elseif ($dateParam === 'upcoming') {
            $mode = 'upcoming';
            $safaris = $allActionableSafaris;
            $viewDate = null;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $mode = 'date';
            $dateFrom = $dateParam;
            $dateTo = $dateParam;
            $viewDate = $dateParam;
            $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
        } elseif ($dateParam === 'today') {
            $mode = 'today';
            $dateFrom = $today;
            $dateTo = $today;
            $viewDate = $today;
            $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
        } else {
            // Smart Default: If today has 0 safaris, automatically show tomorrow or upcoming so coordinator immediately sees active operations
            if ($todaySafarisCount === 0) {
                if ($tomorrowSafarisCount > 0) {
                    $mode = 'tomorrow';
                    $dateFrom = $tomorrow;
                    $dateTo = $tomorrow;
                    $viewDate = $tomorrow;
                    $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
                } elseif ($upcomingSafarisCount > 0) {
                    $mode = 'upcoming';
                    $safaris = $allActionableSafaris;
                    $viewDate = null;
                } else {
                    $mode = 'today';
                    $dateFrom = $today;
                    $dateTo = $today;
                    $viewDate = $today;
                    $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
                }
            } else {
                $mode = 'today';
                $dateFrom = $today;
                $dateTo = $today;
                $viewDate = $today;
                $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);
            }
        }

        $grouped = [];
        foreach ($safaris as $safari) {
            $grouped[$safari['safari_date']][] = $safari;
        }

        $pending = 0;
        $assigned = 0;
        $ready = 0;
        $inProgress = 0;
        $completed = 0;

        foreach ($safaris as $safari) {
            $status = (string) ($safari['status'] ?? '');
            $assignStatus = (string) ($safari['assignment_status'] ?? '');

            if ($status === 'ready') {
                $ready++;
            } elseif ($status === 'in_progress') {
                $inProgress++;
            } elseif ($status === 'completed') {
                $completed++;
            }

            if ($assignStatus === 'assigned' && !empty($safari['vehicle_id'])) {
                $assigned++;
            } else {
                $pending++;
            }
        }

        $allocation = new ResourceAllocationService();
        $busyVehicles = [];
        foreach ($safaris as $safari) {
            $busyVehicles[(int) $safari['id']] = $allocation->getBusyVehicleIds(
                (string) $safari['safari_date'],
                (string) ($safari['start_time'] ?? '06:00:00'),
                (string) ($safari['end_time'] ?? '09:00:00'),
                (int) $safari['id']
            );
        }

        $vehicles = Vehicle::all('name ASC');

        $todayAssignments = Safari::db()->fetchAll(
            "SELECT sa.vehicle_id
             FROM safari_assignments sa
             JOIN safaris s ON s.id = sa.safari_id
             WHERE s.safari_date = ?
               AND s.status IN ('scheduled', 'assigned', 'ready', 'in_progress')
               AND sa.status = 'assigned'",
            [$today]
        );
        $busyVehicleIdsToday = array_unique(array_map('intval', array_column($todayAssignments, 'vehicle_id')));

        /* Meal service bookings (same date scope as safari) */
        if ($mode === 'all') {
            $mealFrom = null;
            $mealTo = null;
        } elseif ($mode === 'tomorrow') {
            $mealFrom = $tomorrow;
            $mealTo = $tomorrow;
        } elseif ($mode === 'upcoming' || $mode === 'pending') {
            $mealFrom = $today;
            $mealTo = null;
        } elseif ($mode === 'date') {
            $mealFrom = (string) $viewDate;
            $mealTo = (string) $viewDate;
        } else {
            $mealFrom = $today;
            $mealTo = $today;
        }

        $mealRows = BookingMeal::serviceSchedule(null, $mealFrom, $mealTo);

        $mealsGrouped = [];
        $mealServings = 0;
        $mealGuests = 0;
        $breakfastCount = 0;
        $breakfastGuests = 0;
        $lunchCount = 0;
        $lunchGuests = 0;
        $dinnerCount = 0;
        $dinnerGuests = 0;

        foreach ($mealRows as $row) {
            $mealsGrouped[$row['meal_date']][] = $row;
            $gCount = (int) ($row['guest_count'] ?? 1);
            $mealServings++;
            $mealGuests += $gCount;

            $mealName = (string) ($row['meal_name'] ?? '');
            if ($mealName === 'Breakfast') {
                $breakfastCount++;
                $breakfastGuests += $gCount;
            } elseif ($mealName === 'Lunch') {
                $lunchCount++;
                $lunchGuests += $gCount;
            } elseif ($mealName === 'Dinner') {
                $dinnerCount++;
                $dinnerGuests += $gCount;
            }
        }

        $safariVolume7Days = Safari::upcoming7DaysSchedule($today);
        $safariVolume30Days = Safari::past30DaysHistory($today);

        $this->view('staff/operations_coordinator/dashboard', [
            'pageTitle' => 'Operations Coordinator Dashboard',
            'safaris' => $safaris,
            'grouped' => $grouped,
            'vehicles' => $vehicles,
            'busyVehicles' => $busyVehicles,
            'busyVehicleIdsToday' => $busyVehicleIdsToday,
            'stats' => [
                'total' => count($safaris),
                'pending' => $pending,
                'assigned' => $assigned,
                'ready' => $ready,
                'inProgress' => $inProgress,
                'completed' => $completed,
                'globalPending' => $globalPendingCount,
                'todayTotal' => $todaySafarisCount,
                'tomorrowTotal' => $tomorrowSafarisCount,
                'upcomingTotal' => $upcomingSafarisCount,
                'activeDrivesToday' => $activeDrivesToday,
                'vehicles' => count($vehicles),
                'vehiclesBusy' => count($busyVehicleIdsToday),
                'meals' => $mealServings,
                'mealGuests' => $mealGuests,
                'breakfastCount' => $breakfastCount,
                'breakfastGuests' => $breakfastGuests,
                'lunchCount' => $lunchCount,
                'lunchGuests' => $lunchGuests,
                'dinnerCount' => $dinnerCount,
                'dinnerGuests' => $dinnerGuests,
            ],
            'mealsGrouped' => $mealsGrouped,
            'safariVolume7Days' => $safariVolume7Days,
            'safariVolume30Days' => $safariVolume30Days,
            'mode' => $mode,
            'viewDate' => $viewDate,
            'today' => $today,
            'tomorrow' => $tomorrow,
        ]);
    }

    public function dailyReport(): void
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $dateParam = (string) ($_GET['date'] ?? 'today');

        if ($dateParam === 'tomorrow') {
            $selectedDate = $tomorrow;
            $mode = 'tomorrow';
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $selectedDate = $dateParam;
            $mode = 'custom';
        } else {
            $selectedDate = $today;
            $mode = 'today';
        }

        // Safaris for selected date
        $safaris = Safari::pendingByDate('ASC', $selectedDate, $selectedDate);

        // Meals for selected date
        $meals = BookingMeal::serviceSchedule(null, $selectedDate, $selectedDate);

        // Safari stats
        $totalSafaris = count($safaris);
        $totalSafariSeats = 0;
        $assignedJeeps = 0;
        $unassignedSafaris = 0;
        $safariBookingMap = [];

        foreach ($safaris as $s) {
            $g = (int) ($s['guest_count'] ?? 1);
            $totalSafariSeats += $g;
            $bId = (int) ($s['booking_id'] ?? 0);
            if (!isset($safariBookingMap[$bId])) {
                $safariBookingMap[$bId] = $g;
            }
            if (!empty($s['vehicle_id'])) {
                $assignedJeeps++;
            } else {
                $unassignedSafaris++;
            }
        }
        $uniqueSafariGuests = array_sum($safariBookingMap);
        $uniqueSafariBookings = count($safariBookingMap);

        // Meal stats
        $totalMealServings = count($meals);
        $totalMealGuests = 0;
        $breakfastCount = 0;
        $breakfastGuests = 0;
        $lunchCount = 0;
        $lunchGuests = 0;
        $dinnerCount = 0;
        $dinnerGuests = 0;
        $mealBookingMap = [];

        foreach ($meals as $m) {
            $g = (int) ($m['guest_count'] ?? 1);
            $bId = (int) ($m['booking_id'] ?? 0);
            if (!isset($mealBookingMap[$bId])) {
                $mealBookingMap[$bId] = $g;
            }

            $mealName = (string) ($m['meal_name'] ?? '');
            $planName = (string) ($m['plan_name'] ?? '');

            $isBreakfast = ($mealName === 'Breakfast' || stripos($planName, 'Breakfast') !== false);
            $isLunch = ($mealName === 'Lunch' || stripos($planName, 'Lunch') !== false);
            $isDinner = ($mealName === 'Dinner' || stripos($planName, 'Dinner') !== false || stripos($planName, 'Buffet') !== false || stripos($planName, 'BBQ') !== false);

            if ($isBreakfast) {
                $breakfastCount++;
                $breakfastGuests += $g;
            }
            if ($isLunch) {
                $lunchCount++;
                $lunchGuests += $g;
            }
            if ($isDinner) {
                $dinnerCount++;
                $dinnerGuests += $g;
            }
        }
        $uniqueMealGuests = array_sum($mealBookingMap);
        $uniqueMealBookings = count($mealBookingMap);

        // Group by booking for unified single-row guest schedule
        $safarisByBooking = [];
        foreach ($safaris as $s) {
            $bId = (int) $s['booking_id'];
            if (!isset($safarisByBooking[$bId])) {
                $safarisByBooking[$bId] = [
                    'booking_id' => $bId,
                    'booking_reference' => $s['booking_reference'],
                    'customer_name' => $s['customer_name'],
                    'tent_number' => $s['tent_number'] ?? null,
                    'tent_type_name' => $s['tent_type_name'] ?? null,
                    'guest_count' => (int) ($s['guest_count'] ?? 1),
                    'items' => [],
                ];
            }
            $safarisByBooking[$bId]['items'][] = $s;
        }

        $mealsByBooking = [];
        foreach ($meals as $m) {
            $bId = (int) $m['booking_id'];
            if (!isset($mealsByBooking[$bId])) {
                $mealsByBooking[$bId] = [
                    'booking_id' => $bId,
                    'booking_reference' => $m['booking_reference'],
                    'customer_name' => $m['customer_name'],
                    'tent_number' => $m['tent_number'] ?? null,
                    'tent_type_name' => $m['tent_type_name'] ?? null,
                    'guest_count' => (int) ($m['guest_count'] ?? 1),
                    'dietary_requirements' => $m['dietary_requirements'] ?? '',
                    'special_requests' => $m['special_requests'] ?? '',
                    'items' => [],
                ];
            }
            $mealsByBooking[$bId]['items'][] = $m;
        }

        $this->view('staff/operations_coordinator/daily_report', [
            'pageTitle' => 'Daily Operations Schedule & Dispatch Manifest',
            'selectedDate' => $selectedDate,
            'mode' => $mode,
            'today' => $today,
            'tomorrow' => $tomorrow,
            'safaris' => $safaris,
            'meals' => $meals,
            'safarisByBooking' => $safarisByBooking,
            'mealsByBooking' => $mealsByBooking,
            'stats' => [
                'totalSafaris' => $totalSafaris,
                'totalSafariSeats' => $totalSafariSeats,
                'uniqueSafariGuests' => $uniqueSafariGuests,
                'uniqueSafariBookings' => $uniqueSafariBookings,
                'assignedJeeps' => $assignedJeeps,
                'unassignedSafaris' => $unassignedSafaris,
                'totalMealServings' => $totalMealServings,
                'uniqueMealGuests' => $uniqueMealGuests,
                'uniqueMealBookings' => $uniqueMealBookings,
                'breakfastCount' => $breakfastCount,
                'breakfastGuests' => $breakfastGuests,
                'lunchCount' => $lunchCount,
                'lunchGuests' => $lunchGuests,
                'dinnerCount' => $dinnerCount,
                'dinnerGuests' => $dinnerGuests,
            ],
        ]);
    }

    public function meals(): void
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $dateParam = (string) ($_GET['date'] ?? '');
        $viewDate = $today;

        // 1. Calculate Resort-Wide Global Meal Metrics (Always Real-Time)
        $allActionableMeals = BookingMeal::serviceSchedule(null, $today, null);
        $globalUpcomingOrders = count($allActionableMeals);
        $todayCoversTotal = 0;
        $tomorrowCoversTotal = 0;
        $dietaryNotesTotal = 0;

        foreach ($allActionableMeals as $am) {
            $mDate = (string) $am['meal_date'];
            $g = (int) ($am['guest_count'] ?? 1);
            if ($mDate === $today) {
                $todayCoversTotal += $g;
            } elseif ($mDate === $tomorrow) {
                $tomorrowCoversTotal += $g;
            }
            if (!empty($am['dietary_requirements']) || !empty($am['special_requests'])) {
                $dietaryNotesTotal++;
            }
        }

        // 2. Determine Selected Mode
        if ($dateParam === 'all') {
            $mode = 'all';
            $viewDate = null;
            $mealFrom = null;
            $mealTo = null;
        } elseif ($dateParam === 'tomorrow') {
            $mode = 'tomorrow';
            $viewDate = $tomorrow;
            $mealFrom = $tomorrow;
            $mealTo = $tomorrow;
        } elseif ($dateParam === 'upcoming') {
            $mode = 'upcoming';
            $viewDate = null;
            $mealFrom = $today;
            $mealTo = null;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $mode = 'date';
            $viewDate = $dateParam;
            $mealFrom = $dateParam;
            $mealTo = $dateParam;
        } elseif ($dateParam === 'today') {
            $mode = 'today';
            $viewDate = $today;
            $mealFrom = $today;
            $mealTo = $today;
        } else {
            // Smart Default: If today has 0 meals but there are upcoming orders, default to 'upcoming'
            if ($todayCoversTotal === 0 && $globalUpcomingOrders > 0) {
                $mode = 'upcoming';
                $viewDate = null;
                $mealFrom = $today;
                $mealTo = null;
            } else {
                $mode = 'today';
                $viewDate = $today;
                $mealFrom = $today;
                $mealTo = $today;
            }
        }

        $mealRows = BookingMeal::serviceSchedule(null, $mealFrom, $mealTo);

        $mealsByBooking = [];
        $mealsGrouped = [];
        $mealServings = 0;
        $mealGuests = 0;
        $breakfastCount = 0;
        $breakfastGuests = 0;
        $lunchCount = 0;
        $lunchGuests = 0;
        $dinnerCount = 0;
        $dinnerGuests = 0;

        foreach ($mealRows as $row) {
            $mealsGrouped[$row['meal_date']][] = $row;
            $gCount = (int) ($row['guest_count'] ?? 1);
            $mealServings++;
            $mealGuests += $gCount;

            $bId = (int) $row['booking_id'];
            if (!isset($mealsByBooking[$bId])) {
                $mealsByBooking[$bId] = [
                    'booking_id' => $bId,
                    'booking_reference' => $row['booking_reference'],
                    'booking_status' => $row['booking_status'],
                    'customer_name' => $row['customer_name'],
                    'customer_email' => $row['customer_email'],
                    'customer_phone' => $row['customer_phone'],
                    'tent_number' => $row['tent_number'],
                    'tent_type_name' => $row['tent_type_name'] ?? null,
                    'check_in' => $row['check_in'] ?? null,
                    'check_out' => $row['check_out'] ?? null,
                    'plan_name' => $row['plan_name'],
                    'plan_type' => $row['plan_type'],
                    'meal_name' => $row['meal_name'],
                    'guest_count' => $gCount,
                    'dietary_requirements' => $row['dietary_requirements'] ?? '',
                    'special_requests' => $row['special_requests'] ?? '',
                    'total_servings' => 0,
                    'schedule_days' => [],
                ];
            }
            $mealsByBooking[$bId]['total_servings']++;
            $mealsByBooking[$bId]['schedule_days'][$row['meal_date']][] = $row;

            $mealName = (string) ($row['meal_name'] ?? '');
            $planName = (string) ($row['plan_name'] ?? '');

            $isBreakfast = ($mealName === 'Breakfast' || stripos($planName, 'Breakfast') !== false);
            $isLunch = ($mealName === 'Lunch' || stripos($planName, 'Lunch') !== false);
            $isDinner = ($mealName === 'Dinner' || stripos($planName, 'Dinner') !== false || stripos($planName, 'Buffet') !== false || stripos($planName, 'BBQ') !== false);

            if ($isBreakfast) {
                $breakfastCount++;
                $breakfastGuests += $gCount;
            }
            if ($isLunch) {
                $lunchCount++;
                $lunchGuests += $gCount;
            }
            if ($isDinner) {
                $dinnerCount++;
                $dinnerGuests += $gCount;
            }
        }

        $this->view('staff/operations_coordinator/meals', [
            'pageTitle' => 'Dining & Meal Service Schedule (MEALS)',
            'mealsByBooking' => $mealsByBooking,
            'mealsGrouped' => $mealsGrouped,
            'stats' => [
                'meals' => $mealServings,
                'mealGuests' => $mealGuests,
                'breakfastCount' => $breakfastCount,
                'breakfastGuests' => $breakfastGuests,
                'lunchCount' => $lunchCount,
                'lunchGuests' => $lunchGuests,
                'dinnerCount' => $dinnerCount,
                'dinnerGuests' => $dinnerGuests,
                'globalUpcomingOrders' => $globalUpcomingOrders,
                'todayCoversTotal' => $todayCoversTotal,
                'tomorrowCoversTotal' => $tomorrowCoversTotal,
                'dietaryNotesTotal' => $dietaryNotesTotal,
            ],
            'mode' => $mode,
            'viewDate' => $viewDate,
            'today' => $today,
            'tomorrow' => $tomorrow,
        ]);
    }

    public function showAssign(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/operations_coordinator');
        }

        $safaris = Safari::allForBooking($id);

        /* Expanded meal servings for this booking (recurring plans per stay night) */
        $meals = BookingMeal::serviceSchedule($id);

        $allocation = new ResourceAllocationService();
        $busyVehicles = [];
        foreach ($safaris as $safari) {
            $busyVehicles[(int) $safari['id']] = $allocation->getBusyVehicleIds(
                (string) $safari['safari_date'],
                (string) ($safari['start_time'] ?? '06:00:00'),
                (string) ($safari['end_time'] ?? '09:00:00'),
                (int) $safari['id']
            );
        }

        $this->view('staff/operations_coordinator/assign_resources', [
            'pageTitle' => 'Booking Operations - ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => $safaris,
            'meals' => $meals,
            'vehicles' => Vehicle::all('name ASC'),
            'busyVehicles' => $busyVehicles,
        ]);
    }

    public function assignSafari(): void
    {
        $this->requireCsrf();

        $safariId = (int) ($_POST['safari_id'] ?? 0);
        $vehicleId = ($_POST['vehicle_id'] ?? '') === '' ? null : (int) $_POST['vehicle_id'];

        $result = (new ResourceAllocationService())->assignToSafari($safariId, $vehicleId);

        if ($result['ok']) {
            $safari = Safari::find($safariId);
            if ($safari && $safari['status'] === 'assigned') {
                $booking = Booking::find((int) $safari['booking_id']);
                if ($booking) {
                    NotificationService::notifyUser(
                        (int) $booking['user_id'],
                        'safari_assigned',
                        'Your safari on ' . format_date($safari['safari_date']) . ' has been assigned a vehicle.',
                        (int) $booking['id']
                    );
                }
            }
        }

        $result['ok'] ? set_flash('success', $result['message']) : set_flash('error', $result['message']);

        $this->back('/staff/operations_coordinator');
    }

    public function assignBooking(): void
    {
        $this->requireCsrf();

        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $results = (new ResourceAllocationService())->assignResources($bookingId);

        $assigned = 0;
        $pending = 0;
        foreach ($results as $result) {
            if ($result['ok'] && ($result['status'] ?? '') === 'assigned') {
                $assigned++;
            } elseif ($result['ok']) {
                $pending++;
            }
        }

        if ($assigned > 0) {
            $booking = Booking::find($bookingId);
            if ($booking) {
                NotificationService::notifyUser(
                    (int) $booking['user_id'],
                    'safari_assigned',
                    'Your safari(s) for booking ' . $booking['booking_reference'] . ' have been assigned a vehicle.',
                    (int) $booking['id']
                );
            }
            set_flash('success', "Auto-assignment complete: $assigned safari(s) assigned, $pending pending.");
        } elseif ($pending > 0) {
            set_flash('info', 'No resources available yet for these safaris - kept pending.');
        } else {
            set_flash('error', 'No safaris found for this booking.');
        }

        $this->back('/staff/operations_coordinator');
    }

    public function updateStatus(): void
    {
        $this->requireCsrf();

        $safariId = (int) ($_POST['safari_id'] ?? 0);
        $newStatus = (string) ($_POST['new_status'] ?? '');

        $allowed = [
            'ready' => ['assigned'],
            'in_progress' => ['assigned', 'ready'],
            'completed' => ['in_progress'],
        ];

        $safari = Safari::find($safariId);

        if (!$safari || !isset($allowed[$newStatus]) || !in_array($safari['status'], $allowed[$newStatus], true)) {
            set_flash('error', 'Invalid safari status transition.');
            $this->back('/staff/operations_coordinator');
        }

        Safari::update($safariId, ['status' => $newStatus]);

        $package = SafariPackage::find((int) $safari['safari_package_id']);
        $booking = Booking::find((int) $safari['booking_id']);

        if ($booking) {
            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'safari_status',
                'Your safari (' . ($package['name'] ?? 'safari') . ') is now ' . str_replace('_', ' ', $newStatus) . '.',
                (int) $booking['id']
            );
        }

        set_flash('success', 'Safari marked as ' . str_replace('_', ' ', $newStatus) . '.');
        $this->back('/staff/operations_coordinator');
    }

    public function vehicles(): void
    {
        $this->view('staff/operations_coordinator/vehicles/index', [
            'pageTitle' => 'Vehicles - Operations Coordinator',
            'items' => Vehicle::all('name ASC'),
        ]);
    }

    public function createVehicle(): void
    {
        $this->view('staff/operations_coordinator/vehicles/form', [
            'pageTitle' => 'New Vehicle',
            'item' => null,
        ]);
    }

    public function storeVehicle(): void
    {
        $this->requireCsrf();

        $data = $this->sanitizeVehicle($_POST);

        if ($data['name'] === '') {
            set_flash('error', 'Vehicle name is required.');
            $this->redirect('/staff/operations_coordinator/vehicles/create');
        }
        if ($data['capacity'] < 1) {
            set_flash('error', 'Vehicle capacity must be at least 1.');
            $this->redirect('/staff/operations_coordinator/vehicles/create');
        }

        Vehicle::create($data);
        set_flash('success', 'Vehicle created.');
        $this->redirect('/staff/operations_coordinator/vehicles');
    }

    public function editVehicle(int $id): void
    {
        $item = Vehicle::find($id);

        if (!$item) {
            set_flash('error', 'Vehicle not found.');
            $this->redirect('/staff/operations_coordinator/vehicles');
        }

        $this->view('staff/operations_coordinator/vehicles/form', [
            'pageTitle' => 'Edit Vehicle ' . $item['name'],
            'item' => $item,
        ]);
    }

    public function updateVehicle(int $id): void
    {
        $this->requireCsrf();

        if (!Vehicle::find($id)) {
            set_flash('error', 'Vehicle not found.');
            $this->redirect('/staff/operations_coordinator/vehicles');
        }

        $data = $this->sanitizeVehicle($_POST);

        if ($data['name'] === '') {
            set_flash('error', 'Vehicle name is required.');
            $this->redirect('/staff/operations_coordinator/vehicles/' . $id . '/edit');
        }
        if ($data['capacity'] < 1) {
            set_flash('error', 'Vehicle capacity must be at least 1.');
            $this->redirect('/staff/operations_coordinator/vehicles/' . $id . '/edit');
        }

        Vehicle::update($id, $data);
        set_flash('success', 'Vehicle updated.');
        $this->redirect('/staff/operations_coordinator/vehicles');
    }

    public function destroyVehicle(int $id): void
    {
        $this->requireCsrf();

        try {
            Vehicle::delete($id);
            set_flash('success', 'Vehicle deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this vehicle is assigned to one or more safaris.');
        }
        $this->redirect('/staff/operations_coordinator/vehicles');
    }

    private function sanitizeVehicle(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'capacity' => max(0, (int) ($input['capacity'] ?? 0)),
            'type' => trim((string) ($input['type'] ?? 'Jeep')),
            'license_plate' => trim((string) ($input['license_plate'] ?? '')) ?: null,
            'driver_name' => trim((string) ($input['driver_name'] ?? '')) ?: null,
            'driver_phone' => trim((string) ($input['driver_phone'] ?? '')) ?: null,
        ];
    }
}