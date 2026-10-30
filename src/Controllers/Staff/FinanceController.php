<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentEvidence;
use App\Models\Safari;
use App\Models\Tent;
use App\Services\EmailService;
use App\Services\NotificationService;

class FinanceController extends Controller
{
    private const DATE_PATTERN = '/^\d{4}-\d{2}-\d{2}$/';

    public function dashboard(): void
    {
        $recentVerified = Payment::allWithFilters(['status' => 'verified']);
        $monthlyRevenue = Payment::monthlyVerifiedRevenue(6);
        $dailyRevenue = Payment::dailyVerifiedRevenue(30);

        $total6m = array_sum(array_column($monthlyRevenue, 'total'));
        $total30d = array_sum(array_column($dailyRevenue, 'total'));

        $this->view('staff/finance/dashboard', [
            'pageTitle' => 'Finance Dashboard',
            'pendingCount' => Payment::pendingCount(),
            'verifiedToday' => Payment::verifiedTodayTotal(),
            'revenueThisMonth' => Payment::revenueThisMonth(),
            'outstandingTotal' => Booking::outstandingBalanceTotal(),
            'pendingPayments' => Payment::pendingWithEvidence(10),
            'recentVerified' => array_slice($recentVerified, 0, 5),
            'monthlyRevenue' => $monthlyRevenue,
            'dailyRevenue' => $dailyRevenue,
            'total6m' => $total6m,
            'total30d' => $total30d,
        ]);
    }

    public function pending(): void
    {
        $this->view('staff/finance/pending', [
            'pageTitle' => 'Payment Verifications',
            'payments' => Payment::pendingWithEvidence(),
        ]);
    }

    public function viewSlip(int $paymentId): void
    {
        $evidence = PaymentEvidence::firstWhere('payment_id', $paymentId);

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

    public function verify(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/staff/finance/pending');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'This payment has already been processed.');
            $this->redirect('/staff/finance/pending');
        }

        $db = Database::instance();
        $db->beginTransaction();

        try {
            Payment::update($id, ['status' => 'verified']);

            $booking = Booking::find((int) $payment['booking_id']);
            $bookingId = (int) $booking['id'];
            $nextStatus = $booking['status'];

            if ($payment['payment_type'] === 'deposit') {
                $nextStatus = in_array($booking['status'], ['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified'], true)
                    ? 'confirmed'
                    : $booking['status'];
            } elseif ($payment['payment_type'] === 'balance') {
                $newBalance = max(0.0, (float) $booking['balance_amount'] - (float) $payment['amount']);
                Booking::update($bookingId, ['balance_amount' => $newBalance]);

                if ($booking['status'] === 'checked_out') {
                    $nextStatus = 'completed';
                }
            }

            Booking::update($bookingId, ['status' => $nextStatus]);

            $today = date('Y-m-d');
            if (!in_array($booking['status'], ['cancelled'], true) && (string) $booking['check_in'] <= $today && (string) $booking['check_out'] > $today) {
                Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);
            }

            $db->commit();

            if ($payment['payment_type'] === 'deposit') {
                NotificationService::notifyUser(
                    (int) $booking['user_id'],
                    'payment_verified',
                    'Your payment for booking ' . $booking['booking_reference'] . ' has been verified. Booking confirmed.',
                    $bookingId
                );
                EmailService::sendBookingConfirmed($bookingId);
            } else {
                NotificationService::notifyUser(
                    (int) $booking['user_id'],
                    'payment_verified',
                    'Your payment of ' . lkr((float) $payment['amount']) . ' for booking ' . $booking['booking_reference'] . ' has been verified.',
                    $bookingId
                );
            }
            NotificationService::notifyRole('System Administrator', 'payment_verified', 'Payment verified for booking ' . $booking['booking_reference'] . '.', $bookingId);
            // Notify Operations Coordinator when deposit becomes verified/confirmed — safari tours now ready for assignment
            if ($payment['payment_type'] === 'deposit' && $nextStatus === 'confirmed') {
                $safariCount = count(Safari::allForBooking($bookingId));
                if ($safariCount > 0) {
                    NotificationService::notifyRole(
                        'Operations Coordinator',
                        'safari_ready',
                        'Booking ' . $booking['booking_reference'] . ' confirmed — ' . $safariCount . ' safari(s) ready for vehicle assignment.',
                        $bookingId
                    );
                } else {
                    // Even without safaris, notify that a booking is confirmed (may add safaris later)
                    NotificationService::notifyRole(
                        'Operations Coordinator',
                        'booking_confirmed',
                        'Booking ' . $booking['booking_reference'] . ' confirmed and available in safari schedule.',
                        $bookingId
                    );
                }
            }

            set_flash('success', 'Payment verified. Booking ' . $booking['booking_reference'] . ' is now ' . str_replace('_', ' ', $nextStatus) . '.');
        } catch (\Throwable $e) {
            $db->rollBack();
            set_flash('error', 'Could not verify payment: ' . $e->getMessage());
        }

        $this->redirect('/staff/finance/pending');
    }

    public function reject(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/staff/finance/pending');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'This payment has already been processed.');
            $this->redirect('/staff/finance/pending');
        }

        $reason = trim((string) ($_POST['reason'] ?? ($_POST['notes'] ?? ($_POST['rejection_reason'] ?? ''))));
        $note = $reason !== ''
            ? 'Rejected: ' . $reason
            : 'Rejected by finance officer (no reason stated).';

        $evidence = PaymentEvidence::firstWhere('payment_id', $id);

        if ($evidence) {
            $existing = trim((string) $evidence['notes']);
            PaymentEvidence::update((int) $evidence['id'], [
                'notes' => $existing === '' ? $note : $existing . "\n" . $note,
            ]);
        } else {
            PaymentEvidence::create([
                'payment_id' => $id,
                'file_path' => null,
                'notes' => $note,
            ]);
        }

        Payment::update($id, ['status' => 'rejected']);
        Booking::update((int) $payment['booking_id'], ['status' => 'payment_pending']);

        $booking = Booking::find((int) $payment['booking_id']);
        NotificationService::notifyUser(
            (int) $booking['user_id'],
            'payment_rejected',
            'Your payment for booking ' . $booking['booking_reference'] . ' was rejected. Please upload a new slip.',
            (int) $booking['id']
        );

        EmailService::sendPaymentRejected((int) $booking['id'], $reason !== '' ? $reason : 'Payment slip could not be verified by finance officer.');

        set_flash('success', 'Payment rejected. The customer can upload a new slip.');
        $this->redirect('/staff/finance/pending');
    }

    public function payments(): void
    {
        $filters = [];

        $status = trim((string) ($_GET['status'] ?? ''));
        if (in_array($status, ['pending', 'verified', 'rejected'], true)) {
            $filters['status'] = $status;
        }

        $type = trim((string) ($_GET['type'] ?? ''));
        if (in_array($type, ['deposit', 'balance', 'refund'], true)) {
            $filters['type'] = $type;
        }

        $method = trim((string) ($_GET['method'] ?? ''));
        if (in_array($method, ['bank_transfer', 'cash', 'card'], true)) {
            $filters['method'] = $method;
        }

        $from = $this->validDateParam('from');
        if ($from !== null) {
            $filters['from'] = $from;
        }

        $to = $this->validDateParam('to');
        if ($to !== null) {
            $filters['to'] = $to;
        }

        $filters['q'] = substr(trim((string) ($_GET['q'] ?? '')), 0, 100);

        $this->view('staff/finance/payments', [
            'pageTitle' => 'Payment History',
            'payments' => Payment::allWithFilters($filters),
            'filters' => $filters,
        ]);
    }

    public function bookingDetails(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/finance/dashboard');
        }

        $this->view('staff/finance/booking_details', [
            'pageTitle' => 'Booking ' . $booking['booking_reference'],
            'booking' => $booking,
            'customer' => Customer::findByUserId((int) $booking['user_id']),
            'safaris' => Safari::allForBooking($id),
            'meals' => BookingMeal::allForBooking($id),
            'guests' => BookingGuest::allForBooking($id),
            'payments' => Payment::allForBooking($id),
            'invoice' => Invoice::forBooking($id),
        ]);
    }

    public function invoice(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/finance/payments');
        }

        $invoice = Invoice::forBooking($id);

        if (!$invoice) {
            set_flash('error', 'No invoice exists for this booking yet.');
            $this->redirect('/staff/finance/booking/' . $id);
        }

        $this->view('staff/finance/invoice', [
            'pageTitle' => 'Invoice ' . $invoice['invoice_number'],
            'booking' => $booking,
            'invoice' => $invoice,
        ]);
    }

    public function reports(): void
    {
        $from = $this->validDateParam('from') ?? date('Y-m-01');
        $to = $this->validDateParam('to') ?? date('Y-m-d');

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $this->view('staff/finance/reports', [
            'pageTitle' => 'Revenue Reports',
            'from' => $from,
            'to' => $to,
            'summary' => Payment::revenueByType($from, $to),
            'monthly' => Payment::monthlyRevenue($from, $to),
            'outstanding' => Booking::withOutstandingBalance(),
            'outstandingTotal' => Booking::outstandingBalanceTotal(),
        ]);
    }

    public function refundForm(int $id): void
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/finance/payments');
        }

        if (!in_array($booking['status'], ['cancelled', 'checked_out', 'completed'], true)) {
            set_flash('error', 'Refunds are only available for cancelled or completed bookings.');
            $this->redirect('/staff/finance/payments');
        }

        $paid = Payment::verifiedPaidForBooking($id);
        $base = $booking['status'] === 'cancelled' ? 0.0 : (float) $booking['total_amount'];
        $refundable = max(0.0, $paid - $base);

        $this->view('staff/finance/refund', [
            'pageTitle' => 'Refund - ' . $booking['booking_reference'],
            'booking' => $booking,
            'paid' => $paid,
            'refundable' => $refundable,
            'payments' => Payment::allForBooking($id),
        ]);
    }

    public function refund(): void
    {
        $this->requireCsrf();

        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $booking = Booking::find($bookingId);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/finance/payments');
        }

        if (!in_array($booking['status'], ['cancelled', 'checked_out', 'completed'], true)) {
            set_flash('error', 'Refunds are only available for cancelled or completed bookings.');
            $this->redirect('/staff/finance/payments');
        }

        $paid = Payment::verifiedPaidForBooking($bookingId);
        $base = $booking['status'] === 'cancelled' ? 0.0 : (float) $booking['total_amount'];
        $refundable = max(0.0, $paid - $base);

        $amount = round((float) ($_POST['amount'] ?? 0), 2);

        if ($amount <= 0 || $amount > $refundable) {
            set_flash('error', 'Refund amount must be between 0.01 and ' . lkr($refundable) . '.');
            $this->redirect('/staff/finance/refund/' . $bookingId);
        }

        $method = (string) ($_POST['payment_method'] ?? 'cash');
        $method = in_array($method, ['cash', 'card', 'bank_transfer'], true) ? $method : 'cash';

        $notes = trim((string) ($_POST['notes'] ?? ''));

        $db = Database::instance();
        $db->beginTransaction();

        try {
            $refundId = Payment::create([
                'booking_id' => $bookingId,
                'payment_type' => 'refund',
                'amount' => $amount,
                'payment_method' => $method,
                'payment_date' => date('Y-m-d'),
                'status' => 'verified',
            ]);

            if ($notes !== '') {
                PaymentEvidence::create([
                    'payment_id' => $refundId,
                    'file_path' => null,
                    'notes' => $notes,
                ]);
            }

            $newBalance = min((float) $booking['total_amount'], (float) $booking['balance_amount'] + $amount);
            Booking::update($bookingId, ['balance_amount' => $newBalance]);

            $db->commit();

            set_flash('success', 'Refund of ' . lkr($amount) . ' issued for booking ' . $booking['booking_reference'] . '.');
        } catch (\Throwable $e) {
            $db->rollBack();
            set_flash('error', 'Could not issue refund: ' . $e->getMessage());
        }

        $this->redirect('/staff/finance/payments');
    }

    private function validDateParam(string $key): ?string
    {
        $value = trim((string) ($_GET[$key] ?? ''));

        if ($value === '' || !preg_match(self::DATE_PATTERN, $value) || strtotime($value) === false) {
            return null;
        }

        return $value;
    }
}