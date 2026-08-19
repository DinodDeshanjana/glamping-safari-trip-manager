<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Front Office Reports</h1>
            <p class="text-sm text-stone-500">Daily summary for <?= e(format_date($today)) ?></p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Today's Arrivals</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1"><?= (int) $arrivals ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Today's Departures</p>
            <p class="text-3xl font-bold text-amber-600 mt-1"><?= (int) $departures ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">In-House Guests</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= (int) $inHouse ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Occupancy Rate</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= e(number_format((float) $occupancyRate, 1)) ?>%</p>
            <p class="text-xs text-stone-500 mt-1"><?= (int) $occupiedTents ?> of <?= (int) $totalTents ?> tents occupied</p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Deposits Collected</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= lkr($depositsCollected) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Balance Collected</p>
            <p class="text-3xl font-bold text-safari-700 mt-1"><?= lkr($balanceCollected) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Walk-in Revenue</p>
            <p class="text-3xl font-bold text-emerald-600 mt-1"><?= lkr($walkinRevenue) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Total Collected Today</p>
            <p class="text-3xl font-bold text-safari-800 mt-1"><?= lkr($depositsCollected + $balanceCollected) ?></p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Today's Verified Payments</div>
            <?php if ($todayPayments === []): ?>
                <p class="p-5 text-sm text-stone-500">No payments collected today.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Booking</th>
                        <th class="px-4 py-2">Guest</th>
                        <th class="px-4 py-2">Type</th>
                        <th class="px-4 py-2">Method</th>
                        <th class="px-4 py-2 text-right">Amount</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($todayPayments as $p): ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs"><?= e($p['booking_reference']) ?></td>
                            <td class="px-4 py-3"><?= e($p['full_name']) ?></td>
                            <td class="px-4 py-3"><?= e(ucfirst((string) $p['payment_type'])) ?></td>
                            <td class="px-4 py-3"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                            <td class="px-4 py-3 text-right font-semibold"><?= lkr($p['amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Monthly Verified Revenue</div>
            <?php if ($monthly === []): ?>
                <p class="p-5 text-sm text-stone-500">No verified payments recorded.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Month</th>
                        <th class="px-4 py-2">Payments</th>
                        <th class="px-4 py-2 text-right">Total</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($monthly as $m): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold"><?= e(date('F Y', strtotime((string) $m['month'] . '-01'))) ?></td>
                            <td class="px-4 py-3"><?= (int) $m['payment_count'] ?></td>
                            <td class="px-4 py-3 text-right font-semibold"><?= lkr($m['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
