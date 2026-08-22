<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 1;
    $booking = $currentBooking;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Page Title & Trip Context -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-xs font-extrabold uppercase tracking-wider mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 1 of 7 &bull; Choose Tent Suite
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                Select Your Luxury Glamping Tent
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 font-medium mt-1">
                Choose your preferred canvas pavilion and reserved physical tent unit.
            </p>
        </div>

        <?php if ($currentBooking): ?>
            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-sky-50 border border-sky-200/80 text-sky-900 text-xs font-semibold shadow-sm shrink-0">
                <span class="material-symbols-outlined text-sky-600 text-[18px]">bookmark</span>
                <span>Booking <strong class="font-mono"><?= e($currentBooking['booking_reference']) ?></strong></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($checkIn === '' || $checkOut === '' || $checkIn >= $checkOut): ?>
        <!-- Date Selection Form (Fallback) -->
        <div class="bg-white rounded-[28px] shadow-sm border border-stone-200/80 p-6 sm:p-8 max-w-2xl mx-auto text-center">
            <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center mx-auto mb-4 border border-[#FED7AA]">
                <span class="material-symbols-outlined text-[24px]">calendar_month</span>
            </div>
            <h2 class="text-xl font-bold text-[#0F172A] mb-2 font-display">When would you like to stay?</h2>
            <p class="text-xs sm:text-sm text-stone-500 mb-6">Select your arrival and departure dates to check live inventory.</p>

            <form method="get" action="<?= url('/booking/step1') ?>" class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                <div>
                    <label for="check_in" class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Check-in</label>
                    <input type="date" id="check_in" name="check_in" required value="<?= e($checkIn) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10">
                </div>
                <div>
                    <label for="check_out" class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Check-out</label>
                    <input type="date" id="check_out" name="check_out" required value="<?= e($checkOut) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10">
                </div>
                <div>
                    <label for="guests" class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Guests</label>
                    <select id="guests" name="guests" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10">
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= $g === (int)$guests ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="sm:col-span-3 pt-2">
                    <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl transition-all shadow-md shadow-orange-500/20 text-sm flex items-center justify-center gap-2">
                        <span>Check Available Suites</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </form>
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
                    <!-- Single Featured Selection Card (No Duplicate Grid!) -->
                    <input type="hidden" name="tent_type" value="<?= (int) $selected['id'] ?>">

                    <?php
                    $allImgs = tent_type_images((int) $selected['id']);
                    $img = $allImgs[0] ?? (tent_type_image((int) $selected['id']) ?? $tentImages[0]);
                    $gallery = !empty($allImgs) ? $allImgs : [$img];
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
                         class="tent-card bg-white rounded-[32px] shadow-[0_10px_40px_rgba(15,23,42,0.06)] border-2 border-[#F68A1E] overflow-hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_1.3fr]">
                            <!-- Image Wrap -->
                            <div class="relative aspect-[16/10] lg:aspect-auto min-h-[260px] overflow-hidden bg-stone-900">
                                <img alt="<?= e($selected['name']) ?>" class="w-full h-full object-cover" src="<?= e($img) ?>"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                                <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 bg-[#F68A1E] text-white text-xs font-extrabold tracking-widest uppercase px-3.5 py-1 rounded-full shadow-md">
                                    <span class="material-symbols-outlined text-[15px]">check_circle</span> Selected Suite
                                </div>
                                <?php if (count($gallery) > 1): ?>
                                <button type="button" class="tent-details-btn absolute bottom-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1.5 border border-white/20 hover:bg-black/80 transition-colors">
                                    <span class="material-symbols-outlined text-[15px]">photo_library</span> View <?= count($gallery) ?> Photos
                                </button>
                                <?php endif; ?>
                            </div>

                            <!-- Details Content -->
                            <div class="p-6 sm:p-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div>
                                            <span class="text-xs font-extrabold uppercase tracking-widest text-[#F68A1E]">Sanctuary Suite</span>
                                            <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-0.5"><?= e($selected['name']) ?></h2>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs uppercase font-bold tracking-wider text-stone-400 block">Nightly Rate</span>
                                            <span class="text-xl sm:text-2xl font-black text-[#0F172A] font-display leading-none"><?= lkr($selected['min_nightly_rate']) ?></span>
                                        </div>
                                    </div>

                                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed mb-4"><?= e($selected['description'] ?? '') ?></p>

                                    <!-- Specs Grid -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3 mb-4">
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="block text-xs uppercase font-bold text-slate-400">Sleeps</span>
                                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[16px] text-slate-500">group</span> <?= (int) $selected['capacity'] ?> Guests
                                            </span>
                                        </div>
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="block text-xs uppercase font-bold text-slate-400">Inventory</span>
                                            <span class="text-xs sm:text-sm font-bold text-emerald-700 flex items-center gap-1 mt-0.5">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> <?= (int) $selected['available_tents'] ?> Live
                                            </span>
                                        </div>
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="block text-xs uppercase font-bold text-slate-400">Duration</span>
                                            <span class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1 mt-0.5">
                                                <span class="material-symbols-outlined text-[16px] text-slate-500">bedtime</span> <?= nights_between($checkIn, $checkOut) ?> Nights
                                            </span>
                                        </div>
                                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-200/70">
                                            <span class="block text-xs uppercase font-bold text-slate-400">Stay Total</span>
                                            <span class="text-xs sm:text-sm font-bold text-[#F68A1E] mt-0.5 block">
                                                <?= lkr($selected['min_nightly_rate'] * nights_between($checkIn, $checkOut)) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Amenity Pills -->
                                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                                        <?php if ((int) $selected['has_ac']): ?>
                                            <span class="inline-flex items-center gap-1 bg-white border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">❄️ AC</span>
                                        <?php endif; ?>
                                        <?php if ((int) $selected['has_private_bath']): ?>
                                            <span class="inline-flex items-center gap-1 bg-white border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs">🚿 Private bath</span>
                                        <?php endif; ?>
                                        <?php if ((int) $selected['has_private_pool']): ?>
                                            <span class="inline-flex items-center gap-1 bg-sky-50 border border-sky-200 text-sky-700 px-2.5 py-1 rounded-full text-xs">🏊 Pool</span>
                                        <?php endif; ?>
                                        <?php if ($guests > (int) $selected['capacity']): ?>
                                            <span class="inline-flex items-center gap-1 bg-amber-50 border border-amber-200 text-amber-700 px-2.5 py-1 rounded-full text-xs">
                                                +<?= lkr(settings('extra_guest_fee', 5000)) ?>/extra guest
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Change Tent Button -->
                                <div class="pt-4 mt-4 border-t border-stone-200/80 flex items-center justify-between gap-3">
                                    <button type="button" class="tent-details-btn inline-flex items-center gap-1.5 text-xs font-bold text-stone-700 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 px-4 py-2 rounded-full transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">info</span> View Full Amenities
                                    </button>
                                    <a href="<?= url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . (int) $guests) ?>"
                                       class="inline-flex items-center gap-1 text-xs font-bold text-[#F68A1E] hover:text-[#E57B10] hover:underline">
                                        <span class="material-symbols-outlined text-[16px]">sync_alt</span> Switch to Another Suite
                                    </a>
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
                    <!-- Auto-Assign Notice (customer no longer must choose) -->
                    <div class="bg-white rounded-[28px] shadow-sm border border-stone-200/80 p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                                <span class="material-symbols-outlined text-[20px]">verified</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0F172A] font-display">Tent Auto-Assigned</h3>
                                <p class="text-xs text-stone-500 font-medium">We will automatically allocate the best available unit for your dates — no need to pick a number.</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 p-3 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 text-xs">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Auto: Tent <?= e($autoTent['tent_number']) ?> will be reserved
                            </span>
                            <span class="text-slate-500">• <?= count($tentsOfType) ?> unit<?= count($tentsOfType)>1?'s':'' ?> free for this suite • Change not required</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">Your suite type is guaranteed. The exact canvas number is assigned by our PMS to balance cleaning &amp; occupancy. Front-office can still re-assign from the Tent PMS board.</p>

                        <!-- Advanced: manual override (optional) -->
                        <details class="mt-4 group">
                            <summary class="inline-flex items-center gap-1.5 text-xs font-bold text-[#C2410C] hover:text-[#E57B10] cursor-pointer select-none list-none">
                                <span class="material-symbols-outlined text-[16px] group-open:rotate-90 transition-transform">chevron_right</span>
                                Advanced: choose a specific unit
                            </summary>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 pt-3">
                                <?php foreach ($tentsOfType as $idx => $tent): ?>
                                    <?php $isChecked = ((int) ($_POST['tent_id'] ?? 0) === (int) $tent['id']) || ($idx === 0); ?>
                                    <label class="relative flex flex-col p-4 rounded-2xl border-2 transition-all cursor-pointer select-none <?= $isChecked ? 'border-[#F68A1E] bg-[#FFF7ED]/40 shadow-sm ring-2 ring-[#F68A1E]/20' : 'border-stone-200 hover:border-stone-300 bg-white' ?>">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="font-mono font-black text-sm sm:text-base text-[#0F172A]"><?= e($tent['tent_number']) ?></span>
                                            <input type="radio" name="tent_id" value="<?= (int) $tent['id'] ?>" class="accent-[#F68A1E] w-4 h-4" <?= $isChecked ? 'checked' : '' ?>>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span>Ready for Check-in</span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </details>
                    </div>

                    <!-- Bottom Summary Action Card -->
                    <div class="bg-[#0F172A] text-white rounded-[28px] p-5 sm:p-7 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-5">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-[#F68A1E] shrink-0">
                                <span class="material-symbols-outlined text-[24px]">travel_explore</span>
                            </div>
                            <div>
                                <p class="text-xs text-stone-400 font-bold uppercase tracking-wider">Stay Schedule</p>
                                <p class="text-sm sm:text-base font-extrabold text-white">
                                    <?= e(format_date($checkIn)) ?> &rarr; <?= e(format_date($checkOut)) ?>
                                </p>
                                <p class="text-xs text-stone-300">
                                    <?= nights_between($checkIn, $checkOut) ?> Nights &bull; <?= (int)$guests ?> Guest<?= (int)$guests > 1 ? 's' : '' ?>
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="w-full sm:w-auto bg-[#F68A1E] hover:bg-[#E57B10] text-white font-extrabold text-sm sm:text-base px-8 py-4 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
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
