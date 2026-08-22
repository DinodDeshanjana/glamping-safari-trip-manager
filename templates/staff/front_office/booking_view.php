<?php
/**
 * Modern Front Office Booking Detail View
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$status = (string) $booking['status'];
$hasSafaris = !empty($safaris);
$hasMeals = !empty($meals);
$nights = nights_between($booking['check_in'], $booking['check_out']);
$isPaidInFull = (float) $booking['balance_amount'] <= 0;
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-7">
            
            <!-- Breadcrumbs Navigation -->
            <div class="flex items-center gap-2 text-sm font-bold text-slate-400 mb-3">
                <a href="<?= url('/staff/front_office') ?>" class="hover:text-[#C2410C] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="<?= url('/staff/front_office/arrivals') ?>" class="hover:text-[#C2410C] transition-colors">Arrivals</a>
                <span>/</span>
                <span class="text-[#0F172A] font-mono"><?= e($booking['booking_reference']) ?></span>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-black font-mono text-[#0F172A] tracking-tight">
                        <?= e($booking['booking_reference']) ?>
                    </h1>

                    <?php if (in_array($status, ['confirmed', 'payment_verified'], true)): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-sm font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Confirmed</span>
                        </span>
                    <?php elseif ($status === 'checked_in'): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-sm font-black uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200">
                            <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                            <span>In-House</span>
                        </span>
                    <?php elseif ($status === 'checked_out'): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-sm font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                            <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                            <span>Checked Out</span>
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-sm font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                            <span><?= e(ucwords(str_replace('_', ' ', $status))) ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons: Contextual actions only -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <?php if (in_array($status, ['confirmed', 'payment_verified'], true)): ?>
                        <a href="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>"
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm shadow-md shadow-emerald-600/20 hover:scale-105 active:scale-95 transition-all">
                            <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                            <span>Check In Guest</span>
                        </a>
                    <?php elseif ($status === 'checked_in'): ?>
                        <a href="<?= url('/staff/front_office/check_out/' . (int) $booking['id']) ?>"
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-black text-sm shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            <span>Check Out &amp; Bill</span>
                        </a>
                    <?php elseif (in_array($status, ['checked_out', 'completed'], true)): ?>
                        <a href="<?= url('/staff/front_office/invoice/' . (int) $booking['id']) ?>"
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-black text-sm shadow-md transition-all">
                            <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                            <span>View Tax Invoice</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <p class="text-sm text-slate-400 mt-3 font-medium">
                Booking ID #<?= (int) $booking['id'] ?> &middot; Booked on <?= e(format_date($booking['created_at'])) ?> &middot; <?= (int) $booking['number_of_guests'] ?> Guests &middot; <?= $nights ?> Nights
            </p>
        </div>

        <!-- Guest Profile & Suite Details -->
        <div data-reveal data-reveal-delay="80" class="grid md:grid-cols-2 gap-6">
            
            <!-- Guest Profile Card -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 space-y-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                    </span>
                    <h2 class="font-black text-base text-[#0F172A]">Primary Guest Profile</h2>
                </div>

                <div class="space-y-3 text-sm sm:text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Full Name</span>
                        <span class="font-bold text-[#0F172A]"><?= e($booking['full_name']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Email Address</span>
                        <span class="font-semibold text-slate-700"><?= e($booking['email']) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Phone Number</span>
                        <span class="font-semibold text-slate-700"><?= e($booking['phone'] ?? 'Not provided') ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Nationality</span>
                        <span class="font-semibold text-slate-700"><?= e($customer['nationality'] ?? 'International / Sri Lanka') ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-500 font-medium">Guest User ID</span>
                        <span class="font-mono font-bold text-slate-700">#<?= (int) $booking['user_id'] ?></span>
                    </div>
                </div>

                <!-- Dietary / Special Notes if available -->
                <?php 
                $dietaryList = [];
                foreach ($guests as $g) {
                    if (!empty($g['dietary_notes'])) {
                        $dietaryList[] = e($g['dietary_notes']);
                    }
                }
                if ($dietaryList !== []): ?>
                    <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200/80 flex items-center gap-2 text-sm font-bold text-amber-800">
                        <span class="material-symbols-outlined text-[18px]">restaurant</span>
                        <span>Dietary Requirements: <?= implode(', ', array_unique($dietaryList)) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Suite & Stay Details Card -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 space-y-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cottage</span>
                    </span>
                    <h2 class="font-black text-base text-[#0F172A]">Suite &amp; Stay Itinerary</h2>
                </div>

                <div class="space-y-3 text-sm sm:text-sm">
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Assigned Tent Suite</span>
                        <span class="font-bold text-[#0F172A]">
                            <span class="font-mono bg-[#0F172A] text-white px-2 py-0.5 rounded-lg text-sm mr-1">Tent <?= e($booking['tent_number']) ?></span>
                            <?= e($booking['tent_type_name']) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Check-In Date</span>
                        <span class="font-bold text-emerald-700"><?= e(format_date($booking['check_in'])) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Check-Out Date</span>
                        <span class="font-bold text-amber-700"><?= e(format_date($booking['check_out'])) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Duration</span>
                        <span class="font-bold text-[#0F172A]"><?= $nights ?> Nights</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-slate-500 font-medium">Registered Guests</span>
                        <span class="font-bold text-[#0F172A]"><?= (int) $booking['number_of_guests'] ?> Guests</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Conditional Safari & Meal Plans (Only shown if booked) -->
        <?php if ($hasSafaris || $hasMeals): ?>
            <div data-reveal data-reveal-delay="120" class="grid md:grid-cols-2 gap-6">
                
                <?php if ($hasSafaris): ?>
                    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                        <h2 class="font-black text-sm sm:text-base text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">pets</span>
                            <span>Booked Safari Excursions</span>
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm sm:text-sm">
                                <thead class="bg-[#F8FAFC] text-slate-400 text-sm font-bold uppercase tracking-wider border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 py-2.5 text-left">Package</th>
                                        <th class="px-4 py-2.5 text-left">Date</th>
                                        <th class="px-4 py-2.5 text-left">Slot</th>
                                        <th class="px-4 py-2.5 text-right">Guests</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($safaris as $sf): ?>
                                        <tr class="hover:bg-[#FFFBF5]/50">
                                            <td class="px-4 py-3 font-bold"><?= e($sf['package_name']) ?></td>
                                            <td class="px-4 py-3"><?= e(format_date($sf['safari_date'])) ?></td>
                                            <td class="px-4 py-3"><?= e($sf['slot_name']) ?></td>
                                            <td class="px-4 py-3 text-right font-semibold"><?= (int) $sf['guest_count'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($hasMeals): ?>
                    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                        <h2 class="font-black text-sm sm:text-base text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">restaurant</span>
                            <span>Selected Meal Plans</span>
                        </h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm sm:text-sm">
                                <thead class="bg-[#F8FAFC] text-slate-400 text-sm font-bold uppercase tracking-wider border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 py-2.5 text-left">Plan</th>
                                        <th class="px-4 py-2.5 text-left">Date</th>
                                        <th class="px-4 py-2.5 text-right">Guests</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php foreach ($meals as $ml): ?>
                                        <tr class="hover:bg-[#FFFBF5]/50">
                                            <td class="px-4 py-3 font-bold"><?= e($ml['plan_name']) ?></td>
                                            <td class="px-4 py-3"><?= $ml['meal_date'] ? e(format_date($ml['meal_date'])) : 'Every Night' ?></td>
                                            <td class="px-4 py-3 text-right font-semibold"><?= (int) $ml['guest_count'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        <?php endif; ?>

        <!-- Payments Ledger & Summary -->
        <div data-reveal data-reveal-delay="160" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <h2 class="font-black text-sm sm:text-base text-[#0F172A] px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">payments</span>
                <span>Financial Ledger &amp; Payments</span>
            </h2>

            <div class="p-6">
                <?php if ($payments === []): ?>
                    <p class="text-sm text-slate-400 mb-4">No verified payment transactions recorded yet.</p>
                <?php else: ?>
                    <div class="overflow-x-auto mb-5 rounded-2xl border border-slate-100">
                        <table class="w-full text-sm sm:text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-500 text-sm font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-3 text-left">Date</th>
                                    <th class="px-4 py-3 text-left">Type</th>
                                    <th class="px-4 py-3 text-left">Payment Method</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($payments as $pm): ?>
                                    <tr class="hover:bg-[#FFFBF5]/50 transition-colors">
                                        <td class="px-4 py-3"><?= e(format_date($pm['payment_date'])) ?></td>
                                        <td class="px-4 py-3 capitalize font-bold text-[#0F172A]"><?= e($pm['payment_type']) ?></td>
                                        <td class="px-4 py-3 capitalize text-slate-600"><?= e(str_replace('_', ' ', (string) $pm['payment_method'])) ?></td>
                                        <td class="px-4 py-3 text-right font-black text-[#0F172A]"><?= lkr((float) $pm['amount']) ?></td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2.5 py-0.5 rounded-full text-sm font-bold border <?= $pm['status'] === 'verified' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($pm['status'] === 'rejected' ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200') ?>">
                                                <?= e(ucwords((string) $pm['status'])) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="border-t border-slate-100 pt-4 space-y-2 text-sm sm:text-sm max-w-sm ml-auto bg-[#F8FAFC] p-5 rounded-2xl border border-slate-100">
                    <?php if ((float) $booking['discount_amount'] > 0): ?>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Promo Discount (<?= e($booking['promo_code']) ?>)</span>
                            <span class="font-bold text-emerald-700">-<?= lkr((float) $booking['discount_amount']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between">
                        <span class="text-slate-600 font-medium">Total Booking Amount</span>
                        <span class="font-bold text-[#0F172A]"><?= lkr((float) $booking['total_amount']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600 font-medium">Deposit Paid</span>
                        <span class="text-emerald-700 font-bold">-<?= lkr((float) $booking['deposit_amount']) ?></span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2.5 mt-2">
                        <span class="font-black text-[#0F172A]">Outstanding Balance</span>
                        <span class="font-black text-base <?= $isPaidInFull ? 'text-emerald-600' : 'text-rose-600' ?>">
                            <?= $isPaidInFull ? 'LKR 0.00' : lkr((float) $booking['balance_amount']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

