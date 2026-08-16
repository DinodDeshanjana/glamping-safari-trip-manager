<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\SafariPackage;

class SafariPackageController extends Controller
{
    public function index(): void
    {
        $this->view('admin/safari_packages/index', [
            'pageTitle' => 'Safari Packages',
            'items' => SafariPackage::all('name ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/safari_packages/form', [
            'pageTitle' => 'New Safari Package',
            'item' => null,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/safari-packages/create');
        }

        SafariPackage::create($data);
        set_flash('success', 'Safari package created.');
        $this->redirect('/admin/safari-packages');
    }

    public function edit(int $id): void
    {
        $item = SafariPackage::find($id);

        if (!$item) {
            set_flash('error', 'Safari package not found.');
            $this->redirect('/admin/safari-packages');
        }

        $this->view('admin/safari_packages/form', [
            'pageTitle' => 'Edit ' . $item['name'],
            'item' => $item,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!SafariPackage::find($id)) {
            set_flash('error', 'Safari package not found.');
            $this->redirect('/admin/safari-packages');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/safari-packages/' . $id . '/edit');
        }

        SafariPackage::update($id, $data);
        set_flash('success', 'Safari package updated.');
        $this->redirect('/admin/safari-packages');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();
        SafariPackage::delete($id);
        set_flash('success', 'Safari package deleted.');
        $this->redirect('/admin/safari-packages');
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'duration' => trim((string) ($input['duration'] ?? '')),
            'base_price_per_person' => max(0, (float) ($input['base_price_per_person'] ?? 0)),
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