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
    6 => ['label' => 'Payment', 'short' => 'Pay', 'icon' => 'payments', 'url' => url('/booking/step6')],
    7 => ['label' => 'Confirmed', 'short' => 'Done', 'icon' => 'verified', 'url' => '#'],
];
$activeStep = $activeStep ?? 1;
?>

<div class="w-full bg-white/95 backdrop-blur-xl border border-stone-200/90 rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-[0_4px_25px_rgba(0,0,0,0.03)] mb-6 sm:mb-8">
    <!-- Desktop / Tablet Stepper (Connected Track with Checkpoints) -->
    <div class="hidden sm:grid grid-cols-7 gap-1 items-center relative">
        
        <?php foreach ($steps as $num => $step): ?>
            <?php
            $isPast = $num < $activeStep;
            $isCurrent = $num === $activeStep;
            $isFuture = $num > $activeStep;
            $clickable = $isPast && !empty($booking['id']);
            ?>

            <div class="relative flex flex-col items-center text-center group">
                
                <!-- Connecting Line between checkpoints -->
                <?php if ($num < 7): ?>
                    <div class="absolute top-4 left-1/2 w-full h-[2px] -z-0 <?= $num < $activeStep ? 'bg-emerald-500' : 'bg-stone-200' ?>" style="transform: translateY(-50%);"></div>
                <?php endif; ?>

                <!-- Checkpoint Circle -->
                <?php if ($clickable): ?>
                    <a href="<?= e($step['url']) ?>" 
                       title="Return to <?= e($step['label']) ?>"
                       class="relative z-10 w-8 h-8 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-emerald-600/20 hover:scale-110 transition-all">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    </a>
                <?php elseif ($isCurrent): ?>
                    <div class="relative z-10 w-8 h-8 rounded-full bg-[#0F172A] text-white flex items-center justify-center text-xs font-black shadow-md ring-4 ring-[#F68A1E]/30 border-2 border-[#F68A1E]">
                        <span class="text-[#F68A1E] font-black"><?= $num ?></span>
                    </div>
                <?php else: ?>
                    <div class="relative z-10 w-8 h-8 rounded-full bg-stone-100 border-2 border-stone-200 text-stone-400 flex items-center justify-center text-xs font-bold">
                        <?= $num ?>
                    </div>
                <?php endif; ?>

                <!-- Label -->
                <div class="mt-2">
                    <?php if ($clickable): ?>
                        <a href="<?= e($step['url']) ?>" class="text-[11px] lg:text-xs font-bold text-emerald-900 hover:text-emerald-950 transition-colors block leading-tight">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </a>
                    <?php elseif ($isCurrent): ?>
                        <span class="text-[11px] lg:text-xs font-extrabold text-[#0F172A] block leading-tight">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </span>
                    <?php else: ?>
                        <span class="text-[11px] lg:text-xs font-medium text-stone-400 block leading-tight">
                            <span class="hidden md:inline"><?= e($step['label']) ?></span>
                            <span class="md:hidden"><?= e($step['short']) ?></span>
                        </span>
                    <?php endif; ?>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

    <!-- Mobile Stepper (Compact & Clean) -->
    <div class="sm:hidden space-y-2.5">
        <div class="flex items-center justify-between text-xs">
            <span class="font-extrabold text-[#0F172A] flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                <span>Step <?= $activeStep ?> of 7: <?= e($steps[$activeStep]['label'] ?? '') ?></span>
            </span>
            <span class="text-stone-400 font-bold"><?= round(($activeStep / 7) * 100) ?>%</span>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden flex">
            <div class="bg-gradient-to-r from-emerald-500 to-[#F68A1E] h-full rounded-full transition-all duration-500" style="width: <?= ($activeStep / 7) * 100 ?>%"></div>
        </div>

        <!-- Mini Step Dots -->
        <div class="flex justify-between items-center px-1 pt-1">
            <?php foreach ($steps as $num => $step): ?>
                <?php
                $isPast = $num < $activeStep;
                $isCurrent = $num === $activeStep;
                $clickable = $isPast && !empty($booking['id']);
                ?>
                <?php if ($clickable): ?>
                    <a href="<?= e($step['url']) ?>" class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-bold">✓</a>
                <?php elseif ($isCurrent): ?>
                    <span class="w-5 h-5 rounded-full bg-[#0F172A] text-[#F68A1E] border border-[#F68A1E] flex items-center justify-center text-[10px] font-black"><?= $num ?></span>
                <?php else: ?>
                    <span class="w-4 h-4 rounded-full bg-stone-200 text-stone-500 flex items-center justify-center text-[9px] font-medium"><?= $num ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
