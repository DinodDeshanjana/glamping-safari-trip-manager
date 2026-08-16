<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 1 - Choose Your Tent</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">1 Tent</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">2 Extras</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">3 Guests</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">4 Review</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">5 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">6 Done</span>
        </div>
    </div>

    <?php if ($currentBooking): ?>
        <div class="bg-sky-50 border border-sky-300 text-sky-800 px-4 py-3 rounded-lg mb-6 text-sm">
            Continuing booking <strong><?= e($currentBooking['booking_reference']) ?></strong>
            (<?= e(format_date($currentBooking['check_in'])) ?> to <?= e(format_date($currentBooking['check_out'])) ?>).
            You may change the tent or dates below.
        </div>
    <?php endif; ?>

    <?php if ($checkIn === '' || $checkOut === '' || $checkIn >= $checkOut): ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">When would you like to stay?</h2>
            <form method="get" action="<?= url('/booking/step1') ?>" class="grid md:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="check_in" class="block text-sm font-medium mb-1">Check-in</label>
                    <input type="date" id="check_in" name="check_in" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="check_out" class="block text-sm font-medium mb-1">Check-out</label>
                    <input type="date" id="check_out" name="check_out" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="guests" class="block text-sm font-medium mb-1">Guests</label>
                    <select id="guests" name="guests" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= $g === $guests ? 'selected' : '' ?>><?= $g ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Show Tents</button>
                </div>
            </form>
        </div>
    <?php else: ?>

        <form method="post" action="<?= url('/booking/step1') ?>" class="space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="check_in" value="<?= e($checkIn) ?>">
            <input type="hidden" name="check_out" value="<?= e($checkOut) ?>">
            <input type="hidden" name="guests" value="<?= $guests ?>">

            <?php if ($types === []): ?>
                <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg">
                    No tents are available for <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?>.
                    <a href="<?= url('/booking/step1') ?>" class="underline font-semibold">Try different dates</a>.
                </div>
            <?php else: ?>
                <?php
                $filtered = [];
                if ($selectedType > 0) {
                    $filtered = array_values(array_filter($types, fn (array $t) => (int) $t['id'] === $selectedType));
                }
                $onlySelected = $filtered !== [];
                $cards = $onlySelected ? $filtered : $types;
                ?>
                <div class="grid md:grid-cols-2 gap-4">
                    <?php foreach ($cards as $type): ?>
                        <label class="border-2 rounded-xl p-5 cursor-pointer transition
                              <?= $selectedType === (int) $type['id'] ? 'border-safari-600 bg-safari-50' : 'border-stone-200 bg-white hover:border-safari-300' ?>">
                            <input type="radio" name="tent_type" value="<?= (int) $type['id'] ?>"
                                   class="hidden" <?= $selectedType === (int) $type['id'] ? 'checked' : '' ?>
                                   onchange="this.form.submit()">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-bold text-safari-800"><?= e($type['name']) ?></h3>
                                <span class="font-bold text-safari-700"><?= lkr($type['min_nightly_rate']) ?><span class="text-xs font-normal text-stone-500">/night</span></span>
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs mb-2">
                                <span class="bg-stone-100 px-2 py-0.5 rounded">👥 <?= (int) $type['capacity'] ?></span>
                                <?php if ((int) $type['has_ac']): ?><span class="bg-stone-100 px-2 py-0.5 rounded">❄️ AC</span><?php endif; ?>
                                <?php if ((int) $type['has_private_pool']): ?><span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded">🏊 Pool</span><?php endif; ?>
                            </div>
                            <p class="text-xs text-stone-500"><?= (int) $type['available_tents'] ?> available
                                <?php if ($guests > (int) $type['capacity']): ?>
                                    <span class="text-amber-700">(+<?= lkr(settings('extra_guest_fee', 5000)) ?>/guest/night)</span>
                                <?php endif; ?>
                            </p>
                        </label>
                    <?php endforeach; ?>
                </div>

                <?php if ($onlySelected): ?>
                    <p class="text-sm text-stone-500">
                        <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests) ?>"
                           class="text-safari-600 underline font-semibold">Change tent type</a>
                    </p>
                <?php endif; ?>

                <?php if ($tentsOfType !== []): ?>
                    <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
                        <h2 class="font-bold text-safari-800 mb-4">Select a physical tent</h2>
                        <div class="grid md:grid-cols-3 gap-4">
                            <?php foreach ($tentsOfType as $tent): ?>
                                <label class="border-2 rounded-lg p-4 cursor-pointer
                                      <?= ((int) ($_POST['tent_id'] ?? 0) === (int) $tent['id']) || (($tentsOfType[0]['id'] ?? null) === $tent['id']) ? 'border-safari-600 bg-safari-50' : 'border-stone-200 hover:border-safari-300' ?>">
                                    <input type="radio" name="tent_id" value="<?= (int) $tent['id'] ?>"
                                           <?= $tentsOfType[0]['id'] === $tent['id'] ? 'checked' : '' ?>>
                                    <span class="font-mono font-bold text-safari-700"><?= e($tent['tent_number']) ?></span>
                                    <span class="block text-xs text-stone-500 mt-1"><?= e($tent['status']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <p class="text-sm text-stone-500">
                            Staying from <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?> for
                            <?= nights_between($checkIn, $checkOut) ?> night(s) with <?= $guests ?> guest(s).
                        </p>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
                            Continue to Extras &rarr;
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>