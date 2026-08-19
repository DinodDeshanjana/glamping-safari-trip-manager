<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-safari-800">Finance Dashboard</h1>
        <a href="<?= url('/staff/finance/reports') ?>" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-5 py-2.5 rounded-lg">
            Revenue Reports
        </a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Pending Payment Verifications</div>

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
                                    via <?= e($p['payment_method']) ?> &middot; paid <?= e(format_date($p['payment_date'])) ?>
                                </p>
                                <p class="text-xs text-stone-500">Booking status: <?= e(str_replace('_', ' ', $p['booking_status'])) ?></p>
                            </div>
                            <div class="flex gap-2">
                                <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                        ✓ Verify
                                    </button>
                                </form>
                                <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>" onsubmit="return confirm('Reject this payment? The customer can upload a new slip.');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                        ✗ Reject
                                    </button>
                                </form>
                            </div>
                        </div>

                        <?php if ($p['evidence_path']): ?>
                            <div class="mt-3 bg-stone-50 border border-stone-200 rounded-lg p-3 text-xs text-stone-600">
                                <p class="font-semibold mb-2">Payment evidence</p>
                                <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 bg-safari-600 hover:bg-safari-500 text-white font-semibold px-3 py-1.5 rounded-lg">
                                    📎 View slip
                                </a>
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