<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\Guide;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\Vehicle;
use App\Services\NotificationService;
use App\Services\ResourceAllocationService;

class SafariManagerController extends Controller
{
    public function dashboard(): void
    {
        $today = date('Y-m-d');
        $dateParam = (string) ($_GET['date'] ?? 'today');
        $mode = 'today';
        $dateFrom = null;
        $dateTo = null;
        $viewDate = $today;

        if ($dateParam === 'all') {
            $mode = 'all';
            $viewDate = null;
        } elseif ($dateParam === 'upcoming') {
            $mode = 'upcoming';
            $dateFrom = $today;
            $viewDate = null;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $mode = 'date';
            $dateFrom = $dateParam;
            $dateTo = $dateParam;
            $viewDate = $dateParam;
        }

        $safaris = Safari::pendingByDate('ASC', $dateFrom, $dateTo);

        $grouped = [];
        foreach ($safaris as $safari) {
            $grouped[$safari['safari_date']][] = $safari;
        }

        $pending = 0;
        $assigned = 0;
        foreach ($safaris as $safari) {
            if (($safari['assignment_status'] ?? '') === 'assigned') {
                $assigned++;
            } else {
                $pending++;
            }
        }

        $allocation = new ResourceAllocationService();
        $busyGuides = [];
        $busyVehicles = [];
        foreach ($safaris as $safari) {
            $busyGuides[(int) $safari['id']] = $allocation->getBusyGuideIds(
                (string) $safari['safari_date'],
                (int) $safari['time_slot_id'],
                (int) $safari['id']
            );
            $busyVehicles[(int) $safari['id']] = $allocation->getBusyVehicleIds(
                (string) $safari['safari_date'],
                (int) $safari['time_slot_id'],
                (int) $safari['id']
            );
        }

        $guides = Guide::all('name ASC');
        $vehicles = Vehicle::all('name ASC');

        $todayAssignments = Safari::db()->fetchAll(
            "SELECT sa.guide_id, sa.vehicle_id
             FROM safari_assignments sa
             JOIN safaris s ON s.id = sa.safari_id
             WHERE s.safari_date = ?
               AND s.status IN ('scheduled', 'assigned', 'ready', 'in_progress')
               AND sa.status = 'assigned'",
            [$today]
        );
        $busyGuideIdsToday = array_unique(array_map('intval', array_column($todayAssignments, 'guide_id')));
        $busyVehicleIdsToday = array_unique(array_map('intval', array_column($todayAssignments, 'vehicle_id')));

        $this->view('staff/safari_manager/dashboard', [
            'pageTitle' => 'Safari Manager Dashboard',
            'grouped' => $grouped,
            'guides' => $guides,
            'vehicles' => $vehicles,
            'busyGuides' => $busyGuides,
            'busyVehicles' => $busyVehicles,
            'busyGuideIdsToday' => $busyGuideIdsToday,
            'busyVehicleIdsToday' => $busyVehicleIdsToday,
            'stats' => [
                'total' => count($safaris),
                'pending' => $pending,
                'assigned' => $assigned,
                'unassigned' => count(Safari::unassigned()),
                'guides' => count($guides),
                'vehicles' => count($vehicles),
                'guidesBusy' => count($busyGuideIdsToday),
                'vehiclesBusy' => count($busyVehicleIdsToday),
            ],
            'mode' => $mode,
            'viewDate' => $viewDate,
            'today' => $today,
        ]);
    }

    public function showAssign(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/safari_manager');
        }

        $safaris = Safari::allForBooking($id);

        $allocation = new ResourceAllocationService();
        $busyGuides = [];
        $busyVehicles = [];
        foreach ($safaris as $safari) {
            $busyGuides[(int) $safari['id']] = $allocation->getBusyGuideIds(
                (string) $safari['safari_date'],
                (int) $safari['time_slot_id'],
                (int) $safari['id']
            );
            $busyVehicles[(int) $safari['id']] = $allocation->getBusyVehicleIds(
                (string) $safari['safari_date'],
                (int) $safari['time_slot_id'],
                (int) $safari['id']
            );
        }

        $this->view('staff/safari_manager/assign_resources', [
            'pageTitle' => 'Assign Resources - ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => $safaris,
            'guides' => Guide::all('name ASC'),
            'vehicles' => Vehicle::all('name ASC'),
            'busyGuides' => $busyGuides,
            'busyVehicles' => $busyVehicles,
        ]);
    }

    public function assignSafari(): void
    {
        $this->requireCsrf();

        $safariId = (int) ($_POST['safari_id'] ?? 0);
        $guideId = ($_POST['guide_id'] ?? '') === '' ? null : (int) $_POST['guide_id'];
        $vehicleId = ($_POST['vehicle_id'] ?? '') === '' ? null : (int) $_POST['vehicle_id'];

        $result = (new ResourceAllocationService())->assignToSafari($safariId, $guideId, $vehicleId);

        if ($result['ok']) {
            $safari = Safari::find($safariId);
            if ($safari && $safari['status'] === 'assigned') {
                $booking = Booking::find((int) $safari['booking_id']);
                if ($booking) {
                    NotificationService::notifyUser(
                        (int) $booking['user_id'],
                        'safari_assigned',
                        'Your safari on ' . format_date($safari['safari_date']) . ' has been assigned a guide and vehicle.',
                        (int) $booking['id']
                    );
                }
            }
        }

        $result['ok'] ? set_flash('success', $result['message']) : set_flash('error', $result['message']);

        $this->back('/staff/safari_manager');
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
                    'Your safari(s) for booking ' . $booking['booking_reference'] . ' have been assigned a guide and vehicle.',
                    (int) $booking['id']
                );
            }
            set_flash('success', "Auto-assignment complete: $assigned safari(s) assigned, $pending pending.");
        } elseif ($pending > 0) {
            set_flash('info', 'No resources available yet for these safaris - kept pending.');
        } else {
            set_flash('error', 'No safaris found for this booking.');
        }

        $this->back('/staff/safari_manager');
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
            $this->back('/staff/safari_manager');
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
        $this->back('/staff/safari_manager');
    }

    public function guides(): void
    {
        $this->view('staff/safari_manager/guides/index', [
            'pageTitle' => 'Guides - Safari Manager',
            'items' => Guide::all('name ASC'),
        ]);
    }

    public function createGuide(): void
    {
        $this->view('staff/safari_manager/guides/form', [
            'pageTitle' => 'New Guide',
            'item' => null,
        ]);
    }

    public function storeGuide(): void
    {
        $this->requireCsrf();

        $data = $this->sanitizeGuide($_POST);

        if ($data['name'] === '') {
            set_flash('error', 'Guide name is required.');
            $this->redirect('/staff/safari_manager/guides/create');
        }

        Guide::create($data);
        set_flash('success', 'Guide created.');
        $this->redirect('/staff/safari_manager/guides');
    }

    public function editGuide(int $id): void
    {
        $item = Guide::find($id);

        if (!$item) {
            set_flash('error', 'Guide not found.');
            $this->redirect('/staff/safari_manager/guides');
        }

        $this->view('staff/safari_manager/guides/form', [
            'pageTitle' => 'Edit Guide ' . $item['name'],
            'item' => $item,
        ]);
    }

    public function updateGuide(int $id): void
    {
        $this->requireCsrf();

        if (!Guide::find($id)) {
            set_flash('error', 'Guide not found.');
            $this->redirect('/staff/safari_manager/guides');
        }

        $data = $this->sanitizeGuide($_POST);

        if ($data['name'] === '') {
            set_flash('error', 'Guide name is required.');
            $this->redirect('/staff/safari_manager/guides/' . $id . '/edit');
        }

        Guide::update($id, $data);
        set_flash('success', 'Guide updated.');
        $this->redirect('/staff/safari_manager/guides');
    }

    public function destroyGuide(int $id): void
    {
        $this->requireCsrf();

        try {
            Guide::delete($id);
            set_flash('success', 'Guide deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this guide is assigned to one or more safaris.');
        }
        $this->redirect('/staff/safari_manager/guides');
    }

    public function vehicles(): void
    {
        $this->view('staff/safari_manager/vehicles/index', [
            'pageTitle' => 'Vehicles - Safari Manager',
            'items' => Vehicle::all('name ASC'),
        ]);
    }

    public function createVehicle(): void
    {
        $this->view('staff/safari_manager/vehicles/form', [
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
            $this->redirect('/staff/safari_manager/vehicles/create');
        }
        if ($data['capacity'] < 1) {
            set_flash('error', 'Vehicle capacity must be at least 1.');
            $this->redirect('/staff/safari_manager/vehicles/create');
        }

        Vehicle::create($data);
        set_flash('success', 'Vehicle created.');
        $this->redirect('/staff/safari_manager/vehicles');
    }

    public function editVehicle(int $id): void
    {
        $item = Vehicle::find($id);

        if (!$item) {
            set_flash('error', 'Vehicle not found.');
            $this->redirect('/staff/safari_manager/vehicles');
        }

        $this->view('staff/safari_manager/vehicles/form', [
            'pageTitle' => 'Edit Vehicle ' . $item['name'],
            'item' => $item,
        ]);
    }

    public function updateVehicle(int $id): void
    {
        $this->requireCsrf();

        if (!Vehicle::find($id)) {
            set_flash('error', 'Vehicle not found.');
            $this->redirect('/staff/safari_manager/vehicles');
        }

        $data = $this->sanitizeVehicle($_POST);

        if ($data['name'] === '') {
            set_flash('error', 'Vehicle name is required.');
            $this->redirect('/staff/safari_manager/vehicles/' . $id . '/edit');
        }
        if ($data['capacity'] < 1) {
            set_flash('error', 'Vehicle capacity must be at least 1.');
            $this->redirect('/staff/safari_manager/vehicles/' . $id . '/edit');
        }

        Vehicle::update($id, $data);
        set_flash('success', 'Vehicle updated.');
        $this->redirect('/staff/safari_manager/vehicles');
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
        $this->redirect('/staff/safari_manager/vehicles');
    }

    private function sanitizeGuide(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'skill' => trim((string) ($input['skill'] ?? '')),
            'phone' => trim((string) ($input['phone'] ?? '')),
        ];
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