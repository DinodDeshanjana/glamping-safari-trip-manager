<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Promotion ' . e($item['code']) : 'New Promotion' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/promotions/' . (int) $item['id'] . '/update' : '/admin/promotions/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label for="code" class="block text-sm font-medium mb-1">Code *</label>
                <input type="text" id="code" name="code" required value="<?= e($item['code'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2 uppercase">
            </div>
            <div>
                <label for="discount_type" class="block text-sm font-medium mb-1">Discount type</label>
                <select id="discount_type" name="discount_type" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <option value="percent" <?= ($item['discount_type'] ?? 'percent') === 'percent' ? 'selected' : '' ?>>Percent (%)</option>
                    <option value="fixed" <?= ($item['discount_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Fixed (LKR)</option>
                </select>
            </div>
            <div>
                <label for="value" class="block text-sm font-medium mb-1">Value *</label>
                <input type="number" id="value" name="value" min="0.01" step="0.01" required
                       value="<?= e($item['value'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label for="valid_from" class="block text-sm font-medium mb-1">Valid from *</label>
                <input type="date" id="valid_from" name="valid_from" required value="<?= e($item['valid_from'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="valid_to" class="block text-sm font-medium mb-1">Valid to *</label>
                <input type="date" id="valid_to" name="valid_to" required value="<?= e($item['valid_to'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="min_nights" class="block text-sm font-medium mb-1">Min nights</label>
                <input type="number" id="min_nights" name="min_nights" min="1" value="<?= e($item['min_nights'] ?? 1) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/promotions') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>