<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SafariPackage;
use App\Models\TentType;
use App\Services\AvailabilityEngine;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home', [
            'pageTitle' => 'Luxury Glamping & Wildlife Safari',
            'today' => date('Y-m-d'),
            'isHome' => true,
            'tentTypes' => TentType::all('id ASC'),
            'safariPackages' => SafariPackage::allWithSlot('id ASC'),
        ]);
    }

    public function submitSearch(): void
    {
        $checkIn = (string) ($_POST['check_in'] ?? '');
        $checkOut = (string) ($_POST['check_out'] ?? '');
        $guests = filter_var($_POST['guests'] ?? null, FILTER_VALIDATE_INT);

        $errors = [];

        if (!$this->isValidSearchDate($checkIn) || !$this->isValidSearchDate($checkOut)) {
            $errors[] = 'Please choose valid check-in and check-out dates.';
        } elseif ($checkIn >= $checkOut) {
            $errors[] = 'Check-out date must be after the check-in date.';
        } elseif ($checkIn < date('Y-m-d')) {
            $errors[] = 'Check-in date cannot be in the past.';
        }

        if ($guests === false || $guests < 1 || $guests > 6) {
            $errors[] = 'Please select between 1 and 6 guests.';
        }

        if ($errors !== []) {
            set_old($_POST);
            foreach ($errors as $error) {
                set_flash('error', $error);
            }
            $this->back('/');
        }

        $this->redirect('/search?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests);
    }

    public function search(): void
    {
        $checkIn = (string) ($_GET['check_in'] ?? '');
        $checkOut = (string) ($_GET['check_out'] ?? '');
        $guests = max(0, (int) ($_GET['guests'] ?? 0));

        $types = [];
        $nights = 0;
        $valid = false;

        if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut && $guests > 0) {
            $types = (new AvailabilityEngine())->getAvailableTentTypes($checkIn, $checkOut, $guests);
            $nights = nights_between($checkIn, $checkOut);
            $valid = true;
        }

        $this->view('search', [
            'pageTitle' => 'Availability Search',
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => $nights,
            'valid' => $valid,
            'types' => $types,
        ]);
    }

    private function isValidSearchDate(string $date): bool
    {
        $parsedDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $dateErrors = \DateTimeImmutable::getLastErrors();

        return $parsedDate !== false
            && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0))
            && $parsedDate->format('Y-m-d') === $date;
    }
}