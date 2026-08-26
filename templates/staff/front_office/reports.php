<?php
/**
 * Professional Front Office Daily Reports & PDF Export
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
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Front Office Daily Audit</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Operations summary and collection audit for <?= e(format_date($today)) ?></p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">print</span>
                    <span>Print Sheet</span>
                </button>
                <button type="button" onclick="downloadReportPDF()" class="inline-flex items-center gap-2 bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Download PDF Audit</span>
                </button>
            </div>
        </div>

        <!-- Printable Document Area -->
        <div id="report-doc" class="space-y-6 print-area">

            <!-- Report Letterhead (Visible in PDF & Print) -->
            <div class="page-avoid bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-xs">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs shrink-0">
                            <span class="material-symbols-outlined text-[24px]">cabin</span>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Yala Glamping &middot; Front Office Daily Audit Report</h2>
                            <p class="text-xs font-semibold text-slate-400 mt-0.5">Guest Flow, Occupancy &amp; Desk Intake Summary &middot; Date: <?= e(format_date($today)) ?></p>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">Daily Operations Audit</span>
                        <p class="text-xs text-slate-400 mt-1">Generated: <?= date('Y-m-d H:i') ?></p>
                    </div>
                </div>

                <!-- 8 Front Office KPI Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                    
                    <!-- Today's Arrivals -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Today's Arrivals</span>
                                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">flight_land</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-emerald-600 font-display mt-2"><?= (int) $arrivals ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Expected check-in parties</div>
                    </div>

                    <!-- Today's Departures -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Today's Departures</span>
                                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">flight_takeoff</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-amber-700 font-display mt-2"><?= (int) $departures ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Scheduled check-out parties</div>
                    </div>

                    <!-- In-House Guests -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">In-House Guests</span>
                                <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">bed</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-sky-700 font-display mt-2"><?= (int) $inHouse ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Currently residing guests</div>
                    </div>

                    <!-- Tent Occupancy -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Tent Occupancy</span>
                                <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">cottage</span>
                                </span>
                            </div>
                            <div class="text-2xl font-black text-[#0F172A] font-display mt-2"><?= e(number_format((float) $occupancyRate, 1)) ?>%</div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2"><?= (int) $occupiedTents ?> of <?= (int) $totalTents ?> suites occupied</div>
                    </div>

                    <!-- Deposits Collected -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Deposits Collected</span>
                                <span class="w-8 h-8 rounded-xl bg-slate-50 text-slate-500 border border-slate-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">payments</span>
                                </span>
                            </div>
                            <div class="text-xl font-black text-[#0F172A] font-display mt-2 truncate" title="<?= lkr((float) $depositsCollected) ?>"><?= lkr((float) $depositsCollected) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">Advance reservation deposits</div>
                    </div>

                    <!-- Balances Collected -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Balances Collected</span>
                                <span class="w-8 h-8 rounded-xl bg-slate-50 text-slate-500 border border-slate-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">price_check</span>
                                </span>
                            </div>
                            <div class="text-xl font-black text-[#0F172A] font-display mt-2 truncate" title="<?= lkr((float) $balanceCollected) ?>"><?= lkr((float) $balanceCollected) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">At check-out settlements</div>
                    </div>

                    <!-- Walk-in Revenue -->
                    <div class="bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Walk-in Revenue</span>
                                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                                    <span class="material-symbols-outlined text-[18px]">store</span>
                                </span>
                            </div>
                            <div class="text-xl font-black text-emerald-700 font-display mt-2 truncate" title="<?= lkr((float) $walkinRevenue) ?>"><?= lkr((float) $walkinRevenue) ?></div>
                        </div>
                        <div class="text-xs font-semibold text-slate-400 mt-2">On-arrival direct bookings</div>
                    </div>

                    <!-- Total Desk Intake -->
                    <div class="bg-[#FFFBF5] rounded-3xl p-5 border border-[#FED7AA] shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black text-[#C2410C] uppercase tracking-wider">Total Desk Intake</span>
                                <span class="w-8 h-8 rounded-xl bg-[#F68A1E] text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                                </span>
                            </div>
                            <div class="text-xl font-black text-[#C2410C] font-display mt-2 truncate" title="<?= lkr((float) ($depositsCollected + $balanceCollected)) ?>"><?= lkr((float) ($depositsCollected + $balanceCollected)) ?></div>
                        </div>
                        <div class="text-xs font-bold text-[#F68A1E] mt-2">Verified cash &amp; bank transfer</div>
                    </div>

                </div>
            </div>

            <!-- Today's Verified Payments Card -->
            <div class="report-card bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-[#F68A1E]">payments</span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Today's Verified Payments</h3>
                    </div>
                </div>

                <?php if ($todayPayments === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No verified payments recorded today.</p>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3 text-left">Booking Ref</th>
                                <th class="px-3 py-3 text-left">Guest Name</th>
                                <th class="px-3 py-3 text-left">Payment Method</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php 
                                $todayPayTotal = 0;
                                foreach ($todayPayments as $p): 
                                    $todayPayTotal += (float)$p['amount'];
                            ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3 font-mono font-bold text-[#C2410C]">
                                        <?= e($p['booking_reference']) ?>
                                    </td>
                                    <td class="px-3 py-3 font-bold text-[#0F172A]"><?= e($p['full_name']) ?></td>
                                    <td class="px-3 py-3 capitalize text-slate-600"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="px-4 py-3 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-[#F8FAFC] font-black text-xs border-t-2 border-slate-200">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-slate-800">Total Payments Recorded Today</td>
                                <td class="px-4 py-3 text-right text-[#C2410C] font-black text-sm"><?= lkr((float) $todayPayTotal) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Monthly Performance Archive Card -->
            <div class="report-card bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-slate-700">history_toggle_off</span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Monthly Performance Archive</h3>
                    </div>
                </div>

                <?php if ($monthly === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No monthly revenue archives available.</p>
                <?php else: ?>
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3 text-left">Billing Month</th>
                                <th class="px-3 py-3 text-left">Completed Payments</th>
                                <th class="px-4 py-3 text-right">Total Intake</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php 
                                $archiveTotal = 0;
                                foreach ($monthly as $m): 
                                    $archiveTotal += (float)$m['total'];
                            ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3 font-bold text-[#0F172A]"><?= e(date('F Y', strtotime((string) $m['month'] . '-01'))) ?></td>
                                    <td class="px-3 py-3 font-semibold text-slate-600"><?= (int) ($m['payment_count'] ?? 0) ?> Transactions</td>
                                    <td class="px-4 py-3 text-right font-black text-[#0F172A]"><?= lkr((float) $m['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-[#F8FAFC] font-black text-xs border-t-2 border-slate-200">
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-slate-800">Total Archive Revenue</td>
                                <td class="px-4 py-3 text-right text-[#0F172A] font-black text-sm"><?= lkr((float) $archiveTotal) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Front Office Authorization Footer -->
            <div class="page-avoid bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                <div class="text-xs text-slate-500 space-y-1">
                    <p class="font-bold text-slate-800 uppercase tracking-wider">Front Office Shift Audit:</p>
                    <p>Verified daily guest count, room status transitions, and cash/card transaction log.</p>
                    <p>&copy; <?= date('Y') ?> Yala Glamping &middot; Operations Department</p>
                </div>
                <div class="flex flex-col sm:items-end text-left sm:text-right">
                    <div class="border-b border-slate-300 w-48 mb-1.5 pb-6"></div>
                    <p class="text-xs font-bold text-slate-800">Front Office Duty Manager</p>
                    <p class="text-xs text-slate-400 font-medium">Yala Glamping &amp; Safari Resort</p>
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
        filename:     '<?= "FrontOffice_Audit_" . date("Ymd_His") . ".pdf" ?>',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, letterRendering: true, scrollY: 0 },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' },
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'], avoid: ['tr', '.page-avoid', '.report-card'] }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
