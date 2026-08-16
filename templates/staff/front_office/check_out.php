<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/front_office') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>

    <div class="bg-white rounded-xl shadow border border-stone-200 mt-4 overflow-hidden">
        <div class="bg-amber-600 text-white px-6 py-4">
            <h1 class="font-bold text-xl">Check Out - <?= e($booking['booking_reference']) ?></h1>
        </div>
        <div class="p-6 text-sm space-y-2">
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Guest</span><span class="font-semibold"><?= e($booking['full_name']) ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Tent</span><span class="font-semibold"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Stay</span><span><?= e(format_date($booking['check_in'])) ?> to <?= e(format_date($booking['check_out'])) ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Booking total</span><span class="font-semibold"><?= lkr($booking['total_amount']) ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Deposit paid</span><span class="text-emerald-700">-<?= lkr($booking['deposit_amount']) ?></span></div>
            <div class="flex justify-between pb-2"><span class="text-stone-500 font-semibold">Balance outstanding</span><span class="font-bold text-safari-700 text-lg"><?= lkr($booking['balance_amount']) ?></span></div>
            <?php if ((float) $taxRate > 0): ?>
                <div class="flex justify-between"><span class="text-stone-500">Invoice tax (<?= e((string) $taxRate) ?>%)</span><span><?= lkr(round((float) $booking['total_amount'] * $taxRate / 100, 2)) ?></span></div>
            <?php endif; ?>
        </div>

        <?php if ($booking['status'] === 'checked_in'): ?>
            <div class="px-6 pb-6">
                <form method="post" action="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold py-3 rounded-lg">
                        Confirm Check Out &amp; Generate Invoice
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="px-6 pb-6 border-t border-stone-100 pt-6">
                <?php if ($invoice): ?>
                    <div class="mb-4 text-sm">
                        <p class="font-semibold text-safari-800">Invoice <?= e($invoice['invoice_number']) ?> generated on <?= e(format_date($invoice['invoice_date'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ((float) $booking['balance_amount'] > 0): ?>
                    <h2 class="font-bold text-safari-800 mb-3">Record balance payment</h2>
                    <form method="post" action="<?= url('/staff/front_office/payment/' . (int) $booking['id']) ?>" class="flex gap-3">
                        <?= csrf_field() ?>
                        <select name="payment_method" class="border border-stone-300 rounded-lg px-3 py-2">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                        </select>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-6 py-2 rounded-lg">
                            Receive <?= lkr($booking['balance_amount']) ?>
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-sm text-emerald-700 font-semibold">All payments received - booking complete.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>