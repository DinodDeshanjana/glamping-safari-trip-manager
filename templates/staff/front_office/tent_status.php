<?php
/**
 * Modern Front Office Tent PMS Status View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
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
    'reserved' => 'Reserved (Upcoming)',
    'maintenance' => 'Maintenance',
    'cleaning' => 'Cleaning',
];
// Count reserved tents for header notice (available status but has future booking)
$reservedTentsCount = 0;
foreach ($groups as $gTents) {
    foreach ($gTents as $gt) {
        if ($gt['status'] === 'available' && !empty($gt['next_booking_id'])) {
            $reservedTentsCount++;
        }
    }
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">cottage</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Tent PMS &amp; Occupancy Board</h1>
                    <p class="text-xs text-slate-500 font-medium">Real-time status of all luxury glamping suites &middot; Housekeeping &amp; maintenance tracker</p>
                </div>
            </div>

            <!-- Legend & Actions -->
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <div class="hidden sm:flex items-center gap-3 bg-[#F8FAFC] border border-[#E2E8F0] px-4 py-2 rounded-full font-bold text-[11px]">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Available</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span> Occupied</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Reserved</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Maintenance</span>
                </div>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[16px]">person_add</span>
                    <span>+ Walk-in</span>
                </a>
            </div>
        </div>

        <?php if ($reservedTentsCount > 0): ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-amber-600 text-[20px] mt-0.5">info</span>
            <div class="text-xs sm:text-sm">
                <p class="font-bold text-amber-800">PMS Notice: <?= $reservedTentsCount ?> tent<?= $reservedTentsCount > 1 ? 's' : '' ?> <?= $reservedTentsCount > 1 ? 'have' : 'has' ?> upcoming reservation<?= $reservedTentsCount > 1 ? 's' : '' ?> – not available for those dates</p>
                <p class="text-amber-700/80 mt-1 leading-relaxed">A tent shows <span class="font-bold">Available</span> for <strong>today</strong> but may be <span class="font-bold">Reserved</span> for future dates. Always check the <em>Reserved</em> badge &amp; next booking dates below before assigning a walk-in. Customer booking Step 1 and search now correctly block these dates via the Availability Engine – if a customer has booked Tent <span class="font-mono">T001</span> for 2026-08-20 → 2026-08-22, it will not appear for that range.</p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Groups by Tent Type -->
        <?php 
        $grpIdx = 0;
        foreach ($groups as $typeName => $tents): 
            $grpIdx++;
            $availableCount = count(array_filter($tents, static fn (array $t): bool => $t['status'] === 'available'));
        ?>
            <div data-reveal data-reveal-delay="<?= min(300, $grpIdx * 80) ?>" class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-black text-[#0F172A] font-display flex items-center gap-2">
                        <span><?= e($typeName) ?></span>
                        <span class="text-xs font-semibold text-slate-400 font-body">(<?= count($tents) ?> Suites)</span>
                    </h2>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <?= $availableCount ?> of <?= count($tents) ?> Available
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($tents as $tent): ?>
                        <?php
                        $isOccupied = $tent['status'] === 'occupied' && !empty($tent['active_booking_id']);
                        $isReserved = !$isOccupied && !empty($tent['next_booking_id']);
                        $displayStatus = $tent['status'];
                        if ($isReserved) {
                            $displayStatus = 'reserved';
                        }
                        $badges = $statusBadges[$displayStatus] ?? $statusBadges['available'];
                        $label = $statusLabels[$displayStatus] ?? ucfirst((string) $displayStatus);
                        ?>
                        <div class="bg-white rounded-3xl p-5 border <?= $isReserved ? 'border-amber-200 bg-amber-50/20' : 'border-[#E2E8F0]' ?> shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-xl font-black text-[#0F172A] font-display">Tent <?= e($tent['tent_number']) ?></div>
                                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">
                                        Max <?= (int) $tent['capacity'] ?> Guests &middot; <?= $tent['has_ac'] ? '❄️ AC Suite' : '🌿 Eco Breeze' ?>
                                    </p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= e($badges) ?>">
                                    <?= e($label) ?>
                                </span>
                            </div>

                            <?php if ($isOccupied): ?>
                                <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2 text-xs">
                                    <div class="text-[11px] text-slate-500">
                                        Resident: <span class="font-mono font-bold text-[#C2410C]"><?= e($tent['active_booking_reference']) ?></span>
                                        <?php if (!empty($tent['active_guest_name'])): ?>
                                            <span class="text-slate-400">· <?= e($tent['active_guest_name']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($tent['active_check_out'])): ?>
                                        <div class="text-[11px] text-slate-400">Until <?= e(format_date($tent['active_check_out'])) ?></div>
                                    <?php endif; ?>
                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $tent['active_booking_id']) ?>"
                                       class="w-full bg-[#FFF7ED] hover:bg-[#F68A1E] text-[#C2410C] hover:text-white font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center gap-1">
                                        <span>Check Out Guest</span>
                                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                    </a>
                                </div>
                            <?php elseif ($isReserved): ?>
                                <div class="mt-4 pt-3.5 border-t border-amber-100 space-y-2 text-xs bg-amber-50/50 -mx-5 -mb-5 px-5 pb-5 rounded-b-3xl">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 border border-amber-200 text-[10px] font-bold uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Not available for upcoming dates
                                    </div>
                                    <div class="text-[11px] text-slate-600 leading-relaxed">
                                        <span class="font-mono font-bold text-amber-700"><?= e($tent['next_booking_reference']) ?></span>
                                        <span class="text-slate-500">· <?= e($tent['next_booking_status'] ?? 'reserved') ?></span>
                                        <?php if (!empty($tent['next_guest_name'])): ?>
                                            <span class="text-slate-400">· <?= e($tent['next_guest_name']) ?></span>
                                        <?php endif; ?>
                                        <br>
                                        <span class="font-semibold text-slate-700"><?= e(format_date($tent['next_booking_check_in'])) ?> → <?= e(format_date($tent['next_booking_check_out'])) ?></span>
                                        <span class="text-slate-400">· <?= e($tent['next_booking_status'] ?? '') ?> reservation – tent blocked for this range in customer search</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="<?= url('/staff/front_office/booking/' . (int) $tent['next_booking_id']) ?>"
                                           class="flex-1 bg-white hover:bg-amber-500 hover:text-white text-amber-700 border border-amber-200 font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center gap-1">
                                            View Booking
                                        </a>
                                        <a href="<?= url('/staff/front_office/walkin') ?>" class="flex-1 bg-slate-900 hover:bg-black text-white font-bold py-2 rounded-xl text-xs transition-all flex items-center justify-center">
                                            Assign other dates
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                                    <span>Ready for guest</span>
                                    <a href="<?= url('/staff/front_office/walkin') ?>" class="text-[#C2410C] hover:underline font-bold">Assign &rarr;</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
