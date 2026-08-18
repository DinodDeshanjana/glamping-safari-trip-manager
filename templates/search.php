<?php include __DIR__ . '/layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Refine search -->
    <div class="bg-white rounded-3xl shadow-sm border border-stone-200/80 p-6 md:p-8 mb-8">
        <h1 class="text-2xl font-bold text-stone-900 mb-4 font-display">Available Tents &amp; Suites</h1>
        <form method="post" action="<?= url('/search') ?>" class="grid md:grid-cols-4 gap-4 items-end">
            <?= csrf_field() ?>
            <div>
                <label for="check_in" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-in</label>
                <input type="date" id="check_in" name="check_in" required value="<?= e($checkIn) ?>"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-stone-900 focus:outline-none focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/20">
            </div>
            <div>
                <label for="check_out" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Check-out</label>
                <input type="date" id="check_out" name="check_out" required value="<?= e($checkOut) ?>"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-stone-900 focus:outline-none focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/20">
            </div>
            <div>
                <label for="guests" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Guests</label>
                <select id="guests" name="guests" class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-stone-900 focus:outline-none focus:border-terracotta-500 focus:ring-2 focus:ring-terracotta-500/20">
                    <?php for ($g = 1; $g <= 6; $g++): ?>
                        <option value="<?= $g ?>" <?= $g === $guests ? 'selected' : '' ?>><?= $g ?> Guest<?= $g > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="bg-terracotta-500 hover:bg-terracotta-600 text-white font-semibold py-2.5 px-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 active:translate-y-0">
                Update Search
            </button>
        </form>
    </div>

    <?php if (!$valid): ?>
        <div class="bg-amber-50 border border-amber-300 text-amber-900 px-5 py-4 rounded-2xl">
            Please enter valid dates to see availability.
        </div>
    <?php elseif ($types === []): ?>
        <div class="bg-stone-100 border border-stone-200/80 rounded-3xl p-12 text-center">
            <div class="text-5xl mb-3">⛺</div>
            <h2 class="text-xl font-bold text-stone-800 mb-2">No tents available</h2>
            <p class="text-stone-500">Try different dates or select fewer guests.</p>
        </div>
    <?php else: ?>
        <div class="mb-6 text-sm text-stone-600">
            Showing tent types available from <strong><?= e(format_date($checkIn)) ?></strong> to <strong><?= e(format_date($checkOut)) ?></strong>
            (<?= $nights ?> night<?= $nights > 1 ? 's' : '' ?>, <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>).
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $tentImages = [
                url('/assets/images/Tent/279124493.jpg'),
                url('/assets/images/Tent/320214946.jpg'),
                url('/assets/images/Tent/320214986.jpg'),
                url('/assets/images/Tent/358510152.jpg'),
                url('/assets/images/Tent/358510579.jpg'),
                url('/assets/images/Tent/358513087.jpg'),
                url('/assets/images/Tent/358513120.jpg'),
            ];
            $imgIdx = 0;
            ?>
            <?php foreach ($types as $type): ?>
                <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 border border-stone-200/80 overflow-hidden flex flex-col justify-between hover:border-terracotta-300">
                    <div class="relative aspect-[16/10] overflow-hidden">
                        <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= tent_type_image((int) $type['id']) ?? $tentImages[$imgIdx % count($tentImages)] ?>"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 px-6 py-5 text-white">
                            <h3 class="font-bold text-lg"><?= e($type['name']) ?></h3>
                            <p class="text-stone-300 text-xs mt-0.5"><?= (int) $type['available_tents'] ?> tent<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> available</p>
                        </div>
                    </div>
                    <?php $imgIdx++; ?>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap gap-2 mb-4 text-xs font-medium">
                                <?php if ((int) $type['capacity']): ?>
                                    <span class="bg-stone-100 text-stone-700 px-3 py-1 rounded-full">👥 <?= (int) $type['capacity'] ?> guests</span>
                                <?php endif; ?>
                                <?php if ((int) $type['has_ac']): ?>
                                    <span class="bg-stone-100 text-stone-700 px-3 py-1 rounded-full">❄️ AC</span>
                                <?php endif; ?>
                                <?php if ((int) $type['has_private_bath']): ?>
                                    <span class="bg-stone-100 text-stone-700 px-3 py-1 rounded-full">🚿 Private bath</span>
                                <?php endif; ?>
                                <?php if ((int) $type['has_private_pool']): ?>
                                    <span class="bg-stone-100 text-stone-700 px-3 py-1 rounded-full">🏊 Private pool</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-stone-600 mb-6 line-clamp-3 leading-relaxed"><?= e($type['description'] ?? '') ?></p>
                        </div>
                        <div class="flex items-end justify-between pt-4 border-t border-stone-100">
                            <div>
                                <p class="text-xs text-stone-500">from</p>
                                <p class="text-xl font-bold text-terracotta-600"><?= lkr($type['min_nightly_rate']) ?></p>
                                <p class="text-xs text-stone-500">per night</p>
                            </div>
                            <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests . '&tent_type=' . (int) $type['id']) ?>"
                               class="bg-terracotta-500 hover:bg-terracotta-600 text-white font-semibold px-5 py-2.5 rounded-full shadow-md shadow-terracotta-500/25 transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layouts/footer.php'; ?>