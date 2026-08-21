<?php
/**
 * Modern & Cohesive Booking Details View
 * Primary Brand Color: #F68A1E (Sunset Orange / Warm Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 * Web-Based Glamping and Wildlife Safari Trip Management System (Yala, Sri Lanka)
 */
include __DIR__ . '/../layouts/header.php';

$backUrl = '/dashboard';
$backLabel = 'Back to my bookings';
if ($isStaffViewer) {
    $backLabel = 'Back to all bookings';
    switch (auth_role()) {
        case 'System Administrator':
            $backUrl = '/admin/bookings';
            $backLabel = 'Back to all bookings';
            break;
        case 'Front Office Officer':
            $backUrl = '/staff/front_office';
            $backLabel = 'Back to front office';
            break;
        case 'Safari Manager':
            $backUrl = '/staff/safari_manager';
            $backLabel = 'Back to safari manager';
            break;
        case 'Finance Officer':
            $backUrl = '/staff/finance';
            $backLabel = 'Back to finance desk';
            break;
    }
}

// Status badge styling helper
$statusBadgeClasses = static function (string $status): string {
    $map = [
        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200 font-bold',
        'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200 font-bold',
        'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA] font-bold',
        'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200 font-bold',
        'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200 font-bold',
        'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200 font-bold',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
        'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200 font-medium',
        'completed' => 'bg-slate-100 text-slate-700 border-slate-200 font-medium',
    ];
    return $map[$status] ?? 'bg-slate-50 text-slate-700 border-slate-200 font-medium';
};
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-6 text-[#0F172A] relative overflow-hidden">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 relative z-10">

        <!-- Top Navigation & Actions Strip -->
        <div class="flex items-center justify-between">
            <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span><?= e($backLabel) ?></span>
            </a>

            <?php if ($invoice): ?>
                <a href="<?= url('/invoice/' . (int) $invoice['id']) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">receipt</span>
                    <span>View Invoice</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Booking Header Card -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">book_online</span>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Booking <span class="font-mono text-[#C2410C]"><?= e($booking['booking_reference']) ?></span></h1>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs border whitespace-nowrap <?= $statusBadgeClasses((string) $booking['status']) ?>">
                            <?= e(ucwords(str_replace('_', ' ', (string) $booking['status']))) ?>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">
                        Created on <?= e(format_datetime($booking['created_at'])) ?> &middot; Yala Eco-Luxury Retreat
                    </p>
                </div>
            </div>

            <div class="text-left md:text-right border-t md:border-t-0 pt-3 md:pt-0 border-slate-100">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Stay Price</div>
                <div class="text-2xl font-black text-[#0F172A] mt-0.5"><?= lkr((float) $booking['total_amount']) ?></div>
            </div>
        </div>

        <!-- 2-Column Info Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            
            <!-- 1. Accommodation Details -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cottage</span>
                    </div>
                    <h3 class="text-base font-black text-[#0F172A]">Accommodation &amp; Stay</h3>
                </div>

                <div class="space-y-3 text-xs">
                    <?php if ($isStaffViewer): ?>
                        <div class="flex justify-between items-start py-1 border-b border-slate-50">
                            <span class="text-slate-400 font-medium">Guest Name</span>
                            <div class="text-right">
                                <span class="font-bold text-[#0F172A]"><?= e($booking['full_name']) ?></span>
                                <div class="text-[11px] text-slate-400"><?= e($booking['email']) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-400 font-medium">Tent Allocated</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-bold px-2 py-0.5 rounded-lg bg-slate-900 text-white text-[11px]">
                                Tent <?= e($booking['tent_number']) ?>
                            </span>
                            <span class="font-bold text-[#0F172A]"><?= e($booking['tent_type_name']) ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-400 font-medium">Stay Dates</span>
                        <span class="font-bold text-[#0F172A]">
                            <?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?>
                            <span class="text-[11px] text-slate-400 font-normal ml-1">(<?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights)</span>
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-400 font-medium">Number of Guests</span>
                        <span class="font-bold text-[#0F172A]"><?= (int) $booking['number_of_guests'] ?> Guests</span>
                    </div>
                </div>
            </div>

            <!-- 2. Payment Breakdown -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                    </div>
                    <h3 class="text-base font-black text-[#0F172A]">Payment Breakdown</h3>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-400 font-medium">Total Amount</span>
                        <span class="font-black text-sm text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                    </div>

                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                        <div class="flex justify-between items-center py-1 border-b border-slate-50 text-emerald-700 font-bold">
                            <span>Promo Discount (<?= e($booking['promo_code']) ?>)</span>
                            <span>-<?= lkr((float) $booking['discount_amount']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-400 font-medium">Deposit (<?= (int) settings('deposit_percentage', 30) ?>%)</span>
                        <span class="font-bold text-[#0F172A]"><?= lkr((float) $booking['deposit_amount']) ?></span>
                    </div>

                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-400 font-medium">Remaining Balance</span>
                        <span class="font-black text-sm <?= (float) $booking['balance_amount'] > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?>">
                            <?= lkr((float) $booking['balance_amount']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Safari Excursions -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">explore</span>
                    </div>
                    <h3 class="text-base font-black text-[#0F172A]">Safari Excursions</h3>
                </div>

                <?php if ($safaris !== []): ?>
                    <div class="space-y-2.5">
                        <?php foreach ($safaris as $s): ?>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-[#0F172A]"><?= e($s['package_name']) ?></div>
                                    <div class="text-[11px] text-slate-400"><?= e(format_date($s['safari_date'])) ?> &middot; <?= e($s['slot_name']) ?> Slot</div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-bold text-slate-700 text-[11px]">
                                    <?= (int) $s['guest_count'] ?> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 text-center py-4">No safari game drives booked for this stay.</p>
                <?php endif; ?>
            </div>

            <!-- 4. Meal Plans -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">restaurant</span>
                    </div>
                    <h3 class="text-base font-black text-[#0F172A]">Gourmet Meal Plans</h3>
                </div>

                <?php if ($meals !== []): ?>
                    <div class="space-y-2.5">
                        <?php foreach ($meals as $m): ?>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 flex items-center justify-between text-xs">
                                <div>
                                    <div class="font-bold text-[#0F172A]"><?= e($m['plan_name']) ?></div>
                                    <div class="text-[11px] text-slate-400">
                                        <?= ucfirst(e($m['plan_type'])) ?><?= $m['meal_date'] ? ' &middot; ' . e(format_date($m['meal_date'])) : '' ?>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 font-bold text-slate-700 text-[11px]">
                                    <?= (int) $m['guest_count'] ?> <?= (int) $m['guest_count'] === 1 ? 'Guest' : 'Guests' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-slate-400 text-center py-4">No meal plans selected for this stay.</p>
                <?php endif; ?>
            </div>

        </div>

        <!-- 5. Registered Guests Roster -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                </div>
                <h3 class="text-base font-black text-[#0F172A]">Registered Guests Roster</h3>
            </div>

            <?php if ($guests !== []): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($guests as $g): ?>
                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-xs space-y-1">
                            <div class="font-bold text-[#0F172A] text-sm"><?= e($g['full_name']) ?></div>
                            <div class="text-slate-500 font-mono"><?= e($g['document_type']) ?>: <?= e($g['document_number']) ?></div>
                            <div class="text-slate-400"><?= e($g['nationality']) ?><?= $g['date_of_birth'] ? ' &middot; Born ' . e(format_date($g['date_of_birth'])) : '' ?></div>
                            <?php if ($g['dietary_notes']): ?>
                                <div class="text-amber-700 font-medium pt-1">Dietary: <?= e($g['dietary_notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-xs text-slate-400 text-center py-4">No guest details recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- 6. Payments & Verification Records -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                </div>
                <h3 class="text-base font-black text-[#0F172A]">Payments &amp; Transaction Log</h3>
            </div>

            <?php if ($payments !== []): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="text-left text-slate-400 uppercase tracking-wider font-bold border-b border-slate-100 pb-2">
                            <tr>
                                <th class="pb-2.5">Payment Type</th>
                                <th class="pb-2.5">Method</th>
                                <th class="pb-2.5 text-right">Amount</th>
                                <th class="pb-2.5">Date</th>
                                <th class="pb-2.5 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($payments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="py-3 font-bold text-[#0F172A] capitalize"><?= e($p['payment_type']) ?></td>
                                    <td class="py-3 capitalize"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="py-3 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                    <td class="py-3 text-slate-500"><?= e(format_date($p['payment_date'])) ?></td>
                                    <td class="py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border <?= $p['status'] === 'verified' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($p['status'] === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200') ?>">
                                            <?= ucfirst(e($p['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-xs text-slate-400 text-center py-4">No payment transactions recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- 7. Customer Upload Slip Box (If applicable) -->
        <?php if (!$isStaffViewer && $canUploadSlip): ?>
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-3">
                <h3 class="text-base font-black text-[#0F172A]">Upload Bank Payment Slip</h3>
                <p class="text-xs text-slate-500">Please upload your bank deposit slip for review (JPG, PNG or PDF, Max 2MB).</p>
                <form method="post" action="<?= url('/booking/' . (int) $booking['id'] . '/upload-slip') ?>" enctype="multipart/form-data" class="space-y-3 pt-2">
                    <?= csrf_field() ?>
                    <input type="file" name="payment_slip" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required
                           class="block w-full text-xs text-slate-600 border border-slate-200 rounded-2xl p-3 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#0F172A] file:text-white hover:file:bg-[#1E293B] file:font-bold">
                    <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold px-6 py-2.5 rounded-full text-xs shadow-md shadow-orange-500/20 transition-all">
                        Upload Slip
                    </button>
                </form>
            </div>
        <?php elseif (!$isStaffViewer && $slipAwaitingVerification): ?>
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-2">
                <div class="flex items-center gap-2 text-emerald-600 font-bold text-sm">
                    <span class="material-symbols-outlined text-[20px]">task_alt</span>
                    <span>Bank Slip Uploaded</span>
                </div>
                <p class="text-xs text-slate-500">
                    Your deposit slip has been received and is currently awaiting verification by our Finance team.
                </p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>