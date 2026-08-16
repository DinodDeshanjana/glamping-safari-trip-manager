<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingMeal;
use App\Models\MealPlan;
use App\Models\Promotion;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\SeasonalPricing;
use App\Models\Tent;
use App\Models\TentType;

/**
 * Central pricing logic: seasonal multipliers, promotions, deposits.
 */
class PricingEngine
{
    /**
     * Seasonal multiplier for a given date (default 1.0 when no season applies).
     */
    public function seasonalMultiplier(string $date): float
    {
        $season = SeasonalPricing::forDate($date);

        return $season ? (float) $season['multiplier'] : 1.0;
    }

    /**
     * Map of date => nightly rate (base price x seasonal multiplier) for a stay.
     *
     * @return array<string, float>
     */
    public function nightlyRates(int $tentTypeId, string $checkIn, string $checkOut): array
    {
        $type = TentType::find($tentTypeId);

        if (!$type) {
            return [];
        }

        $base = (float) $type['base_price_per_night'];
        $rates = [];

        for ($d = $checkIn; $d < $checkOut; $d = date('Y-m-d', strtotime($d . ' +1 day'))) {
            $rates[$d] = round($base * $this->seasonalMultiplier($d), 2);
        }

        return $rates;
    }

    public function calculateAccommodation(int $tentTypeId, string $checkIn, string $checkOut, int $guests): float
    {
        $type = TentType::find($tentTypeId);

        if (!$type) {
            return 0.0;
        }

        $extraPerNight = 0.0;
        $over = $guests - (int) $type['capacity'];

        if ($over > 0) {
            $extraPerNight = $over * (float) settings('extra_guest_fee', 5000);
        }

        $total = 0.0;
        foreach ($this->nightlyRates($tentTypeId, $checkIn, $checkOut) as $rate) {
            $total += $rate + $extraPerNight;
        }

        return round($total, 2);
    }

    public function calculateSafari(int $safariPackageId, string $date, int $guests): float
    {
        $package = SafariPackage::find($safariPackageId);

        if (!$package) {
            return 0.0;
        }

        return round((float) $package['base_price_per_person'] * $this->seasonalMultiplier($date) * $guests, 2);
    }

    public function calculateMeals(int $mealPlanId, ?string $mealDate, int $guests, int $nights): float
    {
        $plan = MealPlan::find($mealPlanId);

        if (!$plan) {
            return 0.0;
        }

        $price = (float) $plan['base_price_per_person'];

        if ($price <= 0) {
            return 0.0;
        }

        $units = $plan['plan_type'] === 'recurring' ? $nights : 1;
        $multiplier = $mealDate ? $this->seasonalMultiplier($mealDate) : 1.0;

        return round($price * $units * $guests * $multiplier, 2);
    }

    /**
     * Full price breakdown for a booking without persisting anything.
     *
     * @return array<string, mixed>
     */
    public function getPriceBreakdown(int $bookingId): array
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        $tent = Tent::withType((int) $booking['tent_id']);
        $nights = nights_between((string) $booking['check_in'], (string) $booking['check_out']);

        $accommodation = $this->calculateAccommodation(
            (int) $tent['tent_type_id'],
            (string) $booking['check_in'],
            (string) $booking['check_out'],
            (int) $booking['number_of_guests']
        );

        $safaris = [];
        $safariTotal = 0.0;
        foreach (Safari::allForBooking($bookingId) as $safari) {
            if ($safari['status'] === 'cancelled') {
                continue;
            }
            $amount = $this->calculateSafari(
                (int) $safari['safari_package_id'],
                (string) $safari['safari_date'],
                (int) $safari['guest_count']
            );
            $safaris[] = [
                'id' => (int) $safari['id'],
                'package' => $safari['package_name'],
                'slot' => $safari['slot_name'],
                'date' => $safari['safari_date'],
                'guests' => (int) $safari['guest_count'],
                'amount' => $amount,
            ];
            $safariTotal += $amount;
        }

        $meals = [];
        $mealTotal = 0.0;
        foreach (BookingMeal::allForBooking($bookingId) as $meal) {
            $amount = $this->calculateMeals(
                (int) $meal['meal_plan_id'],
                $meal['meal_date'] ? (string) $meal['meal_date'] : null,
                (int) $meal['guest_count'],
                $nights
            );
            $meals[] = [
                'id' => (int) $meal['id'],
                'plan' => $meal['plan_name'],
                'date' => $meal['meal_date'],
                'guests' => (int) $meal['guest_count'],
                'amount' => $amount,
            ];
            $mealTotal += $amount;
        }

        $subtotal = round($accommodation + $safariTotal + $mealTotal, 2);

        $discount = 0.0;
        $promo = null;
        if (!empty($booking['promo_code'])) {
            $promo = Promotion::findByCode((string) $booking['promo_code']);
            if ($promo && $this->promotionValid($promo, $nights)) {
                $discount = $promo['discount_type'] === 'percent'
                    ? $subtotal * ((float) $promo['value'] / 100)
                    : (float) $promo['value'];
                $discount = round(min($discount, $subtotal), 2);
            } else {
                $promo = null;
            }
        }

        $total = round($subtotal - $discount, 2);
        $deposit = round($total * ((float) settings('deposit_percentage', 30) / 100), 2);
        $balance = round($total - $deposit, 2);

        return [
            'tent' => $tent,
            'nights' => $nights,
            'accommodation' => $accommodation,
            'safaris' => $safaris,
            'safari_total' => round($safariTotal, 2),
            'meals' => $meals,
            'meal_total' => round($mealTotal, 2),
            'subtotal' => $subtotal,
            'promo' => $promo ? [
                'code' => $promo['code'],
                'discount_type' => $promo['discount_type'],
                'value' => (float) $promo['value'],
            ] : null,
            'discount' => $discount,
            'total' => $total,
            'deposit' => $deposit,
            'balance' => $balance,
        ];
    }

    public function promotionValid(array $promotion, int $nights): bool
    {
        $today = date('Y-m-d');

        return (int) $promotion['min_nights'] <= $nights
            && $promotion['valid_from'] <= $today
            && $promotion['valid_to'] >= $today;
    }

    /**
     * Attach a promo code to the booking (validating it). Returns false when invalid.
     */
    public function applyPromotion(int $bookingId, ?string $code): bool
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            return false;
        }

        $code = trim((string) $code);

        if ($code === '') {
            Booking::update($bookingId, ['promo_code' => null, 'discount_amount' => 0.0]);

            return true;
        }

        $nights = nights_between((string) $booking['check_in'], (string) $booking['check_out']);
        $promo = Promotion::validByCode($code, $nights);

        if (!$promo) {
            return false;
        }

        Booking::update($bookingId, ['promo_code' => $promo['code']]);

        return true;
    }

    /**
     * Computes totals from scratch and persists them on the booking.
     *
     * @return array<string, mixed> the breakdown used for the computation
     */
    public function calculateTotal(int $bookingId): array
    {
        $breakdown = $this->getPriceBreakdown($bookingId);

        Booking::update($bookingId, [
            'total_amount' => $breakdown['total'],
            'discount_amount' => $breakdown['discount'],
            'deposit_amount' => $breakdown['deposit'],
            'balance_amount' => $breakdown['balance'],
        ]);

        return $breakdown;
    }
}