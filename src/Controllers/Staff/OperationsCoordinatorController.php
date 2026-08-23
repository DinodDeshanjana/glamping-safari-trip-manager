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
        $dateParam = (string) ($_GET['date'] ?? 'today');
        $mode = 'today';
        $dateFrom = null;
        $dateTo = null;
        $viewDate = $today;

        if ($dateParam === 'all') {
            $mode = 'all';
            $viewDate = null;
        } elseif ($dateParam === 'tomorrow') {
            $mode = 'tomorrow';
            $dateFrom = $tomorrow;
            $dateTo = $tomorrow;
            $viewDate = $tomorrow;
        } elseif ($dateParam === 'upcoming') {
            $mode = 'upcoming';
            $dateFrom = $today;
            $viewDate = null;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $mode = 'date';
            $dateFrom = $dateParam;
            $dateTo = $dateParam;
            $viewDate = $dateParam;
        } else {
            $mode = 'today';
            $dateFrom = $today;
            $dateTo = $today;
            $viewDate = $today;
        }

        $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);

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

            if ($assignStatus === 'assigned') {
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
                (int) $safari['time_slot_id'],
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

        /* Meal service bookings (existing booking_meals rows - no extra tables).
           Same date scope as the safari dispatch: today / tomorrow / upcoming / all / picked date.
           Recurring plans are expanded per night inside BookingMeal::serviceSchedule(). */
        [$mealFrom, $mealTo] = match ($mode) {
            'all' => [null, null],
            'tomorrow' => [$tomorrow, $tomorrow],
            'upcoming' => [$today, null],
            'date' => [(string) $viewDate, (string) $viewDate],
            default => [$today, $today],
        };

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

        $this->view('staff/operations_coordinator/dashboard', [
            'pageTitle' => 'Operations Coordinator Dashboard',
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
                'unassigned' => count(Safari::unassigned()),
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
            'mode' => $mode,
            'viewDate' => $viewDate,
            'today' => $today,
            'tomorrow' => $tomorrow,
        ]);
    }

    public function meals(): void
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $dateParam = (string) ($_GET['date'] ?? 'today');
        $mode = 'today';
        $viewDate = $today;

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
        } else {
            $mode = 'today';
            $viewDate = $today;
            $mealFrom = $today;
            $mealTo = $today;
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
                    'total_servings' => 0,
                    'schedule_days' => [],
                ];
            }
            $mealsByBooking[$bId]['total_servings']++;
            $mealsByBooking[$bId]['schedule_days'][$row['meal_date']][] = $row;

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

        $this->view('staff/operations_coordinator/meals', [
            'pageTitle' => 'Dining & Meal Service Schedule (MELS)',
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
                (int) $safari['time_slot_id'],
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
        ];
    }
}