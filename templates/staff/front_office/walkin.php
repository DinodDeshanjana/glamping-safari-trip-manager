<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/front_office') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>

    <h1 class="text-2xl font-bold text-safari-800 mt-4 mb-6">Walk-in Booking</h1>

    <form method="post" action="<?= url('/staff/front_office/walkin') ?>" class="space-y-6">
        <?= csrf_field() ?>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Guest Details</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-sm font-medium mb-1">Full name *</label>
                    <input type="text" id="customer_name" name="customer_name" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_email" class="block text-sm font-medium mb-1">Email *</label>
                    <input type="email" id="customer_email" name="customer_email" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_phone" class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" id="customer_phone" name="customer_phone" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_nationality" class="block text-sm font-medium mb-1">Nationality</label>
                    <input type="text" id="customer_nationality" name="customer_nationality" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Stay &amp; Tent</h2>

            <div class="grid md:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="check_in" class="block text-sm font-medium mb-1">Check-in *</label>
                    <input type="date" id="check_in" name="check_in" required min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkIn) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="check_out" class="block text-sm font-medium mb-1">Check-out *</label>
                    <input type="date" id="check_out" name="check_out" required min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkOut) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="number_of_guests" class="block text-sm font-medium mb-1">Guests *</label>
                    <input type="number" id="number_of_guests" name="number_of_guests" min="1" max="10" value="<?= $guests ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div class="md:col-span-3">
                    <button type="button" id="showTentsBtn" class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-6 py-2.5 rounded-lg">
                        Show Available Tents
                    </button>
                </div>
            </div>

            <?php if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut): ?>
                <div class="border-t border-stone-100 mt-5 pt-5">
                    <input type="hidden" id="hiddenCheckIn" name="check_in" value="<?= e($checkIn) ?>">
                    <input type="hidden" id="hiddenCheckOut" name="check_out" value="<?= e($checkOut) ?>">
                    <input type="hidden" id="hiddenGuests" name="number_of_guests" value="<?= $guests ?>">

                    <?php if ($types === []): ?>
                        <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg text-sm">
                            No tents are available for <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?>.
                            <a href="<?= url('/staff/front_office/walkin') ?>" class="underline font-semibold">Try different dates</a>.
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-stone-500 mb-3">
                            Staying from <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?>
                            (<?= nights_between($checkIn, $checkOut) ?> night<?= nights_between($checkIn, $checkOut) > 1 ? 's' : '' ?>) with <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>.
                        </p>

                        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <?php foreach ($types as $type): ?>
                                <label class="tent-type-card relative border-2 rounded-xl p-4 cursor-pointer transition
                                      <?= $selectedType === (int) $type['id'] ? 'border-safari-600 bg-safari-50 ring-2 ring-safari-600/30' : 'border-stone-200 bg-white hover:border-safari-300' ?>">
                                    <input type="radio" name="tent_type" value="<?= (int) $type['id'] ?>"
                                           class="hidden tent-type-radio" <?= $selectedType === (int) $type['id'] ? 'checked' : '' ?>
                                           data-id="<?= (int) $type['id'] ?>">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <h3 class="font-bold text-safari-800"><?= e($type['name']) ?></h3>
                                            <p class="text-xs text-stone-500 mt-0.5">👥 <?= (int) $type['capacity'] ?> guests - <?= (int) $type['available_tents'] ?> tent<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> free</p>
                                        </div>
                                        <span class="material-symbols-outlined tent-check text-[20px] <?= $selectedType === (int) $type['id'] ? 'text-safari-600' : 'text-stone-300' ?>">check_circle</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-2"><?= e($type['description'] ?? '') ?></p>
                                    <p class="mt-3 pt-2 border-t border-dashed border-stone-200 font-bold text-safari-700">
                                        <?= lkr($type['min_nightly_rate']) ?><span class="text-[10px] font-normal text-stone-500">/night</span>
                                    </p>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($tentsOfType !== []): ?>
                            <div class="mt-5">
                                <h3 class="font-bold text-safari-800 mb-2">Select a physical tent</h3>
                                <div class="grid md:grid-cols-3 gap-3">
                                    <?php foreach ($tentsOfType as $tent): ?>
                                        <label class="border-2 rounded-lg p-3 cursor-pointer
                                              <?= (int) $tentsOfType[0]['id'] === (int) $tent['id'] ? 'border-safari-600 bg-safari-50' : 'border-stone-200 hover:border-safari-300' ?>">
                                            <input type="radio" name="tent_id" value="<?= (int) $tent['id'] ?>"
                                                   required <?= (int) $tentsOfType[0]['id'] === (int) $tent['id'] ? 'checked' : '' ?>>
                                            <span class="font-mono font-bold text-safari-700"><?= e($tent['tent_number']) ?></span>
                                            <span class="block text-xs text-stone-500 mt-1"><?= e($tent['status']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">🐆 Safari Drives</h2>
            <p class="text-sm text-stone-500 mb-4">Optional - select a safari package to add to the stay.</p>

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php
                $pkgMeta = [
                    ['icon' => '🌅', 'grad' => 'from-amber-400 to-orange-600'],
                    ['icon' => '🌇', 'grad' => 'from-orange-400 to-rose-600'],
                    ['icon' => '🌄', 'grad' => 'from-sky-400 to-indigo-600'],
                    ['icon' => '🐆', 'grad' => 'from-amber-500 to-stone-800'],
                    ['icon' => '🦜', 'grad' => 'from-emerald-400 to-teal-600'],
                    ['icon' => '🐘', 'grad' => 'from-stone-500 to-stone-800'],
                    ['icon' => '🐻', 'grad' => 'from-amber-600 to-stone-900'],
                    ['icon' => '📷', 'grad' => 'from-violet-400 to-purple-700'],
                    ['icon' => '🌙', 'grad' => 'from-indigo-500 to-slate-900'],
                    ['icon' => '⛺', 'grad' => 'from-red-400 to-stone-900'],
                    ['icon' => '🧺', 'grad' => 'from-lime-400 to-emerald-700'],
                    ['icon' => '👨‍👩‍👧', 'grad' => 'from-pink-400 to-rose-700'],
                ];
                foreach ($packages as $i => $p):
                    $meta = $pkgMeta[$i % count($pkgMeta)];
                    ?>
                    <label class="safari-pkg-card group relative border-2 rounded-3xl overflow-hidden cursor-pointer transition-all duration-300 block
                          border-stone-200 bg-white hover:border-safari-300 hover:shadow-xl hover:-translate-y-1">
                        <input type="radio" name="safari_package_id" value="<?= (int) $p['id'] ?>"
                               class="hidden pkg-radio"
                               data-name="<?= e($p['name']) ?>"
                               data-price="<?= (float) $p['base_price_per_person'] ?>"
                               data-duration="<?= e($p['duration'] ?? '') ?>"
                               data-desc="<?= e($p['description'] ?? '') ?>"
                               data-slot-id="<?= (int) ($p['time_slot_id'] ?? 0) ?>"
                               data-slot-label="<?= e(($p['slot_name'] ?? '') . ((!empty($p['start_time']) && !empty($p['end_time'])) ? ' (' . substr((string) $p['start_time'], 0, 5) . ' - ' . substr((string) $p['end_time'], 0, 5) . ')' : '')) ?>">

                        <div class="absolute top-4 right-4 z-10 bg-white/95 backdrop-blur rounded-full p-1 shadow-sm">
                            <span class="material-symbols-outlined pkg-check text-[20px] text-stone-300">check_circle</span>
                        </div>

                        <div class="h-24 bg-gradient-to-br <?= $meta['grad'] ?> relative">
                            <?php $pkgImg = safari_package_image((int) $p['id']); ?>
                            <?php if ($pkgImg !== null): ?>
                                <img src="<?= $pkgImg ?>" alt="<?= e($p['name']) ?>" class="absolute inset-0 w-full h-full object-cover">
                            <?php endif; ?>
                            <span class="absolute left-5 -bottom-6 w-14 h-14 rounded-2xl bg-white shadow-lg flex items-center justify-center text-3xl"><?= $meta['icon'] ?></span>
                        </div>

                        <div class="p-5 pt-9">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-bold text-safari-800 leading-snug"><?= e($p['name']) ?></h3>
                            </div>
                            <?php if (!empty($p['duration'])): ?>
                                <span class="inline-flex items-center gap-1 bg-safari-50 text-safari-700 text-[11px] font-bold px-2.5 py-1 rounded-full mt-1.5">
                                    ⏱ <?= e($p['duration']) ?>
                                </span>
                            <?php endif; ?>
                            <p class="text-sm text-stone-600 leading-relaxed mt-2.5"><?= e($p['description'] ?? '') ?></p>
                            <div class="mt-4 pt-3.5 border-t border-dashed border-stone-200 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold tracking-wider text-stone-400 block">Per person</span>
                                    <span class="font-display text-xl font-bold text-safari-700"><?= lkr($p['base_price_per_person']) ?></span>
                                </div>
                                <span class="text-xs font-semibold text-stone-400 group-hover:text-safari-600 transition-colors">
                                    Select package &rarr;
                                </span>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <div id="pkgDetails" class="hidden bg-safari-50 border border-safari-200 rounded-xl p-5 mt-6 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 id="pkgName" class="font-bold text-safari-800"></h3>
                        <p id="pkgDesc" class="text-xs text-stone-600 leading-relaxed"></p>
                    </div>
                    <span id="pkgDuration" class="bg-white text-safari-700 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap"></span>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="safari_date" class="block text-sm font-medium mb-1">Date</label>
                        <input type="date" id="safari_date" name="safari_date"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div id="slotField">
                        <label for="time_slot_id" class="block text-sm font-medium mb-1">Time slot</label>
                        <select id="time_slot_id" name="time_slot_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                            <?php foreach ($slots as $slot): ?>
                                <option value="<?= (int) $slot['id'] ?>"><?= e($slot['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="slotFixed" class="hidden">
                        <label class="block text-sm font-medium mb-1">Time slot</label>
                        <p class="border border-stone-300 bg-stone-50 rounded-lg px-3 py-2 text-sm text-stone-700" id="slotFixedText"></p>
                    </div>
                    <div>
                        <label for="safari_guests" class="block text-sm font-medium mb-1">Guests</label>
                        <input type="number" id="safari_guests" name="safari_guests" min="1" value="1" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                </div>
                <p class="text-sm text-stone-600">
                    Estimated total: <span id="pkgTotal" class="font-bold text-safari-800">-</span>
                </p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">🍽 Meal Plan</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label for="meal_plan_id" class="block text-sm font-medium mb-1">Meal plan (optional)</label>
                    <select id="meal_plan_id" name="meal_plan_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="">- None -</option>
                        <?php foreach (\App\Models\MealPlan::allWithMealTime('name ASC') as $mp): ?>
                            <?php if ((float) $mp['base_price_per_person'] <= 0) continue; ?>
                            <option value="<?= (int) $mp['id'] ?>"
                                    data-type="<?= e($mp['plan_type']) ?>"
                                    data-meal="<?= e($mp['meal_name'] ?? '') ?>"
                                    data-time="<?= e((!empty($mp['meal_name']) && !empty($mp['start_time']) && !empty($mp['end_time'])) ? ' (' . $mp['meal_name'] . ' ' . substr((string) $mp['start_time'], 0, 5) . ' - ' . substr((string) $mp['end_time'], 0, 5) . ')' : '') ?>">
                                <?= e($mp['name']) ?> (<?= lkr($mp['base_price_per_person']) ?>/person<?= $mp['plan_type'] === 'recurring' ? '/night' : '' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <div id="mealDateField">
                        <label for="meal_date" class="block text-sm font-medium mb-1">Meal date (for one-time plans)</label>
                        <input type="date" id="meal_date" name="meal_date"
                               <?php if ($checkIn !== '' && $checkOut !== ''): ?>min="<?= e($checkIn) ?>" max="<?= e(date('Y-m-d', strtotime($checkOut . ' -1 day'))) ?>"<?php else: ?>min="<?= e(date('Y-m-d')) ?>"<?php endif; ?>
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div id="mealRecurringNote" class="hidden">
                        <label class="block text-sm font-medium mb-1">Applies</label>
                        <p class="border border-stone-300 bg-stone-50 rounded-lg px-3 py-2 text-sm text-stone-700">
                            Every night of your stay<span id="mealTimeText"></span>
                        </p>
                    </div>
                </div>
                <div>
                    <label for="meal_guests" class="block text-sm font-medium mb-1">Guests</label>
                    <input type="number" id="meal_guests" name="meal_guests" min="1" max="<?= $guests ?>" value="<?= $guests ?>"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Payment</h2>
            <div class="flex gap-4 items-center">
                <div class="flex-1">
                    <label for="payment_method" class="block text-sm font-medium mb-1">Deposit payment method *</label>
                    <select id="payment_method" name="payment_method" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                    </select>
                </div>
                <p class="text-xs text-stone-500 pt-5">Deposit of <?= (float) settings('deposit_percentage', 30) ?>% is collected now, balance at check-out.</p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
                Create Walk-in Booking
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.safari-pkg-card');
    const details = document.getElementById('pkgDetails');
    const pkgName = document.getElementById('pkgName');
    const pkgDesc = document.getElementById('pkgDesc');
    const pkgDuration = document.getElementById('pkgDuration');
    const pkgTotal = document.getElementById('pkgTotal');
    const safariDate = document.getElementById('safari_date');
    const safariGuests = document.getElementById('safari_guests');
    const stayGuests = document.getElementById('number_of_guests');
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const slotField = document.getElementById('slotField');
    const slotFixed = document.getElementById('slotFixed');
    const slotFixedText = document.getElementById('slotFixedText');
    const slotSelect = document.getElementById('time_slot_id');
    const mealSelect = document.getElementById('meal_plan_id');
    const mealDate = document.getElementById('meal_date');
    const mealDateField = document.getElementById('mealDateField');
    const mealRecurringNote = document.getElementById('mealRecurringNote');
    const mealTimeText = document.getElementById('mealTimeText');
    const mealGuests = document.getElementById('meal_guests');
    const currency = '<?= e(settings('currency', 'LKR')) ?>';
    const walkinBase = '<?= url('/staff/front_office/walkin') ?>';
    const hiddenCheckIn = document.getElementById('hiddenCheckIn');
    const hiddenCheckOut = document.getElementById('hiddenCheckOut');
    const hiddenGuests = document.getElementById('hiddenGuests');

    function syncHidden() {
        if (hiddenCheckIn) {
            hiddenCheckIn.value = checkIn.value;
            hiddenCheckOut.value = checkOut.value;
            hiddenGuests.value = stayGuests.value;
        }
    }

    function showTents() {
        if (!checkIn.value || !checkOut.value) {
            alert('Please choose check-in and check-out dates first.');
            return;
        }
        if (checkOut.value <= checkIn.value) {
            alert('Check-out must be after check-in.');
            return;
        }
        const g = parseInt(stayGuests.value, 10) || 1;
        window.location.href = walkinBase + '?check_in=' + encodeURIComponent(checkIn.value) +
            '&check_out=' + encodeURIComponent(checkOut.value) + '&guests=' + g;
    }

    function toYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + day;
    }

    function fmt(n) {
        const v = Math.round(Number(n));
        return currency + ' ' + v.toLocaleString('en-US');
    }

    function refresh() {
        const checked = document.querySelector('.pkg-radio:checked');
        if (!checked) {
            details.classList.add('hidden');
            return;
        }
        details.classList.remove('hidden');
        pkgName.textContent = checked.dataset.name;
        pkgDesc.textContent = checked.dataset.desc;
        pkgDuration.textContent = '⏱ ' + checked.dataset.duration;
        pkgTotal.textContent = fmt(checked.dataset.price * (parseInt(safariGuests.value, 10) || 1)) + ' (' + fmt(checked.dataset.price) + ' × ' + (parseInt(safariGuests.value, 10) || 1) + ')';

        const fixedSlotId = parseInt(checked.dataset.slotId, 10) || 0;
        if (fixedSlotId > 0) {
            slotSelect.value = String(fixedSlotId);
            slotFixedText.textContent = checked.dataset.slotLabel || 'Fixed slot';
            slotSelect.required = false;
            slotField.classList.add('hidden');
            slotFixed.classList.remove('hidden');
        } else {
            slotSelect.required = false;
            slotField.classList.remove('hidden');
            slotFixed.classList.add('hidden');
        }

        if (checkIn.value && checkOut.value) {
            safariDate.min = checkIn.value;
            const last = new Date(checkOut.value);
            last.setDate(last.getDate() - 1);
            safariDate.max = toYmd(last);
            mealDate.min = checkIn.value;
            mealDate.max = toYmd(last);
        }
        const maxGuests = parseInt(stayGuests.value, 10) || 1;
        safariGuests.max = maxGuests;
        if (parseInt(safariGuests.value, 10) > maxGuests) {
            safariGuests.value = maxGuests;
        }
        mealGuests.max = maxGuests;
        if (parseInt(mealGuests.value, 10) > maxGuests) {
            mealGuests.value = maxGuests;
        }
    }

    cards.forEach(function (card) {
        const radio = card.querySelector('.pkg-radio');
        radio.addEventListener('change', function () {
            cards.forEach(function (c) {
                c.classList.remove('border-safari-600', 'bg-safari-50', 'ring-2', 'ring-safari-600/30');
                c.querySelector('.pkg-check').classList.remove('text-safari-600');
                c.querySelector('.pkg-check').classList.add('text-stone-300');
            });
            card.classList.add('border-safari-600', 'bg-safari-50', 'ring-2', 'ring-safari-600/30');
            card.querySelector('.pkg-check').classList.remove('text-stone-300');
            card.querySelector('.pkg-check').classList.add('text-safari-600');
            refresh();
        });
    });

    document.querySelectorAll('.tent-type-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const ci = checkIn.value;
            const co = checkOut.value;
            const g = parseInt(stayGuests.value, 10) || 1;
            window.location.href = walkinBase + '?check_in=' + encodeURIComponent(ci) +
                '&check_out=' + encodeURIComponent(co) + '&guests=' + g + '&tent_type=' + radio.dataset.id;
        });
    });

    function refreshMeal() {
        const opt = mealSelect.options[mealSelect.selectedIndex];
        if (!opt || opt.value === '') {
            mealDateField.classList.remove('hidden');
            mealRecurringNote.classList.add('hidden');
            mealDate.required = false;
            return;
        }
        const isOneTime = opt.dataset.type === 'one_time';
        mealDate.required = isOneTime;
        mealDateField.classList.toggle('hidden', !isOneTime);
        mealRecurringNote.classList.toggle('hidden', isOneTime);
        mealTimeText.textContent = opt.dataset.time || '';
        if (!isOneTime) {
            mealDate.value = '';
        }
    }

    mealSelect.addEventListener('change', refreshMeal);
    refreshMeal();

    [safariGuests, stayGuests, checkIn, checkOut, mealGuests].forEach(function (el) {
        el.addEventListener('input', function () {
            refresh();
            syncHidden();
        });
    });
    document.getElementById('showTentsBtn').addEventListener('click', showTents);
    refresh();
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>