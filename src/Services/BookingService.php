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
use App\Models\SafariPackage;
use App\Models\SafariTimeSlot;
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

        if ((string) $tent['status'] === 'maintenance') {
            throw new \DomainException('Selected tent is currently under maintenance and cannot be booked.');
        }

        $type = TentType::find((int) $tent['tent_type_id']);

        if ($guests < 1 || $guests > (int) $type['capacity']) {
            throw new \DomainException('Guest count must be between 1 and ' . $type['capacity'] . ' for this tent type.');
        }

        if ($checkIn >= $checkOut) {
            throw new \DomainException('Check-out date must be after check-in date.');
        }

        if (!$this->availability->isTentAvailable($tentId, $checkIn, $checkOut)) {
            throw new \DomainException('Sorry, Tent ' . $tent['tent_number'] . ' is no longer available for ' . format_date($checkIn) . ' → ' . format_date($checkOut) . '. It is already reserved for those dates – please choose another tent or dates.');
        }

        $reference = 'BK' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

        $bookingId = Booking::create([
            'booking_reference' => $reference,
            'user_id' => $userId,
            'tent_id' => $tentId,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'number_of_guests' => $guests,
            'status' => 'pre_booking',
        ]);

        NotificationService::notifyUser($userId, 'booking_created', 'Your booking ' . $reference . ' has been created and is pending payment.');
        NotificationService::notifyRole('System Administrator', 'booking_created', 'New booking ' . $reference . ' from ' . ((User::find($userId)['full_name'] ?? 'a customer')) . '.');

        return $bookingId;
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

        $package = SafariPackage::find($packageId);

        if (!$package) {
            throw new \DomainException('Safari package not found.');
        }

        $fixedSlotId = (int) ($package['time_slot_id'] ?? 0);

        if ($fixedSlotId > 0) {
            $slotId = $fixedSlotId;
        } elseif ($slotId < 1 || !SafariTimeSlot::find($slotId)) {
            throw new \DomainException('Please select a valid time slot.');
        }

        $conflicts = Safari::db()->fetchAll(
            'SELECT s.id, s.safari_package_id, s.time_slot_id, sp.name AS package_name, st.slot_name
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             JOIN safari_time_slots st ON st.id = s.time_slot_id
             WHERE s.booking_id = ? AND s.safari_date = ? AND s.status != \'cancelled\'',
            [$bookingId, $date]
        );

        foreach ($conflicts as $c) {
            if ((int) $c['safari_package_id'] === $packageId) {
                throw new \DomainException(
                    'You already have ' . $c['package_name'] . ' booked on ' . format_date($date) . '.'
                );
            }

            if ((int) $c['time_slot_id'] === $slotId) {
                throw new \DomainException(
                    'You already have a safari in the ' . $c['slot_name'] . ' slot on ' . format_date($date)
                    . ' - one safari per time slot per day.'
                );
            }
        }

        $fleetSeats = (int) (Safari::db()->fetch('SELECT COALESCE(SUM(capacity), 0) AS seats FROM vehicles')['seats'] ?? 0);

        if ($fleetSeats > 0) {
            $bookedSeats = (int) (Safari::db()->fetch(
                'SELECT COALESCE(SUM(guest_count), 0) AS guests
                 FROM safaris
                 WHERE safari_date = ? AND time_slot_id = ? AND status != \'cancelled\'',
                [$date, $slotId]
            )['guests'] ?? 0);

            if ($bookedSeats + $guests > $fleetSeats) {
                $slot = SafariTimeSlot::find($slotId);
                throw new \DomainException(
                    'The ' . ($slot['slot_name'] ?? 'selected') . ' slot on ' . format_date($date)
                    . ' is full (' . $bookedSeats . ' of ' . $fleetSeats . ' seats booked).'
                );
            }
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
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        $plan = MealPlan::find($mealPlanId);

        if (!$plan) {
            throw new \DomainException('Meal plan not found.');
        }

        if ($plan['plan_type'] === 'one_time' && ($mealDate === null || $mealDate === '')) {
            throw new \DomainException('A date is required for one-time meal plans.');
        }

        if ($guests < 1 || $guests > (int) $booking['number_of_guests']) {
            throw new \DomainException('Meal guest count must be between 1 and the number of guests on the booking.');
        }

        $existing = BookingMeal::db()->fetchAll(
            'SELECT bm.meal_plan_id, bm.meal_date, mp.name AS plan_name
             FROM booking_meals bm
             JOIN meal_plans mp ON mp.id = bm.meal_plan_id
             WHERE bm.booking_id = ?',
            [$bookingId]
        );

        foreach ($existing as $e) {
            if ((int) $e['meal_plan_id'] !== $mealPlanId) {
                continue;
            }

            if ($plan['plan_type'] === 'recurring') {
                throw new \DomainException(
                    'You already have ' . $e['plan_name'] . ' - it applies to every night of your stay.'
                );
            }

            if ($mealDate !== null && $mealDate !== '' && (string) $e['meal_date'] === $mealDate) {
                throw new \DomainException(
                    'You already have ' . $e['plan_name'] . ' booked on ' . format_date($mealDate) . '.'
                );
            }
        }

        if ($plan['plan_type'] === 'one_time') {
            if ($mealDate < $booking['check_in'] || $mealDate >= $booking['check_out']) {
                throw new \DomainException('Meal date must be inside your stay.');
            }
        } else {
            $mealDate = null;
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

        NotificationService::notifyUser(
            (int) $booking['user_id'],
            'booking_confirmed',
            'Your booking ' . $booking['booking_reference'] . ' has been confirmed. Please upload your deposit payment slip.',
            $bookingId
        );

        EmailService::sendBookingSubmitted($bookingId);
        EmailService::sendAdminNewBooking($bookingId);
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

        NotificationService::notifyRole('Finance Officer', 'payment_uploaded', 'New payment slip uploaded for booking ' . $booking['booking_reference'] . '.', $bookingId);
        NotificationService::notifyUser((int) $booking['user_id'], 'payment_uploaded', 'Your payment slip has been uploaded and is awaiting verification.', $bookingId);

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
            $tentId = (int) ($data['tent_id'] ?? 0);
            $checkIn = (string) ($data['check_in'] ?? '');
            $checkOut = (string) ($data['check_out'] ?? '');

            if ($tentId < 1 || $checkIn === '' || $checkOut === '' || $checkIn >= $checkOut) {
                throw new \DomainException('Please choose your dates and click "Show Available Tents" first.');
            }

            if (!$this->availability->isTentAvailable($tentId, $checkIn, $checkOut)) {
                throw new \DomainException('Sorry, that tent is no longer available for these dates.');
            }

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

            if (!empty($data['safari_package_id']) && !empty($data['safari_date'])) {
                $this->addSafari(
                    $bookingId,
                    (int) $data['safari_package_id'],
                    (int) $data['time_slot_id'],
                    (string) $data['safari_date'],
                    (int) ($data['safari_guests'] ?? $data['number_of_guests'])
                );
            }

            if (!empty($data['meal_plan_id'])) {
                $this->addMeal(
                    $bookingId,
                    (int) $data['meal_plan_id'],
                    ($data['meal_date'] ?? '') === '' ? null : (string) $data['meal_date'],
                    (int) ($data['meal_guests'] ?? $data['number_of_guests'])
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

            $walkInSafariCount = count(Safari::allForBooking($bookingId));
            $walkInRef = $booking['booking_reference'];

            $db->commit();

            if ($walkInSafariCount > 0) {
                NotificationService::notifyRole(
                    'Safari Manager',
                    'safari_ready',
                    'Walk-in booking ' . $walkInRef . ' confirmed — ' . $walkInSafariCount . ' safari(s) ready for guide & vehicle assignment.',
                    $bookingId
                );
            }

            EmailService::sendBookingConfirmed($bookingId);

            return ['booking_id' => $bookingId, 'reference' => $booking['booking_reference']];
        } catch (\Throwable $e) {
            $db->rollBack();

            throw $e;
        }
    }

    public function cancelBooking(int $bookingId, string $reason = 'Cancelled by customer'): void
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

        EmailService::sendBookingCancelled($bookingId, $reason);
    }
}