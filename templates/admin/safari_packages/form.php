<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Safari Package' : 'New Safari Package' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/safari-packages/' . (int) $item['id'] . '/update' : '/admin/safari-packages/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Name *</label>
            <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="duration" class="block text-sm font-medium mb-1">Duration</label>
                <input type="text" id="duration" name="duration" placeholder="e.g. 3 Hours" value="<?= e($item['duration'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="base_price_per_person" class="block text-sm font-medium mb-1">Base price per person *</label>
                <input type="number" id="base_price_per_person" name="base_price_per_person" min="0" step="0.01" required
                       value="<?= e($item['base_price_per_person'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea id="description" name="description" rows="3" class="w-full border border-stone-300 rounded-lg px-3 py-2"><?= e($item['description'] ?? '') ?></textarea>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/safari-packages') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>