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

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <a href="<?= url('/staff/front_office/arrivals') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-emerald-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Today's Arrivals</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1"><?= (int) $arrivalsCount ?></p>
            <p class="text-xs text-stone-500 mt-1">View upcoming arrivals &rarr;</p>
        </a>
        <a href="<?= url('/staff/front_office/departures') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-amber-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Today's Departures</p>
            <p class="text-3xl font-bold text-amber-600 mt-1"><?= (int) $departuresCount ?></p>
            <p class="text-xs text-stone-500 mt-1">View upcoming departures &rarr;</p>
        </a>
        <a href="<?= url('/staff/front_office/in-house') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">In-House Guests</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= (int) $inHouseCount ?></p>
            <p class="text-xs text-stone-500 mt-1">Currently checked in &rarr;</p>
        </a>
        <a href="<?= url('/staff/front_office/tent-status') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Tent Status</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= (int) $occupiedTents ?>/<?= (int) $totalTents ?></p>
            <p class="text-xs text-stone-500 mt-1">Occupied tents - live board &rarr;</p>
        </a>
        <a href="<?= url('/staff/front_office/safari-schedule') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Safari Schedule</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= e(format_date($today)) ?></p>
            <p class="text-xs text-stone-500 mt-1">Today's safari sessions &rarr;</p>
        </a>
        <a href="<?= url('/staff/front_office/search') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-300 hover:shadow-md transition">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Search Booking</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><span class="material-symbols-outlined align-middle">search</span></p>
            <p class="text-xs text-stone-500 mt-1">Find by ref, name, email or phone &rarr;</p>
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
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                   class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                                &middot;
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
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                   class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                                &middot;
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