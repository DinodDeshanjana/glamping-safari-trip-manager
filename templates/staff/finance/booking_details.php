<?php include __DIR__ . '/../../layouts/header.php'; ?>
<?php
$bookingStatusBadges = [
    'pre_booking' => 'bg-stone-100 text-stone-600 border-stone-200',
    'payment_pending' => 'bg-amber-50 text-amber-700 border-amber-200',
    'payment_slip_uploaded' => 'bg-sky-50 text-sky-700 border-sky-200',
    'payment_verified' => 'bg-teal-50 text-teal-700 border-teal-200',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'checked_out' => 'bg-purple-50 text-purple-700 border-purple-200',
    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$paymentStatusBadges = [
    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$slipIsImage = function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp'], true);
};
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <?php include __DIR__ . '/_flash.php'; ?>

        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div>
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-[#C2410C] mb-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Finance Dashboard
                </a>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">receipt_long</span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-2xl font-black text-[#0F172A] font-display">Booking <?= e($booking['booking_reference']) ?></h1>
                            <span class="px-3 py-1 rounded-full text-sm font-bold border <?= $bookingStatusBadges[$booking['status']] ?? 'bg-stone-100 text-stone-600 border-stone-200' ?>">
                                <?= e(str_replace('_',' ',$booking['status'])) ?>
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 font-medium mt-1">Created <?= e(format_date($booking['created_at'] ?? $booking['check_in'])) ?> &middot; by <?= e($booking['full_name']) ?> &middot; <?= e($booking['email']) ?></p>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm">
                    <span class="material-symbols-outlined text-[18px]">history</span> Payment History
                </a>
                <?php if (in_array($booking['status'], ['cancelled', 'checked_out', 'completed'], true) && (float) ($refundable ?? 0) > 0): ?>
                    <a href="<?= url('/staff/finance/refund/' . (int)$booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-amber-500 hover:bg-amber-400 text-white font-bold text-sm shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">currency_exchange</span> Issue Refund
                        <span class="px-2 py-0.5 rounded-full bg-white/20 text-[11px] font-black"><?= lkr((float) ($refundable ?? 0)) ?></span>
                    </a>
                <?php elseif (in_array($booking['status'], ['cancelled', 'checked_out', 'completed'], true)): ?>
                    <span class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-slate-100 text-slate-500 border border-slate-200 font-bold text-sm cursor-not-allowed" title="No verified payments remain to refund">
                        <span class="material-symbols-outlined text-[18px]">currency_exchange</span> No refundable balance
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- 3 Cards -->
        <div data-reveal-group class="grid lg:grid-cols-3 gap-6">
            <div data-reveal class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">person</span></div>
                    <h2 class="font-black text-base text-[#0F172A]">Customer Profile</h2>
                </div>
                <dl class="text-sm space-y-2.5">
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Name</dt><dd class="font-bold text-right"><?= e($booking['full_name']) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Email</dt><dd class="text-right break-all"><?= e($booking['email']) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Phone</dt><dd class="text-right"><?= $booking['phone']?e($booking['phone']):'-' ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Nationality</dt><dd class="text-right"><?= $customer && $customer['nationality']?e($customer['nationality']):'-' ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport No.</dt><dd class="text-right"><?= $customer && $customer['passport_number']?e($customer['passport_number']):'-' ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Address</dt><dd class="text-right max-w-[60%] truncate"><?= $customer && $customer['address']?e($customer['address']):'-' ?></dd></div>
                </dl>
            </div>
            <div data-reveal data-reveal-delay="80" class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">cottage</span></div>
                    <h2 class="font-black text-base text-[#0F172A]">Accommodation</h2>
                </div>
                <dl class="text-sm space-y-2.5">
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Tent</dt><dd class="font-bold text-right"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Capacity</dt><dd class="text-right"><?= (int)$booking['capacity'] ?> guests</dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Check-in</dt><dd class="text-right font-semibold"><?= e(format_date($booking['check_in'])) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Check-out</dt><dd class="text-right font-semibold"><?= e(format_date($booking['check_out'])) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Guests</dt><dd class="text-right font-bold"><?= (int)$booking['number_of_guests'] ?></dd></div>
                </dl>
            </div>
            <div data-reveal data-reveal-delay="160" class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-[#0F172A] text-[#F68A1E] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">payments</span></div>
                    <h2 class="font-black text-base text-[#0F172A]">Pricing Summary</h2>
                </div>
                <dl class="text-sm space-y-2.5">
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Total</dt><dd class="font-black text-right text-[#0F172A]"><?= lkr($booking['total_amount']) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Deposit (30%)</dt><dd class="text-right"><?= lkr($booking['deposit_amount']) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Balance</dt><dd class="font-bold text-right <?= (float)$booking['balance_amount']>0?'text-rose-600':'' ?>"><?= lkr($booking['balance_amount']) ?></dd></div>
                    <div class="flex justify-between gap-2 pt-2 mt-1 border-t border-slate-100"><dt class="text-slate-500">Verified paid</dt><dd class="font-bold text-right text-emerald-700"><?= lkr((float) ($paid ?? 0)) ?></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Refundable</dt><dd class="font-black text-right <?= (float) ($refundable ?? 0) > 0 ? 'text-amber-600' : 'text-slate-400' ?>"><?= lkr((float) ($refundable ?? 0)) ?></dd></div>
                    <?php if((float)$booking['discount_amount']>0): ?>
                        <div class="flex justify-between gap-2 text-emerald-700"><dt>Discount (<?= e($booking['promo_code']) ?>)</dt><dd class="text-right font-bold">-<?= lkr($booking['discount_amount']) ?></dd></div>
                    <?php else: ?>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Promo code</dt><dd class="text-right"><?= $booking['promo_code']?e($booking['promo_code']):'-' ?></dd></div>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <?php if($safaris!==[]): ?>
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center gap-2.5 bg-gradient-to-r from-emerald-50/50 to-white">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <h3 class="font-black text-sm text-[#0F172A]">Safari Bookings (<?= count($safaris) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Time Slot</th><th class="px-4 py-3 text-left">Package</th><th class="px-4 py-3 text-right">Guests</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-left">Vehicle</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach($safaris as $s): ?>
                        <tr class="hover:bg-[#FFFBF5]/60">
                            <td class="px-4 py-3"><?= e(format_date($s['safari_date'])) ?></td>
                            <td class="px-4 py-3"><?= e($s['slot_name']) ?> <span class="text-slate-400 text-xs">(<?= e(substr((string)$s['start_time'],0,5)) ?>-<?= e(substr((string)$s['end_time'],0,5)) ?>)</span></td>
                            <td class="px-4 py-3 font-bold"><?= e($s['package_name']) ?></td>
                            <td class="px-4 py-3 text-right"><?= (int)$s['guest_count'] ?></td>
                            <td class="px-4 py-3">
                                <?php if (!empty($s['vehicle_name'])): ?>
                                    <span class="font-bold text-[#0F172A]"><?= e($s['vehicle_name']) ?></span><?php if (!empty($s['license_plate'])): ?> <span class="font-mono text-xs text-slate-500">(<?= e($s['license_plate']) ?>)</span><?php endif; ?>
                                    <?php if (!empty($s['driver_name'])): ?>
                                        <div class="text-xs text-slate-500 font-medium">Driver: <?= e($s['driver_name']) ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-slate-400">Not assigned</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <?php if($meals!==[]): ?>
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center gap-2.5 bg-gradient-to-r from-orange-50/40 to-white">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                <h3 class="font-black text-sm text-[#0F172A]">Meal Bookings (<?= count($meals) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Plan</th><th class="px-4 py-3 text-left">Type</th><th class="px-4 py-3 text-right">Guests</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach($meals as $m): ?>
                        <tr><td class="px-4 py-3"><?= $m['meal_date']?e(format_date($m['meal_date'])):'Daily (recurring)' ?></td><td class="px-4 py-3 font-bold"><?= e($m['plan_name']) ?></td><td class="px-4 py-3"><?= e(str_replace('_',' ',$m['plan_type'])) ?></td><td class="px-4 py-3 text-right"><?= (int)$m['guest_count'] ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <?php if($guests!==[]): ?>
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center gap-2.5 bg-gradient-to-r from-sky-50/50 to-white">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                <h3 class="font-black text-sm text-[#0F172A]">Guest List (<?= count($guests) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr><th class="px-4 py-3 text-left">Full Name</th><th class="px-4 py-3 text-left">Document</th><th class="px-4 py-3 text-left">Nationality</th><th class="px-4 py-3 text-left">DOB</th><th class="px-4 py-3 text-left">Dietary</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach($guests as $g): ?>
                        <tr><td class="px-4 py-3 font-bold"><?= e($g['full_name']) ?></td><td class="px-4 py-3"><?= e($g['document_type']) ?><?= $g['document_number']?': '.e($g['document_number']):'' ?></td><td class="px-4 py-3"><?= $g['nationality']?e($g['nationality']):'-' ?></td><td class="px-4 py-3"><?= $g['date_of_birth']?e(format_date($g['date_of_birth'])):'-' ?></td><td class="px-4 py-3 text-amber-700"><?= $g['dietary_notes']?e($g['dietary_notes']):'-' ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-[#FFF7ED]/60 to-white">
                <div class="flex items-center gap-2.5"><span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span><h3 class="font-black text-sm text-[#0F172A]">Payment History (<?= count($payments) ?>)</h3></div>
                <a href="<?= url('/staff/finance/payments?status=verified') ?>" class="text-xs font-bold text-[#C2410C] hover:underline">View History &rarr;</a>
            </div>
            <?php if($payments===[]): ?>
                <p class="p-12 text-center text-sm text-slate-400">No payments recorded.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr><th class="px-4 py-3 text-left">Type</th><th class="px-4 py-3 text-left">Method</th><th class="px-4 py-3 text-right">Amount</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Evidence</th><th class="px-4 py-3 text-left">Details</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach($payments as $p): ?>
                            <tr class="hover:bg-[#FFFBF5]/60">
                                <td class="px-4 py-3 capitalize"><?= e($p['payment_type']) ?></td>
                                <td class="px-4 py-3"><?= e(str_replace('_',' ',$p['payment_method'])) ?></td>
                                <td class="px-4 py-3 text-right font-black <?= $p['payment_type']==='refund'?'text-rose-600':'' ?>"><?= lkr($p['amount']) ?></td>
                                <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $paymentStatusBadges[$p['status']]??'bg-stone-100' ?>"><?= e($p['status']) ?></span></td>
                                <td class="px-4 py-3"><?= $p['payment_date']?e(format_date($p['payment_date'])):'-' ?></td>
                                <td class="px-4 py-3"><?php if($p['evidence_path']): ?><a href="<?= url('/staff/finance/slip/'.(int)$p['id']) ?>" target="_blank" data-slip-modal data-slip-type="<?= $slipIsImage($p)?'image':'pdf' ?>" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#0F172A] text-white text-xs font-bold hover:bg-black"><span class="material-symbols-outlined text-[14px]">visibility</span> View</a><?php else: ?><span class="text-slate-400 text-xs">-</span><?php endif; ?></td>
                                <td class="px-4 py-3 max-w-[280px]">
                                    <?php if ($p['payment_type'] === 'refund'): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black uppercase tracking-wider">Refund</span>
                                    <?php endif; ?>
                                    <?php if (trim((string) ($p['evidence_notes'] ?? '')) !== ''): ?>
                                        <span class="block text-xs text-slate-500 mt-1" title="<?= e($p['evidence_notes']) ?>"><?= e($p['evidence_notes']) ?></span>
                                    <?php elseif ($p['payment_type'] !== 'refund'): ?>
                                        <span class="text-slate-300 text-xs font-mono">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if($invoice): ?>
        <div data-reveal class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">receipt</span></div>
                <div><h2 class="font-black text-[#0F172A]">Invoice <?= e($invoice['invoice_number']) ?></h2><p class="text-sm text-slate-500"><?= e(format_date($invoice['invoice_date'])) ?> &middot; <?= lkr($invoice['total_amount']) ?> + Tax <?= lkr($invoice['tax_amount']) ?> &middot; <span class="capitalize font-bold"><?= e($invoice['status']) ?></span></p></div>
            </div>
            <a href="<?= url('/staff/finance/invoice/'.(int)$invoice['id']) ?>" class="px-5 py-2.5 rounded-full bg-[#0F172A] text-white font-bold text-sm">View Invoice</a>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
<?php include __DIR__ . '/_slip_modal.php'; ?>
