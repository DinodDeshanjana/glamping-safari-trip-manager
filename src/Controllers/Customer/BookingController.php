<?php

declare(strict_types=1);

namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\MealPlan;
use App\Models\Payment;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\SafariTimeSlot;
use App\Models\Tent;
use App\Models\TentType;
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
        $bookings = Booking::forUser((int) auth_id());

        $this->view('customer/dashboard', [
            'pageTitle' => 'My Bookings',
            'bookings' => $bookings,
        ]);
    }

    public function details(int $id): void
    {
        $booking = $this->ownBooking($id);

        $this->view('customer/booking_details', [
            'pageTitle' => 'Booking ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => Safari::allForBooking($id),
            'meals' => BookingMeal::allForBooking($id),
            'guests' => BookingGuest::allForBooking($id),
            'payments' => Payment::allForBooking($id),
            'invoice' => Invoice::forBooking($id),
        ]);
    }

    public function cancel(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->ownBooking($id);

        try {
            $this->bookingService->cancelBooking($id);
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
            $types = $engine->getAvailableTentTypes($checkIn, $checkOut, null, $bookingId);
            if ($selectedType > 0) {
                $tentsOfType = $engine->getAvailableTentsOfType($selectedType, $checkIn, $checkOut, $bookingId);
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

        try {
            $tent = Tent::find($tentId);

            if (!$tent) {
                throw new \DomainException('Please select a tent.');
            }

            $existing = $this->sessionBookingId() ? Booking::find($this->sessionBookingId()) : null;

            if ($existing && $existing['status'] !== 'cancelled') {
                Booking::update((int) $existing['id'], [
                    'tent_id' => $tentId,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'number_of_guests' => $guests,
                ]);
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
            'slots' => SafariTimeSlot::allWithRange(),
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
                        (int) ($_POST['time_slot_id'] ?? 0),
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
            set_flash('success', 'Booking confirmed. Please upload your deposit payment slip.');
            $this->redirect('/booking/step6');
        } catch (\DomainException $e) {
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

        if (!in_array($booking['status'], ['payment_pending', 'payment_slip_uploaded', 'payment_verified'], true)) {
            set_flash('error', 'This booking is not waiting for a payment slip.');
            $this->redirect('/booking/step5');
        }

        $this->view('customer/booking_step6', [
            'pageTitle' => 'Booking - Step 6 of 7',
            'booking' => $booking,
            'payments' => Payment::allForBooking((int) $booking['id']),
        ]);
    }

    public function postStep6(): void
    {
        $this->requireCsrf();
        $booking = $this->sessionBooking();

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
}