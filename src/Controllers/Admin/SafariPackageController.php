<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\SafariPackage;
use App\Models\SafariPackageImage;

class SafariPackageController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));

        $this->view('admin/safari_packages/index', [
            'pageTitle' => 'Safari Packages',
            'items' => SafariPackage::allWithSlot('name ASC', $q !== '' ? $q : null),
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->view('admin/safari_packages/form', [
            'pageTitle' => 'New Safari Package',
            'item' => null,
            'images' => [],
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/safari-packages/create');
        }

        $id = SafariPackage::create($data);
        $this->handleUploads((int) $id, $_FILES['images'] ?? []);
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
            'images' => SafariPackageImage::forPackage($id),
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
        $this->handleUploads($id, $_FILES['images'] ?? []);
        set_flash('success', 'Safari package updated.');
        $this->redirect('/admin/safari-packages/' . $id . '/edit');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        $images = SafariPackageImage::forPackage($id);

        try {
            SafariPackage::delete($id);
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this safari package is referenced by safaris or other data.');
            $this->redirect('/admin/safari-packages');
        }

        foreach ($images as $image) {
            $file = $this->localPath($image['image_path']);
            if ($file !== null && is_file($file)) {
                @unlink($file);
            }
        }

        set_flash('success', 'Safari package deleted.');
        $this->redirect('/admin/safari-packages');
    }

    public function destroyImage(int $packageId, int $imageId): void
    {
        $this->requireCsrf();

        $image = SafariPackageImage::find($imageId);

        if (!$image || (int) $image['safari_package_id'] !== $packageId) {
            set_flash('error', 'Image not found for this safari package.');
            $this->redirect('/admin/safari-packages/' . $packageId . '/edit');
        }

        $file = $this->localPath($image['image_path']);
        if ($file !== null && is_file($file)) {
            @unlink($file);
        }

        SafariPackageImage::delete($imageId);
        set_flash('success', 'Image removed.');
        $this->redirect('/admin/safari-packages/' . $packageId . '/edit');
    }

    private function handleUploads(int $packageId, array $files): void
    {
        if (($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $uploaded = 0;

        if (is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($this->storeOne($packageId, [
                    'name' => $files['name'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'size' => $files['size'][$i],
                    'error' => $files['error'][$i],
                ])) {
                    $uploaded++;
                }
            }
        } elseif ($this->storeOne($packageId, $files)) {
            $uploaded++;
        }

        if ($uploaded > 0) {
            set_flash('success', $uploaded . ' image' . ($uploaded > 1 ? 's' : '') . ' uploaded.');
        }
    }

    private function storeOne(int $packageId, array $file): bool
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

        $dir = APP_ROOT . '/public/assets/images/safari_package_uploads/' . $packageId;

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $packageId . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

        if (!move_uploaded_file((string) $file['tmp_name'], $dir . '/' . $filename)) {
            set_flash('error', 'Could not store the uploaded image. Please try again.');
            return false;
        }

        $nextOrder = SafariPackageImage::db()->fetch(
            'SELECT COALESCE(MAX(`sort_order`) + 1, 0) AS n FROM `safari_package_images` WHERE `safari_package_id` = ?',
            [$packageId]
        );

        SafariPackageImage::create([
            'safari_package_id' => $packageId,
            'image_path' => '/assets/images/safari_package_uploads/' . $packageId . '/' . $filename,
            'sort_order' => (int) ($nextOrder['n'] ?? 0),
        ]);

        return true;
    }

    private function localPath(string $imagePath): ?string
    {
        if (!str_starts_with($imagePath, '/assets/images/safari_package_uploads/')) {
            return null;
        }

        return APP_ROOT . '/public' . $imagePath;
    }

    private function sanitize(array $input): array
    {
        $safariType = trim((string) ($input['safari_type'] ?? 'Morning'));
        if (!in_array($safariType, ['Morning', 'Evening', 'Full Day', 'Night'], true)) {
            $safariType = 'Morning';
        }

        $startTime = trim((string) ($input['start_time'] ?? '06:00'));
        if (strlen($startTime) === 5) {
            $startTime .= ':00';
        } elseif (strlen($startTime) !== 8) {
            $startTime = '06:00:00';
        }

        $endTime = trim((string) ($input['end_time'] ?? '09:00'));
        if (strlen($endTime) === 5) {
            $endTime .= ':00';
        } elseif (strlen($endTime) !== 8) {
            $endTime = '09:00:00';
        }

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'safari_type' => $safariType,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration' => trim((string) ($input['duration'] ?? '')),
            'base_price_per_person' => max(0, (float) ($input['base_price_per_person'] ?? 0)),
            'description' => trim((string) ($input['description'] ?? '')),
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['name'] === '') {
            set_flash('error', 'Package Name is required.');
            return true;
        }

        if (!in_array($data['safari_type'], ['Morning', 'Evening', 'Full Day', 'Night'], true)) {
            set_flash('error', 'Please select a valid safari type (Morning, Evening, Full Day, or Night).');
            return true;
        }

        if (empty($data['start_time']) || empty($data['end_time'])) {
            set_flash('error', 'Both start time and end time are required.');
            return true;
        }

        if ($data['end_time'] <= $data['start_time']) {
            set_flash('error', 'End Time must be later than Start Time.');
            return true;
        }

        return false;
    }
}