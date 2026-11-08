<?php
/**
 * Admin Verified Revenue Report
 * Destination for the dashboard "Total Verified Revenue" KPI card.
 * Primary Brand Color: #F68A1E (Sunset Orange) · Slate (#0F172A)
 */
include __DIR__ . '/../layouts/header.php';

$totalVerifiedRevenue = (float) ($totalVerifiedRevenue ?? 0);
$thisMonthRevenue = (float) ($thisMonthRevenue ?? 0);
$pendingAmount = (float) ($pendingAmount ?? 0);
$pendingCount = (int) ($pendingCount ?? 0);

$breakdown = $revenueBreakdown ?? [];
$deposits = (float) ($breakdown['deposits'] ?? 0);
$balances = (float) ($breakdown['balances'] ?? 0);
$refunds = (float) ($breakdown['refunds'] ?? 0);
$verifiedCount = (int) ($breakdown['payment_count'] ?? 0);

$monthlyRevenue = is_array($monthlyRevenue ?? null) ? $monthlyRevenue : [];
$verifiedPayments = is_array($verifiedPayments ?? null) ? $verifiedPayments : [];

$sixMonthTotal = (float) array_sum(array_column($monthlyRevenue, 'total'));
$peakMonthTotal = 0.0;
foreach ($monthlyRevenue as $month) {
    $peakMonthTotal = max($peakMonthTotal, (float) ($month['total'] ?? 0));
}

$typeBadges = [
    'deposit' => 'bg-sky-50 text-sky-700 border-sky-200',
    'balance' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'refund' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$methodLabels = [
    'bank_transfer' => 'Bank Transfer',
    'cash' => 'Cash',
    'card' => 'Card',
];
?>

<div class="px-3 sm:px-6 lg:px-8 py-5 space-y-5 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-4">

        <!-- Header Strip -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FFF7ED] border border-[#FED7AA]/70 flex items-center justify-center text-[#F68A1E] shrink-0">
                    <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">Verified Revenue</h1>
                    <p class="text-xs text-slate-500 font-medium">Money actually received &middot; verified deposits + balances minus refunds</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/admin') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/admin/payments') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Payment Overrides<?= $pendingCount > 0 ? ' (' . $pendingCount . ')' : '' ?></span>
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Total Verified Revenue</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-xl sm:text-2xl font-black text-[#0F172A] font-display leading-none truncate" title="<?= lkr($totalVerifiedRevenue) ?>"><?= lkr($totalVerifiedRevenue) ?></p>
                    <span class="material-symbols-outlined text-[#F68A1E]">payments</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400"><?= $verifiedCount ?> verified transaction<?= $verifiedCount === 1 ? '' : 's' ?></p>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Revenue This Month</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-xl sm:text-2xl font-black text-[#0F172A] font-display leading-none truncate" title="<?= lkr($thisMonthRevenue) ?>"><?= lkr($thisMonthRevenue) ?></p>
                    <span class="material-symbols-outlined text-indigo-500">trending_up</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400"><?= e(date('F Y')) ?> to date</p>
            </div>

            <a href="<?= url('/admin/payments') ?>"
               class="group bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] hover:border-amber-300 hover:shadow-md transition-all">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Pending Verification</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-xl sm:text-2xl font-black text-amber-600 font-display leading-none truncate" title="<?= lkr($pendingAmount) ?>"><?= lkr($pendingAmount) ?></p>
                    <span class="material-symbols-outlined text-amber-500 group-hover:scale-105 transition-transform">hourglass_top</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-amber-600"><?= $pendingCount ?> slip<?= $pendingCount === 1 ? '' : 's' ?> awaiting review &rarr;</p>
            </a>

            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Refunds Issued</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-xl sm:text-2xl font-black <?= $refunds > 0 ? 'text-rose-600' : 'text-[#0F172A]' ?> font-display leading-none truncate" title="<?= lkr($refunds) ?>"><?= lkr($refunds) ?></p>
                    <span class="material-symbols-outlined text-rose-400">undo</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400">Deducted from gross receipts</p>
            </div>
        </div>

        <!-- Payment Mix -->
        <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="font-black text-sm text-[#0F172A] font-display">Revenue Composition</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Verified receipts only &middot; refunds shown separately and deducted from the total</p>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 w-fit">
                    <span class="material-symbols-outlined text-[14px]">verified</span>
                    Verified ledger
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-xl border border-sky-200/70 bg-sky-50/50 p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-sky-700">Deposits Received</span>
                        <span class="material-symbols-outlined text-sky-500 text-[18px]">savings</span>
                    </div>
                    <p class="mt-1.5 text-lg font-black text-[#0F172A] font-display"><?= lkr($deposits) ?></p>
                </div>
                <div class="rounded-xl border border-indigo-200/70 bg-indigo-50/50 p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Balances Received</span>
                        <span class="material-symbols-outlined text-indigo-500 text-[18px]">account_balance</span>
                    </div>
                    <p class="mt-1.5 text-lg font-black text-[#0F172A] font-display"><?= lkr($balances) ?></p>
                </div>
                <div class="rounded-xl border border-rose-200/70 bg-rose-50/50 p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-rose-700">Refunds Deducted</span>
                        <span class="material-symbols-outlined text-rose-500 text-[18px]">keyboard_return</span>
                    </div>
                    <p class="mt-1.5 text-lg font-black text-[#0F172A] font-display"><?= lkr($refunds) ?></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

            <!-- 6-Month Trend -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 bg-gradient-to-r from-[#FFF7ED]/60 to-white">
                    <h2 class="font-black text-sm text-[#0F172A] font-display">Last 6 Months</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Verified revenue by month</p>
                    <p class="mt-2 text-lg font-black text-[#F68A1E] font-display"><?= lkr($sixMonthTotal) ?></p>
                </div>
                <div class="p-4 sm:p-5 space-y-3">
                    <?php if ($monthlyRevenue === []): ?>
                        <p class="text-xs text-slate-400 text-center py-6">No verified revenue recorded yet.</p>
                    <?php else: ?>
                        <?php foreach ($monthlyRevenue as $month): ?>
                            <?php
                            $monthTotal = (float) ($month['total'] ?? 0);
                            $barWidth = ($peakMonthTotal > 0 && $monthTotal > 0) ? max(2, (int) round(($monthTotal / $peakMonthTotal) * 100)) : 0;
                            ?>
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[11px] font-bold">
                                    <span class="text-slate-500"><?= e($month['full_label'] ?? $month['label'] ?? '') ?></span>
                                    <span class="font-mono <?= $monthTotal > 0 ? 'text-[#0F172A]' : 'text-slate-300' ?>"><?= lkr($monthTotal) ?></span>
                                </div>
                                <div class="mt-1.5 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-[#F68A1E] to-[#FB923C]" style="width: <?= $barWidth ?>%"></div>
                                </div>
                                <p class="mt-1 text-[10px] font-semibold text-slate-400"><?= (int) ($month['payment_count'] ?? 0) ?> transaction<?= (int) ($month['payment_count'] ?? 0) === 1 ? '' : 's' ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Verified Payments Ledger -->
            <div class="xl:col-span-2 bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-[#F8FAFC]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <div>
                            <h2 class="font-black text-sm text-[#0F172A] font-display">Verified Payments (<?= count($verifiedPayments) ?>)</h2>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Newest first &middot; deposits, balances and refunds</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">Verified</span>
                </div>

                <?php if ($verifiedPayments === []): ?>
                    <div class="p-16 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                            <span class="material-symbols-outlined text-[28px]">receipt_long</span>
                        </div>
                        <p class="font-black text-sm text-[#0F172A]">No Verified Payments</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Verified deposits and balances will appear here once the Finance team (or an admin override) confirms them.</p>
                        <a href="<?= url('/admin/payments') ?>"
                           class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs transition-all">
                            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                            <span>Open Payment Overrides</span>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="pl-5 pr-3 py-3.5 font-bold whitespace-nowrap">Guest</th>
                                <th class="px-3 py-3.5 font-bold whitespace-nowrap">Booking Ref</th>
                                <th class="px-3 py-3.5 font-bold whitespace-nowrap">Type</th>
                                <th class="px-3 py-3.5 font-bold whitespace-nowrap">Method</th>
                                <th class="px-3 py-3.5 font-bold whitespace-nowrap">Date</th>
                                <th class="pl-3 pr-5 py-3.5 text-right font-bold whitespace-nowrap">Amount</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($verifiedPayments as $payment): ?>
                                <?php
                                $type = (string) ($payment['payment_type'] ?? '');
                                $method = (string) ($payment['payment_method'] ?? '');
                                $amount = (float) ($payment['amount'] ?? 0);
                                ?>
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="pl-5 pr-3 py-3.5 align-middle">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-full bg-[#0F172A] text-white flex items-center justify-center font-black text-[11px] shrink-0">
                                                <?= e(strtoupper(substr((string) ($payment['full_name'] ?? 'G'), 0, 2))) ?>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-black text-[#0F172A] truncate"><?= e($payment['full_name'] ?? 'Guest') ?></p>
                                                <p class="text-[11px] text-slate-400 truncate"><?= e($payment['email'] ?? '') ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                        <a href="<?= url('/admin/bookings?q=' . urlencode((string) ($payment['booking_reference'] ?? ''))) ?>"
                                           class="font-mono font-bold text-[#C2410C] hover:underline">
                                            <?= e($payment['booking_reference'] ?? '-') ?>
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border <?= $typeBadges[$type] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                            <?= e($type !== '' ? $type : '-') ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-3.5 align-middle whitespace-nowrap text-slate-500 font-semibold"><?= e($methodLabels[$method] ?? ucfirst(str_replace('_', ' ', $method))) ?></td>
                                    <td class="px-3 py-3.5 align-middle whitespace-nowrap text-slate-400"><?= e(format_date($payment['payment_date'] ?? null)) ?></td>
                                    <td class="pl-3 pr-5 py-3.5 align-middle text-right whitespace-nowrap font-black font-mono <?= $type === 'refund' ? 'text-rose-600' : 'text-[#0F172A]' ?>">
                                        <?= $type === 'refund' ? '&minus;' : '' ?><?= lkr($amount) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($verifiedPayments) >= 200): ?>
                        <div class="px-5 py-3 border-t border-slate-100 bg-[#F8FAFC] text-[11px] font-semibold text-slate-400">
                            Showing the 200 most recent verified payments. Filter the full ledger in the Finance payment history.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
