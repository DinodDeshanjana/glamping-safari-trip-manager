<?php

declare(strict_types=1);

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Customer;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\MealPlan;
use App\Models\Payment;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\Tent;
use App\Models\TentType;
use App\Models\User;
use App\Services\AvailabilityEngine;
use App\Services\BookingService;
use App\Services\PricingEngine;

class BookingController extends Controller
{
    private BookingService $bookingService;

    private PricingEngine $pricing;

    public function __construct()
    {
        $this->bookingService = new BookingService();
        $this->pricing = $this->bookingService->pricing();
    }

    /* -----------------------------------------------------------------
     | Dashboard
     | ----------------------------------------------------------------- */

    public function dashboard(): void
    {
        $userId = (int) auth_id();
        $filter = (string) ($_GET['filter'] ?? 'all');
        if (!in_array($filter, ['all', 'upcoming', 'past', 'cancelled'], true)) {
            $filter = 'all';
        }

        $perPage = 10;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $total = Booking::countForUser($userId, $filter);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $bookings = Booking::forUser($userId, $perPage, $offset, $filter);
        $summary = Booking::userSummaryStats($userId);
        $monthlyActivity = Booking::userMonthlyActivity($userId, 6);

        // Loyalty Tier Calculation
        $completedStays = $summary['pastCount'];
        if ($completedStays >= 5) {
            $loyaltyTier = 'Gold Wilderness Patron';
            $loyaltyProgress = 100;
            $nextTierLabel = 'Max Tier Achieved';
            $staysNeeded = 0;
        } elseif ($completedStays >= 2) {
            $loyaltyTier = 'Silver Trailblazer';
            $loyaltyProgress = (int) round(($completedStays / 5) * 100);
            $nextTierLabel = 'Gold Patron';
            $staysNeeded = 5 - $completedStays;
        } else {
            $loyaltyTier = 'Bronze Safari Explorer';
            $loyaltyProgress = (int) round(($completedStays / 2) * 100);
            $nextTierLabel = 'Silver Trailblazer';
            $staysNeeded = max(0, 2 - $completedStays);
        }

        $this->view('customer/dashboard', [
            'pageTitle' => 'My Bookings',
            'bookings' => $bookings,
            'filter' => $filter,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'summary' => $summary,
            'monthlyActivity' => $monthlyActivity,
            'loyalty' => [
                'tier' => $loyaltyTier,
                'progress' => $loyaltyProgress,
                'nextTier' => $nextTierLabel,
                'staysNeeded' => $staysNeeded,
                'completed' => $completedStays,
            ],
        ]);
    }

    public function details(int $id): void
    {
        $booking = $this->viewableBooking($id);
        $payments = Payment::allForBooking($id);

        $this->view('customer/booking_details', [
            'pageTitle' => 'Booking ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => Safari::allForBooking($id),
            'meals' => BookingMeal::allForBooking($id),
            'guests' => BookingGuest::allForBooking($id),
            'payments' => $payments,
            'invoice' => Invoice::forBooking($id),
            'canUploadSlip' => !$this->isStaffViewer() && $this->needsSlipUpload($booking, $payments),
            'slipAwaitingVerification' => !$this->isStaffViewer() && $this->slipAwaitingVerification($booking, $payments),
            'isStaffViewer' => $this->isStaffViewer(),
        ]);
    }

    public function uploadSlip(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->ownBooking($id);
        $payments = Payment::allForBooking($id);

        if (!$this->needsSlipUpload($booking, $payments)) {
            set_flash('error', 'This booking is not waiting for a payment slip.');
            $this->redirect('/booking/' . $id);
        }

        try {
            $this->bookingService->uploadPaymentSlip($id, $_FILES['payment_slip'] ?? []);
            set_flash('success', 'Payment slip uploaded. Our Finance team will verify it shortly.');
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect('/booking/' . $id);
    }

    public function invoice(int $id): void
    {
        $invoice = Invoice::find($id);

        if (!$invoice) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            return;
        }

        $booking = Booking::withDetails((int) $invoice['booking_id']);

        if (!$booking) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            return;
        }

        $isStaff = in_array(auth_role(), ['Front Office Officer', 'Finance Officer', 'System Administrator'], true);

        if (!$isStaff && (int) $booking['user_id'] !== (int) auth_id()) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            return;
        }

        $this->view('customer/invoice', [
            'pageTitle' => 'Invoice ' . $invoice['invoice_number'],
            'booking' => $booking,
            'invoice' => $invoice,
        ]);
    }

    public function profile(): void
    {
        $this->view('customer/profile', [
            'pageTitle' => 'My Profile',
            'user' => auth_user(),
            'customer' => Customer::findByUserId((int) auth_id()) ?? [],
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireCsrf();

        $userId = (int) auth_id();
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $nationality = trim((string) ($_POST['nationality'] ?? ''));
        $passport = trim((string) ($_POST['passport_number'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['new_password_confirmation'] ?? '');

        $errors = [];

        if (mb_strlen($name) < 3) {
            $errors[] = 'Full name must be at least 3 characters.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email address is required.';
        } else {
            $taken = User::findByEmail($email);
            if ($taken && (int) $taken['id'] !== $userId) {
                $errors[] = 'An account with this email already exists.';
            }
        }

        if ($currentPassword !== '' || $newPassword !== '' || $confirmPassword !== '') {
            $current = auth_user();
            if (!password_verify($currentPassword, (string) ($current['password_hash'] ?? ''))) {
                $errors[] = 'Your current password is incorrect.';
            }
            if (mb_strlen($newPassword) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }
            if ($newPassword !== $confirmPassword) {
                $errors[] = 'New password confirmation does not match.';
            }
        }

        if ($errors !== []) {
            set_old([
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'nationality' => $nationality,
                'passport_number' => $passport,
                'address' => $address,
            ]);
            foreach ($errors as $error) {
                set_flash('error', $error);
            }
            $this->redirect('/profile');
        }

        $userData = [
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone === '' ? null : $phone,
        ];
        if ($newPassword !== '') {
            $userData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        User::update($userId, $userData);
        $_SESSION['full_name'] = $name;

        $customerData = [
            'nationality' => $nationality === '' ? null : $nationality,
            'passport_number' => $passport === '' ? null : $passport,
            'address' => $address === '' ? null : $address,
        ];
        $customer = Customer::findByUserId($userId);

        if ($customer) {
            Customer::update((int) $customer['id'], $customerData);
        } else {
            Customer::create(['user_id' => $userId] + $customerData);
        }

        set_flash('success', 'Your profile has been updated.');
        $this->redirect('/profile');
    }

    public function cancel(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->ownBooking($id);
        $reason = trim((string) ($_POST['cancellation_reason'] ?? ''));

        try {
            $this->bookingService->cancelBooking($id, $reason !== '' ? $reason : 'Cancelled by customer', true);
            set_flash('success', 'Booking ' . $booking['booking_reference'] . ' has been cancelled.');

            if ($this->sessionBookingId() === $id) {
                unset($_SESSION['booking_id']);
            }
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect('/dashboard');
    }

    /* -----------------------------------------------------------------
     | Step 1 - tent selection
     | ----------------------------------------------------------------- */

    public function step1(): void
    {
        $bookingId = $this->sessionBookingId();
        $current = $bookingId ? Booking::find($bookingId) : null;

        $checkIn = (string) ($_GET['check_in'] ?? ($current['check_in'] ?? ''));
        $checkOut = (string) ($_GET['check_out'] ?? ($current['check_out'] ?? ''));
        $guests = (int) ($_GET['guests'] ?? ($current['number_of_guests'] ?? 1));
        $selectedType = (int) ($_GET['tent_type'] ?? ($current ? (int) Tent::find((int) $current['tent_id'])['tent_type_id'] : 0));

        $engine = new AvailabilityEngine();
        $types = [];
        $tentsOfType = [];

        if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut) {
            // True availability for the date range – do NOT exclude current booking.
            // Excluding the draft booking would make a fully-booked tent type (e.g. Deluxe
            // with 2 physical tents both booked for 2026-08-22→24) falsely appear with
            // `available_tents = 1` (own tent), which is the bug reported.
            $types = $engine->getAvailableTentTypes($checkIn, $checkOut, $guests > 0 ? $guests : null, null);

            if ($selectedType > 0) {
                // Keep own tent selectable when editing the same booking.
                $tentsOfType = $engine->getAvailableTentsOfType($selectedType, $checkIn, $checkOut, $bookingId);

                // If the user's current selection's tent-type is fully booked, it will be
                // absent from $types (correct for a *new* search), but we must still
                // show it as "Selected Suite" when editing. Inject it with its real rate.
                $typeIds = array_column($types, 'id');
                if (!in_array($selectedType, $typeIds, true)) {
                    $currentTent = $current ? Tent::find((int) $current['tent_id']) : null;
                    $currentTypeId = $currentTent ? (int) $currentTent['tent_type_id'] : 0;
                    if ($currentTypeId === $selectedType && $engine->isTentAvailable((int) $current['tent_id'], $checkIn, $checkOut, $bookingId)) {
                        $type = TentType::find($selectedType);
                        if ($type && ($guests === 0 || (int) $type['capacity'] >= $guests)) {
                            $rates = (new PricingEngine())->nightlyRates($selectedType, $checkIn, $checkOut);
                            $type['available_tents'] = 1;
                            $type['min_nightly_rate'] = $rates === [] ? (float) $type['base_price_per_night'] : min($rates);
                            $types[] = $type;
                            usort($types, fn (array $a, array $b) => $a['min_nightly_rate'] <=> $b['min_nightly_rate']);
                        }
                    }
                }
            }
        }

        $this->view('customer/booking_step1', [
            'pageTitle' => 'Booking - Step 1 of 6',
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'types' => $types,
            'selectedType' => $selectedType,
            'tentsOfType' => $tentsOfType,
            'currentBooking' => $current,
        ]);
    }

    public function postStep1(): void
    {
        $this->requireCsrf();

        $checkIn = (string) ($_POST['check_in'] ?? '');
        $checkOut = (string) ($_POST['check_out'] ?? '');
        $guests = (int) ($_POST['guests'] ?? 1);
        $tentId = (int) ($_POST['tent_id'] ?? 0);
        $tentTypeId = (int) ($_POST['tent_type'] ?? 0);

        try {
            $existing = $this->sessionBookingId() ? Booking::find($this->sessionBookingId()) : null;
            $excludeId = $existing ? (int) $existing['id'] : null;
            $engine = new AvailabilityEngine();

            // Auto-assign: customer no longer must pick a physical tent_number.
            // If the form only sent tent_type (selected suite card) the backend
            // allocates the best available physical tent for that type/dates.
            if ($tentId < 1 && $tentTypeId > 0) {
                $available = $engine->getAvailableTentsOfType($tentTypeId, $checkIn, $checkOut, $excludeId);
                if ($available === []) {
                    $typeName = TentType::find($tentTypeId)['name'] ?? 'Selected suite';
                    throw new \DomainException('Sorry, ' . $typeName . ' is fully booked for ' . format_date($checkIn) . ' → ' . format_date($checkOut) . '. Please choose another suite or dates.');
                }
                $tentId = (int) $available[0]['id'];
            }

            $tent = Tent::find($tentId);

            if (!$tent) {
                throw new \DomainException('Please select a tent suite first.');
            }

            // Re-validate tent availability for the selected dates (prevents double-booking via
            // concurrent requests, stale availability lists, or manual POST tampering)
            if (!$engine->isTentAvailable($tentId, $checkIn, $checkOut, $excludeId)) {
                throw new \DomainException('Sorry, Tent ' . $tent['tent_number'] . ' is no longer available for ' . format_date($checkIn) . ' → ' . format_date($checkOut) . '. Please choose another tent or dates. Availability is also reflected on the Front Office Tent PMS board.');
            }

            if ($existing && $existing['status'] === 'pre_booking') {
                $this->bookingService->updatePreBooking((int) $existing['id'], $tentId, $checkIn, $checkOut, $guests);
                $bookingId = (int) $existing['id'];
            } else {
                if ($existing) {
                    unset($_SESSION['booking_id']);
                }
                $bookingId = $this->bookingService->createPreBooking((int) auth_id(), $tentId, $checkIn, $checkOut, $guests);
            }

            $_SESSION['booking_id'] = $bookingId;

            $this->redirect('/booking/step2');
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
            $this->back('/booking/step1');
        }
    }

    /* -----------------------------------------------------------------
     | Step 2 - safari tours
     | ----------------------------------------------------------------- */

    public function step2(): void
    {
        $booking = $this->sessionBooking();

        $this->view('customer/booking_step2', [
            'pageTitle' => 'Booking - Step 2 of 7',
            'booking' => $booking,
            'safaris' => Safari::allForBooking((int) $booking['id']),
            'packages' => SafariPackage::allWithSlot('name ASC'),
        ]);
    }

    public function postStep2(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();
        $action = (string) ($_POST['action'] ?? '');

        try {
            switch ($action) {
                case 'add_safari':
                    $this->bookingService->addSafari(
                        (int) $booking['id'],
                        (int) ($_POST['safari_package_id'] ?? 0),
                        (string) ($_POST['safari_date'] ?? ''),
                        (int) ($_POST['safari_guests'] ?? 0)
                    );
                    set_flash('success', 'Safari added.');
                    break;

                case 'remove_safari':
                    $id = (int) ($_POST['safari_id'] ?? 0);
                    $safari = Safari::find($id);
                    if ($safari && (int) $safari['booking_id'] === (int) $booking['id']) {
                        Safari::delete($id);
                        set_flash('success', 'Safari removed.');
                    }
                    break;

                default:
                    throw new \DomainException('Unknown action.');
            }
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect('/booking/step2');
    }

    /* -----------------------------------------------------------------
     | Step 3 - meal plans
     | ----------------------------------------------------------------- */

    public function step3(): void
    {
        $booking = $this->sessionBooking();

        $this->view('customer/booking_step3', [
            'pageTitle' => 'Booking - Step 3 of 7',
            'booking' => $booking,
            'meals' => BookingMeal::allForBooking((int) $booking['id']),
            'mealPlans' => MealPlan::allWithMealTime('name ASC'),
        ]);
    }

    public function postStep3(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();
        $action = (string) ($_POST['action'] ?? '');

        try {
            switch ($action) {
                case 'add_meal':
                    $this->bookingService->addMeal(
                        (int) $booking['id'],
                        (int) ($_POST['meal_plan_id'] ?? 0),
                        (string) ($_POST['meal_date'] ?? ''),
                        (int) ($_POST['meal_guests'] ?? 0)
                    );
                    set_flash('success', 'Meal plan added.');
                    break;

                case 'remove_meal':
                    $id = (int) ($_POST['meal_id'] ?? 0);
                    $meal = BookingMeal::find($id);
                    if ($meal && (int) $meal['booking_id'] === (int) $booking['id']) {
                        BookingMeal::delete($id);
                        set_flash('success', 'Meal plan removed.');
                    }
                    break;

                default:
                    throw new \DomainException('Unknown action.');
            }
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect('/booking/step3');
    }

    /* -----------------------------------------------------------------
     | Step 4 - guest details
     | ----------------------------------------------------------------- */

    public function step4(): void
    {
        $booking = $this->sessionBooking();
        $existing = BookingGuest::allForBooking((int) $booking['id']);

        $this->view('customer/booking_step4', [
            'pageTitle' => 'Booking - Step 4 of 7',
            'booking' => $booking,
            'existingGuests' => $existing,
        ]);
    }

    public function postStep4(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();

        $guests = (int) $booking['number_of_guests'];
        $existing = BookingGuest::allForBooking((int) $booking['id']);

        $valid = true;
        for ($i = 0; $i < $guests; $i++) {
            $name = trim((string) ($_POST['guest_name_' . $i] ?? ''));
            if ($name === '') {
                $valid = false;
                break;
            }
        }

        if (!$valid) {
            set_flash('error', 'Please provide a full name for every guest.');
            $this->redirect('/booking/step4');
        }

        for ($i = 0; $i < $guests; $i++) {
            $data = [
                'full_name' => trim((string) ($_POST['guest_name_' . $i] ?? '')),
                'document_type' => (string) ($_POST['guest_document_type_' . $i] ?? 'Passport'),
                'document_number' => trim((string) ($_POST['guest_document_number_' . $i] ?? '')),
                'nationality' => trim((string) ($_POST['guest_nationality_' . $i] ?? '')),
                'date_of_birth' => (string) ($_POST['guest_dob_' . $i] ?? ''),
                'dietary_notes' => trim((string) ($_POST['guest_dietary_' . $i] ?? '')),
            ];

            if (isset($existing[$i])) {
                Guest::update((int) $existing[$i]['id'], $data);
            } else {
                $this->bookingService->addGuest((int) $booking['id'], $data);
            }
        }

        set_flash('success', 'Guest details saved.');
        $this->redirect('/booking/step5');
    }

    /* -----------------------------------------------------------------
     | Step 5 - review & confirm
     | ----------------------------------------------------------------- */

    public function step5(): void
    {
        $booking = $this->sessionBooking();
        $breakdown = $this->pricing->getPriceBreakdown((int) $booking['id']);

        $this->view('customer/booking_step5', [
            'pageTitle' => 'Booking - Step 5 of 7',
            'booking' => $booking,
            'breakdown' => $breakdown,
        ]);
    }

    public function postStep5(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();
        $action = (string) ($_POST['action'] ?? 'confirm');
        $promo = (string) ($_POST['promo_code'] ?? '');

        try {
            if ($action === 'apply_promo') {
                if (!$this->pricing->applyPromotion((int) $booking['id'], $promo)) {
                    throw new \DomainException('The promo code is invalid, expired or does not meet the minimum night requirement.');
                }
                set_flash('success', 'Promo code applied to your booking.');
                $this->redirect('/booking/step5');
            }

            $this->bookingService->confirmBooking((int) $booking['id'], $promo);
            set_flash('success', 'Booking confirmed. Please upload your deposit payment slip within ' . BookingService::PAYMENT_SLIP_WINDOW_MINUTES . ' minutes to keep your reservation.');
            $this->redirect('/booking/step6');
        } catch (\DomainException $e) {
            // Already past pre_booking (double-clicked the button, hit Back, or a
            // previous attempt confirmed the booking before it failed later):
            // continue to the payment step instead of bouncing back to step 5.
            $current = Booking::find((int) $booking['id']);
            if ($current && in_array((string) $current['status'], ['payment_pending', 'payment_slip_uploaded', 'payment_verified'], true)) {
                set_flash('success', 'Your booking is already confirmed. Please upload your deposit payment slip.');
                $this->redirect('/booking/step6');
            }

            set_flash('error', $e->getMessage());
            $this->redirect('/booking/step5');
        }
    }

    /* -----------------------------------------------------------------
     | Step 6 - payment slip upload
     | ----------------------------------------------------------------- */

    public function step6(): void
    {
        $booking = $this->sessionBooking();
        $payments = Payment::allForBooking((int) $booking['id']);

        if (!in_array($booking['status'], ['payment_pending', 'payment_slip_uploaded', 'payment_verified'], true)) {
            set_flash('error', 'This booking is not waiting for a payment slip.');
            $this->redirect('/booking/step5');
        }

        $this->view('customer/booking_step6', [
            'pageTitle' => 'Booking - Step 6 of 7',
            'booking' => $booking,
            'payments' => $payments,
            'canUploadSlip' => $this->needsSlipUpload($booking, $payments),
            'slipAwaitingVerification' => $this->slipAwaitingVerification($booking, $payments),
        ]);
    }

    public function postStep6(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();
        $payments = Payment::allForBooking((int) $booking['id']);

        if ($this->slipAwaitingVerification($booking, $payments)) {
            set_flash('error', 'Your payment slip is already awaiting verification by our Finance team.');
            $this->redirect('/booking/step6');
        }

        if (!$this->needsSlipUpload($booking, $payments)) {
            set_flash('error', 'This booking is not waiting for a payment slip.');
            $this->redirect('/booking/step6');
        }

        try {
            $this->bookingService->uploadPaymentSlip((int) $booking['id'], $_FILES['payment_slip'] ?? []);
            set_flash('success', 'Payment slip uploaded. Our Finance team will verify it shortly.');
            $this->redirect('/booking/step7/' . $booking['booking_reference']);
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
            $this->redirect('/booking/step6');
        }
    }

    /* -----------------------------------------------------------------
     | Step 7 - confirmation
     | ----------------------------------------------------------------- */

    public function step7(string $reference): void
    {
        $booking = Booking::withDetails(Booking::firstWhere('booking_reference', $reference)['id'] ?? 0);

        if (!$booking || (int) $booking['user_id'] !== (int) auth_id()) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            return;
        }

        unset($_SESSION['booking_id']);

        $this->view('customer/booking_step7', [
            'pageTitle' => 'Booking Confirmed',
            'booking' => $booking,
        ]);
    }

    /* -----------------------------------------------------------------
     | Helpers
     | ----------------------------------------------------------------- */

    private function sessionBookingId(): ?int
    {
        return isset($_SESSION['booking_id']) ? (int) $_SESSION['booking_id'] : null;
    }

    private function sessionBooking(): array
    {
        $id = $this->sessionBookingId();

        if ($id === null) {
            set_flash('error', 'Please start a new booking.');
            $this->redirect('/booking/step1');
        }

        $booking = Booking::find($id);

        if (!$booking || (int) $booking['user_id'] !== (int) auth_id()) {
            unset($_SESSION['booking_id']);
            set_flash('error', 'Please start a new booking.');
            $this->redirect('/booking/step1');
        }

        return $booking;
    }

    private function ownBooking(int $id): array
    {
        $booking = Booking::withDetails($id);

        if (!$booking || (int) $booking['user_id'] !== (int) auth_id()) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            exit;
        }

        return $booking;
    }

    /**
     * Booking visible to the owner, or to any staff/admin role (read-only view).
     * Mutating actions still go through ownBooking().
     */
    private function viewableBooking(int $id): array
    {
        $booking = Booking::withDetails($id);

        if (!$booking || (!$this->isStaffViewer() && (int) $booking['user_id'] !== (int) auth_id())) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Not Found']);
            exit;
        }

        return $booking;
    }

    private function isStaffViewer(): bool
    {
        return in_array(auth_role(), ['Front Office Officer', 'Operations Coordinator', 'Finance Officer', 'System Administrator'], true);
    }

    /**
     * True when the customer may upload (or re-upload) a deposit slip:
     * - payment_pending: no payment yet, or a rejected payment (re-upload after rejection)
     * - payment_slip_uploaded: only a rejected payment, with no payment currently pending
     */
    private function needsSlipUpload(array $booking, array $payments): bool
    {
        if (!in_array($booking['status'], ['payment_pending', 'payment_slip_uploaded'], true)) {
            return false;
        }

        $hasPending = false;
        $hasRejected = false;

        foreach ($payments as $payment) {
            if ($payment['status'] === 'pending') {
                $hasPending = true;
            } elseif ($payment['status'] === 'rejected') {
                $hasRejected = true;
            }
        }

        if ($booking['status'] === 'payment_pending') {
            return !$hasPending || $hasRejected;
        }

        return $hasRejected && !$hasPending;
    }

    /**
     * True when a payment slip is currently pending verification,
     * so the upload form must be hidden behind a notice.
     */
    private function slipAwaitingVerification(array $booking, array $payments): bool
    {
        if (!in_array($booking['status'], ['payment_pending', 'payment_slip_uploaded'], true)) {
            return false;
        }

        foreach ($payments as $payment) {
            if ($payment['status'] === 'pending') {
                return true;
            }
        }

        return false;
    }
}