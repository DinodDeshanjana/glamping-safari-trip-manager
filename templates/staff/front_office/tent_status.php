<?php
/**
 * Modern Front Office Tent PMS Status View - Professional Filterable Board
 */
include __DIR__ . '/../../layouts/header.php';

$statusBadges = [
    'available' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'occupied' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'reserved' => 'bg-amber-50 text-amber-700 border-amber-200',
    'maintenance' => 'bg-rose-50 text-rose-700 border-rose-200',
    'cleaning' => 'bg-sky-50 text-sky-700 border-sky-200',
];
$statusLabels = [
    'available' => 'Available',
    'occupied' => 'Occupied',
    'reserved' => 'Reserved',
    'maintenance' => 'Maintenance',
    'cleaning' => 'Cleaning',
];
$reservedTentsCount = 0;
foreach ($groups as $gTents) {
    foreach ($gTents as $gt) {
        if (($gt['_display'] ?? $gt['status']) === 'reserved') $reservedTentsCount++;
    }
}
// Global counts for filter bar
$totalVisible = array_sum(array_map('count', $groups));
$counts = ['available'=>0,'reserved'=>0,'occupied'=>0,'maintenance'=>0];
foreach ($groups as $gTents) foreach ($gTents as $gt) {
    $d = $gt['_display'] ?? $gt['status'];
    if (isset($counts[$d])) $counts[$d]++;
    elseif ($d==='cleaning') $counts['maintenance']++;
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

        <!-- Header Strip -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">cottage</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Tent PMS &amp; Occupancy Board</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Real-time status of all luxury glamping suites &middot; Filter by any date range to audit past/future occupancy</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <div class="hidden xl:flex items-center gap-3 bg-[#F8FAFC] border border-[#E2E8F0] px-3.5 py-2 rounded-xl font-bold text-xs">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Available</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Reserved</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span> Occupied</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Maintenance</span>
                </div>
                <a href="<?= url('/staff/front_office/walkin' . ($hasRange ? '?check_in='.urlencode($checkIn).'&check_out='.urlencode($checkOut) : '')) ?>" class="inline-flex items-center gap-2 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[16px]">person_add</span>
                    <span>+ New Walk-In</span>
                </a>
            </div>
        </div>

        <!-- Professional Filter Bar -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-5 sm:p-6">
            <div class="flex items-center gap-2 mb-3.5">
                <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">tune</span>
                <h2 class="text-xs font-black text-[#0F172A] uppercase tracking-wider font-display">Filter Occupancy by Date Range</h2>
                <?php if ($hasRange): ?>
                    <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#0F172A] text-white">Viewing <?= e(format_date($checkIn)) ?> &rarr; <?= e(format_date($checkOut)) ?></span>
                <?php else: ?>
                    <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Live Today (<?= e(format_date(date('Y-m-d'))) ?>)</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($rangeError)): ?>
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">error</span> <?= e($rangeError) ?>
                </div>
            <?php endif; ?>

            <form method="get" action="<?= url('/staff/front_office/tent-status') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Check-in</label>
                    <input type="date" name="check_in" value="<?= e($checkIn) ?>" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Check-out</label>
                    <input type="date" name="check_out" value="<?= e($checkOut) ?>" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Tent Type</label>
                    <select name="tent_type" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] outline-none">
                        <option value="all">All Types (<?= count($typeOptions) ?>)</option>
                        <?php foreach ($typeOptions as $opt): ?>
                            <option value="<?= e($opt['name']) ?>" <?= $selectedType===$opt['name']?'selected':'' ?>><?= e($opt['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1">Status</label>
                    <select name="status" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] outline-none">
                        <option value="all">All Statuses</option>
                        <option value="available" <?= $statusFilter==='available'?'selected':'' ?>>Available</option>
                        <option value="reserved" <?= $statusFilter==='reserved'?'selected':'' ?>>Reserved</option>
                        <option value="occupied" <?= $statusFilter==='occupied'?'selected':'' ?>>Occupied</option>
                        <option value="maintenance" <?= $statusFilter==='maintenance'?'selected':'' ?>>Maintenance</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs py-2.5 rounded-xl transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs">
                        <span class="material-symbols-outlined text-[16px]">search</span> Apply
                    </button>
                    <a href="<?= url('/staff/front_office/tent-status') ?>" class="px-3.5 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-slate-600 font-bold text-xs hover:bg-white text-center shadow-2xs">Clear</a>
                </div>
            </form>

            <!-- Quick presets -->
            <div class="flex flex-wrap gap-1.5 mt-3">
                <span class="text-[11px] font-black uppercase tracking-wider text-slate-400 py-1">Quick:</span>
                <?php $today = date('Y-m-d'); $tom = date('Y-m-d', strtotime('+1 day')); ?>
                <a href="<?= url('/staff/front_office/tent-status') ?>" class="px-2.5 py-1 rounded-full text-xs font-bold border <?= !$hasRange?'bg-[#F68A1E] text-white border-[#F68A1E]':'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#FED7AA]' ?>">Today</a>
                <a href="<?= url('/staff/front_office/tent-status?check_in='.urlencode($today).'&check_out='.urlencode(date('Y-m-d',strtotime('+2 days')))) ?>" class="px-2.5 py-1 rounded-full text-xs font-bold border bg-white text-slate-600 border-[#E2E8F0] hover:border-[#FED7AA]">Next 2 Nights</a>
                <a href="<?= url('/staff/front_office/tent-status?check_in=2026-08-25&check_out=2026-08-27') ?>" class="px-2.5 py-1 rounded-full text-xs font-bold border <?= ($hasRange && $checkIn==='2026-08-25' && $checkOut==='2026-08-27')?'bg-amber-500 text-white border-amber-500':'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#FED7AA]' ?>">25-27 Aug</a>
                <a href="<?= url('/staff/front_office/tent-status?check_in=2026-08-29&check_out=2026-08-30') ?>" class="px-2.5 py-1 rounded-full text-xs font-bold border <?= ($hasRange && $checkIn==='2026-08-29' && $checkOut==='2026-08-30')?'bg-amber-500 text-white border-amber-500':'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#FED7AA]' ?>">29-30 Aug</a>
                <a href="<?= url('/staff/front_office/tent-status?check_in=2026-08-22&check_out=2026-08-24') ?>" class="px-2.5 py-1 rounded-full text-xs font-bold border <?= ($hasRange && $checkIn==='2026-08-22' && $checkOut==='2026-08-24')?'bg-amber-500 text-white border-amber-500':'bg-white text-slate-600 border-[#E2E8F0] hover:border-[#FED7AA]' ?>">22-24 Aug (Deluxe full)</a>
            </div>

            <!-- Live counts for current view -->
            <div class="flex flex-wrap gap-2 mt-3.5 pt-3.5 border-t border-slate-100">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-900 text-white"><?= $totalVisible ?> Shown</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Available <?= $counts['available'] ?></span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Reserved <?= $counts['reserved'] ?></span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">Occupied <?= $counts['occupied'] ?></span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Maintenance <?= $counts['maintenance'] ?></span>
                <?php if ($hasRange): ?>
                    <span class="ml-auto text-xs text-slate-500 font-medium">Range audit: <?= e($checkIn) ?> &rarr; <?= e($checkOut) ?> &middot; Overlapping reservations block the tent</span>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($hasRange && $reservedTentsCount>0): ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-amber-600 text-[20px] mt-0.5">info</span>
            <div class="text-xs">
                <p class="font-bold text-amber-800 text-xs">Filtered view: <?= $reservedTentsCount ?> tent<?= $reservedTentsCount>1?'s':'' ?> blocked for <?= e(format_date($checkIn)) ?> &rarr; <?= e(format_date($checkOut)) ?></p>
                <p class="text-amber-700/80 mt-0.5 text-xs leading-relaxed">Deluxe 25-27 vs 29-30: each range blocks a specific physical suite. Switch presets above to audit each booking.</p>
            </div>
        </div>
        <?php elseif (!$hasRange && $reservedTentsCount>0): ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-amber-600 text-[20px] mt-0.5">info</span>
            <div class="text-xs">
                <p class="font-bold text-amber-800 text-xs">PMS Notice: <?= $reservedTentsCount ?> tent<?= $reservedTentsCount>1?'s':'' ?> <?= $reservedTentsCount>1?'have':'has' ?> upcoming reservation – not available for those dates</p>
                <p class="text-amber-700/80 mt-0.5 text-xs leading-relaxed">A tent shows <span class="font-bold">Available</span> for today but may be <span class="font-bold">Reserved</span> for future dates. Use the date filter above to inspect any range.</p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Groups by Tent Type -->
        <?php if ($groups===[]): ?>
            <div class="bg-white rounded-3xl border border-[#E2E8F0] p-10 text-center">
                <span class="material-symbols-outlined text-4xl text-slate-300">search_off</span>
                <p class="text-xs font-bold text-slate-700 mt-2">No tents match your filters</p>
                <a href="<?= url('/staff/front_office/tent-status') ?>" class="text-xs text-[#C2410C] font-bold hover:underline">Clear filters</a>
            </div>
        <?php else: ?>
        <?php $grpIdx=0; foreach ($groups as $typeName=>$tents): $grpIdx++; $availableCount=count(array_filter($tents, fn($t)=>($t['_display']??$t['status'])==='available')); ?>
            <div data-reveal data-reveal-delay="<?= min(300,$grpIdx*80) ?>" class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm sm:text-base font-black text-[#0F172A] font-display flex items-center gap-2">
                        <span><?= e($typeName) ?></span>
                        <span class="text-xs font-semibold text-slate-400 font-body">(<?= count($tents) ?> Suites)</span>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?= $availableCount>0?'bg-emerald-50 text-emerald-700 border border-emerald-200':'bg-rose-50 text-rose-700 border border-rose-200' ?>">
                        <?= $availableCount ?> of <?= count($tents) ?> Available<?= $hasRange?' for range':'' ?>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($tents as $tent): ?>
                        <?php
                        $display = $tent['_display'] ?? $tent['status'];
                        $badges = $statusBadges[$display] ?? $statusBadges['available'];
                        $label = $statusLabels[$display] ?? ucfirst($display);
                        $isOccupied = $display==='occupied';
                        $isReserved = $display==='reserved';
                        // Pick correct booking details for the view
                        if ($hasRange) {
                            $bId = $tent['range_booking_id'] ?? null;
                            $bRef = $tent['range_booking_reference'] ?? null;
                            $bStatus = $tent['range_booking_status'] ?? null;
                            $bIn = $tent['range_booking_check_in'] ?? null;
                            $bOut = $tent['range_booking_check_out'] ?? null;
                            $bGuest = $tent['range_guest_name'] ?? null;
                            $activeId = $tent['active_booking_id'] ?? null;
                        } else {
                            $isReservedLegacy = !$isOccupied && !empty($tent['next_booking_id']);
                            if ($isReservedLegacy && $display==='reserved') {
                                $bId = $tent['next_booking_id']; $bRef=$tent['next_booking_reference']; $bStatus=$tent['next_booking_status']; $bIn=$tent['next_booking_check_in']; $bOut=$tent['next_booking_check_out']; $bGuest=$tent['next_guest_name'];
                            } else {
                                $bId = $tent['active_booking_id'] ?? null; $bRef = $tent['active_booking_reference'] ?? null; $bStatus=null; $bIn=null; $bOut=$tent['active_check_out'] ?? null; $bGuest=$tent['active_guest_name'] ?? null;
                            }
                        }
                        ?>
                        <div class="bg-white rounded-3xl p-5 border <?= $isReserved?'border-amber-200 bg-amber-50/20':($isOccupied?'border-[#FED7AA] bg-[#FFF7ED]/20':'border-[#E2E8F0]') ?> shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-base font-black text-[#0F172A] font-display">Tent <?= e($tent['tent_number']) ?></div>
                                    <p class="text-xs text-slate-400 font-semibold mt-0.5">Max <?= (int)$tent['capacity'] ?> Guests &middot; <?= $tent['has_ac']?'❄️ AC Suite':'🌿 Eco Breeze' ?></p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= e($badges) ?>"><?= e($label) ?></span>
                            </div>

                            <?php if ($isOccupied && !empty($bId)): ?>
                                <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2 text-xs">
                                    <div class="text-xs text-slate-600">Resident: <span class="font-mono font-bold text-[#C2410C]"><?= e($bRef) ?></span> <?php if(!empty($bGuest)): ?><span class="text-slate-500">&middot; <?= e($bGuest) ?></span><?php endif; ?></div>
                                    <?php if(!empty($bOut)): ?><div class="text-xs text-slate-400">Until <?= e(format_date($bOut)) ?></div><?php endif; ?>
                                    <a href="<?= url('/staff/front_office/check_out/'.(int)$bId) ?>" class="w-full bg-[#FFF7ED] hover:bg-[#F68A1E] text-[#C2410C] hover:text-white font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center gap-1.5"><span>Check Out Guest</span><span class="material-symbols-outlined text-[15px]">arrow_forward</span></a>
                                </div>
                            <?php elseif ($isReserved && !empty($bId)): ?>
                                <div class="mt-4 pt-3.5 border-t border-amber-100 space-y-2 text-xs bg-amber-50/50 -mx-5 -mb-5 px-5 pb-5 rounded-b-3xl">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 border border-amber-200 text-[11px] font-bold uppercase tracking-wider"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> <?= $hasRange?'Blocked for selected range':'Not available for upcoming dates' ?></div>
                                    <div class="text-xs text-slate-700 leading-relaxed">
                                        <span class="font-mono font-bold text-amber-700"><?= e($bRef) ?></span> <span class="text-slate-500">&middot; <?= e($bStatus ?? 'reserved') ?></span> <?php if(!empty($bGuest)): ?><span class="text-slate-500">&middot; <?= e($bGuest) ?></span><?php endif; ?><br>
                                        <span class="font-semibold text-slate-800"><?= e(format_date($bIn)) ?> &rarr; <?= e(format_date($bOut)) ?></span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="<?= url('/staff/front_office/booking/'.(int)$bId) ?>" class="flex-1 bg-white hover:bg-amber-500 hover:text-white text-amber-700 border border-amber-200 font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center gap-1.5">View Booking</a>
                                        <a href="<?= url('/staff/front_office/walkin?check_in='.urlencode($hasRange?$checkIn:$bIn).'&check_out='.urlencode($hasRange?$checkOut:$bOut)) ?>" class="flex-1 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center">Walk-in other</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                    <span><?= $hasRange?'Free for selected range':'Ready for guest' ?></span>
                                    <a href="<?= url('/staff/front_office/walkin' . ($hasRange ? '?check_in='.urlencode($checkIn).'&check_out='.urlencode($checkOut) : '')) ?>" class="text-[#C2410C] hover:underline font-bold text-xs">Assign &rarr;</a>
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
