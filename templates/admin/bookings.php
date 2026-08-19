<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">All Bookings</h1>
        <form method="get" action="<?= url('/admin/bookings') ?>" class="flex gap-2 items-center">
            <?php if (!empty($currentStatus)): ?>
                <a href="<?= url('/admin/bookings') ?>" class="text-xs text-safari-600 hover:underline font-semibold">Clear filter</a>
            <?php endif; ?>
            <select name="status" onchange="this.form.submit()" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                <option value="">All statuses</option>
                <?php foreach (['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified', 'confirmed', 'checked_in', 'checked_out', 'completed', 'cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= $currentStatus === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Tent</th>
                <th class="px-4 py-3">Dates</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php if ($bookings === []): ?>
                <tr><td colspan="7" class="px-4 py-8 text-center text-stone-500">No bookings found.</td></tr>
            <?php endif; ?>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td class="px-4 py-3 font-mono font-semibold text-safari-700"><?= e($b['booking_reference']) ?></td>
                    <td class="px-4 py-3">
                        <?= e($b['full_name']) ?><br>
                        <span class="text-xs text-stone-500"><?= e($b['email']) ?></span>
                    </td>
                    <td class="px-4 py-3"><?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></td>
                    <td class="px-4 py-3 text-right"><?= lkr($b['total_amount']) ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            <?= $b['status'] === 'cancelled' ? 'bg-red-100 text-red-700'
                                : (in_array($b['status'], ['confirmed', 'checked_in'], true) ? 'bg-emerald-100 text-emerald-800'
                                : (in_array($b['status'], ['checked_out', 'completed'], true) ? 'bg-stone-100 text-stone-600'
                                : 'bg-amber-100 text-amber-800')) ?>">
                            <?= e(str_replace('_', ' ', $b['status'])) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="text-safari-600 hover:underline font-semibold text-xs">View</a>
                        <?php if (!in_array($b['status'], ['completed', 'cancelled', 'checked_out'], true)): ?>
                            <button type="button" data-cancel-booking="<?= (int) $b['id'] ?>" data-reference="<?= e($b['booking_reference']) ?>"
                                    class="text-red-600 hover:underline font-semibold text-xs ml-2">Cancel</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="cancel-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <form method="post" action="<?= url('/admin/bookings/cancel') ?>" class="bg-white rounded-xl shadow-lg border border-stone-200 p-6 w-full max-w-md space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="booking_id" id="cancel-booking-id" value="">
            <h2 class="text-lg font-bold text-safari-800">Cancel booking <span id="cancel-booking-ref" class="font-mono"></span></h2>
            <div>
                <label for="cancellation_reason" class="block text-sm font-medium mb-1">Cancellation reason *</label>
                <textarea id="cancellation_reason" name="cancellation_reason" rows="3" required
                          class="w-full border border-stone-300 rounded-lg px-3 py-2"
                          placeholder="Why is this booking being cancelled?"></textarea>
            </div>
            <label class="flex items-start gap-2 text-sm text-stone-600">
                <input type="checkbox" name="refund_override" value="1" class="h-4 w-4 mt-0.5">
                <span>This booking is fully paid. I confirm a refund will be handled separately.</span>
            </label>
            <div class="flex gap-3">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2.5 rounded-lg">Cancel booking</button>
                <button type="button" id="cancel-modal-close" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Close</button>
            </div>
        </form>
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