<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Guide;
use App\Models\Safari;
use App\Models\SafariAssignment;
use App\Models\SafariTimeSlot;
use App\Models\Vehicle;

/**
 * Assigns guides and vehicles to safaris, respecting
 * date + time slot availability of each resource.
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

        $guide = $this->findAvailableGuide((int) $safari['id']);
        $vehicle = $this->findAvailableVehicle((int) $safari['id']);

        $assignmentStatus = ($guide !== null && $vehicle !== null) ? 'assigned' : 'pending';
        $safariStatus = $assignmentStatus === 'assigned' ? 'assigned' : 'scheduled';

        $this->upsertAssignment(
            (int) $safariId,
            $guide['id'] ?? null,
            $vehicle['id'] ?? null,
            $assignmentStatus
        );
        Safari::update($safariId, ['status' => $safariStatus]);

        return [
            'safari_id' => (int) $safariId,
            'ok' => true,
            'status' => $assignmentStatus,
            'guide' => $guide['name'] ?? null,
            'vehicle' => $vehicle['name'] ?? null,
            'message' => $assignmentStatus === 'assigned'
                ? 'Resources assigned successfully.'
                : 'No available guide/vehicle for this date and slot yet.',
        ];
    }

    /**
     * Manual assignment for one safari (used by the Safari Manager form).
     *
     * @return array<string, mixed>
     */
    public function assignToSafari(int $safariId, ?int $guideId, ?int $vehicleId): array
    {
        $safari = Safari::find($safariId);

        if (!$safari) {
            return ['ok' => false, 'message' => 'Safari not found.'];
        }

        if ($guideId !== null) {
            $guide = Guide::find($guideId);
            if (!$guide) {
                return ['ok' => false, 'message' => 'Selected guide does not exist.'];
            }
            if (!$this->isGuideFree($guideId, (string) $safari['safari_date'], (int) $safari['time_slot_id'], $safariId)) {
                return ['ok' => false, 'message' => 'That guide is already assigned to another safari in an overlapping time slot.'];
            }
        }

        if ($vehicleId !== null) {
            $vehicle = Vehicle::find($vehicleId);
            if (!$vehicle) {
                return ['ok' => false, 'message' => 'Selected vehicle does not exist.'];
            }
            if ((int) $vehicle['capacity'] < (int) $safari['guest_count']) {
                return ['ok' => false, 'message' => 'Selected vehicle does not have enough capacity for this safari.'];
            }
            if (!$this->isVehicleFree($vehicleId, (string) $safari['safari_date'], (int) $safari['time_slot_id'], $safariId)) {
                return ['ok' => false, 'message' => 'That vehicle is already assigned to another safari in an overlapping time slot.'];
            }
        }

        $status = ($guideId !== null && $vehicleId !== null) ? 'assigned' : 'pending';
        $this->upsertAssignment($safariId, $guideId, $vehicleId, $status);
        Safari::update($safariId, ['status' => $status === 'assigned' ? 'assigned' : 'scheduled']);

        return [
            'ok' => true,
            'message' => $status === 'assigned'
                ? 'Resources assigned successfully.'
                : 'Assignment saved as pending (need both a guide and a vehicle).',
        ];
    }

    public function findAvailableGuide(int $safariId): ?array
    {
        $safari = Safari::find($safariId);

        if (!$safari) {
            return null;
        }

        foreach (Guide::all('id ASC') as $guide) {
            if ($this->isGuideFree((int) $guide['id'], (string) $safari['safari_date'], (int) $safari['time_slot_id'], $safariId)) {
                return $guide;
            }
        }

        return null;
    }

    public function findAvailableVehicle(int $safariId): ?array
    {
        $safari = Safari::find($safariId);

        if (!$safari) {
            return null;
        }

        foreach (Vehicle::all('id ASC') as $vehicle) {
            if ((int) $vehicle['capacity'] < (int) $safari['guest_count']) {
                continue;
            }
            if ($this->isVehicleFree((int) $vehicle['id'], (string) $safari['safari_date'], (int) $safari['time_slot_id'], $safariId)) {
                return $vehicle;
            }
        }

        return null;
    }

    public function isGuideFree(int $guideId, string $date, int $timeSlotId, ?int $excludeSafariId = null): bool
    {
        $slot = SafariTimeSlot::find($timeSlotId);

        if (!$slot) {
            return false;
        }

        $params = [$guideId, $date, $slot['end_time'], $slot['start_time']];

        $sql = 'SELECT COUNT(*) AS c
                FROM safari_assignments sa
                JOIN safaris s ON s.id = sa.safari_id
                JOIN safari_time_slots st ON st.id = s.time_slot_id
                WHERE sa.guide_id = ?
                  AND sa.status = \'assigned\'
                  AND s.status <> \'cancelled\'
                  AND s.safari_date = ?
                  AND st.start_time < ?
                  AND st.end_time > ?';

        if ($excludeSafariId !== null) {
            $sql .= ' AND s.id <> ?';
            $params[] = $excludeSafariId;
        }

        $row = Database::instance()->fetch($sql, $params);

        return (int) ($row['c'] ?? 0) === 0;
    }

    public function isVehicleFree(int $vehicleId, string $date, int $timeSlotId, ?int $excludeSafariId = null): bool
    {
        $slot = SafariTimeSlot::find($timeSlotId);

        if (!$slot) {
            return false;
        }

        $params = [$vehicleId, $date, $slot['end_time'], $slot['start_time']];

        $sql = 'SELECT COUNT(*) AS c
                FROM safari_assignments sa
                JOIN safaris s ON s.id = sa.safari_id
                JOIN safari_time_slots st ON st.id = s.time_slot_id
                WHERE sa.vehicle_id = ?
                  AND sa.status = \'assigned\'
                  AND s.status <> \'cancelled\'
                  AND s.safari_date = ?
                  AND st.start_time < ?
                  AND st.end_time > ?';

        if ($excludeSafariId !== null) {
            $sql .= ' AND s.id <> ?';
            $params[] = $excludeSafariId;
        }

        $row = Database::instance()->fetch($sql, $params);

        return (int) ($row['c'] ?? 0) === 0;
    }

    /**
     * IDs of guides already assigned to an overlapping slot on the given date.
     *
     * @return array<int, int>
     */
    public function getBusyGuideIds(string $date, int $timeSlotId, ?int $excludeSafariId = null): array
    {
        return $this->busyResourceIds('sa.guide_id', $date, $timeSlotId, $excludeSafariId);
    }

    /**
     * IDs of vehicles already assigned to an overlapping slot on the given date.
     *
     * @return array<int, int>
     */
    public function getBusyVehicleIds(string $date, int $timeSlotId, ?int $excludeSafariId = null): array
    {
        return $this->busyResourceIds('sa.vehicle_id', $date, $timeSlotId, $excludeSafariId);
    }

    /**
     * @return array<int, int>
     */
    private function busyResourceIds(string $column, string $date, int $timeSlotId, ?int $excludeSafariId = null): array
    {
        $slot = SafariTimeSlot::find($timeSlotId);

        if (!$slot) {
            return [];
        }

        $params = [$date, $slot['end_time'], $slot['start_time']];

        $sql = "SELECT DISTINCT $column AS id
                FROM safari_assignments sa
                JOIN safaris s ON s.id = sa.safari_id
                JOIN safari_time_slots st ON st.id = s.time_slot_id
                WHERE sa.status = 'assigned'
                  AND s.status <> 'cancelled'
                  AND s.safari_date = ?
                  AND st.start_time < ?
                  AND st.end_time > ?";

        if ($excludeSafariId !== null) {
            $sql .= ' AND s.id <> ?';
            $params[] = $excludeSafariId;
        }

        return array_map('intval', array_column(Database::instance()->fetchAll($sql, $params), 'id'));
    }

    private function upsertAssignment(int $safariId, ?int $guideId, ?int $vehicleId, string $status): void
    {
        $existing = SafariAssignment::forSafari($safariId);

        $data = [
            'guide_id' => $guideId,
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