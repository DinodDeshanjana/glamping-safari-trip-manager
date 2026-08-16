<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tent;
use App\Services\AvailabilityEngine;
use App\Services\BookingService;
use App\Services\PricingEngine;

class FrontOfficeController extends Controller
{
    public function dashboard(): void
    {
        $this->view('staff/front_office/dashboard', [
            'pageTitle' => 'Front Office Dashboard',
            'checkInsToday' => Booking::checkedInToday(),
            'checkOutsToday' => Booking::checkedOutToday(),
        ]);
    }

    public function showCheckIn(int $id): void
    {
        $booking = $this->findBooking($id);

        if (!in_array($booking['status'], ['confirmed', 'payment_verified', 'checked_in'], true)) {
            set_flash('error', 'This booking is not ready for check-in.');
            $this->redirect('/staff/front_office');
        }

        $this->view('staff/front_office/check_in', [
            'pageTitle' => 'Check In - ' . $booking['booking_reference'],
            'booking' => $booking,
        ]);
    }

    public function checkIn(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->findBooking($id);

        if (!in_array($booking['status'], ['confirmed', 'payment_verified'], true)) {
            set_flash('error', 'This booking is not ready for check-in.');
            $this->redirect('/staff/front_office');
        }

        Booking::update($id, ['status' => 'checked_in']);
        Tent::update((int) $booking['tent_id'], ['status' => 'occupied']);

        set_flash('success', 'Guest checked in for booking ' . $booking['booking_reference'] . '.');
        $this->redirect('/staff/front_office');
    }

    public function showCheckOut(int $id): void
    {
        $booking = $this->findBooking($id);

        if (!in_array($booking['status'], ['checked_in', 'checked_out'], true)) {
            set_flash('error', 'This booking has not been checked in.');
            $this->redirect('/staff/front_office');
        }

        $invoice = Invoice::forBooking($id);
        $taxRate = (float) settings('tax_rate', 0);

        $this->view('staff/front_office/check_out', [
            'pageTitle' => 'Check Out - ' . $booking['booking_reference'],
            'booking' => $booking,
            'invoice' => $invoice,
            'taxRate' => $taxRate,
        ]);
    }

    public function checkOut(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->findBooking($id);

        if ($booking['status'] !== 'checked_in') {
            set_flash('error', 'This booking is not currently checked in.');
            $this->redirect('/staff/front_office');
        }

        $taxRate = (float) settings('tax_rate', 0);
        $tax = round((float) $booking['total_amount'] * $taxRate / 100, 2);

        $invoiceNumber = 'INV-' . str_replace('-', '', date('Y-m-d')) . '-' . str_pad((string) (Invoice::count() + 1), 3, '0', STR_PAD_LEFT);

        $existingInvoice = Invoice::forBooking($id);

        if (!$existingInvoice) {
            Invoice::create([
                'booking_id' => $id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => date('Y-m-d'),
                'total_amount' => (float) $booking['total_amount'],
                'tax_amount' => $tax,
                'status' => 'issued',
            ]);
        }

        Booking::update($id, ['status' => 'checked_out']);
        Tent::update((int) $booking['tent_id'], ['status' => 'available']);

        set_flash('success', 'Guest checked out. Invoice generated.');
        $this->redirect('/staff/front_office/check_out/' . $id);
    }

    public function recordPayment(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->findBooking($id);

        if ($booking['status'] !== 'checked_out') {
            set_flash('error', 'The booking must be checked out before recording the balance.');
            $this->redirect('/staff/front_office');
        }

        if ((float) $booking['balance_amount'] <= 0) {
            set_flash('success', 'There is no outstanding balance.');
            $this->redirect('/staff/front_office');
        }

        $method = (string) ($_POST['payment_method'] ?? 'cash');
        $method = in_array($method, ['cash', 'card'], true) ? $method : 'cash';

        Payment::create([
            'booking_id' => $id,
            'payment_type' => 'balance',
            'amount' => (float) $booking['balance_amount'],
            'payment_method' => $method,
            'payment_date' => date('Y-m-d'),
            'status' => 'verified',
        ]);

        Booking::update($id, [
            'balance_amount' => 0,
            'status' => 'completed',
        ]);

        set_flash('success', 'Balance payment of ' . lkr($booking['balance_amount']) . ' recorded. Booking completed.');
        $this->redirect('/staff/front_office');
    }

    public function invoice(int $id): void
    {
        $booking = $this->findBooking($id);
        $invoice = Invoice::forBooking($id);

        if (!$invoice) {
            set_flash('error', 'No invoice exists for this booking yet.');
            $this->redirect('/staff/front_office');
        }

        $this->view('staff/front_office/invoice', [
            'pageTitle' => 'Invoice ' . $invoice['invoice_number'],
            'booking' => $booking,
            'invoice' => $invoice,
        ]);
    }

    public function walkInForm(): void
    {
        $engine = new AvailabilityEngine();
        $types = $engine->getAvailableTentTypes(date('Y-m-d'), date('Y-m-d', strtotime('+1 day')));

        $this->view('staff/front_office/walkin', [
            'pageTitle' => 'Walk-in Booking',
            'types' => $types,
        ]);
    }

    public function walkInCreate(): void
    {
        $this->requireCsrf();

        try {
            $result = (new BookingService())->walkInBooking($_POST);
            set_flash('success', 'Walk-in booking created. Reference: ' . $result['reference']);
            $this->redirect('/staff/front_office');
        } catch (\DomainException $e) {
            set_flash('error', $e->getMessage());
            $this->redirect('/staff/front_office/walkin');
        } catch (\Throwable $e) {
            set_flash('error', 'Could not create the walk-in booking: ' . $e->getMessage());
            $this->redirect('/staff/front_office/walkin');
        }
    }

    private function findBooking(int $id): array
    {
        $booking = Booking::withDetails($id);

        if (!$booking) {
            set_flash('error', 'Booking not found.');
            $this->redirect('/staff/front_office');
        }

        return $booking;
    }
}