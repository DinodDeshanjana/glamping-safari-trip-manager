<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Meal Plans</h1>
        <a href="<?= url('/admin/meal-plans/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Meal time</th>
                <th class="px-4 py-3 text-right">Price/person</th>
                <th class="px-4 py-3">Description</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold"><?= e($item['name']) ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded text-xs <?= $item['plan_type'] === 'recurring' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' ?>">
                            <?= e($item['plan_type']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <?php if (!empty($item['meal_name'])): ?>
                            <span class="bg-safari-50 text-safari-700 text-xs font-bold px-2.5 py-1 rounded-full"><?= e($item['meal_name']) ?></span>
                        <?php else: ?>
                            <span class="text-stone-400">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right"><?= (float) $item['base_price_per_person'] > 0 ? lkr($item['base_price_per_person']) : '<span class="text-stone-400">flag</span>' ?></td>
                    <td class="px-4 py-3 text-stone-500 max-w-md"><?= e($item['description']) ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/meal-plans/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/meal-plans/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this meal plan?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-red-600 hover:underline font-semibold text-xs ml-2">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>