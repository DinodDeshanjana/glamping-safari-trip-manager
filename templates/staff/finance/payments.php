<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$statusBadges = [
    'pending' => 'bg-amber-100 text-amber-800',
    'verified' => 'bg-emerald-100 text-emerald-800',
    'rejected' => 'bg-red-100 text-red-700',
];
$slipIsImage = function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <a href="<?= url('/staff/finance') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Finance Dashboard</a>
            <h1 class="text-2xl font-bold text-safari-800 mt-2">Payment History</h1>
            <p class="text-sm text-stone-500 mt-1">All payments, filterable by status, type, method and date.</p>
        </div>
        <div class="flex gap-2">
            <a href="<?= url('/staff/finance/pending') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-semibold px-4 py-2 rounded-lg text-sm">Payment Verifications</a>
            <a href="<?= url('/staff/finance/reports') ?>" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">Revenue Reports</a>
        </div>
    </div>

    <form method="get" action="<?= url('/staff/finance/payments') ?>"
          class="bg-white rounded-xl shadow border border-stone-200 p-5 mb-6 grid sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="fq">Search</label>
            <input type="text" id="fq" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Booking ref or guest name"
                   class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="ffrom">From</label>
            <input type="date" id="ffrom" name="from" value="<?= e($filters['from'] ?? '') ?>"
                   class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="fto">To</label>
            <input type="date" id="fto" name="to" value="<?= e($filters['to'] ?? '') ?>"
                   class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="fstatus">Status</label>
            <select id="fstatus" name="status" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                <option value="">All</option>
                <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="verified" <?= ($filters['status'] ?? '') === 'verified' ? 'selected' : '' ?>>Verified</option>
                <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="ftype">Type</label>
            <select id="ftype" name="type" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                <option value="">All</option>
                <option value="deposit" <?= ($filters['type'] ?? '') === 'deposit' ? 'selected' : '' ?>>Deposit</option>
                <option value="balance" <?= ($filters['type'] ?? '') === 'balance' ? 'selected' : '' ?>>Balance</option>
                <option value="refund" <?= ($filters['type'] ?? '') === 'refund' ? 'selected' : '' ?>>Refund</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="fmethod">Method</label>
            <select id="fmethod" name="method" class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
                <option value="">All</option>
                <option value="bank_transfer" <?= ($filters['method'] ?? '') === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                <option value="cash" <?= ($filters['method'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                <option value="card" <?= ($filters['method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
            </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-6 flex gap-2">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">Apply filters</button>
            <a href="<?= url('/staff/finance/payments') ?>" class="bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold px-5 py-2 rounded-lg">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Payments (<?= count($payments) ?>)</div>

        <?php if ($payments === []): ?>
            <p class="p-8 text-center text-stone-500">No payments match your filters.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3">Booking</th>
                        <th class="px-4 py-3">Guest</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Slip</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">
                                <a href="<?= url('/staff/finance/booking/' . (int) $p['booking_id']) ?>" class="text-safari-600 hover:underline"><?= e($p['booking_reference']) ?></a>
                            </td>
                            <td class="px-4 py-3"><?= e($p['full_name']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e($p['payment_type']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e(str_replace('_', ' ', $p['payment_method'])) ?></td>
                            <td class="px-4 py-3 text-right font-semibold <?= $p['payment_type'] === 'refund' ? 'text-red-600' : '' ?>"><?= lkr($p['amount']) ?></td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-bold px-2 py-1 rounded-full <?= $statusBadges[$p['status']] ?? 'bg-stone-100 text-stone-600' ?>">
                                    <?= e($p['status']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3"><?= e(format_date($p['payment_date'])) ?></td>
                            <td class="px-4 py-3">
                                <?php if ($p['evidence_path']): ?>
                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                       data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                       class="text-xs bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold px-2 py-1 rounded">📎 View</a>
                                <?php else: ?>
                                    <span class="text-xs text-stone-400">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>