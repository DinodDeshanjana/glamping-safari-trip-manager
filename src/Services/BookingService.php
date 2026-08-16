<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Customer;
use App\Models\Guest;
use App\Models\MealPlan;
use App\Models\Payment;
use App\Models\PaymentEvidence;
use App\Models\Safari;
use App\Models\Tent;
use App\Models\TentType;
use App\Models\User;

/**
 * Orchestrates the booking lifecycle: wizard steps, walk-ins, uploads, cancellation.
 */
class BookingService
{
    private PricingEngine $pricing;

    private AvailabilityEngine $availability;

    public function __construct(?PricingEngine $pricing = null, ?AvailabilityEngine $availability = null)
    {
        $this->pricing = $pricing ?? new PricingEngine();
        $this->availability = $availability ?? new AvailabilityEngine();
    }

    public function pricing(): PricingEngine
    {
        return $this->pricing;
    }

    /**
     * Step 1 - creates the pre-booking record.
     */
    public function createPreBooking(int $userId, int $tentId, string $checkIn, string $checkOut, int $guests): int
    {
        $tent = Tent::find($tentId);

        if (!$tent) {
            throw new \DomainException('Selected tent does not exist.');
        }

        $type = TentType::find((int) $tent['tent_type_id']);

        if ($guests < 1 || $guests > (int) $type['capacity']) {
            throw new \DomainException('Guest count must be between 1 and ' . $type['capacity'] . ' for this tent type.');
        }

        if ($checkIn >= $checkOut) {
            throw new \DomainException('Check-out date must be after check-in date.');
        }

        $reference = 'BK' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

        return Booking::create([
            'booking_reference' => $reference,
            'user_id' => $userId,
            'tent_id' => $tentId,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'number_of_guests' => $guests,
            'status' => 'pre_booking',
        ]);
    }

    /**
     * Step 2 - adds a safari session within the stay.
     */
    public function addSafari(int $bookingId, int $packageId, int $slotId, string $date, int $guests): void
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        if ($date < $booking['check_in'] || $date >= $booking['check_out']) {
            throw new \DomainException('Safari date must be inside your stay.');
        }

        if ($guests < 1 || $guests > (int) $booking['number_of_guests']) {
            throw new \DomainException('Safari guest count must be between 1 and the number of guests on the booking.');
        }

        Safari::create([
            'booking_id' => $bookingId,
            'safari_package_id' => $packageId,
            'time_slot_id' => $slotId,
            'safari_date' => $date,
            'guest_count' => $guests,
            'status' => 'scheduled',
        ]);
    }

    /**
     * Step 2 - adds a meal plan line item.
     */
    public function addMeal(int $bookingId, int $mealPlanId, ?string $mealDate, int $guests): void
    {
        $plan = MealPlan::find($mealPlanId);

        if (!$plan) {
            throw new \DomainException('Meal plan not found.');
        }

        if ($plan['plan_type'] === 'one_time' && ($mealDate === null || $mealDate === '')) {
            throw new \DomainException('A date is required for one-time meal plans.');
        }

        BookingMeal::create([
            'booking_id' => $bookingId,
            'meal_plan_id' => $mealPlanId,
            'meal_date' => $mealDate === '' ? null : $mealDate,
            'guest_count' => $guests,
        ]);
    }

    /**
     * Step 3 - registers guest details and links them to the booking.
     */
    public function addGuest(int $bookingId, array $data): int
    {
        Database::instance()->beginTransaction();

        try {
            $guestId = Guest::create([
                'full_name' => trim((string) $data['full_name']),
                'document_type' => $data['document_type'] ?? 'Passport',
                'document_number' => trim((string) ($data['document_number'] ?? '')),
                'nationality' => trim((string) ($data['nationality'] ?? '')),
                'date_of_birth' => ($data['date_of_birth'] ?? '') === '' ? null : $data['date_of_birth'],
                'dietary_notes' => trim((string) ($data['dietary_notes'] ?? '')),
            ]);

            BookingGuest::create(['booking_id' => $bookingId, 'guest_id' => $guestId]);

            Database::instance()->commit();

            return $guestId;
        } catch (\Throwable $e) {
            Database::instance()->rollBack();

            throw $e;
        }
    }

    /**
     * Step 4 - final confirmation: re-checks availability, applies promo,
     * recomputes totals and moves the booking to payment_pending.
     */
    public function confirmBooking(int $bookingId, ?string $promoCode): void
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        if (!$this->availability->isTentAvailable((int) $booking['tent_id'], (string) $booking['check_in'], (string) $booking['check_out'], $bookingId)) {
            throw new \DomainException('Sorry, the selected tent is no longer available for these dates.');
        }

        if (trim((string) $promoCode) !== '') {
            if (!$this->pricing->applyPromotion($bookingId, $promoCode)) {
                throw new \DomainException('The promo code is invalid, expired or does not meet the minimum night requirement.');
            }
        } else {
            $this->pricing->applyPromotion($bookingId, null);
        }

        $this->pricing->calculateTotal($bookingId);

        Booking::update($bookingId, ['status' => 'payment_pending']);
    }

    /**
     * Step 5 - validates and stores the payment slip, creates the deposit payment.
     *
     * @return array{payment_id: int, file_path: string}
     */
    public function uploadPaymentSlip(int $bookingId, array $file): array
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \DomainException('Please choose a payment slip to upload.');
        }

        if ((int) $file['size'] > 2 * 1024 * 1024) {
            throw new \DomainException('The payment slip must be smaller than 2MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
        ];

        if (!isset($allowed[$mime])) {
            throw new \DomainException('Only JPG, PNG or PDF files are allowed.');
        }

        $extension = $allowed[$mime];
        $filename = 'slip_' . $booking['booking_reference'] . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $dir = dirname(__DIR__, 2) . '/storage/uploads/payment_slips';

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            throw new \DomainException('Could not store the uploaded file. Please try again.');
        }

        $paymentId = Payment::create([
            'booking_id' => $bookingId,
            'payment_type' => 'deposit',
            'amount' => (float) $booking['deposit_amount'],
            'payment_method' => 'bank_transfer',
            'payment_date' => date('Y-m-d'),
            'status' => 'pending',
        ]);

        PaymentEvidence::create([
            'payment_id' => $paymentId,
            'file_path' => $filename,
            'notes' => 'Deposit slip upload for booking ' . $booking['booking_reference'],
        ]);

        Booking::update($bookingId, ['status' => 'payment_slip_uploaded']);

        return ['payment_id' => (int) $paymentId, 'file_path' => $filename];
    }

    /**
     * Walk-in booking (Front Office): direct cash/card deposit, immediately confirmed.
     *
     * @return array{booking_id: int, reference: string}
     */
    public function walkInBooking(array $data): array
    {
        $db = Database::instance();
        $db->beginTransaction();

        try {
            $user = User::findByEmail((string) $data['customer_email']);

            if (!$user) {
                $userId = User::create([
                    'full_name' => trim((string) $data['customer_name']),
                    'email' => trim((string) $data['customer_email']),
                    'phone' => trim((string) ($data['customer_phone'] ?? '')),
                    'password_hash' => password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT),
                    'role_id' => 1,
                ]);
                Customer::create(['user_id' => $userId, 'nationality' => $data['customer_nationality'] ?? '']);
            } else {
                $userId = (int) $user['id'];
            }

            $bookingId = $this->createPreBooking(
                $userId,
                (int) $data['tent_id'],
                (string) $data['check_in'],
                (string) $data['check_out'],
                (int) $data['number_of_guests']
            );

            if (!empty($data['safari_package_id']) && !empty($data['safari_date']) && !empty($data['time_slot_id'])) {
                $this->addSafari(
                    $bookingId,
                    (int) $data['safari_package_id'],
                    (int) $data['time_slot_id'],
                    (string) $data['safari_date'],
                    (int) $data['number_of_guests']
                );
            }

            if (!empty($data['meal_plan_id'])) {
                $this->addMeal(
                    $bookingId,
                    (int) $data['meal_plan_id'],
                    ($data['meal_date'] ?? '') === '' ? null : (string) $data['meal_date'],
                    (int) $data['number_of_guests']
                );
            }

            $this->pricing->calculateTotal($bookingId);

            $booking = Booking::find($bookingId);
            $method = ($data['payment_method'] ?? 'cash') === 'card' ? 'card' : 'cash';

            Payment::create([
                'booking_id' => $bookingId,
                'payment_type' => 'deposit',
                'amount' => (float) $booking['deposit_amount'],
                'payment_method' => $method,
                'payment_date' => date('Y-m-d'),
                'status' => 'verified',
            ]);

            Booking::update($bookingId, [
                'status' => 'confirmed',
                'total_amount' => $booking['total_amount'],
                'deposit_amount' => $booking['deposit_amount'],
                'balance_amount' => $booking['balance_amount'],
            ]);

            Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);

            $db->commit();

            return ['booking_id' => $bookingId, 'reference' => $booking['booking_reference']];
        } catch (\Throwable $e) {
            $db->rollBack();

            throw $e;
        }
    }

    public function cancelBooking(int $bookingId): void
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        if (in_array($booking['status'], ['completed', 'cancelled', 'checked_out'], true)) {
            throw new \DomainException('This booking can no longer be cancelled.');
        }

        Booking::update($bookingId, ['status' => 'cancelled']);

        $freeing = Booking::db()->fetch(
            'SELECT COUNT(*) AS c FROM bookings
             WHERE tent_id = ? AND status NOT IN (\'cancelled\', \'pre_booking\')',
            [(int) $booking['tent_id']]
        );

        if ((int) ($freeing['c'] ?? 0) === 0) {
            Tent::update((int) $booking['tent_id'], ['status' => 'available']);
        }
    }
}