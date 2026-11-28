<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Flash Messages (success / error / warning / info) -->
    <?php include __DIR__ . '/_flash.php'; ?>

    <!-- Stepper Navigation (4-Milestone UX) -->
    <?php
    $activeStep = 2;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Sub-navigation between Safari and Meals within Milestone 2 -->
    <div class="flex items-center gap-2 mb-6 bg-slate-100 p-1.5 rounded-2xl max-w-md mx-auto sm:mx-0">
        <a href="<?= url('/booking/step2') ?>" class="flex-1 py-2 px-3 rounded-xl text-xs font-black text-center transition-all flex items-center justify-center gap-1.5 bg-white text-slate-900 shadow-sm">
            <span>🐆 1. Safari Tours</span>
            <?php if (!empty($safaris)): ?>
                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold flex items-center justify-center"><?= count($safaris) ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= url('/booking/step3') ?>" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold text-center text-slate-500 hover:text-slate-900 transition-all flex items-center justify-center gap-1.5">
            <span>🍛 2. Meal Plans</span>
            <span class="text-[10px] text-slate-400 font-normal">Next</span>
        </a>
    </div>

    <!-- Header & Trip Context -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 2 of 4 &bull; Experiences (Safaris)
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Optional Add-on
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Enhance With Wildlife Safari Drives
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Experience expert-guided 4x4 leopard safaris in Yala National Park during your stay. (Safaris are optional)
                </p>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-800 text-xs font-semibold shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[#F68A1E] text-[18px]">calendar_today</span>
                <span>Stay: <strong><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Active Safaris In This Booking -->
    <?php if ($safaris !== []): ?>
        <div class="bg-white rounded-[28px] shadow-sm border border-emerald-200/80 p-6 sm:p-7 mb-8 bg-emerald-50/20">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-800 flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[18px]">done_all</span>
                    </span>
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-[#0F172A] font-display">Added Safaris (<?= count($safaris) ?>)</h2>
                        <p class="text-xs text-stone-500">These expeditions are booked for your stay.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <?php foreach ($safaris as $s): ?>
                    <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center text-xl shrink-0">
                                🐆
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-[#0F172A]"><?= e($s['package_name']) ?></h3>
                                <p class="text-xs text-stone-500 font-medium mt-0.5">
                                    <?= e(format_date($s['safari_date'])) ?> &bull; <?= e($s['safari_type'] ?? $s['slot_name']) ?> (<?= e(substr((string) ($s['start_time'] ?? '06:00:00'), 0, 5)) ?>&ndash;<?= e(substr((string) ($s['end_time'] ?? '09:00:00'), 0, 5)) ?>) &bull; <?= (int) $s['guest_count'] ?> Guests
                                </p>
                            </div>
                        </div>

                        <form method="post" action="<?= url('/booking/step2') ?>" onsubmit="return confirm('Remove this safari expedition?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove_safari">
                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                            <button type="submit" class="w-8 h-8 rounded-full bg-rose-50 border border-rose-200 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors flex items-center justify-center shadow-sm" title="Remove safari">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Safari Package Add Section -->
    <div class="bg-white rounded-[32px] shadow-sm border border-stone-200/80 p-6 sm:p-8 mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#F68A1E] shrink-0">
                <span class="material-symbols-outlined text-[20px]">explore</span>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-[#0F172A] font-display">Select Safari Package</h2>
                <p class="text-xs text-stone-500 font-medium">Tap a card or <strong>Details</strong> for full tour information, then click <strong>Select</strong> to choose your date, guests and add it to your booking.</p>
            </div>
        </div>

        <form method="post" action="<?= url('/booking/step2') ?>" id="safariAddForm" class="space-y-6"
              data-date-min="<?= e($booking['check_in']) ?>"
              data-date-max="<?= e(date('Y-m-d', strtotime($booking['check_out'] . ' -1 day'))) ?>"
              data-default-date="<?= e($booking['check_in']) ?>"
              data-guests-max="<?= (int) $booking['number_of_guests'] ?>"
              data-default-guests="<?= (int) $booking['number_of_guests'] ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_safari">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php
                $pkgMeta = [
                    ['icon' => '🌅', 'grad' => 'from-amber-500 to-orange-600'],
                    ['icon' => '🌇', 'grad' => 'from-orange-500 to-rose-600'],
                    ['icon' => '🌄', 'grad' => 'from-sky-500 to-indigo-600'],
                ];
                foreach ($packages as $i => $pkg):
                    $meta = $pkgMeta[$i % count($pkgMeta)];
                    $imgs = safari_package_images((int) $pkg['id']);
                    $heroImg = $imgs[0] ?? null;
                    $safariType = $pkg['safari_type'] ?? $pkg['slot_name'] ?? 'Morning';
                    $startTime = substr((string) ($pkg['start_time'] ?? '06:00:00'), 0, 5);
                    $endTime = substr((string) ($pkg['end_time'] ?? '09:00:00'), 0, 5);
                    $slotLabel = $safariType . ' (' . $startTime . ' - ' . $endTime . ')';
                    $durationText = !empty($pkg['duration']) ? (string)$pkg['duration'] : '3-4 Hours';
                    $pricePerPerson = (float) ($pkg['base_price_per_person'] ?? $pkg['price_per_person'] ?? 0);
                    ?>
                    <label class="safari-pkg-card group relative flex flex-col rounded-[24px] border-2 border-stone-200/80 bg-white hover:border-[#FED7AA] transition-all duration-300 cursor-pointer overflow-hidden shadow-sm hover:shadow-lg">
                        <input type="radio" name="safari_package_id" value="<?= (int) $pkg['id'] ?>"
                               class="pkg-radio hidden"
                               data-name="<?= e($pkg['name']) ?>"
                               data-desc="<?= e($pkg['description'] ?? '') ?>"
                               data-duration="<?= e($durationText) ?>"
                               data-price="<?= $pricePerPerson ?>"
                               data-safari-type="<?= e($safariType) ?>"
                               data-time-range="<?= e($startTime . ' – ' . $endTime) ?>"
                               data-slot-label="<?= e($slotLabel) ?>">

                        <!-- Image / Icon Header -->
                        <div class="relative aspect-[16/10] overflow-hidden bg-stone-900">
                            <?php if ($heroImg): ?>
                                <img src="<?= e($heroImg) ?>" alt="<?= e($pkg['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br <?= $meta['grad'] ?> flex items-center justify-center text-4xl">
                                    <?= $meta['icon'] ?>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-transparent to-transparent"></div>
                            
                            <!-- Details Button on Image -->
                            <button type="button" 
                                    class="open-safari-details-btn absolute top-3.5 left-3.5 z-10 px-3 py-1 rounded-full bg-black/60 hover:bg-black/85 text-white backdrop-blur-md border border-white/20 shadow-sm text-[11px] font-bold inline-flex items-center gap-1 transition-all cursor-pointer hover:scale-105"
                                    data-pkg-id="<?= (int) $pkg['id'] ?>"
                                    data-pkg-name="<?= e($pkg['name']) ?>"
                                    data-pkg-desc="<?= e($pkg['description'] ?? '') ?>"
                                    data-pkg-duration="<?= e($durationText) ?>"
                                    data-pkg-price="<?= $pricePerPerson ?>"
                                    data-pkg-formatted-price="<?= e(lkr($pricePerPerson)) ?>"
                                    data-pkg-slot-label="<?= e($slotLabel) ?>"
                                    data-pkg-images='<?= json_encode($imgs, JSON_HEX_APOS | JSON_HEX_QUOT) ?>'
                                    title="View safari photo gallery & tour details">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                <span>Details</span>
                            </button>

                            <!-- Selection Check Badge -->
                            <span class="absolute top-3.5 right-3.5 pkg-check w-7 h-7 rounded-full bg-white/90 backdrop-blur border border-white/60 flex items-center justify-center text-stone-300 shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            </span>

                            <!-- Hover Cue -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <span class="bg-white/95 backdrop-blur text-stone-900 text-xs font-extrabold px-3.5 py-2 rounded-full shadow-lg flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">visibility</span> View Details
                                </span>
                            </div>

                            <div class="absolute bottom-3 left-4 right-4 text-white">
                                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-[#F6DE95]"><?= e($safariType) ?> &bull; <?= e($durationText) ?></span>
                                <h3 class="font-bold text-base leading-tight mt-0.5"><?= e($pkg['name']) ?></h3>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed mb-4"><?= e($pkg['description'] ?? '') ?></p>
                            
                            <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-stone-400 block">Rate Per Guest</span>
                                    <span class="text-base sm:text-lg font-black text-[#0F172A] font-display"><?= lkr($pricePerPerson) ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" 
                                            class="open-safari-details-btn px-2.5 py-1 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold text-xs transition-colors inline-flex items-center gap-1 cursor-pointer"
                                            data-pkg-id="<?= (int) $pkg['id'] ?>"
                                            data-pkg-name="<?= e($pkg['name']) ?>"
                                            data-pkg-desc="<?= e($pkg['description'] ?? '') ?>"
                                            data-pkg-duration="<?= e($durationText) ?>"
                                            data-pkg-price="<?= $pricePerPerson ?>"
                                            data-pkg-formatted-price="<?= e(lkr($pricePerPerson)) ?>"
                                            data-pkg-slot-label="<?= e($slotLabel) ?>"
                                            data-pkg-images='<?= json_encode($imgs, JSON_HEX_APOS | JSON_HEX_QUOT) ?>'>
                                        <span>Details</span>
                                        <span class="material-symbols-outlined text-[14px]">open_in_full</span>
                                    </button>
                                    <button type="button"
                                            class="safari-select-btn px-2.5 py-1 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs shadow-sm transition-colors inline-flex items-center gap-1 cursor-pointer">
                                        <span>Select</span>
                                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
        </form>
    </div>

    <!-- Navigation Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-200/80">
        <a href="<?= url('/booking/step1') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-slate-100 transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Back to Tent Suite</span>
        </a>

        <a href="<?= url('/booking/step3') ?>" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
            <span><?= $safaris === [] ? 'Skip Safaris & Continue to Meals' : 'Continue to Meal Plans (' . count($safaris) . ' Added)' ?></span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

</div>

<script>
(function () {
    var form = document.getElementById('safariAddForm');
    var cards = document.querySelectorAll('.safari-pkg-card');

    if (!form || !cards.length) { return; }

    function highlightCard(card) {
        cards.forEach(function (c) {
            c.classList.remove('border-[#F68A1E]', 'bg-[#FFF7ED]/30', 'ring-2', 'ring-[#F68A1E]/20');
            var chk = c.querySelector('.pkg-check');
            if (chk) {
                chk.classList.remove('text-[#F68A1E]', 'bg-[#FFF7ED]');
                chk.classList.add('text-stone-300');
            }
        });
        if (!card) { return; }
        card.classList.add('border-[#F68A1E]', 'bg-[#FFF7ED]/30', 'ring-2', 'ring-[#F68A1E]/20');
        var chk = card.querySelector('.pkg-check');
        if (chk) {
            chk.classList.remove('text-stone-300');
            chk.classList.add('text-[#F68A1E]', 'bg-[#FFF7ED]');
        }
    }

    function openSafariModal(btn, mode) {
        if (!btn) { return; }

        var images = [];
        try {
            images = JSON.parse(btn.getAttribute('data-pkg-images') || '[]');
        } catch (err) {
            images = [];
        }

        var pkgId = btn.getAttribute('data-pkg-id');

        // Only mark the package as selected when opening the selection flow
        if (mode === 'select') {
            var radio = form.querySelector('.pkg-radio[value="' + pkgId + '"]');
            if (radio) {
                radio.checked = true;
                highlightCard(radio.closest('.safari-pkg-card'));
            }
        }

        var data = {
            id: pkgId,
            mode: mode,
            name: btn.getAttribute('data-pkg-name'),
            description: btn.getAttribute('data-pkg-desc'),
            duration: btn.getAttribute('data-pkg-duration'),
            price: btn.getAttribute('data-pkg-price'),
            priceRaw: btn.getAttribute('data-pkg-price'),
            formattedPrice: btn.getAttribute('data-pkg-formatted-price'),
            slotLabel: btn.getAttribute('data-pkg-slot-label'),
            images: images,
            booking: {
                formId: form.id,
                dateMin: form.dataset.dateMin,
                dateMax: form.dataset.dateMax,
                defaultDate: form.dataset.defaultDate,
                guestsMax: parseInt(form.dataset.guestsMax, 10) || 1,
                defaultGuests: parseInt(form.dataset.defaultGuests, 10) || 1
            }
        };

        if (typeof window.openSafariDetailsModal === 'function') {
            window.openSafariDetailsModal(data);
        }
    }

    cards.forEach(function (card) {
        var detailsBtn = card.querySelector('.open-safari-details-btn');
        card.addEventListener('click', function (e) {
            e.preventDefault();
            openSafariModal(detailsBtn, 'details');
        });
    });

    document.querySelectorAll('.open-safari-details-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            openSafariModal(btn, 'details');
        });
    });

    document.querySelectorAll('.safari-select-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var card = btn.closest('.safari-pkg-card');
            var detailsBtn = card ? card.querySelector('.open-safari-details-btn') : null;
            openSafariModal(detailsBtn, 'select');
        });
    });
})();
</script>

<?php include __DIR__ . '/../partials/safari_modal.php'; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
