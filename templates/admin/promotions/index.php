<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Promotions</h1>
        <a href="<?= url('/admin/promotions/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Code</th>
                <th class="px-4 py-3">Discount</th>
                <th class="px-4 py-3">Valid from</th>
                <th class="px-4 py-3">Valid to</th>
                <th class="px-4 py-3">Min nights</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-mono font-bold text-safari-700"><?= e($item['code']) ?></td>
                    <td class="px-4 py-3"><?= $item['discount_type'] === 'percent' ? e($item['value']) . '%' : lkr($item['value']) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($item['valid_from'])) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($item['valid_to'])) ?></td>
                    <td class="px-4 py-3"><?= (int) $item['min_nights'] ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/promotions/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/promotions/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this promotion?');">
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