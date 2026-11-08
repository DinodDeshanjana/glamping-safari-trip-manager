<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Real-world hotel/glamping cancellation and refund eligibility policy engine.
 *
 * Configurable thresholds:
 * - FREE_CANCELLATION_HOURS (default 48h): Full deposit refund when more than 48h before check-in
 * - PARTIAL_CANCELLATION_HOURS (default 24h): 50% partial deposit refund eligible
 * - CUTOFF_HOURS (<24h): Late cancellation (non-refundable deposit)
 * - CHECKIN_TIME: 14:00 (Standard resort check-in time)
 */
class CancellationPolicyService
{
    public const FREE_CANCELLATION_HOURS = 48;
    public const PARTIAL_CANCELLATION_HOURS = 24;
    public const PARTIAL_REFUND_PERCENT = 50;
    public const CHECKIN_TIME = '14:00:00';

    /**
     * Determine if customer is eligible to cancel online and compute refund policy tier.
     *
     * @param array<string, mixed> $booking
     * @return array{
     *     allowed: bool,
     *     reason: string,
     *     refund_tier: string,
     *     refund_percentage: int,
     *     hours_until_checkin: float,
     *     message: string,
     *     badge_class: string
     * }
     */
    public function canCustomerCancel(array $booking): array
    {
        $status = (string) ($booking['status'] ?? '');

        // 1. Terminal / In-House / Finished statuses cannot be cancelled by customer
        if (in_array($status, ['completed', 'cancelled', 'checked_out', 'checked_in'], true)) {
            switch ($status) {
                case 'checked_in':
                    $reason = 'Online cancellation is prohibited while checked in. Please speak directly with the Front Desk.';
                    break;
                case 'checked_out':
                case 'completed':
                    $reason = 'This stay has already concluded and cannot be cancelled.';
                    break;
                case 'cancelled':
                    $reason = 'This booking has already been cancelled.';
                    break;
                default:
                    $reason = 'This booking cannot be cancelled.';
                    break;
            }

            return [
                'allowed' => false,
                'reason' => $reason,
                'refund_tier' => 'NONE',
                'refund_percentage' => 0,
                'hours_until_checkin' => 0.0,
                'message' => $reason,
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ];
        }

        // 2. Draft and unverified payment states can be cancelled immediately without penalty
        if (in_array($status, ['pre_booking', 'payment_pending', 'payment_slip_uploaded'], true)) {
            return [
                'allowed' => true,
                'reason' => '',
                'refund_tier' => 'NOT_APPLICABLE',
                'refund_percentage' => 0,
                'hours_until_checkin' => $this->hoursUntilCheckin((string) ($booking['check_in'] ?? '')),
                'message' => 'No verified payment made. Your reservation hold will be released immediately with no fee.',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ];
        }

        // 3. Verified deposit / Confirmed bookings: Evaluate time remaining until check-in
        if (in_array($status, ['payment_verified', 'confirmed'], true)) {
            $hours = $this->hoursUntilCheckin((string) ($booking['check_in'] ?? ''));

            if ($hours < 0) {
                return [
                    'allowed' => false,
                    'reason' => 'Online cancellation is no longer available as the scheduled check-in time has passed. Please contact the Front Desk.',
                    'refund_tier' => 'NONE',
                    'refund_percentage' => 0,
                    'hours_until_checkin' => $hours,
                    'message' => 'Check-in time has passed.',
                    'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                ];
            }

            if ($hours > self::FREE_CANCELLATION_HOURS) {
                return [
                    'allowed' => true,
                    'reason' => '',
                    'refund_tier' => 'FULL_REFUND',
                    'refund_percentage' => 100,
                    'hours_until_checkin' => $hours,
                    'message' => 'Free Cancellation: You are cancelling more than ' . self::FREE_CANCELLATION_HOURS . ' hours before check-in. You are eligible for a 100% deposit refund.',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            ];
            }

            if ($hours >= self::PARTIAL_CANCELLATION_HOURS) {
                return [
                    'allowed' => true,
                    'reason' => '',
                    'refund_tier' => 'PARTIAL_REFUND',
                    'refund_percentage' => self::PARTIAL_REFUND_PERCENT,
                    'hours_until_checkin' => $hours,
                    'message' => 'Partial Refund: Cancelling between ' . self::PARTIAL_CANCELLATION_HOURS . ' and ' . self::FREE_CANCELLATION_HOURS . ' hours before check-in. Eligible for a ' . self::PARTIAL_REFUND_PERCENT . '% deposit refund.',
                    'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                ];
            }

            // Late cancellation (less than 24h before check-in)
            return [
                'allowed' => true,
                'reason' => '',
                'refund_tier' => 'NO_REFUND',
                'refund_percentage' => 0,
                'hours_until_checkin' => $hours,
                'message' => 'Late Cancellation: Cancelling less than ' . self::PARTIAL_CANCELLATION_HOURS . ' hours before check-in. Per property policy, the deposit is non-refundable.',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ];
        }

        return [
            'allowed' => false,
            'reason' => 'Booking status does not permit cancellation.',
            'refund_tier' => 'NONE',
            'refund_percentage' => 0,
            'hours_until_checkin' => 0.0,
            'message' => 'Cannot cancel.',
            'badge_class' => 'bg-slate-50 text-slate-700 border-slate-200',
        ];
    }

    /**
     * Calculate hours between now and scheduled check-in time (e.g. 14:00 on check-in date).
     */
    public function hoursUntilCheckin(string $checkInDate): float
    {
        $checkinTimestamp = strtotime($checkInDate . ' ' . self::CHECKIN_TIME);
        if ($checkinTimestamp === false) {
            return 0.0;
        }

        $diffSeconds = $checkinTimestamp - time();

        return round($diffSeconds / 3600, 1);
    }
}
