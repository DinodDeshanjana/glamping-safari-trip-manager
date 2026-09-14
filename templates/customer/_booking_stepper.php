<?php
/**
 * Ultra-Modern Luxury Booking Stepper Component
 * 100% Responsive Grid - Never Clips or Overflows
 * @var int $activeStep (1..7)
 * @var array|null $booking
 */
$steps = [
    1 => ['label' => 'Tent Suite', 'short' => 'Tent', 'icon' => 'cabin', 'url' => url('/booking/step1')],
    2 => ['label' => 'Safari Tours', 'short' => 'Safaris', 'icon' => 'explore', 'url' => url('/booking/step2')],
    3 => ['label' => 'Meal Plans', 'short' => 'Meals', 'icon' => 'restaurant', 'url' => url('/booking/step3')],
    4 => ['label' => 'Guest Info', 'short' => 'Guests', 'icon' => 'group', 'url' => url('/booking/step4')],
    5 => ['label' => 'Review', 'short' => 'Review', 'icon' => 'receipt_long', 'url' => url('/booking/step5')],
    6 => ['label' => 'Payment', 'short' => 'Payment', 'icon' => 'payments', 'url' => url('/booking/step6')],
    7 => ['label' => 'Confirmed', 'short' => 'Done', 'icon' => 'verified', 'url' => '#'],
];
$activeStep = $activeStep ?? 1;
?>

<div class="w-full bg-white/95 backdrop-blur-xl border border-slate-200/90 rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 shadow-[0_4px_25px_rgba(15,23,42,0.03)] mb-6 sm:mb-8 transition-all">
    <!-- Desktop / Tablet Stepper (Icon-Enhanced Track with Connected Checkpoints) -->
    <div class="hidden sm:grid grid-cols-7 gap-1 items-start relative">
        
        <?php foreach ($steps as $num => $step): ?>
            <?php
            $isPast = $num < $activeStep;
            $isCurrent = $num === $activeStep;
            $isFuture = $num > $activeStep;
            $clickable = $isPast && !empty($booking['id']);
            ?>

            <div class="relative flex flex-col items-center text-center group">
                
                <!-- Connecting Line to next step -->
                <?php if ($num < 7): ?>
                    <div class="absolute top-5 left-1/2 w-full h-[2.5px] -z-0 pointer-events-none <?= $isPast ? 'bg-emerald-500' : ($isCurrent ? 'bg-gradient-to-r from-orange-400 to-slate-200' : 'bg-slate-200/80') ?>"></div>
                <?php endif; ?>

                <!-- Checkpoint Icon Circle -->
                <div class="relative z-10 mb-2">
                    <?php if ($clickable): ?>
                        <a href="<?= e($step['url']) ?>" 
                           title="Return to <?= e($step['label']) ?>"
                           class="w-10 h-10 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/20 hover:scale-105 active:scale-95 transition-all">
                            <span class="material-symbols-outlined text-[18px]">check</span>
                        </a>
                    <?php elseif ($isPast): ?>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-md shadow-emerald-500/20">
                            <span class="material-symbols-outlined text-[18px]">check</span>
                        </div>
                    <?php elseif ($isCurrent): ?>
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-lg shadow-orange-500/30 ring-4 ring-orange-500/20">
                            <span class="material-symbols-outlined text-[20px]"><?= e($step['icon']) ?></span>
                        </div>
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-2xl bg-slate-100 border border-slate-200/80 text-slate-400 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]"><?= e($step['icon']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Label & Micro Status -->
                <div class="min-w-0 px-1">
                    <?php if ($clickable): ?>
                        <a href="<?= e($step['url']) ?>" class="text-[11px] lg:text-xs font-extrabold text-emerald-900 hover:text-emerald-950 transition-colors block leading-tight truncate">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </a>
                        <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-wider block mt-0.5">Done</span>
                    <?php elseif ($isCurrent): ?>
                        <span class="text-[11px] lg:text-xs font-black text-[#0F172A] block leading-tight truncate">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </span>
                        <span class="text-[9px] font-extrabold uppercase tracking-wider text-[#C2410C] block mt-0.5">Active</span>
                    <?php else: ?>
                        <span class="text-[11px] lg:text-xs font-medium text-slate-400 block leading-tight truncate">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </span>
                        <span class="text-[9px] font-medium text-slate-300 uppercase tracking-wider block mt-0.5">Step <?= $num ?></span>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

    <!-- Mobile Stepper (Luxury Progress Ribbon) -->
    <div class="sm:hidden space-y-2.5">
        <div class="flex items-center justify-between text-xs">
            <span class="font-extrabold text-[#0F172A] flex items-center gap-1.5">
                <span class="w-7 h-7 rounded-xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center text-xs shadow-sm">
                    <span class="material-symbols-outlined text-[16px]"><?= e($steps[$activeStep]['icon'] ?? 'star') ?></span>
                </span>
                <span>Step <?= $activeStep ?> of 7: <strong class="text-[#F68A1E]"><?= e($steps[$activeStep]['label'] ?? '') ?></strong></span>
            </span>
            <span class="text-[11px] font-extrabold px-2 py-0.5 rounded-full bg-orange-50 text-[#C2410C] border border-orange-200">
                <?= round(($activeStep / 7) * 100) ?>%
            </span>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden flex">
            <div class="bg-gradient-to-r from-emerald-500 via-[#F68A1E] to-[#EA580C] h-full rounded-full transition-all duration-500" style="width: <?= ($activeStep / 7) * 100 ?>%"></div>
        </div>

        <!-- Mini Step Navigation Dots -->
        <div class="flex justify-between items-center px-1 pt-1">
            <?php foreach ($steps as $num => $step): ?>
                <?php
                $isPast = $num < $activeStep;
                $isCurrent = $num === $activeStep;
                $clickable = $isPast && !empty($booking['id']);
                ?>
                <?php if ($clickable): ?>
                    <a href="<?= e($step['url']) ?>" class="w-5 h-5 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-[10px] font-bold shadow-xs">✓</a>
                <?php elseif ($isCurrent): ?>
                    <span class="w-6 h-6 rounded-lg bg-[#F68A1E] text-white flex items-center justify-center text-[10px] font-black shadow-sm ring-2 ring-orange-400/30"><?= $num ?></span>
                <?php else: ?>
                    <span class="w-5 h-5 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 flex items-center justify-center text-[9px] font-medium"><?= $num ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>