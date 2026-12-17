<?php
/**
 * Admin Operational Reports
 * Preview of the downloadable CSV report linked from the dashboard.
 * Primary Brand Color: #F68A1E (Sunset Orange) · Slate (#0F172A)
 */
include __DIR__ . '/../layouts/header.php';

$report = $report ?? [];
$breakdown = $report['revenue'] ?? [];
$statusCounts = $report['statusCounts'] ?? [];
$bookings = is_array($report['bookings'] ?? null) ? $report['bookings'] : [];
$verifiedPayments = is_array($report['verifiedPayments'] ?? null) ? $report['verifiedPayments'] : [];
$monthlyRevenue = is_array($report['monthlyRevenue'] ?? null) ? $report['monthlyRevenue'] : [];
$generatedBy = auth_user();

$statusBadges = [
    'pre_booking' => 'bg-slate-100 text-slate-600 border-slate-200',
    'payment_pending' => 'bg-amber-50 text-amber-700 border-amber-200',
    'payment_slip_uploaded' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'payment_verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200',
    'checked_out' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$typeBadges = [
    'deposit' => 'bg-sky-50 text-sky-700 border-sky-200',
    'balance' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'refund' => 'bg-rose-50 text-rose-700 border-rose-200',
];
?>

<style media="print">
    /* Admin Operational Reports - print layout (A4 landscape: the tables are wide) */
    @page { size: A4 landscape; margin: 10mm 12mm; }

    html, body { background: #fff !important; }
    body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* App chrome, navigation and interactive controls never print */
    #sidebarNav, #main-nav, header, footer, nav, form,
    #mobileSidebarDrawer, #toTop, #appProgressBar, .no-print {
        display: none !important;
    }

    /* Report canvas fills the printable area (page margins provide the spacing) */
    .print-report-root { padding: 0 !important; background: #fff !important; }
    /* Neutralise the page-enter animation so content can't print transparent */
    main.app-page-transition { animation: none !important; opacity: 1 !important; filter: none !important; transform: none !important; }

    /* Cards print flat with a hairline border (no shadows) */
    .print-expand { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }

    /* Keep compact blocks whole and headings attached to their content */
    .print-avoid { break-inside: avoid; page-break-inside: avoid; }
    .print-span-2 { grid-column: span 2 / span 2 !important; }
    h1, h2, h3 { break-after: avoid; page-break-after: avoid; }

    /* Use the full landscape width instead of the smallest responsive breakpoint */
    .print-summary-grid { grid-template-columns: repeat(4, minmax(0, 1fr)) !important; }
    .print-main-grid { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }

    /* Tables: never clip, repeat the header on every page, never split a row */
    .overflow-x-auto { overflow: visible !important; }
    table { width: 100% !important; }
    thead { display: table-header-group !important; }
    tfoot { display: table-footer-group !important; }
    tr { break-inside: avoid; page-break-inside: avoid; }
    .print-report-root table th,
    .print-report-root table td { padding-left: 8px !important; padding-right: 8px !important; }

    /* Decorative icons are screen-only */
    .print-expand .material-symbols-outlined { display: none !important; }
</style>

<div class="px-3 sm:px-6 lg:px-8 py-5 space-y-5 bg-[#F8FAFC] print-report-root">
    <div class="max-w-[1650px] mx-auto space-y-4">

        <!-- Header Strip -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 flex items-center justify-center text-emerald-600 shrink-0">
                    <span class="material-symbols-outlined text-[22px]">summarize</span>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">Operational Reports</h1>
                    <p class="text-xs text-slate-500 font-medium">
                        Generated <?= e(format_datetime((string) ($report['generatedAt'] ?? ''))) ?>
                        <?php if ($generatedBy): ?>
                            by <?= e($generatedBy['full_name'] ?? 'Administrator') ?>
                        <?php endif; ?>
                        &middot; All-time snapshot
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 no-print">
                <a href="<?= url('/admin') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Dashboard</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-[#E2E8F0] font-bold text-xs transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Print</span>
                </button>
                <a href="<?= url('/admin/reports/export') ?>"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-black text-xs shadow-lg shadow-emerald-500/25 transition-all">
                    <span class="material-symbols-outlined text-[17px]">cloud_download</span>
                    <span>Download CSV</span>
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 print-summary-grid">
            <div class="print-expand print-avoid bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Total Bookings</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= (int) ($report['totalBookings'] ?? 0) ?></p>
                    <span class="material-symbols-outlined text-[#F68A1E]">calendar_month</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400"><?= (int) ($statusCounts['confirmed'] ?? 0) ?> confirmed &middot; <?= (int) ($statusCounts['cancelled'] ?? 0) ?> cancelled</p>
            </div>

            <div class="print-expand print-avoid bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Total Verified Revenue</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-xl sm:text-2xl font-black text-[#0F172A] font-display leading-none truncate" title="<?= lkr($breakdown['total'] ?? 0) ?>"><?= lkr($breakdown['total'] ?? 0) ?></p>
                    <span class="material-symbols-outlined text-emerald-500">account_balance_wallet</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400">Deposits + balances &minus; refunds</p>
            </div>

            <div class="print-expand print-avoid bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">In-House Guests</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= (int) ($report['inHouseGuests'] ?? 0) ?></p>
                    <span class="material-symbols-outlined text-sky-500">bed</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400"><?= (int) ($report['inHouseBookings'] ?? 0) ?> resident booking<?= (int) ($report['inHouseBookings'] ?? 0) === 1 ? '' : 's' ?></p>
            </div>

            <div class="print-expand print-avoid bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Suite Occupancy</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= (float) ($report['occupancyRate'] ?? 0) ?>%</p>
                    <span class="material-symbols-outlined text-indigo-500">cottage</span>
                </div>
                <p class="mt-2 text-[11px] font-semibold text-slate-400"><?= (int) ($report['occupiedTents'] ?? 0) ?> of <?= (int) ($report['totalTents'] ?? 0) ?> suites occupied today</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 print-main-grid">

            <!-- Revenue Snapshot -->
            <div class="print-expand print-avoid bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 bg-gradient-to-r from-emerald-50/50 to-white">
                    <h2 class="font-black text-sm text-[#0F172A] font-display">Revenue Snapshot</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Verified receipts only</p>
                </div>
                <div class="p-4 sm:p-5 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">Deposits</span>
                        <span class="font-mono font-bold text-[#0F172A]"><?= lkr($breakdown['deposits'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">Balances</span>
                        <span class="font-mono font-bold text-[#0F172A]"><?= lkr($breakdown['balances'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">Refunds</span>
                        <span class="font-mono font-bold text-rose-600">&minus;<?= lkr($breakdown['refunds'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                        <span class="font-black text-[#0F172A]">Total Verified</span>
                        <span class="font-mono font-black text-emerald-600"><?= lkr($breakdown['total'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">This Month</span>
                        <span class="font-mono font-bold text-[#0F172A]"><?= lkr($report['revenueThisMonth'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">Pending Verification</span>
                        <span class="font-mono font-bold text-amber-600"><?= lkr($report['pendingAmount'] ?? 0) ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-500">Pending Slips</span>
                        <span class="font-mono font-bold text-amber-600"><?= (int) ($report['pendingCount'] ?? 0) ?></span>
                    </div>
                </div>
            </div>

            <!-- Booking Status Breakdown + 6 Month Revenue -->
            <div class="xl:col-span-2 print-span-2 space-y-4">
                <div class="print-expand print-avoid bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div>
                            <h2 class="font-black text-sm text-[#0F172A] font-display">Booking Status Breakdown</h2>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">All bookings in the system</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200"><?= (int) ($report['totalBookings'] ?? 0) ?> total</span>
                    </div>
                    <?php if ($statusCounts === []): ?>
                        <p class="text-xs text-slate-400 text-center py-4">No bookings recorded.</p>
                    <?php else: ?>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            <?php foreach ($statusCounts as $status => $count): ?>
                                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl border <?= $statusBadges[$status] ?? 'bg-slate-50 text-slate-600 border-slate-200' ?>">
                                    <span class="text-[11px] font-bold capitalize"><?= e(str_replace('_', ' ', (string) $status)) ?></span>
                                    <span class="text-sm font-black font-mono"><?= (int) $count ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="print-expand print-avoid bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div>
                            <h2 class="font-black text-sm text-[#0F172A] font-display">6-Month Verified Revenue</h2>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Monthly money received</p>
                        </div>
                        <a href="<?= url('/admin/revenue') ?>" class="text-[11px] font-bold text-[#C2410C] hover:underline no-print">Open revenue report &rarr;</a>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <?php foreach ($monthlyRevenue as $month): ?>
                            <?php
                            $monthTotal = (float) ($month['total'] ?? 0);
                            $isCurrent = ($month['month'] ?? '') === date('Y-m');
                            ?>
                            <div class="rounded-xl border <?= $isCurrent ? 'border-[#FED7AA] bg-[#FFF7ED]' : 'border-slate-200 bg-[#F8FAFC]' ?> px-3 py-2.5">
                                <p class="text-[10px] font-black uppercase tracking-wider <?= $isCurrent ? 'text-[#C2410C]' : 'text-slate-400' ?>"><?= e($month['full_label'] ?? $month['label'] ?? '') ?></p>
                                <p class="text-sm font-black font-mono <?= $monthTotal > 0 ? 'text-[#0F172A]' : 'text-slate-300' ?> mt-0.5"><?= lkr($monthTotal) ?></p>
                                <p class="text-[10px] font-semibold text-slate-400 mt-0.5"><?= (int) ($month['payment_count'] ?? 0) ?> txn(s)</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="print-expand bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-[#F8FAFC]">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <div>
                        <h2 class="font-black text-sm text-[#0F172A] font-display">Bookings (<?= count($bookings) ?>)</h2>
                        <p class="text-[11px] text-slate-400 font-medium mt-0.5">All reservations included in the downloaded report</p>
                    </div>
                </div>
                <a href="<?= url('/admin/bookings') ?>" class="text-[11px] font-bold text-[#C2410C] hover:underline no-print">Manage bookings &rarr;</a>
            </div>

            <?php if ($bookings === []): ?>
                <div class="p-12 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">event_busy</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Bookings Found</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                        <tr>
                            <th class="pl-5 pr-3 py-3.5 font-bold whitespace-nowrap">Booking Ref</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Guest</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Status</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Stay</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Suite</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Guests</th>
                            <th class="pl-3 pr-5 py-3.5 text-right font-bold whitespace-nowrap">Total</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach ($bookings as $booking): ?>
                            <?php $status = (string) ($booking['status'] ?? ''); ?>
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="pl-5 pr-3 py-3.5 align-middle whitespace-nowrap">
                                    <span class="font-mono font-bold text-[#C2410C]"><?= e($booking['booking_reference'] ?? '-') ?></span>
                                </td>
                                <td class="px-3 py-3.5 align-middle">
                                    <p class="font-black text-[#0F172A] truncate max-w-[180px]"><?= e($booking['full_name'] ?? 'Guest') ?></p>
                                    <p class="text-[11px] text-slate-400 truncate max-w-[180px]"><?= e($booking['email'] ?? '') ?></p>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black capitalize border <?= $statusBadges[$status] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                        <?= e(str_replace('_', ' ', $status)) ?>
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap text-slate-500 font-semibold">
                                    <?= e(format_date($booking['check_in'] ?? null)) ?> &rarr; <?= e(format_date($booking['check_out'] ?? null)) ?>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                    <p class="font-bold text-[#0F172A]">Suite <?= e($booking['tent_number'] ?? '-') ?></p>
                                    <p class="text-[11px] text-slate-400"><?= e($booking['tent_type_name'] ?? '') ?></p>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap font-bold text-center"><?= (int) ($booking['number_of_guests'] ?? 0) ?></td>
                                <td class="pl-3 pr-5 py-3.5 align-middle text-right whitespace-nowrap font-black font-mono text-[#0F172A]"><?= lkr($booking['total_amount'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Verified Payments Table -->
        <div class="print-expand bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-[#F8FAFC]">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <div>
                        <h2 class="font-black text-sm text-[#0F172A] font-display">Verified Payments (<?= count($verifiedPayments) ?>)</h2>
                        <p class="text-[11px] text-slate-400 font-medium mt-0.5">Receipts included in the downloaded report</p>
                    </div>
                </div>
                <a href="<?= url('/admin/revenue') ?>" class="text-[11px] font-bold text-[#C2410C] hover:underline no-print">Open revenue report &rarr;</a>
            </div>

            <?php if ($verifiedPayments === []): ?>
                <div class="p-12 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">receipt_long</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Verified Payments</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                        <tr>
                            <th class="pl-5 pr-3 py-3.5 font-bold whitespace-nowrap">Date</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Booking Ref</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Guest</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Type</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Method</th>
                            <th class="pl-3 pr-5 py-3.5 text-right font-bold whitespace-nowrap">Amount</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach ($verifiedPayments as $payment): ?>
                            <?php
                            $type = (string) ($payment['payment_type'] ?? '');
                            $method = (string) ($payment['payment_method'] ?? '');
                            ?>
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="pl-5 pr-3 py-3.5 align-middle whitespace-nowrap text-slate-400"><?= e(format_date($payment['payment_date'] ?? null)) ?></td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                    <span class="font-mono font-bold text-[#C2410C]"><?= e($payment['booking_reference'] ?? '-') ?></span>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap font-bold text-[#0F172A]"><?= e($payment['full_name'] ?? 'Guest') ?></td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border <?= $typeBadges[$type] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>"><?= e($type) ?></span>
                                </td>
                                <td class="px-3 py-3.5 align-middle whitespace-nowrap text-slate-500 font-semibold"><?= e(ucfirst(str_replace('_', ' ', $method))) ?></td>
                                <td class="pl-3 pr-5 py-3.5 align-middle text-right whitespace-nowrap font-black font-mono <?= $type === 'refund' ? 'text-rose-600' : 'text-[#0F172A]' ?>">
                                    <?= $type === 'refund' ? '&minus;' : '' ?><?= lkr($payment['amount'] ?? 0) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <p class="text-[11px] text-slate-400 text-center font-medium">
            Report generated <?= e(format_datetime((string) ($report['generatedAt'] ?? ''))) ?> &middot;
            CSV download contains the same snapshot plus full booking and payment rows.
        </p>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
