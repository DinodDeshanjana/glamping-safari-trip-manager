<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Season' : 'New Season' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/seasonal-pricing/' . (int) $item['id'] . '/update' : '/admin/seasonal-pricing/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="season_name" class="block text-sm font-medium mb-1">Season name *</label>
            <input type="text" id="season_name" name="season_name" required value="<?= e($item['season_name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label for="start_date" class="block text-sm font-medium mb-1">Start date *</label>
                <input type="date" id="start_date" name="start_date" required value="<?= e($item['start_date'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium mb-1">End date *</label>
                <input type="date" id="end_date" name="end_date" required value="<?= e($item['end_date'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="multiplier" class="block text-sm font-medium mb-1">Multiplier *</label>
                <input type="number" id="multiplier" name="multiplier" min="0.01" max="5" step="0.01" required
                       value="<?= e($item['multiplier'] ?? '1.00') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                <p class="text-xs text-stone-400 mt-1">e.g. 1.15 for +15%, 0.90 for -10%</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/seasonal-pricing') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>