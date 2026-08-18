<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 3 - Choose Your Meal Plan</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <a href="<?= url('/booking/step1') ?>" class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 Tent &#10003;</a>
            <span class="px-1">&#8594;</span>
            <a href="<?= url('/booking/step2') ?>" class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">2 Safari &#10003;</a>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">3 Meals</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">4 Guests</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">5 Review</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">6 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">7 Done</span>
        </div>
        <p class="text-sm text-stone-500 mt-3">
            Booking <?= e($booking['booking_reference']) ?> - stay from <?= e(format_date($booking['check_in'])) ?> to
            <?= e(format_date($booking['check_out'])) ?> (<?= nights_between($booking['check_in'], $booking['check_out']) ?> nights).
        </p>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
        <h2 class="font-bold text-safari-800 mb-4">🍛 Meal Plans</h2>

        <?php if ($meals !== []): ?>
            <ul class="divide-y divide-stone-100 mb-4">
                <?php foreach ($meals as $m): ?>
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-sm">
                                <?= e($m['plan_name']) ?>
                                <?php if (!empty($m['meal_name'])): ?>
                                    <span class="ml-1 bg-safari-50 text-safari-700 text-[11px] font-bold px-2 py-0.5 rounded-full"><?= e($m['meal_name']) ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-stone-500">
                                <?= $m['plan_type'] === 'recurring' ? 'Every night of your stay' : ($m['meal_date'] ? e(format_date($m['meal_date'])) : '') ?> - <?= (int) $m['guest_count'] ?> guests
                            </p>
                        </div>
                        <form method="post" action="<?= url('/booking/step3') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove_meal">
                            <input type="hidden" name="meal_id" value="<?= (int) $m['id'] ?>">
                            <button type="submit" class="text-red-600 text-xs font-semibold hover:underline">Remove</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-sm text-stone-500 mb-4">No meal plans added yet.</p>
        <?php endif; ?>

        <form method="post" action="<?= url('/booking/step3') ?>" class="border-t border-stone-100 pt-4 space-y-3">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_meal">
            <div>
                <label for="meal_plan_id" class="block text-sm font-medium mb-1">Meal plan</label>
                <select id="meal_plan_id" name="meal_plan_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <?php foreach ($mealPlans as $mp): ?>
                        <?php if ((float) $mp['base_price_per_person'] <= 0) continue; ?>
                        <option value="<?= (int) $mp['id'] ?>"
                                data-type="<?= e($mp['plan_type']) ?>"
                                data-meal="<?= e($mp['meal_name'] ?? '') ?>"
                                data-time="<?= e((!empty($mp['meal_name']) && !empty($mp['start_time']) && !empty($mp['end_time'])) ? $mp['meal_name'] . ' (' . substr((string) $mp['start_time'], 0, 5) . ' - ' . substr((string) $mp['end_time'], 0, 5) . ')' : '') ?>">
                            <?= e($mp['name']) ?> (<?= lkr($mp['base_price_per_person']) ?>/person<?= $mp['plan_type'] === 'recurring' ? '/night' : '' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div id="mealDateField">
                    <label for="meal_date" class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" id="meal_date" name="meal_date"
                           min="<?= e($booking['check_in']) ?>" max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div id="mealRecurringNote" class="hidden">
                    <label class="block text-sm font-medium mb-1">Applies</label>
                    <p class="border border-stone-300 bg-stone-50 rounded-lg px-3 py-2 text-sm text-stone-700">
                        Every night of your stay<span id="mealTimeText"></span>
                    </p>
                </div>
                <div>
                    <label for="meal_guests" class="block text-sm font-medium mb-1">Guests</label>
                    <input type="number" id="meal_guests" name="meal_guests" min="1" max="<?= (int) $booking['number_of_guests'] ?>"
                           value="<?= (int) $booking['number_of_guests'] ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
            </div>
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                + Add Meal Plan
            </button>
        </form>
    </div>

    <div class="mt-8 flex items-center justify-between">
        <a href="<?= url('/booking/step2') ?>" class="text-safari-600 font-semibold hover:underline py-3">&larr; Back to Safaris</a>
        <a href="<?= url('/booking/step4') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
            Continue to Guest Details &rarr;
        </a>
    </div>
</div>

<script>
(function () {
    const select = document.getElementById('meal_plan_id');
    const dateField = document.getElementById('mealDateField');
    const dateInput = document.getElementById('meal_date');
    const note = document.getElementById('mealRecurringNote');
    const timeText = document.getElementById('mealTimeText');

    function refresh() {
        const opt = select.options[select.selectedIndex];
        if (!opt) return;
        const isOneTime = opt.dataset.type === 'one_time';
        dateInput.required = isOneTime;
        dateField.classList.toggle('hidden', !isOneTime);
        note.classList.toggle('hidden', isOneTime);
        timeText.textContent = opt.dataset.time ? ' - ' + opt.dataset.time : '';
        if (!isOneTime) {
            dateInput.value = '';
        }
    }

    select.addEventListener('change', refresh);
    refresh();
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
