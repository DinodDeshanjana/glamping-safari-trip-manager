<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Meal Plan' : 'New Meal Plan' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/meal-plans/' . (int) $item['id'] . '/update' : '/admin/meal-plans/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Name *</label>
            <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="plan_type" class="block text-sm font-medium mb-1">Plan type</label>
                <select id="plan_type" name="plan_type" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <option value="recurring" <?= ($item['plan_type'] ?? 'recurring') === 'recurring' ? 'selected' : '' ?>>Recurring (per night)</option>
                    <option value="one_time" <?= ($item['plan_type'] ?? '') === 'one_time' ? 'selected' : '' ?>>One-time</option>
                </select>
            </div>
            <div>
                <label for="base_price_per_person" class="block text-sm font-medium mb-1">Base price per person</label>
                <input type="number" id="base_price_per_person" name="base_price_per_person" min="0" step="0.01"
                       value="<?= e($item['base_price_per_person'] ?? '0') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                <p class="text-xs text-stone-400 mt-1">Use 0 for dietary flags (Vegetarian/Vegan/Kids).</p>
            </div>
        <div>
                <label for="meal_time_id" class="block text-sm font-medium mb-1">Meal time</label>
                <select id="meal_time_id" name="meal_time_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <option value="">-- Not a fixed meal --</option>
                    <?php foreach ($mealTimes as $mt): ?>
                        <option value="<?= (int) $mt['id'] ?>" <?= (int) ($item['meal_time_id'] ?? 0) === (int) $mt['id'] ? 'selected' : '' ?>>
                            <?= e($mt['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-stone-400 mt-1">Leave empty for multi-meal plans (e.g. Full Board) or dietary flags.</p>
            </div>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea id="description" name="description" rows="3" class="w-full border border-stone-300 rounded-lg px-3 py-2"><?= e($item['description'] ?? '') ?></textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/meal-plans') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>