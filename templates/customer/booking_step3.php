<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php
$plans = $mealPlans ?? $plans ?? [];
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 3;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Header & Trip Context -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 3 of 7 &bull; Bush Dining &amp; Meals
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Optional Dining
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Select Your Bush Dining &amp; Meal Plans
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Gourmet organic wilderness cuisine prepared fresh daily by our camp culinary team. (Meals are optional)
                </p>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-800 text-xs font-semibold shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[#F68A1E] text-[18px]">calendar_today</span>
                <span>Stay: <strong><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Active Meals In This Booking -->
    <?php if (!empty($meals)): ?>
        <div class="bg-white rounded-[28px] shadow-sm border border-emerald-200/80 p-6 sm:p-7 mb-8 bg-emerald-50/20">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[18px]">done_all</span>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#0F172A] font-display">Selected Meal Plans (<?= count($meals) ?>)</h2>
                        <p class="text-xs text-stone-500">Dining options reserved for your stay.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <?php foreach ($meals as $m): ?>
                    <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <?php $mealThumb = meal_plan_image((int) ($m['meal_plan_id'] ?? 0)); ?>
                            <?php if ($mealThumb): ?>
                                <img src="<?= e($mealThumb) ?>" alt="<?= e($m['plan_name']) ?>" class="w-10 h-10 rounded-xl object-cover shrink-0 border border-emerald-200 shadow-sm">
                            <?php else: ?>
                                <span class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center text-xl shrink-0">
                                    🍛
                                </span>
                            <?php endif; ?>
                            <div>
                                <h3 class="text-sm font-extrabold text-[#0F172A] flex items-center gap-2">
                                    <span><?= e($m['plan_name']) ?></span>
                                    <?php if (!empty($m['meal_name'])): ?>
                                        <span class="bg-amber-50 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full border border-amber-200"><?= e($m['meal_name']) ?></span>
                                    <?php endif; ?>
                                </h3>
                                <p class="text-xs text-stone-500 font-medium mt-0.5">
                                    <?= ($m['plan_type'] ?? '') === 'recurring' ? 'Every night of stay' : (!empty($m['meal_date']) ? e(format_date($m['meal_date'])) : 'Single evening') ?> &bull; <?= (int) $m['guest_count'] ?> Guests
                                </p>
                            </div>
                        </div>

                        <form method="post" action="<?= url('/booking/step3') ?>" onsubmit="return confirm('Remove this meal plan?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove_meal">
                            <input type="hidden" name="meal_id" value="<?= (int) $m['id'] ?>">
                            <button type="submit" class="w-8 h-8 rounded-full bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors flex items-center justify-center shadow-sm" title="Remove meal plan">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Meal Plan Selection Section -->
    <div class="bg-white rounded-[32px] shadow-sm border border-stone-200/80 p-6 sm:p-8 mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#F68A1E] shrink-0">
                <span class="material-symbols-outlined text-[20px]">restaurant</span>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] font-display">Add Meal Plan or Bush BBQ</h2>
                <p class="text-xs text-stone-500 font-medium">Choose between daily recurring packages or single-evening experiences.</p>
            </div>
        </div>

        <form method="post" action="<?= url('/booking/step3') ?>" class="space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_meal">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php
                $mealMeta = [
                    ['icon' => '🥘', 'grad' => 'from-emerald-500 to-teal-600'],
                    ['icon' => '🔥', 'grad' => 'from-orange-500 to-rose-600'],
                    ['icon' => '🍛', 'grad' => 'from-amber-500 to-orange-600'],
                ];
                foreach ($plans as $i => $plan):
                    $meta = $mealMeta[$i % count($mealMeta)];
                    $isRecurring = ($plan['plan_type'] ?? 'recurring') === 'recurring';
                    $mtLabel = $plan['meal_type'] ?? $plan['meal_name'] ?? '';
                    $planPrice = (float) ($plan['base_price_per_person'] ?? $plan['price_per_person'] ?? 0);
                    $imgs = meal_plan_images((int) $plan['id']);
                    $heroImg = $imgs[0] ?? null;
                    ?>
                    <label class="meal-plan-card group relative flex flex-col rounded-[24px] border-2 border-stone-200/80 bg-white hover:border-[#FED7AA] transition-all duration-300 cursor-pointer overflow-hidden shadow-sm hover:shadow-lg">
                        <input type="radio" name="meal_plan_id" value="<?= (int) $plan['id'] ?>"
                               class="meal-radio hidden"
                               data-name="<?= e($plan['name']) ?>"
                               data-desc="<?= e($plan['description'] ?? '') ?>"
                               data-price="<?= $planPrice ?>"
                               data-type="<?= e($plan['plan_type'] ?? 'recurring') ?>"
                               data-meal-name="<?= e($mtLabel) ?>">

                        <!-- Image / Icon Header -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-stone-900">
                            <?php if ($heroImg): ?>
                                <img src="<?= e($heroImg) ?>" alt="<?= e($plan['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br <?= $meta['grad'] ?> flex items-center justify-center text-4xl">
                                    <?= $meta['icon'] ?>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-transparent to-transparent"></div>

                            <span class="absolute top-3.5 right-3.5 meal-check w-7 h-7 rounded-full bg-white/90 backdrop-blur border border-white/60 flex items-center justify-center text-stone-300 shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            </span>

                            <div class="absolute bottom-3 left-4 right-4 text-white">
                                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-[#F6DE95]"><?= e($mtLabel) ? e($mtLabel) . ' &bull; ' : '' ?><?= $isRecurring ? 'Recurring Daily' : 'Single Event' ?></span>
                                <h3 class="font-bold text-base leading-tight mt-0.5"><?= e($plan['name']) ?></h3>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed mb-2"><?= e($plan['description'] ?? '') ?></p>

                            <div class="pt-3 border-t border-stone-100 flex items-end justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-stone-400 block">Rate / Guest</span>
                                    <span class="text-lg font-black text-[#0F172A] font-display"><?= lkr($planPrice) ?></span>
                                </div>
                                <span class="text-xs font-bold text-[#F68A1E] group-hover:translate-x-0.5 transition-transform flex items-center gap-0.5">
                                    Select &rarr;
                                </span>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <!-- Configuration Box (Revealed when a meal plan is chosen) -->
            <div id="mealConfig" class="hidden bg-[#F8FAFC] border border-slate-200 rounded-3xl p-6 sm:p-7 space-y-5 transition-all">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-200">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#F68A1E]">Configuring Meal</span>
                        <h3 class="text-lg font-black text-[#0F172A] font-display" id="cfgMealName">-</h3>
                        <p class="text-xs text-slate-500" id="cfgMealDesc">-</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 shadow-sm" id="cfgMealType">
                        -
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div id="cfgDateField">
                        <label for="meal_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Expedition / Event Date *</label>
                        <input type="date" id="meal_date" name="meal_date"
                               min="<?= e($booking['check_in']) ?>" max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
                               value="<?= e($booking['check_in']) ?>"
                               class="w-full bg-white border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10">
                    </div>

                    <div>
                        <label for="meal_guests" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Guests Included *</label>
                        <input type="number" id="meal_guests" name="meal_guests" min="1" max="<?= (int) $booking['number_of_guests'] ?>"
                               value="<?= (int) $booking['number_of_guests'] ?>"
                               class="w-full bg-white border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-slate-200">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Meal Plan Total</span>
                        <span id="cfgMealTotal" class="text-xl font-black text-[#0F172A] font-display">-</span>
                    </div>

                    <button type="submit" class="bg-[#0F172A] hover:bg-[#F68A1E] text-white font-bold px-7 py-3 rounded-full transition-all shadow-md text-sm flex items-center justify-center gap-2 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]">add_circle</span>
                        <span>Add To Dining Plan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Navigation Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-200/80">
        <a href="<?= url('/booking/step2') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-slate-100 transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Back to Safaris</span>
        </a>

        <a href="<?= url('/booking/step4') ?>" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
            <span><?= empty($meals) ? 'Skip Dining & Continue to Guests' : 'Continue to Guest Details (' . count($meals) . ' Added)' ?></span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

</div>

<script>
(function(){
    const cards = document.querySelectorAll('.meal-plan-card');
    const config = document.getElementById('mealConfig');
    const nameEl = document.getElementById('cfgMealName');
    const descEl = document.getElementById('cfgMealDesc');
    const typeEl = document.getElementById('cfgMealType');
    const totalEl = document.getElementById('cfgMealTotal');
    const guestsInput = document.getElementById('meal_guests');
    const dateField = document.getElementById('cfgDateField');
    const dateInput = document.getElementById('meal_date');
    const nights = <?= max(1, nights_between($booking['check_in'], $booking['check_out'])) ?>;

    function fmt(n) {
        const v = Math.round(Number(n));
        return 'LKR ' + v.toLocaleString('en-US') + '.00';
    }

    function refresh() {
        const checked = document.querySelector('.meal-radio:checked');
        if (!checked) {
            config.classList.add('hidden');
            return;
        }
        config.classList.remove('hidden');
        nameEl.textContent = checked.dataset.name;
        descEl.textContent = checked.dataset.desc;
        const isRec = checked.dataset.type === 'recurring';
        typeEl.textContent = isRec ? 'All Nights (' + nights + ' Nights)' : 'Single Event';

        const gCount = parseInt(guestsInput.value, 10) || 1;
        const pRate = parseFloat(checked.dataset.price) || 0;
        const multiplier = isRec ? (nights * gCount) : gCount;
        totalEl.textContent = fmt(pRate * multiplier) + (isRec ? ' (' + fmt(pRate) + ' × ' + gCount + ' guests × ' + nights + ' nights)' : ' (' + fmt(pRate) + ' × ' + gCount + ' guests)');

        if (isRec) {
            dateField.classList.add('hidden');
            if (dateInput) dateInput.required = false;
        } else {
            dateField.classList.remove('hidden');
            if (dateInput) dateInput.required = true;
        }
    }

    cards.forEach(function(card){
        const radio = card.querySelector('.meal-radio');
        card.addEventListener('click', function(){
            radio.checked = true;
            cards.forEach(function(c){
                c.classList.remove('border-[#F68A1E]', 'bg-[#FFF7ED]/30', 'ring-2', 'ring-[#F68A1E]/20');
                const chk = c.querySelector('.meal-check');
                chk.classList.remove('text-[#F68A1E]', 'bg-[#FFF7ED]');
                chk.classList.add('text-stone-300');
            });
            card.classList.add('border-[#F68A1E]', 'bg-[#FFF7ED]/30', 'ring-2', 'ring-[#F68A1E]/20');
            const chk = card.querySelector('.meal-check');
            chk.classList.remove('text-stone-300');
            chk.classList.add('text-[#F68A1E]', 'bg-[#FFF7ED]');
            refresh();
        });
    });

    guestsInput.addEventListener('input', refresh);
    refresh();
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
