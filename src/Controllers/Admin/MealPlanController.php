<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\MealPlan;

class MealPlanController extends Controller
{
    public function index(): void
    {
        $this->view('admin/meal_plans/index', [
            'pageTitle' => 'Meal Plans',
            'items' => MealPlan::all('name ASC'),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/meal_plans/form', [
            'pageTitle' => 'New Meal Plan',
            'item' => null,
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
        MealPlan::delete($id);
        set_flash('success', 'Meal plan deleted.');
        $this->redirect('/admin/meal-plans');
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim((string) ($input['name'] ?? '')),
            'plan_type' => ($input['plan_type'] ?? '') === 'one_time' ? 'one_time' : 'recurring',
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