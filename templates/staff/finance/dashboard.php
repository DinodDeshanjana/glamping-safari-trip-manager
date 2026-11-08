<?php
/**
 * Redesigned Finance Officer Dashboard — Modern Tablet SaaS Layout
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

include __DIR__ . '/../../layouts/header.php';

$slipIsImage = static function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};

$totalFinancialVolume = (float) $revenueThisMonth + (float) $outstandingTotal;
$collectionHealthRate = ($totalFinancialVolume > 0) ? round(((float) $revenueThisMonth / $totalFinancialVolume) * 100, 1) : 100;
?>

<div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1650px] mx-auto w-full flex-1">
    <?php include __DIR__ . '/_flash.php'; ?>
    
    <!-- Page Title & Financial Subheader -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">Finance &amp; Revenue Command</h1>
            <p class="text-xs font-semibold text-slate-400 mt-0.5">
                Verify bank slips, audit cashflows, and reconcile guest balances in real time
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-black bg-white border border-[#E2E8F0] shadow-2xs text-slate-600 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Audit Status: Live Reconciliation</span>
            </span>
        </div>
    </div>

    <!-- 4 Top Modern KPI Cards (Tablet Layout matching Admin & Front Office) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Card 1: Pending Slip Verifications -->
        <a href="<?= url('/staff/finance/pending') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-orange-200 transition-all cursor-pointer block">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Slips</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                    <?= (int) $pendingCount ?> <span class="text-xs font-bold text-slate-400">Queue</span>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-[#C2410C] bg-[#FFF7ED] px-2 py-0.5 rounded-full border border-[#FED7AA]">
                    <span>Review Bank Slips Queue</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">receipt_long</span>
            </div>
        </a>

        <!-- Card 2: Verified Today -->
        <div class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-emerald-200 transition-all">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Verified Today</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1 truncate" title="<?= lkr((float) $verifiedToday) ?>">
                    <?= lkr((float) $verifiedToday) ?>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    <span>Daily Receipts</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">today</span>
            </div>
        </div>

        <!-- Card 3: Revenue This Month -->
        <a href="<?= url('/staff/finance/reports') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-sky-200 transition-all cursor-pointer block">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Revenue This Month</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1 truncate" title="<?= lkr((float) $revenueThisMonth) ?>">
                    <?= lkr((float) $revenueThisMonth) ?>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200">
                    <span>MTD Realized &bull; Reports &rarr;</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">trending_up</span>
            </div>
        </a>

        <!-- Card 4: Outstanding Balances -->
        <div class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-rose-200 transition-all">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Outstanding Balances</span>
                <h3 class="text-xl sm:text-2xl font-black text-rose-600 font-display mt-1 truncate" title="<?= lkr((float) $outstandingTotal) ?>">
                    <?= lkr((float) $outstandingTotal) ?>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                    <span>Pending Check-Out</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-rose-600 group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">credit_card_off</span>
            </div>
        </div>

    </div>

    <!-- Middle Bento Grid (Cashflow Wave Chart + Collection Health Arc) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left 8-Cols: Real Cashflow Spline Wave Chart -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
            
            <!-- Chart Header with Interactive Range Toggle & Legend -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]" id="cashflowChartDot"></span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider" id="cashflowChartTitle">Revenue Trend &amp; Collections Flow</h3>
                    </div>
                    <p class="text-xs font-medium text-slate-400 mt-0.5" id="cashflowChartSubtitle">
                        Verified monthly guest deposits &amp; settlements (Past 6 Months)
                    </p>
                </div>
                
                <!-- Toggle Buttons & Legend Badges -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <!-- Toggle Pills -->
                    <div class="inline-flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1">
                        <button type="button" id="btnMode6Months"
                                class="px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer">
                            Past 6 Months
                        </button>
                        <button type="button" id="btnMode30Days"
                                class="px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer">
                            Past 30 Days
                        </button>
                    </div>

                    <!-- Legend Badges -->
                    <div class="hidden sm:flex items-center gap-1.5 text-xs font-bold bg-[#F4F6FA] p-1 rounded-full border border-slate-200/80 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-black border border-emerald-200/60">
                            &bull; Verified Realized
                        </span>
                    </div>
                </div>
            </div>

            <!-- Real-Time Metrics Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryTotalLabel">Period Verified Revenue</span>
                    <span class="text-base sm:text-lg font-black text-emerald-600 font-display" id="summaryTotalValue">
                        <?= lkr((float) $total6m) ?>
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryAvgLabel">Monthly Average</span>
                    <span class="text-base sm:text-lg font-black text-[#0F172A] font-display" id="summaryAvgValue">
                        <?= lkr((float) ($total6m / max(1, count($monthlyRevenue)))) ?>
                    </span>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryTransLabel">Transactions Count</span>
                    <span class="text-base sm:text-lg font-black text-purple-600 font-display" id="summaryTransValue">
                        <?= array_sum(array_column($monthlyRevenue, 'payment_count')) ?> Paid
                    </span>
                </div>
            </div>

            <!-- Chart Canvas -->
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="financeCashflowChart"></canvas>
            </div>
        </div>

        <!-- Right 4-Cols: Collection Ratio Arc & Audit Card -->
        <div class="lg:col-span-4 space-y-5 flex flex-col justify-between">
            
            <!-- Collection Ratio 180° Semi-Circular Gauge (Matching Front Office & Admin) -->
            <div class="bg-white rounded-3xl p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)]">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-black text-xs text-slate-400 uppercase tracking-wider">Collection Ratio</h3>
                    <span class="text-xs font-bold text-slate-500">MTD Reconciled</span>
                </div>
                
                <!-- Semi-Circular Radial Doughnut Gauge -->
                <div class="relative w-48 h-28 mx-auto my-3 flex items-center justify-center">
                    <canvas id="financeCollectionGaugeChart"></canvas>
                    <div class="absolute bottom-2 text-center">
                        <span class="text-2xl font-black text-[#0F172A] font-display"><?= $collectionHealthRate ?>%</span>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide">Collected</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 text-center text-xs">
                    <div class="bg-emerald-50/60 rounded-xl p-2.5 border border-emerald-100">
                        <span class="block text-[10px] font-black text-emerald-800 uppercase">Collected (MTD)</span>
                        <span class="text-xs font-black text-emerald-700 truncate block mt-0.5" title="<?= lkr((float) $revenueThisMonth) ?>">
                            <?= lkr((float) $revenueThisMonth) ?>
                        </span>
                    </div>
                    <div class="bg-rose-50/60 rounded-xl p-2.5 border border-rose-100">
                        <span class="block text-[10px] font-black text-rose-800 uppercase">Outstanding</span>
                        <span class="text-xs font-black text-rose-700 truncate block mt-0.5" title="<?= lkr((float) $outstandingTotal) ?>">
                            <?= lkr((float) $outstandingTotal) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Financial Audit Callout -->
            <div class="bg-gradient-to-br from-[#0F172A] to-slate-800 text-white rounded-3xl p-5 shadow-lg relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#F68A1E]/10 rounded-full blur-2xl pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#F68A1E]">Treasury &amp; Audit</span>
                        <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">account_balance</span>
                    </div>
                    <h4 class="text-base font-black font-display">Revenue Reports &amp; Ledger</h4>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        Export formal monthly statements, tax reconciliations, and review complete payment traces.
                    </p>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <a href="<?= url('/staff/finance/reports') ?>"
                       class="flex-1 inline-flex items-center justify-center gap-1 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-sm transition-colors">
                        <span>Revenue Reports</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                    <a href="<?= url('/staff/finance/payments') ?>"
                       class="inline-flex items-center justify-center p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-sm transition-colors" title="Full Ledger">
                        <span class="material-symbols-outlined text-[16px]">history</span>
                    </a>
                </div>
            </div>

        </div>

    </div>

    <!-- Financial Activity Tables (Pending Slips & Recent Verified Log) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Pending Verifications Stream -->
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/40 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider">Pending Bank Slips Queue</h3>
                </div>
                <a href="<?= url('/staff/finance/pending') ?>" class="text-xs font-bold text-[#C2410C] hover:underline flex items-center gap-1">
                    <span>View All (<?= (int) $pendingCount ?>)</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>

            <?php if ($pendingPayments === []): ?>
                <div class="p-10 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200/60 shadow-2xs">
                        <span class="material-symbols-outlined text-[24px]">task_alt</span>
                    </div>
                    <h4 class="font-black text-sm text-[#0F172A]">All Slips Cleared!</h4>
                    <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">No customer payments currently awaiting verification.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Booking</th>
                                <th class="px-3 py-3 text-left">Guest</th>
                                <th class="px-3 py-3 text-right">Amount</th>
                                <th class="px-4 py-3 text-right">Verification Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($pendingPayments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5 font-mono font-bold text-[#C2410C]">
                                        <?= e($p['booking_reference']) ?>
                                    </td>
                                    <td class="px-3 py-3.5 font-semibold text-[#0F172A]"><?= e($p['full_name']) ?></td>
                                    <td class="px-3 py-3.5 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                               data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                               class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors">Slip</a>
                                            
                                            <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-xs transition-all cursor-pointer">Verify</button>
                                            </form>

                                            <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>" class="inline"
                                                  onsubmit="return confirm('Reject this payment? The customer can upload a new slip.');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl text-xs transition-colors cursor-pointer">Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Verified Payments -->
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/40 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider">Recent Verified Transactions</h3>
                </div>
                <a href="<?= url('/staff/finance/payments') ?>" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                    <span>Full History</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>

            <?php if ($recentVerified === []): ?>
                <p class="p-10 text-center text-xs text-slate-400">No verified payment transactions recorded yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Booking</th>
                                <th class="px-3 py-3 text-left">Type</th>
                                <th class="px-3 py-3 text-left">Method</th>
                                <th class="px-3 py-3 text-right">Amount</th>
                                <th class="px-3 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($recentVerified as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5 font-mono font-bold text-[#C2410C]">
                                        <?= e($p['booking_reference']) ?>
                                    </td>
                                    <td class="px-3 py-3.5 capitalize font-semibold text-[#0F172A]"><?= e($p['payment_type']) ?></td>
                                    <td class="px-3 py-3.5 capitalize text-slate-600"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="px-3 py-3.5 text-right font-black text-[#0F172A] <?= $p['payment_type'] === 'refund' ? 'text-rose-600' : '' ?>">
                                        <?= lkr((float) $p['amount']) ?>
                                    </td>
                                    <td class="px-3 py-3.5 text-slate-400"><?= e(format_date($p['payment_date'])) ?></td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>"
                                           class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors">Details</a>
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

<!-- Chart.js CDN (Cached / Fast) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Prepare Cashflow Analytical Data from Backend
    var monthlyData = <?= json_encode($monthlyRevenue ?? []) ?>;
    var dailyData = <?= json_encode($dailyRevenue ?? []) ?>;

    var monthLabels = monthlyData.map(function (item) { return item.full_label || item.label; });
    var monthTotals = monthlyData.map(function (item) { return parseFloat(item.total) || 0; });
    var monthCounts = monthlyData.map(function (item) { return parseInt(item.payment_count) || 0; });

    var dailyLabels = dailyData.map(function (item) { return item.label; });
    var dailyTotals = dailyData.map(function (item) { return parseFloat(item.total) || 0; });
    var dailyCounts = dailyData.map(function (item) { return parseInt(item.payment_count) || 0; });

    var total6mVal = <?= (float) $total6m ?>;
    var total30dVal = <?= (float) $total30d ?>;
    var count6mVal = monthCounts.reduce(function (a, b) { return a + b; }, 0);
    var count30dVal = dailyCounts.reduce(function (a, b) { return a + b; }, 0);

    function formatLKR(val) {
        return 'LKR ' + Number(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // 2. Initialize Cashflow Spline Wave Chart
    var chartElem = document.getElementById('financeCashflowChart');
    if (chartElem) {
        var ctx = chartElem.getContext('2d');
        
        var gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.22)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        var cashflowChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Verified Revenue',
                        data: monthTotals,
                        borderColor: '#10B981',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#10B981',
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
                        cornerRadius: 12,
                        callbacks: {
                            label: function (context) {
                                return 'Verified: ' + formatLKR(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 11, weight: '600' }, color: '#94A3B8' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { family: 'Inter', size: 11 },
                            color: '#94A3B8',
                            callback: function (value) {
                                if (value >= 1000000) return 'LKR ' + (value / 1000000).toFixed(1) + 'M';
                                if (value >= 1000) return 'LKR ' + (value / 1000).toFixed(0) + 'k';
                                return 'LKR ' + value;
                            }
                        }
                    }
                }
            }
        });

        // 3. Interactive Range Toggle Buttons (Past 6 Months vs Past 30 Days)
        var btn6m = document.getElementById('btnMode6Months');
        var btn30d = document.getElementById('btnMode30Days');
        var summaryTotalLabel = document.getElementById('summaryTotalLabel');
        var summaryTotalValue = document.getElementById('summaryTotalValue');
        var summaryAvgLabel = document.getElementById('summaryAvgLabel');
        var summaryAvgValue = document.getElementById('summaryAvgValue');
        var summaryTransLabel = document.getElementById('summaryTransLabel');
        var summaryTransValue = document.getElementById('summaryTransValue');
        var chartSub = document.getElementById('cashflowChartSubtitle');

        if (btn6m && btn30d) {
            btn6m.addEventListener('click', function () {
                btn6m.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn30d.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';
                
                if (chartSub) chartSub.textContent = 'Verified monthly guest deposits & settlements (Past 6 Months)';
                if (summaryTotalLabel) summaryTotalLabel.textContent = '6-Month Verified Total';
                if (summaryTotalValue) summaryTotalValue.textContent = formatLKR(total6mVal);
                if (summaryAvgLabel) summaryAvgLabel.textContent = 'Monthly Average';
                if (summaryAvgValue) summaryAvgValue.textContent = formatLKR(total6mVal / Math.max(1, monthTotals.length));
                if (summaryTransLabel) summaryTransLabel.textContent = '6-Month Transactions';
                if (summaryTransValue) summaryTransValue.textContent = count6mVal + ' Paid';

                cashflowChart.data.labels = monthLabels;
                cashflowChart.data.datasets[0].data = monthTotals;
                cashflowChart.update();
            });

            btn30d.addEventListener('click', function () {
                btn30d.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn6m.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartSub) chartSub.textContent = 'Daily recorded payments & cashflow movements (Past 30 Days)';
                if (summaryTotalLabel) summaryTotalLabel.textContent = '30-Day Verified Total';
                if (summaryTotalValue) summaryTotalValue.textContent = formatLKR(total30dVal);
                if (summaryAvgLabel) summaryAvgLabel.textContent = 'Daily Average';
                if (summaryAvgValue) summaryAvgValue.textContent = formatLKR(total30dVal / Math.max(1, dailyTotals.length));
                if (summaryTransLabel) summaryTransLabel.textContent = '30-Day Transactions';
                if (summaryTransValue) summaryTransValue.textContent = count30dVal + ' Paid';

                cashflowChart.data.labels = dailyLabels;
                cashflowChart.data.datasets[0].data = dailyTotals;
                cashflowChart.update();
            });
        }
    }

    // 4. Collection Ratio 180° Semi-Circular Gauge (Matching Front Office & Admin)
    var gaugeElem = document.getElementById('financeCollectionGaugeChart');
    if (gaugeElem) {
        var collectionPct = <?= (float) $collectionHealthRate ?>;
        var remainingPct = Math.max(0, 100 - collectionPct);

        new Chart(gaugeElem, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [collectionPct, remainingPct],
                    backgroundColor: ['#10B981', '#F1F5F9'],
                    borderWidth: 0,
                    circumference: 180,
                    rotation: -90,
                    borderRadius: [12, 12]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                }
            }
        });
    }
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>