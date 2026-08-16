<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Tents</h1>
        <a href="<?= url('/admin/tents/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Capacity</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-mono font-bold text-safari-700"><?= e($item['tent_number']) ?></td>
                    <td class="px-4 py-3"><?= e($item['type_name']) ?></td>
                    <td class="px-4 py-3"><?= (int) $item['capacity'] ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            <?= $item['status'] === 'available' ? 'bg-emerald-100 text-emerald-800'
                                : ($item['status'] === 'maintenance' ? 'bg-amber-100 text-amber-800' : 'bg-stone-200 text-stone-600') ?>">
                            <?= e($item['status']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/tents/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/tents/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this tent?');">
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