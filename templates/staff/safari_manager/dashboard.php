<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$statusColors = [
    'scheduled' => 'bg-stone-100 text-stone-600',
    'assigned' => 'bg-amber-100 text-amber-800',
    'ready' => 'bg-sky-100 text-sky-800',
    'in_progress' => 'bg-emerald-100 text-emerald-800',
    'completed' => 'bg-emerald-600 text-white',
    'cancelled' => 'bg-red-100 text-red-800',
];
$totalLabel = match ($mode) {
    'all' => 'All safaris',
    'upcoming' => 'Upcoming safaris',
    'date' => 'Safaris on ' . format_date($viewDate),
    default => 'Today\'s safaris',
};
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-2">Safari Manager Dashboard</h1>
    <p class="text-sm text-stone-500 mb-8">Assign guides and vehicles to scheduled safaris, and manage your fleet & guide team.</p>

    <div class="bg-white rounded-xl shadow border border-stone-200 p-4 mb-6">
        <div class="flex flex-wrap items-center gap-3">
            <form method="get" action="<?= url('/staff/safari_manager') ?>" class="flex items-center gap-2">
                <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                       class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">Show</button>
            </form>
            <?php if ($viewDate !== null): ?>
                <a href="<?= url('/staff/safari_manager?date=' . date('Y-m-d', strtotime($viewDate . ' -1 day'))) ?>"
                   class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">&larr; Previous</a>
                <a href="<?= url('/staff/safari_manager?date=' . date('Y-m-d', strtotime($viewDate . ' +1 day'))) ?>"
                   class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">Next &rarr;</a>
            <?php endif; ?>
            <span class="hidden sm:block h-6 w-px bg-stone-200"></span>
            <a href="<?= url('/staff/safari_manager?date=today') ?>"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $mode === 'today' ? 'bg-safari-600 text-white border-safari-600' : 'bg-white text-stone-600 border-stone-300 hover:border-safari-400' ?>">Today</a>
            <a href="<?= url('/staff/safari_manager?date=upcoming') ?>"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $mode === 'upcoming' ? 'bg-safari-600 text-white border-safari-600' : 'bg-white text-stone-600 border-stone-300 hover:border-safari-400' ?>">Upcoming</a>
            <a href="<?= url('/staff/safari_manager?date=all') ?>"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $mode === 'all' ? 'bg-safari-600 text-white border-safari-600' : 'bg-white text-stone-600 border-stone-300 hover:border-safari-400' ?>">All</a>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase"><?= $totalLabel ?></p>
            <p class="text-2xl font-bold text-safari-700"><?= (int) $stats['total'] ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Pending assignment</p>
            <p class="text-2xl font-bold text-amber-700"><?= (int) $stats['pending'] ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Assigned</p>
            <p class="text-2xl font-bold text-emerald-700"><?= (int) $stats['assigned'] ?></p>
        </div>
        <a href="<?= url('/staff/safari_manager?date=upcoming') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md transition-all">
            <p class="text-xs text-stone-500 uppercase">Unassigned queue (today+)</p>
            <p class="text-2xl font-bold text-terracotta-700"><?= (int) $stats['unassigned'] ?></p>
        </a>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 mb-8">
        <a href="<?= url('/staff/safari_manager/guides') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-stone-500 uppercase">Guides</p>
                <span class="material-symbols-outlined text-[20px] text-safari-600">person_search</span>
            </div>
            <p class="text-2xl font-bold text-safari-700"><?= (int) $stats['guides'] ?></p>
            <p class="text-xs text-stone-500 mt-1"><?= (int) $stats['guidesBusy'] ?> on safari today · Manage team →</p>
        </a>
        <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs text-stone-500 uppercase">Vehicles</p>
                <span class="material-symbols-outlined text-[20px] text-safari-600">directions_car</span>
            </div>
            <p class="text-2xl font-bold text-safari-700"><?= (int) $stats['vehicles'] ?></p>
            <p class="text-xs text-stone-500 mt-1"><?= (int) $stats['vehiclesBusy'] ?> on safari today · Manage fleet →</p>
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold flex items-center justify-between">
                <span>🦉 Guide Team</span>
                <a href="<?= url('/staff/safari_manager/guides') ?>" class="text-xs bg-white/20 hover:bg-white/30 px-2.5 py-1 rounded-full">Manage</a>
            </div>
            <div class="divide-y divide-stone-100">
                <?php if ($guides === []): ?>
                    <p class="px-5 py-6 text-sm text-stone-500 text-center">No guides yet — add your first guide.</p>
                <?php else: ?>
                    <?php foreach ($guides as $guide): ?>
                        <?php $busyToday = in_array((int) $guide['id'], $busyGuideIdsToday, true); ?>
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="text-sm">
                                <p class="font-bold text-safari-800"><?= e($guide['name']) ?></p>
                                <p class="text-xs text-stone-500"><?= $guide['skill'] !== null && $guide['skill'] !== '' ? e($guide['skill']) : 'General guide' ?></p>
                            </div>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full <?= $busyToday ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' ?>">
                                <?= $busyToday ? '● On safari today' : '○ Free today' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold flex items-center justify-between">
                <span>🚙 Fleet</span>
                <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="text-xs bg-white/20 hover:bg-white/30 px-2.5 py-1 rounded-full">Manage</a>
            </div>
            <div class="divide-y divide-stone-100">
                <?php if ($vehicles === []): ?>
                    <p class="px-5 py-6 text-sm text-stone-500 text-center">No vehicles yet — add your first vehicle.</p>
                <?php else: ?>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <?php $busyToday = in_array((int) $vehicle['id'], $busyVehicleIdsToday, true); ?>
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="text-sm">
                                <p class="font-bold text-safari-800"><?= e($vehicle['name']) ?></p>
                                <p class="text-xs text-stone-500"><?= e($vehicle['type']) ?> · <?= (int) $vehicle['capacity'] ?> seats</p>
                            </div>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full <?= $busyToday ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' ?>">
                                <?= $busyToday ? '● On safari today' : '○ Free today' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($grouped === []): ?>
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center">
            <div class="text-5xl mb-3">🐘</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">No safaris to assign</h2>
            <p class="text-stone-500"><?= $mode === 'all' ? 'All safaris have been assigned or none are scheduled yet.' : 'No scheduled safaris for this view. Try "Upcoming" or "All".' ?></p>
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
                                        <span class="ml-2 text-xs font-semibold px-2 py-1 rounded-full <?= $statusColors[$s['status']] ?? 'bg-stone-100 text-stone-600' ?>">
                                            <?= e(str_replace('_', ' ', $s['status'])) ?>
                                        </span>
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

                            <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-stone-100">
                                    <?php if ($s['status'] === 'assigned'): ?>
                                        <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                            <button type="submit" name="new_status" value="ready"
                                                    class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Mark Ready</button>
                                        </form>
                                        <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                            <button type="submit" name="new_status" value="in_progress"
                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Start</button>
                                        </form>
                                    <?php elseif ($s['status'] === 'ready'): ?>
                                        <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                            <button type="submit" name="new_status" value="in_progress"
                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Start</button>
                                        </form>
                                    <?php elseif ($s['status'] === 'in_progress'): ?>
                                        <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                            <button type="submit" name="new_status" value="completed"
                                                    class="bg-stone-700 hover:bg-stone-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">Complete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>