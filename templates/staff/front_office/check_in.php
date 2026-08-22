<?php
/**
 * Modern Front Office Check In Modal & Confirmation View
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
$nights = nights_between($booking['check_in'], $booking['check_out']);
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Navigation Link -->
        <div class="flex items-center justify-between">
            <a href="<?= url('/staff/front_office/arrivals') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-[#C2410C] transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Back to Arrivals</span>
            </a>
            <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="inline-flex items-center gap-1 text-xs font-bold px-3 py-1.5 rounded-full bg-white border border-[#E2E8F0] text-slate-600 hover:text-[#C2410C] transition-all">
                <span class="material-symbols-outlined text-[15px]">visibility</span>
                <span>View Full Details</span>
            </a>
        </div>

        <!-- Main Check-In Card -->
        <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.04)] border border-[#E2E8F0] overflow-hidden">
            
            <!-- High-Contrast Luxury Header -->
            <div class="bg-[#0F172A] text-white p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-400/30 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[26px]">how_to_reg</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl sm:text-2xl font-black font-display tracking-tight text-white">
                                Check In Guest
                            </h1>
                            <span class="font-mono text-xs px-2.5 py-0.5 rounded-md bg-white/10 text-orange-300 font-bold border border-white/10">
                                <?= e($booking['booking_reference']) ?>
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-300 font-medium mt-0.5">Confirm guest arrival &amp; activate Tent Suite</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-500 text-white shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span><?= e(str_replace('_', ' ', (string) $booking['status'])) ?></span>
                    </span>
                </div>
            </div>

            <!-- Details List -->
            <div class="p-6 sm:p-8 space-y-4 text-xs sm:text-sm">
                
                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 sm:gap-4 py-3 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Primary Guest</span>
                    <div class="text-right">
                        <span class="font-extrabold text-[#0F172A] text-sm block"><?= e($booking['full_name']) ?></span>
                        <span class="text-slate-400 font-normal text-xs"><?= e($booking['email']) ?> &middot; <?= $booking['phone'] ? e($booking['phone']) : 'No phone' ?></span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 sm:gap-4 py-3 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Assigned Tent Suite</span>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold bg-[#0F172A] text-white px-2.5 py-1 rounded-lg text-xs">
                            Tent <?= e($booking['tent_number']) ?>
                        </span>
                        <span class="font-bold text-[#0F172A]"><?= e($booking['tent_type_name']) ?></span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 sm:gap-4 py-3 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Stay Itinerary</span>
                    <div class="text-right">
                        <span class="font-bold text-[#0F172A]">
                            <?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?>
                        </span>
                        <span class="text-slate-400 font-medium text-xs block">
                            <?= $nights ?> Nights &middot; <?= (int) $booking['number_of_guests'] ?> Registered Guests
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 sm:gap-4 py-3 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Advance Deposit Paid</span>
                    <span class="font-black text-emerald-700 text-sm"><?= lkr((float) $booking['deposit_amount']) ?></span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 sm:gap-4 py-3">
                    <div>
                        <span class="text-slate-700 font-bold block">Balance Due at Check-Out</span>
                        <span class="text-[11px] text-slate-400">Payable during departure settlement</span>
                    </div>
                    <span class="font-black text-[#0F172A] text-base"><?= lkr((float) $booking['balance_amount']) ?></span>
                </div>

            </div>

            <!-- Action Area -->
            <div class="p-6 sm:p-8 bg-[#F8FAFC] border-t border-[#E2E8F0]">
                <?php if ($booking['status'] === 'checked_in'): ?>
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-2">
                        <p class="text-sm font-bold text-emerald-800 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[20px] text-emerald-600">verified</span>
                            <span>Guest is Currently In-House</span>
                        </p>
                        <p class="text-xs text-slate-500">Tent Suite <?= e($booking['tent_number']) ?> is actively occupied.</p>
                        <div class="pt-2 flex justify-center gap-2.5">
                            <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="px-5 py-2.5 rounded-full bg-white border border-emerald-200 text-emerald-800 font-bold text-xs hover:bg-emerald-50 transition-colors shadow-xs">
                                View Stay Details
                            </a>
                            <a href="<?= url('/staff/front_office/in-house') ?>" class="px-5 py-2.5 rounded-full bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition-colors shadow-sm">
                                View In-House List
                            </a>
                        </div>
                    </div>
                <?php elseif (!in_array($booking['status'], ['confirmed', 'payment_verified'], true)): ?>
                    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-2">
                        <p class="text-sm font-bold text-amber-800">Not Ready for Check-In</p>
                        <p class="text-xs text-slate-600">Current status is <strong><?= e($booking['status']) ?></strong>. Reservations must be confirmed or deposit-verified before check-in.</p>
                        <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="mt-2 inline-block px-5 py-2 rounded-full bg-white border border-amber-300 text-amber-900 font-bold text-xs shadow-xs">
                            Review Booking
                        </a>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>" class="space-y-3">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm py-4 rounded-2xl shadow-lg shadow-emerald-600/25 hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer">
                            <span class="material-symbols-outlined text-[22px]">how_to_reg</span>
                            <span>Confirm Check-In &amp; Hand Over Key</span>
                        </button>
                        <p class="text-xs text-center text-slate-400">
                            Tent Suite <strong><?= e($booking['tent_number']) ?></strong> will be marked as <span class="font-bold text-[#C2410C]">Occupied</span> in the PMS.
                        </p>
                    </form>
                <?php endif; ?>
            </div>

        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

