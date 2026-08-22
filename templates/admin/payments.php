<?php
/**
 * Admin Payments Management View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">payments</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Payment Overrides</h1>
                    <p class="text-xs text-slate-500 font-medium">Verify customer bank slips and overrides when pending >24 hours</p>
                </div>
            </div>
        </div>

        <!-- Payments Card List -->
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="bg-[#F8FAFC] border-b border-[#E2E8F0] px-6 py-4 flex items-center justify-between">
                <span class="font-black text-sm text-[#0F172A]">Pending Payments Queue</span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                    <?= count($payments) ?> Pending
                </span>
            </div>

            <?php if ($payments === []): ?>
                <div class="p-12 text-center text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">check_circle</span>
                    <p class="text-sm font-semibold">No pending payment overrides required.</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($payments as $p): ?>
                        <div class="p-6 hover:bg-[#FFFBF5]/70 transition-colors">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <p class="font-black text-base text-[#0F172A] flex items-center gap-2">
                                        <span><?= lkr((float) $p['amount']) ?></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="text-xs font-normal text-slate-500">Booking</span>
                                        <span class="font-mono text-xs font-bold text-[#C2410C] px-2 py-0.5 rounded-md bg-[#FFF7ED]"><?= e($p['booking_reference']) ?></span>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        <?= e($p['full_name']) ?> &middot; <?= e($p['payment_method']) ?> &middot;
                                        paid <?= e(format_date($p['payment_date'])) ?>
                                    </p>
                                    <div class="mt-2.5">
                                        <?php if ($p['stale']): ?>
                                            <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 rounded-full text-xs font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                                Pending <?= $p['age_hours'] ?> hours (Override Available)
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-semibold">
                                                Pending <?= $p['age_hours'] ?> hour(s)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <?php if (!empty($p['evidence_path']) || !empty($p['slip_url'] ?? null)): ?>
                                        <a href="<?= url('/staff/finance/slip/' . (int)$p['id']) ?>" target="_blank"
                                           class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">View slip</a>
                                    <?php endif; ?>
                                    <?php if ($p['stale']): ?>
                                        <form method="post" action="<?= url('/admin/payments/' . (int) $p['id'] . '/verify') ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-xs">Verify Override</button>
                                        </form>
                                        <button type="button" data-reject-id="<?= (int) $p['id'] ?>"
                                                class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors">Reject Override</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Reject Modal -->
        <div id="reject-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <form method="post" id="reject-form" action="" class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-md space-y-4">
                <?= csrf_field() ?>
                <h2 class="text-lg font-bold text-[#0F172A]">Reject Payment</h2>
                <div>
                    <label for="rejection_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Reason for Rejection *</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                              class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-xs text-[#0F172A] outline-none"
                              placeholder="Reason for payment rejection..."></textarea>
                </div>
                <div class="flex gap-2.5 pt-2">
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs py-2.5 rounded-xl shadow-sm transition-all">Reject Payment</button>
                    <button type="button" id="reject-modal-close" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 rounded-xl transition-all">Cancel</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('reject-modal');
    var form = document.getElementById('reject-form');
    var closeBtn = document.getElementById('reject-modal-close');
    if (!modal || !form || !closeBtn) { return; }
    document.querySelectorAll('[data-reject-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-reject-id');
            form.action = '<?= url('/admin/payments/') ?>' + id + '/reject';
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