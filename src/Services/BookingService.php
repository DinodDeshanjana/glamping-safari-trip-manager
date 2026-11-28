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
use App\Models\Tent;
use App\Models\TentType;
use App\Models\User;

/**
 * Orchestrates the booking lifecycle: wizard steps, walk-ins, uploads, cancellation.
 */
class BookingService
{
    /** Minutes a wizard reservation is held before it is released. */
    public const PRE_BOOKING_HOLD_MINUTES = 20;

    /** Minutes the customer has to upload the deposit slip after step 5. */
    public const PAYMENT_SLIP_WINDOW_MINUTES = 20;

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
     * Step 1 - creates the pre-booking record with row-level locking and 20-min TTL.
     */
    public function createPreBooking(int $userId, int $tentId, string $checkIn, string $checkOut, int $guests): int
    {
        $db = Database::instance();
        $ownsTransaction = !$db->pdo()->inTransaction();

        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $lockedTent = $db->fetch(
                'SELECT t.id, t.tent_number, t.status, t.tent_type_id, tt.capacity
                 FROM tents t
                 JOIN tent_types tt ON tt.id = t.tent_type_id
                 WHERE t.id = ?
                 FOR UPDATE',
                [$tentId]
            );

            if (!$lockedTent) {
                throw new \DomainException('Selected tent does not exist.');
            }

            if ((string) $lockedTent['status'] === 'maintenance') {
                throw new \DomainException('Selected tent is currently under maintenance and cannot be booked.');
            }

            if ($guests < 1 || $guests > (int) $lockedTent['capacity']) {
                throw new \DomainException('Guest count must be between 1 and ' . $lockedTent['capacity'] . ' for this tent type.');
            }

            if ($checkIn >= $checkOut) {
                throw new \DomainException('Check-out date must be after check-in date.');
            }

            if (!$this->availability->isTentAvailable($tentId, $checkIn, $checkOut)) {
                throw new \DomainException('Sorry, Tent ' . $lockedTent['tent_number'] . ' is no longer available for ' . format_date($checkIn) . ' → ' . format_date($checkOut) . '. It has just been reserved by another customer – please choose another tent or dates.');
            }

            $reference = 'BK' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

            $bookingId = (int) Booking::create([
                'booking_reference' => $reference,
                'user_id' => $userId,
                'tent_id' => $tentId,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'number_of_guests' => $guests,
                'status' => 'pre_booking',
                'expires_at' => date('Y-m-d H:i:s', time() + self::PRE_BOOKING_HOLD_MINUTES * 60),
            ]);

            if ($ownsTransaction) {
                $db->commit();
            }

            NotificationService::notifyUser($userId, 'booking_created', 'Your booking ' . $reference . ' has been created and is pending payment.');
            NotificationService::notifyRole('System Administrator', 'booking_created', 'New booking ' . $reference . ' from ' . ((User::find($userId)['full_name'] ?? 'a customer')) . '.');

            return $bookingId;
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Step 1 - updates an existing pre-booking record with row-level locking and refreshed 20-min TTL.
     */
    public function updatePreBooking(int $bookingId, int $tentId, string $checkIn, string $checkOut, int $guests): void
    {
        $db = Database::instance();
        $ownsTransaction = !$db->pdo()->inTransaction();

        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $lockedTent = $db->fetch(
                'SELECT t.id, t.tent_number, t.status, t.tent_type_id, tt.capacity
                 FROM tents t
                 JOIN tent_types tt ON tt.id = t.tent_type_id
                 WHERE t.id = ?
                 FOR UPDATE',
                [$tentId]
            );

            if (!$lockedTent) {
                throw new \DomainException('Selected tent does not exist.');
            }

            if ((string) $lockedTent['status'] === 'maintenance') {
                throw new \DomainException('Selected tent is currently under maintenance and cannot be booked.');
            }

            if ($guests < 1 || $guests > (int) $lockedTent['capacity']) {
                throw new \DomainException('Guest count must be between 1 and ' . $lockedTent['capacity'] . ' for this tent type.');
            }

            if ($checkIn >= $checkOut) {
                throw new \DomainException('Check-out date must be after check-in date.');
            }

            if (!$this->availability->isTentAvailable($tentId, $checkIn, $checkOut, $bookingId)) {
                throw new \DomainException('Sorry, Tent ' . $lockedTent['tent_number'] . ' is no longer available for ' . format_date($checkIn) . ' → ' . format_date($checkOut) . '. It has just been reserved by another customer – please choose another tent or dates.');
            }

            Booking::update($bookingId, [
                'tent_id' => $tentId,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'number_of_guests' => $guests,
                'expires_at' => date('Y-m-d H:i:s', time() + self::PRE_BOOKING_HOLD_MINUTES * 60),
            ]);

            if ($ownsTransaction) {
                $db->commit();
            }
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Step 2 - adds a safari session within the stay.
     */
    public function addSafari(int $bookingId, int $packageId, string $date, int $guests = 0): void
    {
        $booking = Booking::find($bookingId);

        if (!$booking) {
            throw new \DomainException('Booking not found.');
        }

        if ($date < $booking['check_in'] || $date >= $booking['check_out']) {
            throw new \DomainException('Safari date must be inside your stay.');
        }

        if ($guests < 1) {
            $guests = (int) $booking['number_of_guests'];
        }

        if ($guests > (int) $booking['number_of_guests']) {
            throw new \DomainException('Safari guest count must be between 1 and the number of guests on the booking.');
        }

        $package = SafariPackage::find($packageId);

        if (!$package) {
            throw new \DomainException('Safari package not found.');
        }

        $conflicts = Safari::db()->fetchAll(
            'SELECT s.id, s.safari_package_id, sp.name AS package_name, sp.safari_type, sp.start_time, sp.end_time
             FROM safaris s
             JOIN safari_packages sp ON sp.id = s.safari_package_id
             WHERE s.booking_id = ? AND s.safari_date = ? AND s.status != \'cancelled\'',
            [$bookingId, $date]
        );

        foreach ($conflicts as $c) {
            if ((int) $c['safari_package_id'] === $packageId) {
                throw new \DomainException(
                    'You already have ' . $c['package_name'] . ' booked on ' . format_date($date) . '.'
                );
            }

            if ($package['start_time'] < $c['end_time'] && $package['end_time'] > $c['start_time']) {
                throw new \DomainException(
                    'You already have an overlapping safari (' . $c['package_name'] . ') booked on ' . format_date($date) . '.'
                );
            }
        }

        $fleetSeats = (int) (Safari::db()->fetch('SELECT COALESCE(SUM(capacity), 0) AS seats FROM vehicles')['seats'] ?? 0);

        if ($fleetSeats > 0) {
            $bookedSeats = (int) (Safari::db()->fetch(
                'SELECT COALESCE(SUM(s.guest_count), 0) AS guests
                 FROM safaris s
                 JOIN safari_packages sp ON sp.id = s.safari_package_id
                 WHERE s.safari_date = ? AND s.status != \'cancelled\'
                   AND sp.start_time < ? AND sp.end_time > ?',
                [$date, $package['end_time'], $package['start_time']]
            )['guests'] ?? 0);

            if ($bookedSeats + $guests > $fleetSeats) {
                throw new \DomainException(
                    'The ' . ($package['safari_type'] ?? 'selected') . ' safari on ' . format_date($date)
                    . ' is full (' . $bookedSeats . ' of ' . $fleetSeats . ' seats booked).'
                );
            }
        }

        Safari::create([
            'booking_id' => $bookingId,
            'safari_package_id' => $packageId,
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
     * recomputes totals and moves the booking to payment_pending atomically.
     */
    public function confirmBooking(int $bookingId, ?string $promoCode): void
    {
        $db = Database::instance();
        $ownsTransaction = !$db->pdo()->inTransaction();

        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $booking = $db->fetch(
                'SELECT * FROM bookings WHERE id = ? FOR UPDATE',
                [$bookingId]
            );

            if (!$booking) {
                throw new \DomainException('Booking not found.');
            }

            if ($booking['status'] !== 'pre_booking') {
                if ($booking['status'] === 'cancelled') {
                    throw new \DomainException('This booking has been cancelled. Please start a new booking.');
                }
                if (in_array($booking['status'], ['payment_pending', 'payment_slip_uploaded', 'payment_verified', 'confirmed'], true)) {
                    throw new \DomainException('This booking has already been confirmed.');
                }
                throw new \DomainException('Only pre-bookings can be confirmed.');
            }

            $tentId = (int) $booking['tent_id'];
            $lockedTent = $db->fetch(
                'SELECT id, tent_number, status FROM tents WHERE id = ? FOR UPDATE',
                [$tentId]
            );

            if (!$lockedTent || (string) $lockedTent['status'] === 'maintenance') {
                throw new \DomainException('Selected tent is under maintenance and cannot be confirmed.');
            }

            if (!$this->availability->isTentAvailable($tentId, (string) $booking['check_in'], (string) $booking['check_out'], $bookingId)) {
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

            Booking::update($bookingId, [
                'status' => 'payment_pending',
                'expires_at' => date('Y-m-d H:i:s', time() + self::PAYMENT_SLIP_WINDOW_MINUTES * 60),
            ]);

            if ($ownsTransaction) {
                $db->commit();
            }

            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'booking_confirmed',
                'Your booking ' . $booking['booking_reference'] . ' has been confirmed. Please upload your deposit payment slip.',
                $bookingId
            );

            EmailService::sendBookingSubmitted($bookingId);
            EmailService::sendAdminNewBooking($bookingId);
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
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

        if (!in_array((string) $booking['status'], ['payment_pending', 'payment_slip_uploaded'], true)) {
            throw new \DomainException('This booking is not waiting for a payment slip.');
        }

        // The deposit slip must arrive before the payment deadline. Without
        // this guard an expired hold could still be revived by a late upload.
        if (!empty($booking['expires_at']) && strtotime((string) $booking['expires_at']) < time()) {
            throw new \DomainException('Your reservation hold has expired. Please start a new booking.');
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

        Booking::update($bookingId, [
            'status' => 'payment_slip_uploaded',
            // The customer has met the deadline; the booking is no longer a
            // time-boxed hold. A rejection will start a fresh window.
            'expires_at' => null,
        ]);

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
                'expires_at' => null,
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
                    'Operations Coordinator',
                    'safari_ready',
                    'Walk-in booking ' . $walkInRef . ' confirmed — ' . $walkInSafariCount . ' safari(s) ready for vehicle assignment.',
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

    /**
     * Cancels a booking safely within a database transaction, enforcing policy,
     * updating child safaris, releasing vehicle assignments, and safeguarding tent status.
     *
     * @param int    $bookingId
     * @param string $reason
     * @param bool   $isCustomer True when initiated by customer self-service (enforces policy & deadlines)
     */
    public function cancelBooking(int $bookingId, string $reason = 'Cancelled by customer', bool $isCustomer = true): void
    {
        $db = Database::instance();
        $ownsTransaction = !$db->pdo()->inTransaction();

        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $booking = $db->fetch('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId]);

            if (!$booking) {
                throw new \DomainException('Booking not found.');
            }

            if ($isCustomer) {
                $policy = (new CancellationPolicyService())->canCustomerCancel($booking);
                if (!$policy['allowed']) {
                    throw new \DomainException($policy['reason']);
                }
            } else {
                if (in_array($booking['status'], ['completed', 'cancelled', 'checked_out'], true)) {
                    throw new \DomainException('This booking can no longer be cancelled.');
                }
            }

            // Clean reason string
            $cleanReason = trim($reason);
            if ($cleanReason === '') {
                $cleanReason = $isCustomer ? 'Cancelled by customer' : 'Cancelled by administrator';
            } elseif ($isCustomer && $cleanReason !== 'Cancelled by customer' && strpos($cleanReason, 'Cancelled by customer:') !== 0) {
                $cleanReason = 'Cancelled by customer: ' . $cleanReason;
            }

            // 1. Update booking status and persist cancellation reason
            Booking::update($bookingId, [
                'status' => 'cancelled',
                'cancellation_reason' => $cleanReason,
                'expires_at' => null,
            ]);

            // 2. Cancel active/scheduled safaris for this booking
            $db->execute(
                "UPDATE safaris
                 SET status = 'cancelled'
                 WHERE booking_id = ? AND status IN ('scheduled', 'assigned', 'ready')",
                [$bookingId]
            );

            // 3. Release vehicle assignments for this booking
            $db->execute(
                "UPDATE safari_assignments sa
                 JOIN safaris s ON s.id = sa.safari_id
                 SET sa.status = 'pending', sa.vehicle_id = NULL
                 WHERE s.booking_id = ?",
                [$bookingId]
            );

            // 4. Safely update tent physical status:
            // Only update tent status if it was 'occupied' and no OTHER active in-house booking exists today.
            // NEVER overwrite 'maintenance' to 'available'.
            $tent = $db->fetch('SELECT id, status FROM tents WHERE id = ?', [(int) $booking['tent_id']]);
            if ($tent && (string) $tent['status'] === 'occupied') {
                $otherActive = $db->fetch(
                    "SELECT COUNT(*) AS c FROM bookings
                     WHERE tent_id = ?
                       AND id <> ?
                       AND status IN ('confirmed', 'payment_verified', 'checked_in')
                       AND check_in <= CURDATE() AND check_out > CURDATE()",
                    [(int) $booking['tent_id'], $bookingId]
                );

                if ((int) ($otherActive['c'] ?? 0) === 0) {
                    Tent::update((int) $booking['tent_id'], ['status' => 'available']);
                }
            }

            if ($ownsTransaction) {
                $db->commit();
            }

            // In-app notifications
            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'booking_cancelled',
                'Your booking ' . $booking['booking_reference'] . ' has been cancelled.',
                $bookingId
            );
            NotificationService::notifyRole(
                'System Administrator',
                'booking_cancelled',
                'Booking ' . $booking['booking_reference'] . ' was cancelled. Reason: ' . $cleanReason,
                $bookingId
            );

            if (in_array($booking['status'], ['confirmed', 'payment_verified'], true)) {
                NotificationService::notifyRole(
                    'Operations Coordinator',
                    'safari_cancelled',
                    'Booking ' . $booking['booking_reference'] . ' was cancelled. Associated safari assignments have been released.',
                    $bookingId
                );
            }

            // Email notification
            EmailService::sendBookingCancelled($bookingId, $cleanReason);
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }
}