<?php
/**
 * Modern Front Office Daily Reports View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">monitoring</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Front Office Daily Audit</h1>
                    <p class="text-xs text-slate-500 font-medium">Operations summary and collection audit for <?= e(format_date($today)) ?></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-sm transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Print Daily Audit</span>
                </button>
            </div>
        </div>

        <!-- 8 Front Office KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Today's Arrivals</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">flight_land</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-emerald-700 mt-2"><?= (int) $arrivals ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Expected check-in parties</div>
            </div>

            <div data-reveal data-reveal-delay="50" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Today's Departures</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">flight_takeoff</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-amber-700 mt-2"><?= (int) $departures ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Scheduled check-out parties</div>
            </div>

            <div data-reveal data-reveal-delay="100" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-sky-700 uppercase tracking-wider">In-House Guests</span>
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">bed</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-sky-700 mt-2"><?= (int) $inHouse ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Currently residing guests</div>
            </div>

            <div data-reveal data-reveal-delay="150" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#C2410C] uppercase tracking-wider">Tent Occupancy</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cottage</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#0F172A] mt-2"><?= e(number_format((float) $occupancyRate, 1)) ?>%</div>
                <div class="text-[11px] text-slate-400 mt-1"><?= (int) $occupiedTents ?> of <?= (int) $totalTents ?> suites occupied</div>
            </div>

            <div data-reveal data-reveal-delay="200" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Deposits Collected</span>
                    <span class="material-symbols-outlined text-slate-400 text-[18px]">payments</span>
                </div>
                <div class="text-2xl font-black text-[#0F172A] mt-2"><?= lkr((float) $depositsCollected) ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Advance reservation deposits</div>
            </div>

            <div data-reveal data-reveal-delay="250" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Balances Collected</span>
                    <span class="material-symbols-outlined text-slate-400 text-[18px]">price_check</span>
                </div>
                <div class="text-2xl font-black text-[#0F172A] mt-2"><?= lkr((float) $balanceCollected) ?></div>
                <div class="text-[11px] text-slate-400 mt-1">At check-out desk settlements</div>
            </div>

            <div data-reveal data-reveal-delay="300" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Walk-in Revenue</span>
                    <span class="material-symbols-outlined text-emerald-600 text-[18px]">store</span>
                </div>
                <div class="text-2xl font-black text-emerald-700 mt-2"><?= lkr((float) $walkinRevenue) ?></div>
                <div class="text-[11px] text-slate-400 mt-1">On-arrival direct bookings</div>
            </div>

            <div data-reveal data-reveal-delay="350" class="bg-white rounded-2xl p-5 border border-[#FED7AA] bg-[#FFFBF5] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#C2410C] uppercase tracking-wider">Total Desk Intake</span>
                    <span class="w-8 h-8 rounded-xl bg-[#F68A1E] text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-[#C2410C] mt-2"><?= lkr((float) ($depositsCollected + $balanceCollected)) ?></div>
                <div class="text-[11px] font-bold text-[#F68A1E] mt-1">Verified total cash &amp; bank transfer</div>
            </div>
        </div>

        <!-- 2 Analytical Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Today's Verified Payments -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Today's Verified Payments</h3>
                    </div>
                </div>

                <?php if ($todayPayments === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No verified payments recorded today.</p>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Booking Ref</th>
                                <th class="px-4 py-3.5 text-left">Guest Name</th>
                                <th class="px-4 py-3.5 text-left">Payment Method</th>
                                <th class="px-5 py-3.5 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($todayPayments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-4 font-mono font-bold text-[#C2410C]">
                                        <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>" class="hover:underline">
                                            <?= e($p['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 font-bold text-[#0F172A]"><?= e($p['full_name']) ?></td>
                                    <td class="px-4 py-4 capitalize text-slate-500"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="px-5 py-4 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Monthly Revenue Breakdown -->
            <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-slate-50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-slate-700"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Monthly Performance Archive</h3>
                    </div>
                </div>

                <?php if ($monthly === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No monthly revenue archives available.</p>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Billing Month</th>
                                <th class="px-4 py-3.5 text-left">Completed Payments</th>
                                <th class="px-5 py-3.5 text-right">Total Intake</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($monthly as $m): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-4 font-bold text-[#0F172A]"><?= e(date('F Y', strtotime((string) $m['month'] . '-01'))) ?></td>
                                    <td class="px-4 py-4 font-semibold text-slate-600"><?= (int) $m['payment_count'] ?> Transactions</td>
                                    <td class="px-5 py-4 text-right font-black text-[#0F172A]"><?= lkr((float) $m['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
