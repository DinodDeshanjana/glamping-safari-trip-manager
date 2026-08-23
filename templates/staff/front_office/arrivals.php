<?php
/**
 * Modern Front Office Upcoming Arrivals View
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
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">flight_land</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Upcoming Arrivals</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Expected check-ins for the next 14 days &middot; VIP guest reception and room assignments</p>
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

        <!-- Date Filter Toolbar -->
        <form method="get" action="<?= url('/staff/front_office/arrivals') ?>" data-reveal data-reveal-delay="50"
              class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-4 sm:p-5 flex flex-wrap items-end gap-3 hover:shadow-md transition-shadow">
            <div class="flex-1 min-w-[240px]">
                <label for="date" class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Filter by Arrival Date</label>
                <input type="date" id="date" name="date" value="<?= e($selectedDate) ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
            </div>
            <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                <span>Filter</span>
            </button>
            <?php if ($selectedDate !== ''): ?>
                <a href="<?= url('/staff/front_office/arrivals') ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition-all">
                    Clear Filter
                </a>
            <?php endif; ?>
        </form>

        <!-- Arrivals Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/40 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="font-black text-sm text-[#0F172A] font-display">
                        Expected Check-ins (<?= count($bookings) ?>)
                        <?php if ($selectedDate !== ''): ?>
                            <span class="font-semibold text-slate-400 text-xs">&middot; <?= e(format_date($selectedDate)) ?></span>
                        <?php endif; ?>
                    </h3>
                </div>
            </div>

            <?php if ($bookings === []): ?>
                <div class="p-16 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">flight_land</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Arrivals Found</p>
                    <p>There are no scheduled check-ins<?= $selectedDate !== '' ? ' on this date' : ' in this period' ?>.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3 text-left">Booking Ref</th>
                                <th class="px-3 py-3 text-left">Guest Details</th>
                                <th class="px-3 py-3 text-left">Tent Suite</th>
                                <th class="px-3 py-3 text-left">Party</th>
                                <th class="px-3 py-3 text-left">Check-in Date</th>
                                <th class="px-3 py-3 text-left">Payment Status</th>
                                <th class="px-3 py-3 text-right">Balance Due</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($bookings as $b): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5 font-mono font-bold text-[#C2410C]">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="hover:underline">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="font-bold text-[#0F172A] text-xs"><?= e($b['full_name']) ?></div>
                                        <div class="text-xs text-slate-400 font-medium"><?= e($b['phone'] ?? '-') ?></div>
                                    </td>
                                    <td class="px-3 py-3.5 font-semibold text-[#0F172A]">
                                        Tent <?= e($b['tent_number']) ?> <span class="text-slate-400 text-xs font-normal">&middot; <?= e($b['tent_type_name']) ?></span>
                                    </td>
                                    <td class="px-3 py-3.5 font-medium text-slate-600 text-xs"><?= (int) $b['number_of_guests'] ?> Guests</td>
                                    <td class="px-3 py-3.5 font-bold text-[#0F172A] text-xs"><?= e(format_date($b['check_in'])) ?></td>
                                    <td class="px-3 py-3.5">
                                        <?php if ($b['status'] === 'payment_verified'): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Paid In Full</span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">Confirmed</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-3.5 text-right font-black text-[#0F172A] text-xs <?= (float) $b['balance_amount'] > 0 ? 'text-rose-600' : '' ?>">
                                        <?= lkr((float) $b['balance_amount']) ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 justify-end">
                                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                               class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] font-bold text-xs transition-colors inline-block">
                                                View Stay
                                            </a>
                                            <?php if (in_array($b['status'], ['confirmed', 'payment_verified'], true)): ?>
                                                <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>"
                                                   class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-all inline-block">
                                                    Check In &rarr;
                                                </a>
                                            <?php elseif ($b['status'] === 'checked_in'): ?>
                                                <span class="px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs">Checked In</span>
                                            <?php endif; ?>
                                        </div>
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
