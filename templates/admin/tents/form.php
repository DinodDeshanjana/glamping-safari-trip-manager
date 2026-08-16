<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Tent ' . e($item['tent_number']) : 'New Tent' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/tents/' . (int) $item['id'] . '/update' : '/admin/tents/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="tent_number" class="block text-sm font-medium mb-1">Tent number *</label>
                <input type="text" id="tent_number" name="tent_number" required value="<?= e($item['tent_number'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2 uppercase">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium mb-1">Status</label>
                <select id="status" name="status" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <?php foreach (['available', 'maintenance', 'occupied'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($item['status'] ?? 'available') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label for="tent_type_id" class="block text-sm font-medium mb-1">Tent type *</label>
            <select id="tent_type_id" name="tent_type_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                <?php foreach ($types as $type): ?>
                    <option value="<?= (int) $type['id'] ?>" <?= (int) ($item['tent_type_id'] ?? 0) === (int) $type['id'] ? 'selected' : '' ?>>
                        <?= e($type['name']) ?> (capacity <?= (int) $type['capacity'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/tents') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>