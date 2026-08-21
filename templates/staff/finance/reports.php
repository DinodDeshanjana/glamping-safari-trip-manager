<?php
/**
 * Modern Revenue & Financial Reports View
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
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Revenue Reports &amp; Analytics</h1>
                    <p class="text-xs text-slate-500 font-medium">Financial breakdown from <?= e(format_date($from)) ?> to <?= e(format_date($to)) ?></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs px-5 py-2 rounded-full shadow-sm transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Print Financial Report</span>
                </button>
            </div>
        </div>

        <!-- Date Range Filter -->
        <form method="get" action="<?= url('/staff/finance/reports') ?>" data-reveal data-reveal-delay="50"
              class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end hover:shadow-md transition-shadow">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="rfrom">From Date</label>
                <input type="date" id="rfrom" name="from" value="<?= e($from) ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="rto">To Date</label>
                <input type="date" id="rto" name="to" value="<?= e($to) ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs py-2.5 rounded-2xl shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                    <span>Apply Custom Range</span>
                </button>
            </div>
        </form>

        <!-- 4 Financial Summary KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Verified Revenue</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">account_balance</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-[#0F172A] mt-2"><?= lkr((float) $summary['total']) ?></div>
                <div class="text-[11px] text-slate-400 mt-1"><?= (int) $summary['payment_count'] ?> verified payment transactions</div>
            </div>

            <div data-reveal data-reveal-delay="50" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Deposits Collected</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-emerald-700 mt-2"><?= lkr((float) $summary['deposits']) ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Confirmed booking deposits</div>
            </div>

            <div data-reveal data-reveal-delay="100" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-sky-700 uppercase tracking-wider">Balances Collected</span>
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">price_check</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-sky-700 mt-2"><?= lkr((float) $summary['balances']) ?></div>
                <div class="text-[11px] text-slate-400 mt-1">Check-out settle balances</div>
            </div>

            <div data-reveal data-reveal-delay="150" class="bg-white rounded-2xl p-5 border border-rose-100 bg-rose-50/20 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Refunds Issued</span>
                    <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">assignment_return</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-rose-600 mt-2">-<?= lkr((float) $summary['refunds']) ?></div>
                <div class="text-[11px] font-bold text-emerald-700 mt-1">Net Earnings: <?= lkr(max(0, (float) $summary['total'] - (float) $summary['refunds'])) ?></div>
            </div>
        </div>

        <!-- 2-Column Tables (Monthly Revenue & Outstanding Balances) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Monthly Revenue Breakdown -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Verified Revenue by Month</h3>
                    </div>
                </div>

                <?php if ($monthly === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No verified revenue records found in this date range.</p>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Month</th>
                                <th class="px-4 py-3.5 text-left">Total Transactions</th>
                                <th class="px-5 py-3.5 text-right">Net Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($monthly as $m): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-4 font-bold text-[#0F172A]"><?= e($m['month']) ?></td>
                                    <td class="px-4 py-4 font-semibold text-slate-600"><?= (int) $m['payment_count'] ?> Transactions</td>
                                    <td class="px-5 py-4 text-right font-black text-[#0F172A]"><?= lkr((float) $m['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Outstanding Balances Board -->
            <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-rose-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Outstanding Guest Balances (<?= lkr((float) $outstandingTotal) ?>)</h3>
                    </div>
                </div>

                <?php if ($outstanding === []): ?>
                    <div class="p-12 text-center text-xs text-slate-400 space-y-1">
                        <span class="material-symbols-outlined text-4xl text-emerald-400 mb-1">task_alt</span>
                        <p class="font-bold text-[#0F172A]">Zero Outstanding Balances</p>
                        <p>All active bookings are fully settled.</p>
                    </div>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Booking Ref</th>
                                <th class="px-4 py-3.5 text-left">Guest Name</th>
                                <th class="px-4 py-3.5 text-left">Tent Suite</th>
                                <th class="px-5 py-3.5 text-right">Balance Due</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($outstanding as $b): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-4 font-mono font-bold text-[#C2410C]">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="hover:underline">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 font-bold text-[#0F172A]"><?= e($b['full_name']) ?></td>
                                    <td class="px-4 py-4 font-medium text-slate-600">Tent <?= e($b['tent_number']) ?></td>
                                    <td class="px-5 py-4 text-right font-black text-rose-600"><?= lkr((float) $b['balance_amount']) ?></td>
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