<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\MealPlan;
use App\Models\MealTime;

class MealPlanController extends Controller
{
    public function index(): void
    {
        $this->view('admin/meal_plans/index', [
            'pageTitle' => 'Meal Plans',
            'items' => MealPlan::allWithMealTime('name ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/meal_plans/form', [
            'pageTitle' => 'New Meal Plan',
            'item' => null,
            'mealTimes' => MealTime::allWithRange(),
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();

        $data = $this->sanitize($_POST);

        if ($this->fails($data)) {
            $this->redirect('/admin/meal-plans/create');
        }

        MealPlan::create($data);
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
            'mealTimes' => MealTime::allWithRange(),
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
        set_flash('success', 'Meal plan updated.');
        $this->redirect('/admin/meal-plans');
    }

    public function destroy(int $id): void
    {
        $this->requireCsrf();

        try {
            MealPlan::delete($id);
            set_flash('success', 'Meal plan deleted.');
        } catch (\PDOException $e) {
            set_flash('error', 'Cannot delete: this meal plan is referenced by bookings or other data.');
        }
        $this->redirect('/admin/meal-plans');
    }

    private function sanitize(array $input): array
    {
        $mealTimeId = (int) ($input['meal_time_id'] ?? 0);

        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'plan_type' => ($input['plan_type'] ?? '') === 'one_time' ? 'one_time' : 'recurring',
            'base_price_per_person' => max(0, (float) ($input['base_price_per_person'] ?? 0)),
            'description' => trim((string) ($input['description'] ?? '')),
            'meal_time_id' => $mealTimeId > 0 ? $mealTimeId : null,
        ];
    }

    private function fails(array $data): bool
    {
        if ($data['name'] === '') {
            set_flash('error', 'Name is required.');
            return true;
        }

        if ($data['meal_time_id'] !== null && !MealTime::find($data['meal_time_id'])) {
            set_flash('error', 'Please select a valid meal time.');
            return true;
        }

        return false;
    }
}