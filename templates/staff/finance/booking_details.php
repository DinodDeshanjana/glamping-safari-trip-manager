<?php
/**
 * Modern Finance Booking Details & Audit View
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$bookingStatusBadges = [
    'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200',
    'payment_verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'confirmed' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200',
    'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200',
    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$paymentStatusBadges = [
    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$slipIsImage = function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};

$nights = nights_between($booking['check_in'], $booking['check_out']);
$isPaidInFull = (float) $booking['balance_amount'] <= 0;
$hasVerifiedPayment = false;
foreach ($payments as $p) {
    if (($p['status'] ?? '') === 'verified') {
        $hasVerifiedPayment = true;
        break;
    }
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-7">
            
            <!-- Breadcrumbs Navigation -->
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mb-3">
                <a href="<?= url('/staff/finance') ?>" class="hover:text-[#C2410C] transition-colors">Finance Dashboard</a>
                <span>/</span>
                <a href="<?= url('/staff/finance/payments') ?>" class="hover:text-[#C2410C] transition-colors">Payment History</a>
                <span>/</span>
                <span class="text-[#0F172A] font-mono"><?= e($booking['booking_reference']) ?></span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[28px]">receipt_long</span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-2xl sm:text-3xl font-black font-mono text-[#0F172A] tracking-tight">
                                <?= e($booking['booking_reference']) ?>
                            </h1>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider border <?= $bookingStatusBadges[$booking['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                <span class="w-2 h-2 rounded-full <?= in_array($booking['status'], ['confirmed', 'payment_verified', 'checked_in'], true) ? 'bg-emerald-500' : 'bg-slate-400' ?>"></span>
                                <span><?= e(str_replace('_', ' ', (string) $booking['status'])) ?></span>
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                            Created <?= e(format_date($booking['created_at'])) ?> &middot; Booked by <strong><?= e($booking['full_name']) ?></strong> &middot; <?= $nights ?> Nights
                        </p>
                    </div>
                </div>

                <!-- Contextual Action Buttons -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">history</span>
                        <span>Payment History</span>
                    </a>

                    <?php if ($invoice || in_array($booking['status'], ['checked_out', 'completed'], true)): ?>
                        <a href="<?= url('/staff/finance/invoice/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm shadow-md transition-all">
                            <span class="material-symbols-outlined text-[18px]">receipt</span>
                            <span>View Invoice</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($hasVerifiedPayment): ?>
                        <a href="<?= url('/staff/finance/refund/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-sm shadow-xs transition-all">
                            <span class="material-symbols-outlined text-[18px]">assignment_return</span>
                            <span>Issue Refund</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 3-Column Top Grid: Customer, Accommodation & Pricing -->
        <div data-reveal data-reveal-delay="50" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Customer Profile Card -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                    </span>
                    <h2 class="font-black text-sm sm:text-base text-[#0F172A]">Customer Profile</h2>
                </div>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Guest Name</span>
                        <span class="font-bold text-[#0F172A]"><?= e($booking['full_name']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Email Address</span>
                        <span class="font-semibold text-slate-700 truncate max-w-[200px]"><?= e($booking['email']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Contact Phone</span>
                        <span class="font-semibold text-slate-700"><?= $booking['phone'] ? e($booking['phone']) : '-' ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Nationality</span>
                        <span class="font-semibold text-slate-700"><?= $customer && $customer['nationality'] ? e($customer['nationality']) : 'Sri Lanka / International' ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Passport / NIC</span>
                        <span class="font-semibold text-slate-700"><?= $customer && $customer['passport_number'] ? e($customer['passport_number']) : '-' ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5">
                        <span class="text-slate-500 font-medium">User Account</span>
                        <span class="font-mono font-bold text-slate-700">ID #<?= (int) $booking['user_id'] ?></span>
                    </div>
                </div>
            </div>

            <!-- Accommodation Card -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cottage</span>
                    </span>
                    <h2 class="font-black text-sm sm:text-base text-[#0F172A]">Accommodation &amp; Stay</h2>
                </div>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Tent Suite</span>
                        <span class="font-bold text-[#0F172A]">
                            <span class="font-mono bg-[#0F172A] text-white px-2 py-0.5 rounded-lg text-xs mr-1">Tent <?= e($booking['tent_number']) ?></span>
                            <?= e($booking['tent_type_name']) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Suite Capacity</span>
                        <span class="font-semibold text-slate-700"><?= (int) $booking['capacity'] ?> Guests Max</span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Check-In Date</span>
                        <span class="font-bold text-emerald-700"><?= e(format_date($booking['check_in'])) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Check-Out Date</span>
                        <span class="font-bold text-amber-700"><?= e(format_date($booking['check_out'])) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5">
                        <span class="text-slate-500 font-medium">Registered Stay</span>
                        <span class="font-bold text-[#0F172A]"><?= (int) $booking['number_of_guests'] ?> Guests (<?= $nights ?> Nights)</span>
                    </div>
                </div>
            </div>

            <!-- Pricing & Financial Summary Card -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 space-y-4">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                    </span>
                    <h2 class="font-black text-sm sm:text-base text-[#0F172A]">Pricing &amp; Ledger Summary</h2>
                </div>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-slate-500 font-medium">Total Booking Value</span>
                        <span class="font-bold text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50 text-emerald-700">
                        <span class="font-medium">Deposit Paid (30%)</span>
                        <span class="font-bold">-<?= lkr((float) $booking['deposit_amount']) ?></span>
                    </div>
                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                        <div class="flex justify-between items-center py-1.5 border-b border-slate-50 text-emerald-700">
                            <span class="font-medium">Promo Discount (<?= e($booking['promo_code']) ?>)</span>
                            <span class="font-bold">-<?= lkr((float) $booking['discount_amount']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between items-center pt-2.5 border-t border-slate-200">
                        <div>
                            <span class="font-extrabold text-[#0F172A] block">Outstanding Balance</span>
                            <span class="text-[10px] text-slate-400">Due at check-out</span>
                        </div>
                        <div class="text-right">
                            <?php if ($isPaidInFull): ?>
                                <span class="font-black text-emerald-600 text-base block">LKR 0.00</span>
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Fully Settled</span>
                            <?php else: ?>
                                <span class="font-black text-rose-600 text-lg block"><?= lkr((float) $booking['balance_amount']) ?></span>
                                <span class="text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">Payment Pending</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Safari Bookings Table (if any) -->
        <?php if ($safaris !== []): ?>
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/30 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h2 class="text-base sm:text-lg font-black text-[#0F172A]">Safari Excursions Booked</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                            <?= count($safaris) ?> Packages
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5">Date</th>
                                <th class="px-4 py-3.5">Time Slot</th>
                                <th class="px-4 py-3.5">Package</th>
                                <th class="px-4 py-3.5 text-right">Guests</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5">Assigned Guide</th>
                                <th class="px-5 py-3.5">Safari Vehicle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($safaris as $s): ?>
                                <tr class="hover:bg-[#FFFBF5]/50 transition-colors">
                                    <td class="px-5 py-4 font-bold text-[#0F172A]"><?= e(format_date($s['safari_date'])) ?></td>
                                    <td class="px-4 py-4">
                                        <span class="font-bold text-[#0F172A]"><?= e($s['slot_name']) ?></span>
                                        <span class="text-xs text-slate-400 block"><?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?></span>
                                    </td>
                                    <td class="px-4 py-4 font-extrabold text-[#C2410C]"><?= e($s['package_name']) ?></td>
                                    <td class="px-4 py-4 text-right font-bold"><?= (int) $s['guest_count'] ?> Guests</td>
                                    <td class="px-4 py-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold capitalize <?= $s['status'] === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' ?>">
                                            <?= e($s['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 font-medium text-slate-600"><?= $s['guide_name'] ? e($s['guide_name']) : '<span class="text-slate-400">Not assigned</span>' ?></td>
                                    <td class="px-5 py-4 font-medium text-slate-600"><?= $s['vehicle_name'] ? e($s['vehicle_name']) : '<span class="text-slate-400">Not assigned</span>' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Guest Stay Manifest Table (if any) -->
        <?php if ($guests !== []): ?>
            <div data-reveal data-reveal-delay="120" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-slate-50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-slate-700"></span>
                        <h2 class="text-base sm:text-lg font-black text-[#0F172A]">Registered Guest Manifest</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                            <?= count($guests) ?> Travellers
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5">Full Name</th>
                                <th class="px-4 py-3.5">Document / ID</th>
                                <th class="px-4 py-3.5">Nationality</th>
                                <th class="px-4 py-3.5">Date of Birth</th>
                                <th class="px-5 py-3.5">Dietary Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($guests as $g): ?>
                                <tr class="hover:bg-[#FFFBF5]/50 transition-colors">
                                    <td class="px-5 py-4 font-bold text-[#0F172A]"><?= e($g['full_name']) ?></td>
                                    <td class="px-4 py-4 font-mono font-medium"><?= e($g['document_type']) ?><?= $g['document_number'] ? ': ' . e($g['document_number']) : '' ?></td>
                                    <td class="px-4 py-4 font-medium text-slate-600"><?= $g['nationality'] ? e($g['nationality']) : '-' ?></td>
                                    <td class="px-4 py-4 font-medium text-slate-600"><?= $g['date_of_birth'] ? e(format_date($g['date_of_birth'])) : '-' ?></td>
                                    <td class="px-5 py-4">
                                        <?php if (!empty($g['dietary_notes'])): ?>
                                            <span class="text-xs font-bold text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg inline-block">
                                                <?= e($g['dietary_notes']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Payment History & Audit Table -->
        <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-emerald-50/30 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    <h2 class="text-base sm:text-lg font-black text-[#0F172A]">Payment Transactions &amp; Slip Verification</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        <?= count($payments) ?> Records
                    </span>
                </div>
            </div>

            <?php if ($payments === []): ?>
                <div class="p-12 text-center text-xs sm:text-sm text-slate-400 space-y-1">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-1">payments</span>
                    <p class="font-bold text-[#0F172A]">No payment records found.</p>
                    <p>No verified or pending transactions have been recorded for this booking reference.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5">Payment Type</th>
                                <th class="px-4 py-3.5">Method</th>
                                <th class="px-4 py-3.5 text-right">Amount</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                                <th class="px-4 py-3.5">Transaction Date</th>
                                <th class="px-5 py-3.5 text-right">Bank Slip Evidence</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($payments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/50 transition-colors">
                                    <td class="px-5 py-4 font-bold capitalize text-[#0F172A]"><?= e($p['payment_type']) ?></td>
                                    <td class="px-4 py-4 capitalize font-medium text-slate-600"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="px-4 py-4 text-right font-black <?= $p['payment_type'] === 'refund' ? 'text-rose-600' : 'text-[#0F172A]' ?>">
                                        <?= $p['payment_type'] === 'refund' ? '-' : '' ?><?= lkr((float) $p['amount']) ?>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $paymentStatusBadges[$p['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                            <?= e(ucwords((string) $p['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 font-medium text-slate-600"><?= $p['payment_date'] ? e(format_date($p['payment_date'])) : '-' ?></td>
                                    <td class="px-5 py-4 text-right">
                                        <?php if ($p['evidence_path']): ?>
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                               data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                               class="inline-flex items-center gap-1 text-xs bg-[#FFF7ED] hover:bg-[#FFEDD5] text-[#C2410C] border border-[#FED7AA] font-bold px-3 py-1.5 rounded-xl shadow-xs transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">attach_file</span>
                                                <span>View Slip</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400">Direct Desk / Gateway</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Official Tax Invoice Card (if generated) -->
        <?php if ($invoice): ?>
            <div data-reveal data-reveal-delay="180" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[26px]">receipt</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base sm:text-lg font-black text-[#0F172A]">Tax Invoice <?= e($invoice['invoice_number']) ?></h2>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                <?= e($invoice['status']) ?>
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                            Issued <?= e(format_date($invoice['invoice_date'])) ?> &middot; Net <?= lkr((float) $invoice['total_amount']) ?> + VAT Tax <?= lkr((float) $invoice['tax_amount']) ?>
                        </p>
                    </div>
                </div>
                <a href="<?= url('/staff/finance/invoice/' . (int) $booking['id']) ?>" class="inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm shadow-md transition-all shrink-0">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Download Official PDF</span>
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>