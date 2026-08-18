<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Safari Packages</h1>
        <a href="<?= url('/admin/safari-packages/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3"></th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Time slot</th>
                <th class="px-4 py-3">Duration</th>
                <th class="px-4 py-3 text-right">Price/person</th>
                <th class="px-4 py-3">Description</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3">
                        <img src="<?= safari_package_image((int) $item['id']) ?? url('/assets/images/Tent/279124493.jpg') ?>" alt=""
                             class="w-14 h-10 rounded-lg object-cover">
                    </td>
                    <td class="px-4 py-3 font-semibold"><?= e($item['name']) ?></td>
                    <td class="px-4 py-3">
                        <?php if (!empty($item['slot_name'])): ?>
                            <span class="bg-safari-50 text-safari-700 text-xs font-bold px-2.5 py-1 rounded-full"><?= e($item['slot_name']) ?></span>
                        <?php else: ?>
                            <span class="text-stone-400">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3"><?= e($item['duration']) ?></td>
                    <td class="px-4 py-3 text-right"><?= lkr($item['base_price_per_person']) ?></td>
                    <td class="px-4 py-3 text-stone-500 max-w-md"><?= e($item['description']) ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/safari-packages/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <form method="post" action="<?= url('/admin/safari-packages/' . (int) $item['id'] . '/delete') ?>" class="inline"
                              onsubmit="return confirm('Delete this package?');">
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