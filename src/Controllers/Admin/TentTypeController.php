<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\TentType;
use App\Models\TentTypeImage;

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
            'images' => [],
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/tent-types/create');
        }

        $id = TentType::create($data);
        $this->handleUploads($id, $_FILES['images'] ?? []);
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
            'images' => TentTypeImage::forType($id),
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
        $this->handleUploads($id, $_FILES['images'] ?? []);
        set_flash('success', 'Tent type updated.');
        $this->redirect('/admin/tent-types/' . $id . '/edit');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        $images = TentTypeImage::forType($id);

        try {
            TentType::delete($id);
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this tent type is referenced by tents or other data.');
            $this->redirect('/admin/tent-types');
        }

        foreach ($images as $image) {
            $file = $this->localPath($image['image_path']);
            if ($file !== null && is_file($file)) {
                @unlink($file);
            }
        }

        set_flash('success', 'Tent type deleted.');
        $this->redirect('/admin/tent-types');
    }

    public function destroyImage(int $typeId, int $imageId): void
    {
        $this->requireCsrf();

        $image = TentTypeImage::find($imageId);

        if (!$image || (int) $image['tent_type_id'] !== $typeId) {
            set_flash('error', 'Image not found for this tent type.');
            $this->redirect('/admin/tent-types/' . $typeId . '/edit');
        }

        $file = $this->localPath($image['image_path']);
        if ($file !== null && is_file($file)) {
            @unlink($file);
        }

        TentTypeImage::delete($imageId);
        set_flash('success', 'Image removed.');
        $this->redirect('/admin/tent-types/' . $typeId . '/edit');
    }

    private function handleUploads(int $tentTypeId, array $files): void
    {
        if (($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $uploaded = 0;

        if (is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($this->storeOne($tentTypeId, [
                    'name' => $files['name'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'size' => $files['size'][$i],
                    'error' => $files['error'][$i],
                ])) {
                    $uploaded++;
                }
            }
        } elseif ($this->storeOne($tentTypeId, $files)) {
            $uploaded++;
        }

        if ($uploaded > 0) {
            set_flash('success', $uploaded . ' image' . ($uploaded > 1 ? 's' : '') . ' uploaded.');
        }
    }

    private function storeOne(int $tentTypeId, array $file): bool
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error === UPLOAD_ERR_NO_FILE) {
            return false;
        }

        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            set_flash('error', 'Image "' . e((string) ($file['name'] ?? '')) . '" is too large (PHP upload limit).');
            return false;
        }

        if ($error !== UPLOAD_ERR_OK) {
            set_flash('error', 'Upload failed for "' . e((string) ($file['name'] ?? '')) . '". Please try again.');
            return false;
        }

        if ((int) ($file['size'] ?? 0) > 4 * 1024 * 1024) {
            set_flash('error', 'Image "' . e((string) ($file['name'] ?? '')) . '" must be smaller than 4MB.');
            return false;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file((string) $file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
        ];

        if (!isset($allowed[$mime])) {
            set_flash('error', 'Image "' . e((string) ($file['name'] ?? '')) . '" must be JPG, PNG, WEBP or AVIF.');
            return false;
        }

        $dir = APP_ROOT . '/public/assets/images/tent_uploads/' . $tentTypeId;

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $tentTypeId . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

        if (!move_uploaded_file((string) $file['tmp_name'], $dir . '/' . $filename)) {
            set_flash('error', 'Could not store the uploaded image. Please try again.');
            return false;
        }

        $nextOrder = TentTypeImage::db()->fetch(
            'SELECT COALESCE(MAX(`sort_order`) + 1, 0) AS n FROM `tent_type_images` WHERE `tent_type_id` = ?',
            [$tentTypeId]
        );

        TentTypeImage::create([
            'tent_type_id' => $tentTypeId,
            'image_path' => '/assets/images/tent_uploads/' . $tentTypeId . '/' . $filename,
            'sort_order' => (int) ($nextOrder['n'] ?? 0),
        ]);

        return true;
    }

    private function localPath(string $imagePath): ?string
    {
        if (!str_starts_with($imagePath, '/assets/images/tent_uploads/')) {
            return null;
        }

        return APP_ROOT . '/public' . $imagePath;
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