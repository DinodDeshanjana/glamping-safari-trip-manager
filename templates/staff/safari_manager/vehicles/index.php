<?php include __DIR__ . '/../../../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Vehicles</h1>
            <p class="text-sm text-stone-500 mt-1">Manage the safari fleet for assignment to scheduled safaris.</p>
        </div>
        <a href="<?= url('/staff/safari_manager/vehicles/create') ?>" class="bg-safari-600 hover:bg-safari-700 text-white font-bold px-4 py-2 rounded-lg text-sm">+ New Vehicle</a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Capacity</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php if ($items === []): ?>
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-stone-500">No vehicles yet. Add your first vehicle to start assigning safaris.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="px-4 py-3 font-bold text-safari-700"><?= e($item['name']) ?></td>
                        <td class="px-4 py-3"><?= e($item['type']) ?></td>
                        <td class="px-4 py-3"><?= (int) $item['capacity'] ?> seats</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/staff/safari_manager/vehicles/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                            <form method="post" action="<?= url('/staff/safari_manager/vehicles/' . (int) $item['id'] . '/delete') ?>" class="inline"
                                  onsubmit="return confirm('Delete this vehicle?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-red-600 hover:underline font-semibold text-xs ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>