<?php
/**
 * Professional Front Office Guest Invoice & PDF Export
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$isPaidInFull = (float) $booking['balance_amount'] <= 0;
$invNum = $invoice['invoice_number'] ?? ('INV-' . str_pad((string) $booking['id'], 5, '0', STR_PAD_LEFT));
?>

<!-- html2pdf.js for 1-Click Instant High-Resolution Vector PDF Download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
@media print {
    @page {
        size: A4 portrait;
        margin: 10mm 12mm;
    }
    body {
        background: #ffffff !important;
        color: #0F172A !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .no-print, header, footer, #main-nav, #toTop {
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
}
</style>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Action Toolbar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-[#E2E8F0] shadow-xs no-print">
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <a href="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#FFF7ED] hover:bg-[#FFEDD5] text-[#C2410C] border border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Back to Check-Out &amp; Settlement</span>
                </a>
                <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-slate-100 text-slate-600 border border-[#E2E8F0] font-bold text-sm transition-all shadow-xs">
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                <button type="button" onclick="downloadInvoicePDF()" class="inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all cursor-pointer w-full sm:w-auto">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Download PDF Invoice</span>
                </button>
            </div>
        </div>

        <!-- Printable Invoice Card (Render Target for PDF) -->
        <div id="invoice-doc" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.04)] border border-[#E2E8F0] overflow-hidden print-area">
            
            <!-- 1. Luxury Letterhead -->
            <div class="p-8 sm:p-10 border-b border-slate-100 bg-gradient-to-br from-[#FFFBF5] via-white to-[#F8FAFC]">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-6">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-sm shrink-0">
                                <span class="material-symbols-outlined text-[28px]">cabin</span>
                            </div>
                            <div>
                                <h1 class="text-2xl font-black text-[#0F172A] font-display tracking-tight">Yala Glamping</h1>
                                <p class="text-xs font-bold text-[#F68A1E] uppercase tracking-wider">Luxury Eco-Sanctuary &amp; Safari Resort</p>
                            </div>
                        </div>
                        <div class="text-xs text-slate-500 font-medium mt-3 space-y-0.5">
                            <p>Yala National Park Buffer Zone, Palatupana, Yala, Sri Lanka</p>
                            <p>Hotline: +94 77 123 4567 &middot; Email: hello@yalaglamping.com</p>
                            <p>Govt. Tourism Reg: SLTDA/SQA/2024/0984 &middot; VAT No: 409182374-7000</p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right flex flex-col sm:items-end">
                        <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-widest <?= $isPaidInFull ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>">
                            <span class="w-2 h-2 rounded-full <?= $isPaidInFull ? 'bg-emerald-500' : 'bg-amber-500' ?>"></span>
                            <span><?= $isPaidInFull ? 'Paid in Full' : 'Deposit Confirmed' ?></span>
                        </div>
                        <p class="font-mono text-base sm:text-lg font-black text-[#0F172A] mt-2 tracking-tight"><?= e($invNum) ?></p>
                        <p class="text-xs text-slate-400 font-medium">Issue Date: <span class="font-bold text-slate-700"><?= e(format_date($invoice['invoice_date'] ?? date('Y-m-d'))) ?></span></p>
                        <p class="text-xs text-slate-400 font-medium">Cashier Desk: <span class="font-bold text-slate-700">Front Office Ops</span></p>
                    </div>
                </div>
            </div>

            <!-- 2. Billed Guest & Reservation Metadata Grid -->
            <div class="p-8 sm:p-10 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">Billed To Guest</span>
                        <h3 class="font-extrabold text-base text-[#0F172A]"><?= e($booking['full_name']) ?></h3>
                        <p class="text-xs text-slate-600 font-medium mt-1"><?= e($booking['email']) ?></p>
                        <p class="text-xs text-slate-600 font-medium"><?= e($booking['phone'] ?? 'N/A') ?></p>
                        <p class="text-xs text-slate-400 mt-1">Country: <?= e($booking['country'] ?? 'International / Sri Lanka') ?></p>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block mb-2">Reservation Itinerary</span>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-black text-sm text-[#C2410C]"><?= e($booking['booking_reference']) ?></span>
                            <span class="text-xs px-2 py-0.5 rounded-md bg-white border border-slate-200 font-bold text-slate-700">Tent <?= e($booking['tent_number'] ?? 'Assigned') ?></span>
                        </div>
                        <p class="text-xs font-bold text-[#0F172A] mt-1.5"><?= e($booking['tent_type_name']) ?></p>
                        <p class="text-xs text-slate-600 font-medium mt-0.5">
                            <?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?> 
                            (<?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights &middot; <?= (int) $booking['number_of_guests'] ?> Guests)
                        </p>
                    </div>
                </div>

                <!-- 3. Financial Breakdown Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b-2 border-slate-200 text-slate-500 uppercase tracking-wider font-black text-[11px] bg-slate-50/50">
                                <th class="py-3 px-3 text-left">Description</th>
                                <th class="py-3 px-3 text-center">Nights / Qty</th>
                                <th class="py-3 px-3 text-right">Unit Rate</th>
                                <th class="py-3 px-3 text-right">Amount (LKR)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <tr>
                                <td class="py-3.5 px-3">
                                    <span class="font-bold text-sm text-[#0F172A] block">Accommodation: <?= e($booking['tent_type_name']) ?></span>
                                    <span class="text-[11px] text-slate-400">Luxury Safari Canvas Tent #<?= e($booking['tent_number'] ?? '1') ?> &middot; All-inclusive resort amenities</span>
                                </td>
                                <td class="py-3.5 px-3 text-center font-bold text-slate-600">
                                    <?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights
                                </td>
                                <td class="py-3.5 px-3 text-right font-medium text-slate-600">
                                    <?= lkr(((float) $booking['total_amount'] + (float) ($booking['discount_amount'] ?? 0)) / max(1, nights_between($booking['check_in'], $booking['check_out']))) ?>
                                </td>
                                <td class="py-3.5 px-3 text-right font-black text-sm text-[#0F172A]">
                                    <?= lkr((float) $booking['total_amount'] + (float) ($booking['discount_amount'] ?? 0)) ?>
                                </td>
                            </tr>
                            <?php if ((float) ($booking['discount_amount'] ?? 0) > 0): ?>
                                <tr class="bg-emerald-50/40 text-emerald-800 font-bold">
                                    <td class="py-2.5 px-3">
                                        <span>Special Promotion / Voucher (Code: <?= e($booking['promo_code']) ?>)</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-bold">-</td>
                                    <td class="py-2.5 px-3 text-right">-</td>
                                    <td class="py-2.5 px-3 text-right font-black">-<?= lkr((float) $booking['discount_amount']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr class="text-slate-600">
                                <td class="py-2.5 px-3">
                                    <span class="font-semibold">Deposit Credited (Verified Slip / Gateway)</span>
                                </td>
                                <td class="py-2.5 px-3 text-center font-medium">1</td>
                                <td class="py-2.5 px-3 text-right">-</td>
                                <td class="py-2.5 px-3 text-right text-emerald-700 font-bold">-<?= lkr((float) $booking['deposit_amount']) ?></td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t-2 border-slate-300">
                            <tr>
                                <td colspan="3" class="pt-3 pb-1 px-3 font-bold text-slate-600 text-right">Net Stay Total</td>
                                <td class="pt-3 pb-1 px-3 text-right font-black text-sm text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></td>
                            </tr>
                            <?php if ((float) ($invoice['tax_amount'] ?? 0) > 0): ?>
                                <tr>
                                    <td colspan="3" class="py-1 px-3 text-slate-500 text-right">Tourism Development Levy (TDL) &amp; Taxes</td>
                                    <td class="py-1 px-3 text-right text-slate-700 font-semibold"><?= lkr((float) $invoice['tax_amount']) ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr class="text-base font-black bg-slate-50/80">
                                <td colspan="3" class="py-3 px-3 text-[#0F172A] text-right uppercase tracking-wider">Outstanding Balance Due</td>
                                <td class="py-3 px-3 text-right <?= (float) $booking['balance_amount'] > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?>">
                                    <?= lkr((float) $booking['balance_amount']) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- 4. Security Seal, Terms & Signature Block -->
                <div class="pt-6 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                    <div class="space-y-2 text-[11px] text-slate-500 leading-relaxed">
                        <p class="font-bold text-slate-700 uppercase tracking-wider">Front Office Billing Policy:</p>
                        <p>&bull; Final balance settlement required at departure checkout.</p>
                        <p>&bull; Direct payment accepted via Visa, MasterCard, AMEX or Cash (LKR/USD).</p>
                        <p>&bull; Official receipt valid with system authorization seal.</p>
                    </div>

                    <div class="flex flex-col items-start sm:items-end justify-center text-center sm:text-right">
                        <div class="border-b border-slate-300 w-48 mb-1.5 pb-8">
                            <span class="font-mono text-[10px] text-slate-300 font-bold">[Front Office Seal]</span>
                        </div>
                        <p class="text-xs font-bold text-slate-800">Front Office Cashier / Officer</p>
                        <p class="text-[10px] text-slate-400 font-medium">Yala Glamping &amp; Safari Operations</p>
                    </div>
                </div>

                <!-- Bottom Footer Note -->
                <div class="pt-4 border-t border-slate-100 text-center">
                    <p class="text-[11px] text-slate-400 font-medium">
                        Thank you for choosing Yala Glamping! Have a memorable safari experience in Sri Lanka.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function downloadInvoicePDF() {
    const element = document.getElementById('invoice-doc');
    const opt = {
        margin:       [10, 10, 10, 10],
        filename:     '<?= "FrontOffice_Invoice_" . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $invNum) . ".pdf" ?>',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true, letterRendering: true },
        jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>