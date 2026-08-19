<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Search Bookings</h1>
            <p class="text-sm text-stone-500">Find a booking by reference, guest name, email or phone</p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <form method="get" action="<?= url('/staff/front_office/search') ?>" class="flex items-end gap-3 mb-6 bg-white rounded-xl shadow border border-stone-200 p-4">
        <div class="flex-1">
            <label for="q" class="block text-sm font-medium text-stone-600 mb-1">Search</label>
            <input type="text" id="q" name="q" value="<?= e($query) ?>" placeholder="Booking reference, name, email or phone..."
                   class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-6 py-2 rounded-lg">Search</button>
    </form>

    <?php if ($query !== ''): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">
                Results for "<?= e($query) ?>" (<?= count($results) ?>)
            </div>
            <?php if ($results === []): ?>
                <p class="p-5 text-sm text-stone-500">No bookings match your search.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Booking</th>
                        <th class="px-4 py-2">Guest</th>
                        <th class="px-4 py-2">Contact</th>
                        <th class="px-4 py-2">Tent</th>
                        <th class="px-4 py-2">Stay</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2 text-right">Balance</th>
                        <th class="px-4 py-2 text-right">Action</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($results as $b): ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs"><?= e($b['booking_reference']) ?></td>
                            <td class="px-4 py-3 font-semibold"><?= e($b['full_name']) ?></td>
                            <td class="px-4 py-3 text-xs text-stone-500"><?= e($b['email']) ?><br><?= e($b['phone']) ?></td>
                            <td class="px-4 py-3"><?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?></td>
                            <td class="px-4 py-3 text-xs"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-stone-100 text-stone-600">
                                    <?= e(str_replace('_', ' ', $b['status'])) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold"><?= lkr($b['balance_amount']) ?></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                   class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                                &middot;
                                <?php if (in_array($b['status'], ['confirmed', 'payment_verified'], true)): ?>
                                    <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>"
                                       class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Check In
                                    </a>
                                <?php elseif ($b['status'] === 'checked_in'): ?>
                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                       class="bg-amber-500 hover:bg-amber-400 text-safari-900 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Check Out
                                    </a>
                                <?php elseif ($b['status'] === 'checked_out'): ?>
                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                       class="text-safari-600 text-xs font-semibold hover:underline">
                                        View / Invoice
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
