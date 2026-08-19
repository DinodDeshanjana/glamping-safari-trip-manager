<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentEvidence;
use App\Models\Tent;

class FinanceController extends Controller
{
    public function dashboard(): void
    {
        $payments = Payment::pendingWithEvidence();

        $this->view('staff/finance/dashboard', [
            'pageTitle' => 'Finance Dashboard',
            'payments' => $payments,
        ]);
    }

    public function verify(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/staff/finance');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'This payment has already been processed.');
            $this->redirect('/staff/finance');
        }

        $db = \App\Core\Database::instance();
        $db->beginTransaction();

        try {
            Payment::update($id, ['status' => 'verified']);

            $booking = Booking::find((int) $payment['booking_id']);
            $nextStatus = $payment['payment_type'] === 'deposit'
                ? 'confirmed'
                : ($booking['status'] === 'checked_out' ? 'completed' : $booking['status']);

            Booking::update((int) $booking['id'], ['status' => $nextStatus]);
            Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);

            $db->commit();

            set_flash('success', 'Payment verified. Booking ' . $booking['booking_reference'] . ' is now confirmed.');
        } catch (\Throwable $e) {
            $db->rollBack();
            set_flash('error', 'Could not verify payment: ' . $e->getMessage());
        }

        $this->redirect('/staff/finance');
    }

    public function reject(int $id): void
    {
        $this->requireCsrf();
        $payment = Payment::find($id);

        if (!$payment) {
            set_flash('error', 'Payment not found.');
            $this->redirect('/staff/finance');
        }

        if ($payment['status'] !== 'pending') {
            set_flash('info', 'This payment has already been processed.');
            $this->redirect('/staff/finance');
        }

        Payment::update($id, ['status' => 'rejected']);
        Booking::update((int) $payment['booking_id'], ['status' => 'payment_pending']);

        set_flash('success', 'Payment rejected. The customer can upload a new slip.');
        $this->redirect('/staff/finance');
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

        $mime = match (strtolower((string) pathinfo($file, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($file) . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        readfile($file);
        exit;
    }

    public function reports(): void
    {
        $revenueFromBookings = Booking::db()->fetch(
            'SELECT
                 COALESCE(SUM(CASE WHEN b.status IN (\'confirmed\',\'checked_in\',\'checked_out\',\'completed\') THEN b.total_amount ELSE 0 END), 0) AS active_revenue,
                 COALESCE(SUM(CASE WHEN b.status IN (\'confirmed\',\'checked_in\',\'checked_out\',\'completed\') THEN b.deposit_amount ELSE 0 END), 0) AS collected_deposits,
                 COUNT(CASE WHEN b.status IN (\'confirmed\',\'checked_in\',\'checked_out\',\'completed\') THEN 1 END) AS active_booking_count
             FROM bookings b'
        );

        $this->view('staff/finance/reports', [
            'pageTitle' => 'Revenue Reports',
            'revenue' => $revenueFromBookings,
            'monthly' => Payment::monthlyVerifiedRevenue(),
            'verifiedTotal' => Payment::verifiedRevenue(),
            'pendingPayments' => Payment::pendingWithEvidence(),
        ]);
    }
}