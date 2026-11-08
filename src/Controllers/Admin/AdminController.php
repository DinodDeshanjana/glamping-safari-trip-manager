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
use App\Models\Vehicle;
use App\Services\DispatchService;
use App\Services\BookingService;
use App\Services\EmailService;
use App\Services\NotificationService;
use App\Services\ResourceAllocationService;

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
            // Live occupancy must come from the booking calendar, not the cached
            // tents.status flag (which can stay "occupied" after a stay ends).
            $isOccupied = !empty($t['active_booking_id']);
            $isMaintenance = !$isOccupied && ($t['status'] ?? '') === 'maintenance';
            $isReserved = !$isOccupied && !$isMaintenance && !empty($t['next_booking_id']);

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

        // Card 1 uses the same basis as the 6-month chart: money actually received
        // (verified deposits/balances minus refunds), so the two figures reconcile.
        $totalVerifiedRevenue = Payment::verifiedRevenue();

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

        // Real in-house residents (status = checked_in), used by the dashboard KPI card.
        $inHouseBookings = Booking::inHouse();
        $inHouseGuestCount = array_sum(array_map(
            static fn ($b) => (int) ($b['number_of_guests'] ?? 1),
            $inHouseBookings
        ));

        $unassignedSafarisList = Safari::unassigned();
        $unassignedSafaris = count($unassignedSafarisList);

        $pendingSlips = Payment::pendingWithEvidence(4);
        $recentBookings = Booking::recent(8);

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => $stats,
            'totalVerifiedRevenue' => $totalVerifiedRevenue,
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
            'inHouseBookings' => $inHouseBookings,
            'inHouseGuestCount' => $inHouseGuestCount,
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

    public function inHouse(): void
    {
        $bookings = Booking::inHouse();
        $guestTotal = array_sum(array_map(
            static fn ($b) => (int) ($b['number_of_guests'] ?? 1),
            $bookings
        ));

        $this->view('admin/in_house', [
            'pageTitle' => 'In-House Guests',
            'bookings' => $bookings,
            'guestTotal' => $guestTotal,
            'today' => date('Y-m-d'),
            'arrivalsToday' => Booking::arrivalsToday(),
            'departuresToday' => Booking::departuresToday(),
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
     | Payments (verification)
     | ----------------------------------------------------------------- */

    public function payments(): void
    {
        $payments = Payment::pendingWithEvidence();

        $now = time();
        foreach ($payments as &$payment) {
            $uploaded = strtotime((string) $payment['evidence_uploaded_at']) ?: $now;
            $payment['age_hours'] = (int) round(($now - $uploaded) / 3600);
            // Only used for the age warning on screen — the admin may verify
            // any pending payment, not just stale ones.
            $payment['stale'] = $payment['age_hours'] > 24;
        }
        unset($payment);

        $this->view('admin/payments', [
            'pageTitle' => 'Payment Verification',
            'payments' => $payments,
        ]);
    }

    /**
     * Stream the uploaded bank slip for a pending payment (admin-native route).
     * Mirrors the finance officer viewer so admins never leave the admin area.
     */
    public function viewPaymentSlip(int $id): void
    {
        $evidence = \App\Models\PaymentEvidence::firstWhere('payment_id', $id);

        if (!$evidence || trim((string) ($evidence['file_path'] ?? '')) === '') {
            http_response_code(404);
            exit('Payment slip not found.');
        }

        $dir = dirname(__DIR__, 3) . '/storage/uploads/payment_slips';
        $file = $dir . '/' . basename((string) $evidence['file_path']);

        if (!is_file($file)) {
            http_response_code(404);
            exit('Payment slip file is missing.');
        }

        $ext = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
        ];
        $mime = $mimeTypes[$ext] ?? 'application/octet-stream';

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($file) . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        readfile($file);
        exit;
    }

    /**
     * Verified revenue report: the admin-native destination for the
     * "Total Verified Revenue" dashboard card.
     */
    public function revenue(): void
    {
        $breakdown = Payment::revenueByType();
        $monthlyRevenue = Payment::monthlyVerifiedRevenue(6);

        $pendingRow = Payment::db()->fetch(
            "SELECT COALESCE(SUM(
                        CASE
                            WHEN payment_type IN ('deposit', 'balance') THEN amount
                            WHEN payment_type = 'refund' THEN -amount
                            ELSE 0
                        END
                    ), 0) AS total
             FROM payments
             WHERE status = 'pending'"
        ) ?? [];

        $this->view('admin/revenue', [
            'pageTitle' => 'Verified Revenue',
            'totalVerifiedRevenue' => Payment::verifiedRevenue(),
            'revenueBreakdown' => $breakdown,
            'thisMonthRevenue' => Payment::revenueThisMonth(),
            'monthlyRevenue' => $monthlyRevenue,
            'verifiedPayments' => Payment::allWithFilters(['status' => 'verified']),
            'pendingCount' => Payment::pendingCount(),
            'pendingAmount' => (float) ($pendingRow['total'] ?? 0),
            'today' => date('Y-m-d'),
        ]);
    }

    /* -----------------------------------------------------------------
     | Operational reports (download + preview)
     | ----------------------------------------------------------------- */

    public function reports(): void
    {
        $this->view('admin/reports', [
            'pageTitle' => 'Operational Reports',
            'report' => $this->operationalReportData(),
        ]);
    }

    /**
     * Stream the admin operational report as a CSV download.
     * Opens cleanly in Excel / Sheets and mirrors the preview page.
     */
    public function exportReport(): void
    {
        $report = $this->operationalReportData();
        $user = auth_user();
        $filename = 'yala-glamping-operational-report-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');
        if ($out === false) {
            http_response_code(500);
            return;
        }

        // UTF-8 BOM so Excel renders the currency/name fields correctly.
        fwrite($out, "\xEF\xBB\xBF");

        $safe = static function ($value): string {
            if ($value === null) {
                return '';
            }
            $value = (string) $value;
            // Neutralise spreadsheet formula injection without altering numbers.
            if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) && !is_numeric($value)) {
                return "'" . $value;
            }
            return $value;
        };
        $write = static function (array $cells) use ($out, $safe): void {
            fputcsv($out, array_map($safe, $cells));
        };
        $money = static fn ($amount): string => number_format((float) $amount, 2, '.', '');

        $breakdown = $report['revenue'];
        $status = $report['statusCounts'];

        $write(['Yala Glamping & Wildlife Safari', 'Admin Operational Report']);
        $write(['Generated At', $report['generatedAt']]);
        $write(['Generated By', trim((string) ($user['full_name'] ?? 'Administrator')) . ' <' . (string) ($user['email'] ?? '') . '>']);
        $write(['Scope', 'All-time snapshot']);
        $write(['Currency', currency()]);
        $write([]);

        $write(['SYSTEM SNAPSHOT']);
        $write(['Metric', 'Value']);
        $write(['Total Bookings', $report['totalBookings']]);
        $write(['Confirmed Bookings', (int) ($status['confirmed'] ?? 0)]);
        $write(['Cancelled Bookings', (int) ($status['cancelled'] ?? 0)]);
        $write(['In-House Guests', $report['inHouseGuests']]);
        $write(['In-House Bookings', $report['inHouseBookings']]);
        $write(['Occupied Suites', $report['occupiedTents']]);
        $write(['Total Suites', $report['totalTents']]);
        $write(['Suite Occupancy (%)', $report['occupancyRate']]);
        $write(['Pending Payment Slips', $report['pendingCount']]);
        $write([]);

        $write(['VERIFIED REVENUE']);
        $write(['Metric', 'Amount (' . currency() . ')']);
        $write(['Deposits', $money($breakdown['deposits'])]);
        $write(['Balances', $money($breakdown['balances'])]);
        $write(['Refunds', $money($breakdown['refunds'])]);
        $write(['Total Verified Revenue', $money($breakdown['total'])]);
        $write(['Revenue This Month', $money($report['revenueThisMonth'])]);
        $write(['Pending Verification Amount', $money($report['pendingAmount'])]);
        $write(['Verified Transactions', (int) ($breakdown['payment_count'] ?? 0)]);
        $write([]);

        $write(['6-MONTH VERIFIED REVENUE']);
        $write(['Month', 'Transactions', 'Revenue (' . currency() . ')']);
        foreach ($report['monthlyRevenue'] as $month) {
            $write([
                $month['full_label'] ?? $month['month'] ?? '',
                (int) ($month['payment_count'] ?? 0),
                $money($month['total'] ?? 0),
            ]);
        }
        $write([]);

        $write(['BOOKINGS']);
        $write([
            'Booking Ref', 'Guest', 'Email', 'Status', 'Guests', 'Suite', 'Tent Type',
            'Check In', 'Check Out', 'Total Amount (' . currency() . ')',
            'Deposit Amount (' . currency() . ')', 'Balance Amount (' . currency() . ')', 'Created At',
        ]);
        foreach ($report['bookings'] as $booking) {
            $write([
                $booking['booking_reference'] ?? '',
                $booking['full_name'] ?? '',
                $booking['email'] ?? '',
                ucfirst(str_replace('_', ' ', (string) ($booking['status'] ?? ''))),
                (int) ($booking['number_of_guests'] ?? 0),
                $booking['tent_number'] ?? '',
                $booking['tent_type_name'] ?? '',
                $booking['check_in'] ?? '',
                $booking['check_out'] ?? '',
                $money($booking['total_amount'] ?? 0),
                $money($booking['deposit_amount'] ?? 0),
                $money($booking['balance_amount'] ?? 0),
                $booking['created_at'] ?? '',
            ]);
        }
        $write([]);

        $write(['VERIFIED PAYMENTS']);
        $write(['Payment Date', 'Booking Ref', 'Guest', 'Type', 'Method', 'Amount (' . currency() . ')', 'Status']);
        foreach ($report['verifiedPayments'] as $payment) {
            $write([
                substr((string) ($payment['payment_date'] ?? ''), 0, 10),
                $payment['booking_reference'] ?? '',
                $payment['full_name'] ?? '',
                ucfirst((string) ($payment['payment_type'] ?? '')),
                ucfirst(str_replace('_', ' ', (string) ($payment['payment_method'] ?? ''))),
                $money($payment['amount'] ?? 0),
                ucfirst((string) ($payment['status'] ?? '')),
            ]);
        }

        fclose($out);
        exit;
    }

    /**
     * Shared dataset for the report preview page and the CSV export.
     */
    private function operationalReportData(): array
    {
        $physicalTents = Tent::allWithTypeAndActiveBooking();
        $totalTents = count($physicalTents);
        if ($totalTents === 0) {
            $totalTents = Tent::count();
        }

        $occupiedTents = 0;
        foreach ($physicalTents as $tent) {
            // Same live-booking rule as the dashboard: tents.status is only a cache.
            if (!empty($tent['active_booking_id'])) {
                $occupiedTents++;
            }
        }

        $inHouseBookings = Booking::inHouse();
        $inHouseGuests = array_sum(array_map(
            static fn ($b) => (int) ($b['number_of_guests'] ?? 1),
            $inHouseBookings
        ));

        $statusRows = Booking::db()->fetchAll('SELECT status, COUNT(*) AS c FROM bookings GROUP BY status');
        $statusCounts = [];
        foreach ($statusRows as $row) {
            $statusCounts[(string) $row['status']] = (int) $row['c'];
        }

        $pending = Payment::pendingWithEvidence();
        $pendingAmount = 0.0;
        foreach ($pending as $payment) {
            $pendingAmount += ($payment['payment_type'] ?? '') === 'refund'
                ? -(float) $payment['amount']
                : (float) $payment['amount'];
        }

        $bookings = Booking::allWithDetails();

        return [
            'generatedAt' => date('Y-m-d H:i:s'),
            'totalBookings' => count($bookings),
            'statusCounts' => $statusCounts,
            'inHouseGuests' => $inHouseGuests,
            'inHouseBookings' => count($inHouseBookings),
            'totalTents' => $totalTents,
            'occupiedTents' => $occupiedTents,
            'occupancyRate' => $totalTents > 0 ? round(($occupiedTents / $totalTents) * 100, 1) : 0.0,
            'revenue' => Payment::revenueByType(),
            'revenueThisMonth' => Payment::revenueThisMonth(),
            'monthlyRevenue' => Payment::monthlyVerifiedRevenue(6),
            'pendingCount' => count($pending),
            'pendingAmount' => $pendingAmount,
            'bookings' => $bookings,
            'verifiedPayments' => Payment::allWithFilters(['status' => 'verified']),
        ];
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

            $bookingStatus = (string) $booking['status'];
            $paymentType = (string) $payment['payment_type'];
            $isCancelled = $bookingStatus === 'cancelled';

            // The money can still be recorded for a cancelled booking, but the
            // reservation must stay cancelled — never resurrect or re-confirm it.
            if (!$isCancelled && !in_array($bookingStatus, ['confirmed', 'checked_in', 'checked_out', 'completed'], true)) {
                $availabilityEngine = new \App\Services\AvailabilityEngine();
                if (!$availabilityEngine->isTentAvailable((int) $booking['tent_id'], (string) $booking['check_in'], (string) $booking['check_out'], $bookingId)) {
                    throw new \DomainException('The assigned tent is no longer available for these dates.');
                }
            }

            Payment::update($id, ['status' => 'verified']);

            $nextStatus = $bookingStatus;

            if (!$isCancelled) {
                if ($paymentType === 'deposit') {
                    $nextStatus = in_array($bookingStatus, ['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified'], true)
                        ? 'confirmed'
                        : $bookingStatus;
                } elseif ($paymentType === 'balance') {
                    $newBalance = max(0.0, (float) $booking['balance_amount'] - (float) $payment['amount']);
                    Booking::update($bookingId, ['balance_amount' => $newBalance]);

                    if ($bookingStatus === 'checked_out') {
                        $nextStatus = 'completed';
                    }
                }

                if ($nextStatus !== $bookingStatus) {
                    Booking::update($bookingId, ['status' => $nextStatus]);
                }

                $today = date('Y-m-d');
                if ((string) $booking['check_in'] <= $today && (string) $booking['check_out'] > $today) {
                    Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);
                }
            }

            if ($ownsTransaction) {
                $db->commit();
            }

            if ($isCancelled) {
                NotificationService::notifyUser(
                    (int) $booking['user_id'],
                    'payment_verified',
                    'Your payment of ' . lkr((float) $payment['amount']) . ' for cancelled booking ' . $booking['booking_reference'] . ' was recorded by the administrator.',
                    $bookingId
                );

                set_flash('success', 'Payment marked verified. Booking ' . $booking['booking_reference'] . ' is cancelled, so its status was left unchanged — record a refund if the deposit must be returned.');
            } else {
                if ($paymentType === 'deposit' && $nextStatus === 'confirmed') {
                    NotificationService::notifyUser(
                        (int) $booking['user_id'],
                        'payment_verified',
                        'Your payment for booking ' . $booking['booking_reference'] . ' was verified by the administrator. Booking confirmed.',
                        $bookingId
                    );

                    EmailService::sendBookingConfirmed($bookingId);

                    // Same as Finance flow: safaris are now dispatch-ready.
                    $safariCount = count(Safari::allForBooking($bookingId));
                    if ($safariCount > 0) {
                        NotificationService::notifyRole(
                            'Operations Coordinator',
                            'safari_ready',
                            'Booking ' . $booking['booking_reference'] . ' confirmed (by administrator) - ' . $safariCount . ' safari(s) ready for vehicle assignment.',
                            $bookingId
                        );
                    }
                } else {
                    NotificationService::notifyUser(
                        (int) $booking['user_id'],
                        'payment_verified',
                        'Your payment of ' . lkr((float) $payment['amount']) . ' for booking ' . $booking['booking_reference'] . ' was verified by the administrator.',
                        $bookingId
                    );
                }

                NotificationService::notifyRole(
                    'System Administrator',
                    'payment_verified',
                    'Payment verified for booking ' . $booking['booking_reference'] . ' by the administrator.',
                    $bookingId
                );

                set_flash('success', 'Payment verified. Booking ' . $booking['booking_reference'] . ' is now ' . str_replace('_', ' ', $nextStatus) . '.');
            }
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

        $reason = trim((string) ($_POST['rejection_reason'] ?? ($_POST['reason'] ?? '')));
        $note = $reason !== ''
            ? 'Rejected by administrator: ' . $reason
            : 'Rejected by administrator.';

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

        // Never reopen a cancelled (or already completed) booking just because
        // its slip was rejected — only active bookings return to payment_pending.
        if ($booking && !in_array((string) $booking['status'], ['cancelled', 'completed'], true)) {
            Booking::update((int) $booking['id'], [
                'status' => 'payment_pending',
                'expires_at' => date('Y-m-d H:i:s', time() + BookingService::PAYMENT_SLIP_WINDOW_MINUTES * 60),
            ]);
        }

        if ($booking) {
            NotificationService::notifyUser(
                (int) $booking['user_id'],
                'payment_rejected',
                'Your payment for booking ' . $booking['booking_reference'] . ' was rejected by the administrator. Please upload a new slip.',
                (int) $booking['id']
            );

            EmailService::sendPaymentRejected((int) $booking['id'], $reason !== '' ? $reason : 'Payment rejected by administrator.');
        }

        set_flash('success', 'Payment rejected. The customer can upload a new slip.');
        $this->redirect('/admin/payments');
    }

    /* -----------------------------------------------------------------
     | Safari dispatch (admin-native)
     | ----------------------------------------------------------------- */

    public function dispatch(): void
    {
        $data = (new DispatchService())->queueData((string) ($_GET['date'] ?? ''));

        $this->view('admin/dispatch', array_merge(['pageTitle' => 'Safari Dispatch'], $data));
    }

    public function showDispatchAssign(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/admin/dispatch');
        }

        $safaris = Safari::allForBooking($id);
        $meals = BookingMeal::serviceSchedule($id);

        $allocation = new ResourceAllocationService();
        $busyVehicles = [];
        foreach ($safaris as $safari) {
            $busyVehicles[(int) $safari['id']] = $allocation->getBusyVehicleIds(
                (string) $safari['safari_date'],
                (string) ($safari['start_time'] ?? '06:00:00'),
                (string) ($safari['end_time'] ?? '09:00:00'),
                (int) $safari['id']
            );
        }

        $this->view('admin/dispatch_assign', [
            'pageTitle' => 'Dispatch - ' . $booking['booking_reference'],
            'booking' => $booking,
            'safaris' => $safaris,
            'meals' => $meals,
            'vehicles' => Vehicle::all('name ASC'),
            'busyVehicles' => $busyVehicles,
        ]);
    }

    public function assignSafari(): void
    {
        $this->requireCsrf();

        $safariId = (int) ($_POST['safari_id'] ?? 0);
        $vehicleId = ($_POST['vehicle_id'] ?? '') === '' ? null : (int) $_POST['vehicle_id'];

        $result = (new DispatchService())->assignSafari($safariId, $vehicleId);

        $result['ok'] ? set_flash('success', $result['message']) : set_flash('error', $result['message']);

        $this->back('/admin/dispatch');
    }

    public function assignBooking(): void
    {
        $this->requireCsrf();

        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $result = (new DispatchService())->assignBooking($bookingId);

        set_flash($result['level'], $result['message']);

        $this->back('/admin/dispatch');
    }

    public function updateSafariStatus(): void
    {
        $this->requireCsrf();

        $safariId = (int) ($_POST['safari_id'] ?? 0);
        $newStatus = (string) ($_POST['new_status'] ?? '');

        $result = (new DispatchService())->updateStatus($safariId, $newStatus);

        if (!$result['ok']) {
            set_flash('error', $result['message']);
            $this->back('/admin/dispatch');
        }

        set_flash('success', $result['message']);
        $this->back('/admin/dispatch');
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