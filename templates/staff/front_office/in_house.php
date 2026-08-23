<?php
/**
 * Modern Front Office In-House Guests View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">bed</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">In-House Guests</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Currently checked-in resident guests &middot; Active tent suite occupancy</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-4.5 py-2.5 rounded-xl shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[16px]">person_add</span>
                    <span>+ Walk-in Booking</span>
                </a>
            </div>
        </div>

        <!-- In-House Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-sky-50/40 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                    <h3 class="font-black text-sm text-[#0F172A] font-display">Resident Guests (<?= count($bookings) ?>)</h3>
                </div>
            </div>

            <?php if ($bookings === []): ?>
                <div class="p-16 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">hotel</span>
                    <p class="font-bold text-[#0F172A] text-sm">No In-House Guests</p>
                    <p>There are no guests currently checked in to the resort.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3 text-left">Guest Details</th>
                                <th class="px-3 py-3 text-left">Booking Ref</th>
                                <th class="px-3 py-3 text-left">Tent Suite</th>
                                <th class="px-3 py-3 text-left">Party Size</th>
                                <th class="px-3 py-3 text-left">Check-out Date</th>
                                <th class="px-3 py-3 text-center">Remaining Stay</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($bookings as $b):
                                $daysLeft = max(0, (int) ceil((strtotime((string) $b['check_out']) - strtotime($today)) / 86400));
                            ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-[#0F172A] text-xs"><?= e($b['full_name']) ?></div>
                                        <div class="text-xs text-slate-400 font-medium"><?= e($b['email']) ?></div>
                                    </td>
                                    <td class="px-3 py-3.5 font-mono font-bold text-[#C2410C]">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="hover:underline">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="font-bold text-[#0F172A] text-xs">Tent <?= e($b['tent_number']) ?></div>
                                        <div class="text-xs text-slate-400 font-medium"><?= e($b['tent_type_name']) ?></div>
                                    </td>
                                    <td class="px-3 py-3.5 font-semibold text-slate-600 text-xs"><?= (int) $b['number_of_guests'] ?> Guests</td>
                                    <td class="px-3 py-3.5 font-bold text-[#0F172A] text-xs"><?= e(format_date($b['check_out'])) ?></td>
                                    <td class="px-3 py-3.5 text-center">
                                        <?php if ($daysLeft <= 1): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                <?= $daysLeft === 0 ? 'Departs Today' : 'Departs Tomorrow' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <?= $daysLeft ?> Days Left
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                        <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                           class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] font-bold text-xs transition-colors inline-block">
                                            View Stay
                                        </a>
                                        <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                           class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs shadow-xs transition-all inline-block">
                                            Check Out &rarr;
                                        </a>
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
