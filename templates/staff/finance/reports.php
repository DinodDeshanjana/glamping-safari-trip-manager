<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="<?= url('/staff/finance') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Finance Dashboard</a>
            <h1 class="text-2xl font-bold text-safari-800 mt-2">Revenue Reports</h1>
            <p class="text-sm text-stone-500 mt-1">Verified revenue between <?= e(format_date($from)) ?> and <?= e(format_date($to)) ?></p>
        </div>
        <button type="button" onclick="window.print()"
                class="bg-white border border-stone-300 hover:border-safari-500 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">
            🖨 Print report
        </button>
    </div>

    <form method="get" action="<?= url('/staff/finance/reports') ?>"
          class="bg-white rounded-xl shadow border border-stone-200 p-5 mb-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="rfrom">From</label>
            <input type="date" id="rfrom" name="from" value="<?= e($from) ?>"
                   class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-stone-500 mb-1" for="rto">To</label>
            <input type="date" id="rto" name="to" value="<?= e($to) ?>"
                   class="w-full text-sm border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-300 focus:border-safari-500 outline-none">
        </div>
        <div>
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">Apply range</button>
        </div>
    </form>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Total verified revenue</p>
            <p class="text-2xl font-bold text-safari-700 mt-2"><?= lkr($summary['total']) ?></p>
            <p class="text-xs text-stone-400 mt-2"><?= (int) $summary['payment_count'] ?> verified payment(s), refunds excluded</p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Deposits</p>
            <p class="text-2xl font-bold text-safari-700 mt-2"><?= lkr($summary['deposits']) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Balances</p>
            <p class="text-2xl font-bold text-safari-700 mt-2"><?= lkr($summary['balances']) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <p class="text-xs font-semibold text-stone-500 uppercase tracking-wide">Refunds issued</p>
            <p class="text-2xl font-bold text-red-600 mt-2">-<?= lkr($summary['refunds']) ?></p>
            <p class="text-xs text-stone-400 mt-2">Net revenue: <?= lkr(max(0, $summary['total'] - $summary['refunds'])) ?></p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Verified Payments by Month</div>
            <?php if ($monthly === []): ?>
                <p class="p-8 text-center text-stone-500">No verified payments in this range.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-5 py-3">Month</th>
                        <th class="px-5 py-3">Payments</th>
                        <th class="px-5 py-3 text-right">Amount</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($monthly as $m): ?>
                        <tr>
                            <td class="px-5 py-3 font-semibold"><?= e($m['month']) ?></td>
                            <td class="px-5 py-3"><?= (int) $m['payment_count'] ?></td>
                            <td class="px-5 py-3 text-right font-semibold"><?= lkr($m['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">
                Outstanding Balances <span class="font-normal text-safari-100">(<?= lkr($outstandingTotal) ?>)</span>
            </div>
            <?php if ($outstanding === []): ?>
                <p class="p-8 text-center text-stone-500">No outstanding balances. 🎉</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-5 py-3">Booking</th>
                        <th class="px-5 py-3">Guest</th>
                        <th class="px-5 py-3">Tent</th>
                        <th class="px-5 py-3 text-right">Balance</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($outstanding as $b): ?>
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs"><?= e($b['booking_reference']) ?></td>
                            <td class="px-5 py-3"><?= e($b['full_name']) ?></td>
                            <td class="px-5 py-3"><?= e($b['tent_number']) ?></td>
                            <td class="px-5 py-3 text-right font-semibold text-red-600"><?= lkr($b['balance_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>