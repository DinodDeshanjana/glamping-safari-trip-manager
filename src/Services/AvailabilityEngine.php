<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Tent;
use App\Models\TentType;

/**
 * Tent availability checks used by search, the booking wizard and walk-ins.
 */
class AvailabilityEngine
{
    /**
     * Physical tents that are free for the whole stay.
     * Cancelled bookings never block a tent.
     */
    public function getAvailableTents(string $checkIn, string $checkOut, ?int $excludeBookingId = null): array
    {
        return Booking::db()->fetchAll(
            'SELECT t.*
             FROM tents t
             WHERE t.status <> \'maintenance\'
               AND t.id NOT IN (
                   SELECT b.tent_id FROM bookings b
                   WHERE b.status NOT IN (\'cancelled\')
                     AND (
                         b.status NOT IN (\'pre_booking\', \'payment_pending\')
                         OR (b.expires_at IS NOT NULL AND b.expires_at >= NOW())
                     )
                     AND (? IS NULL OR b.id <> ?)
                     AND b.check_in < ? AND b.check_out > ?
               )
             ORDER BY t.tent_type_id ASC, t.tent_number ASC',
            [$excludeBookingId, $excludeBookingId, $checkOut, $checkIn]
        );
    }

    /**
     * Tent types that still have at least one available physical tent,
     * including how many tents are free and the minimum nightly rate
     * (seasonal pricing applied) during the requested stay.
     *
     * When $guests is provided, types whose capacity is too small for
     * the group are excluded.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableTentTypes(string $checkIn, string $checkOut, ?int $guests = null, ?int $excludeBookingId = null): array
    {
        $tents = $this->getAvailableTents($checkIn, $checkOut, $excludeBookingId);

        if ($tents === []) {
            return [];
        }

        $pricing = new PricingEngine();
        $types = [];

        foreach ($tents as $tent) {
            $type = TentType::find((int) $tent['tent_type_id']);

            if (!$type) {
                continue;
            }

            if ($guests !== null && (int) $type['capacity'] < $guests) {
                continue;
            }

            $typeId = (int) $type['id'];

            if (!isset($types[$typeId])) {
                $rates = $pricing->nightlyRates($typeId, $checkIn, $checkOut);
                $types[$typeId] = $type + [
                    'available_tents' => 0,
                    'min_nightly_rate' => $rates === [] ? 0.0 : min($rates),
                ];
            }

            $types[$typeId]['available_tents']++;
        }

        usort($types, fn (array $a, array $b) => $a['min_nightly_rate'] <=> $b['min_nightly_rate']);

        return array_values($types);
    }

    public function getAvailableTentsOfType(int $tentTypeId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): array
    {
        return array_values(array_filter(
            $this->getAvailableTents($checkIn, $checkOut, $excludeBookingId),
            fn (array $t) => (int) $t['tent_type_id'] === $tentTypeId
        ));
    }

    public function isTentAvailable(int $tentId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        return in_array($tentId, array_column($this->getAvailableTents($checkIn, $checkOut, $excludeBookingId), 'id'), true);
    }
}