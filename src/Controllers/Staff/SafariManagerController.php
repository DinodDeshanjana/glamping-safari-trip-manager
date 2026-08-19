<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\Guide;
use App\Models\Safari;
use App\Models\SafariAssignment;
use App\Models\Vehicle;
use App\Services\NotificationService;
use App\Services\ResourceAllocationService;

class SafariManagerController extends Controller
{
    public function dashboard(): void
    {
        $safaris = Safari::pendingByDate();

        $grouped = [];
        foreach ($safaris as $safari) {
            $grouped[$safari['safari_date']][] = $safari;
        }

        $this->view('staff/safari_manager/dashboard', [
            'pageTitle' => 'Safari Manager Dashboard',
            'grouped' => $grouped,
            'guides' => Guide::all('name ASC'),
            'vehicles' => Vehicle::all('name ASC'),
        ]);
    }

    public function showAssign(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/safari_manager');
        }

        $this->view('staff/safari_manager/assign_resources', [
            'pageTitle' => 'Assign Resources - ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => Safari::allForBooking($id),
            'guides' => Guide::all('name ASC'),
            'vehicles' => Vehicle::all('name ASC'),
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

    public function assignment(int $safariId): void
    {
        $assignment = SafariAssignment::forSafari($safariId);

        $this->view('staff/safari_manager/assignment', [
            'pageTitle' => 'Assignment Detail',
            'assignment' => $assignment,
        ]);
    }
}