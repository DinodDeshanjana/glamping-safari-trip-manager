<?php
/**
 * Redesigned Operations Coordinator Dashboard â€” Modern Tablet SaaS Layout
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

include __DIR__ . '/../../layouts/header.php';

// Safe fallbacks to prevent undefined variable warnings
$safaris = $safaris ?? [];
$grouped = $grouped ?? [];
$vehicles = $vehicles ?? [];
$stats = $stats ?? [];
$chart7Days = $chart7Days ?? [];
$chart30Days = $chart30Days ?? [];
$filter = $filter ?? 'today';

$statusColors = [
    'scheduled' => 'bg-amber-50 text-amber-800 border-amber-200',
    'assigned' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'ready' => 'bg-sky-50 text-sky-700 border-sky-200',
    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$bookingStatusColors = [
    'pre_booking' => 'bg-slate-100 text-slate-600 border-slate-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'payment_verified' => 'bg-sky-50 text-sky-700 border-sky-200',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_out' => 'bg-slate-100 text-slate-600 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$slotDesignConfig = [
    'Morning' => [
        'name' => 'Morning Safari Session',
        'icon' => 'wb_twilight',
        'label' => 'Morning',
        'headerBg' => 'bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-white',
        'sectionBorder' => 'border-amber-200/90',
        'iconBox' => 'bg-amber-100 text-amber-800 border-amber-300/80',
        'pill' => 'bg-amber-50 text-amber-800 border-amber-200',
    ],
    'Evening' => [
        'name' => 'Evening Safari Session',
        'icon' => 'routine',
        'label' => 'Evening',
        'headerBg' => 'bg-gradient-to-r from-orange-500/10 via-orange-500/5 to-white',
        'sectionBorder' => 'border-orange-200/90',
        'iconBox' => 'bg-orange-100 text-orange-800 border-orange-300/80',
        'pill' => 'bg-orange-50 text-orange-800 border-orange-200',
    ],
    'Full Day' => [
        'name' => 'Full Day Safari Expedition',
        'icon' => 'wb_sunny',
        'label' => 'Full Day',
        'headerBg' => 'bg-gradient-to-r from-sky-500/10 via-sky-500/5 to-white',
        'sectionBorder' => 'border-sky-200/90',
        'iconBox' => 'bg-sky-100 text-sky-800 border-sky-300/80',
        'pill' => 'bg-sky-50 text-sky-800 border-sky-200',
    ],
    'Night' => [
        'name' => 'Night Nature Walk & Drive',
        'icon' => 'dark_mode',
        'label' => 'Night',
        'headerBg' => 'bg-gradient-to-r from-indigo-500/10 via-indigo-500/5 to-white',
        'sectionBorder' => 'border-indigo-200/90',
        'iconBox' => 'bg-indigo-100 text-indigo-800 border-indigo-300/80',
        'pill' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    ],
];

$availVehiclesCount = max(0, (int) ($stats['vehicles'] ?? 0) - (int) ($stats['vehiclesBusy'] ?? 0));

$todaySafaris = $todaySafaris ?? [];
$mealSlots = $mealSlots ?? [];
$attentionItems = $attentionItems ?? [];
$smartDefault = $smartDefault ?? false;

$nextDepartures = array_slice(array_values(array_filter($todaySafaris, static function ($s): bool {
    return !in_array((string) ($s['status'] ?? ''), ['completed', 'cancelled'], true);
})), 0, 4);
$nextDeparture = $nextDepartures[0] ?? null;

$mealSlotMeta = [
    'Breakfast' => ['icon' => 'free_breakfast', 'chip' => 'bg-amber-50 text-amber-800 border-amber-200', 'bar' => 'bg-amber-400', 'label' => 'Breakfast'],
    'Lunch' => ['icon' => 'lunch_dining', 'chip' => 'bg-sky-50 text-sky-700 border-sky-200', 'bar' => 'bg-sky-400', 'label' => 'Lunch'],
    'Dinner' => ['icon' => 'dinner_dining', 'chip' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'bar' => 'bg-indigo-400', 'label' => 'Dinner'],
];
$mealSlotMaxCovers = 1;
foreach ($mealSlots as $slot) {
    $mealSlotMaxCovers = max($mealSlotMaxCovers, (int) ($slot['guests'] ?? 0));
}

$scopeLabelMap = [
    'pending' => 'Pending pairing',
    'tomorrow' => 'Tomorrow',
    'upcoming' => 'All upcoming',
    'all' => 'All drives',
];
$scopeLabel = $scopeLabelMap[$mode] ?? ($mode === 'date' ? format_date((string) $viewDate) : 'Today');
?>

<div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1650px] mx-auto w-full flex-1">
    
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">Operations Center</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">Safari + Dining</span>
            </div>
            <p class="text-xs font-semibold text-slate-400 mt-1">
                <?= e(format_date($today)) ?> &middot; Today's safari dispatch and meal service at a glance
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/staff/operations_coordinator/daily-report?date=today') ?>" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] text-xs font-black transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">picture_as_pdf</span>
                <span>Daily Manifest</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-[#E2E8F0] hover:border-emerald-200 text-xs font-black transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[16px] text-emerald-600">directions_car</span>
                <span>4x4 Fleet</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-black transition-all shadow-md">
                <span class="material-symbols-outlined text-[16px]">restaurant</span>
                <span>Meal Operations</span>
            </a>
        </div>
    </div>

    <!-- Two primary workstreams: Safari Operations + Meal Operations -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        <!-- Safari Operations -->
        <section class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] overflow-hidden flex flex-col">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-gradient-to-r from-[#FFF7ED]/70 to-white">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/70 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">explore</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-black text-sm text-[#0F172A] font-display tracking-tight">Safari Operations</h2>
                        <p class="text-[11px] font-semibold text-slate-400">
                            Today &middot; <?= (int) ($stats['todayTotal'] ?? 0) ?> <?= (int) ($stats['todayTotal'] ?? 0) === 1 ? 'drive' : 'drives' ?> scheduled
                        </p>
                    </div>
                </div>
                <a href="<?= url('/staff/operations_coordinator?date=today#dispatch-queue') ?>"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black transition-colors shadow-xs shrink-0">
                    <span>Dispatch queue</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>

            <div class="p-4 sm:p-5 space-y-4 flex-1">
                <!-- Three action-focused numbers -->
                <div class="grid grid-cols-3 gap-2.5">
                    <a href="<?= url('/staff/operations_coordinator?date=today') ?>"
                       class="rounded-2xl p-3 border <?= (int) ($stats['unassignedToday'] ?? 0) > 0 ? 'bg-[#FFF7ED] border-[#FED7AA] hover:border-[#F68A1E]' : 'bg-emerald-50/60 border-emerald-200 hover:border-emerald-300' ?> transition-colors">
                        <span class="text-[10px] font-black uppercase tracking-wider <?= (int) ($stats['unassignedToday'] ?? 0) > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?> block">Unassigned</span>
                        <span class="text-xl font-black font-display <?= (int) ($stats['unassignedToday'] ?? 0) > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?> mt-0.5 block"><?= (int) ($stats['unassignedToday'] ?? 0) ?></span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5"><?= (int) ($stats['assignedToday'] ?? 0) ?>/<?= (int) ($stats['todayTotal'] ?? 0) ?> paired</span>
                    </a>
                    <div class="rounded-2xl p-3 border bg-slate-50/80 border-slate-200">
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">Drives today</span>
                        <span class="text-xl font-black font-display text-[#0F172A] mt-0.5 block"><?= (int) ($stats['todayTotal'] ?? 0) ?></span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5"><?= (int) ($stats['activeDrivesToday'] ?? 0) ?> active now</span>
                    </div>
                    <div class="rounded-2xl p-3 border bg-sky-50/60 border-sky-200">
                        <span class="text-[10px] font-black uppercase tracking-wider text-sky-700 block">Next departure</span>
                        <span class="text-xl font-black font-display text-sky-800 mt-0.5 block">
                            <?= $nextDeparture ? e(substr((string) $nextDeparture['start_time'], 0, 5)) : '&mdash;' ?>
                        </span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5 truncate">
                            <?= $nextDeparture ? e((string) $nextDeparture['package_name']) : 'No drives today' ?>
                        </span>
                    </div>
                </div>

                <!-- Next departures -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-slate-400">Next departures</h3>
                        <span class="text-[10px] font-bold text-slate-400"><?= count($nextDepartures) ?> shown</span>
                    </div>

                    <?php if (empty($nextDepartures)): ?>
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 p-5 text-center">
                            <p class="text-xs font-bold text-slate-500">No game drives left to dispatch today.</p>
                            <a href="<?= url('/staff/operations_coordinator?date=tomorrow') ?>" class="inline-flex items-center gap-1 mt-2 text-[11px] font-black text-[#C2410C] hover:underline">
                                <span>Prepare tomorrow's drives</span>
                                <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200/80 overflow-hidden">
                            <?php foreach ($nextDepartures as $dep): ?>
                                <?php
                                    $depAssigned = ($dep['assignment_status'] ?? '') === 'assigned' && !empty($dep['vehicle_id']);
                                ?>
                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $dep['booking_id']) ?>"
                                   class="flex items-center justify-between gap-3 p-3 hover:bg-[#FFFBF5] transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-12 shrink-0 text-center px-2 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono font-black text-[11px]">
                                            <?= e(substr((string) $dep['start_time'], 0, 5)) ?>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs font-black text-[#0F172A] truncate"><?= e((string) $dep['package_name']) ?></div>
                                            <div class="text-[11px] text-slate-500 font-semibold truncate">
                                                <?= e((string) ($dep['customer_name'] ?? 'Guest')) ?> &middot; <?= (int) ($dep['guest_count'] ?? 1) ?> <?= (int) ($dep['guest_count'] ?? 1) === 1 ? 'guest' : 'guests' ?>
                                                <?php if (!empty($dep['tent_number'])): ?> &middot; Tent <?= e((string) $dep['tent_number']) ?><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($depAssigned): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                            <span class="material-symbols-outlined text-[13px]">verified</span>
                                            <span><?= e((string) ($dep['vehicle_name'] ?? 'Assigned')) ?></span>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                            <span class="material-symbols-outlined text-[13px]">pending_actions</span>
                                            <span>Needs jeep</span>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="px-4 sm:px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between gap-2">
                <span class="text-[11px] font-semibold text-slate-400">
                    <?= (int) ($stats['globalPending'] ?? 0) ?> unassigned across all upcoming dates
                </span>
                <a href="<?= url('/staff/operations_coordinator?date=pending') ?>" class="text-[11px] font-black text-[#C2410C] hover:underline inline-flex items-center gap-1">
                    <span>View all unassigned</span>
                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                </a>
            </div>
        </section>

        <!-- Meal Operations -->
        <section class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] overflow-hidden flex flex-col">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-gradient-to-r from-rose-50/60 to-white">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200/70 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">restaurant</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-black text-sm text-[#0F172A] font-display tracking-tight">Meal Operations</h2>
                        <p class="text-[11px] font-semibold text-slate-400">
                            Today &middot; <?= (int) ($stats['todayMealCovers'] ?? 0) ?> covers across <?= (int) ($stats['todayMealServings'] ?? 0) ?> servings
                        </p>
                    </div>
                </div>
                <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-black transition-colors shadow-xs shrink-0">
                    <span>Meal operations</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>

            <div class="p-4 sm:p-5 space-y-4 flex-1">
                <!-- Three action-focused numbers -->
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="rounded-2xl p-3 border bg-rose-50/60 border-rose-200">
                        <span class="text-[10px] font-black uppercase tracking-wider text-rose-700 block">Covers today</span>
                        <span class="text-xl font-black font-display text-rose-800 mt-0.5 block"><?= (int) ($stats['todayMealCovers'] ?? 0) ?></span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5">resident guests</span>
                    </div>
                    <div class="rounded-2xl p-3 border bg-slate-50/80 border-slate-200">
                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">Servings</span>
                        <span class="text-xl font-black font-display text-[#0F172A] mt-0.5 block"><?= (int) ($stats['todayMealServings'] ?? 0) ?></span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5">B / L / D today</span>
                    </div>
                    <div class="rounded-2xl p-3 border <?= (int) ($stats['dietaryNotesToday'] ?? 0) > 0 ? 'bg-rose-50 border-rose-300' : 'bg-emerald-50/60 border-emerald-200' ?>">
                        <span class="text-[10px] font-black uppercase tracking-wider <?= (int) ($stats['dietaryNotesToday'] ?? 0) > 0 ? 'text-rose-700' : 'text-emerald-700' ?> block">Dietary notes</span>
                        <span class="text-xl font-black font-display <?= (int) ($stats['dietaryNotesToday'] ?? 0) > 0 ? 'text-rose-700' : 'text-emerald-700' ?> mt-0.5 block"><?= (int) ($stats['dietaryNotesToday'] ?? 0) ?></span>
                        <span class="text-[10px] font-bold text-slate-400 block mt-0.5"><?= (int) ($stats['dietaryNotesToday'] ?? 0) > 0 ? 'kitchen action' : 'no alerts' ?></span>
                    </div>
                </div>

                <!-- Meal service timeline -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-[10px] font-black uppercase tracking-wider text-slate-400">Today's service timeline</h3>
                        <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>" class="text-[10px] font-black text-rose-600 hover:underline">Full meal list</a>
                    </div>
                    <div class="rounded-2xl border border-slate-200/80 divide-y divide-slate-100 overflow-hidden">
                        <?php foreach ($mealSlotMeta as $slotName => $slotMeta): ?>
                            <?php
                                $slot = $mealSlots[$slotName] ?? ['servings' => 0, 'guests' => 0, 'start' => null, 'end' => null];
                                $slotGuests = (int) ($slot['guests'] ?? 0);
                                $slotServings = (int) ($slot['servings'] ?? 0);
                                $slotPct = $slotGuests > 0 ? max(4, (int) round(($slotGuests / $mealSlotMaxCovers) * 100)) : 0;
                                $slotTime = !empty($slot['start'])
                                    ? ($slot['start'] . (!empty($slot['end']) ? ' â€“ ' . $slot['end'] : ''))
                                    : null;
                            ?>
                            <div class="flex items-center gap-3 p-3">
                                <div class="w-8 h-8 rounded-xl <?= $slotMeta['chip'] ?> border flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[17px]"><?= $slotMeta['icon'] ?></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-black text-[#0F172A]"><?= e($slotMeta['label']) ?></span>
                                        <span class="text-[11px] font-bold text-slate-500">
                                            <?php if ($slotTime): ?>
                                                <span class="font-mono"><?= e($slotTime) ?></span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 mt-0.5">
                                        <span class="text-[11px] font-semibold text-slate-500">
                                            <?php if ($slotGuests > 0): ?>
                                                <?= $slotGuests ?> <?= $slotGuests === 1 ? 'guest' : 'guests' ?> &middot; <?= $slotServings ?> <?= $slotServings === 1 ? 'serving' : 'servings' ?>
                                            <?php else: ?>
                                                No servings scheduled
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="h-1.5 rounded-full bg-slate-100 mt-1.5 overflow-hidden">
                                        <div class="h-full rounded-full <?= $slotMeta['bar'] ?>" style="width: <?= $slotPct ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="px-4 sm:px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between gap-2">
                <span class="text-[11px] font-semibold text-slate-400">
                    <?= (int) ($stats['dietaryNotesToday'] ?? 0) > 0 ? 'Dietary notes need kitchen review' : 'No dietary alerts for today' ?>
                </span>
                <a href="<?= url('/staff/operations_coordinator/meals?date=tomorrow') ?>" class="text-[11px] font-black text-rose-600 hover:underline inline-flex items-center gap-1">
                    <span>Prep tomorrow</span>
                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                </a>
            </div>
        </section>

    </div>

    <!-- Action Required (only when something needs doing) -->
    <?php if (!empty($attentionItems)): ?>
        <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] overflow-hidden">
            <div class="px-4 sm:px-5 py-3 border-b border-slate-100 flex items-center gap-2 bg-gradient-to-r from-amber-50/70 to-white">
                <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">bolt</span>
                <h2 class="font-black text-sm text-[#0F172A] font-display">Action required</h2>
                <span class="px-2 py-0.5 rounded-full bg-[#F68A1E] text-white text-[10px] font-black"><?= count($attentionItems) ?></span>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($attentionItems as $item): ?>
                    <?php
                        $severityMap = [
                            'urgent' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
                        ];
                        $itemColors = $severityMap[$item['severity'] ?? ''] ?? 'bg-sky-50 text-sky-700 border-sky-200';
                    ?>
                    <a href="<?= url((string) $item['url']) ?>" class="flex items-center justify-between gap-3 px-4 sm:px-5 py-3 hover:bg-[#FFFBF5] transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-xl border <?= $itemColors ?> flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[17px]"><?= e((string) ($item['icon'] ?? 'priority_high')) ?></span>
                            </span>
                            <span class="text-xs font-bold text-[#0F172A] truncate"><?= e((string) $item['label']) ?></span>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-black text-slate-500 shrink-0">
                            <span>Resolve</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Dispatch Queue Toolbar -->
    <div id="dispatch-queue" class="bg-white p-4 sm:p-5 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] space-y-4 scroll-mt-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="font-black text-sm text-[#0F172A] font-display">Dispatch Queue</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600 border border-slate-200"><?= e($scopeLabel) ?></span>
                </div>
                <p class="text-[11px] font-semibold text-slate-400 mt-0.5">Pair jeeps, manage driver assignment, and move drives through their lifecycle</p>
            </div>
            <form method="get" action="<?= url('/staff/operations_coordinator') ?>" class="flex items-center gap-2">
                <input type="date" name="date" value="<?= e($viewDate ?? $today) ?>"
                       class="bg-slate-50 hover:bg-white text-slate-700 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none focus:border-[#F68A1E] transition-all">
                <button type="submit" class="bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        <?php if ($smartDefault): ?>
            <div class="flex items-start gap-2 rounded-2xl border border-sky-200 bg-sky-50/70 px-3.5 py-2.5 text-[11px] font-semibold text-sky-800">
                <span class="material-symbols-outlined text-[16px] text-sky-600 shrink-0">info</span>
                <span>No game drives are scheduled today, so the queue is showing the next active scope (<?= e($scopeLabel) ?>).</span>
            </div>
        <?php endif; ?>

        <!-- Scope tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1">
            <a href="<?= url('/staff/operations_coordinator?date=pending') ?>"
               class="px-3.5 py-1.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'pending' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                <span class="material-symbols-outlined text-[15px]">pending_actions</span>
                <span>Pending (<?= (int) ($stats['globalPending'] ?? 0) ?>)</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator?date=today') ?>"
               class="px-3.5 py-1.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                <span class="material-symbols-outlined text-[15px]">today</span>
                <span>Today (<?= (int) ($stats['todayTotal'] ?? 0) ?>)</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator?date=tomorrow') ?>"
               class="px-3.5 py-1.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'tomorrow' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                <span class="material-symbols-outlined text-[15px]">wb_sunny</span>
                <span>Tomorrow (<?= (int) ($stats['tomorrowTotal'] ?? 0) ?>)</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator?date=upcoming') ?>"
               class="px-3.5 py-1.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                <span class="material-symbols-outlined text-[15px]">event_upcoming</span>
                <span>Upcoming (<?= (int) ($stats['upcomingTotal'] ?? 0) ?>)</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator?date=all') ?>"
               class="px-3.5 py-1.5 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                <span class="material-symbols-outlined text-[15px]">all_inclusive</span>
                <span>All drives</span>
            </a>
        </div>

        <!-- Quick filter + search -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Show:</span>
                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200/80">
                    <button type="button" onclick="applyDispatchFilter('all', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-black transition-all bg-white text-[#0F172A] shadow-2xs">
                        All
                    </button>
                    <button type="button" onclick="applyDispatchFilter('pending', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-[#C2410C]">
                        Unassigned only
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-none">
                    <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                    <input type="search" id="dispatchSearch" oninput="handleLiveSearch(this.value)" placeholder="Search booking, guest, jeep, driverâ€¦"
                           class="w-full sm:w-72 bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-3 py-1.5 text-xs font-semibold text-[#0F172A] outline-none focus:border-[#F68A1E] focus:bg-white transition-all">
                </div>
                <span class="text-slate-400 font-semibold text-[11px] whitespace-nowrap">
                    <strong class="text-[#0F172A] font-black"><?= count($safaris) ?></strong> in view
                </span>
            </div>
        </div>
    </div>

    <!-- Safari Dispatch Stream (Grouped by Date & Slot) -->
    <?php if (empty($safaris)): ?>
        <div class="bg-white rounded-3xl p-12 text-center border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)]">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200 shadow-2xs">
                <span class="material-symbols-outlined text-[30px]">explore_off</span>
            </div>
            <h3 class="text-base font-black text-[#0F172A]">No Safaris Found in Selected Scope</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">All game drive dispatch allocations are currently up to date for this period.</p>
            <div class="mt-4">
                <a href="<?= url('/staff/operations_coordinator?date=all') ?>" class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-colors">
                    <span>View All Scheduled Drives</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php
            // Group safaris by date
            $safarisByDate = [];
            foreach ($safaris as $s) {
                $dateKey = (string) $s['safari_date'];
                $safarisByDate[$dateKey][] = $s;
            }
            ksort($safarisByDate);
        ?>

        <div class="space-y-6">
            <div id="dispatchEmptyFiltered" class="hidden bg-white rounded-3xl p-8 text-center border border-[#E2E8F0]">
                <p class="text-xs text-slate-400 font-bold">No game drives match your filter query.</p>
            </div>

            <?php foreach ($safarisByDate as $date => $dateSafaris): ?>
                <?php
                    $safarisBySlot = [];
                    foreach ($dateSafaris as $s) {
                        $slotKey = (string) ($s['slot_name'] ?? 'Flexible');
                        $safarisBySlot[$slotKey][] = $s;
                    }
                ?>
                <div class="dispatch-group bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
                    
                    <!-- Date Header Strip -->
                    <div class="p-4 sm:p-5 border-b border-[#FED7AA]/60 flex flex-col md:flex-row md:items-center justify-between gap-3.5 bg-gradient-to-r from-[#FFF7ED] via-orange-50/40 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-white text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs shrink-0">
                                <span class="material-symbols-outlined text-[24px]">calendar_month</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-black text-base text-[#0F172A] font-display"><?= e(format_date($date)) ?></h3>
                                    <?php if ($date === $today): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-[#F68A1E] text-white tracking-wider uppercase">Today</span>
                                    <?php elseif ($date === $tomorrow): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-500 text-white tracking-wider uppercase">Tomorrow</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-[11px] text-slate-400 font-medium">Daily Game Drive Dispatch Roster</span>
                            </div>
                        </div>

                        <!-- Session Breakdown Pills -->
                        <div class="flex flex-wrap items-center gap-2">
                            <?php foreach ($safarisBySlot as $slotK => $slotItems): ?>
                                <?php 
                                    $sConf = $slotDesignConfig[$slotK] ?? [
                                        'name' => $slotK,
                                        'icon' => 'schedule',
                                        'label' => $slotK,
                                        'pill' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    ]; 
                                ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border <?= $sConf['pill'] ?> shadow-2xs">
                                    <span class="material-symbols-outlined text-[15px]"><?= $sConf['icon'] ?></span>
                                    <span class="font-extrabold uppercase tracking-wide text-[11px]"><?= e($sConf['label']) ?>:</span>
                                    <strong><?= count($slotItems) ?> <?= count($slotItems) === 1 ? 'Drive' : 'Drives' ?></strong>
                                </span>
                            <?php endforeach; ?>
                            <span class="px-3 py-1 rounded-xl text-xs font-black bg-[#0F172A] text-white shadow-2xs">
                                <?= count($dateSafaris) ?> Total
                            </span>
                        </div>
                    </div>

                    <!-- Session Blocks Inside Date -->
                    <div class="p-4 sm:p-6 space-y-6 bg-[#FAFBFD]">
                        <?php foreach ($safarisBySlot as $slotName => $slotSafaris): ?>
                            <?php
                                $config = $slotDesignConfig[$slotName] ?? [
                                    'name' => $slotName . ' Safari Session',
                                    'icon' => 'schedule',
                                    'tag' => $slotName,
                                    'headerBg' => 'bg-gradient-to-r from-slate-100 to-white',
                                    'sectionBorder' => 'border-slate-200',
                                    'iconBox' => 'bg-slate-100 text-slate-700 border-slate-300',
                                    'pill' => 'bg-slate-100 text-slate-700 border-slate-200',
                                ];

                                $slotGuests = array_sum(array_map(static fn($item) => (int) ($item['guest_count'] ?? 1), $slotSafaris));
                                $slotAssigned = count(array_filter($slotSafaris, static fn($item) => ($item['assignment_status'] ?? '') === 'assigned' && !empty($item['vehicle_id'])));
                                $slotAllAssigned = ($slotAssigned === count($slotSafaris));
                                $firstSlotItem = $slotSafaris[0] ?? null;
                                $slotTimeRange = ($firstSlotItem && !empty($firstSlotItem['start_time'])) 
                                    ? substr((string) $firstSlotItem['start_time'], 0, 5) . ' â€“ ' . substr((string) $firstSlotItem['end_time'], 0, 5)
                                    : '';
                            ?>

                            <div data-slot-section="<?= e($slotName) ?>" class="dispatch-slot-section bg-white rounded-2xl border-2 <?= $config['sectionBorder'] ?> overflow-hidden shadow-xs hover:shadow-md transition-all">
                                
                                <!-- Time Slot Header -->
                                <div class="p-3.5 sm:p-4 border-b <?= $config['sectionBorder'] ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3 <?= $config['headerBg'] ?>">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl <?= $config['iconBox'] ?> border flex items-center justify-center shadow-2xs shrink-0">
                                            <span class="material-symbols-outlined text-[20px]"><?= $config['icon'] ?></span>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="font-black text-sm sm:text-base text-[#0F172A] font-display tracking-tight">
                                                    <?= e($config['name']) ?>
                                                </h4>
                                                <?php if ($slotTimeRange): ?>
                                                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-white/90 text-slate-700 border border-slate-200/80 shadow-2xs">
                                                        <?= e($slotTimeRange) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-[11px] text-slate-500 font-semibold">
                                                <?= count($slotSafaris) ?> <?= count($slotSafaris) === 1 ? 'Game Drive' : 'Game Drives' ?> &middot; <?= $slotGuests ?> Guests
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <?php if ($slotAllAssigned): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                                <span class="material-symbols-outlined text-[15px] text-emerald-600">verified</span>
                                                <span>All Jeeps Assigned (<?= $slotAssigned ?>/<?= count($slotSafaris) ?>)</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs">
                                                <span class="material-symbols-outlined text-[15px] text-amber-600">pending_actions</span>
                                                <span><?= $slotAssigned ?>/<?= count($slotSafaris) ?> Assigned</span>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Rows -->
                                <div class="divide-y divide-slate-100 text-xs">
                                    <?php foreach ($slotSafaris as $s): ?>
                                        <?php 
                                            $isAssigned = ($s['assignment_status'] === 'assigned'); 
                                            $searchableText = strtolower($s['booking_reference'] . ' ' . ($s['customer_name'] ?? '') . ' ' . $s['package_name'] . ' ' . ($s['vehicle_name'] ?? '') . ' ' . ($s['driver_name'] ?? '') . ' ' . ($s['driver_phone'] ?? '') . ' ' . ($s['license_plate'] ?? '') . ' ' . ($s['tent_type_name'] ?? '') . ' ' . $slotName);
                                            $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? [];
                                        ?>
                                        <div data-dispatch-item 
                                             data-slot-name="<?= e($slotName) ?>"
                                             data-assignment="<?= $isAssigned ? 'assigned' : 'pending' ?>" 
                                             data-status="<?= e($s['status']) ?>"
                                             data-search="<?= e($searchableText) ?>"
                                             class="dispatch-item p-4 sm:p-5 hover:bg-[#FFFBF5]/60 transition-colors">
                                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                                
                                                <!-- Left: Safari & Booking Details -->
                                                <div class="space-y-2.5 flex-1 min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></span>
                                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                                            <?= e(str_replace('_', ' ', $s['status'])) ?>
                                                        </span>
                                                        <span class="text-slate-600 font-bold text-xs bg-slate-100 px-3 py-0.5 rounded-full inline-flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-[13px]">schedule</span>
                                                            <?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>
                                                        </span>
                                                    </div>

                                                    <div class="text-slate-500 text-xs flex flex-wrap items-center gap-2">
                                                        <span>Booking:</span>
                                                        <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                           class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-0.5 rounded-md border border-[#FED7AA] hover:underline">
                                                            <?= e($s['booking_reference']) ?>
                                                        </a>
                                                        <span>&middot; Guest: <strong class="text-slate-800 font-bold"><?= e($s['customer_name'] ?? 'Guest') ?></strong></span>
                                                        <span>&middot; <strong class="text-slate-800 font-bold"><?= (int) $s['guest_count'] ?></strong> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                                        <?php if (!empty($s['tent_number'])): ?>
                                                            <span>&middot; <span class="text-slate-700 font-bold">Tent <?= e($s['tent_number']) ?></span> (<?= e($s['tent_type_name'] ?? '') ?>)</span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Assigned Resources Indicator -->
                                                    <div class="pt-0.5 flex flex-wrap items-center gap-2">
                                                        <?php if ($s['assignment_status'] === 'assigned'): ?>
                                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                                <span class="material-symbols-outlined text-[15px]">verified</span>
                                                                <span>Vehicle: <strong><?= e($s['vehicle_name'] ?? 'Assigned') ?></strong><?php if (!empty($s['license_plate'])): ?> <span class="font-mono text-[11px] font-semibold text-emerald-800">(<?= e($s['license_plate']) ?>)</span><?php endif; ?></span>
                                                                <?php if (!empty($s['driver_name'])): ?>
                                                                    <span class="text-emerald-900/30">&middot;</span>
                                                                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-800">
                                                                        <span class="material-symbols-outlined text-[14px]">person</span>
                                                                        <span>Driver: <strong><?= e($s['driver_name']) ?></strong><?php if (!empty($s['driver_phone'])): ?> <span class="font-mono text-[11px] text-emerald-700">(<?= e($s['driver_phone']) ?>)</span><?php endif; ?></span>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                                <span class="material-symbols-outlined text-[15px]">pending_actions</span>
                                                                <span>Pending Vehicle Assignment</span>
                                                            </span>
                                                        <?php endif; ?>

                                                        <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                           class="inline-flex items-center gap-1 bg-white hover:bg-sky-50 text-sky-700 hover:text-sky-800 border border-sky-200 px-3 py-1 rounded-2xl font-bold text-xs transition-colors shadow-2xs">
                                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                            <span>Booking Details</span>
                                                        </a>
                                                    </div>
                                                </div>

                                                <!-- Right: Quick Assign Form -->
                                                <form method="post" action="<?= url('/staff/operations_coordinator/assign/safari') ?>" class="flex flex-wrap sm:flex-nowrap items-end gap-2.5 shrink-0 bg-[#F8FAFC] p-3 rounded-2xl border border-slate-200/80 shadow-2xs">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <div class="min-w-[170px] flex-1">
                                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Jeep &amp; Driver</label>
                                                        <select name="vehicle_id" class="w-full border border-slate-200 focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-2.5 py-1.5 text-xs bg-white font-bold text-[#0F172A] outline-none shadow-2xs cursor-pointer">
                                                            <option value="">-- Assign Jeep --</option>
                                                            <?php foreach ($vehicles as $vehicle): ?>
                                                                <?php 
                                                                    $isSelected = (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'];
                                                                    $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true);
                                                                    $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count'];
                                                                ?>
                                                                <option value="<?= (int) $vehicle['id'] ?>" <?= $isSelected ? 'selected' : '' ?> <?= (($isBusy || $tooSmall) && !$isSelected) ? 'disabled' : '' ?>>
                                                                    <?= e($vehicle['name']) ?><?php if (!empty($vehicle['license_plate'])): ?> [<?= e($vehicle['license_plate']) ?>]<?php endif; ?> (<?= (int) $vehicle['capacity'] ?> seats<?php if (!empty($vehicle['driver_name'])): ?> &middot; <?= e($vehicle['driver_name']) ?><?php endif; ?>)<?= ($isBusy && !$isSelected) ? ' - Busy' : (($tooSmall && !$isSelected) ? ' - Full' : '') ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <button type="submit" class="bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black px-4 py-2 rounded-xl shadow-md transition-all cursor-pointer h-[34px]">
                                                        <?= $isAssigned ? 'Update' : 'Assign' ?>
                                                    </button>
                                                </form>

                                            </div>

                                            <!-- Status Transition Lifecycle Actions -->
                                            <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                                <div class="flex flex-wrap items-center gap-2 mt-3 pt-2.5 border-t border-slate-100">
                                                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider mr-1">Drive Lifecycle:</span>
                                                    <?php if ($s['status'] === 'assigned'): ?>
                                                        <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                            <button type="submit" name="new_status" value="ready"
                                                                    class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                                <span class="material-symbols-outlined text-[14px]">flag</span>
                                                                <span>Mark Ready</span>
                                                            </button>
                                                        </form>
                                                        <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                            <button type="submit" name="new_status" value="in_progress"
                                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                                <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                                                <span>Start Drive</span>
                                                            </button>
                                                        </form>
                                                    <?php elseif ($s['status'] === 'ready'): ?>
                                                        <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                            <button type="submit" name="new_status" value="in_progress"
                                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                                <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                                                <span>Start Drive</span>
                                                            </button>
                                                        </form>
                                                    <?php elseif ($s['status'] === 'in_progress'): ?>
                                                        <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                            <button type="submit" name="new_status" value="completed"
                                                                    class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                                <span class="material-symbols-outlined text-[14px]">task_alt</span>
                                                                <span>Complete Drive</span>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Fleet summary -->
    <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/70 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">directions_car</span>
            </div>
            <div class="min-w-0">
                <h2 class="font-black text-sm text-[#0F172A] font-display">4x4 Safari Fleet</h2>
                <p class="text-[11px] font-semibold text-slate-400">
                    <?= (int) ($stats['vehiclesBusy'] ?? 0) ?> on drive today &middot; <?= (int) $availVehiclesCount ?> available &middot; <?= (int) ($stats['vehicles'] ?? 0) ?> total
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="px-3 py-1.5 rounded-xl text-[11px] font-black bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                <?= (int) ($stats['vehiclesBusy'] ?? 0) ?> in service
            </span>
            <span class="px-3 py-1.5 rounded-xl text-[11px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                <?= (int) $availVehiclesCount ?> available
            </span>
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 hover:border-emerald-200 text-[11px] font-black transition-colors">
                <span>Manage fleet</span>
                <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Insights (collapsed by default; analytics must not compete with the work queue) -->
    <details class="group bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] overflow-hidden">
        <summary class="cursor-pointer list-none p-4 sm:p-5 flex items-center justify-between gap-3 hover:bg-slate-50/60 transition-colors">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-500 border border-slate-200 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">monitoring</span>
                </div>
                <div class="min-w-0">
                    <h2 class="font-black text-sm text-[#0F172A] font-display">Operations insights</h2>
                    <p class="text-[11px] font-semibold text-slate-400">7-day demand and 30-day safari history &middot; click to expand</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-slate-400 group-open:rotate-180 transition-transform shrink-0">expand_more</span>
        </summary>

        <div class="border-t border-slate-100 p-4 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]" id="safariChartDot"></span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider" id="safariChartTitle">Game Drive Dispatch &amp; Demand Flow</h3>
                    </div>
                    <p class="text-xs font-medium text-slate-400 mt-0.5" id="safariChartSubtitle">
                        7-day operational schedule &bull; Morning vs Evening game drives
                    </p>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <div class="inline-flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1">
                        <button type="button" id="btnMode7Days"
                                class="px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer">
                            Upcoming 7 Days
                        </button>
                        <button type="button" id="btnMode30Days"
                                class="px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer">
                            Past 30 Days
                        </button>
                    </div>

                    <div class="hidden sm:flex items-center gap-1.5 text-xs font-bold bg-[#F4F6FA] p-1 rounded-full border border-slate-200/80 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-black border border-amber-200" id="legendBadge1">
                            &bull; Morning Safari
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-[#C2410C] text-[11px] font-black border border-orange-200" id="legendBadge2">
                            &bull; Evening Safari
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryDrivesLabel">Period Game Drives</span>
                    <span class="text-base sm:text-lg font-black text-[#F68A1E] font-display" id="summaryDrivesValue">
                        <?= array_sum(array_column($safariVolume7Days ?? [], 'safaris')) ?> Drives
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryGuestsLabel">Guest Seats Dispatched</span>
                    <span class="text-base sm:text-lg font-black text-[#0F172A] font-display" id="summaryGuestsValue">
                        <?= array_sum(array_column($safariVolume7Days ?? [], 'guests')) ?> Guests
                    </span>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryFleetLabel">Fleet In Service</span>
                    <span class="text-base sm:text-lg font-black text-emerald-600 font-display" id="summaryFleetValue">
                        <?= (int) ($stats['vehiclesBusy'] ?? 0) ?> / <?= (int) ($stats['vehicles'] ?? 0) ?> Jeeps
                    </span>
                </div>
            </div>

            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="safariDispatchChart"></canvas>
            </div>
        </div>
    </details>

</div>

<!-- Chart.js CDN (Fast & Responsive) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Data Preparation for Game Drive Activity Chart
    var volume7Days = <?= json_encode($safariVolume7Days ?? []) ?>;
    var volume30Days = <?= json_encode($safariVolume30Days ?? []) ?>;

    var labels7 = volume7Days.map(function(item) { return item.label; });
    var morning7 = volume7Days.map(function(item) { return item.morning; });
    var evening7 = volume7Days.map(function(item) { return item.evening; });
    var guests7 = volume7Days.map(function(item) { return item.guests; });

    var labels30 = volume30Days.map(function(item) { return item.label; });
    var safaris30 = volume30Days.map(function(item) { return item.safaris; });
    var guests30 = volume30Days.map(function(item) { return item.guests; });

    var total7Safaris = volume7Days.reduce(function(a, b) { return a + b.safaris; }, 0);
    var total7Guests = volume7Days.reduce(function(a, b) { return a + b.guests; }, 0);
    var total30Safaris = volume30Days.reduce(function(a, b) { return a + b.safaris; }, 0);
    var total30Guests = volume30Days.reduce(function(a, b) { return a + b.guests; }, 0);

    // 2. Initialize Game Drive Dispatch Spline Wave Chart
    var chartElem = document.getElementById('safariDispatchChart');
    if (chartElem) {
        var ctx = chartElem.getContext('2d');

        var gradMorning = ctx.createLinearGradient(0, 0, 0, 300);
        gradMorning.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
        gradMorning.addColorStop(1, 'rgba(245, 158, 11, 0.00)');

        var gradEvening = ctx.createLinearGradient(0, 0, 0, 300);
        gradEvening.addColorStop(0, 'rgba(246, 138, 30, 0.28)');
        gradEvening.addColorStop(1, 'rgba(246, 138, 30, 0.00)');

        var safariChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels7,
                datasets: [
                    {
                        label: 'Morning Safari',
                        data: morning7,
                        borderColor: '#F59E0B',
                        backgroundColor: gradMorning,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F59E0B',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Evening Safari',
                        data: evening7,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Inter', size: 12 },
                        padding: 10,
                        cornerRadius: 12
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 11, weight: '600' }, color: '#94A3B8' }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 4,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            precision: 0,
                            font: { family: 'Inter', size: 11 },
                            color: '#94A3B8'
                        }
                    }
                }
            }
        });

        // 3. Interactive Range Toggle Buttons (Upcoming 7 Days vs Past 30 Days)
        var btn7 = document.getElementById('btnMode7Days');
        var btn30 = document.getElementById('btnMode30Days');
        var chartSub = document.getElementById('safariChartSubtitle');
        var summaryDrivesLabel = document.getElementById('summaryDrivesLabel');
        var summaryDrivesVal = document.getElementById('summaryDrivesValue');
        var summaryGuestsLabel = document.getElementById('summaryGuestsLabel');
        var summaryGuestsVal = document.getElementById('summaryGuestsValue');
        var legendBadge1 = document.getElementById('legendBadge1');
        var legendBadge2 = document.getElementById('legendBadge2');

        if (btn7 && btn30) {
            btn7.addEventListener('click', function () {
                btn7.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn30.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartSub) chartSub.textContent = '7-day operational schedule \u2022 Morning vs Evening game drives';
                if (summaryDrivesLabel) summaryDrivesLabel.textContent = '7-Day Game Drives';
                if (summaryDrivesVal) summaryDrivesVal.textContent = total7Safaris + ' Drives';
                if (summaryGuestsLabel) summaryGuestsLabel.textContent = '7-Day Guest Seats';
                if (summaryGuestsVal) summaryGuestsVal.textContent = total7Guests + ' Guests';
                if (legendBadge1) legendBadge1.textContent = '\u2022 Morning Safari';
                if (legendBadge2) legendBadge2.textContent = '\u2022 Evening Safari';

                safariChart.data.labels = labels7;
                safariChart.data.datasets = [
                    {
                        label: 'Morning Safari',
                        data: morning7,
                        borderColor: '#F59E0B',
                        backgroundColor: gradMorning,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F59E0B',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Evening Safari',
                        data: evening7,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ];
                safariChart.update();
            });

            btn30.addEventListener('click', function () {
                btn30.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn7.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartSub) chartSub.textContent = '30-day recorded game drives & guest turnover';
                if (summaryDrivesLabel) summaryDrivesLabel.textContent = '30-Day Game Drives';
                if (summaryDrivesVal) summaryDrivesVal.textContent = total30Safaris + ' Drives';
                if (summaryGuestsLabel) summaryGuestsLabel.textContent = '30-Day Guest Seats';
                if (summaryGuestsVal) summaryGuestsVal.textContent = total30Guests + ' Guests';
                if (legendBadge1) legendBadge1.textContent = '\u2022 Game Drives';
                if (legendBadge2) legendBadge2.textContent = '\u2022 Guest Seats';

                safariChart.data.labels = labels30;
                safariChart.data.datasets = [
                    {
                        label: 'Game Drives',
                        data: safaris30,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Guest Seats',
                        data: guests30,
                        borderColor: '#0284C7',
                        backgroundColor: 'rgba(2, 132, 199, 0.08)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#0284C7',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ];
                safariChart.update();
            });
        }
    }

    // 4. Keep charts correctly sized when the collapsed Insights panel opens
    document.querySelectorAll('details').forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (d.open) {
                window.dispatchEvent(new Event('resize'));
            }
        });
    });

    // 5. Client-side Dispatch Filters
    window.applyDispatchFilter = function(filter, activeBtn){
        var items = document.querySelectorAll('.dispatch-item');
        var groups = document.querySelectorAll('.dispatch-group');
        var emptyMsg = document.getElementById('dispatchEmptyFiltered');
        var visibleCount = 0;

        document.querySelectorAll('.dispatch-filter-btn').forEach(function(btn){
            btn.classList.remove('bg-white', 'text-[#0F172A]', 'shadow-2xs');
            btn.classList.add('text-slate-600');
        });
        if (activeBtn) {
            activeBtn.classList.remove('text-slate-600');
            activeBtn.classList.add('bg-white', 'text-[#0F172A]', 'shadow-2xs');
        }

        items.forEach(function(el){
            var assignment = el.getAttribute('data-assignment');
            var status = el.getAttribute('data-status');
            var show = false;

            if (filter === 'all') show = true;
            else if (filter === 'pending') show = (assignment === 'pending');
            else if (filter === 'assigned') show = (assignment === 'assigned');
            else if (filter === 'active') show = (status === 'ready' || status === 'in_progress');

            el.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        document.querySelectorAll('.dispatch-slot-section').forEach(function(s){
            var visibleInSlot = s.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            s.style.display = visibleInSlot > 0 ? '' : 'none';
        });

        groups.forEach(function(g){
            var visibleInGroup = g.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            g.style.display = visibleInGroup > 0 ? '' : 'none';
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
    };

    window.handleLiveSearch = function(query){
        var q = (query || '').toLowerCase().trim();

        var safariItems = document.querySelectorAll('.dispatch-item');
        var safariGroups = document.querySelectorAll('.dispatch-group');
        var emptyMsg = document.getElementById('dispatchEmptyFiltered');
        var safariVisible = 0;

        safariItems.forEach(function(el){
            var text = el.getAttribute('data-search') || '';
            var match = (q === '' || text.indexOf(q) !== -1);
            el.style.display = match ? '' : 'none';
            if (match) safariVisible++;
        });

        document.querySelectorAll('.dispatch-slot-section').forEach(function(s){
            var visibleInSlot = s.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            s.style.display = visibleInSlot > 0 ? '' : 'none';
        });

        safariGroups.forEach(function(g){
            var visible = g.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            g.style.display = visible > 0 ? '' : 'none';
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', safariVisible > 0);
        }
    };
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>