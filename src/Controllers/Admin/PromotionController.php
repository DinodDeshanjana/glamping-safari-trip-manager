<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index(): void
    {
        $this->view('admin/promotions/index', [
            'pageTitle' => 'Promotions',
            'items' => Promotion::all('valid_from ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/promotions/form', [
            'pageTitle' => 'New Promotion',
            'item' => null,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/promotions/create');
        }

        if (Promotion::findByCode($data['code'])) {
            set_flash('error', 'That promo code already exists.');
            $this->redirect('/admin/promotions/create');
        }

        Promotion::create($data);
        set_flash('success', 'Promotion created.');
        $this->redirect('/admin/promotions');
    }

    public function edit(int $id): void
    {
        $item = Promotion::find($id);

        if (!$item) {
            set_flash('error', 'Promotion not found.');
            $this->redirect('/admin/promotions');
        }

        $this->view('admin/promotions/form', [
            'pageTitle' => 'Edit ' . $item['code'],
            'item' => $item,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!Promotion::find($id)) {
            set_flash('error', 'Promotion not found.');
            $this->redirect('/admin/promotions');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/promotions/' . $id . '/edit');
        }

        $existing = Promotion::findByCode($data['code']);
        if ($existing && (int) $existing['id'] !== $id) {
            set_flash('error', 'That promo code already exists.');
            $this->redirect('/admin/promotions/' . $id . '/edit');
        }

        Promotion::update($id, $data);
        set_flash('success', 'Promotion updated.');
        $this->redirect('/admin/promotions');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        try {
            Promotion::delete($id);
            set_flash('success', 'Promotion deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this promotion is referenced by other data.');
        }
        $this->redirect('/admin/promotions');
    }

    private function sanitize(array $input): array
    {
        return [
            'code' => strtoupper(trim((string) ($input['code'] ?? ''))),
            'discount_type' => ($input['discount_type'] ?? '') === 'fixed' ? 'fixed' : 'percent',
            'value' => max(0, (float) ($input['value'] ?? 0)),
            'valid_from' => (string) ($input['valid_from'] ?? ''),
            'valid_to' => (string) ($input['valid_to'] ?? ''),
            'min_nights' => max(1, (int) ($input['min_nights'] ?? 1)),
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['code'] === '') {
            set_flash('error', 'Promo code is required.');
            return true;
        }
        if ($data['value'] <= 0) {
            set_flash('error', 'Discount value must be greater than 0.');
            return true;
        }
        if ($data['valid_from'] === '' || $data['valid_to'] === '' || $data['valid_from'] > $data['valid_to']) {
            set_flash('error', 'Please provide a valid date range.');
            return true;
        }

        return false;
    }
}