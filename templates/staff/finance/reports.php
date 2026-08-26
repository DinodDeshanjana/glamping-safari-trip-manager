<?php
/**
 * Professional Revenue & Financial Reports & PDF Export
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<!-- html2pdf.js for 1-Click Instant High-Resolution Vector PDF Download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
@media print {
    @page {
        size: A4 landscape;
        margin: 8mm 10mm;
    }
    body {
        background: #ffffff !important;
        color: #0F172A !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .no-print, header, footer, #main-nav, #toTop, form {
        display: none !important;
    }
    .print-area {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .page-avoid, .report-card, tr, thead, tfoot {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }
    thead {
        display: table-header-group !important;
    }
    tfoot {
        display: table-footer-group !important;
    }
}

.page-avoid, .report-card {
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}
tr {
    page-break-inside: avoid !important;
    break-inside: avoid !important;
}
thead {
    display: table-header-group;
}
tfoot {
    display: table-footer-group;
}
</style>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow no-print">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">monitoring</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Revenue Reports &amp; Analytics</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Financial audit breakdown from <?= e(format_date($from)) ?> to <?= e(format_date($to)) ?></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span>Print Sheet</span>
                </button>
                <button type="button" onclick="downloadReportPDF()" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Download PDF Statement</span>
                </button>
            </div>
        </div>

        <!-- Date Range Filter Form -->
        <form method="get" action="<?= url('/staff/finance/reports') ?>" data-reveal data-reveal-delay="50"
              class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-5 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end hover:shadow-md transition-shadow no-print">
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1" for="rfrom">From Date</label>
                <input type="date" id="rfrom" name="from" value="<?= e($from) ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 bg-[#F8FAFC] outline-none transition-all shadow-2xs">
            </div>
            <div>
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1" for="rto">To Date</label>
                <input type="date" id="rto" name="to" value="<?= e($to) ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-2 bg-[#F8FAFC] outline-none transition-all shadow-2xs">
            </div>
            <div>
                <button type="submit" class="w-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs py-2.5 rounded-xl shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                    <span>Apply Custom Range</span>
                </button>
            </div>
        </form>

        <!-- Printable Document Area -->
        <div id="report-doc" class="space-y-6 print-area">

            <!-- Report Letterhead (Visible in PDF & Print) -->
            <div class="page-avoid bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-xs">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs shrink-0">
                            <span class="material-symbols-outlined text-[24px]">cabin</span>
                        </div>
                        <div>
                            <h2 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">Yala Glamping &middot; Financial Audit Statement</h2>
                            <p class="text-xs text-slate-400 font-semibold mt-0.5">Accounting &amp; Revenue Analytics &middot; Generated <?= e(format_date(date('Y-m-d'))) ?></p>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">Official PMS Report</span>
                        <p class="text-xs font-bold text-slate-600 mt-1">Period: <?= e(format_date($from)) ?> &rarr; <?= e(format_date($to)) ?></p>
                    </div>
                </div>

                <!-- 4 Financial Summary KPI Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Total Verified Revenue</span>
                                <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">account_balance</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-[#0F172A] font-display mt-2"><?= lkr((float) $summary['total']) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2"><?= (int) $summary['payment_count'] ?> verified payment transactions</div>
                    </div>

                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Deposits Collected</span>
                                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">payments</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-emerald-600 font-display mt-2"><?= lkr((float) $summary['deposits']) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Confirmed booking deposits</div>
                    </div>

                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Balances Collected</span>
                                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">price_check</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-sky-700 font-display mt-2"><?= lkr((float) $summary['balances']) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Final check-out settlements</div>
                    </div>

                    <div class="bg-[#FFFBF5] rounded-3xl p-5 border border-[#FED7AA] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-[#C2410C] uppercase tracking-wider">Total Refunded</span>
                                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">undo</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-rose-600 font-display mt-2"><?= lkr((float) $summary['refunds']) ?></div>
                        </div>
                        <div class="text-xs font-bold text-[#F68A1E] mt-2">Processed guest returns</div>
                    </div>
                </div>
            </div>

            <!-- Monthly Revenue Breakdown Card -->
            <div class="page-avoid report-card bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-[#F68A1E]">account_balance_wallet</span>
                        <h3 class="font-black text-sm sm:text-base text-[#0F172A]">Verified Revenue by Month</h3>
                    </div>
                </div>

                <?php if ($monthly === []): ?>
                    <p class="p-12 text-center text-sm text-slate-400">No verified revenue records found in this date range.</p>
                <?php else: ?>
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Month</th>
                                <th class="px-4 py-3.5 text-left">Total Transactions</th>
                                <th class="px-5 py-3.5 text-right">Net Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($monthly as $m): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0F172A]"><?= e($m['month']) ?></td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-600"><?= (int) $m['payment_count'] ?> Transactions</td>
                                    <td class="px-5 py-3.5 text-right font-black text-[#0F172A]"><?= lkr((float) $m['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-[#F8FAFC] font-black text-xs border-t-2 border-slate-200">
                            <tr>
                                <td class="px-5 py-3.5 text-slate-800">Total Period Revenue</td>
                                <td class="px-4 py-3.5 text-slate-600"><?= (int) $summary['payment_count'] ?> Transactions</td>
                                <td class="px-5 py-3.5 text-right text-[#C2410C] font-black text-base"><?= lkr((float) $summary['total']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Outstanding Balances Board -->
            <div class="report-card bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-rose-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-rose-600">pending_actions</span>
                        <h3 class="font-black text-sm sm:text-base text-[#0F172A]">Outstanding Guest Balances (<?= lkr((float) $outstandingTotal) ?>)</h3>
                    </div>
                </div>

                <?php if ($outstanding === []): ?>
                    <div class="p-12 text-center text-sm text-slate-400 space-y-1">
                        <span class="material-symbols-outlined text-4xl text-emerald-400 mb-1">task_alt</span>
                        <p class="font-bold text-[#0F172A]">Zero Outstanding Balances</p>
                        <p>All active bookings are fully settled.</p>
                    </div>
                <?php else: ?>
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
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
                                    <td class="px-5 py-3.5 font-mono font-bold text-[#C2410C]">
                                        <?= e($b['booking_reference']) ?>
                                    </td>
                                    <td class="px-4 py-3.5 font-bold text-[#0F172A]"><?= e($b['full_name']) ?></td>
                                    <td class="px-4 py-3.5 font-medium text-slate-600">Tent <?= e($b['tent_number']) ?></td>
                                    <td class="px-5 py-3.5 text-right font-black text-rose-600"><?= lkr((float) $b['balance_amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-[#F8FAFC] font-black text-xs border-t-2 border-slate-200">
                            <tr>
                                <td colspan="3" class="px-5 py-3.5 text-slate-800">Total Outstanding Balance Receivables</td>
                                <td class="px-5 py-3.5 text-right text-rose-600 font-black text-base"><?= lkr((float) $outstandingTotal) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Signatures / Audit Footer -->
            <div class="page-avoid bg-white rounded-3xl p-6 sm:p-8 border border-[#E2E8F0] shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                <div class="text-sm text-slate-500 space-y-1">
                    <p class="font-bold text-slate-800 uppercase tracking-wider">Report Authorization:</p>
                    <p>Generated by Yala Glamping Property Management &amp; Financial Accounting System.</p>
                    <p>&copy; <?= date('Y') ?> Yala Glamping &middot; Confidential Internal Document</p>
                </div>
                <div class="flex flex-col sm:items-end text-left sm:text-right">
                    <div class="border-b border-slate-300 w-48 mb-1.5 pb-6"></div>
                    <p class="text-sm font-bold text-slate-800">Finance &amp; Operations Controller</p>
                    <p class="text-sm text-slate-400 font-medium">Yala Glamping &amp; Safari Resort</p>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
function downloadReportPDF() {
    const element = document.getElementById('report-doc');
    const opt = {
        margin:       [8, 10, 8, 10],
        filename:     '<?= "Financial_Report_" . date("Ymd_His") . ".pdf" ?>',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, letterRendering: true, scrollY: 0 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' },
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'], avoid: ['tr', '.page-avoid', '.report-card'] }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>