<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/finance') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Finance Dashboard</a>

    <h1 class="text-2xl font-bold text-safari-800 mt-4 mb-8">Revenue Reports</h1>

    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-sm text-stone-500">Active bookings revenue (confirmed &amp; in-house)</p>
            <p class="text-2xl font-bold text-safari-700 mt-1"><?= lkr($revenue['active_revenue'] ?? 0) ?></p>
            <p class="text-xs text-stone-400 mt-1"><?= (int) ($revenue['active_booking_count'] ?? 0) ?> active booking(s)</p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-sm text-stone-500">Deposits collected (active)</p>
            <p class="text-2xl font-bold text-safari-700 mt-1"><?= lkr($revenue['collected_deposits'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-sm text-stone-500">Total verified payments (all time)</p>
            <p class="text-2xl font-bold text-safari-700 mt-1"><?= lkr($verifiedTotal) ?></p>
            <p class="text-xs text-stone-400 mt-1"><?= count($pendingPayments) ?> pending verification</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Verified Payments by Month</div>
        <?php if ($monthly === []): ?>
            <p class="p-8 text-center text-stone-500">No verified payments yet.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-5 py-3">Month</th>
                    <th class="px-5 py-3">Payments</th>
                    <th class="px-5 py-3 text-right">Amount</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($monthly as $m): ?>
                    <tr>
                        <td class="px-5 py-3 font-semibold"><?= e($m['month']) ?></td>
                        <td class="px-5 py-3"><?= (int) $m['payment_count'] ?></td>
                        <td class="px-5 py-3 text-right font-semibold"><?= lkr($m['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>