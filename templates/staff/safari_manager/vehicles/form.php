<?php include __DIR__ . '/../../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Vehicle' : 'New Vehicle' ?></h1>

    <form method="post" action="<?= url($item ? '/staff/safari_manager/vehicles/' . (int) $item['id'] . '/update' : '/staff/safari_manager/vehicles/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium mb-1">Name *</label>
                <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" placeholder="e.g. Jeep 1" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="type" class="block text-sm font-medium mb-1">Type</label>
                <select id="type" name="type" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <?php foreach (['Jeep', 'Van', 'Bus', 'SUV', 'Other'] as $t): ?>
                        <option value="<?= e($t) ?>" <?= ($item['type'] ?? 'Jeep') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label for="capacity" class="block text-sm font-medium mb-1">Capacity (seats) *</label>
            <input type="number" id="capacity" name="capacity" required min="1" value="<?= (int) ($item['capacity'] ?? 4) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>