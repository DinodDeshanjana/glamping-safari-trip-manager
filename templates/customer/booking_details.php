<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <a href="<?= url('/dashboard') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to my bookings</a>

    <div class="flex items-center justify-between mt-4 mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Booking <?= e($booking['booking_reference']) ?></h1>
        <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-emerald-100 text-emerald-800">
            <?= e(str_replace('_', ' ', $booking['status'])) ?>
        </span>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Stay Details</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between"><dt class="text-stone-500">Tent</dt><dd class="font-semibold"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Check-in</dt><dd><?= e(format_date($booking['check_in'])) ?></dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Check-out</dt><dd><?= e(format_date($booking['check_out'])) ?></dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Guests</dt><dd><?= (int) $booking['number_of_guests'] ?></dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Payment Summary</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between"><dt class="text-stone-500">Total</dt><dd class="font-semibold"><?= lkr($booking['total_amount']) ?></dd></div>
                <?php if ((float) $booking['discount_amount'] > 0): ?>
                    <div class="flex justify-between text-emerald-700"><dt>Discount (<?= e($booking['promo_code']) ?>)</dt><dd>-<?= lkr($booking['discount_amount']) ?></dd></div>
                <?php endif; ?>
                <div class="flex justify-between"><dt class="text-stone-500">Deposit (30%)</dt><dd><?= lkr($booking['deposit_amount']) ?></dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Balance</dt><dd class="font-semibold"><?= lkr($booking['balance_amount']) ?></dd></div>
            </dl>
        </div>

        <?php if ($safaris !== []): ?>
            <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
                <h2 class="font-bold text-safari-800 mb-4">Safaris</h2>
                <ul class="text-sm space-y-2">
                    <?php foreach ($safaris as $s): ?>
                        <li class="flex justify-between border-b border-stone-100 pb-2">
                            <div>
                                <p class="font-semibold"><?= e($s['package_name']) ?></p>
                                <p class="text-xs text-stone-500"><?= e(format_date($s['safari_date'])) ?> - <?= e($s['slot_name']) ?> slot</p>
                            </div>
                            <span class="text-xs px-2 py-1 self-center rounded bg-stone-100"><?= (int) $s['guest_count'] ?> guests</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($meals !== []): ?>
            <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
                <h2 class="font-bold text-safari-800 mb-4">Meal Plans</h2>
                <ul class="text-sm space-y-2">
                    <?php foreach ($meals as $m): ?>
                        <li class="flex justify-between border-b border-stone-100 pb-2">
                            <div>
                                <p class="font-semibold"><?= e($m['plan_name']) ?></p>
                                <p class="text-xs text-stone-500">
                                    <?= e($m['plan_type']) ?><?= $m['meal_date'] ? ' - ' . e(format_date($m['meal_date'])) : '' ?>
                                </p>
                            </div>
                            <span class="text-xs px-2 py-1 self-center rounded bg-stone-100"><?= (int) $m['guest_count'] ?> guests</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($guests !== []): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
            <h2 class="font-bold text-safari-800 mb-4">Guests</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <?php foreach ($guests as $g): ?>
                    <div class="border border-stone-200 rounded-lg p-4 text-sm">
                        <p class="font-semibold"><?= e($g['full_name']) ?></p>
                        <p class="text-xs text-stone-500"><?= e($g['document_type']) ?>: <?= e($g['document_number']) ?></p>
                        <p class="text-xs text-stone-500"><?= e($g['nationality']) ?><?= $g['date_of_birth'] ? ' - ' . e(format_date($g['date_of_birth'])) : '' ?></p>
                        <?php if ($g['dietary_notes']): ?>
                            <p class="text-xs text-amber-700 mt-1">Dietary: <?= e($g['dietary_notes']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($payments !== []): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
            <h2 class="font-bold text-safari-800 mb-4">Payments</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-stone-500">
                <tr><th class="pb-2">Type</th><th class="pb-2">Method</th><th class="pb-2 text-right">Amount</th><th class="pb-2">Date</th><th class="pb-2">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="py-2"><?= e($p['payment_type']) ?></td>
                        <td class="py-2"><?= e($p['payment_method']) ?></td>
                        <td class="py-2 text-right"><?= lkr($p['amount']) ?></td>
                        <td class="py-2"><?= e(format_date($p['payment_date'])) ?></td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold <?= $p['status'] === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($p['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>">
                                <?= e($p['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($invoice): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-safari-800">Invoice <?= e($invoice['invoice_number']) ?></h2>
                <p class="text-sm text-stone-500">Issued <?= e(format_date($invoice['invoice_date'])) ?> - Total <?= lkr($invoice['total_amount']) ?> + Tax <?= lkr($invoice['tax_amount']) ?></p>
            </div>
            <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">View Invoice</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>