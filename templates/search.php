<?php include __DIR__ . '/layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Refine search -->
    <div class="bg-white rounded-xl shadow border border-stone-200 p-6 mb-8">
        <h1 class="text-2xl font-bold text-safari-800 mb-4">Available Tents</h1>
        <form method="post" action="<?= url('/search') ?>" class="grid md:grid-cols-4 gap-4 items-end">
            <?= csrf_field() ?>
            <div>
                <label for="check_in" class="block text-sm font-medium mb-1">Check-in</label>
                <input type="date" id="check_in" name="check_in" required value="<?= e($checkIn) ?>"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="check_out" class="block text-sm font-medium mb-1">Check-out</label>
                <input type="date" id="check_out" name="check_out" required value="<?= e($checkOut) ?>"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="guests" class="block text-sm font-medium mb-1">Guests</label>
                <select id="guests" name="guests" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <?php for ($g = 1; $g <= 6; $g++): ?>
                        <option value="<?= $g ?>" <?= $g === $guests ? 'selected' : '' ?>><?= $g ?> guest<?= $g > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold py-2.5 rounded-lg">
                Update Search
            </button>
        </form>
    </div>

    <?php if (!$valid): ?>
        <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg">
            Please enter valid dates to see availability.
        </div>
    <?php elseif ($types === []): ?>
        <div class="bg-stone-100 border border-stone-200 rounded-xl p-10 text-center">
            <div class="text-5xl mb-3">🌵</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">No tents available</h2>
            <p class="text-stone-500">Try different dates or fewer nights.</p>
        </div>
    <?php else: ?>
        <div class="mb-6 text-sm text-stone-600">
            Showing tent types available from <strong><?= e(format_date($checkIn)) ?></strong> to <strong><?= e(format_date($checkOut)) ?></strong>
            (<?= $nights ?> night<?= $nights > 1 ? 's' : '' ?>, <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>).
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($types as $type): ?>
                <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden flex flex-col">
                    <div class="bg-safari-700 text-white px-5 py-4">
                        <h3 class="font-bold text-lg"><?= e($type['name']) ?></h3>
                        <p class="text-safari-100 text-xs"><?= (int) $type['available_tents'] ?> tent<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> available</p>
                    </div>
                    <div class="p-5 flex-1">
                        <div class="flex flex-wrap gap-2 mb-3 text-xs">
                            <?php if ((int) $type['capacity']): ?>
                                <span class="bg-stone-100 px-2 py-1 rounded">👥 <?= (int) $type['capacity'] ?> guests</span>
                            <?php endif; ?>
                            <?php if ((int) $type['has_ac']): ?>
                                <span class="bg-stone-100 px-2 py-1 rounded">❄️ AC</span>
                            <?php endif; ?>
                            <?php if ((int) $type['has_private_bath']): ?>
                                <span class="bg-stone-100 px-2 py-1 rounded">🚿 Private bath</span>
                            <?php endif; ?>
                            <?php if ((int) $type['has_private_pool']): ?>
                                <span class="bg-sky-100 text-sky-800 px-2 py-1 rounded">🏊 Private pool</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-stone-600 mb-4 line-clamp-3"><?= e($type['description'] ?? '') ?></p>
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-xs text-stone-500">from</p>
                                <p class="text-xl font-bold text-safari-700"><?= lkr($type['min_nightly_rate']) ?></p>
                                <p class="text-xs text-stone-500">per night (seasonal pricing)</p>
                            </div>
                            <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests . '&tent_type=' . (int) $type['id']) ?>"
                               class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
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