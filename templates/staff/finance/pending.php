<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <a href="<?= url('/staff/finance') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Finance Dashboard</a>
            <h1 class="text-2xl font-bold text-safari-800 mt-2">Payment Verifications</h1>
            <p class="text-sm text-stone-500 mt-1">Review uploaded slips, then verify or reject each deposit.</p>
        </div>
        <a href="<?= url('/staff/finance/payments') ?>" class="bg-white border border-stone-300 hover:border-safari-500 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">
            Payment History
        </a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Pending Payments (<?= count($payments) ?>)</div>

        <?php if ($payments === []): ?>
            <p class="p-8 text-center text-stone-500">No payments waiting for verification. 🎉</p>
        <?php else: ?>
            <div class="divide-y divide-stone-100">
                <?php foreach ($payments as $p): ?>
                    <div class="p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="text-sm">
                                <p class="font-bold text-safari-800">
                                    <?= lkr($p['amount']) ?> deposit -
                                    Booking <span class="font-mono"><?= e($p['booking_reference']) ?></span>
                                </p>
                                <p class="text-xs text-stone-500 mt-1">
                                    <?= e($p['full_name']) ?> (<?= e($p['email']) ?>) &middot;
                                    via <?= e(str_replace('_', ' ', $p['payment_method'])) ?> &middot; paid <?= e(format_date($p['payment_date'])) ?>
                                </p>
                                <p class="text-xs text-stone-500 mt-1">
                                    Booking status:
                                    <span class="bg-stone-100 px-2 py-0.5 rounded font-semibold"><?= e(str_replace('_', ' ', $p['booking_status'])) ?></span>
                                </p>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <div class="flex gap-2">
                                    <a href="<?= url('/staff/finance/booking/' . (int) $p['booking_id']) ?>"
                                       class="bg-safari-600 hover:bg-safari-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                        View Booking
                                    </a>
                                    <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                            ✓ Verify
                                        </button>
                                    </form>
                                    <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>"
                                          onsubmit="return confirm('Reject this payment? The customer can upload a new slip.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="bg-red-600 hover:bg-red-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                            ✗ Reject
                                        </button>
                                    </form>
                                </div>
                                <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>" class="w-full flex gap-2">
                                    <?= csrf_field() ?>
                                    <input type="text" name="reason" maxlength="255" placeholder="Reject reason (optional)"
                                           class="flex-1 text-sm border border-stone-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                                    <button type="submit" class="bg-stone-200 hover:bg-stone-300 text-stone-700 text-sm font-semibold px-3 py-1.5 rounded-lg">
                                        Reject w/ reason
                                    </button>
                                </form>
                            </div>
                        </div>

                        <?php if ($p['evidence_path']): ?>
                            <?php $isImage = in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true); ?>
                            <div class="mt-3 bg-stone-50 border border-stone-200 rounded-lg p-3 text-xs text-stone-600">
                                <p class="font-semibold mb-2">Payment evidence</p>
                                <?php if ($isImage): ?>
                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="image" class="inline-block">
                                        <img src="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>"
                                             alt="Payment slip for <?= e($p['booking_reference']) ?>"
                                             class="max-h-48 rounded-lg border border-stone-200 hover:opacity-90 transition-opacity">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener" data-slip-modal data-slip-type="pdf"
                                       class="inline-block bg-safari-600 hover:bg-safari-500 text-white font-semibold px-3 py-1.5 rounded-lg">
                                        📄 View PDF slip
                                    </a>
                                <?php endif; ?>
                                <p class="mt-2 break-all"><?= e($p['evidence_path']) ?> (uploaded <?= e(format_date($p['evidence_uploaded_at'])) ?>)</p>
                                <?php if ($p['evidence_notes']): ?>
                                    <p class="mt-1 italic">"<?= e($p['evidence_notes']) ?>"</p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <p class="mt-3 text-xs text-amber-600">No slip file uploaded yet.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>