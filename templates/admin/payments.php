<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-2">Payment Override</h1>
    <p class="text-sm text-stone-500 mb-8">
        The admin may verify a payment when it has been pending for more than 24 hours
        or when no Finance Officer is available.
    </p>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Pending Payments</div>
        <?php if ($payments === []): ?>
            <p class="p-8 text-center text-stone-500">No pending payments.</p>
        <?php else: ?>
            <div class="divide-y divide-stone-100">
                <?php foreach ($payments as $p): ?>
                    <div class="p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="text-sm">
                                <p class="font-bold text-safari-800">
                                    <?= lkr($p['amount']) ?> - Booking <span class="font-mono"><?= e($p['booking_reference']) ?></span>
                                </p>
                                <p class="text-xs text-stone-500 mt-1">
                                    <?= e($p['full_name']) ?> &middot; <?= e($p['payment_method']) ?> &middot;
                                    paid <?= e(format_date($p['payment_date'])) ?>
                                </p>
                                <p class="text-xs mt-2">
                                    <?php if ($p['stale']): ?>
                                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded font-semibold">
                                            ⚠ Pending <?= $p['age_hours'] ?> hours - override allowed
                                        </span>
                                    <?php else: ?>
                                        <span class="bg-stone-100 px-2 py-0.5 rounded">Pending <?= $p['age_hours'] ?> hour(s)</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <?php if ($p['stale']): ?>
                                <form method="post" action="<?= url('/admin/payments/verify/' . (int) $p['id']) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                                        ✓ Override &amp; Verify
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>