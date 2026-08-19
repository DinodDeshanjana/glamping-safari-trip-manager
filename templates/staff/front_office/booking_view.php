<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$statusBadges = [
    'pre_booking' => 'bg-stone-200 text-stone-700',
    'payment_pending' => 'bg-amber-100 text-amber-800',
    'payment_slip_uploaded' => 'bg-sky-100 text-sky-800',
    'payment_verified' => 'bg-emerald-100 text-emerald-800',
    'confirmed' => 'bg-safari-100 text-safari-800',
    'checked_in' => 'bg-emerald-100 text-emerald-800',
    'checked_out' => 'bg-stone-200 text-stone-700',
    'completed' => 'bg-emerald-100 text-emerald-800',
    'cancelled' => 'bg-red-100 text-red-700',
];
$badge = $statusBadges[$booking['status']] ?? 'bg-stone-200 text-stone-700';
?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <a href="<?= url('/staff/front_office') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>
            <div class="flex items-center gap-3 mt-2 flex-wrap">
                <h1 class="text-2xl font-bold text-safari-800 font-mono"><?= e($booking['booking_reference']) ?></h1>
                <span class="text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide <?= $badge ?>">
                    <?= e(str_replace('_', ' ', $booking['status'])) ?>
                </span>
            </div>
            <p class="text-sm text-stone-500 mt-1">
                Booking ID #<?= (int) $booking['id'] ?> &middot; Created <?= e(format_date($booking['created_at'])) ?>
            </p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>"
               class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-4 py-2 rounded-lg text-sm">Invoice</a>
            <?php if (in_array($booking['status'], ['confirmed', 'payment_verified'], true)): ?>
                <a href="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>"
                   class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-4 py-2 rounded-lg text-sm">Check In</a>
            <?php elseif ($booking['status'] === 'checked_in'): ?>
                <a href="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>"
                   class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-semibold px-4 py-2 rounded-lg text-sm">Check Out</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">👤 Customer</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Name</dt><dd class="font-semibold text-right"><?= e($booking['full_name']) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Email</dt><dd class="font-semibold text-right"><?= e($booking['email']) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Phone</dt><dd class="font-semibold text-right"><?= e($booking['phone'] ?? '') ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Nationality</dt><dd class="font-semibold text-right"><?= e($customer['nationality'] ?? '') ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">User ID</dt><dd class="font-semibold text-right font-mono">#<?= (int) $booking['user_id'] ?></dd></div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">⛺ Stay &amp; Tent</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Tent</dt><dd class="font-semibold text-right"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Check-in</dt><dd class="font-semibold text-right"><?= e(format_date($booking['check_in'])) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Check-out</dt><dd class="font-semibold text-right"><?= e(format_date($booking['check_out'])) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Nights</dt><dd class="font-semibold text-right"><?= nights_between($booking['check_in'], $booking['check_out']) ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-stone-500">Guests</dt><dd class="font-semibold text-right"><?= (int) $booking['number_of_guests'] ?></dd></div>
            </dl>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mt-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <h2 class="font-bold text-safari-800 px-6 py-4 border-b border-stone-100">🐆 Safari Drives</h2>
            <?php if ($safaris === []): ?>
                <p class="p-5 text-sm text-stone-500">No safaris booked.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Package</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Slot</th>
                        <th class="px-4 py-2">Guests</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($safaris as $sf): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold"><?= e($sf['package_name']) ?></td>
                            <td class="px-4 py-3"><?= e(format_date($sf['safari_date'])) ?></td>
                            <td class="px-4 py-3"><?= e($sf['slot_name']) ?> <span class="text-xs text-stone-500">(<?= e(substr((string) $sf['start_time'], 0, 5)) ?> - <?= e(substr((string) $sf['end_time'], 0, 5)) ?>)</span></td>
                            <td class="px-4 py-3"><?= (int) $sf['guest_count'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <h2 class="font-bold text-safari-800 px-6 py-4 border-b border-stone-100">🍽 Meal Plans</h2>
            <?php if ($meals === []): ?>
                <p class="p-5 text-sm text-stone-500">No meal plans booked.</p>
            <?php else: ?>
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Plan</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Guests</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($meals as $ml): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold"><?= e($ml['plan_name']) ?></td>
                            <td class="px-4 py-3"><?= $ml['meal_date'] ? e(format_date($ml['meal_date'])) : '<span class="text-xs text-stone-500">every night</span>' ?></td>
                            <td class="px-4 py-3"><?= (int) $ml['guest_count'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
        <h2 class="font-bold text-safari-800 px-6 py-4 border-b border-stone-100">🧑 Guest Details</h2>
        <?php if ($guests === []): ?>
            <p class="p-5 text-sm text-stone-500">No guest details collected.</p>
        <?php else: ?>
            <div class="grid md:grid-cols-2 gap-4 p-5">
                <?php foreach ($guests as $guest): ?>
                    <div class="border border-stone-200 rounded-lg p-4 text-sm">
                        <p class="font-bold text-safari-800"><?= e($guest['full_name']) ?></p>
                        <p class="text-xs text-stone-500 mt-1">
                            <?= e($guest['document_type'] ?? '') ?><?= !empty($guest['document_number']) ? ': ' . e($guest['document_number']) : '' ?>
                        </p>
                        <p class="text-xs text-stone-500">
                            <?= e($guest['nationality'] ?? '') ?><?= !empty($guest['date_of_birth']) ? ' &middot; DOB ' . e(format_date($guest['date_of_birth'])) : '' ?>
                        </p>
                        <?php if (!empty($guest['dietary_notes'])): ?>
                            <p class="text-xs text-amber-700 mt-1">Dietary: <?= e($guest['dietary_notes']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
        <h2 class="font-bold text-safari-800 px-6 py-4 border-b border-stone-100">💳 Payments &amp; Totals</h2>
        <div class="p-5">
            <?php if ($payments === []): ?>
                <p class="text-sm text-stone-500 mb-4">No payments recorded yet.</p>
            <?php else: ?>
                <table class="w-full text-sm mb-5">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Type</th>
                        <th class="px-4 py-2">Method</th>
                        <th class="px-4 py-2 text-right">Amount</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($payments as $pm): ?>
                        <tr>
                            <td class="px-4 py-3"><?= e(format_date($pm['payment_date'])) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e($pm['payment_type']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e(str_replace('_', ' ', $pm['payment_method'])) ?></td>
                            <td class="px-4 py-3 text-right font-semibold"><?= lkr($pm['amount']) ?></td>
                            <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-1 rounded-full <?= $pm['status'] === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($pm['status'] === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>"><?= e($pm['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <div class="border-t border-stone-100 pt-4 space-y-1.5 text-sm max-w-sm ml-auto">
                <?php if ((float) $booking['discount_amount'] > 0): ?>
                    <div class="flex justify-between"><span class="text-stone-500">Promo (<?= e($booking['promo_code']) ?>)</span><span class="font-semibold text-emerald-700">-<?= lkr($booking['discount_amount']) ?></span></div>
                <?php endif; ?>
                <div class="flex justify-between"><span class="text-stone-500">Total</span><span class="font-semibold"><?= lkr($booking['total_amount']) ?></span></div>
                <div class="flex justify-between"><span class="text-stone-500">Deposit paid</span><span class="text-emerald-700">-<?= lkr($booking['deposit_amount']) ?></span></div>
                <div class="flex justify-between border-t border-stone-100 pt-1.5"><span class="font-bold text-safari-800">Balance</span><span class="font-bold text-safari-700"><?= lkr($booking['balance_amount']) ?></span></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>