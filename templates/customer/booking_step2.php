<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 2 - Add Safaris &amp; Meals</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <a href="<?= url('/booking/step1') ?>" class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 Tent &#10003;</a>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">2 Extras</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">3 Guests</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">4 Review</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">5 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">6 Done</span>
        </div>
        <p class="text-sm text-stone-500 mt-3">
            Booking <?= e($booking['booking_reference']) ?> - stay from <?= e(format_date($booking['check_in'])) ?> to
            <?= e(format_date($booking['check_out'])) ?> (<?= nights_between($booking['check_in'], $booking['check_out']) ?> nights).
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Safaris -->
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">🐆 Safari Drives</h2>

            <?php if ($safaris !== []): ?>
                <ul class="divide-y divide-stone-100 mb-4">
                    <?php foreach ($safaris as $s): ?>
                        <li class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-sm"><?= e($s['package_name']) ?></p>
                                <p class="text-xs text-stone-500"><?= e(format_date($s['safari_date'])) ?> - <?= e($s['slot_name']) ?> slot - <?= (int) $s['guest_count'] ?> guests</p>
                            </div>
                            <form method="post" action="<?= url('/booking/step2') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove_safari">
                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                <button type="submit" class="text-red-600 text-xs font-semibold hover:underline">Remove</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-sm text-stone-500 mb-4">No safaris added yet.</p>
            <?php endif; ?>

            <form method="post" action="<?= url('/booking/step2') ?>" class="border-t border-stone-100 pt-4 space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_safari">
                <div>
                    <label for="safari_package_id" class="block text-sm font-medium mb-1">Safari package</label>
                    <select id="safari_package_id" name="safari_package_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <?php foreach ($packages as $p): ?>
                            <option value="<?= (int) $p['id'] ?>"><?= e($p['name']) ?> (<?= lkr($p['base_price_per_person']) ?>/person)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="safari_date" class="block text-sm font-medium mb-1">Date</label>
                        <input type="date" id="safari_date" name="safari_date" required
                               min="<?= e($booking['check_in']) ?>" max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="time_slot_id" class="block text-sm font-medium mb-1">Time slot</label>
                        <select id="time_slot_id" name="time_slot_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                            <?php foreach ($slots as $slot): ?>
                                <option value="<?= (int) $slot['id'] ?>"><?= e($slot['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="safari_guests" class="block text-sm font-medium mb-1">Guests</label>
                        <input type="number" id="safari_guests" name="safari_guests" min="1" max="<?= (int) $booking['number_of_guests'] ?>"
                               value="<?= (int) $booking['number_of_guests'] ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                </div>
                <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    + Add Safari
                </button>
            </form>
        </div>

        <!-- Meals -->
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">🍛 Meal Plans</h2>

            <?php if ($meals !== []): ?>
                <ul class="divide-y divide-stone-100 mb-4">
                    <?php foreach ($meals as $m): ?>
                        <li class="py-3 flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-sm"><?= e($m['plan_name']) ?></p>
                                <p class="text-xs text-stone-500">
                                    <?= e($m['plan_type']) ?><?= $m['meal_date'] ? ' - ' . e(format_date($m['meal_date'])) : '' ?> - <?= (int) $m['guest_count'] ?> guests
                                </p>
                            </div>
                            <form method="post" action="<?= url('/booking/step2') ?>">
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

            <form method="post" action="<?= url('/booking/step2') ?>" class="border-t border-stone-100 pt-4 space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_meal">
                <div>
                    <label for="meal_plan_id" class="block text-sm font-medium mb-1">Meal plan</label>
                    <select id="meal_plan_id" name="meal_plan_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <?php foreach ($mealPlans as $mp): ?>
                            <?php if ((float) $mp['base_price_per_person'] <= 0) continue; ?>
                            <option value="<?= (int) $mp['id'] ?>"><?= e($mp['name']) ?> (<?= lkr($mp['base_price_per_person']) ?>/person<?= $mp['plan_type'] === 'recurring' ? '/night' : '' ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="meal_date" class="block text-sm font-medium mb-1">Date (one-time only)</label>
                        <input type="date" id="meal_date" name="meal_date"
                               min="<?= e($booking['check_in']) ?>" max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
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
    </div>

    <div class="mt-8 flex justify-end">
        <a href="<?= url('/booking/step3') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
            Continue to Guest Details &rarr;
        </a>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>