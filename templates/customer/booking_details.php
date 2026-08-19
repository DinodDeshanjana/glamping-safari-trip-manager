<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php
$backUrl = '/dashboard';
$backLabel = '&larr; Back to my bookings';
if ($isStaffViewer) {
    $backLabel = '&larr; Back';
    switch (auth_role()) {
        case 'System Administrator':
            $backUrl = '/admin/bookings';
            $backLabel = '&larr; Back to all bookings';
            break;
        case 'Front Office Officer':
            $backUrl = '/staff/front_office';
            $backLabel = '&larr; Back to front office';
            break;
        case 'Safari Manager':
            $backUrl = '/staff/safari_manager';
            $backLabel = '&larr; Back to safari manager';
            break;
        case 'Finance Officer':
            $backUrl = '/staff/finance';
            $backLabel = '&larr; Back to finance';
            break;
    }
}
?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <a href="<?= url($backUrl) ?>" class="text-safari-600 text-sm hover:underline"><?= $backLabel ?></a>

    <div class="flex items-center justify-between mt-4 mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Booking <?= e($booking['booking_reference']) ?></h1>
        <?php $status = $booking['status']; ?>
        <?php include __DIR__ . '/_status_badge.php'; ?>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Stay Details</h2>
            <dl class="text-sm space-y-2">
                <?php if ($isStaffViewer): ?>
                    <div class="flex justify-between"><dt class="text-stone-500">Customer</dt><dd class="font-semibold"><?= e($booking['full_name']) ?><br><span class="text-xs font-normal text-stone-500"><?= e($booking['email']) ?></span></dd></div>
                <?php endif; ?>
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
                <div class="flex justify-between"><dt class="text-stone-500">Deposit (<?= (int) settings('deposit_percentage', 30) ?>%)</dt><dd><?= lkr($booking['deposit_amount']) ?></dd></div>
                <div class="flex justify-between"><dt class="text-stone-500">Balance</dt><dd class="font-semibold"><?= lkr($booking['balance_amount']) ?></dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Safaris</h2>
            <?php if ($safaris !== []): ?>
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
            <?php else: ?>
                <p class="text-sm text-stone-500">No safaris booked for this stay.</p>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Meal Plans</h2>
            <?php if ($meals !== []): ?>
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
            <?php else: ?>
                <p class="text-sm text-stone-500">No meal plans selected.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
        <h2 class="font-bold text-safari-800 mb-4">Guests</h2>
        <?php if ($guests !== []): ?>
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
        <?php else: ?>
            <p class="text-sm text-stone-500">No guest details recorded yet.</p>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
        <h2 class="font-bold text-safari-800 mb-4">Payments</h2>
        <?php if ($payments !== []): ?>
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
        <?php else: ?>
            <p class="text-sm text-stone-500">No payments recorded yet.</p>
        <?php endif; ?>
    </div>

    <?php if ($invoice): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-safari-800">Invoice <?= e($invoice['invoice_number']) ?></h2>
                <p class="text-sm text-stone-500">Issued <?= e(format_date($invoice['invoice_date'])) ?> - Total <?= lkr($invoice['total_amount']) ?> + Tax <?= lkr($invoice['tax_amount']) ?></p>
            </div>
            <a href="<?= url('/invoice/' . (int) $invoice['id']) ?>" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">View Invoice</a>
        </div>
    <?php endif; ?>

    <?php if (!$isStaffViewer && $canUploadSlip): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
            <h2 class="font-bold text-safari-800 mb-1">Upload payment slip</h2>
            <p class="text-xs text-stone-500 mb-4">JPG, PNG or PDF only. Maximum 2MB.</p>
            <form method="post" action="<?= url('/booking/' . (int) $booking['id'] . '/upload-slip') ?>" enctype="multipart/form-data" class="space-y-3">
                <?= csrf_field() ?>
                <input type="file" name="payment_slip" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required
                       class="block w-full text-sm text-stone-600 border border-stone-300 rounded-lg p-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-safari-600 file:text-white hover:file:bg-safari-700">
                <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-6 py-2.5 rounded-lg text-sm">
                    Upload Slip
                </button>
            </form>
        </div>
    <?php elseif (!$isStaffViewer && $slipAwaitingVerification): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
            <h2 class="font-bold text-safari-800 mb-1">Payment slip</h2>
            <p class="text-sm text-stone-500">
                Your payment slip has been uploaded and is awaiting verification by our Finance team.
                If it is rejected you will be able to upload a new slip here.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>