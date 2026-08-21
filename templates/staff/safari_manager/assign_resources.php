<?php
/**
 * Modern Safari Resources Assignment View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">assignment_turned_in</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Assign Safari Resources</h1>
                    <p class="text-xs text-slate-500 font-medium">Booking <span class="font-mono font-bold text-[#C2410C]"><?= e($booking['booking_reference']) ?></span> &middot; Tent <?= e($booking['tent_number']) ?> (<?= e($booking['tent_type_name']) ?>)</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="<?= url('/staff/safari_manager') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dispatch</span>
                </a>
                <form method="post" action="<?= url('/staff/safari_manager/assign/booking') ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">bolt</span>
                        <span>Auto-Assign All</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Safaris List Cards -->
        <?php if ($safaris === []): ?>
            <div data-reveal data-reveal-delay="100" class="bg-white border border-[#E2E8F0] rounded-3xl p-12 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)]">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">pets</span>
                <p class="font-bold text-[#0F172A]">No Safaris In This Booking</p>
                <p class="text-xs text-slate-400 mt-1">This reservation does not include any scheduled game drive packages.</p>
            </div>
        <?php else: ?>
            <div data-reveal data-reveal-delay="100" class="space-y-4">
                <?php foreach ($safaris as $s): ?>
                    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 hover:shadow-md transition-shadow">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $s['assignment_status'] === 'assigned' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                        <?= $s['assignment_status'] === 'assigned' ? 'Assigned' : 'Pending' ?>
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500">
                                    🗓 <?= e(format_date($s['safari_date'])) ?> &middot; <?= e($s['slot_name']) ?> Slot (<?= e(substr((string) $s['start_time'], 0, 5)) ?> - <?= e(substr((string) $s['end_time'], 0, 5)) ?>) &middot; <?= (int) $s['guest_count'] ?> Guests
                                </div>
                                <?php if ($s['assignment_status'] === 'assigned'): ?>
                                    <div class="pt-1">
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-md font-bold text-[11px]">
                                            <span class="material-symbols-outlined text-[14px]">check</span>
                                            <span><?= e($s['guide_name'] ?? 'No guide') ?> &plus; <?= e($s['vehicle_name'] ?? 'No vehicle') ?></span>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Assignment Form -->
                            <form method="post" action="<?= url('/staff/safari_manager/assign/safari') ?>" class="flex flex-wrap gap-2 items-end">
                                <?= csrf_field() ?>
                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Select Guide</label>
                                    <select name="guide_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-1.5 text-xs bg-[#F8FAFC] font-semibold text-[#0F172A] outline-none">
                                        <option value="">-- Choose Guide --</option>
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
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Select 4x4 Jeep</label>
                                    <select name="vehicle_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-1.5 text-xs bg-[#F8FAFC] font-semibold text-[#0F172A] outline-none">
                                        <option value="">-- Choose Vehicle --</option>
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
                                <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs transition-all">
                                    Assign Resources
                                </button>
                            </form>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>