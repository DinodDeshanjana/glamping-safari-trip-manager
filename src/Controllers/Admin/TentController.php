<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Tent;
use App\Models\TentType;

class TentController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));

        $sql = 'SELECT t.*, tt.name AS type_name, tt.capacity
             FROM tents t
             JOIN tent_types tt ON tt.id = t.tent_type_id';
        $params = [];

        if ($q !== '') {
            $sql .= ' WHERE t.tent_number LIKE ? OR tt.name LIKE ? OR t.status LIKE ?';
            $like = '%' . $q . '%';
            $params = [$like, $like, $like];
        }

        $sql .= ' ORDER BY t.tent_number ASC';

        $this->view('admin/tents/index', [
            'pageTitle' => 'Tents',
            'items' => Tent::db()->fetchAll($sql, $params),
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->view('admin/tents/form', [
            'pageTitle' => 'New Tent',
            'item' => null,
            'types' => TentType::all('name ASC'),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/tents/create');
        }

        if (Tent::firstWhere('tent_number', $data['tent_number'])) {
            set_flash('error', 'That tent number already exists.');
            $this->redirect('/admin/tents/create');
        }

        Tent::create($data);
        set_flash('success', 'Tent created.');
        $this->redirect('/admin/tents');
    }

    public function edit(int $id): void
    {
        $item = Tent::find($id);

        if (!$item) {
            set_flash('error', 'Tent not found.');
            $this->redirect('/admin/tents');
        }

        $this->view('admin/tents/form', [
            'pageTitle' => 'Edit Tent ' . $item['tent_number'],
            'item' => $item,
            'types' => TentType::all('name ASC'),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!Tent::find($id)) {
            set_flash('error', 'Tent not found.');
            $this->redirect('/admin/tents');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/tents/' . $id . '/edit');
        }

        $existing = Tent::firstWhere('tent_number', $data['tent_number']);
        if ($existing && (int) $existing['id'] !== $id) {
            set_flash('error', 'That tent number already exists.');
            $this->redirect('/admin/tents/' . $id . '/edit');
        }

        Tent::update($id, $data);
        set_flash('success', 'Tent updated.');
        $this->redirect('/admin/tents');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        try {
            Tent::delete($id);
            set_flash('success', 'Tent deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this tent is referenced by bookings or other data.');
        }
        $this->redirect('/admin/tents');
    }

    private function sanitize(array $input): array
    {
        return [
            'tent_type_id' => (int) ($input['tent_type_id'] ?? 0),
            'tent_number' => strtoupper(trim((string) ($input['tent_number'] ?? ''))),
            'status' => in_array($input['status'] ?? '', ['available', 'maintenance', 'occupied'], true)
                ? $input['status']
                : 'available',
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['tent_number'] === '') {
            set_flash('error', 'Tent number is required.');
            return true;
        }
        if (!TentType::find($data['tent_type_id'])) {
            set_flash('error', 'Please select a valid tent type.');
            return true;
        }

        return false;
    }
}