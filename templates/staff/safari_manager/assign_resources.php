<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/safari_manager') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>

    <div class="flex items-center justify-between mt-4 mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Assign Resources - <?= e($booking['booking_reference']) ?></h1>
        <form method="post" action="<?= url('/staff/safari_manager/assign/booking') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
                ⚡ Auto-Assign All
            </button>
        </form>
    </div>

    <p class="text-sm text-stone-500 mb-6">
        Booking: <?= e($booking['tent_type_name']) ?> (<?= e($booking['tent_number']) ?>) -
        <?= e(format_date($booking['check_in'])) ?> to <?= e(format_date($booking['check_out'])) ?>.
        Auto-assign finds the first free guide and vehicle for each safari's date and time slot.
    </p>

    <?php if ($safaris === []): ?>
        <div class="bg-stone-100 border border-stone-200 rounded-xl p-10 text-center text-stone-500">
            This booking has no safaris.
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($safaris as $s): ?>
                <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="text-sm">
                            <p class="font-bold text-safari-800"><?= e($s['package_name']) ?></p>
                            <p class="text-xs text-stone-500 mt-1">
                                <?= e(format_date($s['safari_date'])) ?> - <?= e($s['slot_name']) ?> slot
                                (<?= e(substr((string) $s['start_time'], 0, 5)) ?>-<?= e(substr((string) $s['end_time'], 0, 5)) ?>)
                                &middot; <?= (int) $s['guest_count'] ?> guests
                            </p>
                            <p class="text-xs mt-2">
                                <?php if ($s['assignment_status'] === 'assigned'): ?>
                                    <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded">✓ <?= e($s['guide_name'] ?? '') ?> + <?= e($s['vehicle_name'] ?? '') ?></span>
                                <?php else: ?>
                                    <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded">⏳ Pending</span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <form method="post" action="<?= url('/staff/safari_manager/assign/safari') ?>" class="flex gap-2 items-end">
                            <?= csrf_field() ?>
                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-1">Guide</label>
                                <select name="guide_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                                    <option value="">-- Select --</option>
                                    <?php $busyGuidesIds = $busyGuides[(int) $s['id']] ?? []; ?>
                                    <?php foreach ($guides as $guide): ?>
                                        <?php $isBusy = in_array((int) $guide['id'], $busyGuidesIds, true); ?>
                                        <option value="<?= (int) $guide['id'] ?>" <?= (int) ($s['guide_id'] ?? 0) === (int) $guide['id'] ? 'selected' : '' ?> <?= $isBusy ? 'disabled' : '' ?>>
                                            <?= e($guide['name']) ?><?= $isBusy ? ' (busy)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-1">Vehicle</label>
                                <select name="vehicle_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                                    <option value="">-- Select --</option>
                                    <?php $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? []; ?>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                        <?php $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true); ?>
                                        <?php $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count']; ?>
                                        <option value="<?= (int) $vehicle['id'] ?>" <?= (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'] ? 'selected' : '' ?> <?= ($isBusy || $tooSmall) ? 'disabled' : '' ?>>
                                            <?= e($vehicle['name']) ?> (<?= (int) $vehicle['capacity'] ?> seats)<?= $isBusy ? ' - busy' : ($tooSmall ? ' - too small' : '') ?>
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
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>