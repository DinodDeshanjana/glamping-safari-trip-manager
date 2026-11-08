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

        <?php include __DIR__ . '/_flash.php'; ?>

        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">receipt_long</span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Payment Verifications</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <?= count($payments) ?> Pending
                        </span>
                    </div>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Review uploaded bank slips, verify deposits, or reject invalid payments</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">history</span>
                    <span>Payment History</span>
                </a>
            </div>
        </div>

        <!-- Pending Verifications Queue -->
        <?php if ($payments === []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-16 text-center space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200/60 shadow-2xs">
                    <span class="material-symbols-outlined text-[30px]">task_alt</span>
                </div>
                <h3 class="text-sm font-black text-[#0F172A]">All Payments Verified!</h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">There are no pending bank deposit slips requiring manual review.</p>
            </div>
        <?php else: ?>
            <div data-reveal-group class="space-y-4">
                <?php foreach ($payments as $p): ?>
                    <?php $isImage = in_array(strtolower((string) pathinfo((string) ($p['evidence_path'] ?? ''), PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true); ?>
                    <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:border-[#FED7AA] hover:shadow-md transition-all p-5 sm:p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                            
                            <!-- Left: Slip Thumbnail + Guest & Booking Info -->
                            <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-5 flex-1 min-w-0">
                                
                                <!-- Slip Thumbnail -->
                                <div class="shrink-0 w-full sm:w-44">
                                    <?php if ($p['evidence_path']): ?>
                                        <?php if ($isImage): ?>
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="image"
                                               class="group relative block w-full h-32 sm:h-28 rounded-2xl border border-slate-200/80 bg-slate-900/5 overflow-hidden shadow-2xs hover:shadow-md transition-all cursor-pointer">
                                                <img src="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>"
                                                     alt="Bank deposit slip"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <span class="inline-flex items-center gap-1 text-white font-bold text-xs bg-black/40 backdrop-blur-xs px-2.5 py-1 rounded-lg border border-white/20">
                                                        <span class="material-symbols-outlined text-[14px]">zoom_in</span>
                                                        <span>View Slip</span>
                                                    </span>
                                                </div>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="pdf"
                                               class="flex flex-col items-center justify-center w-full h-32 sm:h-28 rounded-2xl border border-slate-200/80 bg-[#F8FAFC] hover:bg-[#FFF7ED] hover:border-[#FED7AA] transition-all text-center group cursor-pointer shadow-2xs">
                                                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-1 border border-rose-200/60 group-hover:scale-110 transition-transform">
                                                    <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                                                </div>
                                                <span class="text-xs font-bold text-[#0F172A] group-hover:text-[#C2410C]">PDF Slip</span>
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="flex items-center justify-center w-full h-32 sm:h-28 rounded-2xl bg-amber-50/50 border border-amber-200/60 text-amber-700 text-xs text-center font-semibold p-2">
                                            No Slip Attached
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Guest & Booking Metadata -->
                                <div class="space-y-2 flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="w-6 h-6 rounded-lg bg-slate-900 text-white font-bold flex items-center justify-center text-[10px] shrink-0">
                                            <?= strtoupper(substr((string) $p['full_name'], 0, 1)) ?>
                                        </div>
                                        <h3 class="text-sm font-black text-[#0F172A]"><?= e($p['full_name']) ?></h3>
                                        <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>" class="font-mono text-xs font-bold text-[#C2410C] bg-[#FFF7ED] px-2 py-0.5 rounded-md border border-[#FED7AA] hover:underline">
                                            <?= e($p['booking_reference']) ?>
                                        </a>
                                    </div>
                                    
                                    <p class="text-xs text-slate-400 font-medium"><?= e($p['email']) ?></p>

                                    <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-[#F8FAFC] border border-slate-200 px-2.5 py-1 rounded-xl">
                                            <span class="material-symbols-outlined text-[14px] text-slate-400">payments</span>
                                            <span><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-[#F8FAFC] border border-slate-200 px-2.5 py-1 rounded-xl">
                                            <span class="material-symbols-outlined text-[14px] text-slate-400">calendar_today</span>
                                            <span>Date: <?= e(format_date($p['payment_date'])) ?></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-[#F8FAFC] border border-slate-200 px-2.5 py-1 rounded-xl">
                                            <span class="material-symbols-outlined text-[14px] text-slate-400">schedule</span>
                                            <span>Uploaded: <?= e(format_date($p['evidence_uploaded_at'])) ?></span>
                                        </span>
                                    </div>

                                    <?php if ($p['evidence_notes']): ?>
                                        <div class="mt-1 p-2.5 rounded-xl bg-[#FFFBF5] border border-[#FED7AA]/50 text-xs text-slate-600 italic">
                                            <span class="font-bold text-[#C2410C] not-italic text-[11px] mr-1">Remarks:</span>
                                            "<?= e($p['evidence_notes']) ?>"
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <!-- Right: Amount & Actions -->
                            <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between lg:justify-center gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                                
                                <div class="flex items-center lg:flex-col lg:items-end justify-between w-full sm:w-auto gap-2">
                                    <div class="text-2xl font-black text-[#0F172A] font-display"><?= lkr((float) $p['amount']) ?></div>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                        <?= ucfirst(e($p['payment_type'])) ?> Payment
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <!-- Verify & Confirm -->
                                    <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>" class="inline-flex">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs rounded-xl shadow-md shadow-emerald-600/20 hover:shadow-lg transition-all cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                            <span>Verify Slip</span>
                                        </button>
                                    </form>

                                    <!-- View Stay Details Popup Trigger -->
                                    <button type="button"
                                            data-stay-modal
                                            data-ref="<?= e($p['booking_reference']) ?>"
                                            data-guest="<?= e($p['full_name']) ?>"
                                            data-email="<?= e($p['email']) ?>"
                                            data-phone="<?= e($p['phone'] ?? 'Not provided') ?>"
                                            data-tent="<?= e(($p['tent_type_name'] ?? 'Luxury Tent') . ' (' . ($p['tent_number'] ?? 'Tent Unit') . ')') ?>"
                                            data-checkin="<?= e(format_date($p['check_in'] ?? '')) ?>"
                                            data-checkout="<?= e(format_date($p['check_out'] ?? '')) ?>"
                                            data-guests="<?= (int) ($p['number_of_guests'] ?? 2) ?>"
                                            data-total="<?= lkr((float) ($p['booking_total'] ?? $p['amount'])) ?>"
                                            data-deposit="<?= lkr((float) ($p['deposit_amount'] ?? $p['amount'])) ?>"
                                            data-balance="<?= lkr((float) ($p['balance_amount'] ?? 0)) ?>"
                                            data-slip-amount="<?= lkr((float) $p['amount']) ?>"
                                            data-method="<?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?>"
                                            data-date="<?= e(format_date($p['payment_date'])) ?>"
                                            data-booking-url="<?= url('/booking/' . (int) $p['booking_id']) ?>"
                                            class="inline-flex items-center gap-1 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>View Stay</span>
                                    </button>

                                    <!-- Reject Slip Modal Trigger -->
                                    <button type="button"
                                            data-reject-modal
                                            data-payment-id="<?= (int) $p['id'] ?>"
                                            data-ref="<?= e($p['booking_reference']) ?>"
                                            data-guest="<?= e($p['full_name']) ?>"
                                            data-amount="<?= lkr((float) $p['amount']) ?>"
                                            class="inline-flex items-center gap-1 px-3 py-2 bg-white hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-300 font-bold text-xs rounded-xl transition-all cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px] text-rose-500">cancel</span>
                                        <span>Reject</span>
                                    </button>
                                </div>

                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- ========================================================================= -->
<!-- 1. POPUP INFORMATION MODAL: STAY DETAILS -->
<!-- ========================================================================= -->
<div id="stayInfoModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-xs" role="dialog" aria-modal="true">
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden border border-[#E2E8F0] animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-[#F8FAFC]">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">cabin</span>
                </div>
                <div>
                    <h3 class="font-black text-sm text-[#0F172A]">Reservation &amp; Stay Details</h3>
                    <span id="modalStayRef" class="font-mono text-xs font-bold text-[#C2410C]">Ref: -</span>
                </div>
            </div>
            <button id="closeStayInfoModal" type="button" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Close">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 overflow-y-auto space-y-4 text-xs">
            
            <!-- Guest Profile Card -->
            <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2">
                <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block">Guest Information</span>
                <div class="flex items-center justify-between">
                    <div>
                        <div id="modalGuestName" class="font-black text-sm text-[#0F172A]">-</div>
                        <div id="modalGuestEmail" class="text-slate-500 font-medium">-</div>
                    </div>
                    <div id="modalGuestPhone" class="font-mono font-bold text-slate-600 text-xs bg-white px-2.5 py-1 rounded-lg border border-slate-200">-</div>
                </div>
            </div>

            <!-- Stay & Tent Info -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block mb-1">Accommodation</span>
                    <div id="modalTentName" class="font-bold text-[#0F172A]">-</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider block mb-1">Guest Occupancy</span>
                    <div id="modalGuestsCount" class="font-bold text-[#0F172A]">- Guests</div>
                </div>
            </div>

            <!-- Schedule Dates -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-2xl bg-[#FFFBF5] border border-[#FED7AA]/70">
                    <span class="text-[11px] font-black text-orange-600 uppercase tracking-wider block mb-1">Check-In Date</span>
                    <div id="modalCheckin" class="font-bold text-[#0F172A]">-</div>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#FFFBF5] border border-[#FED7AA]/70">
                    <span class="text-[11px] font-black text-orange-600 uppercase tracking-wider block mb-1">Check-Out Date</span>
                    <div id="modalCheckout" class="font-bold text-[#0F172A]">-</div>
                </div>
            </div>

            <!-- Financial Breakdown -->
            <div class="p-4 rounded-2xl bg-slate-900 text-white space-y-2">
                <div class="flex items-center justify-between text-xs text-slate-400 pb-2 border-b border-slate-800">
                    <span>Total Booking Value</span>
                    <span id="modalTotalAmount" class="font-bold text-white">-</span>
                </div>
                <div class="flex items-center justify-between text-xs text-emerald-400 pb-2 border-b border-slate-800">
                    <span>Deposit Slip Amount</span>
                    <span id="modalSlipAmount" class="font-black text-sm text-emerald-400">-</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-300">
                    <span>Outstanding Balance</span>
                    <span id="modalBalanceAmount" class="font-bold text-orange-400">-</span>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 border-t border-slate-100 bg-[#F8FAFC] flex items-center justify-between gap-3">
            <a id="modalBookingLink" href="#" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#C2410C] hover:underline">
                <span>Open Full Booking Page</span>
                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
            </a>
            <button id="modalStayCloseBtn" type="button" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                Close
            </button>
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- 2. POPUP MODAL: REJECT PAYMENT SLIP -->
<!-- ========================================================================= -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-xs" role="dialog" aria-modal="true">
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-[#E2E8F0] animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-rose-50/60">
            <div class="flex items-center gap-2.5 text-rose-700">
                <span class="material-symbols-outlined text-[24px]">warning</span>
                <h3 class="font-black text-sm text-rose-900">Reject Payment Slip</h3>
            </div>
            <button id="closeRejectModal" type="button" class="w-8 h-8 rounded-full flex items-center justify-center text-rose-400 hover:text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer" aria-label="Close">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Form -->
        <form id="rejectForm" method="post" action="" class="p-6 space-y-4 text-xs">
            <?= csrf_field() ?>
            
            <p class="text-slate-600 leading-relaxed">
                You are about to reject the payment slip of <strong id="rejectModalAmount" class="text-slate-900">-</strong> for <strong id="rejectModalGuest" class="text-slate-900">-</strong> (Ref: <span id="rejectModalRef" class="font-mono font-bold text-[#C2410C]">-</span>).
            </p>

            <div>
                <label for="rejectReasonInput" class="block text-[11px] font-black text-slate-700 uppercase tracking-wider mb-1.5">Reason for Rejection *</label>
                <textarea id="rejectReasonInput" name="notes" rows="3" required placeholder="e.g. The uploaded receipt image is blurry and the deposit amount does not match the invoice. Please re-upload a clear slip."
                          class="w-full text-xs border border-slate-200 focus:border-rose-400 focus:ring-2 focus:ring-rose-100 rounded-xl p-3 bg-[#F8FAFC] outline-none transition-all resize-none"></textarea>
            </div>

            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-amber-600 shrink-0 mt-0.5">info</span>
                <span>The customer will receive an immediate notification requesting them to submit a valid bank slip.</span>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2">
                <button id="cancelRejectBtn" type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-black text-xs rounded-xl shadow-md shadow-rose-600/25 transition-all cursor-pointer">
                    Confirm Rejection
                </button>
            </div>
        </form>

    </div>
</div>

<script>
(function() {
    'use strict';

    // 1. Stay Information Modal Logic
    const stayModal = document.getElementById('stayInfoModal');
    const closeStayBtns = [document.getElementById('closeStayInfoModal'), document.getElementById('modalStayCloseBtn')];

    document.querySelectorAll('[data-stay-modal]').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('modalStayRef').textContent = 'Ref: ' + this.dataset.ref;
            document.getElementById('modalGuestName').textContent = this.dataset.guest;
            document.getElementById('modalGuestEmail').textContent = this.dataset.email;
            document.getElementById('modalGuestPhone').textContent = this.dataset.phone;
            document.getElementById('modalTentName').textContent = this.dataset.tent;
            document.getElementById('modalGuestsCount').textContent = this.dataset.guests + ' Guests';
            document.getElementById('modalCheckin').textContent = this.dataset.checkin;
            document.getElementById('modalCheckout').textContent = this.dataset.checkout;
            document.getElementById('modalTotalAmount').textContent = this.dataset.total;
            document.getElementById('modalSlipAmount').textContent = this.dataset.slipAmount;
            document.getElementById('modalBalanceAmount').textContent = this.dataset.balance;
            document.getElementById('modalBookingLink').href = this.dataset.bookingUrl;

            stayModal.classList.remove('hidden');
            stayModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeStayModal() {
        stayModal.classList.add('hidden');
        stayModal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    closeStayBtns.forEach(btn => btn?.addEventListener('click', closeStayModal));
    stayModal.addEventListener('click', (e) => { if (e.target === stayModal) closeStayModal(); });

    // 2. Reject Modal Logic
    const rejectModal = document.getElementById('rejectModal');
    const rejectForm = document.getElementById('rejectForm');
    const closeRejectBtns = [document.getElementById('closeRejectModal'), document.getElementById('cancelRejectBtn')];

    document.querySelectorAll('[data-reject-modal]').forEach(btn => {
        btn.addEventListener('click', function() {
            const paymentId = this.dataset.paymentId;
            rejectForm.action = '<?= url('/staff/finance/reject/') ?>' + paymentId;
            document.getElementById('rejectModalAmount').textContent = this.dataset.amount;
            document.getElementById('rejectModalGuest').textContent = this.dataset.guest;
            document.getElementById('rejectModalRef').textContent = this.dataset.ref;
            document.getElementById('rejectReasonInput').value = '';

            rejectModal.classList.remove('hidden');
            rejectModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            setTimeout(() => document.getElementById('rejectReasonInput').focus(), 50);
        });
    });

    function closeRejectModal() {
        rejectModal.classList.add('hidden');
        rejectModal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    closeRejectBtns.forEach(btn => btn?.addEventListener('click', closeRejectModal));
    rejectModal.addEventListener('click', (e) => { if (e.target === rejectModal) closeRejectModal(); });

    // Global ESC key to close any active modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeStayModal();
            closeRejectModal();
        }
    });
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>