<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 5 - Review &amp; Confirm</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 Tent &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">2 Safari &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">3 Meals &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">4 Guests &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">5 Review</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">6 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">7 Done</span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mb-6">
        <div class="bg-safari-700 text-white px-6 py-4">
            <h2 class="font-bold">Price Breakdown</h2>
            <p class="text-xs text-safari-100">Booking <?= e($booking['booking_reference']) ?> -
                <?= e($breakdown['tent']['tent_number']) ?> - <?= e($breakdown['tent']['tent_type_name']) ?>,
                <?= (int) $booking['number_of_guests'] ?> guest(s), <?= $breakdown['nights'] ?> night(s)</p>
        </div>

        <div class="p-6 text-sm">
            <table class="w-full">
                <tbody class="divide-y divide-stone-100">
                <tr>
                    <td class="py-3 font-semibold text-stone-700">Accommodation</td>
                    <td class="py-3 text-right"><?= lkr($breakdown['accommodation']) ?></td>
                </tr>
                <?php foreach ($breakdown['safaris'] as $s): ?>
                    <tr>
                        <td class="py-2 pl-6 text-stone-600">🐆 <?= e($s['package']) ?> (<?= e(format_date($s['date'])) ?>, <?= e($s['slot']) ?>, <?= $s['guests'] ?> guests)</td>
                        <td class="py-2 text-right"><?= lkr($s['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($breakdown['safari_total'] > 0): ?>
                    <tr>
                        <td class="py-2 pl-6 font-semibold">Safaris subtotal</td>
                        <td class="py-2 text-right font-semibold"><?= lkr($breakdown['safari_total']) ?></td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($breakdown['meals'] as $m): ?>
                    <tr>
                        <td class="py-2 pl-6 text-stone-600">🍛 <?= e($m['plan']) ?><?= $m['date'] ? ' (' . e(format_date($m['date'])) . ')' : '' ?> - <?= $m['guests'] ?> guests</td>
                        <td class="py-2 text-right"><?= lkr($m['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($breakdown['meal_total'] > 0): ?>
                    <tr>
                        <td class="py-2 pl-6 font-semibold">Meals subtotal</td>
                        <td class="py-2 text-right font-semibold"><?= lkr($breakdown['meal_total']) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="py-3 font-bold">Subtotal</td>
                    <td class="py-3 text-right font-bold"><?= lkr($breakdown['subtotal']) ?></td>
                </tr>
                <?php if ($breakdown['discount'] > 0): ?>
                    <tr class="text-emerald-700">
                        <td class="py-2">Promo discount (<?= e($breakdown['promo']['code']) ?>)</td>
                        <td class="py-2 text-right">-<?= lkr($breakdown['discount']) ?></td>
                    </tr>
                <?php endif; ?>
                <tr class="bg-safari-50">
                    <td class="py-3 font-bold text-safari-800 text-base">Total</td>
                    <td class="py-3 text-right font-bold text-safari-800 text-base"><?= lkr($breakdown['total']) ?></td>
                </tr>
                <tr>
                    <td class="py-2 text-stone-600">Deposit payable now (<?= (float) settings('deposit_percentage', 30) ?>%)</td>
                    <td class="py-2 text-right font-semibold"><?= lkr($breakdown['deposit']) ?></td>
                </tr>
                <tr>
                    <td class="py-2 text-stone-600">Balance payable at camp</td>
                    <td class="py-2 text-right font-semibold"><?= lkr($breakdown['balance']) ?></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <form method="post" action="<?= url('/booking/step5') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 mb-6">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="apply_promo">
        <h2 class="font-bold text-safari-800 mb-2">Promo code</h2>
        <p class="text-xs text-stone-500 mb-3">Try <strong>WILD10</strong> for 10% off (min. 2 nights).</p>
        <div class="flex gap-3 max-w-md">
            <input type="text" name="promo_code" value="<?= e($booking['promo_code'] ?? '') ?>"
                   placeholder="e.g. WILD10"
                   class="flex-1 border border-stone-300 rounded-lg px-3 py-2 uppercase">
            <button type="submit" class="bg-stone-200 hover:bg-stone-300 font-semibold px-4 py-2 rounded-lg">Apply</button>
        </div>
    </form>

    <div class="flex items-center justify-between">
        <a href="<?= url('/booking/step4') ?>" class="text-safari-600 font-semibold hover:underline py-3">&larr; Back to Guests</a>
        <form method="post" action="<?= url('/booking/step5') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="confirm">
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
                Confirm &amp; Continue to Payment &rarr;
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>