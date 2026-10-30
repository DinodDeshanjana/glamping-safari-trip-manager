<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Safari;
use App\Models\SystemSetting;
use App\Models\Tent;
use App\Models\TentType;
use App\Models\User;
use App\Services\EmailService;
use App\Services\NotificationService;

class AdminController extends Controller
{
    private const BOOKING_STATUSES = [
        'pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified',
        'confirmed', 'checked_in', 'checked_out', 'completed', 'cancelled',
    ];

    public function dashboard(): void
    {
        $stats = Booking::db()->fetch(
            'SELECT
                 COUNT(*) AS total_bookings,
                 COALESCE(SUM(CASE WHEN b.status = \'confirmed\' THEN 1 ELSE 0 END), 0) AS confirmed,
                 COALESCE(SUM(CASE WHEN b.status = \'payment_pending\' THEN 1 ELSE 0 END), 0) AS payment_pending,
                 COALESCE(SUM(CASE WHEN b.status = \'payment_slip_uploaded\' THEN 1 ELSE 0 END), 0) AS slips_uploaded,
                 COALESCE(SUM(CASE WHEN b.status IN (\'confirmed\',\'checked_in\',\'checked_out\',\'completed\',\'payment_verified\') THEN b.total_amount ELSE 0 END), 0) AS revenue
             FROM bookings b'
        );

        $physicalTents = Tent::allWithTypeAndActiveBooking();
        $totalTents = count($physicalTents);
        if ($totalTents === 0) {
            $totalTents = Tent::count();
        }

        $liveOccupiedCount = 0;
        $upcomingReservedCount = 0;
        $maintenanceCount = 0;
        $vacantAvailableCount = 0;

        foreach ($physicalTents as $t) {
            $isOccupied = !empty($t['active_booking_id']) || ($t['status'] ?? '') === 'occupied';
            $isReserved = !$isOccupied && !empty($t['next_booking_id']);
            $isMaintenance = ($t['status'] ?? '') === 'maintenance';
            if ($isOccupied) {
                $liveOccupiedCount++;
            } elseif ($isMaintenance) {
                $maintenanceCount++;
            } elseif ($isReserved) {
                $upcomingReservedCount++;
            } else {
                $vacantAvailableCount++;
            }
        }

        $occupancyRate = $totalTents > 0 ? round(($liveOccupiedCount / $totalTents) * 100, 1) : 0.0;
        $tentStatusCounts = [
            'available' => $vacantAvailableCount,
            'occupied' => $liveOccupiedCount,
            'reserved' => $upcomingReservedCount,
            'maintenance' => $maintenanceCount,
        ];

        $monthlyRevenue = Payment::monthlyVerifiedRevenue(6);
        $monthlyBookings = Booking::monthlyBookingSeries(6);

        // Month-over-month trend calculation for revenue
        $numMonths = count($monthlyRevenue);
        $currentMonthRevenue = $numMonths > 0 ? (float) $monthlyRevenue[$numMonths - 1]['total'] : 0.0;
        $lastMonthRevenue = $numMonths > 1 ? (float) $monthlyRevenue[$numMonths - 2]['total'] : 0.0;
        $revenueGrowthPercent = null;
        if ($lastMonthRevenue > 0) {
            $revenueGrowthPercent = round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        } elseif ($currentMonthRevenue > 0) {
            $revenueGrowthPercent = 100.0;
        }

        $stalePayments = Payment::stalePending(24);
        $pendingStalePaymentsCount = count($stalePayments);
        $pendingPayments = Payment::count('status', 'pending');
        $pendingVerificationsCount = (int) ($stats['slips_uploaded'] ?? 0) + (int) ($stats['payment_pending'] ?? 0);

        $arrivalsTodayList = Booking::arrivalsToday();
        $todayArrivals = count($arrivalsTodayList);

        $departuresTodayList = Booking::departuresToday();
        $todayDepartures = count($departuresTodayList);

        $unassignedSafarisList = Safari::unassigned();
        $unassignedSafaris = count($unassignedSafarisList);

        $pendingSlips = Payment::pendingWithEvidence(4);
        $recentBookings = Booking::recent(8);

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => $stats,
            'userCount' => User::count(),
            'tentCount' => $totalTents,
            'occupancyRate' => $occupancyRate,
            'occupancyPercent' => $occupancyRate,
            'tentStatusCounts' => $tentStatusCounts,
            'physicalTents' => $physicalTents,
            'pendingSlips' => $pendingSlips,
            'pendingPayments' => $pendingPayments,
            'pendingVerificationsCount' => $pendingVerificationsCount,
            'pendingStalePaymentsCount' => $pendingStalePaymentsCount,
            'stalePayments' => $stalePayments,
            'todayArrivals' => $todayArrivals,
            'arrivalsToday' => $arrivalsTodayList,
            'todayDepartures' => $todayDepartures,
            'departuresToday' => $departuresTodayList,
            'unassignedSafaris' => $unassignedSafaris,
            'unassignedSafarisList' => $unassignedSafarisList,
            'recentBookings' => $recentBookings,
            'monthlyRevenue' => $monthlyRevenue,
            'monthlyBookings' => $monthlyBookings,
            'revenueSeries' => $monthlyRevenue,
            'currentMonthRevenue' => $currentMonthRevenue,
            'lastMonthRevenue' => $lastMonthRevenue,
            'revenueGrowthPercent' => $revenueGrowthPercent,
            'today' => date('Y-m-d'),
        ]);
    }

    /* -----------------------------------------------------------------
     | Bookings
     | ----------------------------------------------------------------- */

    public function bookings(): void
    {
        $status = trim((string) ($_GET['status'] ?? ''));
        $safariStatus = trim((string) ($_GET['safari_status'] ?? ''));
        $search = trim((string) ($_GET['q'] ?? ($_GET['search'] ?? '')));

        // "checkout" is a group filter: a checked-out booking that has been fully
        // settled is stored as "completed", so it must be included too.
        if ($status === 'checkout') {
            $filter = ['checked_out', 'completed'];
        } elseif (in_array($status, self::BOOKING_STATUSES, true)) {
            $filter = $status;
        } else {
            $filter = null;
        }

        // Global operational counters for safari dispatch visibility
        $allBookings = Booking::allWithDetails();
        $operationalStats = [
            'total' => count($allBookings),
            'pending_assignment' => count(array_filter($allBookings, fn ($b) => (int) ($b['unassigned_safaris'] ?? 0) > 0 && !in_array($b['status'], ['cancelled', 'completed', 'checked_out'], true))),
            'assigned' => count(array_filter($allBookings, fn ($b) => (int) ($b['total_safaris'] ?? 0) > 0 && (int) ($b['unassigned_safaris'] ?? 0) === 0)),
            'no_safari' => count(array_filter($allBookings, fn ($b) => (int) ($b['total_safaris'] ?? 0) === 0)),
        ];

        $bookings = Booking::allWithDetails($filter, $safariStatus !== '' ? $safariStatus : null, $search !== '' ? $search : null);

        $this->view('admin/bookings', [
            'pageTitle' => 'All Bookings',
            'bookings' => $bookings,
            'currentStatus' => $status,
            'currentSafariStatus' => $safariStatus,
            'searchQuery' => $search,
            'operationalStats' => $operationalStats,
        ]);
    }

    public function quickView(int $id): void
    {
        $booking = Booking::find($id);
        if (!$booking) {
            http_response_code(404);
            echo '<div class="p-8 text-center text-slate-500 font-bold text-sm">Booking not found.</div>';
            return;
        }

        // If direct page visit (not AJAX), redirect to the full booking details view
        $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_GET['ajax']);
        if (!$isAjax) {
            $this->redirect('/booking/' . $id);
        }

        $user = User::find((int) $booking['user_id']);
        $customer = Customer::findByUserId((int) $booking['user_id']);
        $tent = Tent::find((int) $booking['tent_id']);
        $tentType = $tent ? TentType::find((int) $tent['tent_type_id']) : null;
        $safaris = Safari::allForBooking($id);
        $meals = BookingMeal::allForBooking($id);
        $guests = BookingGuest::allForBooking($id);
        $payments = Payment::allForBooking($id);
        $invoice = Invoice::forBooking($id);

        $this->view('admin/_booking_quick_view_modal', [
            'booking' => $booking,
            'user' => $user,
            'customer' => $customer,
            'tent' => $tent,
            'tentType' => $tentType,
            'safaris' => $safaris,
            'meals' => $meals,
            'guests' => $guests,
            'payments' => $payments,
            'invoice' => $invoice,
        ]);
    }

    public function cancelBooking(): void
    {
        $this->requireCsrf();

        $id = (int) ($_POST['booking_id'] ?? 0);
        $reason = trim((string) ($_POST['cancellation_reason'] ?? ''));
        $refundOverride = isset($_POST['refund_override']);
        $booking = Booking::find($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/admin/bookings');
        }

        if (in_array($booking['status'], ['completed', 'cancelled', 'checked_out'], true)) {
            set_flash('error', 'This booking can no longer be cancelled.');
            $this->redirect('/admin/bookings');
        }

        if ($reason === '') {
            set_flash('error', 'A cancellation reason is required.');
            $this->redirect('/admin/bookings');
        }

        $fullyPaid = (float) $booking['total_amount'] > 0 && (float) $booking['balance_amount'] <= 0;

        if ($fullyPaid && !$refundOverride) {
            set_flash('error', 'This booking is fully paid. Tick the refund confirmation to cancel it.');
            $this->redirect('/admin/bookings');
        }

        try {
            (new \App\Services\BookingService())->cancelBooking($id, $reason, false);
            set_flash('success', 'Booking ' . $booking['booking_reference'] . ' cancelled.');
        } catch (\Throwable $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect('/admin/bookings');
    }

    /* -----------------------------------------------------------------
     | Payments (override)
     | ----------------------------------------------------------------- */

    public function payments(): void
    {
        $payments = Payment::pendingWithEvidence();

        $now = time();
        foreach ($payments as &$payment) {
            $uploaded = strtotime((string) $payment['evidence_uploaded_at']) ?: $now;
            $payment['age_hours'] = (int) round(($now - $uploaded) / 3600);
            $payment['stale'] = $payment['age_hours'] > 24;
        }
        unset($payment);

        $this->view('admin/payments', [
            'pageTitle' => 'Payment Override',
            'payments' => $payments,
        ]);
    }

    public function verifyPayment(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/admin/payments');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'Payment already processed.');
            $this->redirect('/admin/payments');
        }

        if (!$this->paymentIsStale($payment)) {
            set_flash('error', 'This payment is not yet 24 hours old. Override is only allowed after 24 hours.');
            $this->redirect('/admin/payments');
        }

        $db = \App\Core\Database::instance();
        $ownsTransaction = !$db->pdo()->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $bookingId = (int) $payment['booking_id'];
            $booking = $db->fetch(
                'SELECT * FROM bookings WHERE id = ? FOR UPDATE',
                [$bookingId]
            );

            if (!$booking) {
                throw new \DomainException('Associated booking not found.');
            }

            if ($booking['status'] === 'cancelled') {
                throw new \DomainException('Cannot verify payment on a cancelled booking.');
            }

            if ($booking['status'] === 'completed') {
                throw new \DomainException('Booking is already completed.');
            }

            $availabilityEngine = new \App\Services\AvailabilityEngine();
            if (!in_array($booking['status'], ['confirmed', 'checked_in', 'checked_out'], true)) {
                if (!$availabilityEngine->isTentAvailable((int) $booking['tent_id'], (string) $booking['check_in'], (string) $booking['check_out'], $bookingId)) {
                    throw new \DomainException('The assigned tent is no longer available for these dates.');
                }
            }

            Payment::update($id, ['status' => 'verified']);
            Booking::update($bookingId, ['status' => 'confirmed']);

            $today = date('Y-m-d');
            if ((string) $booking['check_in'] <= $today && (string) $booking['check_out'] > $today) {
                Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);
            }

            if ($ownsTransaction) {
                $db->commit();
            }

            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'payment_verified',
                'Your payment for booking ' . $booking['booking_reference'] . ' was verified by the administrator.',
                $bookingId
            );

            EmailService::sendBookingConfirmed($bookingId);

            // Notify Operations Coordinator — same as Finance flow: safaris now dispatch-ready
            $safariCount = count(Safari::allForBooking($bookingId));
            if ($safariCount > 0) {
                NotificationService::notifyRole(
                    'Operations Coordinator',
                    'safari_ready',
                    'Booking ' . $booking['booking_reference'] . ' confirmed (admin override) — ' . $safariCount . ' safari(s) ready for vehicle assignment.',
                    $bookingId
                );
            }

            set_flash('success', 'Payment overridden to verified. Booking confirmed.');
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }
            set_flash('error', 'Could not verify payment: ' . $e->getMessage());
        }

        $this->redirect('/admin/payments');
    }

    public function rejectPayment(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/admin/payments');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'Payment already processed.');
            $this->redirect('/admin/payments');
        }

        if (!$this->paymentIsStale($payment)) {
            set_flash('error', 'This payment is not yet 24 hours old. Override is only allowed after 24 hours.');
            $this->redirect('/admin/payments');
        }

        $reason = trim((string) ($_POST['rejection_reason'] ?? ($_POST['reason'] ?? '')));
        $note = $reason !== ''
            ? 'Rejected by administrator: ' . $reason
            : 'Rejected by administrator override.';

        $evidence = \App\Models\PaymentEvidence::firstWhere('payment_id', $id);
        if ($evidence) {
            $existing = trim((string) ($evidence['notes'] ?? ''));
            \App\Models\PaymentEvidence::update((int) $evidence['id'], [
                'notes' => $existing === '' ? $note : $existing . "\n" . $note,
            ]);
        } else {
            \App\Models\PaymentEvidence::create([
                'payment_id' => $id,
                'file_path' => null,
                'notes' => $note,
            ]);
        }

        Payment::update($id, ['status' => 'rejected']);

        $booking = Booking::find((int) $payment['booking_id']);
        Booking::update((int) $booking['id'], ['status' => 'payment_pending']);

        NotificationService::notifyUser(
            (int) $booking['user_id'],
            'payment_rejected',
            'Your payment for booking ' . $booking['booking_reference'] . ' was rejected by the administrator. Please upload a new slip.',
            (int) $booking['id']
        );

        EmailService::sendPaymentRejected((int) $booking['id'], $reason !== '' ? $reason : 'Payment rejected by administrator override.');

        set_flash('success', 'Payment rejected. The customer can upload a new slip.');
        $this->redirect('/admin/payments');
    }

    /**
     * True when the payment has been awaiting verification for at least 24 hours.
     * Age is measured from the evidence upload, falling back to the payment date.
     */
    private function paymentIsStale(array $payment): bool
    {
        $now = time();
        $uploaded = strtotime((string) ($payment['evidence_uploaded_at'] ?? ''));

        if (!$uploaded) {
            $uploaded = strtotime((string) ($payment['payment_date'] ?? ''));
        }

        if (!$uploaded) {
            return false;
        }

        return ($now - $uploaded) >= 24 * 3600;
    }

    /* -----------------------------------------------------------------
     | System settings
     | ----------------------------------------------------------------- */

    public function settings(): void
    {
        $this->view('admin/settings', [
            'pageTitle' => 'System Settings',
            'settings' => [
                'deposit_percentage' => settings('deposit_percentage', '30'),
                'tax_rate' => settings('tax_rate', '0'),
                'extra_guest_fee' => settings('extra_guest_fee', '5000'),
                'currency' => settings('currency', 'LKR'),
            ],
        ]);
    }

    public function saveSettings(): void
    {
        $this->requireCsrf();

        $deposit = (float) ($_POST['deposit_percentage'] ?? 0);
        $tax = (float) ($_POST['tax_rate'] ?? 0);
        $fee = (float) ($_POST['extra_guest_fee'] ?? 0);
        $currency = strtoupper(trim((string) ($_POST['currency'] ?? 'LKR')));

        if ($deposit < 0 || $deposit > 100) {
            set_flash('error', 'Deposit percentage must be between 0 and 100.');
            $this->redirect('/admin/settings');
        }

        if ($currency === '' || mb_strlen($currency) > 10) {
            set_flash('error', 'Currency code must be 1-10 characters.');
            $this->redirect('/admin/settings');
        }

        SystemSetting::set('deposit_percentage', (string) $deposit);
        SystemSetting::set('tax_rate', (string) $tax);
        SystemSetting::set('extra_guest_fee', (string) $fee);
        SystemSetting::set('currency', $currency);

        set_flash('success', 'System settings updated.');
        $this->redirect('/admin/settings');
    }
}