<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Upcoming Arrivals</h1>
            <p class="text-sm text-stone-500">Expected check-ins for the next 14 days</p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <form method="get" action="<?= url('/staff/front_office/arrivals') ?>" class="flex items-end gap-3 mb-6 bg-white rounded-xl shadow border border-stone-200 p-4">
        <div class="flex-1 max-w-xs">
            <label for="date" class="block text-sm font-medium text-stone-600 mb-1">Filter by check-in date</label>
            <input type="date" id="date" name="date" value="<?= e($selectedDate) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-5 py-2 rounded-lg">Filter</button>
        <a href="<?= url('/staff/front_office/arrivals') ?>" class="text-sm text-stone-500 hover:text-stone-700 self-center">Clear</a>
    </form>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-emerald-600 text-white px-5 py-3 font-bold">
            Arrivals (<?= count($bookings) ?>)
            <?php if ($selectedDate !== ''): ?>
                <span class="font-normal text-emerald-100 text-sm">- <?= e(format_date($selectedDate)) ?></span>
            <?php endif; ?>
        </div>
        <?php if ($bookings === []): ?>
            <p class="p-5 text-sm text-stone-500">No arrivals scheduled<?= $selectedDate !== '' ? ' for this date' : '' ?>.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-4 py-2">Booking</th>
                    <th class="px-4 py-2">Guest</th>
                    <th class="px-4 py-2">Tent</th>
                    <th class="px-4 py-2">Guests</th>
                    <th class="px-4 py-2">Check-in</th>
                    <th class="px-4 py-2">Payment</th>
                    <th class="px-4 py-2 text-right">Balance</th>
                    <th class="px-4 py-2">Special Requests</th>
                    <th class="px-4 py-2">Actions</th>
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
                        <td class="px-4 py-3"><?= (int) $b['number_of_guests'] ?></td>
                        <td class="px-4 py-3"><?= e(format_date($b['check_in'])) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($b['status'] === 'payment_verified'): ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-emerald-100 text-emerald-800">Paid</span>
                            <?php else: ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-amber-100 text-amber-800">Confirmed</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold"><?= lkr($b['balance_amount']) ?></td>
                        <td class="px-4 py-3 text-xs text-stone-500"><?= e($b['special_requests']) ?></td>
                        <td class="px-4 py-3">
                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                               class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                            <?php if ($b['status'] === 'confirmed'): ?>
                                &middot; <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>"
                                           class="text-emerald-600 font-semibold text-xs hover:underline">Check In</a>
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
