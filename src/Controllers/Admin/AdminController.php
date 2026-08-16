<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\SystemSetting;
use App\Models\Tent;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $stats = Booking::db()->fetch(
            'SELECT
                 COUNT(*) AS total_bookings,
                 COALESCE(SUM(CASE WHEN b.status = \'confirmed\' THEN 1 ELSE 0 END), 0) AS confirmed,
                 COALESCE(SUM(CASE WHEN b.status = \'payment_pending\' THEN 1 ELSE 0 END), 0) AS payment_pending,
                 COALESCE(SUM(CASE WHEN b.status = \'payment_slip_uploaded\' THEN 1 ELSE 0 END), 0) AS slips_uploaded,
                 COALESCE(SUM(CASE WHEN b.status IN (\'confirmed\',\'checked_in\',\'checked_out\',\'completed\') THEN b.total_amount ELSE 0 END), 0) AS revenue
             FROM bookings b'
        );

        $this->view('admin/dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => $stats,
            'userCount' => User::count(),
            'tentCount' => Tent::count(),
            'pendingPayments' => Payment::count('status', 'pending'),
            'today' => date('Y-m-d'),
        ]);
    }

    /* -----------------------------------------------------------------
     | Bookings
     | ----------------------------------------------------------------- */

    public function bookings(): void
    {
        $this->view('admin/bookings', [
            'pageTitle' => 'All Bookings',
            'bookings' => Booking::allWithDetails(),
        ]);
    }

    public function cancelBooking(): void
    {
        $this->requireCsrf();

        $id = (int) ($_POST['booking_id'] ?? 0);
        $booking = Booking::find($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/admin/bookings');
        }

        if (in_array($booking['status'], ['completed', 'cancelled', 'checked_out'], true)) {
            set_flash('error', 'This booking can no longer be cancelled.');
            $this->redirect('/admin/bookings');
        }

        Booking::update($id, ['status' => 'cancelled']);
        Tent::update((int) $booking['tent_id'], ['status' => 'available']);

        set_flash('success', 'Booking ' . $booking['booking_reference'] . ' cancelled.');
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

        Payment::update($id, ['status' => 'verified']);

        $booking = Booking::find((int) $payment['booking_id']);
        Booking::update((int) $booking['id'], ['status' => 'confirmed']);
        Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);

        set_flash('success', 'Payment overridden to verified. Booking confirmed.');
        $this->redirect('/admin/payments');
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