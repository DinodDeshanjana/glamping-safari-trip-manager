<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Front Office Dashboard</h1>
            <p class="text-sm text-stone-500"><?= e(format_date(date('Y-m-d'))) ?> - today's arrivals and departures</p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Today's check-ins -->
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-emerald-600 text-white px-5 py-3 font-bold">Today's Check-ins</div>
            <?php if ($checkInsToday === []): ?>
                <p class="p-5 text-sm text-stone-500">No check-ins scheduled today.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Guest</th>
                        <th class="px-4 py-2">Tent</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2 text-right">Action</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($checkInsToday as $b): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold"><?= e($b['full_name']) ?></p>
                                <p class="text-xs text-stone-500"><?= e($b['booking_reference']) ?></p>
                            </td>
                            <td class="px-4 py-3"><?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?></td>
                            <td class="px-4 py-3"><?= e(str_replace('_', ' ', $b['status'])) ?></td>
                            <td class="px-4 py-3 text-right">
                                <?php if ($b['status'] === 'checked_in'): ?>
                                    <span class="text-xs text-stone-400">Already in</span>
                                <?php else: ?>
                                    <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>"
                                       class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Check In
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Today's check-outs -->
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-amber-600 text-white px-5 py-3 font-bold">Today's Check-outs</div>
            <?php if ($checkOutsToday === []): ?>
                <p class="p-5 text-sm text-stone-500">No check-outs scheduled today.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Guest</th>
                        <th class="px-4 py-2">Tent</th>
                        <th class="px-4 py-2">Balance</th>
                        <th class="px-4 py-2 text-right">Action</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($checkOutsToday as $b): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold"><?= e($b['full_name']) ?></p>
                                <p class="text-xs text-stone-500"><?= e($b['booking_reference']) ?></p>
                            </td>
                            <td class="px-4 py-3"><?= e($b['tent_number']) ?></td>
                            <td class="px-4 py-3"><?= lkr($b['balance_amount']) ?></td>
                            <td class="px-4 py-3 text-right">
                                <?php if ($b['status'] === 'checked_out'): ?>
                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                       class="text-safari-600 text-xs font-semibold hover:underline">View / Invoice</a>
                                <?php else: ?>
                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                       class="bg-amber-500 hover:bg-amber-400 text-safari-900 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Check Out
                                    </a>
                                <?php endif; ?>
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