<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">All Bookings</h1>
        <form method="get" action="<?= url('/admin/bookings') ?>" class="flex gap-2">
            <select name="status" onchange="this.form.submit()" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
                <option value="">All statuses</option>
                <?php foreach (['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified', 'confirmed', 'checked_in', 'checked_out', 'completed', 'cancelled'] as $s): ?>
                    <option value="<?= e($s) ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option>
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
                            <form method="post" action="<?= url('/admin/bookings/cancel') ?>" class="inline"
                                  onsubmit="return confirm('Cancel booking <?= e($b['booking_reference']) ?>?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                <button type="submit" class="text-red-600 hover:underline font-semibold text-xs ml-2">Cancel</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>