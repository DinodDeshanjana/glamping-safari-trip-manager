<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <?php include __DIR__ . '/_flash.php'; ?>
    <a href="<?= url('/staff/finance/booking/' . (int) $booking['id']) ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Booking Details</a>
    <div class="flex flex-wrap items-center justify-between gap-3 mt-2">
        <h1 class="text-2xl font-bold text-safari-800">Issue Refund</h1>
        <a href="<?= url('/staff/finance/booking/' . (int) $booking['id']) ?>" class="bg-safari-600 hover:bg-safari-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            View Booking Details
        </a>
    </div>
    <p class="text-sm text-stone-500 mt-1">Booking <span class="font-mono font-semibold"><?= e($booking['booking_reference']) ?></span> &middot; <?= e($booking['full_name']) ?></p>

    <div class="grid sm:grid-cols-3 gap-5 mt-6 mb-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-sm font-semibold text-stone-500 uppercase tracking-wide">Booking status</p>
            <p class="text-lg font-bold text-safari-800 mt-1 capitalize"><?= e(str_replace('_', ' ', $booking['status'])) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-sm font-semibold text-stone-500 uppercase tracking-wide">Total / Paid</p>
            <p class="text-lg font-bold text-safari-800 mt-1"><?= lkr($booking['total_amount']) ?> / <?= lkr($paid) ?></p>
        </div>
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
            <p class="text-sm font-semibold text-emerald-700 uppercase tracking-wide">Refundable amount</p>
            <p class="text-lg font-bold text-emerald-700 mt-1"><?= lkr($refundable) ?></p>
        </div>
    </div>

    <?php if ((float) $refundable <= 0): ?>
        <?php
        $hasPendingPayment = false;
        foreach ($payments as $pm) {
            if (($pm['status'] ?? '') === 'pending') {
                $hasPendingPayment = true;
                break;
            }
        }
        ?>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6 text-sm text-amber-800">
            <p class="font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">info</span>
                No verified payments are available to refund.
            </p>
            <p class="mt-1">
                <?php if ($hasPendingPayment): ?>
                    This booking has a payment slip awaiting verification. Once Finance verifies the payment, the refund amount will become available here.
                <?php else: ?>
                    This booking has no remaining verified payments — any earlier payments have already been refunded.
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('/staff/finance/refund') ?>"
          class="bg-white rounded-xl shadow border border-stone-200 p-6 mb-6">
        <?= csrf_field() ?>
        <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label for="amount" class="block text-sm font-semibold text-stone-700 mb-1">Refund amount (<?= e(currency()) ?>)</label>
                <input type="number" id="amount" name="amount" min="0.01" max="<?= e((string) $refundable) ?>" step="0.01"
                       value="<?= e((string) $refundable) ?>" required <?= (float) $refundable <= 0 ? 'disabled' : '' ?>
                       class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                <p class="text-sm text-stone-400 mt-1">Maximum refundable is <?= lkr($refundable) ?>.</p>
            </div>
            <div>
                <label for="method" class="block text-sm font-semibold text-stone-700 mb-1">Refund method</label>
                <select id="method" name="payment_method" required
                        class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>
        </div>

        <div class="mt-5">
            <label for="notes" class="block text-sm font-semibold text-stone-700 mb-1">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Reason for refund"
                      class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none"></textarea>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" <?= (float) $refundable <= 0 ? 'disabled' : '' ?> class="bg-emerald-600 hover:bg-emerald-500 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-semibold px-5 py-2.5 rounded-lg text-sm">
                Issue Refund
            </button>
            <a href="<?= url('/staff/finance/booking/' . (int) $booking['id']) ?>" class="bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold px-5 py-2.5 rounded-lg text-sm">Cancel</a>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Payments on this Booking</div>
        <?php if ($payments === []): ?>
            <p class="p-8 text-center text-stone-500">No payments recorded for this booking.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-5 py-3">Date</th>
                    <th class="px-5 py-3">Type</th>
                    <th class="px-5 py-3">Method</th>
                    <th class="px-5 py-3 text-right">Amount</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Details</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($payments as $pm): ?>
                    <tr>
                        <td class="px-5 py-3"><?= e(format_date($pm['payment_date'])) ?></td>
                        <td class="px-5 py-3 capitalize"><?= e($pm['payment_type']) ?></td>
                        <td class="px-5 py-3 capitalize"><?= e(str_replace('_', ' ', $pm['payment_method'])) ?></td>
                        <td class="px-5 py-3 text-right font-semibold <?= $pm['payment_type'] === 'refund' ? 'text-red-600' : '' ?>"><?= lkr($pm['amount']) ?></td>
                        <td class="px-5 py-3">
                            <span class="text-sm font-bold px-2 py-1 rounded-full <?= $pm['status'] === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($pm['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>">
                                <?= e($pm['status']) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-xs text-stone-500 max-w-[260px]">
                            <?php if (trim((string) ($pm['evidence_notes'] ?? '')) !== ''): ?>
                                <span title="<?= e($pm['evidence_notes']) ?>"><?= e($pm['evidence_notes']) ?></span>
                            <?php else: ?>
                                <span class="text-stone-300">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>