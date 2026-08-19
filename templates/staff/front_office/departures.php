<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Upcoming Departures</h1>
            <p class="text-sm text-stone-500">Expected check-outs for the next 14 days - standard check-out time 11:00 AM</p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <form method="get" action="<?= url('/staff/front_office/departures') ?>" class="flex items-end gap-3 mb-6 bg-white rounded-xl shadow border border-stone-200 p-4">
        <div class="flex-1 max-w-xs">
            <label for="date" class="block text-sm font-medium text-stone-600 mb-1">Filter by check-out date</label>
            <input type="date" id="date" name="date" value="<?= e($selectedDate) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-5 py-2 rounded-lg">Filter</button>
        <a href="<?= url('/staff/front_office/departures') ?>" class="text-sm text-stone-500 hover:text-stone-700 self-center">Clear</a>
    </form>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-amber-600 text-white px-5 py-3 font-bold">
            Departures (<?= count($bookings) ?>)
            <?php if ($selectedDate !== ''): ?>
                <span class="font-normal text-amber-100 text-sm">- <?= e(format_date($selectedDate)) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($bookings === []): ?>
            <p class="p-5 text-sm text-stone-500">No departures scheduled<?= $selectedDate !== '' ? ' for this date' : '' ?>.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-4 py-2">Booking</th>
                    <th class="px-4 py-2">Guest</th>
                    <th class="px-4 py-2">Tent</th>
                    <th class="px-4 py-2">Check-out</th>
                    <th class="px-4 py-2 text-right">Balance Due</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2 text-right">Action</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs"><?= e($b['booking_reference']) ?></td>
                        <td class="px-4 py-3">
                            <p class="font-semibold"><?= e($b['full_name']) ?></p>
                            <p class="text-xs text-stone-500"><?= e($b['phone']) ?></p>
                        </td>
                        <td class="px-4 py-3"><?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?></td>
                        <td class="px-4 py-3"><?= e(format_date($b['check_out'])) ?></td>
                        <td class="px-4 py-3 text-right font-semibold">
                            <?php if ((float) $b['balance_amount'] > 0): ?>
                                <span class="text-red-600"><?= lkr($b['balance_amount']) ?></span>
                            <?php else: ?>
                                <span class="text-stone-400">Paid</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($b['status'] === 'checked_in'): ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-emerald-100 text-emerald-800">In-house</span>
                            <?php else: ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-stone-100 text-stone-600">Confirmed</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                               class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                            &middot;
                            <?php if ($b['status'] === 'checked_in'): ?>
                                <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                   class="bg-amber-500 hover:bg-amber-400 text-safari-900 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    Check Out
                                </a>
                            <?php else: ?>
                                <span class="text-xs text-stone-400">Not checked in</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
