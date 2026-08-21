<?php
/**
 * Modern Guest & Staff Invoice View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';

$backUrl = '/booking/' . (int) $booking['id'];
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
        
        <div class="flex items-center justify-between no-print">
            <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back to Booking Details</span>
            </a>

            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-md transition-all">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Print Invoice</span>
            </button>
        </div>

        <!-- Printable Invoice Card -->
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.04)] border border-[#E2E8F0] overflow-hidden print-area">
            
            <!-- Invoice Header Strip -->
            <div class="p-8 border-b border-slate-100 flex justify-between items-start bg-linear-to-r from-[#FFFBF5] to-white">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[28px]">cottage</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-[#0F172A] font-display">Sri Lanka Yala Safari</h1>
                        <p class="text-xs text-slate-500 font-medium">Yala National Park, Tissamaharama, Sri Lanka<br>+94 71 234 5678 &middot; info@yala-glamping.lk</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-[#0F172A] text-white">INVOICE</span>
                    <p class="font-mono text-sm font-black text-[#C2410C] mt-1.5"><?= e($invoice['invoice_number']) ?></p>
                    <p class="text-xs text-slate-400 font-medium"><?= e(format_date($invoice['invoice_date'])) ?></p>
                </div>
            </div>

            <!-- Billed Details -->
            <div class="p-8 text-xs space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 rounded-2xl bg-[#F8FAFC] border border-slate-100">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Billed To Guest</p>
                        <p class="font-bold text-sm text-[#0F172A]"><?= e($booking['full_name']) ?></p>
                        <p class="text-slate-500 mt-0.5"><?= e($booking['email']) ?></p>
                        <p class="text-slate-500"><?= e($booking['phone'] ?? '') ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Reservation Reference</p>
                        <p class="font-mono font-bold text-sm text-[#C2410C]"><?= e($booking['booking_reference']) ?></p>
                        <p class="text-slate-600 font-medium mt-0.5">Tent <?= e($booking['tent_number']) ?> &middot; <?= e($booking['tent_type_name']) ?></p>
                        <p class="text-slate-500"><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?> (<?= (int) $booking['number_of_guests'] ?> Guests)</p>
                    </div>
                </div>

                <!-- Financial Table -->
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase tracking-wider font-bold text-[10px]">
                            <th class="pb-2.5 text-left">Description</th>
                            <th class="pb-2.5 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <tr>
                            <td class="py-3">
                                <span class="font-bold text-[#0F172A]">Accommodation: <?= e($booking['tent_type_name']) ?></span>
                                <div class="text-[11px] text-slate-400"><?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights &middot; Tent <?= e($booking['tent_number']) ?></div>
                            </td>
                            <td class="py-3 text-right font-bold text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></td>
                        </tr>
                        <?php if ((float) $booking['discount_amount'] > 0): ?>
                            <tr class="text-emerald-700 font-bold">
                                <td class="py-2.5">Promotional Discount (Code: <?= e($booking['promo_code']) ?>)</td>
                                <td class="py-2.5 text-right">-<?= lkr((float) $booking['discount_amount']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="py-2.5 text-slate-600">Deposit Paid / Credited</td>
                            <td class="py-2.5 text-right text-emerald-700 font-bold">-<?= lkr((float) $booking['deposit_amount']) ?></td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t-2 border-slate-200">
                        <tr>
                            <td class="pt-3 pb-1 font-bold text-slate-600">Total Stay Valuation</td>
                            <td class="pt-3 pb-1 text-right font-bold text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></td>
                        </tr>
                        <?php if ((float) $invoice['tax_amount'] > 0): ?>
                            <tr>
                                <td class="py-1 text-slate-500">Applicable Tourism Tax</td>
                                <td class="py-1 text-right text-slate-700 font-medium"><?= lkr((float) $invoice['tax_amount']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr class="text-sm font-black">
                            <td class="pt-2 text-[#0F172A]">Outstanding Balance Due</td>
                            <td class="pt-2 text-right <?= (float) $booking['balance_amount'] > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?>">
                                <?= lkr((float) $booking['balance_amount']) ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="pt-4 border-t border-slate-100 text-center">
                    <p class="text-[11px] text-slate-400 italic">
                        Thank you for staying with Sri Lanka Yala Safari Eco-Glamping Resort.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>