<?php
/**
 * Modern Front Office Check Out & Settlement View
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$isCheckedIn = $booking['status'] === 'checked_in';
$isCheckedOut = in_array($booking['status'], ['checked_out', 'completed'], true);
$isPaidInFull = (float) $booking['balance_amount'] <= 0;
$nights = nights_between($booking['check_in'], $booking['check_out']);
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Flash Messages -->
        <?php foreach (['error', 'warning', 'success', 'info'] as $flashType):
            if (!has_flash($flashType)) { continue; }
            $flashStyles = [
                'error' => ['bg-rose-50 border-rose-200 text-rose-800', 'error'],
                'warning' => ['bg-amber-50 border-amber-200 text-amber-900', 'warning'],
                'success' => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'check_circle'],
                'info' => ['bg-sky-50 border-sky-200 text-sky-800', 'info'],
            ];
            $style = $flashStyles[$flashType];
            foreach (flash($flashType) as $flashMessage): ?>
                <div class="flex items-center gap-3 p-4 rounded-2xl border <?= $style[0] ?> shadow-sm">
                    <span class="material-symbols-outlined text-[22px] shrink-0"><?= $style[1] ?></span>
                    <p class="text-sm font-bold"><?= e($flashMessage) ?></p>
                </div>
            <?php endforeach;
        endforeach; ?>

        <!-- Navigation Header Strip -->
        <div class="flex items-center justify-between">
            <a href="<?= url('/staff/front_office/departures') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-[#C2410C] transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Back to Departures</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1 text-sm font-bold px-3 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-slate-600 hover:text-[#C2410C] hover:border-[#FED7AA] transition-all">
                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                    <span>View Stay Details</span>
                </a>
                <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-1 text-sm font-bold px-3 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-slate-600 hover:text-[#C2410C] hover:border-[#FED7AA] transition-all">
                    <span class="material-symbols-outlined text-[15px]">dashboard</span>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Main Check-Out Card -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.04)] border border-[#E2E8F0] overflow-hidden">
            
            <!-- Banner Header -->
            <div class="bg-gradient-to-r <?= $isCheckedIn ? 'from-[#F68A1E] to-[#EA580C]' : 'from-slate-900 to-slate-800' ?> text-white p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 border border-white/30 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[26px]">logout</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h1 class="text-xl sm:text-2xl font-black font-display tracking-tight">Guest Check-Out</h1>
                            <span class="font-mono text-sm font-bold px-2.5 py-0.5 rounded-lg bg-black/25 text-white border border-white/20">
                                <?= e($booking['booking_reference']) ?>
                            </span>
                        </div>
                        <p class="text-sm sm:text-sm font-medium text-orange-100 opacity-90 mt-0.5">
                            <?= $isCheckedIn ? 'Final stay verification, tent release & invoice generation' : 'Stay completed & final financial audit' ?>
                        </p>
                    </div>
                </div>

                <div>
                    <?php if ($isCheckedIn): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-sm font-black uppercase tracking-wider bg-white text-[#C2410C] shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                            <span>Currently In-House</span>
                        </span>
                    <?php elseif ($isCheckedOut): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-sm font-black uppercase tracking-wider bg-emerald-500 text-white shadow-sm">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span>
                            <span>Checked Out</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Details Body -->
            <div class="p-6 sm:p-8 space-y-6">
                
                <!-- Guest & Suite Profile Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- Guest Card -->
                    <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-3">
                        <div class="flex items-center gap-2 text-sm font-bold text-slate-400 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[16px]">person</span>
                            <span>Guest Profile</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-orange-100 text-[#C2410C] font-black text-sm flex items-center justify-center shrink-0">
                                <?= strtoupper(substr($booking['full_name'] ?? 'G', 0, 1)) ?>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm sm:text-base text-[#0F172A]"><?= e($booking['full_name']) ?></h3>
                                <p class="text-sm text-slate-500"><?= e($booking['email']) ?></p>
                                <?php if (!empty($booking['phone'])): ?>
                                    <p class="text-sm text-slate-400 font-medium"><?= e($booking['phone']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Suite & Stay Card -->
                    <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-3">
                        <div class="flex items-center gap-2 text-sm font-bold text-slate-400 uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[16px]">cottage</span>
                            <span>Suite &amp; Itinerary</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-[#0F172A] text-white text-sm font-mono font-bold">Tent <?= e($booking['tent_number']) ?></span>
                                <span class="font-bold text-sm sm:text-sm text-[#0F172A]"><?= e($booking['tent_type_name']) ?></span>
                            </div>
                            <div class="flex items-center gap-2 mt-2 text-sm text-slate-600 font-medium">
                                <span class="material-symbols-outlined text-[15px] text-slate-400">calendar_month</span>
                                <span><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?> (<?= $nights ?> Nights)</span>
                            </div>
                            <div class="flex items-center gap-2 mt-1 text-sm text-slate-500 font-medium">
                                <span class="material-symbols-outlined text-[15px] text-slate-400">group</span>
                                <span><?= (int) $booking['number_of_guests'] ?> Registered Guests</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Financial Statement Summary -->
                <div class="rounded-2xl border border-[#E2E8F0] bg-white overflow-hidden shadow-xs">
                    <div class="p-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">receipt_long</span>
                            <span>Financial Ledger &amp; Billing Summary</span>
                        </span>
                        <span class="text-sm font-bold text-slate-400"><?= $nights ?> Nights Accommodation</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-3.5 text-sm sm:text-sm">
                        
                        <div class="flex justify-between items-center py-1">
                            <span class="text-slate-600 font-medium">Accommodation &amp; Packages Total</span>
                            <span class="font-bold text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                        </div>

                        <?php if ((float) $taxRate > 0): ?>
                            <div class="flex justify-between items-center py-1 text-slate-500">
                                <span>Government Tourism Tax (<?= e((string) $taxRate) ?>%)</span>
                                <span class="font-medium"><?= lkr(round((float) $booking['total_amount'] * $taxRate / 100, 2)) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between items-center py-1 text-emerald-700">
                            <span class="font-semibold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">check</span>
                                <span>Advance Deposit Paid</span>
                            </span>
                            <span class="font-bold">-<?= lkr((float) $booking['deposit_amount']) ?></span>
                        </div>

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="text-sm font-extrabold text-[#0F172A] block">Outstanding Balance Due</span>
                                <span class="text-sm text-slate-400">Payable at Front Desk check-out</span>
                            </div>
                            <div class="text-right">
                                <?php if ($isPaidInFull): ?>
                                    <span class="text-lg font-black text-emerald-600 block">LKR 0.00</span>
                                    <span class="text-sm font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">Paid in Full</span>
                                <?php else: ?>
                                    <span class="text-2xl font-black text-rose-600 block"><?= lkr((float) $booking['balance_amount']) ?></span>
                                    <span class="text-sm font-bold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">Payment Due</span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Action Section -->
                <?php if ($isCheckedIn): ?>
                    <!-- Step 1: Settle & Confirm Check Out (single combined action) -->
                    <div class="p-6 rounded-2xl bg-orange-50/50 border border-orange-200/80 space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[24px] shrink-0 mt-0.5">info</span>
                            <div class="text-sm text-slate-600 leading-relaxed">
                                <p class="font-bold text-[#0F172A] text-sm mb-0.5">Check-Out Processing Notice</p>
                                <?php if ($isPaidInFull): ?>
                                    <p>Confirming this action will immediately mark Tent Suite <strong><?= e($booking['tent_number']) ?></strong> as <span class="text-emerald-700 font-bold">Available</span> in the PMS inventory and generate the official <strong>Paid in Full Tax Invoice</strong>. The folio is fully settled.</p>
                                <?php else: ?>
                                    <p>Per standard PMS policy, the outstanding balance of <strong class="text-rose-600"><?= lkr((float) $booking['balance_amount']) ?></strong> must be settled at the front desk before release. Confirming will record the payment, mark Tent Suite <strong><?= e($booking['tent_number']) ?></strong> as <span class="text-emerald-700 font-bold">Available</span>, and generate the official <strong>Paid Tax Invoice</strong>.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <form method="post" action="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>" class="pt-2 space-y-4">
                            <?= csrf_field() ?>

                            <?php if (!$isPaidInFull): ?>
                                <div>
                                    <label for="payment_method" class="block text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">Settle Balance Via</label>
                                    <select id="payment_method" name="payment_method" class="w-full px-4 py-3 rounded-2xl bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-sm font-bold text-[#0F172A] outline-none transition-all shadow-xs cursor-pointer">
                                        <option value="cash">💵 Cash Payment (Front Desk)</option>
                                        <option value="card">💳 Credit / Debit Card (POS Terminal)</option>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <button type="submit" name="checkout_action" value="settle" class="w-full inline-flex items-center justify-center gap-2 <?= $isPaidInFull ? 'bg-[#F68A1E] hover:bg-[#E57B10] shadow-lg shadow-orange-500/25' : 'bg-emerald-600 hover:bg-emerald-500 shadow-md shadow-emerald-600/20' ?> text-white font-black text-sm py-4 rounded-2xl hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[20px]"><?= $isPaidInFull ? 'logout' : 'payments' ?></span>
                                <span><?= $isPaidInFull ? 'Confirm Check-Out & Generate Paid Tax Invoice' : 'Receive ' . lkr((float) $booking['balance_amount']) . ' & Check Out' ?></span>
                            </button>

                            <?php if (!$isPaidInFull): ?>
                                <button type="submit" name="checkout_action" value="override" onclick="return confirm('Release the suite WITHOUT settling the outstanding balance?\n\nThe booking will be flagged as Checked Out with balance due for Finance follow-up.');"
                                        class="w-full inline-flex items-center justify-center gap-1.5 bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs py-2.5 rounded-2xl transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">warning</span>
                                    <span>Exception: Depart With Outstanding Balance</span>
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>

                <?php elseif ($isCheckedOut): ?>
                    <!-- Step 2: Checked Out State & Settlement Actions -->
                    <div class="space-y-5">
                        
                        <?php if ((float) $booking['balance_amount'] > 0): ?>
                            <!-- Prominent Final Balance Settlement Form (Shown First when Balance Due) -->
                            <div class="p-6 rounded-3xl bg-linear-to-b from-[#FFFBF5] to-white border-2 border-orange-200/80 shadow-md space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-rose-500 animate-pulse"></span>
                                        <h3 class="font-black text-base text-[#0F172A]">Record Final Balance Settlement</h3>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-sm font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Action Required
                                    </span>
                                </div>
                                <p class="text-sm text-slate-500">Collect remaining balance from guest and select payment method to finalize the reservation.</p>

                                <form method="post" action="<?= url('/staff/front_office/payment/' . (int) $booking['id']) ?>" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center pt-1">
                                    <?= csrf_field() ?>
                                    
                                    <div class="flex-1">
                                        <select name="payment_method" class="w-full px-4 py-3 rounded-2xl bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-sm font-bold text-[#0F172A] outline-none transition-all shadow-xs cursor-pointer">
                                            <option value="cash">💵 Cash Payment (Front Desk)</option>
                                            <option value="card">💳 Credit / Debit Card (POS Terminal)</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm px-8 py-3.5 rounded-2xl shadow-md shadow-emerald-600/20 hover:scale-105 active:scale-95 transition-all cursor-pointer shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">payments</span>
                                        <span>Receive <?= lkr((float) $booking['balance_amount']) ?></span>
                                    </button>
                                </form>
                            </div>

                            <!-- Invoice Notice Banner (With Safe New-Tab Preview) -->
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#0F172A] text-white flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sm sm:text-sm text-[#0F172A]">Tax Invoice Generated</h4>
                                        <?php if ($invoice): ?>
                                            <p class="text-sm text-slate-500 font-medium">
                                                Invoice <strong><?= e($invoice['invoice_number']) ?></strong> issued on <?= e(format_date($invoice['invoice_date'])) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center gap-1.5 bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 font-bold text-sm px-5 py-2.5 rounded-xl shadow-xs transition-all shrink-0">
                                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                    <span>Preview Invoice (New Tab)</span>
                                </a>
                            </div>

                        <?php else: ?>
                            <!-- Fully Settled & Completed State -->
                            <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-200 text-center space-y-4">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center mx-auto shadow-md">
                                    <span class="material-symbols-outlined text-[32px]">task_alt</span>
                                </div>
                                <div>
                                    <h3 class="font-black text-lg text-emerald-950">Stay Successfully Completed &amp; Settled</h3>
                                    <p class="text-sm sm:text-sm text-emerald-700 mt-1">All payments have been cleared and Tent Suite <?= e($booking['tent_number']) ?> is available in the PMS.</p>
                                </div>

                                <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                                    <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>" target="_blank" rel="noopener"
                                       class="inline-flex items-center justify-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm px-6 py-3 rounded-2xl shadow-md transition-all">
                                        <span class="material-symbols-outlined text-[18px]">download</span>
                                        <span>Download Final PDF Invoice</span>
                                    </a>
                                    <a href="<?= url('/staff/front_office') ?>"
                                       class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-bold text-sm px-6 py-3 rounded-2xl shadow-xs transition-all">
                                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                                        <span>Return to Dashboard</span>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>