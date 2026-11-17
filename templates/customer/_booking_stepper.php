<?php
/**
 * Modern Luxury 4-Milestone Booking Stepper Component
 * Consolidates the 7 technical sub-steps into 4 intuitive customer milestones:
 *   1. Tent Suite (Step 1)
 *   2. Experiences & Dining (Steps 2 & 3: Safaris & Bush Dining)
 *   3. Guest Details (Step 4)
 *   4. Review & Payment (Steps 5 & 6)
 *   (Step 7 = Confirmed Success Voucher)
 *
 * @var int $activeStep (1..7)
 * @var array|null $booking
 */
$activeStep = $activeStep ?? 1;

// Map technical step (1..7) to customer milestone (1..4)
if ($activeStep === 1) {
    $milestoneIndex = 1;
    $milestoneSub = 'Choose your canvas pavilion';
} elseif ($activeStep === 2) {
    $milestoneIndex = 2;
    $milestoneSub = 'Wildlife Safaris (Optional)';
} elseif ($activeStep === 3) {
    $milestoneIndex = 2;
    $milestoneSub = 'Bush Dining Plans (Optional)';
} elseif ($activeStep === 4) {
    $milestoneIndex = 3;
    $milestoneSub = 'Guest registration details';
} elseif ($activeStep === 5) {
    $milestoneIndex = 4;
    $milestoneSub = 'Review & summary breakdown';
} elseif ($activeStep === 6) {
    $milestoneIndex = 4;
    $milestoneSub = 'Deposit slip verification';
} else {
    $milestoneIndex = 5; // Confirmed
    $milestoneSub = 'Reservation submitted';
}

$milestones = [
    1 => [
        'name' => 'Tent Suite',
        'short' => 'Suite',
        'desc' => 'Canvas Pavilion',
        'icon' => 'camping', // Luxury Glamping Canvas Tent
        'url' => url('/booking/step1'),
        'stepNum' => 1,
    ],
    2 => [
        'name' => 'Experiences & Dining',
        'short' => 'Experiences',
        'desc' => 'Safaris & Meals',
        'icon' => 'travel_explore', // Safari Wildlife Exploration & Excursions
        'url' => url('/booking/step2'),
        'stepNum' => 2,
    ],
    3 => [
        'name' => 'Guest Details',
        'short' => 'Guests',
        'desc' => 'Registration Info',
        'icon' => 'badge', // Official Traveler Registration & ID
        'url' => url('/booking/step4'),
        'stepNum' => 3,
    ],
    4 => [
        'name' => 'Review & Pay',
        'short' => 'Payment',
        'desc' => 'Deposit & Confirm',
        'icon' => 'receipt_long', // Order Review & Secure Payment
        'url' => url('/booking/step5'),
        'stepNum' => 4,
    ],
];

// Progress percentage calculation (PHP 7.4+ compatible)
$progressPercent = 100;
if ($milestoneIndex === 1) {
    $progressPercent = 25;
} elseif ($milestoneIndex === 2) {
    $progressPercent = ($activeStep === 3 ? 50 : 38);
} elseif ($milestoneIndex === 3) {
    $progressPercent = 70;
} elseif ($milestoneIndex === 4) {
    $progressPercent = ($activeStep === 6 ? 90 : 80);
}
?>

<!-- Modern Luxury Stepper Container -->
<div class="w-full bg-white/95 backdrop-blur-xl border border-slate-200/90 rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-[0_4px_25px_rgba(15,23,42,0.03)] mb-6 sm:mb-8 transition-all">
    
    <!-- Desktop / Tablet Stepper (Clean 4-Milestone Flow) -->
    <div class="hidden md:grid grid-cols-4 gap-2 items-center relative">
        
        <?php foreach ($milestones as $mIndex => $m): ?>
            <?php
            $isPast = $mIndex < $milestoneIndex;
            $isCurrent = $mIndex === $milestoneIndex;
            $isFuture = $mIndex > $milestoneIndex;
            $hasBooking = !empty($booking['id']);
            $clickable = $isPast && $hasBooking;
            ?>

            <div class="relative flex flex-col items-center text-center group">
                
                <!-- Connecting Line between milestones -->
                <?php if ($mIndex < 4): ?>
                    <div class="absolute top-5 left-1/2 w-full h-[3px] -z-0 pointer-events-none <?= $isPast ? 'bg-emerald-500' : ($isCurrent ? 'bg-gradient-to-r from-orange-400 to-slate-200' : 'bg-slate-200/80') ?>"></div>
                <?php endif; ?>

                <!-- Checkpoint Circle / Badge -->
                <div class="relative z-10 mb-2">
                    <?php if ($clickable): ?>
                        <a href="<?= e($m['url']) ?>" 
                           title="Return to <?= e($m['name']) ?>"
                           class="relative w-10 h-10 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/20 hover:scale-105 active:scale-95 transition-all">
                            <span class="material-symbols-outlined text-[20px]"><?= e($m['icon']) ?></span>
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[9px] font-black ring-2 ring-white shadow-xs">✓</span>
                        </a>
                    <?php elseif ($isPast): ?>
                        <div class="relative w-10 h-10 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-md shadow-emerald-500/20">
                            <span class="material-symbols-outlined text-[20px]"><?= e($m['icon']) ?></span>
                            <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[9px] font-black ring-2 ring-white shadow-xs">✓</span>
                        </div>
                    <?php elseif ($isCurrent): ?>
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-lg shadow-orange-500/30 ring-4 ring-orange-500/20">
                            <span class="material-symbols-outlined text-[20px]"><?= e($m['icon']) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 border border-slate-200/80 text-slate-400 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[19px]"><?= e($m['icon']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Labels -->
                <div class="min-w-0 px-2">
                    <?php if ($clickable): ?>
                        <a href="<?= e($m['url']) ?>" class="text-xs font-black text-emerald-900 hover:text-emerald-950 transition-colors block leading-tight truncate">
                            <?= e($m['name']) ?>
                        </a>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block mt-0.5">Completed</span>
                    <?php elseif ($isCurrent): ?>
                        <span class="text-xs font-black text-[#0F172A] block leading-tight truncate">
                            <?= e($m['name']) ?>
                        </span>
                        <span class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider text-[#C2410C] mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span>
                            <span>Step <?= $mIndex ?> of 4</span>
                        </span>
                    <?php else: ?>
                        <span class="text-xs font-semibold text-slate-400 block leading-tight truncate">
                            <?= e($m['name']) ?>
                        </span>
                        <span class="text-[10px] font-medium text-slate-300 uppercase tracking-wider block mt-0.5">Step <?= $mIndex ?></span>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

    <!-- Mobile Stepper (Luxury Progress Ribbon) -->
    <div class="md:hidden space-y-2.5">
        <div class="flex items-center justify-between text-xs">
            <span class="font-extrabold text-[#0F172A] flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center text-xs shadow-sm">
                    <span class="material-symbols-outlined text-[16px]"><?= e($milestones[$milestoneIndex <= 4 ? $milestoneIndex : 4]['icon']) ?></span>
                </span>
                <span>Step <?= min(4, $milestoneIndex) ?> of 4: <strong class="text-[#F68A1E]"><?= e($milestones[$milestoneIndex <= 4 ? $milestoneIndex : 4]['name']) ?></strong></span>
            </span>
            <span class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full bg-orange-50 text-[#C2410C] border border-orange-200">
                <?= $progressPercent ?>%
            </span>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden flex">
            <div class="bg-gradient-to-r from-emerald-500 via-[#F68A1E] to-[#EA580C] h-full rounded-full transition-all duration-500" style="width: <?= $progressPercent ?>%"></div>
        </div>

        <!-- 4 Milestone Navigation Dots -->
        <div class="flex justify-between items-center px-1 pt-1">
            <?php foreach ($milestones as $mNum => $m): ?>
                <?php
                $isPast = $mNum < $milestoneIndex;
                $isCurrent = $mNum === $milestoneIndex;
                $clickable = $isPast && !empty($booking['id']);
                ?>
                <?php if ($clickable): ?>
                    <a href="<?= e($m['url']) ?>" class="w-6 h-6 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-[10px] font-bold shadow-xs">
                        <span class="material-symbols-outlined text-[13px]"><?= e($m['icon']) ?></span>
                    </a>
                <?php elseif ($isCurrent): ?>
                    <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center text-[10px] font-black shadow-sm ring-2 ring-orange-400/30">
                        <span class="material-symbols-outlined text-[14px]"><?= e($m['icon']) ?></span>
                    </span>
                <?php else: ?>
                    <span class="w-6 h-6 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center text-[10px] font-medium">
                        <span class="material-symbols-outlined text-[13px]"><?= e($m['icon']) ?></span>
                    </span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
