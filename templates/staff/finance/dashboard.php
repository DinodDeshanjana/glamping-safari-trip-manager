<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$slipIsImage = function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Finance Dashboard</h1>
            <p class="text-sm text-stone-500 mt-1">Payments, verifications and revenue at a glance</p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="<?= url('/staff/finance/pending') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-semibold px-4 py-2 rounded-lg text-sm">
                Payment Verifications
            </a>
            <a href="<?= url('/staff/finance/payments') ?>" class="bg-white border border-stone-300 hover:border-safari-500 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">
                Payment History
            </a>
            <a href="<?= url('/staff/finance/reports') ?>" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                Revenue Reports
            </a>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Pending verifications</p>
            <p class="text-3xl font-bold text-amber-600 mt-2"><?= (int) $pendingCount ?></p>
            <a href="<?= url('/staff/finance/pending') ?>" class="text-xs text-safari-600 hover:underline mt-2 inline-block">Review now &rarr;</a>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Verified today</p>
            <p class="text-3xl font-bold text-safari-700 mt-2"><?= lkr($verifiedToday) ?></p>
            <p class="text-xs text-stone-400 mt-2">Deposits &amp; balances collected today</p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Revenue this month</p>
            <p class="text-3xl font-bold text-safari-700 mt-2"><?= lkr($revenueThisMonth) ?></p>
            <p class="text-xs text-stone-400 mt-2">Verified, refunds excluded</p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Outstanding balances</p>
            <p class="text-3xl font-bold text-red-600 mt-2"><?= lkr($outstandingTotal) ?></p>
            <a href="<?= url('/staff/finance/reports') ?>" class="text-xs text-safari-600 hover:underline mt-2 inline-block">View list &rarr;</a>
        </div>
    </div>

<<<<<<< HEAD
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-stone-100">
                <h2 class="font-bold text-safari-800">Recent Pending Verifications</h2>
                <a href="<?= url('/staff/finance/pending') ?>" class="text-xs text-safari-600 hover:underline">View all</a>
=======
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
>>>>>>> frontofficer
            </div>
            <?php if ($pendingPayments === []): ?>
                <p class="p-8 text-center text-stone-500">No payments waiting for verification. 🎉</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Booking</th>
                        <th class="px-4 py-2">Guest</th>
                        <th class="px-4 py-2 text-right">Amount</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($pendingPayments as $p): ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs"><?= e($p['booking_reference']) ?></td>
                            <td class="px-4 py-3"><?= e($p['full_name']) ?></td>
                            <td class="px-4 py-3 text-right font-semibold"><?= lkr($p['amount']) ?></td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1.5">
                                    <a href="<?= url('/staff/finance/booking/' . (int) $p['booking_id']) ?>"
                                       class="text-xs bg-safari-600 hover:bg-safari-500 text-white font-semibold px-2 py-1 rounded">Booking</a>
                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                       data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                       class="text-xs bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold px-2 py-1 rounded">Slip</a>
                                    <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-xs bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-2 py-1 rounded">Verify</button>
                                    </form>
                                    <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>"
                                          onsubmit="return confirm('Reject this payment? The customer can upload a new slip.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-xs bg-red-600 hover:bg-red-500 text-white font-semibold px-2 py-1 rounded">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-stone-100">
                <h2 class="font-bold text-safari-800">Recent Verified Payments</h2>
                <a href="<?= url('/staff/finance/payments') ?>" class="text-xs text-safari-600 hover:underline">View all</a>
            </div>
            <?php if ($recentVerified === []): ?>
                <p class="p-8 text-center text-stone-500">No verified payments yet.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Booking</th>
                        <th class="px-4 py-2">Type</th>
                        <th class="px-4 py-2">Method</th>
                        <th class="px-4 py-2 text-right">Amount</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Action</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($recentVerified as $p): ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs"><?= e($p['booking_reference']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e($p['payment_type']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e(str_replace('_', ' ', $p['payment_method'])) ?></td>
                            <td class="px-4 py-3 text-right font-semibold <?= $p['payment_type'] === 'refund' ? 'text-red-600' : '' ?>"><?= lkr($p['amount']) ?></td>
                            <td class="px-4 py-3"><?= e(format_date($p['payment_date'])) ?></td>
                            <td class="px-4 py-3">
                                <a href="<?= url('/staff/finance/booking/' . (int) $p['booking_id']) ?>"
                                   class="text-xs bg-safari-600 hover:bg-safari-500 text-white font-semibold px-2 py-1 rounded">Booking</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>