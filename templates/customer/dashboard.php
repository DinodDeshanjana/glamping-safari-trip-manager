<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">My Bookings</h1>
            <p class="text-sm text-stone-500">Welcome back, <?= e(auth_user()['full_name'] ?? '') ?></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="<?= url('/profile') ?>" class="bg-stone-200 hover:bg-stone-300 text-stone-800 font-semibold px-5 py-2.5 rounded-lg text-sm">
                My Profile
            </a>
            <a href="<?= url('/search') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
                + New Booking
            </a>
        </div>
    </div>

    <form method="get" action="<?= url('/dashboard') ?>" class="mb-4">
        <select name="filter" onchange="this.form.submit()"
                class="border border-stone-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-safari-500 outline-none">
            <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All bookings</option>
            <option value="upcoming" <?= $filter === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
            <option value="past" <?= $filter === 'past' ? 'selected' : '' ?>>Past</option>
            <option value="cancelled" <?= $filter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
    </form>

    <?php if ($bookings === []): ?>
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center">
            <div class="text-5xl mb-3">🛖</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">
                <?= $filter === 'all' ? 'No bookings yet' : 'No ' . e($filter) . ' bookings' ?>
            </h2>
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
                            <?php $status = $b['status']; ?>
                            <?php include __DIR__ . '/_status_badge.php'; ?>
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

            <?php if ($totalPages > 1): ?>
                <div class="flex items-center justify-between px-4 py-3 border-t border-stone-200 text-sm">
                    <span class="text-stone-500">Showing <?= count($bookings) ?> of <?= $total ?> booking(s)</span>
                    <div class="flex items-center gap-2">
                        <?php if ($page > 1): ?>
                            <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                               class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold">Previous</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="<?= url('/dashboard?page=' . $i . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                               class="px-3 py-1.5 rounded-lg font-semibold <?= $i === $page ? 'bg-safari-600 text-white' : 'bg-stone-100 hover:bg-stone-200 text-stone-700' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                               class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold">Next</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>