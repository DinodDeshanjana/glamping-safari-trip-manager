<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\SeasonalPricing;

class SeasonalPricingController extends Controller
{
    public function index(): void
    {
        $this->view('admin/seasonal_pricing/index', [
            'pageTitle' => 'Seasonal Pricing',
            'items' => SeasonalPricing::all('start_date ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/seasonal_pricing/form', [
            'pageTitle' => 'New Season',
            'item' => null,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/seasonal-pricing/create');
        }

        SeasonalPricing::create($data);
        set_flash('success', 'Season created.');
        $this->redirect('/admin/seasonal-pricing');
    }

    public function edit(int $id): void
    {
        $item = SeasonalPricing::find($id);

        if (!$item) {
            set_flash('error', 'Season not found.');
            $this->redirect('/admin/seasonal-pricing');
        }

        $this->view('admin/seasonal_pricing/form', [
            'pageTitle' => 'Edit ' . $item['season_name'],
            'item' => $item,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!SeasonalPricing::find($id)) {
            set_flash('error', 'Season not found.');
            $this->redirect('/admin/seasonal-pricing');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/seasonal-pricing/' . $id . '/edit');
        }

        SeasonalPricing::update($id, $data);
        set_flash('success', 'Season updated.');
        $this->redirect('/admin/seasonal-pricing');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        SeasonalPricing::delete($id);
        set_flash('success', 'Season deleted.');
        $this->redirect('/admin/seasonal-pricing');
    }

    private function sanitize(array $input): array
    {
        return [
            'season_name' => trim((string) ($input['season_name'] ?? '')),
            'start_date' => (string) ($input['start_date'] ?? ''),
            'end_date' => (string) ($input['end_date'] ?? ''),
            'multiplier' => (float) ($input['multiplier'] ?? 1.0),
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['season_name'] === '') {
            set_flash('error', 'Season name is required.');
            return true;
        }
        if ($data['start_date'] === '' || $data['end_date'] === '' || $data['start_date'] > $data['end_date']) {
            set_flash('error', 'Please provide a valid date range.');
            return true;
        }
        if ($data['multiplier'] <= 0) {
            set_flash('error', 'Multiplier must be greater than 0.');
            return true;
        }

        return false;
    }
}