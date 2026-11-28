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
        case 'Operations Coordinator':
            $backUrl = '/staff/operations_coordinator';
            $backLabel = 'Back to Safari Ops';
            break;
        case 'Finance Officer':
            $backUrl = '/staff/finance';
            $backLabel = 'Back to finance desk';
            break;
    }
}

$cancellationPolicy = new \App\Services\CancellationPolicyService();
$cancelPolicy = $cancellationPolicy->canCustomerCancel($booking);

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

        <!-- Flash Messages (success / error / warning / info) -->
        <?php include __DIR__ . '/_flash.php'; ?>

        <!-- Top Navigation & Actions Strip -->
        <div class="flex items-center justify-between">
            <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span><?= e($backLabel) ?></span>
            </a>

            <div class="flex items-center gap-2">
                <?php if (!$isStaffViewer && $cancelPolicy['allowed']): ?>
                    <button type="button" id="openDetailsCancelModalBtn" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-sm transition-all shadow-xs cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        <span>Cancel Stay</span>
                    </button>
                <?php endif; ?>

                <?php if ($invoice): ?>
                    <a href="<?= url('/invoice/' . (int) $invoice['id']) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">receipt</span>
                        <span>View Invoice</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Booking Header Card -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">book_online</span>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Booking <span class="font-mono text-[#C2410C]"><?= e($booking['booking_reference']) ?></span></h1>
                        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold border whitespace-nowrap <?= $statusBadgeClasses((string) $booking['status']) ?>">
                            <?= e(ucwords(str_replace('_', ' ', (string) $booking['status']))) ?>
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 font-medium mt-1">
                        Created on <?= e(format_datetime($booking['created_at'])) ?> &middot; Yala Eco-Luxury Retreat
                    </p>
                </div>
            </div>

            <div class="text-left md:text-right border-t md:border-t-0 pt-3 md:pt-0 border-slate-100">
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Stay Price</div>
                <div class="text-2xl sm:text-3xl font-black text-[#0F172A] mt-0.5 font-display"><?= lkr((float) $booking['total_amount']) ?></div>
            </div>
        </div>

        <!-- 2-Column Info Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            
            <!-- 1. Accommodation Details -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">cottage</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Accommodation &amp; Stay</h3>
                </div>

                <div class="space-y-3.5 text-sm">
                    <?php if ($isStaffViewer): ?>
                        <div class="flex justify-between items-start py-1 border-b border-slate-50">
                            <span class="text-slate-500 font-medium">Guest Name</span>
                            <div class="text-right">
                                <span class="font-bold text-[#0F172A]"><?= e($booking['full_name']) ?></span>
                                <div class="text-xs text-slate-400"><?= e($booking['email']) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Tent Allocated</span>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold px-2.5 py-0.5 rounded-lg bg-slate-900 text-white text-xs">
                                Tent <?= e($booking['tent_number']) ?>
                            </span>
                            <span class="font-bold text-[#0F172A]"><?= e($booking['tent_type_name']) ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Stay Dates</span>
                        <span class="font-bold text-[#0F172A]">
                            <?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?>
                            <span class="text-xs text-slate-400 font-normal ml-1">(<?= nights_between($booking['check_in'], $booking['check_out']) ?> Nights)</span>
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-500 font-medium">Number of Guests</span>
                        <span class="font-bold text-[#0F172A]"><?= (int) $booking['number_of_guests'] ?> Guests</span>
                    </div>
                </div>
            </div>

            <!-- 2. Payment Breakdown -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Payment Breakdown</h3>
                </div>

                <div class="space-y-3.5 text-sm">
                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Total Amount</span>
                        <span class="font-black text-base text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                    </div>

                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                        <div class="flex justify-between items-center py-1 border-b border-slate-50 text-emerald-700 font-bold">
                            <span>Promo Discount (<?= e($booking['promo_code']) ?>)</span>
                            <span>-<?= lkr((float) $booking['discount_amount']) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-between items-center py-1 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Deposit (<?= (int) settings('deposit_percentage', 30) ?>%)</span>
                        <span class="font-bold text-[#0F172A]"><?= lkr((float) $booking['deposit_amount']) ?></span>
                    </div>

                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-500 font-medium">Remaining Balance</span>
                        <span class="font-black text-base <?= (float) $booking['balance_amount'] > 0 ? 'text-[#C2410C]' : 'text-emerald-700' ?>">
                            <?= lkr((float) $booking['balance_amount']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- 3. Safari Excursions -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">explore</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Safari Excursions</h3>
                </div>

                <?php if ($safaris !== []): ?>
                    <div class="space-y-2.5">
                        <?php foreach ($safaris as $s): ?>
                            <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-slate-100 flex items-center justify-between text-sm">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-sm"><?= e($s['package_name']) ?></div>
                                    <div class="text-xs text-slate-500 mt-0.5"><?= e(format_date($s['safari_date'])) ?> &middot; <?= e($s['slot_name']) ?> Slot (<?= e(substr((string) $s['start_time'], 0, 5)) ?> - <?= e(substr((string) $s['end_time'], 0, 5)) ?>)</div>
                                    <?php if (!empty($s['vehicle_name'])): ?>
                                        <div class="text-xs text-emerald-700 font-bold mt-1.5 flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                            <span><?= e($s['vehicle_name']) ?><?php if (!empty($s['license_plate'])): ?> (<?= e($s['license_plate']) ?>)<?php endif; ?></span>
                                            <?php if (!empty($s['driver_name'])): ?>
                                                <span class="text-emerald-900/30">&middot;</span>
                                                <span>Driver: <?= e($s['driver_name']) ?><?php if (!empty($s['driver_phone'])): ?> (<?= e($s['driver_phone']) ?>)<?php endif; ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <span class="px-3 py-1 rounded-xl bg-white border border-slate-200 font-bold text-slate-700 text-xs shadow-2xs shrink-0 self-start sm:self-center">
                                    <?= (int) $s['guest_count'] ?> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-slate-400 text-center py-4">No safari game drives booked for this stay.</p>
                <?php endif; ?>
            </div>

            <!-- 4. Meal Plans -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">restaurant</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Gourmet Meal Plans</h3>
                </div>

                <?php if ($meals !== []): ?>
                    <div class="space-y-2.5">
                        <?php foreach ($meals as $m): ?>
                            <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-slate-100 flex items-center justify-between text-sm">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-sm"><?= e($m['plan_name']) ?></div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        <?= ucfirst(e($m['plan_type'])) ?><?= $m['meal_date'] ? ' &middot; ' . e(format_date($m['meal_date'])) : '' ?>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-xl bg-white border border-slate-200 font-bold text-slate-700 text-xs shadow-2xs">
                                    <?= (int) $m['guest_count'] ?> <?= (int) $m['guest_count'] === 1 ? 'Guest' : 'Guests' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-slate-400 text-center py-4">No meal plans selected for this stay.</p>
                <?php endif; ?>
            </div>

        </div>

        <!-- 5. Registered Guests Roster -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">group</span>
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Registered Guests Roster</h3>
            </div>

            <?php if ($guests !== []): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($guests as $g): ?>
                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-sm space-y-1.5">
                            <div class="font-bold text-[#0F172A] text-base"><?= e($g['full_name']) ?></div>
                            <div class="text-slate-600 font-mono text-xs font-semibold"><?= e($g['document_type']) ?>: <?= e($g['document_number']) ?></div>
                            <div class="text-xs text-slate-400"><?= e($g['nationality']) ?><?= $g['date_of_birth'] ? ' &middot; Born ' . e(format_date($g['date_of_birth'])) : '' ?></div>
                            <?php if ($g['dietary_notes']): ?>
                                <div class="text-amber-700 font-medium text-xs pt-1">Dietary: <?= e($g['dietary_notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-sm text-slate-400 text-center py-4">No guest details recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- 6. Payments & Verification Records -->
        <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                </div>
                <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Payments &amp; Transaction Log</h3>
            </div>

            <?php if ($payments !== []): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-slate-400 uppercase tracking-wider text-xs font-bold border-b border-slate-100 pb-2">
                            <tr>
                                <th class="pb-3 text-left">Payment Type</th>
                                <th class="pb-3 text-left">Method</th>
                                <th class="pb-3 text-right">Amount</th>
                                <th class="pb-3 text-left pl-4">Date</th>
                                <th class="pb-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($payments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="py-3.5 font-bold text-[#0F172A] capitalize"><?= e($p['payment_type']) ?></td>
                                    <td class="py-3.5 capitalize text-slate-600"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="py-3.5 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                    <td class="py-3.5 text-slate-500 pl-4"><?= e(format_date($p['payment_date'])) ?></td>
                                    <td class="py-3.5 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $p['status'] === 'verified' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($p['status'] === 'rejected' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200') ?>">
                                            <?= ucfirst(e($p['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-sm text-slate-400 text-center py-4">No payment transactions recorded yet.</p>
            <?php endif; ?>
        </div>

        <!-- 7. Customer Upload Slip Box (If applicable) -->
        <?php if (!$isStaffViewer && $canUploadSlip): ?>
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-3">
                <h3 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Upload Bank Payment Slip</h3>
                <p class="text-sm text-slate-500">Please upload your bank deposit slip for review (JPG, PNG or PDF, Max 2MB).</p>
                <form method="post" action="<?= url('/booking/' . (int) $booking['id'] . '/upload-slip') ?>" enctype="multipart/form-data" class="space-y-3 pt-2">
                    <?= csrf_field() ?>
                    <input type="file" name="payment_slip" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required
                           class="block w-full text-sm text-slate-600 border border-slate-200 rounded-2xl p-3 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#0F172A] file:text-white hover:file:bg-[#1E293B] file:font-bold">
                    <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold px-6 py-2.5 rounded-full text-sm shadow-md shadow-orange-500/20 transition-all">
                        Upload Slip
                    </button>
                </form>
            </div>
        <?php elseif (!$isStaffViewer && $slipAwaitingVerification): ?>
            <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-2">
                <div class="flex items-center gap-2 text-emerald-600 font-bold text-base">
                    <span class="material-symbols-outlined text-[22px]">task_alt</span>
                    <span>Bank Slip Uploaded</span>
                </div>
                <p class="text-sm text-slate-500">
                    Your deposit slip has been received and is currently awaiting verification by our Finance team.
                </p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php if (!$isStaffViewer && $cancelPolicy['allowed']): ?>
    <!-- Details Cancellation Modal -->
    <div id="details-cancel-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 animate-fade-in">
        <div class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-lg space-y-4 relative">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3.5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">cancel</span>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Cancel Booking</h3>
                        <p class="text-xs text-slate-500 font-medium font-mono"><?= e($booking['booking_reference']) ?></p>
                    </div>
                </div>
                <button type="button" id="details-cancel-close-x" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Summary & Policy Notice -->
            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center text-slate-700">
                    <div>
                        <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Stay Duration</span>
                        <span class="font-bold text-slate-800"><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></span>
                    </div>
                    <div class="text-right">
                        <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Price</span>
                        <span class="font-black text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl border text-xs font-medium space-y-1 <?= e($cancelPolicy['badge_class']) ?>">
                    <div class="font-bold flex items-center gap-1.5 text-xs">
                        <span class="material-symbols-outlined text-[16px]">info</span>
                        <span>Cancellation &amp; Refund Policy</span>
                    </div>
                    <p class="leading-relaxed text-[11px]"><?= e($cancelPolicy['message']) ?></p>
                </div>
            </div>

            <form method="post" action="<?= url('/booking/' . (int) $booking['id'] . '/cancel') ?>" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label for="details_cancellation_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Reason for Cancellation <span class="text-slate-400 font-normal">(Optional)</span>
                    </label>
                    <textarea id="details_cancellation_reason" name="cancellation_reason" rows="2"
                              class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:border-[#F68A1E] focus:ring-1 focus:ring-[#F68A1E] focus:outline-none placeholder:text-slate-400 text-slate-700 transition-colors"
                              placeholder="e.g., Change in travel plans, medical emergency, reschedule..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                    <button type="button" id="details-cancel-keep-btn"
                            class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition-colors cursor-pointer">
                        Keep Booking
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-all cursor-pointer inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">check_circle</span>
                        <span>Confirm Cancellation</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('details-cancel-modal');
        var openBtn = document.getElementById('openDetailsCancelModalBtn');
        var closeX = document.getElementById('details-cancel-close-x');
        var keepBtn = document.getElementById('details-cancel-keep-btn');

        function closeModal() {
            if (modal) modal.classList.add('hidden');
        }
        function openModal() {
            if (modal) modal.classList.remove('hidden');
        }

        if (openBtn) openBtn.addEventListener('click', openModal);
        if (closeX) closeX.addEventListener('click', closeModal);
        if (keepBtn) keepBtn.addEventListener('click', closeModal);
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        }
    });
    </script>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>