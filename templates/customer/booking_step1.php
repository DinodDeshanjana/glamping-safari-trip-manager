<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-safari-800">Step 1 - Choose Your Tent</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500 overflow-x-auto no-scrollbar pb-1 -mx-4 px-4 sm:mx-0 sm:px-0">
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full whitespace-nowrap shrink-0">1 Tent</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">2 Safari</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">3 Meals</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">4 Guests</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">5 Review</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">6 Pay</span>
            <span class="px-1 shrink-0">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full whitespace-nowrap shrink-0">7 Done</span>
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
                $tentImages = [
                    url('/assets/images/Tent/279124493.jpg'),
                    url('/assets/images/Tent/320214946.jpg'),
                    url('/assets/images/Tent/320214986.jpg'),
                    url('/assets/images/Tent/358510152.jpg'),
                    url('/assets/images/Tent/358510579.jpg'),
                    url('/assets/images/Tent/358513087.jpg'),
                    url('/assets/images/Tent/358513120.jpg'),
                ];
                ?>
                <div class="grid md:grid-cols-2 gap-5">
                    <?php foreach ($cards as $i => $type): ?>
                        <?php
                        $allImgs = tent_type_images((int) $type['id']);
                        $img = $allImgs[0] ?? (tent_type_image((int) $type['id']) ?? $tentImages[$i % count($tentImages)]);
                        $gallery = !empty($allImgs) ? $allImgs : [$img];
                        $step1Payload = [
                            'id' => (int) $type['id'],
                            'name' => $type['name'],
                            'capacity' => (int) $type['capacity'],
                            'price' => lkr($type['min_nightly_rate']),
                            'priceRaw' => (float) $type['min_nightly_rate'],
                            'description' => $type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.',
                            'has_ac' => (int) ($type['has_ac'] ?? 0),
                            'has_private_bath' => (int) ($type['has_private_bath'] ?? 1),
                            'has_private_pool' => (int) ($type['has_private_pool'] ?? 0),
                            'available_tents' => (int) ($type['available_tents'] ?? 1),
                            'images' => $gallery,
                            'bookUrl' => 'javascript:goType(' . (int) $type['id'] . ')',
                            'btnText' => 'Select This Suite',
                        ];
                        ?>
                        <label data-tent='<?= e(json_encode($step1Payload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>'
                               class="tent-card group cursor-pointer rounded-2xl overflow-hidden transition border-2
                              <?= $selectedType === (int) $type['id'] ? 'border-safari-600 ring-2 ring-safari-600/30 shadow-lg' : 'border-stone-200 bg-white hover:border-safari-300 hover:shadow-md' ?>">
                            <input type="radio" name="tent_type" value="<?= (int) $type['id'] ?>"
                                   class="hidden" <?= $selectedType === (int) $type['id'] ? 'checked' : '' ?>
                                   onchange="goType(this.value)">
                            <div class="relative aspect-[16/9] overflow-hidden bg-stone-900">
                                <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                     src="<?= e($img) ?>"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-stone-900/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between text-white">
                                    <div>
                                        <h3 class="font-bold text-lg leading-tight"><?= e($type['name']) ?></h3>
                                        <p class="text-xs text-stone-300"><?= (int) $type['available_tents'] ?> tent<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> available</p>
                                    </div>
                                    <span class="bg-white/90 backdrop-blur text-safari-800 font-bold px-3 py-1 rounded-full text-sm whitespace-nowrap">
                                        <?= lkr($type['min_nightly_rate']) ?><span class="text-[10px] font-normal text-stone-500">/night</span>
                                    </span>
                                </div>
                                <?php if (count($gallery) > 1): ?>
                                <div class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1 border border-white/15">
                                    <span class="material-symbols-outlined text-[14px]">photo_library</span> <?= count($gallery) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <div class="flex flex-wrap gap-2 text-xs">
                                        <span class="bg-stone-100 px-2 py-0.5 rounded">👥 <?= (int) $type['capacity'] ?></span>
                                        <?php if ((int) $type['has_ac']): ?><span class="bg-stone-100 px-2 py-0.5 rounded">❄️ AC</span><?php endif; ?>
                                        <?php if ((int) $type['has_private_bath']): ?><span class="bg-stone-100 px-2 py-0.5 rounded">🚿 Private bath</span><?php endif; ?>
                                        <?php if ((int) $type['has_private_pool']): ?><span class="bg-sky-100 text-sky-800 px-2 py-0.5 rounded">🏊 Pool</span><?php endif; ?>
                                    </div>
                                    <button type="button" class="tent-details-btn inline-flex items-center gap-1 text-[11px] font-bold text-safari-700 hover:text-safari-900 bg-safari-50 hover:bg-safari-100 px-2.5 py-1 rounded-full border border-safari-200 transition-colors">
                                        Details <span class="material-symbols-outlined text-[14px]">visibility</span>
                                    </button>
                                </div>
                                <p class="text-xs text-stone-500 line-clamp-2"><?= e($type['description'] ?? '') ?></p>
                                <?php if ($guests > (int) $type['capacity']): ?>
                                    <p class="text-xs text-amber-700 mt-1">(+<?= lkr(settings('extra_guest_fee', 5000)) ?>/guest/night)</p>
                                <?php endif; ?>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <?php if ($onlySelected): ?>
                    <?php $selected = $filtered[0]; ?>
                    <div class="bg-white rounded-2xl shadow-lg border-2 border-safari-600 overflow-hidden mt-6">
                        <div class="grid md:grid-cols-2">
                            <div class="relative aspect-[4/3] md:aspect-auto overflow-hidden bg-stone-900">
                                <img alt="<?= e($selected['name']) ?>" class="w-full h-full object-cover"
                                     src="<?= tent_type_image((int) $selected['id']) ?? $tentImages[max(0, array_search((int) $selected['id'], array_column($types, 'id'), true)) % count($tentImages)] ?>"/>
                                <div class="absolute top-4 left-4 bg-safari-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                                    Your Selection
                                </div>
                            </div>
                            <div class="p-6 md:p-8 flex flex-col">
                                <h2 class="font-bold text-2xl text-safari-800"><?= e($selected['name']) ?></h2>
                                <p class="text-stone-600 text-sm leading-relaxed mt-2"><?= e($selected['description'] ?? '') ?></p>

                                <div class="grid grid-cols-2 gap-3 mt-5 text-sm">
                                    <div class="bg-stone-50 rounded-xl p-3">
                                        <span class="block text-xs text-stone-500">Sleeps</span>
                                        <span class="font-bold text-stone-800">👥 <?= (int) $selected['capacity'] ?> guests</span>
                                    </div>
                                    <div class="bg-stone-50 rounded-xl p-3">
                                        <span class="block text-xs text-stone-500">Availability</span>
                                        <span class="font-bold text-stone-800"><?= (int) $selected['available_tents'] ?> tent<?= (int) $selected['available_tents'] > 1 ? 's' : '' ?></span>
                                    </div>
                                    <div class="bg-stone-50 rounded-xl p-3">
                                        <span class="block text-xs text-stone-500">Rate</span>
                                        <span class="font-bold text-safari-700"><?= lkr($selected['min_nightly_rate']) ?><span class="text-xs font-normal text-stone-500">/night</span></span>
                                    </div>
                                    <div class="bg-stone-50 rounded-xl p-3">
                                        <span class="block text-xs text-stone-500">Stay</span>
                                        <span class="font-bold text-stone-800"><?= nights_between($checkIn, $checkOut) ?> night<?= nights_between($checkIn, $checkOut) > 1 ? 's' : '' ?></span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2 mt-4 text-xs">
                                    <?php if ((int) $selected['has_ac']): ?><span class="bg-stone-100 px-2 py-1 rounded-full">❄️ AC</span><?php endif; ?>
                                    <?php if ((int) $selected['has_private_bath']): ?><span class="bg-stone-100 px-2 py-1 rounded-full">🚿 Private bath</span><?php endif; ?>
                                    <?php if ((int) $selected['has_private_pool']): ?><span class="bg-sky-100 text-sky-800 px-2 py-1 rounded-full">🏊 Private pool</span><?php endif; ?>
                                    <?php if ($guests > (int) $selected['capacity']): ?>
                                        <span class="bg-amber-50 text-amber-700 px-2 py-1 rounded-full">+<?= lkr(settings('extra_guest_fee', 5000)) ?>/guest/night</span>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-auto pt-5">
                                    <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests) ?>"
                                       class="text-sm text-safari-600 underline font-semibold">Change tent type</a>
                                </div>
                            </div>
                        </div>
                    </div>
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

                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <p class="text-sm text-stone-500">
                            Staying from <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?> for
                            <?= nights_between($checkIn, $checkOut) ?> night(s) with <?= $guests ?> guest(s).
                        </p>
                        <button type="submit" class="w-full sm:w-auto bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg text-center">
                            Continue to Extras &rarr;
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<script>
function goType(id) {
    window.location.href = '<?= url('/booking/step1') ?>?check_in=<?= urlencode($checkIn) ?>' +
        '&check_out=<?= urlencode($checkOut) ?>&guests=<?= (int) $guests ?>&tent_type=' + id;
}
</script>

<?php include __DIR__ . '/../partials/tent_modal.php'; ?>
<?php include __DIR__ . '/../layouts/footer.php'; ?>