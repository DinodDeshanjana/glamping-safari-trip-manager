<?php
/**
 * Modern Finance Booking Details View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$bookingStatusBadges = [
    'pre_booking' => 'bg-slate-100 text-slate-700 border-slate-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200/80',
    'payment_slip_uploaded' => 'bg-sky-50 text-sky-800 border-sky-200/80',
    'payment_verified' => 'bg-teal-50 text-teal-800 border-teal-200/80',
    'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
    'checked_in' => 'bg-indigo-50 text-indigo-800 border-indigo-200/80',
    'checked_out' => 'bg-purple-50 text-purple-800 border-purple-200/80',
    'completed' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/80',
];

$paymentStatusBadges = [
    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'verified' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$slipIsImage = static function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};

$hasPendingSlip = false;
$pendingPaymentItem = null;
foreach ($payments as $p) {
    if ($p['status'] === 'pending') {
        $hasPendingSlip = true;
        $pendingPaymentItem = $p;
        break;
    }
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="space-y-1.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1 text-xs font-bold text-[#F68A1E] hover:text-[#C2410C] transition-colors">
                    <span class="material-symbols-outlined text-[14px]">arrow_back</span>
                    <span>Back to Finance Dashboard</span>
                </a>
                <div class="flex flex-wrap items-center gap-3 mt-1">
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">
                        Booking <?= e($booking['booking_reference']) ?>
                    </h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold border <?= $bookingStatusBadges[$booking['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                        <span class="w-2 h-2 rounded-full <?= in_array($booking['status'], ['confirmed', 'completed']) ? 'bg-emerald-500' : (in_array($booking['status'], ['payment_slip_uploaded', 'payment_pending']) ? 'bg-[#F68A1E]' : 'bg-slate-400') ?>"></span>
                        <span class="capitalize"><?= e(str_replace('_', ' ', $booking['status'])) ?></span>
                    </span>
                </div>
                <p class="text-xs text-slate-500 font-medium">
                    Created on <?= e(format_date($booking['created_at'])) ?> &bull; Customer: <strong class="text-slate-700"><?= e($booking['full_name']) ?></strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <?php if ($hasPendingSlip): ?>
                    <a href="<?= url('/staff/finance/pending') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] font-bold text-xs hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                        <span>Pending Queue</span>
                    </a>
                <?php endif; ?>
                <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">history</span>
                    <span>Payment History</span>
                </a>
                <a href="<?= url('/staff/finance/refund/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">currency_exchange</span>
                    <span>Issue Refund</span>
                </a>
            </div>
        </div>

        <!-- Pending Bank Slip Quick Action Banner (if awaiting verification) -->
        <?php if ($hasPendingSlip && $pendingPaymentItem): ?>
            <div data-reveal class="bg-linear-to-r from-amber-500/10 via-[#FFF7ED] to-white rounded-3xl p-6 border-2 border-[#FED7AA] shadow-[0_8px_30px_rgba(246,138,30,0.08)]">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] animate-ping"></span>
                            <span class="text-xs font-extrabold text-[#C2410C] uppercase tracking-wider">Deposit Verification Required</span>
                        </div>
                        <h3 class="text-lg font-black text-[#0F172A] font-display">
                            Bank Transfer Slip Uploaded &mdash; <?= lkr((float) $pendingPaymentItem['amount']) ?>
                        </h3>
                        <p class="text-xs text-slate-600 font-medium max-w-2xl">
                            A deposit payment slip of <strong><?= lkr((float) $pendingPaymentItem['amount']) ?></strong> was uploaded on <?= e(format_date($pendingPaymentItem['evidence_uploaded_at'])) ?> and is waiting for your review.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <?php if ($pendingPaymentItem['evidence_path']): ?>
                            <a href="<?= url('/staff/finance/slip/' . (int) $pendingPaymentItem['id']) ?>" target="_blank" rel="noopener"
                               data-slip-modal data-slip-type="<?= $slipIsImage($pendingPaymentItem) ? 'image' : 'pdf' ?>"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-100 text-[#0F172A] font-bold text-xs border border-[#E2E8F0] shadow-xs transition-all">
                                <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">visibility</span>
                                <span>Inspect Slip</span>
                            </a>
                        <?php endif; ?>

                        <!-- Quick Verify Button -->
                        <form method="post" action="<?= url('/staff/finance/verify/' . (int) $pendingPaymentItem['id']) ?>" class="inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 hover:scale-105 active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                <span>Verify &amp; Confirm Booking</span>
                            </button>
                        </form>

                        <a href="<?= url('/staff/finance/pending') ?>" class="inline-flex items-center gap-1 px-3 py-2 text-xs font-bold text-slate-500 hover:text-rose-600 transition-colors">
                            <span>More Options / Reject &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- 3 Top Overview Cards (Customer, Accommodation, Pricing) -->
        <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Card 1: Customer Profile -->
            <div data-reveal class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-sm">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-[#0F172A] font-display">Customer Profile</h2>
                            <p class="text-[11px] text-slate-400 font-medium">Guest primary contact details</p>
                        </div>
                    </div>
                </div>

                <dl class="text-xs divide-y divide-slate-100/80 space-y-0">
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Full Name</dt>
                        <dd class="font-bold text-[#0F172A] text-right"><?= e($booking['full_name']) ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Email Address</dt>
                        <dd class="font-semibold text-slate-700 text-right break-all">
                            <a href="mailto:<?= e($booking['email']) ?>" class="text-[#F68A1E] hover:underline"><?= e($booking['email']) ?></a>
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Phone Number</dt>
                        <dd class="font-semibold text-[#0F172A] text-right"><?= $booking['phone'] ? e($booking['phone']) : '<span class="text-slate-300">&mdash;</span>' ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Nationality</dt>
                        <dd class="font-semibold text-[#0F172A] text-right"><?= $customer && $customer['nationality'] ? e($customer['nationality']) : '<span class="text-slate-300">&mdash;</span>' ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Passport / NIC</dt>
                        <dd class="font-semibold text-[#0F172A] text-right font-mono"><?= $customer && $customer['passport_number'] ? e($customer['passport_number']) : '<span class="text-slate-300">&mdash;</span>' ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Billing Address</dt>
                        <dd class="font-semibold text-[#0F172A] text-right max-w-[200px] truncate"><?= $customer && $customer['address'] ? e($customer['address']) : '<span class="text-slate-300">&mdash;</span>' ?></dd>
                    </div>
                </dl>
            </div>

            <!-- Card 2: Accommodation -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center font-bold text-sm border border-[#FED7AA]/50">
                            <span class="material-symbols-outlined text-[20px]">cabin</span>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-[#0F172A] font-display">Accommodation</h2>
                            <p class="text-[11px] text-slate-400 font-medium">Glamping tent &amp; stay dates</p>
                        </div>
                    </div>
                </div>

                <dl class="text-xs divide-y divide-slate-100/80 space-y-0">
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Assigned Tent</dt>
                        <dd class="font-bold text-[#0F172A] text-right">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-800 font-mono font-bold mr-1"><?= e($booking['tent_number']) ?></span>
                            <span><?= e($booking['tent_type_name']) ?></span>
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Tent Capacity</dt>
                        <dd class="font-semibold text-[#0F172A] text-right"><?= (int) $booking['capacity'] ?> Guests Max</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Check-in Date</dt>
                        <dd class="font-bold text-[#0F172A] text-right">
                            <?= e(format_date($booking['check_in'])) ?> <span class="text-[10px] text-slate-400 font-normal">(2:00 PM)</span>
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Check-out Date</dt>
                        <dd class="font-bold text-[#0F172A] text-right">
                            <?= e(format_date($booking['check_out'])) ?> <span class="text-[10px] text-slate-400 font-normal">(11:00 AM)</span>
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-2">
                        <dt class="text-slate-400 font-medium">Total Staying Guests</dt>
                        <dd class="font-bold text-[#C2410C] text-right"><?= (int) $booking['number_of_guests'] ?> Guest<?= (int) $booking['number_of_guests'] > 1 ? 's' : '' ?></dd>
                    </div>
                </dl>
            </div>

            <!-- Card 3: Pricing Summary -->
            <div data-reveal data-reveal-delay="200" class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm border border-emerald-200/50">
                            <span class="material-symbols-outlined text-[20px]">payments</span>
                        </div>
                        <div>
                            <h2 class="text-sm font-black text-[#0F172A] font-display">Pricing Breakdown</h2>
                            <p class="text-[11px] text-slate-400 font-medium">Financial breakdown &amp; deposit</p>
                        </div>
                    </div>
                </div>

                <dl class="text-xs divide-y divide-slate-100/80 space-y-0">
                    <div class="py-2.5 flex justify-between items-center gap-2">
                        <dt class="text-slate-500 font-medium">Total Booking Value</dt>
                        <dd class="font-black text-sm text-[#0F172A] text-right font-display"><?= lkr($booking['total_amount']) ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center gap-2 bg-[#FFF7ED]/30 px-2 -mx-2 rounded-xl">
                        <dt class="text-[#C2410C] font-bold">Required Deposit (30%)</dt>
                        <dd class="font-black text-sm text-[#C2410C] text-right font-display"><?= lkr($booking['deposit_amount']) ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center gap-2">
                        <dt class="text-slate-500 font-medium">Remaining Balance Due</dt>
                        <dd class="font-bold text-right <?= (float) $booking['balance_amount'] > 0 ? 'text-rose-600' : 'text-emerald-600' ?>">
                            <?= lkr($booking['balance_amount']) ?>
                        </dd>
                    </div>
                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                        <div class="py-2.5 flex justify-between items-center gap-2 text-emerald-700">
                            <dt class="font-medium flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">sell</span>
                                <span>Discount Applied (<?= e($booking['promo_code']) ?>)</span>
                            </dt>
                            <dd class="font-bold text-right">-<?= lkr($booking['discount_amount']) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <!-- Safari Bookings Table (if any) -->
        <?php if ($safaris !== []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/30 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Safari Game Drives (<?= count($safaris) ?>)</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-left border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Date</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Time Slot</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Package</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-right">Guests</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Assigned Guide</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Assigned Vehicle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($safaris as $s): ?>
                                <tr class="hover:bg-[#FFFBF5]/40 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0F172A]"><?= e(format_date($s['safari_date'])) ?></td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-bold text-slate-800"><?= e($s['slot_name']) ?></span>
                                        <span class="text-[11px] text-slate-400 ml-1">(<?= e(substr((string) $s['start_time'], 0, 5)) ?> - <?= e(substr((string) $s['end_time'], 0, 5)) ?>)</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-[#C2410C]"><?= e($s['package_name']) ?></td>
                                    <td class="px-5 py-3.5 text-right font-bold text-slate-800"><?= (int) $s['guest_count'] ?></td>
                                    <td class="px-5 py-3.5 capitalize">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700"><?= e($s['status']) ?></span>
                                    </td>
                                    <td class="px-5 py-3.5 font-medium text-slate-700"><?= $s['guide_name'] ? e($s['guide_name']) : '<span class="text-slate-300">Unassigned</span>' ?></td>
                                    <td class="px-5 py-3.5 font-medium text-slate-700"><?= $s['vehicle_name'] ? e($s['vehicle_name']) : '<span class="text-slate-300">Unassigned</span>' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Meal Bookings Table (if any) -->
        <?php if ($meals !== []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/30 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Dining &amp; Meal Plans (<?= count($meals) ?>)</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-left border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Date</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Meal Plan</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Service Type</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-right">Guests</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($meals as $m): ?>
                                <tr class="hover:bg-[#FFFBF5]/40 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0F172A]"><?= $m['meal_date'] ? e(format_date($m['meal_date'])) : 'Daily (All Stay)' ?></td>
                                    <td class="px-5 py-3.5 font-bold text-[#C2410C]"><?= e($m['plan_name']) ?></td>
                                    <td class="px-5 py-3.5 capitalize font-medium text-slate-700"><?= e(str_replace('_', ' ', $m['plan_type'])) ?></td>
                                    <td class="px-5 py-3.5 text-right font-bold text-slate-800"><?= (int) $m['guest_count'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Guest List Section -->
        <?php if ($guests !== []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/30 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Registered Guest List (<?= count($guests) ?>)</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-left border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Full Legal Name</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Identification Document</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Nationality</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Date of Birth</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Special Dietary Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($guests as $g): ?>
                                <tr class="hover:bg-[#FFFBF5]/40 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0F172A]"><?= e($g['full_name']) ?></td>
                                    <td class="px-5 py-3.5 font-mono text-slate-700">
                                        <?= e($g['document_type']) ?><?= $g['document_number'] ? ': <span class="font-bold text-[#0F172A]">' . e($g['document_number']) . '</span>' : '' ?>
                                    </td>
                                    <td class="px-5 py-3.5 font-medium text-slate-700"><?= $g['nationality'] ? e($g['nationality']) : '<span class="text-slate-300">&mdash;</span>' ?></td>
                                    <td class="px-5 py-3.5 font-medium text-slate-700"><?= $g['date_of_birth'] ? e(format_date($g['date_of_birth'])) : '<span class="text-slate-300">&mdash;</span>' ?></td>
                                    <td class="px-5 py-3.5 font-semibold text-[#C2410C]"><?= $g['dietary_notes'] ? e($g['dietary_notes']) : '<span class="text-slate-300 font-normal">&mdash;</span>' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Payment History Table -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/30 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                    <h3 class="font-black text-sm text-[#0F172A]">Payment &amp; Bank Slip Audit Trail (<?= count($payments) ?>)</h3>
                </div>
            </div>

            <?php if ($payments === []): ?>
                <div class="p-12 text-center text-slate-400 text-xs font-medium">
                    No payment records or bank transfer slips uploaded for this booking.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-left border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Type</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Payment Method</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-right">Amount</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Payment Date</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider">Evidence Slip</th>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($payments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/40 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0F172A] capitalize"><?= e($p['payment_type']) ?></td>
                                    <td class="px-5 py-3.5 font-medium text-slate-700 capitalize"><?= e(str_replace('_', ' ', $p['payment_method'])) ?></td>
                                    <td class="px-5 py-3.5 text-right font-black text-[#0F172A] font-display text-sm <?= $p['payment_type'] === 'refund' ? 'text-rose-600' : '' ?>"><?= lkr($p['amount']) ?></td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold border <?= $paymentStatusBadges[$p['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                            <span class="w-1.5 h-1.5 rounded-full <?= $p['status'] === 'verified' ? 'bg-emerald-500' : ($p['status'] === 'pending' ? 'bg-[#F68A1E]' : 'bg-rose-500') ?>"></span>
                                            <span class="capitalize"><?= e($p['status']) ?></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 font-medium text-slate-600"><?= $p['payment_date'] ? e(format_date($p['payment_date'])) : '&mdash;' ?></td>
                                    <td class="px-5 py-3.5">
                                        <?php if ($p['evidence_path']): ?>
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                               data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                               class="inline-flex items-center gap-1 text-xs bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold px-2.5 py-1 rounded-xl border border-slate-200 hover:border-[#FED7AA] transition-all">
                                                <span class="material-symbols-outlined text-[14px]">attach_file</span>
                                                <span>View Slip</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-slate-300">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <?php if ($p['status'] === 'pending'): ?>
                                            <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-[11px] shadow-xs transition-all">
                                                    Verify
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-slate-400 font-medium text-[11px]">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Invoice Card (if issued) -->
        <?php if ($invoice): ?>
            <div data-reveal class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-emerald-600">receipt</span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Invoice <?= e($invoice['invoice_number']) ?></h3>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">
                        Issued on <?= e(format_date($invoice['invoice_date'])) ?> &bull; Total <?= lkr($invoice['total_amount']) ?> + Tax <?= lkr($invoice['tax_amount']) ?> &bull; Status: <strong class="capitalize text-emerald-700"><?= e($invoice['status']) ?></strong>
                    </p>
                </div>
                <a href="<?= url('/staff/finance/invoice/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-xs transition-all shrink-0">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>View Official Invoice</span>
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
<?php include __DIR__ . '/_slip_modal.php'; ?>