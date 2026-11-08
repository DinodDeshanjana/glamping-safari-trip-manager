<?php

declare(strict_types=1);

namespace App\Controllers\Staff;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\BookingMeal;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Safari;
use App\Models\SafariPackage;
use App\Models\Tent;
use App\Services\AvailabilityEngine;
use App\Services\BookingService;
use App\Services\NotificationService;
use App\Services\PricingEngine;

class FrontOfficeController extends Controller
{
    public function dashboard(): void
    {
        $checkIns = Booking::checkedInToday();
        $checkOuts = Booking::checkedOutToday();

        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));

        $db = \App\Core\Database::instance();
        $arrivalsDb = $db->fetchAll(
            "SELECT check_in AS d, COUNT(*) AS count
             FROM bookings
             WHERE check_in BETWEEN ? AND ?
               AND status IN ('confirmed', 'payment_verified', 'checked_in', 'checked_out')
             GROUP BY check_in",
            [$startOfWeek, $endOfWeek]
        );
        $arrMap = array_column($arrivalsDb, 'count', 'd');

        $departuresDb = $db->fetchAll(
            "SELECT check_out AS d, COUNT(*) AS count
             FROM bookings
             WHERE check_out BETWEEN ? AND ?
               AND status IN ('confirmed', 'payment_verified', 'checked_in', 'checked_out', 'completed')
             GROUP BY check_out",
            [$startOfWeek, $endOfWeek]
        );
        $depMap = array_column($departuresDb, 'count', 'd');

        $weeklyDays = [];
        $weeklyArrivalsTotal = 0;
        $weeklyDeparturesTotal = 0;

        for ($i = 0; $i < 7; $i++) {
            $ts = strtotime("+$i days", strtotime($startOfWeek));
            $d = date('Y-m-d', $ts);
            $arrCount = (int) ($arrMap[$d] ?? 0);
            $depCount = (int) ($depMap[$d] ?? 0);
            $weeklyArrivalsTotal += $arrCount;
            $weeklyDeparturesTotal += $depCount;

            $weeklyDays[] = [
                'date' => $d,
                'day' => date('D', $ts),
                'shortDate' => date('j M', $ts),
                'label' => date('D j', $ts),
                'fullLabel' => date('l, M j, Y', $ts),
                'isToday' => ($d === date('Y-m-d')),
                'arrivals' => $arrCount,
                'departures' => $depCount,
            ];
        }

        $nextUpcoming = $db->fetchAll(
            "SELECT b.booking_reference, b.check_in, b.check_out, b.status, u.full_name, t.tent_number, tt.name as tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.check_in >= CURDATE()
             ORDER BY b.check_in ASC
             LIMIT 5"
        );

        // 30-Day Rolling Horizon for Extended Analytics
        $start30 = date('Y-m-d', strtotime('-29 days'));
        $end30 = date('Y-m-d');

        $arrivals30 = $db->fetchAll(
            "SELECT check_in AS d, COUNT(*) AS count
             FROM bookings
             WHERE check_in BETWEEN ? AND ?
               AND status IN ('confirmed', 'payment_verified', 'checked_in', 'checked_out')
             GROUP BY check_in",
            [$start30, $end30]
        );
        $arrMap30 = array_column($arrivals30, 'count', 'd');

        $departures30 = $db->fetchAll(
            "SELECT check_out AS d, COUNT(*) AS count
             FROM bookings
             WHERE check_out BETWEEN ? AND ?
               AND status IN ('confirmed', 'payment_verified', 'checked_in', 'checked_out', 'completed')
             GROUP BY check_out",
            [$start30, $end30]
        );
        $depMap30 = array_column($departures30, 'count', 'd');

        $past30Days = [];
        $total30Arrivals = 0;
        $total30Departures = 0;
        for ($i = 29; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $ts = strtotime($d);
            $arr = (int) ($arrMap30[$d] ?? 0);
            $dep = (int) ($depMap30[$d] ?? 0);
            $total30Arrivals += $arr;
            $total30Departures += $dep;
            $past30Days[] = [
                'date' => $d,
                'label' => date('j M', $ts),
                'day' => date('D', $ts),
                'fullLabel' => date('l, M j, Y', $ts),
                'arrivals' => $arr,
                'departures' => $dep,
            ];
        }

        $physicalTents = Tent::allWithTypeAndActiveBooking();
        $totalTents = count($physicalTents);
        if ($totalTents === 0) {
            $totalTents = Tent::count();
        }

        // Live occupancy comes from stays covering today; the cached tents.status
        // flag is only used for maintenance, so stale values cannot inflate the rate.
        $occupiedTents = 0;
        $reservedTents = 0;
        $availableTents = 0;
        $maintenanceTents = 0;
        foreach ($physicalTents as $t) {
            $isOccupied = !empty($t['active_booking_id']);
            $isMaintenance = !$isOccupied && ($t['status'] ?? '') === 'maintenance';
            $isReserved = !$isOccupied && !$isMaintenance && !empty($t['next_booking_id']);

            if ($isOccupied) {
                $occupiedTents++;
            } elseif ($isMaintenance) {
                $maintenanceTents++;
            } elseif ($isReserved) {
                $reservedTents++;
            } else {
                $availableTents++;
            }
        }
        $tentStatusCounts = [
            'available' => $availableTents,
            'occupied' => $occupiedTents,
            'reserved' => $reservedTents,
            'maintenance' => $maintenanceTents,
        ];

        $inHouseBookings = Booking::inHouse();
        $inHouseCount = count($inHouseBookings);
        $inHouseGuestCount = array_sum(array_map(
            static fn ($b) => (int) ($b['number_of_guests'] ?? 1),
            $inHouseBookings
        ));
        $inHouseGuestsEstimate = $inHouseGuestCount;

        $this->view('staff/front_office/dashboard', [
            'pageTitle' => 'Front Office Dashboard',
            'checkInsToday' => $checkIns,
            'checkOutsToday' => $checkOuts,
            'arrivalsCount' => count($checkIns),
            'departuresCount' => count($checkOuts),
            'inHouseCount' => $inHouseCount,
            'inHouseGuestsEstimate' => $inHouseGuestsEstimate,
            'occupiedTents' => $occupiedTents,
            'reservedTents' => $reservedTents,
            'availableTents' => $availableTents,
            'totalTents' => $totalTents,
            'tentStatusCounts' => $tentStatusCounts,
            'safarisTodayCount' => count(Safari::scheduleForDate(date('Y-m-d'))),
            'today' => date('Y-m-d'),
            'weeklyDays' => $weeklyDays,
            'weeklyArrivalsTotal' => $weeklyArrivalsTotal,
            'weeklyDeparturesTotal' => $weeklyDeparturesTotal,
            'past30Days' => $past30Days,
            'total30Arrivals' => $total30Arrivals,
            'total30Departures' => $total30Departures,
            'nextUpcoming' => $nextUpcoming,
            'weekStartDate' => $startOfWeek,
            'weekEndDate' => $endOfWeek,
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

        NotificationService::notifyUser((int) $booking['user_id'], 'booking_checked_in', 'You have been checked in. Enjoy your stay!', $id);

        set_flash('success', 'Guest checked in for booking ' . $booking['booking_reference'] . '.');
        $this->redirect('/staff/front_office');
    }

    public function showCheckOut(int $id): void
    {
        $booking = $this->findBooking($id);

        if (!in_array($booking['status'], ['checked_in', 'checked_out', 'completed'], true)) {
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

        $balanceDue = (float) $booking['balance_amount'];
        $action = (string) ($_POST['checkout_action'] ?? 'settle');
        $departWithBalance = ($action === 'override') && $balanceDue > 0;
        $method = (string) ($_POST['payment_method'] ?? 'cash');
        $method = in_array($method, ['cash', 'card'], true) ? $method : 'cash';

        $db = \App\Core\Database::instance();
        $db->beginTransaction();

        try {
            // Settle-first policy (standard PMS): the outstanding folio balance
            // is collected at the desk before the tent is released.
            if ($balanceDue > 0 && !$departWithBalance) {
                Payment::create([
                    'booking_id' => $id,
                    'payment_type' => 'balance',
                    'amount' => $balanceDue,
                    'payment_method' => $method,
                    'payment_date' => date('Y-m-d'),
                    'status' => 'verified',
                ]);
                Booking::update($id, ['balance_amount' => 0]);
                $balanceDue = 0.0;
            }

            $taxRate = (float) settings('tax_rate', 0);
            $tax = round((float) $booking['total_amount'] * $taxRate / 100, 2);

            $isZeroBalance = $balanceDue <= 0;
            $invoiceStatus = $isZeroBalance ? 'paid' : 'issued';

            $existingInvoice = Invoice::forBooking($id);

            if (!$existingInvoice) {
                // Only consume a daily sequence number when an invoice is
                // actually created; re-visiting checkout must not burn numbers.
                $invoiceNumber = Invoice::nextNumberForDate(date('Y-m-d'));
                Invoice::create([
                    'booking_id' => $id,
                    'invoice_number' => $invoiceNumber,
                    'invoice_date' => date('Y-m-d'),
                    'total_amount' => (float) $booking['total_amount'],
                    'tax_amount' => $tax,
                    'status' => $invoiceStatus,
                ]);
            } else {
                Invoice::update((int) $existingInvoice['id'], [
                    'status' => $invoiceStatus,
                ]);
            }

            $newBookingStatus = $isZeroBalance ? 'completed' : 'checked_out';
            Booking::update($id, ['status' => $newBookingStatus]);
            Tent::update((int) $booking['tent_id'], ['status' => 'available']);

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            set_flash('error', 'Could not complete check-out: ' . $e->getMessage());
            $this->redirect('/staff/front_office/check_out/' . $id);
        }

        NotificationService::notifyUser(
            (int) $booking['user_id'],
            'booking_checked_out',
            'You have been checked out from Tent ' . ($booking['tent_number'] ?? '') . '. Thank you for staying with us.',
            $id
        );

        // Departing with a balance is an explicit exception. Make sure Finance
        // receives a follow-up task instead of relying on a transient flash.
        if ($departWithBalance) {
            NotificationService::notifyRole(
                'Finance Officer',
                'outstanding_balance',
                'Booking ' . $booking['booking_reference'] . ' checked out with an outstanding balance of ' . lkr($balanceDue) . '. Please follow up.',
                $id
            );
        }

        if ($newBookingStatus === 'completed') {
            set_flash('success', 'Guest checked out. Paid in Full Tax Invoice generated.');
        } else {
            set_flash('warning', 'Guest departed with an outstanding balance. The booking is flagged for Finance follow-up.');
        }

        $this->redirect('/staff/front_office/check_out/' . $id);
    }

    public function recordPayment(int $id): void
    {
        $this->requireCsrf();
        $booking = $this->findBooking($id);

        if (!in_array($booking['status'], ['checked_out', 'checked_in'], true)) {
            set_flash('error', 'The booking must be checked out before recording the final balance.');
            $this->redirect('/staff/front_office/check_out/' . $id);
        }

        $balanceDue = (float) $booking['balance_amount'];

        if ($balanceDue <= 0) {
            set_flash('success', 'There is no outstanding balance for this booking.');
            $this->redirect('/staff/front_office/check_out/' . $id);
        }

        $method = (string) ($_POST['payment_method'] ?? 'cash');
        $method = in_array($method, ['cash', 'card'], true) ? $method : 'cash';

        Payment::create([
            'booking_id' => $id,
            'payment_type' => 'balance',
            'amount' => $balanceDue,
            'payment_method' => $method,
            'payment_date' => date('Y-m-d'),
            'status' => 'verified',
        ]);

        Booking::update($id, [
            'balance_amount' => 0,
            'status' => 'completed',
        ]);

        $existingInvoice = Invoice::forBooking($id);
        if ($existingInvoice) {
            Invoice::update((int) $existingInvoice['id'], [
                'status' => 'paid',
            ]);
        } else {
            $taxRate = (float) settings('tax_rate', 0);
            $tax = round((float) $booking['total_amount'] * $taxRate / 100, 2);
            $invoiceNumber = Invoice::nextNumberForDate(date('Y-m-d'));

            Invoice::create([
                'booking_id' => $id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => date('Y-m-d'),
                'total_amount' => (float) $booking['total_amount'],
                'tax_amount' => $tax,
                'status' => 'paid',
            ]);
        }

        NotificationService::notifyUser(
            (int) $booking['user_id'],
            'payment_received',
            'Final balance payment of ' . lkr($balanceDue) . ' received. Your official Tax Invoice is ready.',
            $id
        );

        set_flash('success', 'Final settlement of ' . lkr($balanceDue) . ' received. Official Tax Invoice marked Paid in Full.');
        $this->redirect('/staff/front_office/check_out/' . $id);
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
        $checkIn = (string) ($_GET['check_in'] ?? '');
        $checkOut = (string) ($_GET['check_out'] ?? '');
        $guests = max(1, (int) ($_GET['guests'] ?? 1));
        $selectedType = (int) ($_GET['tent_type'] ?? 0);

        $engine = new AvailabilityEngine();
        $types = [];
        $tentsOfType = [];

        if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut) {
            $types = $engine->getAvailableTentTypes($checkIn, $checkOut, $guests);

            if ($selectedType < 1 && $types !== []) {
                $selectedType = (int) $types[0]['id'];
            }

            if ($selectedType > 0) {
                $tentsOfType = $engine->getAvailableTentsOfType($selectedType, $checkIn, $checkOut);
            }
        }

        $this->view('staff/front_office/walkin', [
            'pageTitle' => 'Walk-in Booking',
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'types' => $types,
            'selectedType' => $selectedType,
            'tentsOfType' => $tentsOfType,
            'packages' => SafariPackage::allWithSlot('name ASC'),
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

    public function arrivals(): void
    {
        $bookings = Booking::upcomingArrivals();
        $selectedDate = (string) ($_GET['date'] ?? '');

        if ($selectedDate !== '') {
            $bookings = array_values(array_filter(
                $bookings,
                static fn (array $b): bool => $b['check_in'] === $selectedDate
            ));
        }

        $this->view('staff/front_office/arrivals', [
            'pageTitle' => 'Upcoming Arrivals',
            'bookings' => $bookings,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function departures(): void
    {
        $bookings = Booking::upcomingDepartures();
        $selectedDate = (string) ($_GET['date'] ?? '');

        if ($selectedDate !== '') {
            $bookings = array_values(array_filter(
                $bookings,
                static fn (array $b): bool => $b['check_out'] === $selectedDate
            ));
        }

        $this->view('staff/front_office/departures', [
            'pageTitle' => 'Upcoming Departures',
            'bookings' => $bookings,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function inHouse(): void
    {
        $this->view('staff/front_office/in_house', [
            'pageTitle' => 'In-House Guests',
            'bookings' => Booking::inHouse(),
            'today' => date('Y-m-d'),
        ]);
    }

    public function tentStatus(): void
    {
        $checkIn = trim((string) ($_GET['check_in'] ?? ''));
        $checkOut = trim((string) ($_GET['check_out'] ?? ''));
        $selectedType = trim((string) ($_GET['tent_type'] ?? ''));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));

        $hasRange = false;
        $rangeError = null;

        if ($checkIn !== '' || $checkOut !== '') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkIn) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkOut)) {
                $rangeError = 'Please select both check-in and check-out dates.';
            } elseif ($checkIn >= $checkOut) {
                $rangeError = 'Check-out must be after check-in.';
            } else {
                $hasRange = true;
            }
        }

        if ($rangeError) {
            set_flash('error', $rangeError);
        }

        $tents = $hasRange && !$rangeError
            ? Tent::allWithOccupancyForRange($checkIn, $checkOut)
            : Tent::allWithTypeAndActiveBooking();

        // Build type list for the filter dropdown
        $typeOptions = Tent::db()->fetchAll('SELECT DISTINCT tt.id, tt.name FROM tents t JOIN tent_types tt ON tt.id = t.tent_type_id ORDER BY tt.name ASC');

        // Apply optional filters in PHP so the SQL stays cache-friendly
        $filtered = $tents;
        if ($selectedType !== '' && $selectedType !== 'all') {
            $filtered = array_values(array_filter($filtered, fn (array $t) => (string) $t['tent_type_name'] === $selectedType));
        }

        $groups = [];
        foreach ($filtered as $tent) {
            // Derive display status for the current view (range vs today)
            if ($hasRange && !$rangeError) {
                if ($tent['status'] === 'maintenance') {
                    $tent['_display'] = 'maintenance';
                } elseif (!empty($tent['range_booking_id'])) {
                    // Occupied only if the overlapping booking is currently in-house
                    $isInHouse = !empty($tent['active_booking_id']) && $tent['range_booking_id'] == $tent['active_booking_id'];
                    $tent['_display'] = $isInHouse ? 'occupied' : 'reserved';
                } elseif (!empty($tent['active_booking_id'])) {
                    $tent['_display'] = 'occupied';
                } else {
                    $tent['_display'] = 'available';
                }
            } else {
                $isOccupied = $tent['status'] === 'occupied' && !empty($tent['active_booking_id']);
                $isReserved = !$isOccupied && !empty($tent['next_booking_id']);
                $tent['_display'] = $tent['status'] === 'maintenance' ? 'maintenance' : ($isOccupied ? 'occupied' : ($isReserved ? 'reserved' : 'available'));
            }

            if ($statusFilter !== '' && $statusFilter !== 'all' && $tent['_display'] !== $statusFilter) {
                continue;
            }

            $groups[$tent['tent_type_name']][] = $tent;
        }
        ksort($groups);

        $this->view('staff/front_office/tent_status', [
            'pageTitle' => 'Tent Status',
            'groups' => $groups,
            'typeOptions' => $typeOptions,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'selectedType' => $selectedType,
            'statusFilter' => $statusFilter,
            'hasRange' => $hasRange && !$rangeError,
            'rangeError' => $rangeError,
            'allTents' => $tents,
        ]);
    }

    public function safariSchedule(): void
    {
        $date = (string) ($_GET['date'] ?? date('Y-m-d'));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) === false) {
            $date = date('Y-m-d');
        }

        $this->view('staff/front_office/safari_schedule', [
            'pageTitle' => 'Safari Schedule',
            'date' => $date,
            'safaris' => Safari::scheduleForDate($date),
            'prevDate' => date('Y-m-d', strtotime($date . ' -1 day')),
            'nextDate' => date('Y-m-d', strtotime($date . ' +1 day')),
        ]);
    }

    public function reports(): void
    {
        $today = date('Y-m-d');
        $db = Booking::db();

        $arrivals = (int) ($db->fetch(
            'SELECT COUNT(*) AS c FROM bookings
             WHERE check_in = ? AND status IN (\'payment_verified\', \'confirmed\')',
            [$today]
        )['c'] ?? 0);

        $departures = (int) ($db->fetch(
            'SELECT COUNT(*) AS c FROM bookings
             WHERE check_out = ? AND status IN (\'checked_in\', \'confirmed\')',
            [$today]
        )['c'] ?? 0);

        $inHouse = (int) ($db->fetch(
            'SELECT COUNT(*) AS c FROM bookings WHERE status = \'checked_in\''
        )['c'] ?? 0);

        $tentStats = $db->fetch(
            'SELECT COUNT(*) AS total_tents,
                    COALESCE(SUM(CASE WHEN status = \'occupied\' THEN 1 ELSE 0 END), 0) AS occupied_tents
             FROM tents'
        );
        $totalTents = (int) ($tentStats['total_tents'] ?? 0);
        $occupiedTents = (int) ($tentStats['occupied_tents'] ?? 0);
        $occupancyRate = $totalTents > 0 ? round($occupiedTents / $totalTents * 100, 1) : 0.0;

        $payments = $db->fetch(
            'SELECT COALESCE(SUM(CASE WHEN payment_type = \'deposit\' THEN amount ELSE 0 END), 0) AS deposits,
                    COALESCE(SUM(CASE WHEN payment_type = \'balance\' THEN amount ELSE 0 END), 0) AS balances,
                    COALESCE(SUM(CASE WHEN payment_method IN (\'cash\', \'card\') THEN amount ELSE 0 END), 0) AS walkin
             FROM payments
             WHERE payment_date = ? AND status = \'verified\'',
            [$today]
        );

        $todayPayments = Payment::db()->fetchAll(
            'SELECT p.*, b.booking_reference, u.full_name
             FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN users u ON u.id = b.user_id
             WHERE p.payment_date = ? AND p.status = \'verified\'
             ORDER BY p.id DESC',
            [$today]
        );

        $this->view('staff/front_office/reports', [
            'pageTitle' => 'Front Office Reports',
            'today' => $today,
            'arrivals' => $arrivals,
            'departures' => $departures,
            'inHouse' => $inHouse,
            'occupancyRate' => $occupancyRate,
            'occupiedTents' => $occupiedTents,
            'totalTents' => $totalTents,
            'depositsCollected' => (float) ($payments['deposits'] ?? 0),
            'balanceCollected' => (float) ($payments['balances'] ?? 0),
            'walkinRevenue' => (float) ($payments['walkin'] ?? 0),
            'todayPayments' => $todayPayments,
            'monthly' => Payment::monthlyVerifiedRevenue(),
        ]);
    }

    public function search(): void
    {
        $query = trim((string) ($_GET['q'] ?? ''));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $results = Booking::search($query, 40);

        if ($statusFilter !== '') {
            $results = array_values(array_filter($results, static fn (array $b): bool => $b['status'] === $statusFilter));
        }

        $this->view('staff/front_office/search', [
            'pageTitle' => 'Search Bookings',
            'query' => $query,
            'statusFilter' => $statusFilter,
            'results' => $results,
        ]);
    }

    public function viewBooking(int $id): void
    {
        $booking = $this->findBooking($id);
        $customer = Customer::findByUserId((int) $booking['user_id']);

        $this->view('staff/front_office/booking_view', [
            'pageTitle' => 'Booking ' . $booking['booking_reference'],
            'booking' => $booking,
            'customer' => $customer,
            'safaris' => Safari::allForBooking($id),
            'meals' => BookingMeal::allForBooking($id),
            'guests' => BookingGuest::allForBooking($id),
            'payments' => Payment::allForBooking($id),
        ]);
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