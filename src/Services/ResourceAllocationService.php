<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Safari;
use App\Models\SafariAssignment;
use App\Models\SafariPackage;
use App\Models\Vehicle;

/**
 * Assigns vehicles to safaris, respecting
 * date + operating time window availability of each vehicle.
 */
class ResourceAllocationService
{
    /**
     * Auto-assign resources for every safari in a booking.
     *
     * @return array<int, array<string, mixed>> summary per safari
     */
    public function assignResources(int $bookingId): array
    {
        $result = [];

        foreach (Safari::allForBooking($bookingId) as $safari) {
            if (in_array($safari['status'], ['cancelled', 'ready', 'in_progress', 'completed'], true)) {
                continue;
            }

            $result[] = $this->autoAssignSafari((int) $safari['id']);
        }

        return $result;
    }

    public function autoAssignSafari(int $safariId): array
    {
        $safari = Safari::find($safariId);

        if (!$safari) {
            return ['safari_id' => $safariId, 'ok' => false, 'message' => 'Safari not found.'];
        }

        $vehicle = $this->findAvailableVehicle((int) $safari['id']);

        $assignmentStatus = ($vehicle !== null) ? 'assigned' : 'pending';
        $safariStatus = $assignmentStatus === 'assigned' ? 'assigned' : 'scheduled';

        $this->upsertAssignment(
            (int) $safariId,
            $vehicle['id'] ?? null,
            $assignmentStatus
        );
        Safari::update($safariId, ['status' => $safariStatus]);

        return [
            'safari_id' => (int) $safariId,
            'ok' => true,
            'status' => $assignmentStatus,
            'vehicle' => $vehicle['name'] ?? null,
            'message' => $assignmentStatus === 'assigned'
                ? 'Resources assigned successfully.'
                : 'No available vehicle for this date and time slot yet.',
        ];
    }

    /**
     * Manual assignment for one safari (used by the Operations Coordinator form).
     *
     * @return array<string, mixed>
     */
    public function assignToSafari(int $safariId, ?int $vehicleId): array
    {
        $safari = Safari::withRelations($safariId);

        if (!$safari) {
            return ['ok' => false, 'message' => 'Safari not found.'];
        }

        if ($vehicleId !== null) {
            $vehicle = Vehicle::find($vehicleId);
            if (!$vehicle) {
                return ['ok' => false, 'message' => 'Selected vehicle does not exist.'];
            }
            if ((int) $vehicle['capacity'] < (int) $safari['guest_count']) {
                return ['ok' => false, 'message' => 'Selected vehicle does not have enough capacity for this safari.'];
            }
            if (!$this->isVehicleFree($vehicleId, (string) $safari['safari_date'], (string) $safari['start_time'], (string) $safari['end_time'], $safariId)) {
                return ['ok' => false, 'message' => 'That vehicle is already assigned to another safari in an overlapping time slot.'];
            }
        }

        $status = ($vehicleId !== null) ? 'assigned' : 'pending';
        $this->upsertAssignment($safariId, $vehicleId, $status);
        Safari::update($safariId, ['status' => $status === 'assigned' ? 'assigned' : 'scheduled']);

        return [
            'ok' => true,
            'message' => $status === 'assigned'
                ? 'Resources assigned successfully.'
                : 'Assignment saved as pending (no vehicle assigned yet).',
        ];
    }

    public function findAvailableVehicle(int $safariId): ?array
    {
        $safari = Safari::withRelations($safariId);

        if (!$safari) {
            return null;
        }

        foreach (Vehicle::all('id ASC') as $vehicle) {
            if ((int) $vehicle['capacity'] < (int) $safari['guest_count']) {
                continue;
            }
            if ($this->isVehicleFree((int) $vehicle['id'], (string) $safari['safari_date'], (string) $safari['start_time'], (string) $safari['end_time'], $safariId)) {
                return $vehicle;
            }
        }

        return null;
    }

    public function isVehicleFree(int $vehicleId, string $date, string $startTime, string $endTime, ?int $excludeSafariId = null): bool
    {
        $params = [$vehicleId, $date, $endTime, $startTime];

        $sql = 'SELECT COUNT(*) AS c
                FROM safari_assignments sa
                JOIN safaris s ON s.id = sa.safari_id
                JOIN bookings b ON b.id = s.booking_id
                JOIN safari_packages sp ON sp.id = s.safari_package_id
                WHERE sa.vehicle_id = ?
                  AND sa.status = \'assigned\'
                  AND s.status <> \'cancelled\'
                  AND b.status NOT IN (\'cancelled\')
                  AND s.safari_date = ?
                  AND sp.start_time < ?
                  AND sp.end_time > ?';

        if ($excludeSafariId !== null) {
            $sql .= ' AND s.id <> ?';
            $params[] = $excludeSafariId;
        }

        $row = Database::instance()->fetch($sql, $params);

        return (int) ($row['c'] ?? 0) === 0;
    }

    /**
     * IDs of vehicles already assigned to an overlapping session on the given date.
     *
     * @return array<int, int>
     */
    public function getBusyVehicleIds(string $date, string $startTime, string $endTime, ?int $excludeSafariId = null): array
    {
        return $this->busyResourceIds('sa.vehicle_id', $date, $startTime, $endTime, $excludeSafariId);
    }

    /**
     * @return array<int, int>
     */
    private function busyResourceIds(string $column, string $date, string $startTime, string $endTime, ?int $excludeSafariId = null): array
    {
        $params = [$date, $endTime, $startTime];

        $sql = "SELECT DISTINCT $column AS id
                FROM safari_assignments sa
                JOIN safaris s ON s.id = sa.safari_id
                JOIN bookings b ON b.id = s.booking_id
                JOIN safari_packages sp ON sp.id = s.safari_package_id
                WHERE sa.status = 'assigned'
                  AND s.status <> 'cancelled'
                  AND b.status NOT IN ('cancelled')
                  AND s.safari_date = ?
                  AND sp.start_time < ?
                  AND sp.end_time > ?";

        if ($excludeSafariId !== null) {
            $sql .= ' AND s.id <> ?';
            $params[] = $excludeSafariId;
        }

        return array_map('intval', array_column(Database::instance()->fetchAll($sql, $params), 'id'));
    }

    private function upsertAssignment(int $safariId, ?int $vehicleId, string $status): void
    {
        $existing = SafariAssignment::forSafari($safariId);

        $data = [
            'vehicle_id' => $vehicleId,
            'status' => $status,
            'assigned_at' => $status === 'assigned' ? date('Y-m-d H:i:s') : null,
        ];

        if ($existing) {
            SafariAssignment::update((int) $existing['id'], $data);
        } else {
            SafariAssignment::create(['safari_id' => $safariId] + $data);
        }
    }
}