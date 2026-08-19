<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$bookingStatusBadges = [
    'pre_booking' => 'bg-stone-100 text-stone-600',
    'payment_pending' => 'bg-amber-100 text-amber-800',
    'payment_slip_uploaded' => 'bg-sky-100 text-sky-800',
    'payment_verified' => 'bg-teal-100 text-teal-800',
    'confirmed' => 'bg-emerald-100 text-emerald-800',
    'checked_in' => 'bg-indigo-100 text-indigo-800',
    'checked_out' => 'bg-purple-100 text-purple-800',
    'completed' => 'bg-emerald-100 text-emerald-800',
    'cancelled' => 'bg-red-100 text-red-700',
];
$paymentStatusBadges = [
    'pending' => 'bg-amber-100 text-amber-800',
    'verified' => 'bg-emerald-100 text-emerald-800',
    'rejected' => 'bg-red-100 text-red-700',
];
$slipIsImage = function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-start justify-between gap-4 mb-8">
        <div>
            <a href="<?= url('/staff/finance') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to Finance Dashboard</a>
            <div class="flex flex-wrap items-center gap-3 mt-2">
                <h1 class="text-2xl font-bold text-safari-800">Booking <?= e($booking['booking_reference']) ?></h1>
                <span class="px-3 py-1 rounded-lg text-xs font-semibold <?= $bookingStatusBadges[$booking['status']] ?? 'bg-stone-100 text-stone-600' ?>">
                    <?= e(str_replace('_', ' ', $booking['status'])) ?>
                </span>
            </div>
            <p class="text-sm text-stone-500 mt-1">
                Created <?= e(format_date($booking['created_at'])) ?> &middot; by <?= e($booking['full_name']) ?>
            </p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="<?= url('/staff/finance/payments') ?>" class="bg-white border border-stone-300 hover:border-safari-500 text-stone-700 font-semibold px-4 py-2 rounded-lg text-sm">
                Payment History
            </a>
            <a href="<?= url('/staff/finance/refund/' . (int) $booking['id']) ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-semibold px-4 py-2 rounded-lg text-sm">
                Issue Refund
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Customer -->
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Customer Profile</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Name</dt><dd class="font-semibold text-right"><?= e($booking['full_name']) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Email</dt><dd class="text-right break-all"><?= e($booking['email']) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Phone</dt><dd class="text-right"><?= $booking['phone'] ? e($booking['phone']) : '-' ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Nationality</dt><dd class="text-right"><?= $customer && $customer['nationality'] ? e($customer['nationality']) : '-' ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Passport No.</dt><dd class="text-right"><?= $customer && $customer['passport_number'] ? e($customer['passport_number']) : '-' ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Address</dt><dd class="text-right"><?= $customer && $customer['address'] ? e($customer['address']) : '-' ?></dd></div>
            </dl>
        </div>

        <!-- Accommodation -->
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Accommodation</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Tent</dt><dd class="font-semibold text-right"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Capacity</dt><dd class="text-right"><?= (int) $booking['capacity'] ?> guests</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Check-in</dt><dd class="text-right"><?= e(format_date($booking['check_in'])) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Check-out</dt><dd class="text-right"><?= e(format_date($booking['check_out'])) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Guests</dt><dd class="text-right"><?= (int) $booking['number_of_guests'] ?></dd></div>
            </dl>
        </div>

        <!-- Pricing summary -->
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Pricing Summary</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Total</dt><dd class="font-semibold text-right"><?= lkr($booking['total_amount']) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Deposit (30%)</dt><dd class="text-right"><?= lkr($booking['deposit_amount']) ?></dd></div>
                <div class="flex justify-between gap-2"><dt class="text-stone-500">Balance</dt><dd class="font-semibold text-right <?= (float) $booking['balance_amount'] > 0 ? 'text-red-600' : '' ?>"><?= lkr($booking['balance_amount']) ?></dd></div>
                <?php if ((float) $booking['discount_amount'] > 0): ?>
                    <div class="flex justify-between gap-2 text-emerald-700"><dt>Discount (<?= e($booking['promo_code']) ?>)</dt><dd class="text-right">-<?= lkr($booking['discount_amount']) ?></dd></div>
                <?php else: ?>
                    <div class="flex justify-between gap-2"><dt class="text-stone-500">Promo code</dt><dd class="text-right"><?= $booking['promo_code'] ? e($booking['promo_code']) : '-' ?></dd></div>
                <?php endif; ?>
            </dl>
        </div>
    </div>

    <?php if ($safaris !== []): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Safari Bookings (<?= count($safaris) ?>)</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Time Slot</th>
                        <th class="px-4 py-3">Package</th>
                        <th class="px-4 py-3 text-right">Guests</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Guide</th>
                        <th class="px-4 py-3">Vehicle</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($safaris as $s): ?>
                        <tr>
                            <td class="px-4 py-3"><?= e(format_date($s['safari_date'])) ?></td>
                            <td class="px-4 py-3">
                                <?= e($s['slot_name']) ?>
                                <span class="text-xs text-stone-400">(<?= e(substr((string) $s['start_time'], 0, 5)) ?> - <?= e(substr((string) $s['end_time'], 0, 5)) ?>)</span>
                            </td>
                            <td class="px-4 py-3 font-semibold"><?= e($s['package_name']) ?></td>
                            <td class="px-4 py-3 text-right"><?= (int) $s['guest_count'] ?></td>
                            <td class="px-4 py-3 capitalize"><?= e($s['status']) ?></td>
                            <td class="px-4 py-3"><?= $s['guide_name'] ? e($s['guide_name']) : '<span class="text-stone-400">Not assigned</span>' ?></td>
                            <td class="px-4 py-3"><?= $s['vehicle_name'] ? e($s['vehicle_name']) : '<span class="text-stone-400">Not assigned</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($meals !== []): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Meal Bookings (<?= count($meals) ?>)</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Plan</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3 text-right">Guests</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($meals as $m): ?>
                        <tr>
                            <td class="px-4 py-3"><?= $m['meal_date'] ? e(format_date($m['meal_date'])) : 'Daily (recurring)' ?></td>
                            <td class="px-4 py-3 font-semibold"><?= e($m['plan_name']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e(str_replace('_', ' ', $m['plan_type'])) ?></td>
                            <td class="px-4 py-3 text-right"><?= (int) $m['guest_count'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php
            $dietaryNotes = array_values(array_filter(array_map(
                static fn (array $g): string => trim((string) ($g['dietary_notes'] ?? '')),
                $guests
            )));
            ?>
            <?php if ($dietaryNotes !== []): ?>
                <div class="px-5 py-3 border-t border-stone-100 text-sm">
                    <p class="font-semibold text-stone-700 mb-1">Guest dietary notes</p>
                    <?php foreach ($dietaryNotes as $note): ?>
                        <p class="text-amber-700">- <?= e($note) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($guests !== []): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
            <div class="bg-safari-700 text-white px-5 py-3 font-bold">Guest List (<?= count($guests) ?>)</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3">Full Name</th>
                        <th class="px-4 py-3">Document</th>
                        <th class="px-4 py-3">Nationality</th>
                        <th class="px-4 py-3">Date of Birth</th>
                        <th class="px-4 py-3">Dietary Notes</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($guests as $g): ?>
                        <tr>
                            <td class="px-4 py-3 font-semibold"><?= e($g['full_name']) ?></td>
                            <td class="px-4 py-3"><?= e($g['document_type']) ?><?= $g['document_number'] ? ': ' . e($g['document_number']) : '' ?></td>
                            <td class="px-4 py-3"><?= $g['nationality'] ? e($g['nationality']) : '-' ?></td>
                            <td class="px-4 py-3"><?= $g['date_of_birth'] ? e(format_date($g['date_of_birth'])) : '-' ?></td>
                            <td class="px-4 py-3 text-amber-700"><?= $g['dietary_notes'] ? e($g['dietary_notes']) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden mt-6">
        <div class="bg-safari-700 text-white px-5 py-3 font-bold">Payment History (<?= count($payments) ?>)</div>
        <?php if ($payments === []): ?>
            <p class="p-8 text-center text-stone-500">No payments recorded for this booking.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-stone-100 text-stone-600 text-left">
                    <tr>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Evidence</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td class="px-4 py-3 capitalize"><?= e($p['payment_type']) ?></td>
                            <td class="px-4 py-3 capitalize"><?= e(str_replace('_', ' ', $p['payment_method'])) ?></td>
                            <td class="px-4 py-3 text-right font-semibold <?= $p['payment_type'] === 'refund' ? 'text-red-600' : '' ?>"><?= lkr($p['amount']) ?></td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-bold px-2 py-1 rounded-full <?= $paymentStatusBadges[$p['status']] ?? 'bg-stone-100 text-stone-600' ?>">
                                    <?= e($p['status']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3"><?= $p['payment_date'] ? e(format_date($p['payment_date'])) : '-' ?></td>
                            <td class="px-4 py-3">
                                <?php if ($p['evidence_path']): ?>
                                    <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                       data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                       class="text-xs bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold px-2 py-1 rounded">📎 View</a>
                                <?php else: ?>
                                    <span class="text-xs text-stone-400">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($invoice): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-safari-800">Invoice <?= e($invoice['invoice_number']) ?></h2>
                <p class="text-sm text-stone-500 mt-1">
                    Issued <?= e(format_date($invoice['invoice_date'])) ?> &middot; Total <?= lkr($invoice['total_amount']) ?> + Tax <?= lkr($invoice['tax_amount']) ?> &middot;
                    <span class="capitalize"><?= e($invoice['status']) ?></span>
                </p>
            </div>
            <a href="<?= url('/staff/finance/invoice/' . (int) $booking['id']) ?>" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">View Invoice</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>