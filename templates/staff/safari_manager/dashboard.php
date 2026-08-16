<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-2">Safari Manager Dashboard</h1>
    <p class="text-sm text-stone-500 mb-8">Assign guides and vehicles to scheduled safaris, grouped by date.</p>

    <?php if ($grouped === []): ?>
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center">
            <div class="text-5xl mb-3">🐘</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">No safaris to assign</h2>
            <p class="text-stone-500">All safaris have been assigned or none are scheduled yet.</p>
        </div>
    <?php else: ?>
        <?php foreach ($grouped as $date => $safaris): ?>
            <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mb-8">
                <div class="bg-safari-700 text-white px-5 py-3 font-bold">
                    🗓 <?= e(format_date($date)) ?> - <?= count($safaris) ?> safari(s)
                </div>
                <div class="divide-y divide-stone-100">
                    <?php foreach ($safaris as $s): ?>
                        <div class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="text-sm">
                                    <p class="font-bold text-safari-800">
                                        <?= e($s['package_name']) ?>
                                        <span class="font-normal text-stone-500 text-xs">(<?= e($s['slot_name']) ?> slot <?= e(substr((string) $s['start_time'], 0, 5)) ?>-<?= e(substr((string) $s['end_time'], 0, 5)) ?>)</span>
                                    </p>
                                    <p class="text-xs text-stone-500 mt-1">
                                        Booking <a href="<?= url('/staff/safari_manager/assign/' . (int) $s['booking_id']) ?>" class="text-safari-600 font-mono hover:underline"><?= e($s['booking_reference']) ?></a>
                                        &middot; <?= (int) $s['guest_count'] ?> guests &middot; <?= e($s['tent_type_name']) ?> guest
                                    </p>
                                    <p class="text-xs mt-2">
                                        <?php if ($s['assignment_status'] === 'assigned'): ?>
                                            <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded">✓ <?= e($s['guide_name'] ?? 'No guide') ?> + <?= e($s['vehicle_name'] ?? 'No vehicle') ?></span>
                                        <?php else: ?>
                                            <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded">⏳ Pending assignment</span>
                                        <?php endif; ?>
                                    </p>
                                </div>

                                <form method="post" action="<?= url('/staff/safari_manager/assign/safari') ?>" class="flex flex-wrap gap-2 items-end">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                    <div>
                                        <label class="block text-xs font-medium text-stone-500 mb-1">Guide</label>
                                        <select name="guide_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                                            <option value="">-- Select --</option>
                                            <?php foreach ($guides as $guide): ?>
                                                <option value="<?= (int) $guide['id'] ?>" <?= (int) ($s['guide_id'] ?? 0) === (int) $guide['id'] ? 'selected' : '' ?>>
                                                    <?= e($guide['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-stone-500 mb-1">Vehicle</label>
                                        <select name="vehicle_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                                            <option value="">-- Select --</option>
                                            <?php foreach ($vehicles as $vehicle): ?>
                                                <option value="<?= (int) $vehicle['id'] ?>" <?= (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'] ? 'selected' : '' ?>>
                                                    <?= e($vehicle['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                        Assign
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>