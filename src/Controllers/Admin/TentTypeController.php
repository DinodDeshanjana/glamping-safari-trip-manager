<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\TentType;

class TentTypeController extends Controller
{
    public function index(): void
    {
        $this->view('admin/tent_types/index', [
            'pageTitle' => 'Tent Types',
            'items' => TentType::all('name ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/tent_types/form', [
            'pageTitle' => 'New Tent Type',
            'item' => null,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/tent-types/create');
        }

        TentType::create($data);
        set_flash('success', 'Tent type created.');
        $this->redirect('/admin/tent-types');
    }

    public function edit(int $id): void
    {
        $item = TentType::find($id);

        if (!$item) {
            set_flash('error', 'Tent type not found.');
            $this->redirect('/admin/tent-types');
        }

        $this->view('admin/tent_types/form', [
            'pageTitle' => 'Edit ' . $item['name'],
            'item' => $item,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!TentType::find($id)) {
            set_flash('error', 'Tent type not found.');
            $this->redirect('/admin/tent-types');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/tent-types/' . $id . '/edit');
        }

        TentType::update($id, $data);
        set_flash('success', 'Tent type updated.');
        $this->redirect('/admin/tent-types');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        TentType::delete($id);
        set_flash('success', 'Tent type deleted.');
        $this->redirect('/admin/tent-types');
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'capacity' => max(1, (int) ($input['capacity'] ?? 1)),
            'has_ac' => isset($input['has_ac']) ? 1 : 0,
            'has_private_bath' => isset($input['has_private_bath']) ? 1 : 0,
            'has_private_pool' => isset($input['has_private_pool']) ? 1 : 0,
            'base_price_per_night' => max(0, (float) ($input['base_price_per_night'] ?? 0)),
            'description' => trim((string) ($input['description'] ?? '')),
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['name'] === '') {
            set_flash('error', 'Name is required.');
            return true;
        }

        return false;
    }
}