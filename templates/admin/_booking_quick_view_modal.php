<?php
/**
 * Admin Booking Quick View Modal Content
 * Rendered via AJAX when clicking 'View' on Admin Bookings table
 */

$statusBadgeMap = [
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200',
    'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'payment_slip_uploaded' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
    'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
];
$statusBadge = $statusBadgeMap[$booking['status']] ?? 'bg-slate-100 text-slate-700 border-slate-200';
?>

<div class="space-y-5">
    
    <!-- Top Summary Banner -->
    <div class="bg-[#0F172A] text-white p-5 sm:p-6 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-[#F68A1E] shrink-0">
                <span class="material-symbols-outlined text-[24px]">confirmation_number</span>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-base sm:text-lg font-black text-white"><?= e($booking['booking_reference']) ?></span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-extrabold capitalize border <?= $statusBadge ?>">
                        <?= e(str_replace('_', ' ', $booking['status'])) ?>
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Reserved on <?= e(format_datetime($booking['created_at'])) ?>
                </p>
            </div>
        </div>

        <div class="text-left sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-white/10">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">Total Stay Price</span>
            <span class="text-xl sm:text-2xl font-black text-[#F68A1E] font-display"><?= lkr((float) $booking['total_amount']) ?></span>
            <?php if ((float)($booking['balance_amount'] ?? 0) > 0 && !in_array($booking['status'], ['cancelled', 'pre_booking'], true)): ?>
                <span class="text-[11px] text-amber-300 font-bold block mt-0.5">Due: <?= lkr((float) $booking['balance_amount']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2-Column Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- 1. Customer & Guest Details -->
        <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-2xl p-4 space-y-3">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-xs uppercase tracking-wider pb-2 border-b border-slate-200">
                <span class="material-symbols-outlined text-[#F68A1E] text-[17px]">person</span>
                <span>Customer Profile</span>
            </div>
            
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Guest Name:</span>
                    <span class="font-bold text-slate-900"><?= e($user['full_name'] ?? 'N/A') ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Email:</span>
                    <span class="font-semibold text-slate-800"><?= e($user['email'] ?? 'N/A') ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Phone:</span>
                    <span class="font-semibold text-slate-800"><?= e($user['phone'] ?? $customer['phone'] ?? '—') ?></span>
                </div>
                <?php if (!empty($customer['nationality'])): ?>
                    <div class="flex justify-between">
                        <span class="text-slate-500 font-medium">Nationality:</span>
                        <span class="font-semibold text-slate-800"><?= e($customer['nationality']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($customer['passport_number'])): ?>
                    <div class="flex justify-between">
                        <span class="text-slate-500 font-medium">Passport/ID:</span>
                        <span class="font-mono font-bold text-slate-800"><?= e($customer['passport_number']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($guests)): ?>
                    <div class="pt-2 border-t border-slate-200">
                        <span class="text-slate-500 font-medium block mb-1">Additional Guests (<?= count($guests) ?>):</span>
                        <div class="space-y-1">
                            <?php foreach ($guests as $g): ?>
                                <div class="text-[11px] text-slate-700 bg-white px-2 py-1 rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="font-bold"><?= e($g['full_name']) ?></span>
                                    <span class="text-slate-400"><?= e($g['guest_type'] ?? 'Adult') ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 2. Accommodation & Stay Schedule -->
        <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-2xl p-4 space-y-3">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-xs uppercase tracking-wider pb-2 border-b border-slate-200">
                <span class="material-symbols-outlined text-[#F68A1E] text-[17px]">cabin</span>
                <span>Accommodation &amp; Stay</span>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 font-medium">Assigned Tent:</span>
                    <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-0.5 rounded-lg bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                        Tent <?= e($tent['tent_number'] ?? '—') ?>
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Suite Category:</span>
                    <span class="font-bold text-slate-900"><?= e($tentType['name'] ?? 'Luxury Tent') ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Stay Dates:</span>
                    <span class="font-bold text-slate-900"><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Duration:</span>
                    <span class="font-semibold text-slate-800"><?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights &bull; <?= (int) $booking['number_of_guests'] ?> Guest<?= (int)$booking['number_of_guests'] > 1 ? 's' : '' ?></span>
                </div>
                <div class="pt-2 border-t border-slate-200 flex flex-wrap gap-1.5 text-[11px]">
                    <?php if (!empty($tentType['has_ac'])): ?>
                        <span class="bg-white border border-slate-200 px-2 py-0.5 rounded-full font-semibold text-slate-700">❄️ AC</span>
                    <?php endif; ?>
                    <?php if (!empty($tentType['has_private_bath'])): ?>
                        <span class="bg-white border border-slate-200 px-2 py-0.5 rounded-full font-semibold text-slate-700">🚿 Private Bath</span>
                    <?php endif; ?>
                    <?php if (!empty($tentType['has_private_pool'])): ?>
                        <span class="bg-sky-50 border border-sky-200 px-2 py-0.5 rounded-full font-semibold text-sky-700">🏊 Private Pool</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Safari Game Drives Operations -->
    <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-2xl p-4 space-y-3">
        <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-xs uppercase tracking-wider">
                <span class="material-symbols-outlined text-[#F68A1E] text-[17px]">explore</span>
                <span>Safari Game Drives (<?= count($safaris) ?>)</span>
            </div>
            <?php if (!empty($safaris)): ?>
                <a href="<?= url('/admin/dispatch/assign/' . (int) $booking['id']) ?>" class="text-[11px] font-bold text-[#F68A1E] hover:underline flex items-center gap-1">
                    <span>Dispatch Center</span>
                    <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($safaris)): ?>
            <div class="text-xs text-slate-400 font-medium py-1.5 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-300 text-[18px]">bed</span>
                <span>No safari tours booked for this stay (Accommodation Only).</span>
            </div>
        <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($safaris as $s): ?>
                    <?php 
                    $isAssigned = !empty($s['vehicle_id']) || in_array($s['status'] ?? '', ['assigned', 'ready', 'in_progress', 'completed'], true);
                    ?>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                        <div>
                            <div class="font-bold text-slate-900 text-xs"><?= e($s['package_name'] ?? 'Game Drive') ?></div>
                            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2">
                                <span>📅 <?= e(format_date($s['safari_date'])) ?></span>
                                <span>&bull;</span>
                                <span>⏰ <?= e($s['slot_name'] ?? 'Morning') ?> (<?= e(substr($s['start_time'] ?? '', 0, 5)) ?> - <?= e(substr($s['end_time'] ?? '', 0, 5)) ?>)</span>
                                <span>&bull;</span>
                                <span>👥 <?= (int) $s['guest_count'] ?> Guests</span>
                            </div>
                        </div>

                        <div>
                            <?php if ($isAssigned): ?>
                                <div class="flex flex-col sm:items-end">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                        <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                        <span><?= e($s['vehicle_name'] ?? 'Jeep Assigned') ?><?php if (!empty($s['license_plate'])): ?> <span class="font-mono text-[10px] text-emerald-800">(<?= e($s['license_plate']) ?>)</span><?php endif; ?></span>
                                    </span>
                                    <?php if (!empty($s['driver_name'])): ?>
                                        <span class="text-[10px] text-slate-500 font-semibold mt-0.5">Driver: <?= e($s['driver_name']) ?><?php if (!empty($s['driver_phone'])): ?> (<?= e($s['driver_phone']) ?>)<?php endif; ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>Pending Jeep Allocation</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- 4. Dining & Payment Status Summary Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Meals Card -->
        <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-2xl p-4 space-y-2.5">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-xs uppercase tracking-wider pb-2 border-b border-slate-200">
                <span class="material-symbols-outlined text-[#F68A1E] text-[17px]">restaurant</span>
                <span>Meal Plans (<?= count($meals) ?>)</span>
            </div>

            <?php if (empty($meals)): ?>
                <p class="text-xs text-slate-400 py-1">Room only (no meal plan package selected).</p>
            <?php else: ?>
                <div class="space-y-1.5">
                    <?php foreach ($meals as $m): ?>
                        <div class="bg-white p-2.5 rounded-xl border border-slate-200 text-xs flex items-center justify-between">
                            <div>
                                <span class="font-bold text-slate-900"><?= e($m['name'] ?? 'Meal Plan') ?></span>
                                <span class="text-[11px] text-slate-500 block"><?= e(format_date($m['meal_date'] ?? '')) ?> &bull; <?= (int)$m['guest_count'] ?> Guests</span>
                            </div>
                            <span class="text-xs font-black text-slate-900"><?= lkr((float)($m['total_price'] ?? 0)) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Payments Card -->
        <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-2xl p-4 space-y-2.5">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <div class="flex items-center gap-2 text-slate-900 font-extrabold text-xs uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[#F68A1E] text-[17px]">payments</span>
                    <span>Payments &amp; Invoices</span>
                </div>
                <?php if ($invoice): ?>
                    <a href="<?= url('/invoice/' . (int) $invoice['id']) ?>" target="_blank" class="text-[11px] font-bold text-[#F68A1E] hover:underline flex items-center gap-1">
                        <span>Invoice #<?= e($invoice['invoice_number']) ?></span>
                        <span class="material-symbols-outlined text-[13px]">open_in_new</span>
                    </a>
                <?php endif; ?>
            </div>

            <?php
            $totalAmount = (float) ($booking['total_amount'] ?? 0);
            $balanceAmount = (float) ($booking['balance_amount'] ?? 0);
            $paidAmount = (float) ($booking['paid_amount'] ?? max(0.0, $totalAmount - $balanceAmount));
            ?>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Total Amount:</span>
                    <span class="font-black text-slate-900"><?= lkr($totalAmount) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Paid So Far:</span>
                    <span class="font-bold text-emerald-700"><?= lkr($paidAmount) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Balance Remaining:</span>
                    <span class="font-bold <?= $balanceAmount > 0 ? 'text-amber-700' : 'text-slate-600' ?>">
                        <?= lkr($balanceAmount) ?>
                    </span>
                </div>
                
                <?php if (!empty($payments)): ?>
                    <div class="pt-2 border-t border-slate-200 space-y-1">
                        <span class="text-slate-500 font-medium text-[11px] block">Transactions (<?= count($payments) ?>):</span>
                        <?php foreach ($payments as $p): ?>
                            <div class="bg-white p-2 rounded-lg border border-slate-200 text-[11px] flex items-center justify-between">
                                <div>
                                    <span class="font-bold text-slate-800 capitalize"><?= e(str_replace('_', ' ', $p['payment_method'] ?? 'Bank Transfer')) ?></span>
                                    <span class="text-slate-400 block"><?= e(format_datetime($p['created_at'] ?? 'now')) ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="font-black text-slate-900 block"><?= lkr((float)$p['amount']) ?></span>
                                    <span class="text-[10px] font-bold uppercase <?= $p['status'] === 'verified' ? 'text-emerald-600' : 'text-amber-600' ?>"><?= e($p['status']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>
