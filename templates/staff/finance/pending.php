<?php
/**
 * Modern Payment Verifications Queue View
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
                    <span class="material-symbols-outlined text-[26px]">receipt_long</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Payment Verifications</h1>
                    <p class="text-xs text-slate-500 font-medium">Review uploaded bank slips, verify deposits, or reject invalid payments</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">history</span>
                    <span>Payment History</span>
                </a>
            </div>
        </div>

        <!-- Pending Verifications Queue Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/40 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                    <h3 class="font-black text-sm text-[#0F172A]">Pending Bank Slips Awaiting Review</h3>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                    <?= count($payments) ?> Pending
                </span>
            </div>

            <?php if ($payments === []): ?>
                <div class="p-16 text-center space-y-2">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                        <span class="material-symbols-outlined text-[32px]">task_alt</span>
                    </div>
                    <h3 class="text-lg font-bold text-[#0F172A]">All Payments Verified!</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">There are no pending bank deposit slips requiring manual review.</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($payments as $p): ?>
                        <div class="p-6 sm:p-8 hover:bg-[#FFFBF5]/30 transition-colors">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                
                                <!-- Left Column: Booking & Guest Details (7 cols) -->
                                <div class="lg:col-span-7 space-y-3">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="text-2xl font-black text-[#0F172A] font-display">
                                            <?= lkr((float) $p['amount']) ?>
                                        </span>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                            Deposit Payment
                                        </span>
                                        <span class="font-mono text-xs font-bold text-slate-500">
                                            Ref: <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>" class="text-[#C2410C] hover:underline font-bold"><?= e($p['booking_reference']) ?></a>
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Guest Information</span>
                                            <div class="font-bold text-[#0F172A]"><?= e($p['full_name']) ?></div>
                                            <div class="text-slate-500 font-medium"><?= e($p['email']) ?></div>
                                        </div>

                                        <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Payment Details</span>
                                            <div class="font-bold text-[#0F172A] capitalize"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></div>
                                            <div class="text-slate-500 font-medium">Date: <?= e(format_date($p['payment_date'])) ?></div>
                                        </div>
                                    </div>

                                    <!-- Bank Slip Preview Area -->
                                    <?php if ($p['evidence_path']): ?>
                                        <?php $isImage = in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true); ?>
                                        <div class="p-4 rounded-2xl bg-[#FFFBF5] border border-[#FED7AA]/70 text-xs">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-bold text-[#0F172A] flex items-center gap-1.5">
                                                    <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">attach_file</span>
                                                    <span>Uploaded Payment Slip</span>
                                                </span>
                                                <span class="text-[10px] text-slate-400">Uploaded: <?= e(format_date($p['evidence_uploaded_at'])) ?></span>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-3">
                                                <?php if ($isImage): ?>
                                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="image" class="block group">
                                                        <img src="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>"
                                                             alt="Payment slip"
                                                             class="h-28 rounded-xl border border-[#E2E8F0] group-hover:opacity-90 shadow-xs transition-opacity object-cover">
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="pdf"
                                                       class="inline-flex items-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold px-4 py-2.5 rounded-xl shadow-xs transition-all text-xs">
                                                        <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                                                        <span>View PDF Document</span>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if ($p['evidence_notes']): ?>
                                                    <div class="flex-1 min-w-[200px] p-2.5 rounded-xl bg-white border border-[#FED7AA]/50 text-slate-600 italic">
                                                        "<?= e($p['evidence_notes']) ?>"
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-xs text-amber-600 font-semibold">⚠️ No bank slip uploaded yet.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Right Column: Action Buttons & Reject Form (5 cols) -->
                                <div class="lg:col-span-5 flex flex-col gap-3 lg:border-l lg:border-slate-100 lg:pl-6">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Verification Action</span>
                                    
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>"
                                           class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-xs transition-colors">
                                            View Stay Details
                                        </a>

                                        <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-xs shadow-md shadow-emerald-600/20 hover:shadow-lg transition-all flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                                <span>Verify &amp; Confirm</span>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Rejection Form with optional reason -->
                                    <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>"
                                          onsubmit="return confirm('Reject this deposit slip? The customer will receive an alert to upload a new one.');"
                                          class="p-4 rounded-2xl bg-rose-50/50 border border-rose-100 space-y-2 mt-1">
                                        <?= csrf_field() ?>
                                        <label class="block text-[11px] font-bold text-rose-700">Reject Slip with Feedback (Optional)</label>
                                        <input type="text" name="reason" maxlength="255" placeholder="e.g. Unclear photo, incorrect account amount"
                                               class="w-full text-xs border border-rose-200 rounded-xl px-3 py-2 bg-white text-[#0F172A] outline-none focus:border-rose-400 transition-all">
                                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 rounded-xl text-xs shadow-xs transition-all flex items-center justify-center gap-1">
                                            <span class="material-symbols-outlined text-[15px]">cancel</span>
                                            <span>Reject Deposit Slip</span>
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>