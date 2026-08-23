<?php
/**
 * Modern Safari Daily Schedule View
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
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">calendar_month</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Daily Safari Schedule</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1"><?= e(format_date($date)) ?> &middot; <?= count($safaris) ?> game drive session(s) scheduled</p>
                </div>
            </div>

            <!-- Date Navigation & Picker -->
            <div class="flex flex-wrap items-center gap-2">
                <form method="get" action="<?= url('/staff/front_office/safari-schedule') ?>" class="flex items-center gap-1.5">
                    <input type="date" id="date" name="date" value="<?= e($date) ?>"
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 text-xs font-bold text-[#0F172A] bg-[#F8FAFC] outline-none shadow-2xs">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer">Show</button>
                </form>

                <div class="flex items-center gap-1">
                    <a href="<?= url('/staff/front_office/safari-schedule?date=' . $prevDate) ?>"
                       class="px-3 py-2 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                        &larr; Prev
                    </a>
                    <a href="<?= url('/staff/front_office/safari-schedule?date=' . $nextDate) ?>"
                       class="px-3 py-2 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                        Next &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Schedule Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                <h3 class="font-black text-sm text-[#0F172A] font-display">Game Drives Roster (<?= count($safaris) ?>)</h3>
            </div>

            <?php if ($safaris === []): ?>
                <div class="p-16 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">pets</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Safaris Scheduled</p>
                    <p>There are no game drives scheduled on <?= e(format_date($date)) ?>.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3 text-left">Time Slot</th>
                                <th class="px-3 py-3 text-left">Tour Package</th>
                                <th class="px-3 py-3 text-left">Guests</th>
                                <th class="px-3 py-3 text-left">Booking Ref</th>
                                <th class="px-3 py-3 text-left">Lead Guest</th>
                                <th class="px-3 py-3 text-left">Assigned Guide</th>
                                <th class="px-3 py-3 text-left">Assigned Jeep</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($safaris as $s): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-[#0F172A] text-xs"><?= e($s['slot_name']) ?></div>
                                        <div class="text-xs text-slate-400"><?= e(date('h:i A', strtotime((string) $s['start_time']))) ?> &ndash; <?= e(date('h:i A', strtotime((string) $s['end_time']))) ?></div>
                                    </td>
                                    <td class="px-3 py-3.5 font-bold text-[#0F172A] text-xs"><?= e($s['package_name']) ?></td>
                                    <td class="px-3 py-3.5 font-semibold text-slate-600 text-xs"><?= (int) $s['guest_count'] ?> Guests</td>
                                    <td class="px-3 py-3.5 font-mono font-bold text-[#C2410C] text-xs">
                                        <a href="<?= url('/booking/' . (int) $s['booking_id']) ?>" class="hover:underline">
                                            <?= e($s['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5 font-medium text-slate-700 text-xs"><?= e($s['guest_name']) ?></td>
                                    <td class="px-3 py-3.5">
                                        <?php if (!empty($s['guide_name'])): ?>
                                            <span class="inline-flex items-center gap-1 font-bold text-[#0F172A] text-xs">
                                                <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">person</span>
                                                <span><?= e($s['guide_name']) ?></span>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-amber-600 font-semibold italic text-xs">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <?php if (!empty($s['vehicle_name'])): ?>
                                            <span class="inline-flex items-center gap-1 font-bold text-[#0F172A] text-xs">
                                                <span class="material-symbols-outlined text-[14px] text-emerald-600">directions_car</span>
                                                <span><?= e($s['vehicle_name']) ?></span>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-amber-600 font-semibold italic text-xs">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                            <?= e(str_replace('_', ' ', (string) $s['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
