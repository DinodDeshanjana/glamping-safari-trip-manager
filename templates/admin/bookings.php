<?php
/**
 * Admin Bookings Management View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
?>

<div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">All Guest Bookings</h1>
                    <p class="text-xs text-slate-500 font-medium">Manage, inspect, and filter all luxury safari reservations</p>
                </div>
            </div>

            <form method="get" action="<?= url('/admin/bookings') ?>" class="flex gap-2.5 items-center">
                <?php if (!empty($currentStatus)): ?>
                    <a href="<?= url('/admin/bookings') ?>" class="text-xs text-[#C2410C] hover:underline font-bold px-3 py-1.5 rounded-full bg-[#FFF7ED] border border-[#FED7AA]">Clear filter</a>
                <?php endif; ?>
                <select name="status" onchange="this.form.submit()" class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3.5 py-2 text-xs font-bold text-[#0F172A] bg-[#F8FAFC] shadow-sm outline-none cursor-pointer">
                    <option value="">All statuses</option>
                    <option value="checkout" <?= $currentStatus === 'checkout' ? 'selected' : '' ?>>Checked Out</option>
                    <?php foreach (['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified', 'confirmed', 'checked_in', 'checked_out', 'completed', 'cancelled'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= $currentStatus === $s ? 'selected' : '' ?>><?= e(ucfirst(str_replace('_', ' ', $s))) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <!-- Bookings Card Table -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-sm border-collapse min-w-[760px]">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-5 py-4 text-left">Reference</th>
                        <th class="px-4 py-4 text-left">Customer</th>
                        <th class="px-4 py-4 text-left">Accommodation</th>
                        <th class="px-4 py-4 text-left">Dates</th>
                        <th class="px-4 py-4 text-right">Total</th>
                        <th class="px-4 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if ($bookings === []): ?>
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-400">No bookings found matching current filters.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr class="hover:bg-[#FFFBF5]/70 transition-colors">
                            <td class="px-5 py-4 font-mono font-bold text-[#C2410C]">
                                <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="hover:underline flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E]"></span>
                                    <?= e($b['booking_reference']) ?>
                                </a>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-[#0F172A]"><?= e($b['full_name']) ?></div>
                                <div class="text-xs text-slate-400 font-normal"><?= e($b['email']) ?></div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-0.5 rounded-lg bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                    Tent <?= e($b['tent_number']) ?>
                                </span>
                                <span class="text-xs text-slate-600 ml-1"><?= e($b['tent_type_name']) ?></span>
                            </td>
                            <td class="px-4 py-4 text-xs">
                                <div class="text-slate-800 font-medium"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></div>
                            </td>
                            <td class="px-4 py-4 text-right font-black text-[#0F172A]"><?= lkr($b['total_amount']) ?></td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize border
                                    <?= $b['status'] === 'cancelled' ? 'bg-rose-50 text-rose-700 border-rose-200'
                                        : (in_array($b['status'], ['confirmed', 'checked_in'], true) ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                        : (in_array($b['status'], ['checked_out', 'completed'], true) ? 'bg-slate-100 text-slate-600 border-slate-200'
                                        : 'bg-amber-50 text-amber-800 border-amber-200')) ?>">
                                    <?= e(str_replace('_', ' ', $b['status'])) ?>
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="px-3.5 py-1.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-xs transition-colors inline-block">View</a>
                                <?php if (!in_array($b['status'], ['completed', 'cancelled', 'checked_out'], true)): ?>
                                    <button type="button" data-cancel-booking="<?= (int) $b['id'] ?>" data-reference="<?= e($b['booking_reference']) ?>"
                                            class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors ml-1.5">Cancel</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cancel Modal -->
        <div id="cancel-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <form method="post" action="<?= url('/admin/bookings/cancel') ?>" class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-md space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" id="cancel-booking-id" value="">
                <h2 class="text-lg font-bold text-[#0F172A]">Cancel booking <span id="cancel-booking-ref" class="font-mono text-[#C2410C]"></span></h2>
                <div>
                    <label for="cancellation_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cancellation reason *</label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" required
                              class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-xs text-[#0F172A] outline-none"
                              placeholder="Why is this booking being cancelled?"></textarea>
                </div>
                <label class="flex items-start gap-2.5 text-xs text-slate-600 bg-[#F8FAFC] p-3 rounded-2xl border border-[#E2E8F0]">
                    <input type="checkbox" name="refund_override" value="1" class="h-4 w-4 mt-0.5 rounded text-[#F68A1E]">
                    <span>This booking is fully paid. I confirm a refund will be handled separately.</span>
                </label>
                <div class="flex gap-2.5 pt-2">
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs py-2.5 rounded-xl shadow-sm transition-all">Cancel booking</button>
                    <button type="button" id="cancel-modal-close" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 rounded-xl transition-all">Close</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('cancel-modal');
    var idInput = document.getElementById('cancel-booking-id');
    var refSpan = document.getElementById('cancel-booking-ref');
    var closeBtn = document.getElementById('cancel-modal-close');
    if (!modal || !idInput || !refSpan || !closeBtn) { return; }
    document.querySelectorAll('[data-cancel-booking]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            idInput.value = btn.getAttribute('data-cancel-booking');
            refSpan.textContent = btn.getAttribute('data-reference');
            modal.classList.remove('hidden');
        });
    });
    closeBtn.addEventListener('click', function () { modal.classList.add('hidden'); });
    modal.addEventListener('click', function (e) {
        if (e.target === modal) { modal.classList.add('hidden'); }
    });
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>