<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 2 - Choose Your Safari Tours</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <a href="<?= url('/booking/step1') ?>" class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 Tent &#10003;</a>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">2 Safari</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">3 Meals</span>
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

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 mt-4">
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
                          <?= $i === 0 ? 'border-safari-600 ring-2 ring-safari-600/30 bg-safari-50' : 'border-stone-200 bg-white hover:border-safari-300 hover:shadow-xl hover:-translate-y-1' ?>">
                        <input type="radio" name="safari_package_id" value="<?= (int) $p['id'] ?>"
                               class="hidden pkg-radio" required <?= $i === 0 ? 'checked' : '' ?>
                               data-name="<?= e($p['name']) ?>"
                               data-price="<?= (float) $p['base_price_per_person'] ?>"
                               data-duration="<?= e($p['duration'] ?? '') ?>"
                               data-desc="<?= e($p['description'] ?? '') ?>"
                               data-slot-id="<?= (int) ($p['time_slot_id'] ?? 0) ?>"
                               data-slot-label="<?= e(($p['slot_name'] ?? '') . ((!empty($p['start_time']) && !empty($p['end_time'])) ? ' (' . substr((string) $p['start_time'], 0, 5) . ' - ' . substr((string) $p['end_time'], 0, 5) . ')' : '')) ?>">

                        <div class="absolute top-4 right-4 z-10 bg-white/95 backdrop-blur rounded-full p-1 shadow-sm">
                            <span class="material-symbols-outlined pkg-check text-[20px] <?= $i === 0 ? 'text-safari-600' : 'text-stone-300' ?>">check_circle</span>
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

            <div id="pkgDetails" class="hidden bg-safari-50 border border-safari-200 rounded-xl p-5 space-y-3">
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
                        <input type="date" id="safari_date" name="safari_date" required
                               min="<?= e($booking['check_in']) ?>" max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div id="slotField">
                        <label for="time_slot_id" class="block text-sm font-medium mb-1">Time slot</label>
                        <select id="time_slot_id" name="time_slot_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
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
                        <input type="number" id="safari_guests" name="safari_guests" min="1" max="<?= (int) $booking['number_of_guests'] ?>"
                               value="<?= (int) $booking['number_of_guests'] ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm text-stone-600">
                        Estimated total: <span id="pkgTotal" class="font-bold text-safari-800">-</span>
                    </p>
                    <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
                        + Add Safari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="mt-8 flex justify-end">
        <a href="<?= url('/booking/step3') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
            Continue to Meals &rarr;
        </a>
    </div>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.safari-pkg-card');
    const details = document.getElementById('pkgDetails');
    const pkgName = document.getElementById('pkgName');
    const pkgDesc = document.getElementById('pkgDesc');
    const pkgDuration = document.getElementById('pkgDuration');
    const pkgTotal = document.getElementById('pkgTotal');
    const guestsInput = document.getElementById('safari_guests');
    const slotField = document.getElementById('slotField');
    const slotFixed = document.getElementById('slotFixed');
    const slotFixedText = document.getElementById('slotFixedText');
    const slotSelect = document.getElementById('time_slot_id');

    function fmt(n) {
        const v = Math.round(Number(n));
        return 'Rs. ' + v.toLocaleString('en-US');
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
        pkgTotal.textContent = fmt(checked.dataset.price * (parseInt(guestsInput.value, 10) || 1)) + ' (' + fmt(checked.dataset.price) + ' × ' + (parseInt(guestsInput.value, 10) || 1) + ')';

        const fixedSlotId = parseInt(checked.dataset.slotId, 10) || 0;
        if (fixedSlotId > 0) {
            slotSelect.value = String(fixedSlotId);
            slotFixedText.textContent = checked.dataset.slotLabel || 'Fixed slot';
            slotSelect.required = false;
            slotField.classList.add('hidden');
            slotFixed.classList.remove('hidden');
        } else {
            slotSelect.required = true;
            slotField.classList.remove('hidden');
            slotFixed.classList.add('hidden');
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

    guestsInput.addEventListener('input', refresh);
    refresh();
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
