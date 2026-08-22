<?php
/**
 * Modern Safari Manager / Operations Dashboard
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$statusColors = [
    'scheduled' => 'bg-amber-50 text-amber-800 border-amber-200',
    'assigned' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'ready' => 'bg-sky-50 text-sky-700 border-sky-200',
    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$totalLabel = 'Today\'s Scheduled Safaris';
switch ($mode) {
    case 'all':
        $totalLabel = 'All Scheduled Safaris';
        break;
    case 'upcoming':
        $totalLabel = 'Upcoming Safaris';
        break;
    case 'date':
        $totalLabel = 'Safaris on ' . format_date($viewDate ?? '');
        break;
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">pets</span>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Safari Dispatch &amp; Operations</h1>
                    <p class="text-sm sm:text-base text-slate-500 font-medium mt-0.5">Assign naturalist guides, manage 4x4 safari fleet, and monitor live game drives</p>
                </div>
            </div>

            <!-- Date & Mode Filters -->
            <div class="flex flex-wrap items-center gap-2.5">
                <form method="get" action="<?= url('/staff/safari_manager') ?>" class="flex items-center gap-2">
                    <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-full px-4 py-2 text-sm font-bold text-[#0F172A] bg-[#F8FAFC] outline-none shadow-xs">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-4 py-2 rounded-full text-sm font-bold transition-all shadow-xs">Filter</button>
                </form>
                
                <div class="flex items-center gap-1 bg-[#F8FAFC] p-1.5 rounded-full border border-[#E2E8F0]">
                    <a href="<?= url('/staff/safari_manager?date=today') ?>"
                       class="px-4 py-1.5 rounded-full text-sm font-bold transition-all <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C]' ?>">Today</a>
                    <a href="<?= url('/staff/safari_manager?date=upcoming') ?>"
                       class="px-4 py-1.5 rounded-full text-sm font-bold transition-all <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C]' ?>">Upcoming</a>
                    <a href="<?= url('/staff/safari_manager?date=all') ?>"
                       class="px-4 py-1.5 rounded-full text-sm font-bold transition-all <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C]' ?>">All</a>
                </div>
            </div>
        </div>

        <!-- KPI Operational Cards (4-Grid) -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider"><?= $totalLabel ?></span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">explore</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#0F172A] mt-2"><?= (int) $stats['total'] ?></div>
                <div class="text-xs font-medium text-slate-400 mt-1">Scheduled game drives</div>
            </div>

            <div data-reveal data-reveal-delay="50" class="bg-white rounded-2xl p-5 border border-[#FED7AA] bg-[#FFF7ED]/25 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#C2410C] uppercase tracking-wider">Pending Assignment</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#C2410C] mt-2"><?= (int) $stats['pending'] ?></div>
                <div class="text-xs font-bold text-[#C2410C] mt-1">Requires guide &amp; jeep pairing</div>
            </div>

            <div data-reveal data-reveal-delay="100" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Fully Assigned</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-emerald-600 mt-2"><?= (int) $stats['assigned'] ?></div>
                <div class="text-xs font-medium text-slate-400 mt-1">Ready for departure</div>
            </div>

            <a href="<?= url('/staff/safari_manager?date=upcoming') ?>" data-reveal data-reveal-delay="150" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Queue (Today+)</span>
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">queue</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#0F172A] mt-2"><?= (int) $stats['unassigned'] ?></div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-1 flex items-center gap-1">
                    <span>View Assignment Queue</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

        </div>

        <!-- Guides & Vehicles Operational Status -->
        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Guide Team -->
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-[#FFFBF5] to-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">person_search</span>
                        </div>
                        <h3 class="font-black text-sm text-[#0F172A]">Naturalist Guides Team (<?= (int) $stats['guides'] ?>)</h3>
                    </div>
                    <a href="<?= url('/staff/safari_manager/guides') ?>" class="text-xs font-bold text-[#C2410C] hover:underline">Manage Guides &rarr;</a>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <?php if ($guides === []): ?>
                        <p class="p-8 text-center text-slate-400">No guides registered yet.</p>
                    <?php else: ?>
                        <?php foreach ($guides as $guide): ?>
                            <?php $busyToday = in_array((int) $guide['id'], $busyGuideIdsToday, true); ?>
                            <div class="p-4 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-sm"><?= e($guide['name']) ?></div>
                                    <div class="text-xs text-slate-400"><?= $guide['skill'] !== null && $guide['skill'] !== '' ? e($guide['skill']) : 'Senior Naturalist' ?></div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                                    <?= $busyToday ? '● On Drive' : '○ Available' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Vehicle Fleet -->
            <div data-reveal data-reveal-delay="120" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-emerald-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">directions_car</span>
                        </div>
                        <h3 class="font-black text-sm text-[#0F172A]">4x4 Safari Fleet (<?= (int) $stats['vehicles'] ?>)</h3>
                    </div>
                    <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="text-xs font-bold text-emerald-700 hover:underline">Manage Fleet &rarr;</a>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <?php if ($vehicles === []): ?>
                        <p class="p-8 text-center text-slate-400">No vehicles registered yet.</p>
                    <?php else: ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <?php $busyToday = in_array((int) $vehicle['id'], $busyVehicleIdsToday, true); ?>
                            <div class="p-4 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-sm"><?= e($vehicle['name']) ?></div>
                                    <div class="text-xs text-slate-400"><?= e($vehicle['type']) ?> &middot; <?= (int) $vehicle['capacity'] ?> Seats Max</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                                    <?= $busyToday ? '● On Drive' : '○ Available' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Scheduled Safaris Dispatch Stream -->
        <?php if ($grouped === []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-12 text-center">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">pets</span>
                <h3 class="font-bold text-base text-[#0F172A]">No Safaris To Assign</h3>
                <p class="text-xs text-slate-400 mt-1"><?= $mode === 'all' ? 'All safaris have been assigned or none are scheduled yet.' : 'No scheduled safaris for this view. Try "Upcoming" or "All".' ?></p>
            </div>
        <?php else: ?>
            <?php $groupIdx = 0; foreach ($grouped as $date => $safaris): ?>
                <div data-reveal data-reveal-delay="<?= ($groupIdx++ * 110) ?>" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-900 text-white">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-[#F68A1E]">calendar_month</span>
                            <h3 class="font-black text-sm"><?= e(format_date($date)) ?></h3>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-white/10 text-white border border-white/20">
                            <?= count($safaris) ?> Game Drives
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($safaris as $s): ?>
                            <div class="p-5 hover:bg-[#FFFBF5]/40 transition-colors">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></span>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                                <?= e(str_replace('_', ' ', $s['status'])) ?>
                                            </span>
                                            <span class="text-slate-400 font-medium text-xs">
                                                (<?= e($s['slot_name']) ?> Slot: <?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>)
                                            </span>
                                        </div>
                                        <div class="text-slate-500">
                                            Booking <a href="<?= url('/booking/' . (int) $s['booking_id']) ?>" class="font-mono font-bold text-[#C2410C] hover:underline"><?= e($s['booking_reference']) ?></a>
                                            &middot; <?= (int) $s['guest_count'] ?> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?> &middot; <?= e($s['tent_type_name']) ?>
                                        </div>
                                        <div class="pt-1">
                                            <?php if ($s['assignment_status'] === 'assigned'): ?>
                                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-md font-bold text-xs">
                                                    <span class="material-symbols-outlined text-[14px]">check</span>
                                                    <span><?= e($s['guide_name'] ?? 'No guide') ?> &plus; <?= e($s['vehicle_name'] ?? 'No vehicle') ?></span>
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-0.5 rounded-md font-bold text-xs">
                                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                                    <span>Pending Guide &amp; Vehicle Pairing</span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Quick Assign Form -->
                                    <form method="post" action="<?= url('/staff/safari_manager/assign/safari') ?>" class="flex flex-wrap gap-2 items-end">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Guide</label>
                                            <select name="guide_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-1.5 text-xs bg-[#F8FAFC] font-semibold text-[#0F172A] outline-none">
                                                <option value="">-- Select Guide --</option>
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
                                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Vehicle</label>
                                            <select name="vehicle_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-1.5 text-xs bg-[#F8FAFC] font-semibold text-[#0F172A] outline-none">
                                                <option value="">-- Select Jeep --</option>
                                                <?php $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? []; ?>
                                                <?php foreach ($vehicles as $vehicle): ?>
                                                    <?php $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true); ?>
                                                    <?php $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count']; ?>
                                                    <option value="<?= (int) $vehicle['id'] ?>" <?= (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'] ? 'selected' : '' ?> <?= ($isBusy || $tooSmall) ? 'disabled' : '' ?>>
                                                        <?= e($vehicle['name']) ?> (<?= (int) $vehicle['capacity'] ?> seats)<?= $isBusy ? ' - busy' : ($tooSmall ? ' - small' : '') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs transition-all">
                                            Assign
                                        </button>
                                    </form>
                                </div>

                                <!-- Status Transition Actions -->
                                <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                    <div class="flex flex-wrap gap-2 mt-3.5 pt-3 border-t border-slate-100">
                                        <?php if ($s['status'] === 'assigned'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="ready"
                                                        class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs transition-all">Mark Ready</button>
                                            </form>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="in_progress"
                                                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs transition-all">Start Drive</button>
                                            </form>
                                        <?php elseif ($s['status'] === 'ready'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="in_progress"
                                                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs transition-all">Start Drive</button>
                                            </form>
                                        <?php elseif ($s['status'] === 'in_progress'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="completed"
                                                        class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs transition-all">Complete Drive</button>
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
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>