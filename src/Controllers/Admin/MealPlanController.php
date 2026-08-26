<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\MealPlan;
use App\Models\MealPlanImage;

class MealPlanController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));

        $this->view('admin/meal_plans/index', [
            'pageTitle' => 'Meal Plans',
            'items' => MealPlan::allWithMealTime('name ASC', $q !== '' ? $q : null),
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->view('admin/meal_plans/form', [
            'pageTitle' => 'New Meal Plan',
            'item' => null,
            'images' => [],
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/meal-plans/create');
        }

        $id = MealPlan::create($data);
        $this->handleUploads((int) $id, $_FILES['images'] ?? []);
        set_flash('success', 'Meal plan created.');
        $this->redirect('/admin/meal-plans');
    }

    public function edit(int $id): void
    {
        $item = MealPlan::find($id);

        if (!$item) {
            set_flash('error', 'Meal plan not found.');
            $this->redirect('/admin/meal-plans');
        }

        $this->view('admin/meal_plans/form', [
            'pageTitle' => 'Edit ' . $item['name'],
            'item' => $item,
            'images' => MealPlanImage::forPlan($id),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireCsrf();

        if (!MealPlan::find($id)) {
            set_flash('error', 'Meal plan not found.');
            $this->redirect('/admin/meal-plans');
        }

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/meal-plans/' . $id . '/edit');
        }

        MealPlan::update($id, $data);
        $this->handleUploads($id, $_FILES['images'] ?? []);
        set_flash('success', 'Meal plan updated.');
        $this->redirect('/admin/meal-plans/' . $id . '/edit');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        $images = MealPlanImage::forPlan($id);

        try {
            MealPlan::delete($id);
            set_flash('success', 'Meal plan deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this meal plan is referenced by bookings or other data.');
            $this->redirect('/admin/meal-plans');
        }

        foreach ($images as $image) {
            $file = $this->localPath($image['image_path']);
            if ($file !== null && is_file($file)) {
                @unlink($file);
            }
        }

        $this->redirect('/admin/meal-plans');
    }

    public function destroyImage(int $planId, int $imageId): void
    {
        $this->requireCsrf();

        $image = MealPlanImage::find($imageId);

        if (!$image || (int) $image['meal_plan_id'] !== $planId) {
            set_flash('error', 'Image not found for this meal plan.');
            $this->redirect('/admin/meal-plans/' . $planId . '/edit');
        }

        $file = $this->localPath($image['image_path']);
        if ($file !== null && is_file($file)) {
            @unlink($file);
        }

        MealPlanImage::delete($imageId);
        set_flash('success', 'Image removed.');
        $this->redirect('/admin/meal-plans/' . $planId . '/edit');
    }

    private function handleUploads(int $planId, array $files): void
    {
        if (($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return;
        }

        $uploaded = 0;

        if (is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($this->storeOne($planId, [
                    'name' => $files['name'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'size' => $files['size'][$i],
                    'error' => $files['error'][$i],
                ])) {
                    $uploaded++;
                }
            }
        } elseif ($this->storeOne($planId, $files)) {
            $uploaded++;
        }

        if ($uploaded > 0) {
            set_flash('success', $uploaded . ' image' . ($uploaded > 1 ? 's' : '') . ' uploaded.');
        }
    }

    private function storeOne(int $planId, array $file): bool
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

        $dir = APP_ROOT . '/public/assets/images/meal_plan_uploads/' . $planId;

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $planId . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];

        if (!move_uploaded_file((string) $file['tmp_name'], $dir . '/' . $filename)) {
            set_flash('error', 'Could not store the uploaded image. Please try again.');
            return false;
        }

        $nextOrder = MealPlanImage::db()->fetch(
            'SELECT COALESCE(MAX(`sort_order`) + 1, 0) AS n FROM `meal_plan_images` WHERE `meal_plan_id` = ?',
            [$planId]
        );

        MealPlanImage::create([
            'meal_plan_id' => $planId,
            'image_path' => '/assets/images/meal_plan_uploads/' . $planId . '/' . $filename,
            'sort_order' => (int) ($nextOrder['n'] ?? 0),
        ]);

        return true;
    }

    private function localPath(string $imagePath): ?string
    {
        if (!str_starts_with($imagePath, '/assets/images/meal_plan_uploads/')) {
            return null;
        }

        return APP_ROOT . '/public' . $imagePath;
    }

    private function sanitize(array $input): array
    {
        $mealType = trim((string) ($input['meal_type'] ?? 'Breakfast'));
        if (!in_array($mealType, ['Breakfast', 'Lunch', 'Dinner'], true)) {
            $mealType = 'Breakfast';
        }

        $startTime = trim((string) ($input['start_time'] ?? '07:00'));
        if (strlen($startTime) === 5) {
            $startTime .= ':00';
        } elseif (strlen($startTime) !== 8) {
            $startTime = '07:00:00';
        }

        $endTime = trim((string) ($input['end_time'] ?? '09:00'));
        if (strlen($endTime) === 5) {
            $endTime .= ':00';
        } elseif (strlen($endTime) !== 8) {
            $endTime = '09:00:00';
        }

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'meal_type' => $mealType,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'plan_type' => ($input['plan_type'] ?? '') === 'one_time' ? 'one_time' : 'recurring',
            'base_price_per_person' => max(0, (float) ($input['base_price_per_person'] ?? 0)),
            'description' => trim((string) ($input['description'] ?? '')),
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['name'] === '') {
            set_flash('error', 'Plan Name is required.');
            return true;
        }

        if (!in_array($data['meal_type'], ['Breakfast', 'Lunch', 'Dinner'], true)) {
            set_flash('error', 'Please select a valid meal type (Breakfast, Lunch, or Dinner).');
            return true;
        }

        if (empty($data['start_time']) || empty($data['end_time'])) {
            set_flash('error', 'Both start time and end time are required.');
            return true;
        }

        if ($data['end_time'] <= $data['start_time']) {
            set_flash('error', 'Serving End Time must be later than Start Time.');
            return true;
        }

        return false;
    }
}