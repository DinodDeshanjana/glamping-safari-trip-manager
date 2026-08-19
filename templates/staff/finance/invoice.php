<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/finance/booking/' . (int) $booking['id']) ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to booking details</a>

    <div class="bg-white rounded-xl shadow border border-stone-200 mt-4 overflow-hidden print-area">
        <div class="px-8 py-6 border-b border-stone-200 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-safari-800">Sri Lanka Yala Safari</h1>
                <p class="text-xs text-stone-500">Yala National Park, Tissamaharama, Sri Lanka<br>+94 71 234 5678</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-bold text-stone-700">INVOICE</p>
                <p class="font-mono text-sm text-safari-700 font-semibold"><?= e($invoice['invoice_number']) ?></p>
                <p class="text-xs text-stone-500"><?= e(format_date($invoice['invoice_date'])) ?></p>
            </div>
        </div>

        <div class="px-8 py-6 text-sm">
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-xs text-stone-500 uppercase tracking-wide mb-1">Billed to</p>
                    <p class="font-semibold"><?= e($booking['full_name']) ?></p>
                    <p><?= e($booking['email']) ?></p>
                    <p><?= e($booking['phone'] ?? '') ?></p>
                </div>
                <div>
                    <p class="text-xs text-stone-500 uppercase tracking-wide mb-1">Booking</p>
                    <p class="font-mono font-semibold"><?= e($booking['booking_reference']) ?></p>
                    <p><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></p>
                    <p><?= e(format_date($booking['check_in'])) ?> to <?= e(format_date($booking['check_out'])) ?></p>
                    <p><?= (int) $booking['number_of_guests'] ?> guest(s)</p>
                </div>
            </div>

            <table class="w-full text-sm mb-6">
                <thead>
                <tr class="bg-stone-100 text-left">
                    <th class="px-3 py-2 rounded-l">Description</th>
                    <th class="px-3 py-2 text-right rounded-r">Amount</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <tr>
                    <td class="px-3 py-2">Accommodation - <?= e($booking['tent_type_name']) ?> (<?= nights_between($booking['check_in'], $booking['check_out']) ?> nights)</td>
                    <td class="px-3 py-2 text-right"><?= lkr($booking['total_amount']) ?></td>
                </tr>
                <?php if ((float) $booking['discount_amount'] > 0): ?>
                    <tr class="text-emerald-700">
                        <td class="px-3 py-2">Promo discount (<?= e($booking['promo_code']) ?>)</td>
                        <td class="px-3 py-2 text-right">-<?= lkr($booking['discount_amount']) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td class="px-3 py-2">Deposit paid</td>
                    <td class="px-3 py-2 text-right text-emerald-700">-<?= lkr($booking['deposit_amount']) ?></td>
                </tr>
                </tbody>
                <tfoot class="border-t-2 border-stone-200">
                <tr>
                    <td class="px-3 py-2 font-semibold">Subtotal</td>
                    <td class="px-3 py-2 text-right font-semibold"><?= lkr($booking['total_amount']) ?></td>
                </tr>
                <?php if ((float) $invoice['tax_amount'] > 0): ?>
                    <tr>
                        <td class="px-3 py-2">Tax</td>
                        <td class="px-3 py-2 text-right"><?= lkr($invoice['tax_amount']) ?></td>
                    </tr>
                <?php endif; ?>
                <tr class="bg-safari-50">
                    <td class="px-3 py-2 font-bold text-safari-800">Balance due</td>
                    <td class="px-3 py-2 text-right font-bold text-safari-800"><?= lkr($booking['balance_amount']) ?></td>
                </tr>
                </tfoot>
            </table>

            <p class="text-xs text-stone-400 italic">
                Payment by cash or card at the front office. Thank you for choosing Sri Lanka Yala Safari.
            </p>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button onclick="window.print()" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">
            Print Invoice
        </button>
        <a href="<?= url('/staff/finance/booking/' . (int) $booking['id']) ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">
            Back to Booking
        </a>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>