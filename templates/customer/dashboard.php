<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">My Bookings</h1>
            <p class="text-sm text-stone-500">Welcome back, <?= e(auth_user()['full_name'] ?? '') ?></p>
        </div>
        <a href="<?= url('/search') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + New Booking
        </a>
    </div>

    <?php if ($bookings === []): ?>
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center">
            <div class="text-5xl mb-3">🛖</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">No bookings yet</h2>
            <p class="text-stone-500 mb-6">Search for available tents and start your adventure.</p>
            <a href="<?= url('/search') ?>" class="inline-block bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">
                Search Tents
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">Tent</th>
                    <th class="px-4 py-3">Dates</th>
                    <th class="px-4 py-3">Guests</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-safari-700"><?= e($b['booking_reference']) ?></td>
                        <td class="px-4 py-3">
                            <?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?>
                        </td>
                        <td class="px-4 py-3"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></td>
                        <td class="px-4 py-3"><?= (int) $b['number_of_guests'] ?></td>
                        <td class="px-4 py-3 text-right"><?= lkr($b['total_amount']) ?></td>
                        <td class="px-4 py-3">
                            <?php
                            $colors = [
                                'pre_booking' => 'bg-stone-100 text-stone-700',
                                'payment_pending' => 'bg-amber-100 text-amber-800',
                                'payment_slip_uploaded' => 'bg-sky-100 text-sky-800',
                                'payment_verified' => 'bg-teal-100 text-teal-800',
                                'confirmed' => 'bg-emerald-100 text-emerald-800',
                                'checked_in' => 'bg-emerald-100 text-emerald-800',
                                'checked_out' => 'bg-stone-100 text-stone-600',
                                'completed' => 'bg-stone-100 text-stone-600',
                                'cancelled' => 'bg-red-100 text-red-700',
                            ];
                            ?>
                            <span class="px-2 py-1 rounded text-xs font-semibold <?= $colors[$b['status']] ?? 'bg-stone-100' ?>">
                                <?= e(str_replace('_', ' ', $b['status'])) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="text-safari-600 hover:underline font-semibold">View</a>
                            <?php if (in_array($b['status'], ['pre_booking', 'payment_pending', 'payment_slip_uploaded'], true)): ?>
                                <form method="post" action="<?= url('/booking/' . (int) $b['id'] . '/cancel') ?>" class="inline"
                                      onsubmit="return confirm('Cancel booking <?= e($b['booking_reference']) ?>?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:underline font-semibold ml-2">Cancel</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>