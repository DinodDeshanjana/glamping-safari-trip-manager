<?php include __DIR__ . '/../../layouts/header.php'; ?>

<?php
$statusMap = [
    'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200',
    'payment_verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'confirmed' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'checked_in' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_out' => 'bg-slate-100 text-slate-600 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-600 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-600 border-rose-200',
];
$badge = $statusMap[$booking['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-5 sm:p-6">
            <a href="<?= url('/staff/front_office/arrivals') ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#C2410C] transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span> Back to Arrivals
                <span class="text-slate-300 mx-1">·</span>
                <a href="<?= url('/staff/front_office') ?>" class="hover:underline">Dashboard</a>
            </a>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-3">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-black font-mono text-[#0F172A]"><?= e($booking['booking_reference']) ?></h1>
                    <span class="px-3 py-1 rounded-full text-xs font-bold border uppercase tracking-wide <?= $badge ?>"><?= e(str_replace('_',' ', $booking['status'])) ?></span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-[#E2E8F0] hover:border-[#FED7AA] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-all">Invoice</a>
                    <?php if (in_array($booking['status'], ['confirmed','payment_verified'], true)): ?>
                        <a href="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 hover:scale-105 active:scale-95 transition-all">Check In</a>
                    <?php elseif ($booking['status'] === 'checked_in'): ?>
                        <a href="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">Check Out</a>
                    <?php endif; ?>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-2 font-medium">Booking #<?= (int) $booking['id'] ?> · Created <?= e(format_date($booking['created_at'])) ?> · <?= (int) $booking['number_of_guests'] ?> Guests · <?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights</p>
        </div>

        <!-- Customer + Stay -->
        <div data-reveal data-reveal-delay="80" class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6">
                <h2 class="font-black text-[#0F172A] flex items-center gap-2 mb-4"><span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">person</span></span> Guest Details</h2>
                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Name</dt><dd class="font-bold text-right"><?= e($booking['full_name']) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Email</dt><dd class="font-semibold text-right"><?= e($booking['email']) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Phone</dt><dd class="font-semibold text-right"><?= e($booking['phone'] ?? '-') ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Nationality</dt><dd class="font-semibold text-right"><?= e($customer['nationality'] ?? '-') ?></dd></div>
                    <div class="flex justify-between gap-4 py-2"><dt class="text-slate-500 font-medium">User ID</dt><dd class="font-mono font-bold text-right">#<?= (int) $booking['user_id'] ?></dd></div>
                </dl>
            </div>
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6">
                <h2 class="font-black text-[#0F172A] flex items-center gap-2 mb-4"><span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">cottage</span></span> Stay &amp; Tent</h2>
                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Tent</dt><dd class="font-bold text-right"><span class="font-mono bg-slate-900 text-white px-2 py-0.5 rounded-lg text-xs">Tent <?= e($booking['tent_number']) ?></span> <?= e($booking['tent_type_name']) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Check-in</dt><dd class="font-bold text-right"><?= e(format_date($booking['check_in'])) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Check-out</dt><dd class="font-bold text-right"><?= e(format_date($booking['check_out'])) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2 border-b border-slate-100"><dt class="text-slate-500 font-medium">Nights</dt><dd class="font-bold text-right"><?= nights_between($booking['check_in'], $booking['check_out']) ?></dd></div>
                    <div class="flex justify-between gap-4 py-2"><dt class="text-slate-500 font-medium">Guests</dt><dd class="font-bold text-right"><?= (int) $booking['number_of_guests'] ?></dd></div>
                </dl>
            </div>
        </div>

        <!-- Safari + Meals -->
        <div data-reveal data-reveal-delay="120" class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <h2 class="font-black text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[20px]">pets</span> Safari Drives</h2>
                <?php if ($safaris === []): ?>
                    <p class="p-6 text-sm text-slate-400">No safaris booked.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100"><tr><th class="px-4 py-2.5 text-left">Package</th><th class="px-4 py-2.5 text-left">Date</th><th class="px-4 py-2.5 text-left">Slot</th><th class="px-4 py-2.5 text-left">Guests</th></tr></thead>
                        <tbody class="divide-y divide-slate-100"><?php foreach ($safaris as $sf): ?><tr class="hover:bg-[#FFFBF5]/50"><td class="px-4 py-3 font-bold"><?= e($sf['package_name']) ?></td><td class="px-4 py-3"><?= e(format_date($sf['safari_date'])) ?></td><td class="px-4 py-3"><?= e($sf['slot_name']) ?> <span class="text-xs text-slate-400">(<?= e(substr((string)$sf['start_time'],0,5)) ?>-<?= e(substr((string)$sf['end_time'],0,5)) ?>)</span></td><td class="px-4 py-3 font-semibold"><?= (int)$sf['guest_count'] ?></td></tr><?php endforeach; ?></tbody>
                    </table>
                    </div>
                <?php endif; ?>
            </div>
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <h2 class="font-black text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[20px]">restaurant</span> Meal Plans</h2>
                <?php if ($meals === []): ?>
                    <p class="p-6 text-sm text-slate-400">No meal plans booked.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100"><tr><th class="px-4 py-2.5 text-left">Plan</th><th class="px-4 py-2.5 text-left">Date</th><th class="px-4 py-2.5 text-right">Guests</th></tr></thead>
                        <tbody class="divide-y divide-slate-100"><?php foreach ($meals as $ml): ?><tr class="hover:bg-[#FFFBF5]/50"><td class="px-4 py-3 font-bold"><?= e($ml['plan_name']) ?></td><td class="px-4 py-3"><?= $ml['meal_date'] ? e(format_date($ml['meal_date'])) : '<span class="text-xs text-slate-400">every night</span>' ?></td><td class="px-4 py-3 text-right font-semibold"><?= (int)$ml['guest_count'] ?></td></tr><?php endforeach; ?></tbody>
                    </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Guests -->
        <div data-reveal data-reveal-delay="160" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <h2 class="font-black text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[20px]">group</span> Guest Details (<?= count($guests) ?>)</h2>
            <?php if ($guests === []): ?>
                <p class="p-6 text-sm text-slate-400">No guest details collected.</p>
            <?php else: ?>
                <div class="grid md:grid-cols-2 gap-4 p-6">
                    <?php foreach ($guests as $guest): ?>
                        <div class="border border-slate-200 rounded-2xl p-4 bg-[#F8FAFC]/50 hover:bg-white hover:shadow-sm transition-all">
                            <p class="font-bold text-[#0F172A]"><?= e($guest['full_name']) ?></p>
                            <p class="text-xs text-slate-500 mt-1"><?= e($guest['document_type'] ?? '') ?><?= !empty($guest['document_number']) ? ': ' . e($guest['document_number']) : '' ?></p>
                            <p class="text-xs text-slate-500"><?= e($guest['nationality'] ?? '') ?><?= !empty($guest['date_of_birth']) ? ' · DOB ' . e(format_date($guest['date_of_birth'])) : '' ?></p>
                            <?php if (!empty($guest['dietary_notes'])): ?><p class="text-xs font-bold text-amber-700 mt-2 bg-amber-50 border border-amber-200 px-2 py-1 rounded-lg inline-block">Dietary: <?= e($guest['dietary_notes']) ?></p><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Payments -->
        <div data-reveal data-reveal-delay="200" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <h2 class="font-black text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[20px]">payments</span> Payments &amp; Totals</h2>
            <div class="p-6">
                <?php if ($payments === []): ?>
                    <p class="text-sm text-slate-400 mb-4">No payments recorded yet.</p>
                <?php else: ?>
                    <div class="overflow-x-auto mb-5 rounded-2xl border border-slate-100">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100"><tr><th class="px-4 py-2.5 text-left">Date</th><th class="px-4 py-2.5 text-left">Type</th><th class="px-4 py-2.5 text-left">Method</th><th class="px-4 py-2.5 text-right">Amount</th><th class="px-4 py-2.5 text-center">Status</th></tr></thead>
                        <tbody class="divide-y divide-slate-100"><?php foreach ($payments as $pm): ?><tr class="hover:bg-[#FFFBF5]/50"><td class="px-4 py-3"><?= e(format_date($pm['payment_date'])) ?></td><td class="px-4 py-3 capitalize font-semibold"><?= e($pm['payment_type']) ?></td><td class="px-4 py-3 capitalize text-slate-600"><?= e(str_replace('_',' ', $pm['payment_method'])) ?></td><td class="px-4 py-3 text-right font-black"><?= lkr((float)$pm['amount']) ?></td><td class="px-4 py-3 text-center"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $pm['status']==='verified'?'bg-emerald-50 text-emerald-700 border-emerald-200':($pm['status']==='rejected'?'bg-rose-50 text-rose-600 border-rose-200':'bg-amber-50 text-amber-800 border-amber-200') ?>"><?= e($pm['status']) ?></span></td></tr><?php endforeach; ?></tbody>
                    </table>
                    </div>
                <?php endif; ?>
                <div class="border-t border-slate-100 pt-4 space-y-2 text-sm max-w-sm ml-auto bg-[#F8FAFC] p-4 rounded-2xl">
                    <?php if ((float)$booking['discount_amount']>0): ?><div class="flex justify-between"><span class="text-slate-500">Promo (<?= e($booking['promo_code']) ?>)</span><span class="font-bold text-emerald-700">-<?= lkr((float)$booking['discount_amount']) ?></span></div><?php endif; ?>
                    <div class="flex justify-between"><span class="text-slate-500">Total</span><span class="font-bold"><?= lkr((float)$booking['total_amount']) ?></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Deposit paid</span><span class="text-emerald-700 font-semibold">-<?= lkr((float)$booking['deposit_amount']) ?></span></div>
                    <div class="flex justify-between border-t border-slate-200 pt-2 mt-2"><span class="font-black text-[#0F172A]">Balance</span><span class="font-black <?= (float)$booking['balance_amount']>0?'text-rose-600':'text-emerald-600' ?>"><?= lkr((float)$booking['balance_amount']) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
