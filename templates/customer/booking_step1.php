<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 1;
    $booking = $currentBooking;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Trip Context & Stay Header -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 1 of 7 &bull; Choose Tent Suite
                    </span>
                    <?php if ($currentBooking): ?>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-800 text-[11px] font-semibold">
                            <span class="material-symbols-outlined text-[14px] text-sky-600">bookmark</span>
                            <span>Booking <strong class="font-mono"><?= e($currentBooking['booking_reference']) ?></strong></span>
                        </span>
                    <?php endif; ?>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Select Your Luxury Glamping Tent
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Choose your preferred canvas pavilion for your wilderness getaway in Yala.
                </p>
            </div>

            <!-- Compact Dates & Guests Summary Bar -->
            <?php if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut): ?>
                <div class="flex items-center gap-3 bg-[#F8FAFC] border border-slate-200 rounded-2xl p-2.5 sm:p-3 shrink-0 flex-wrap sm:flex-nowrap">
                    <div class="flex items-center gap-2 text-xs text-slate-700 font-semibold px-2">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">calendar_month</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block leading-none">Stay Dates</span>
                            <span class="font-bold text-slate-900"><?= e(format_date($checkIn)) ?> &rarr; <?= e(format_date($checkOut)) ?></span>
                        </div>
                    </div>
                    <div class="h-7 w-px bg-slate-200 hidden sm:block"></div>
                    <div class="flex items-center gap-2 text-xs text-slate-700 font-semibold px-2">
                        <span class="material-symbols-outlined text-[18px] text-sky-600">group</span>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block leading-none">Guests</span>
                            <span class="font-bold text-slate-900"><?= (int)$guests ?> Guest<?= (int)$guests > 1 ? 's' : '' ?> &bull; <?= nights_between($checkIn, $checkOut) ?>N</span>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('dateChangeDrawer').classList.toggle('hidden')"
                            class="ml-auto inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                        <span class="material-symbols-outlined text-[14px]">tune</span>
                        <span>Modify</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Collapsible Date Modifier (if user clicks Modify) -->
        <div id="dateChangeDrawer" class="<?= ($checkIn === '' || $checkOut === '' || $checkIn >= $checkOut) ? '' : 'hidden' ?> mt-5 pt-5 border-t border-slate-100">
            <form method="get" action="<?= url('/booking/step1') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3.5">
                <div>
                    <label for="check_in" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Check-in Date</label>
                    <input type="date" id="check_in" name="check_in" required value="<?= e($checkIn) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                </div>
                <div>
                    <label for="check_out" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Check-out Date</label>
                    <input type="date" id="check_out" name="check_out" required value="<?= e($checkOut) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                </div>
                <div>
                    <label for="guests" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Total Guests</label>
                    <select id="guests" name="guests" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= $g === (int)$guests ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#EA580C] text-white font-bold py-2 rounded-xl transition-all shadow-sm text-xs flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">search</span>
                        <span>Update Availability</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($checkIn === '' || $checkOut === '' || $checkIn >= $checkOut): ?>
        <!-- Date Selection Prompt (When no dates entered) -->
        <div class="bg-white rounded-[28px] shadow-sm border border-slate-200/80 p-8 text-center max-w-xl mx-auto my-8">
            <div class="w-14 h-14 rounded-2xl bg-orange-50 text-[#F68A1E] flex items-center justify-center mx-auto mb-4 border border-orange-200">
                <span class="material-symbols-outlined text-[28px]">calendar_month</span>
            </div>
            <h2 class="text-xl font-bold text-[#0F172A] mb-2 font-display">Select Your Travel Dates</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">Choose your check-in and check-out dates above to explore live canvas suite availability.</p>
        </div>
    <?php else: ?>

        <form method="post" action="<?= url('/booking/step1') ?>" class="space-y-8">
            <?= csrf_field() ?>
            <input type="hidden" name="check_in" value="<?= e($checkIn) ?>">
            <input type="hidden" name="check_out" value="<?= e($checkOut) ?>">
            <input type="hidden" name="guests" value="<?= (int) $guests ?>">

            <?php if ($types === []): ?>
                <!-- No Tents Available -->
                <div class="bg-white rounded-[28px] border border-stone-200/80 p-8 sm:p-12 text-center shadow-sm max-w-xl mx-auto">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600 text-2xl mb-4">
                        <span class="material-symbols-outlined text-[28px]">event_busy</span>
                    </div>
                    <h2 class="text-xl font-bold text-[#0F172A] mb-2 font-display">No Suites Available</h2>
                    <p class="text-xs sm:text-sm text-stone-500 leading-relaxed mb-6">
                        No tents are available from <strong><?= e(format_date($checkIn)) ?></strong> to <strong><?= e(format_date($checkOut)) ?></strong> for <?= (int)$guests ?> guest<?= (int)$guests > 1 ? 's' : '' ?>.
                    </p>
                    <a href="<?= url('/search?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . (int)$guests) ?>"
                       class="inline-flex items-center gap-2 bg-[#F8FAFC] border border-slate-200 hover:bg-[#FFF7ED] hover:border-[#FED7AA] hover:text-[#C2410C] text-slate-700 font-bold px-6 py-3 rounded-full text-xs sm:text-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">tune</span> Try Different Dates
                    </a>
                </div>
            <?php else: ?>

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

                $filtered = [];
                if ($selectedType > 0) {
                    $filtered = array_values(array_filter($types, fn (array $t) => (int) $t['id'] === $selectedType));
                }
                $isTypeSelected = ($filtered !== []);
                $selected = $isTypeSelected ? $filtered[0] : null;
                ?>

                <?php if ($isTypeSelected && $selected): ?>
                    <!-- Single Featured Selection Card (Luxury Layout with Integrated CTA) -->
                    <input type="hidden" name="tent_type" value="<?= (int) $selected['id'] ?>">
                    <?php if ($tentsOfType !== []): ?>
                        <input type="hidden" name="tent_id" value="<?= (int) $tentsOfType[0]['id'] ?>">
                    <?php endif; ?>

                    <?php
                    $allImgs = tent_type_images((int) $selected['id']);
                    $img = $allImgs[0] ?? (tent_type_image((int) $selected['id']) ?? $tentImages[0]);
                    $gallery = !empty($allImgs) ? $allImgs : [$img];
                    $stayNights = max(1, nights_between($checkIn, $checkOut));
                    $stayTotalCost = $selected['min_nightly_rate'] * $stayNights;
                    $step1Payload = [
                        'id' => (int) $selected['id'],
                        'name' => $selected['name'],
                        'capacity' => (int) $selected['capacity'],
                        'price' => lkr($selected['min_nightly_rate']),
                        'priceRaw' => (float) $selected['min_nightly_rate'],
                        'description' => $selected['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.',
                        'has_ac' => (int) ($selected['has_ac'] ?? 0),
                        'has_private_bath' => (int) ($selected['has_private_bath'] ?? 1),
                        'has_private_pool' => (int) ($selected['has_private_pool'] ?? 0),
                        'available_tents' => (int) ($selected['available_tents'] ?? 1),
                        'images' => $gallery,
                        'bookUrl' => '#',
                        'btnText' => 'Selected Suite',
                    ];
                    ?>

                    <div data-tent='<?= e(json_encode($step1Payload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>'
                         class="tent-card bg-white rounded-[28px] sm:rounded-[32px] shadow-[0_10px_35px_rgba(15,23,42,0.05)] border-2 border-[#F68A1E] overflow-hidden transition-all duration-300">
                        <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.35fr]">
                            
                            <!-- Image Column -->
                            <div class="relative aspect-[16/10] lg:aspect-auto min-h-[260px] lg:min-h-[340px] overflow-hidden bg-stone-900">
                                <img alt="<?= e($selected['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= e($img) ?>"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-transparent to-transparent"></div>
                                
                                <!-- Luxury Selected Badge -->
                                <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-gradient-to-r from-[#F68A1E] to-[#EA580C] text-white text-xs font-extrabold tracking-widest uppercase px-3.5 py-1.5 rounded-full shadow-lg shadow-orange-500/30">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                    <span>Selected Suite</span>
                                </div>

                                <!-- Photo Gallery Trigger -->
                                <?php if (count($gallery) > 1): ?>
                                    <button type="button" class="tent-details-btn absolute bottom-4 left-4 bg-black/60 hover:bg-black/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1.5 border border-white/20 transition-all">
                                        <span class="material-symbols-outlined text-[15px]">photo_library</span>
                                        <span>View <?= count($gallery) ?> Photos</span>
                                    </button>
                                <?php endif; ?>
                            </div>

                            <!-- Details Column -->
                            <div class="p-5 sm:p-7 lg:p-8 flex flex-col justify-between">
                                <div>
                                    <!-- Title & Pricing Row -->
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 sm:gap-4 mb-3">
                                        <div>
                                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F68A1E]">Sanctuary Suite</span>
                                            <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-0.5"><?= e($selected['name']) ?></h2>
                                        </div>
                                        <div class="text-left sm:text-right bg-orange-50/60 sm:bg-transparent rounded-2xl p-2.5 sm:p-0 border border-orange-100 sm:border-0">
                                            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block leading-none">Nightly Rate</span>
                                            <span class="text-xl sm:text-2xl font-black text-[#0F172A] font-display leading-tight block mt-0.5"><?= lkr($selected['min_nightly_rate']) ?></span>
                                            <span class="text-[11px] font-semibold text-slate-500">per night / suite</span>
                                        </div>
                                    </div>

                                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4 line-clamp-2"><?= e($selected['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.') ?></p>

                                    <!-- Refined Specs Strip -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 mb-4">
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="text-[10px] uppercase font-bold text-slate-400 block leading-none">Sleeps</span>
                                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1 mt-1">
                                                <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">group</span> <?= (int) $selected['capacity'] ?> Guests
                                            </span>
                                        </div>
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="text-[10px] uppercase font-bold text-slate-400 block leading-none">Availability</span>
                                            <span class="text-xs sm:text-sm font-bold text-emerald-700 flex items-center gap-1 mt-1">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Confirmed
                                            </span>
                                        </div>
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="text-[10px] uppercase font-bold text-slate-400 block leading-none">Duration</span>
                                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1 mt-1">
                                                <span class="material-symbols-outlined text-[16px] text-sky-600">bedtime</span> <?= $stayNights ?> Night<?= $stayNights > 1 ? 's' : '' ?>
                                            </span>
                                        </div>
                                        <div class="bg-orange-50/70 rounded-2xl p-3 border border-orange-200/80">
                                            <span class="text-[10px] uppercase font-bold text-[#C2410C] block leading-none">Stay Total</span>
                                            <span class="text-xs sm:text-sm font-black text-[#C2410C] mt-1 block">
                                                <?= lkr($stayTotalCost) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Amenity Badges -->
                                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold mb-2">
                                        <?php if ((int) $selected['has_ac']): ?>
                                            <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">❄️ Climate AC</span>
                                        <?php endif; ?>
                                        <?php if ((int) $selected['has_private_bath']): ?>
                                            <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">🚿 En-suite Bath</span>
                                        <?php endif; ?>
                                        <?php if ((int) $selected['has_private_pool']): ?>
                                            <span class="inline-flex items-center gap-1 bg-sky-50 border border-sky-200 text-sky-700 px-2.5 py-1 rounded-full text-xs">🏊 Private Plunge Pool</span>
                                        <?php endif; ?>
                                        <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">🌿 Veranda</span>
                                        <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">🛏️ King Bed</span>
                                        <?php if ($guests > (int) $selected['capacity']): ?>
                                            <span class="inline-flex items-center gap-1 bg-amber-50 border border-amber-200 text-amber-700 px-2.5 py-1 rounded-full text-xs">
                                                +<?= lkr(settings('extra_guest_fee', 5000)) ?>/extra guest
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- INTEGRATED ACTION ROW (Right on the Card - Always Above The Fold!) -->
                                <div class="pt-5 mt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3.5">
                                    <div class="flex items-center gap-3 w-full sm:w-auto">
                                        <button type="button" class="tent-details-btn inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-4 py-2.5 rounded-full transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">info</span>
                                            <span>Full Amenities</span>
                                        </button>
                                        <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . (int) $guests) ?>"
                                           class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 hover:text-[#F68A1E] transition-colors">
                                            <span class="material-symbols-outlined text-[15px]">swap_horiz</span>
                                            <span>Switch Suite</span>
                                        </a>
                                    </div>

                                    <button type="submit"
                                            class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                                        <span>Continue to Safari Tours</span>
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                <?php else: ?>

                    <!-- Tent Types Grid (When no tent is currently selected) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($types as $i => $type): ?>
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
                            <div data-tent='<?= e(json_encode($step1Payload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>'
                                 class="tent-card group bg-white rounded-[28px] shadow-sm hover:shadow-xl transition-all duration-300 border border-stone-200/80 hover:border-[#FED7AA] overflow-hidden flex flex-col justify-between cursor-pointer">
                                
                                <div class="relative aspect-[16/10] overflow-hidden bg-stone-900">
                                    <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= e($img) ?>"/>
                                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/85 via-stone-900/15 to-transparent"></div>
                                    <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between text-white">
                                        <div>
                                            <h3 class="font-bold text-lg leading-tight"><?= e($type['name']) ?></h3>
                                            <p class="text-xs text-stone-300 mt-0.5 flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> <?= (int) $type['available_tents'] ?> available
                                            </p>
                                        </div>
                                        <span class="bg-white/95 backdrop-blur text-[#0F172A] font-extrabold px-3 py-1 rounded-full text-xs shadow-md">
                                            <?= lkr($type['min_nightly_rate']) ?><span class="text-xs font-normal text-stone-500">/nt</span>
                                        </span>
                                    </div>
                                    <span class="absolute top-4 right-4 bg-white/95 backdrop-blur text-stone-900 font-bold px-3 py-1 rounded-full text-xs shadow-md border border-white/60">
                                        Sleeps <?= (int) $type['capacity'] ?>
                                    </span>
                                    <?php if (count($gallery) > 1): ?>
                                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1 border border-white/15">
                                        <span class="material-symbols-outlined text-[14px]">photo_library</span> <?= count($gallery) ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-xs font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                                        <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                                    </div>
                                </div>

                                <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex flex-wrap gap-1.5 mb-3 text-xs font-semibold">
                                            <?php if ((int) $type['has_ac']): ?><span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full">❄️ AC</span><?php endif; ?>
                                            <?php if ((int) $type['has_private_bath']): ?><span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full">🚿 Bath</span><?php endif; ?>
                                            <?php if ((int) $type['has_private_pool']): ?><span class="inline-flex items-center gap-1 bg-sky-50 border border-sky-200 text-sky-700 px-2.5 py-1 rounded-full">🏊 Pool</span><?php endif; ?>
                                        </div>
                                        <p class="text-xs sm:text-sm text-stone-600 line-clamp-2 leading-relaxed mb-4"><?= e($type['description'] ?? '') ?></p>
                                    </div>

                                    <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                                        <button type="button" class="tent-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-3.5 py-2.5 rounded-full hover:bg-stone-900 hover:text-white transition-colors">
                                            Details <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                        </button>
                                        <button type="button" onclick="goType(<?= (int) $type['id'] ?>)"
                                                class="inline-flex items-center gap-1.5 bg-[#0F172A] hover:bg-[#F68A1E] text-white font-bold px-5 py-2.5 rounded-full shadow-md transition-all text-xs sm:text-sm whitespace-nowrap">
                                            Select Suite <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

                <?php if ($tentsOfType !== []): ?>
                    <?php $autoTent = $tentsOfType[0]; ?>
                    <input type="hidden" name="tent_id" value="<?= (int) $autoTent['id'] ?>">

                    <!-- Bottom Stay Summary & Action Bar -->
                    <div class="bg-[#0F172A] text-white rounded-3xl p-5 sm:p-6 shadow-xl border border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
                        <div class="flex items-center gap-3.5 w-full sm:w-auto">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-[#F68A1E] shrink-0 shadow-inner">
                                <span class="material-symbols-outlined text-[24px]">travel_explore</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Stay Itinerary</p>
                                <p class="text-sm sm:text-base font-extrabold text-white">
                                    <?= e(format_date($checkIn)) ?> &rarr; <?= e(format_date($checkOut)) ?>
                                </p>
                                <p class="text-xs text-slate-300">
                                    <?= nights_between($checkIn, $checkOut) ?> Nights &bull; <?= (int)$guests ?> Guest<?= (int)$guests > 1 ? 's' : '' ?>
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                            <span>Continue to Safari Tours</span>
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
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
