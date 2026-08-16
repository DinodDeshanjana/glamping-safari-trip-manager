<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Tent Types</h1>
        <a href="<?= url('/admin/tent-types/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Capacity</th>
                <th class="px-4 py-3">AC</th>
                <th class="px-4 py-3">Private bath</th>
                <th class="px-4 py-3">Pool</th>
                <th class="px-4 py-3 text-right">Base price/night</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold"><?= e($item['name']) ?></td>
                    <td class="px-4 py-3"><?= (int) $item['capacity'] ?></td>
                    <td class="px-4 py-3"><?= (int) $item['has_ac'] ? '✓' : '—' ?></td>
                    <td class="px-4 py-3"><?= (int) $item['has_private_bath'] ? '✓' : '—' ?></td>
                    <td class="px-4 py-3"><?= (int) $item['has_private_pool'] ? '✓' : '—' ?></td>
                    <td class="px-4 py-3 text-right"><?= lkr($item['base_price_per_night']) ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/tent-types/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/tent-types/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this tent type?');">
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