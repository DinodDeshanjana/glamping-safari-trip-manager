<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Seasonal Pricing</h1>
        <a href="<?= url('/admin/seasonal-pricing/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Season</th>
                <th class="px-4 py-3">Start</th>
                <th class="px-4 py-3">End</th>
                <th class="px-4 py-3 text-right">Multiplier</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold"><?= e($item['season_name']) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($item['start_date'])) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($item['end_date'])) ?></td>
                    <td class="px-4 py-3 text-right font-bold <?= (float) $item['multiplier'] >= 1 ? 'text-emerald-700' : 'text-sky-700' ?>">
                        <?= number_format((float) $item['multiplier'], 2) ?>x
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/seasonal-pricing/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/seasonal-pricing/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this season?');">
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