<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- Hero -->
<section class="relative bg-safari-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20">
        <div class="max-w-2xl">
            <p class="text-amber-400 font-semibold tracking-widest uppercase text-sm mb-3">Yala National Park, Sri Lanka</p>
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">
                Luxury Glamping &amp; Unforgettable Wildlife Safaris
            </h1>
            <p class="text-safari-100 text-lg mb-8">
                Sleep in safari tents under the stars, wake to birdsong, and track leopards in the wild.
                Your Sri Lanka Yala Safari adventure starts here.
            </p>
        </div>
    </div>
</section>

<!-- Search form -->
<section class="max-w-7xl mx-auto px-4 -mt-10 relative z-10">
    <div class="bg-white rounded-xl shadow-xl border border-stone-200 p-6">
        <h2 class="font-bold text-safari-800 text-lg mb-4">Check availability</h2>
        <form method="post" action="<?= url('/search') ?>" class="grid md:grid-cols-4 gap-4 items-end">
            <?= csrf_field() ?>
            <div>
                <label for="check_in" class="block text-sm font-medium mb-1">Check-in</label>
                <input type="date" id="check_in" name="check_in" required min="<?= e($today) ?>"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
            </div>
            <div>
                <label for="check_out" class="block text-sm font-medium mb-1">Check-out</label>
                <input type="date" id="check_out" name="check_out" required min="<?= e($today) ?>"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
            </div>
            <div>
                <label for="guests" class="block text-sm font-medium mb-1">Guests</label>
                <select id="guests" name="guests" class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
                    <?php for ($g = 1; $g <= 6; $g++): ?>
                        <option value="<?= $g ?>"><?= $g ?> guest<?= $g > 1 ? 's' : '' ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold py-2.5 rounded-lg">
                Search Tents
            </button>
        </form>
    </div>
</section>

<!-- Features -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
            <div class="text-4xl mb-3">⛺</div>
            <h3 class="font-bold text-safari-800 mb-2">Luxury Safari Tents</h3>
            <p class="text-sm text-stone-600">From classic canvas tents to pool suites - every tent has a private bath and veranda.</p>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
            <div class="text-4xl mb-3">🐆</div>
            <h3 class="font-bold text-safari-800 mb-2">Expert-Led Safaris</h3>
            <p class="text-sm text-stone-600">Morning, evening, full-day and night safaris guided by wildlife experts in open jeeps.</p>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
            <div class="text-4xl mb-3">🍛</div>
            <h3 class="font-bold text-safari-800 mb-2">Camp Dining</h3>
            <p class="text-sm text-stone-600">Sri Lankan buffets, BBQs under the stars and picnic breakfasts for early starts.</p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>