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
        $guests = max(1, (int) ($_POST['guests'] ?? 1));

        $errors = [];

        if ($checkIn === '' || $checkOut === '') {
            $errors[] = 'Please choose check-in and check-out dates.';
        } elseif ($checkIn >= $checkOut) {
            $errors[] = 'Check-out date must be after the check-in date.';
        } elseif ($checkIn < date('Y-m-d')) {
            $errors[] = 'Check-in date cannot be in the past.';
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

        // Pre-populate with default stay dates (today and tomorrow + 1 day) if empty
        if ($checkIn === '') {
            $checkIn = date('Y-m-d');
        }
        if ($checkOut === '') {
            $checkOut = date('Y-m-d', strtotime($checkIn . ' +2 days'));
        }

        $guests = max(1, (int) ($_GET['guests'] ?? 1));

        $types = [];
        $nights = 0;
        $valid = false;

        if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut) {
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
}