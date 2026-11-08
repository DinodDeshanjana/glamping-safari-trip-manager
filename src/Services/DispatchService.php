<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Safari;
use App\Models\Vehicle;

/**
 * Shared safari dispatch logic.
 *
 * Both the Operations Coordinator dashboard and the admin-native dispatch
 * screen call this service, so vehicle allocation rules, notifications and
 * status transitions stay identical no matter which role performs them.
 */
class DispatchService
{
    /**
     * Queue + summary data for a dispatch screen.
     *
     * @param string $dateParam today|tomorrow|upcoming|pending|all|YYYY-MM-DD|''
     * @return array<string, mixed>
     */
    public function queueData(string $dateParam = ''): array
    {
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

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

        if ($dateParam === 'pending') {
            $mode = 'pending';
            $safaris = array_values(array_filter($allActionableSafaris, static function ($s) {
                return empty($s['vehicle_id']) || ($s['assignment_status'] ?? '') !== 'assigned';
            }));
            $viewDate = null;
        } elseif ($dateParam === 'all') {
            $mode = 'all';
            $safaris = Safari::pendingByDate('ASC', null, null);
            $viewDate = null;
        } elseif ($dateParam === 'tomorrow') {
            $mode = 'tomorrow';
            $viewDate = $tomorrow;
            $safaris = Safari::pendingByDate('ASC', $tomorrow, $tomorrow);
        } elseif ($dateParam === 'upcoming') {
            $mode = 'upcoming';
            $safaris = $allActionableSafaris;
            $viewDate = null;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) && strtotime($dateParam) !== false) {
            $mode = 'date';
            $viewDate = $dateParam;
            $safaris = Safari::pendingByDate('ASC', $dateParam, $dateParam);
        } elseif ($dateParam === 'today') {
            $mode = 'today';
            $viewDate = $today;
            $safaris = Safari::pendingByDate('ASC', $today, $today);
        } else {
            // Smart default: show today, otherwise the next active day.
            if ($todaySafarisCount === 0) {
                if ($tomorrowSafarisCount > 0) {
                    $mode = 'tomorrow';
                    $viewDate = $tomorrow;
                    $safaris = Safari::pendingByDate('ASC', $tomorrow, $tomorrow);
                } elseif ($upcomingSafarisCount > 0) {
                    $mode = 'upcoming';
                    $safaris = $allActionableSafaris;
                    $viewDate = null;
                } else {
                    $mode = 'today';
                    $viewDate = $today;
                    $safaris = Safari::pendingByDate('ASC', $today, $today);
                }
            } else {
                $mode = 'today';
                $viewDate = $today;
                $safaris = Safari::pendingByDate('ASC', $today, $today);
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

        return [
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
            ],
            'mode' => $mode,
            'viewDate' => $viewDate,
            'today' => $today,
            'tomorrow' => $tomorrow,
        ];
    }

    /**
     * Assign (or clear) the vehicle for one safari.
     *
     * @return array{ok: bool, message: string}
     */
    public function assignSafari(int $safariId, ?int $vehicleId): array
    {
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

        return $result;
    }

    /**
     * Auto-assign every dispatchable safari on a booking.
     *
     * @return array{assigned: int, pending: int, total: int, level: string, message: string}
     */
    public function assignBooking(int $bookingId): array
    {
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

            return [
                'assigned' => $assigned,
                'pending' => $pending,
                'total' => count($results),
                'level' => 'success',
                'message' => "Auto-assignment complete: $assigned safari(s) assigned, $pending pending.",
            ];
        }

        if ($pending > 0) {
            return [
                'assigned' => 0,
                'pending' => $pending,
                'total' => count($results),
                'level' => 'info',
                'message' => 'No resources available yet for these safaris - kept pending.',
            ];
        }

        return [
            'assigned' => 0,
            'pending' => 0,
            'total' => count($results),
            'level' => 'error',
            'message' => 'No safaris found for this booking.',
        ];
    }

    /**
     * Move a safari through ready -> in_progress -> completed.
     *
     * @return array{ok: bool, message: string}
     */
    public function updateStatus(int $safariId, string $newStatus): array
    {
        $allowed = [
            'ready' => ['assigned'],
            'in_progress' => ['assigned', 'ready'],
            'completed' => ['in_progress'],
        ];

        $safari = Safari::find($safariId);

        if (!$safari || !isset($allowed[$newStatus]) || !in_array($safari['status'], $allowed[$newStatus], true)) {
            return ['ok' => false, 'message' => 'Invalid safari status transition.'];
        }

        Safari::update($safariId, ['status' => $newStatus]);

        $package = \App\Models\SafariPackage::find((int) $safari['safari_package_id']);
        $booking = Booking::find((int) $safari['booking_id']);

        if ($booking) {
            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'safari_status',
                'Your safari (' . ($package['name'] ?? 'safari') . ') is now ' . str_replace('_', ' ', $newStatus) . '.',
                (int) $booking['id']
            );
        }

        return ['ok' => true, 'message' => 'Safari marked as ' . str_replace('_', ' ', $newStatus) . '.'];
    }
}
