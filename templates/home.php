<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- Hero Section - Premium Landing Entrance -->
<section id="home" class="relative z-20 w-full max-w-[1600px] mx-auto px-3 sm:px-5 md:px-8 pt-2 sm:pt-3 pb-6 sm:pb-8">
    <div class="hero-shell relative w-full rounded-[24px] sm:rounded-[36px] md:rounded-[42px] h-auto min-h-[520px] sm:min-h-[560px] sm:h-[calc(100vh-100px)] sm:max-h-[660px] flex flex-col items-center justify-between p-4 sm:p-6 md:p-8 pt-6 sm:pt-7 md:pt-8 pb-4 sm:pb-5 bg-[#44403c] shadow-[0_20px_50px_rgba(0,0,0,0.12)] overflow-visible">
        <!-- Background clip wrapper - keeps rounded image while allowing dropdown to escape -->
        <div class="absolute inset-0 rounded-[24px] sm:rounded-[36px] md:rounded-[42px] overflow-hidden pointer-events-none">
            <img id="heroBgImg" alt="Glamping & Safari Sanctuary" class="hero-bg-img absolute inset-0 w-full h-full object-cover object-center z-0 filter brightness-[1.02] contrast-[1.02]" src="<?= url('/assets/images/Background.jpg') ?>" fetchpriority="high" loading="eager" decoding="async" />
            <div class="hero-overlay absolute inset-0 bg-black/20 z-[1]"></div>
            <div class="hero-overlay absolute inset-0 bg-gradient-to-t from-black/45 via-black/10 to-black/20 z-[1]"></div>
        </div>


        <!-- Center Hero Typography & Badges -->
        <div class="relative z-10 text-center px-4 my-auto pt-2 pb-1">
            <h1 class="hero-title font-display text-[30px] sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold text-white text-center leading-[1.06] tracking-tight text-glow mb-3 px-2">
                <span class="hero-title-line hero-title-line-1 block">Experience Yala's</span>
                <span class="hero-title-line hero-title-line-2 block">Wild Luxury <span class="text-[#F6DE95]">Glamping</span></span>
            </h1>
            <p class="hero-sub text-white/90 text-sm sm:text-sm md:text-[15.5px] font-medium max-w-[640px] mx-auto text-center leading-relaxed text-glow mb-4 px-2">
                Immerse yourself in Sri Lanka's premier wildlife haven. Luxury canvas suites, guided leopard safaris, and starlit wilderness dining.
            </p>
            
            <!-- Floating Feature Pills -->
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <div class="hero-pill bg-black/35 backdrop-blur-md border border-white/20 text-white px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-semibold shadow-sm flex items-center gap-2 hover:bg-black/45 transition-colors cursor-default">
                    <span class="text-[#F6DE95] text-[10px]">◆</span> Guided 4x4 Leopard Safari
                </div>
                <div class="hero-pill bg-black/35 backdrop-blur-md border border-white/25 text-white px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-semibold shadow-sm flex items-center gap-2 hover:bg-black/45 transition-colors cursor-default">
                    <span class="text-[#F6DE95] text-[10px]">◆</span> Luxury Eco-Glamping Suites
                </div>
            </div>
        </div>

        <!-- Bottom Floating Search Bar -->
        <div id="availability" class="hero-bar relative z-30 w-full max-w-3xl mx-auto mb-1.5 sm:mb-2">
            <form id="heroAvailabilityForm" method="post" action="<?= url('/search') ?>" class="relative z-40 bg-white/95 backdrop-blur-2xl rounded-3xl sm:rounded-full p-2 sm:p-2.5 shadow-[0_20px_50px_rgba(0,0,0,0.22)] border border-stone-200/80 flex flex-col md:flex-row items-center gap-2 md:gap-0 md:divide-x divide-stone-200/80">
                <?= csrf_field() ?>
                
                <!-- Check-in -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full cursor-pointer" style="--bar-delay: 40ms;" id="heroCheckInBox">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">calendar_today</span>
                    <div class="w-full min-w-0">
                        <label for="check_in" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Check-in</label>
                        <input type="text" id="check_in" name="check_in" required readonly placeholder="Select date" value="" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer placeholder:text-stone-400 placeholder:font-semibold">
                    </div>
                </div>

                <!-- Check-out -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full cursor-pointer" style="--bar-delay: 100ms;" id="heroCheckOutBox">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">calendar_month</span>
                    <div class="w-full min-w-0">
                        <label for="check_out" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Check-out</label>
                        <input type="text" id="check_out" name="check_out" required readonly placeholder="Select date" value="" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer placeholder:text-stone-400 placeholder:font-semibold">
                    </div>
                </div>

                <!-- Guests - Custom Premium Dropdown -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full relative z-50" style="--bar-delay: 160ms;" id="heroGuestDropdown">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">group</span>
                    <div class="w-full min-w-0">
                        <label for="heroGuestBtn" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Guests</label>
                        <button type="button" id="heroGuestBtn" aria-haspopup="listbox" aria-expanded="false" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full text-left outline-none border-none p-0 pr-2 focus:ring-0 cursor-pointer flex items-center justify-between">
                            <span id="heroGuestLabel" class="text-stone-400 font-semibold">Select guests</span>
                            <span class="material-symbols-outlined text-stone-400 text-[16px] transition-transform duration-200" id="heroGuestChevron">expand_more</span>
                        </button>
                    </div>

                    <!-- Floating Dropdown Menu (Opens upwards above the search bar, matching date picker) -->
                    <div id="heroGuestMenu" class="hidden absolute left-0 right-0 sm:left-auto sm:right-0 md:left-0 md:right-auto bottom-[calc(100%+14px)] bg-white border border-stone-200 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.25)] z-[100] overflow-hidden min-w-[210px] w-full" style="background-color:#ffffff !important;">
                        <div class="max-h-60 overflow-y-auto py-1.5 no-scrollbar" role="listbox" style="background-color:#ffffff !important;">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <button type="button" role="option" data-value="<?= $g ?>" data-label="<?= $g ?> Adult<?= $g > 1 ? 's' : '' ?>" class="hero-guest-option w-full text-left px-4 py-2.5 text-sm font-semibold flex items-center justify-between hover:bg-[#FFF7ED] hover:text-[#C2410C] transition-colors text-stone-700">
                                    <span class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[17px] opacity-60">person</span>
                                        <span><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></span>
                                    </span>
                                </button>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <select id="guests" name="guests" class="hidden" aria-hidden="true" tabindex="-1">
                        <option value="" selected disabled>Select guests</option>
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>"><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Button -->
                <div class="hero-bar-item p-1 w-full md:w-auto" style="--bar-delay: 220ms;">
                    <button type="submit" class="btn-premium-cta w-full md:w-auto bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-2xl sm:rounded-full transition-all duration-300 shadow-md shadow-orange-500/25 hover:shadow-lg hover:scale-[1.02] active:scale-95 whitespace-nowrap">
                        Book Your Stay &rarr;
                    </button>
                </div>
            </form>
            <p id="heroAvailabilityError" class="hidden w-fit max-w-full mx-auto mt-2 rounded-full border border-rose-200/80 bg-white/95 px-3.5 py-1.5 text-center text-[11px] font-bold text-rose-700 shadow-sm" role="alert" aria-live="polite">
                <span id="heroAvailabilityErrorText"></span>
            </p>
            <p class="hero-trust relative z-10 text-center text-white/70 text-[11px] font-medium mt-2.5 hidden sm:block">Free cancellation • Instant confirmation • Best rate guarantee</p>
        </div>

    </div>
</section>

<!-- Philosophy Section - Premium Editorial -->
<section id="philosophy" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto">
    <!-- Top Header Layout -->
    <div data-reveal="up" class="flex flex-col md:flex-row items-start md:items-end justify-between gap-6 md:gap-10 mb-10 md:mb-14">
        <div class="max-w-2xl">
            <h2 class="font-display text-3xl sm:text-4xl md:text-[42px] font-extrabold text-stone-900 tracking-tight leading-[1.1]">
                Where Luxury Meets the Wild
            </h2>
            <div class="w-10 h-1 rounded-full bg-[#F68A1E] my-4"></div>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed">
                Immerse yourself in the untamed beauty of Yala National Park without sacrificing the comforts of modern luxury. Our handcrafted glamping sanctuaries blend eco-friendly practices with world-class hospitality, ensuring your journey into the wild is as elegant as it is thrilling.
            </p>
        </div>
        
        <div class="flex-shrink-0 self-start md:self-auto">
            <a href="#glamping" class="inline-flex items-center gap-2 bg-stone-900 hover:bg-stone-800 text-white text-xs sm:text-sm font-semibold px-6 py-3 rounded-full transition-all shadow-sm hover:shadow-md">
                Explore Experience
                <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- 3 Staggered Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
        <!-- Card 1: Tallest (Private Plunge Pool & Deck) -->
        <div data-reveal="up" data-reveal-delay="100" class="group relative rounded-[28px] overflow-hidden shadow-[0_12px_35px_rgba(0,0,0,0.08)] h-[440px] sm:h-[480px] media-wrap is-loading border border-stone-200/50 flex flex-col justify-end transition-transform duration-500 hover:-translate-y-1">
            <img alt="Private Plunge Pool & Deck" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/452364384.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-3 sm:p-4 m-3 sm:m-4 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between transition-all group-hover:bg-white/95">
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-base sm:text-lg leading-tight">Uncompromised Comfort</h3>
                    <p class="text-xs text-stone-600 font-medium mt-0.5">Private Plunge Pools • 4.9 ★ Rated</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-3">
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Medium Height (Canopy Bed Luxury Suite) -->
        <div data-reveal="up" data-reveal-delay="200" class="group relative rounded-[28px] overflow-hidden shadow-[0_12px_35px_rgba(0,0,0,0.08)] h-[370px] sm:h-[400px] media-wrap is-loading border border-stone-200/50 flex flex-col justify-end transition-transform duration-500 hover:-translate-y-1">
            <img alt="Luxury Canopy Bedroom Suite" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/358510152.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-3 sm:p-4 m-3 sm:m-4 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between transition-all group-hover:bg-white/95">
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-base sm:text-lg leading-tight">Luxury Pavilion Suites</h3>
                    <p class="text-xs text-stone-600 font-medium mt-0.5"><span class="font-bold text-stone-900" data-count="20">20+</span> Handcrafted Bedroom Suites</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-3">
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Shortest Height (Open-Air Tent Lounge) -->
        <div data-reveal="up" data-reveal-delay="300" class="group relative rounded-[28px] overflow-hidden shadow-[0_12px_35px_rgba(0,0,0,0.08)] h-[300px] sm:h-[330px] media-wrap is-loading border border-stone-200/50 flex flex-col justify-end transition-transform duration-500 hover:-translate-y-1">
            <img alt="Wilderness Safari Lounge" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/4523648041.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-3 sm:p-4 m-3 sm:m-4 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between transition-all group-hover:bg-white/95">
                <div>
                    <h3 class="font-display font-bold text-stone-900 text-base sm:text-lg leading-tight">Wilderness Safari Lounge</h3>
                    <p class="text-xs text-stone-600 font-medium mt-0.5">Open-Air Living & Relaxation</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-3">
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wireframe Section 1: Editorial / Sanctuary Overview Block -->
<section id="overview" class="py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12 items-center">
        <!-- Left: Text Header & Paragraphs -->
        <div data-reveal="right" class="lg:col-span-7 flex flex-col justify-center">
            <span class="inline-flex items-center gap-2 bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] font-extrabold text-[11px] uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 w-max shadow-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span>
                Sanctuary Overview
            </span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-[44px] font-extrabold text-stone-900 tracking-tight leading-[1.1] mb-4">
                Experience the Untamed Elegance of Yala
            </h2>
            <div class="w-12 h-1 rounded-full bg-[#F68A1E] mb-6"></div>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed mb-4">
                Nestled on the quiet boundary of Yala National Park, our sanctuary seamlessly weaves eco-conscious luxury with raw wilderness. Wake to the call of Sri Lankan junglefowl, step out onto your private teak deck, and look out over savanna grasslands where wild elephants roam free.
            </p>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed mb-6">
                Our bespoke canvas suites are elevated on timber stilts to protect wildlife migratory routes, offering climate-controlled comfort, private plunge pools, and 5-star personalized hospitality amidst Sri Lanka’s wildlife jewel.
            </p>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="inline-flex items-center gap-1.5 bg-stone-100 border border-stone-200/80 text-stone-800 text-xs font-bold px-3.5 py-1.5 rounded-full">
                    <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">eco</span> 100% Solar Energy
                </span>
                <span class="inline-flex items-center gap-1.5 bg-stone-100 border border-stone-200/80 text-stone-800 text-xs font-bold px-3.5 py-1.5 rounded-full">
                    <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">pets</span> Expert Naturalists
                </span>
                <span class="inline-flex items-center gap-1.5 bg-stone-100 border border-stone-200/80 text-stone-800 text-xs font-bold px-3.5 py-1.5 rounded-full">
                    <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">pool</span> Private Plunge Pools
                </span>
            </div>
        </div>

        <!-- Right: Single Large Feature Image Box -->
        <div data-reveal="left" class="lg:col-span-5 relative">
            <div class="media-wrap is-loading relative rounded-[32px] overflow-hidden aspect-[4/5] sm:aspect-square lg:aspect-[4/5] shadow-[0_20px_50px_rgba(0,0,0,0.12)] border border-stone-200/60 group">
                <img alt="Yala Glamping Sanctuary" class="media-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/452364384.jpg') ?>" loading="lazy" decoding="async" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 text-white">
                    <span class="text-xs font-bold text-[#F6DE95] uppercase tracking-wider block mb-1">Yala Buffer Reserve</span>
                    <p class="font-display text-lg font-bold leading-tight">Private Luxury Canvas Suite & Deck</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8"><div class="premium-divider landing-divider" data-reveal></div></div>

<!-- Glamping Suites Section - Premium -->
<section id="glamping" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Sanctuary Living</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Our Glamping Tents
        </h2>
        <p class="text-stone-500 text-sm sm:text-[15px] mt-3 max-w-2xl mx-auto">Canvas suites on hardwood decks — AC, en-suite bath, private verandas.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        <?php
        $tentCards = [
            ['Pine Log Luxury Tent', '2 Guests', '$220', url('/assets/images/Tent/279124493.jpg'), ['AC', 'Private Bath', 'Plunge Pool']],
            ['Royal Safari Pavilion', '4 Guests', '$350', url('/assets/images/Tent/320214946.jpg'), ['AC', 'Private Bath', 'Savannah View']],
            ['Wilderness Family Lodge', '6 Guests', '$480', url('/assets/images/Tent/320214986.jpg'), ['AC', '2 Bathrooms', 'Private Deck']],
        ];
        if (!empty($tentTypes)) {
            foreach ($tentTypes as $i => $type) {
                $allImgs = tent_type_images((int) $type['id']);
                $img = $allImgs[0] ?? $tentCards[$i % 3][3];
                $gallery = $allImgs !== [] ? $allImgs : [$img];
                $detailsPayload = [
                    'id' => (int)$type['id'],
                    'name' => $type['name'],
                    'capacity' => (int)$type['capacity'],
                    'price' => lkr($type['base_price_per_night']),
                    'priceRaw' => (float)$type['base_price_per_night'],
                    'description' => $type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.',
                    'has_ac' => (int)($type['has_ac'] ?? 0),
                    'has_private_bath' => (int)($type['has_private_bath'] ?? 1),
                    'has_private_pool' => (int)($type['has_private_pool'] ?? 0),
                    'images' => $gallery,
                ];
                $isExtra = $i >= 3;
                ?>
                <div data-reveal data-reveal-delay="<?= ($i % 3) * 100 ?>" data-tent='<?= e(json_encode($detailsPayload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>' class="premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group hover:shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition-all duration-300 cursor-pointer tent-card <?= $isExtra ? 'tent-extra-card hidden opacity-0 translate-y-4' : '' ?>">
                    <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative tent-card-media">
                        <img alt="<?= e($type['name']) ?>" class="premium-card-img media-img w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-700" src="<?= e($img) ?>" loading="lazy" decoding="async" />
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm border border-white/60">
                            Sleeps <?= (int)$type['capacity'] ?>
                        </div>
                        <?php if (count($gallery) > 1): ?>
                        <div class="absolute bottom-3 right-3 bg-black/55 backdrop-blur-md text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">photo_library</span> <?= count($gallery) ?>
                        </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-[11px] font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($type['name']) ?></h3>
                        <p class="text-stone-600 text-xs sm:text-sm line-clamp-2 mb-3 leading-relaxed"><?= e($type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.') ?></p>
                        <div class="flex items-center gap-1.5 flex-wrap mb-4">
                            <?php if ((int)($type['has_ac'] ?? 0)): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px] text-[#0EA5E9]">ac_unit</span> AC</span><?php endif; ?>
                            <?php if ((int)($type['has_private_bath'] ?? 1)): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px] text-[#F68A1E]">bathtub</span> En-suite</span><?php endif; ?>
                            <?php if ((int)($type['has_private_pool'] ?? 0)): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px] text-[#06B6D4]">pool</span> Plunge Pool</span><?php endif; ?>
                            <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px]">bed</span> <?= (int)$type['capacity'] ?> Guests</span>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto gap-2">
                            <div>
                                <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Per Night</span>
                                <span class="font-display text-lg font-bold text-stone-900"><?= lkr($type['base_price_per_night']) ?></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" class="tent-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-4 py-2 rounded-full hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
                                    Details <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                </button>
                                <a href="<?= url('/search') ?>" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 text-xs font-bold bg-[#F68A1E] text-white px-4 py-2 rounded-full hover:bg-[#E57B10] transition-colors shadow-sm">
                                    Book <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            foreach ($tentCards as $i => [$name, $cap, $price, $img, $amenities]) {
                $fallbackPayload = [
                    'id' => 0,
                    'name' => $name,
                    'capacity' => (int) filter_var($cap, FILTER_SANITIZE_NUMBER_INT),
                    'price' => $price,
                    'priceRaw' => 0,
                    'description' => 'Spacious canvas pavilion featuring luxury bedding, private en-suite bathroom, and panoramic savanna views. Hardwood deck, AC and private veranda included.',
                    'has_ac' => 1,
                    'has_private_bath' => 1,
                    'has_private_pool' => in_array('Plunge Pool', $amenities) ? 1 : 0,
                    'images' => [$img, url('/assets/images/Tent/320214986.jpg'), url('/assets/images/Tent/358510152.jpg')],
                ];
                ?>
                <div data-reveal data-reveal-delay="<?= $i * 100 ?>" data-tent='<?= e(json_encode($fallbackPayload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>' class="premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group hover:shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition-all cursor-pointer tent-card">
                    <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative tent-card-media">
                        <img alt="<?= e($name) ?>" class="premium-card-img media-img w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-700" src="<?= e($img) ?>" loading="lazy" decoding="async" />
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm border border-white/60">
                            <?= e($cap) ?>
                        </div>
                        <div class="absolute bottom-3 right-3 bg-black/55 backdrop-blur-md text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">photo_library</span> 3
                        </div>
                        <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-[11px] font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($name) ?></h3>
                        <p class="text-stone-600 text-xs sm:text-sm line-clamp-2 mb-3 leading-relaxed">Spacious canvas pavilion featuring luxury bedding, private en-suite bathroom, and panoramic savanna views.</p>
                        <div class="flex items-center gap-1.5 flex-wrap mb-4">
                            <?php foreach ($amenities as $am): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><?= e($am) ?></span><?php endforeach; ?>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto gap-2">
                            <div>
                                <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                                <span class="font-display text-lg font-bold text-stone-900"><?= e($price) ?> <span class="text-xs text-stone-500 font-normal">/ night</span></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" class="tent-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-4 py-2 rounded-full hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
                                    Details <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                </button>
                                <a href="<?= url('/search') ?>" onclick="event.stopPropagation()" class="inline-flex items-center gap-1 text-xs font-bold bg-[#F68A1E] text-white px-4 py-2 rounded-full hover:bg-[#E57B10] transition-colors shadow-sm">
                                    Book <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>

    <?php 
    $totalTentCount = !empty($tentTypes) ? count($tentTypes) : count($tentCards);
    if ($totalTentCount > 3): 
    ?>
    <div class="mt-10 sm:mt-14 text-center" data-reveal>
        <button id="toggleAllTentsBtn" type="button" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-stone-900 hover:bg-[#F68A1E] text-white font-bold text-sm sm:text-base shadow-md hover:shadow-xl hover:shadow-orange-500/20 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 group cursor-pointer">
            <span id="toggleTentsText">View All Suites (<?= $totalTentCount ?>)</span>
            <span id="toggleTentsIcon" class="material-symbols-outlined text-[20px] transition-transform duration-300 group-hover:translate-y-0.5">expand_more</span>
        </button>
    </div>
    <?php endif; ?>
</section>

<!-- Wireframe Section 2: Staggered 4-Column Feature & Experience Grid -->
<section id="experiences-grid" class="py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
        
        <!-- Row 1, Col 1: Text Header 1 -->
        <div data-reveal="up" data-reveal-delay="100" class="flex flex-col justify-center p-6 sm:p-7 rounded-[28px] bg-stone-100/70 border border-stone-200/60">
            <span class="text-[11px] font-extrabold text-[#C2410C] uppercase tracking-widest block mb-2">Curated Escapes</span>
            <h3 class="font-display text-2xl font-extrabold text-stone-900 leading-tight mb-3">
                Unmatched Wilderness Comfort
            </h3>
            <div class="w-10 h-1 rounded-full bg-[#F68A1E] mb-4"></div>
            <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                Discover bespoke safari activities and hand-crafted tent amenities designed for immersive nature luxury.
            </p>
        </div>

        <!-- Row 1, Col 2: Card 1 -->
        <div data-reveal="up" data-reveal-delay="150" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="Private Plunge Pools" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/452364384.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">Private Plunge Pools</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Secluded Forest Views</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Row 1, Col 3: Card 2 -->
        <div data-reveal="up" data-reveal-delay="200" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="4x4 Leopard Safari Jeep" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/safari_package_uploads/1/1_02d84cff16e93c5e.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">4x4 Leopard Safaris</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Expert Trackers</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Row 1, Col 4: Card 3 -->
        <div data-reveal="up" data-reveal-delay="250" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="Fireside Bush Dining" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/4523648041.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">Bush Dining & BBQ</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Starlit Savanna Evenings</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Row 2, Col 1: Card 4 -->
        <div data-reveal="up" data-reveal-delay="300" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="Luxury Pavilion Suites" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Home_Page/358510152.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">Pavilion Suites</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Canopy King Beds & AC</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Row 2, Col 2: Card 5 -->
        <div data-reveal="up" data-reveal-delay="350" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="Stargazing Lounge Open Air" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/Background1.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">Stargazing Lounge</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Open-Air Observatory</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

        <!-- Row 2, Col 3: Text Header 2 -->
        <div data-reveal="up" data-reveal-delay="400" class="flex flex-col justify-center p-6 sm:p-7 rounded-[28px] bg-stone-100/70 border border-stone-200/60">
            <span class="text-[11px] font-extrabold text-[#C2410C] uppercase tracking-widest block mb-2">Wilderness Wellness</span>
            <h3 class="font-display text-2xl font-extrabold text-stone-900 leading-tight mb-3">
                Crafted for Discerning Travelers
            </h3>
            <div class="w-10 h-1 rounded-full bg-[#F68A1E] mb-4"></div>
            <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                Rejuvenate in serene nature with herbal spa treatments and panoramic sunset cocktail hours.
            </p>
        </div>

        <!-- Row 2, Col 4: Card 6 -->
        <div data-reveal="up" data-reveal-delay="450" class="group relative rounded-[28px] overflow-hidden shadow-sm h-[320px] media-wrap is-loading border border-stone-200/60 flex flex-col justify-end transition-all duration-500 hover:-translate-y-1 hover:shadow-lg">
            <img alt="Sunset Lagoon Excursions" class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= url('/assets/images/safari_package_uploads/5/5_5d44806cc8bc0906.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
            <div class="relative z-10 p-4 m-3 bg-white/85 backdrop-blur-md rounded-2xl border border-white/60 shadow-md flex items-center justify-between">
                <div>
                    <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-tight">Sunset Lagoon Excursions</h4>
                    <p class="text-[11px] text-stone-600 font-medium mt-0.5">Scenic Waterway Safaris</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-stone-900 text-white flex items-center justify-center shadow-sm group-hover:bg-[#F68A1E] transition-colors flex-shrink-0 ml-2">
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include __DIR__ . '/partials/tent_modal.php'; ?>
<?php include __DIR__ . '/partials/safari_modal.php'; ?>
<?php include __DIR__ . '/partials/about_modal.php'; ?>

<!-- Packages Section - Premium -->
<section id="packages" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Curated Escapes</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Choose Your Adventure
        </h2>
        <p class="text-stone-500 text-sm sm:text-[15px] mt-3 max-w-2xl mx-auto">Hand-crafted safari packages balancing wilderness thrill with boutique comfort.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        <?php if (!empty($safariPackages)): ?>
            <?php
            $pkgMeta = [
                ['icon' => '🌅', 'grad' => 'from-amber-500 to-orange-600'],
                ['icon' => '🌇', 'grad' => 'from-orange-500 to-rose-600'],
                ['icon' => '🌄', 'grad' => 'from-sky-500 to-indigo-600'],
            ];
            foreach ($safariPackages as $i => $pkg):
                $meta = $pkgMeta[$i % 3];
                $allImgs = safari_package_images((int) $pkg['id']);
                $img = $allImgs[0] ?? null;
                $slotLabel = trim((string) ($pkg['slot_name'] ?? ''));
                $durationText = !empty($pkg['duration']) ? (string) $pkg['duration'] : '';
                $isExtra = $i >= 3;
                $pkgPayload = [
                    'id' => (int)$pkg['id'],
                    'name' => $pkg['name'],
                    'slot' => $slotLabel,
                    'duration' => $durationText,
                    'price' => lkr($pkg['base_price_per_person']),
                    'priceRaw' => (float)$pkg['base_price_per_person'],
                    'description' => $pkg['description'] ?? '',
                    'images' => $allImgs !== [] ? $allImgs : ($img ? [$img] : []),
                ];
                ?>
                <div data-reveal data-reveal-delay="<?= ($i % 3) * 100 ?>" data-pkg='<?= e(json_encode($pkgPayload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>' class="pkg-card cursor-pointer premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group hover:shadow-[0_18px_45px_rgba(15,23,42,0.08)] transition-all duration-300 <?= $isExtra ? 'pkg-extra-card hidden opacity-0 translate-y-4' : '' ?>">
                    <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative tent-card-media">
                        <?php if ($img): ?>
                            <img alt="<?= e($pkg['name']) ?>" class="premium-card-img media-img w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-700" src="<?= e($img) ?>" loading="lazy" decoding="async" />
                        <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br <?= $meta['grad'] ?> flex items-center justify-center text-5xl"><?= $meta['icon'] ?></div>
                        <?php endif; ?>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-bold px-3.5 py-1 rounded-full text-xs shadow-sm border border-white/60">
                            <?= e($slotLabel !== '' ? $slotLabel : (!empty($durationText) ? $durationText : 'Safari')) ?>
                        </div>
                        <?php if (count($allImgs) > 1): ?>
                        <div class="absolute bottom-3 right-3 bg-black/55 backdrop-blur-md text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">photo_library</span> <?= count($allImgs) ?>
                        </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-[11px] font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($pkg['name']) ?></h3>
                        <p class="text-stone-600 text-xs sm:text-sm line-clamp-2 leading-relaxed mb-3"><?= e($pkg['description'] ?? '') ?></p>
                        <div class="flex items-center gap-1.5 flex-wrap mb-4">
                            <?php if (!empty($durationText)): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px]">schedule</span> <?= e($durationText) ?></span><?php endif; ?>
                            <?php if ($slotLabel !== ''): ?><span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-[10px] font-bold px-2.5 py-1 rounded-full"><span class="material-symbols-outlined text-[13px] text-[#F68A1E]">wb_twilight</span> <?= e($slotLabel) ?></span><?php endif; ?>
                        </div>
                        <div class="flex items-center justify-end pt-4 border-t border-stone-200/80 mt-auto">
                            <button type="button" class="pkg-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-4 py-2 rounded-full hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
                                Details <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
        else:
            foreach ([
                ['Yala Sunrise Safari', 'Half Day', 'Dawn patrol through Block 1 — best leopard odds with gourmet bush breakfast.', '$150'],
                ['Wild Explorer', 'Full Day • Popular', 'Full-day immersion with 4x4, naturalist, picnic lunch & sunset lagoon stop.', '$280'],
                ['Luxury Safari Escape', '2 Nights • Retreat', 'Two-night glamping + daily safaris + spa & stargazing deck.', '$850'],
            ] as $i => [$name, $badge, $desc, $price]):
                $imgs = [
                    'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80',
                ];
                $pkgPayload = [
                    'id' => 0,
                    'name' => $name,
                    'slot' => '',
                    'duration' => '',
                    'price' => $price,
                    'priceRaw' => 0,
                    'description' => $desc,
                    'images' => [$imgs[$i]],
                ];
                ?>
                <div data-reveal data-reveal-delay="<?= $i * 100 ?>" data-pkg='<?= e(json_encode($pkgPayload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>' class="pkg-card cursor-pointer premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group">
                    <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative">
                        <img alt="<?= e($name) ?>" class="premium-card-img media-img w-full h-full object-cover" src="<?= e($imgs[$i]) ?>" loading="lazy" decoding="async" />
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-bold px-3.5 py-1 rounded-full text-xs shadow-sm border border-white/60">
                            <?= e($badge) ?>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-[11px] font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($name) ?></h3>
                        <p class="text-stone-500 text-xs sm:text-sm leading-relaxed mb-6 line-clamp-2"><?= e($desc) ?></p>
                        <div class="flex items-center justify-end pt-4 border-t border-stone-200/80 mt-auto">
                            <button type="button" class="pkg-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-4 py-2 rounded-full hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
                                Details <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
        endif;
        ?>
    </div>

    <?php
    $totalPkgCount = !empty($safariPackages) ? count($safariPackages) : 3;
    if ($totalPkgCount > 3):
    ?>
    <div class="mt-10 sm:mt-14 text-center" data-reveal>
        <button id="toggleAllPkgsBtn" type="button" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-stone-900 hover:bg-[#F68A1E] text-white font-bold text-sm sm:text-base shadow-md hover:shadow-xl hover:shadow-orange-500/20 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 group cursor-pointer">
            <span id="togglePkgsText">View All Adventures (<?= $totalPkgCount ?>)</span>
            <span id="togglePkgsIcon" class="material-symbols-outlined text-[20px] transition-transform duration-300 group-hover:translate-y-0.5">expand_more</span>
        </button>
    </div>
    <?php endif; ?>
</section>

<!-- Safari Expeditions Section - Premium -->
<section id="safari" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Field Craft</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Wildlife Safaris
        </h2>
        <p class="text-stone-500 text-sm sm:text-[15px] mt-3 max-w-2xl mx-auto">Low-impact, guide-led expeditions with highest ethical standards.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $features = [
            ['explore', 'Leopard Tracking', 'Expert naturalist guides with decades of Yala tracking experience.'],
            ['photo_camera', 'Wildlife Photography', 'Customized open-top 4x4 jeeps optimized for unobstructed views.'],
            ['flatware', 'Bush Dining', 'Gourmet outdoor breakfasts and sunset champagne in private park spots.'],
            ['nature_people', 'Conservation First', 'Eco-friendly safaris adhering strictly to park wildlife guidelines.'],
        ];
        foreach ($features as $i => [$icon, $title, $desc]): ?>
            <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="premium-card bg-[#F7F7F5] rounded-3xl p-8 border border-stone-200/70 shadow-sm group">
                <span class="w-12 h-12 rounded-2xl bg-white border border-stone-200/70 shadow-sm flex items-center justify-center mb-5 group-hover:bg-[#FFF7ED] group-hover:border-[#FED7AA] group-hover:text-[#F68A1E] transition-colors">
                    <span class="material-symbols-outlined text-stone-900 text-2xl group-hover:text-[#F68A1E]"><?= $icon ?></span>
                </span>
                <h3 class="font-display text-lg font-bold text-stone-900 mb-2"><?= e($title) ?></h3>
                <p class="text-stone-600 text-xs sm:text-sm leading-relaxed"><?= e($desc) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>


<!-- About Us Section - Editorial Storytelling (tabs removed for discoverability) -->
<section id="about" class="py-16 sm:py-24 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">

    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16" data-reveal>
        <span class="inline-flex items-center gap-2 bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] font-extrabold text-[11px] uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span>
            Our Heritage &amp; Conservation Mission
        </span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight leading-[1.12]">
            Where Untamed Nature Meets <span class="text-[#F68A1E]">Eco-Conscious Luxury</span>
        </h2>
        <p class="text-stone-600 text-sm sm:text-base mt-4 leading-relaxed">
            Founded in 2018 on the buffer zone of Yala National Park, Yala Glamping unites five-star canvas hospitality with an uncompromising dedication to preserving Sri Lanka&rsquo;s wild ecosystem.
        </p>
    </div>

    <!-- Story: Visual + Narrative -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center mb-16 sm:mb-20">
        <!-- Visual -->
        <div class="lg:col-span-7 relative" data-reveal="left">
            <div class="relative rounded-[28px] overflow-hidden media-wrap is-loading bg-stone-200 shadow-[0_24px_60px_rgba(15,23,42,0.14)] group aspect-[4/3] sm:aspect-[16/11] border border-stone-900/5">
                <img src="<?= url('/assets/images/About/safari_drive.jpg') ?>"
                     alt="Safari jeep crossing the Yala plains at golden hour"
                     class="media-img absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/85 via-stone-950/15 to-transparent pointer-events-none"></div>
                <span class="absolute top-4 left-4 inline-flex items-center gap-2 bg-[#F68A1E] text-white font-extrabold text-[10px] uppercase tracking-widest px-3.5 py-1.5 rounded-full shadow-md">
                    Est. Yala 2018
                </span>
                <div class="absolute bottom-5 left-5 right-5 text-white">
                    <span class="text-[10px] font-bold text-amber-300 uppercase tracking-wider block mb-1">Into the Golden Hour</span>
                    <p class="font-display text-base sm:text-lg font-bold leading-snug">Guided Drives at First Light and Last Light</p>
                </div>
            </div>
            <!-- Floating conservation pledge card -->
            <div class="hidden sm:flex absolute -bottom-6 right-4 lg:-right-6 bg-white rounded-2xl border border-stone-200 shadow-[0_18px_45px_rgba(15,23,42,0.12)] px-5 py-4 items-center gap-3.5 max-w-[280px]">
                <span class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">park</span>
                </span>
                <div>
                    <span class="font-display font-extrabold text-sm text-stone-900 block leading-tight">5% of Every Booking</span>
                    <span class="text-[11px] text-stone-500 font-medium">Reinvested in leopard research &amp; anti-poaching</span>
                </div>
            </div>
        </div>

        <!-- Narrative -->
        <div class="lg:col-span-5" data-reveal="right">
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F68A1E] block mb-2">Born in the Untamed Wild</span>
            <h3 class="font-display text-2xl sm:text-3xl font-black text-stone-900 leading-snug mb-4">
                A Sanctuary Built With the Wilderness, Not Against It
            </h3>
            <p class="text-stone-600 text-sm sm:text-[15px] leading-relaxed mb-4">
                Yala Glamping was born from a deep reverence for Sri Lanka&rsquo;s wildlife and a vision to reimagine safari accommodation. Situated on the buffer zone of Yala National Park, our sanctuary gives guests front-row seats to nature while keeping the ecosystem pristine and untouched.
            </p>

            <!-- Quick facts -->
            <div class="grid grid-cols-2 gap-3 mb-7">
                <div class="bg-stone-50 border border-stone-200/80 rounded-2xl px-4 py-3 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[18px] text-emerald-600">solar_power</span>
                    <span class="text-xs font-bold text-stone-800">100% Solar</span>
                </div>
                <div class="bg-stone-50 border border-stone-200/80 rounded-2xl px-4 py-3 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[18px] text-sky-600">water_drop</span>
                    <span class="text-xs font-bold text-stone-800">Rainwater Recycled</span>
                </div>
                <div class="bg-stone-50 border border-stone-200/80 rounded-2xl px-4 py-3 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[18px] text-amber-600">recycling</span>
                    <span class="text-xs font-bold text-stone-800">Zero Single-Use Plastic</span>
                </div>
                <div class="bg-stone-50 border border-stone-200/80 rounded-2xl px-4 py-3 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[18px] text-[#C2410C]">verified</span>
                    <span class="text-xs font-bold text-stone-800">SLTDA Certified</span>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <button type="button" id="openAboutStoryBtn" class="inline-flex items-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                    <span>Read Our Full Story</span>
                    <span class="material-symbols-outlined text-[18px]">auto_stories</span>
                </button>
                <a href="#glamping" class="inline-flex items-center gap-1.5 bg-stone-100 hover:bg-stone-200 text-stone-800 font-bold text-xs sm:text-sm px-5 py-3.5 rounded-full transition-colors">
                    <span>Explore Canvas Suites</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Four Pillars (all content visible - no hidden tabs) -->
    <div class="mb-16 sm:mb-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8" data-reveal>
            <div>
                <span class="premium-eyebrow text-[11px] uppercase text-[#F68A1E] block mb-2">What Defines Us</span>
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                    Four Pillars of the Yala Glamping Experience
                </h3>
            </div>
            <a href="#contact" class="hidden sm:inline-flex shrink-0 items-center gap-2 bg-stone-900 hover:bg-[#F68A1E] text-white text-xs font-semibold px-5 py-3 rounded-full transition-colors shadow-sm">
                Plan Your Visit
                <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>
        </div>

        <?php
        $aboutPillars = [
            [
                'img' => '/assets/images/Background18.jpg',
                'alt' => 'Elevated luxury safari tent on a timber deck in the Yala bush',
                'badge' => '100% Off-Grid Solar',
                'dot' => 'bg-emerald-500',
                'icon' => 'eco',
                'iconBox' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'title' => 'Eco-Sanctuary',
                'desc' => 'Canvas suites raised on sustainably harvested hardwood platforms - no concrete foundations - so elephants, deer and leopards keep their migration corridors beneath your tent.',
                'points' => ['100% solar powered, around the clock', 'Rainwater harvesting &amp; greywater recycling', 'Zero single-use plastics, SLTDA eco-certified'],
                'cta' => 'Explore Canvas Suites',
                'href' => '#glamping',
            ],
            [
                'img' => '/assets/images/About/leopard.jpg',
                'alt' => 'Sri Lankan leopard resting on a rock in Yala National Park',
                'badge' => 'Panthera pardus kotiya',
                'dot' => 'bg-amber-500',
                'icon' => 'pets',
                'iconBox' => 'bg-amber-50 text-amber-700 border-amber-100',
                'title' => 'Wildlife &amp; Leopards',
                'desc' => 'Yala Block 1 holds one of the densest leopard populations on Earth. We partner with field researchers, rangers and villages to minimise human-wildlife conflict.',
                'points' => ['5% of every booking funds leopard research', 'Anti-poaching patrols &amp; camera-trap monitoring', '98.4% ethical, non-invasive sighting success'],
                'cta' => 'View Safari Expeditions',
                'href' => '#safari',
            ],
            [
                'img' => '/assets/images/About/guides.jpg',
                'alt' => 'Guests tracking wildlife with binoculars from an open safari jeep',
                'badge' => '15+ Years Field Experience',
                'dot' => 'bg-sky-500',
                'icon' => 'explore',
                'iconBox' => 'bg-sky-50 text-sky-700 border-sky-100',
                'title' => 'Master Naturalists',
                'desc' => 'Born-and-raised Yala trackers read alarm calls, bird flight patterns and elephant communication to locate wildlife respectfully - never crowding, never chasing.',
                'points' => ['Custom tiered 4x4 safari jeeps', 'Photography-ready angles &amp; beanbags', 'Ethical distancing, zero animal harassment'],
                'cta' => 'See Our Field Craft',
                'href' => '#safari',
            ],
            [
                'img' => '/assets/images/Background14.jpg',
                'alt' => 'Luxury canvas pavilion interior with handcrafted timber king bed',
                'badge' => 'Five-Star Canvas',
                'dot' => 'bg-[#F68A1E]',
                'icon' => 'camping',
                'iconBox' => 'bg-orange-50 text-[#C2410C] border-orange-100',
                'title' => 'Elevated Canvas Living',
                'desc' => 'Multi-layer waterproof pavilions finished with handcrafted teak, luxury cotton linens and private plunge pools overlooking untouched wild flora.',
                'points' => ['Whisper-quiet climate air conditioning', 'Private plunge pool in selected suites', 'En-suite solar bathrooms &amp; king beds'],
                'cta' => 'Browse Glamping Suites',
                'href' => '#glamping',
            ],
        ];
        ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
            <?php foreach ($aboutPillars as $i => $p): ?>
                <article data-reveal data-reveal-delay="<?= $i * 90 ?>"
                         class="premium-card group bg-white rounded-[26px] border border-stone-200/90 shadow-[0_10px_40px_rgba(15,23,42,0.05)] overflow-hidden flex flex-col">
                    <div class="relative aspect-[4/3] media-wrap is-loading bg-stone-200 overflow-hidden">
                        <img src="<?= url($p['img']) ?>" alt="<?= $p['alt'] ?>"
                             class="media-img premium-card-img absolute inset-0 w-full h-full object-cover"
                             loading="lazy" decoding="async">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-950/60 via-transparent to-transparent pointer-events-none"></div>
                        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 bg-white/92 backdrop-blur-sm text-stone-800 text-[9.5px] font-extrabold uppercase tracking-wider px-2.5 py-1.5 rounded-full shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full <?= $p['dot'] ?>"></span>
                            <?= $p['badge'] ?>
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex flex-col flex-1">
                        <span class="w-10 h-10 rounded-xl border <?= $p['iconBox'] ?> flex items-center justify-center mb-3.5">
                            <span class="material-symbols-outlined text-[20px]"><?= $p['icon'] ?></span>
                        </span>
                        <h4 class="font-display text-lg font-extrabold text-stone-900 mb-1.5 leading-snug"><?= $p['title'] ?></h4>
                        <p class="text-stone-600 text-[13px] leading-relaxed mb-4 flex-1"><?= $p['desc'] ?></p>
                        <ul class="space-y-2 mb-5">
                            <?php foreach ($p['points'] as $point): ?>
                                <li class="flex items-start gap-2 text-xs font-semibold text-stone-700 leading-snug">
                                    <span class="material-symbols-outlined text-[15px] text-[#F68A1E] mt-px shrink-0">check_circle</span>
                                    <span><?= $point ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?= $p['href'] ?>"
                           class="inline-flex items-center gap-1.5 text-xs font-extrabold text-stone-900 group-hover:text-[#F68A1E] transition-colors mt-auto">
                            <span><?= $p['cta'] ?></span>
                            <span class="material-symbols-outlined text-[15px] transition-transform group-hover:translate-x-0.5">arrow_forward</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Impact Counters & Chief Ranger Quote -->
    <div data-reveal="zoom" class="bg-[#0F172A] text-white rounded-[32px] p-8 sm:p-12 shadow-2xl relative overflow-hidden border border-slate-800">
        <!-- Subtle background glow -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-[#F68A1E]/15 rounded-full filter blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <!-- Left: Stat Counters (7 Cols) -->
            <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center lg:text-left divide-y sm:divide-y-0 sm:divide-x divide-slate-800">
                <div class="pt-4 sm:pt-0 sm:px-2">
                    <span class="font-display text-3xl sm:text-[34px] font-black whitespace-nowrap text-[#F68A1E] block" data-count-to="6500" data-count-suffix="+">6,500+</span>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1 block">Safaris Guided</span>
                </div>
                <div class="pt-4 sm:pt-0 sm:px-2">
                    <span class="font-display text-3xl sm:text-[34px] font-black whitespace-nowrap text-amber-300 block" data-count-to="98.4" data-count-decimals="1" data-count-suffix="%">98.4%</span>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1 block">Leopard Sightings</span>
                </div>
                <div class="pt-4 sm:pt-0 sm:px-2">
                    <span class="font-display text-3xl sm:text-[34px] font-black whitespace-nowrap text-emerald-400 block" data-count-to="100" data-count-suffix="%">100%</span>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1 block">Solar Powered</span>
                </div>
                <div class="pt-4 sm:pt-0 sm:px-2">
                    <span class="font-display text-3xl sm:text-[34px] font-black whitespace-nowrap text-white block" data-count-to="4.95" data-count-decimals="2" data-count-suffix=" &#9733;">4.95 &#9733;</span>
                    <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider mt-1 block">Guest Rating</span>
                </div>
            </div>

            <!-- Right: Chief Ranger Quote (5 Cols) -->
            <div class="lg:col-span-5 border-t lg:border-t-0 lg:border-l border-slate-800 pt-6 lg:pt-0 lg:pl-8">
                <blockquote class="italic text-slate-300 text-xs sm:text-sm leading-relaxed mb-4">
                    &ldquo;Our mission is to share the thrilling spirit of Yala with the world, while ensuring the wilderness remains as pure and wild tomorrow as it was centuries ago.&rdquo;
                </blockquote>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white font-bold flex items-center justify-center text-sm shadow-md">
                        KS
                    </div>
                    <div>
                        <div class="font-display text-sm font-bold text-white">Kasun Samarasinghe</div>
                        <div class="text-[11px] text-slate-400 font-medium">Head Naturalist &amp; Conservation Lead</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section Count-up Script (respects reduced motion) -->
<script>
(function () {
    var els = document.querySelectorAll('[data-count-to]');
    if (!els.length) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return;

    function format(value, decimals, suffix) {
        var text = decimals > 0 ? value.toFixed(decimals) : String(Math.round(value));
        if (decimals === 0) text = text.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return text + suffix;
    }

    var io = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            obs.unobserve(el);

            var end = parseFloat(el.getAttribute('data-count-to'));
            var decimals = parseInt(el.getAttribute('data-count-decimals') || '0', 10);
            var suffix = el.getAttribute('data-count-suffix') || '';
            if (isNaN(end)) return;

            var startTs = null;
            var duration = 1300;
            function step(ts) {
                if (!startTs) startTs = ts;
                var p = Math.min((ts - startTs) / duration, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = format(end * eased, decimals, suffix);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });
    }, { threshold: 0.5 });

    els.forEach(function (el) { io.observe(el); });
})();
</script>


<!-- Contact Us Section - Premium Concierge & Interactive Map -->
<section id="contact" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="inline-flex items-center gap-2 bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] font-extrabold text-[11px] uppercase tracking-widest px-4 py-1.5 rounded-full mb-3 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span>
            Concierge & Reservations
        </span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Get in Touch
        </h2>
        <p class="text-stone-600 text-sm sm:text-[15.5px] mt-3 max-w-2xl mx-auto leading-relaxed">
            Planning a custom leopard expedition or luxury glamping getaway? Our concierge team responds within 2 hours.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        <!-- Left Column: Form (7 Cols) -->
        <div data-reveal="left" class="lg:col-span-7 bg-[#FAFAF8] rounded-[32px] p-7 sm:p-10 border border-stone-200/80 shadow-sm flex flex-col justify-between">
            <form class="flex flex-col gap-5" onsubmit="event.preventDefault(); alert('Thank you for contacting Yala Glamping Concierge! We will reply within 2 hours.');">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="firstName">First Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="firstName" type="text" required/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="lastName">Last Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="lastName" type="text" required/>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="email">Email Address</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="email" type="email" required/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="phone">Phone / WhatsApp</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="phone" type="tel"/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="inquiryType">Inquiry Type</label>
                    <select id="inquiryType" class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all">
                        <option value="general">General Inquiry & Booking</option>
                        <option value="safari">Custom Safari Expedition</option>
                        <option value="glamping">Luxury Glamping Suite Reservation</option>
                        <option value="event">Private Event & Photography</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="message">Message</label>
                    <textarea class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400 resize-none" id="message" placeholder="Tell us about your planned travel dates, guests, or special requirements..." rows="4" required></textarea>
                </div>
                <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm py-4 rounded-full transition-all duration-300 shadow-md shadow-orange-500/20 hover:shadow-lg mt-2 hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Send Message</span>
                    <span class="material-symbols-outlined text-lg">send</span>
                </button>
            </form>
        </div>

        <!-- Right Column: Info Cards & Interactive Map (5 Cols) -->
        <div data-reveal="right" data-reveal-delay="150" class="lg:col-span-5 flex flex-col gap-6">
            <!-- 2 Contact Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch">
                <div class="premium-card bg-[#FAFAF8] rounded-2xl p-5 border border-stone-200/80 shadow-sm flex items-start gap-3.5 h-full">
                    <span class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center flex-shrink-0 shadow-xs">
                        <span class="material-symbols-outlined text-xl">location_on</span>
                    </span>
                    <div>
                        <h4 class="font-display text-sm font-bold text-stone-900 mb-1">Resort Location</h4>
                        <p class="text-stone-600 text-xs leading-relaxed">
                            Palatupana,<br/>Yala National Park,<br/>Sri Lanka
                        </p>
                    </div>
                </div>

                <div class="premium-card bg-[#FAFAF8] rounded-2xl p-5 border border-stone-200/80 shadow-sm flex items-start gap-3.5 h-full">
                    <span class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center flex-shrink-0 shadow-xs">
                        <span class="material-symbols-outlined text-xl">support_agent</span>
                    </span>
                    <div>
                        <h4 class="font-display text-sm font-bold text-stone-900 mb-1">Direct Contact</h4>
                        <p class="text-stone-600 text-xs leading-relaxed">
                            <a href="tel:+94771234567" class="hover:text-[#F68A1E] transition-colors block font-semibold">+94 77 123 4567</a>
                            <a href="mailto:hello@yalaglamping.com" class="hover:text-[#F68A1E] transition-colors block font-semibold mt-0.5">hello@yalaglamping.com</a>
                            <span class="block text-stone-500 font-normal mt-0.5">Inquiries &amp; Reservations</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Hours Card -->
            <div class="premium-card bg-[#FAFAF8] rounded-2xl p-4 px-5 border border-stone-200/80 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-stone-100 text-stone-700 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">schedule</span>
                    </span>
                    <div>
                        <h4 class="font-display text-xs font-bold text-stone-900">Concierge Desk Hours</h4>
                        <p class="text-stone-500 text-[11px] font-medium">8:00 AM – 8:00 PM (IST) Daily</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold px-2.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
                </span>
            </div>

            <!-- Interactive Google Map Embed Container -->
            <div class="rounded-3xl overflow-hidden flex-grow min-h-[260px] relative border border-stone-200/80 shadow-md group">
                <iframe class="w-full h-full min-h-[260px] border-0 filter contrast-[1.02]" src="https://maps.google.com/maps?q=Yala+National+Park+Sri+Lanka&t=&z=11&ie=UTF8&iwloc=&output=embed" loading="lazy" allowfullscreen title="Yala National Park Location Map"></iframe>
                <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-md text-stone-900 font-bold px-3 py-1.5 rounded-full text-xs shadow-md border border-white/60 pointer-events-none flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">place</span> Yala National Park, Sri Lanka
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function(){
    var btn = document.getElementById('heroGuestBtn');
    var menu = document.getElementById('heroGuestMenu');
    var label = document.getElementById('heroGuestLabel');
    var chev = document.getElementById('heroGuestChevron');
    var select = document.getElementById('guests');
    var dropdown = document.getElementById('heroGuestDropdown');
    var availabilityError = document.getElementById('heroAvailabilityError');
    var availabilityErrorText = document.getElementById('heroAvailabilityErrorText');

    function showAvailabilityError(message){
        if (availabilityErrorText) availabilityErrorText.textContent = message;
        if (availabilityError) availabilityError.classList.remove('hidden');
    }

    function clearAvailabilityError(){
        if (availabilityError) availabilityError.classList.add('hidden');
    }

    function toggle(open){
        if (!menu) return;
        var willOpen = open !== undefined ? open : menu.classList.contains('hidden');
        if (willOpen) {
            menu.classList.remove('hidden');
            if (btn) btn.setAttribute('aria-expanded','true');
            if (chev) chev.style.transform='rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded','false');
            if (chev) chev.style.transform='rotate(0deg)';
        }
    }

    if (btn && menu) {
        btn.addEventListener('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            toggle();
        });

        if (dropdown) {
            dropdown.addEventListener('click', function(e){
                if (e.target.closest('#heroGuestMenu')) return;
                if (!e.target.closest('#heroGuestBtn')) {
                    toggle();
                }
            });
        }

        document.querySelectorAll('.hero-guest-option').forEach(function(opt){
            opt.addEventListener('click', function(e){
                e.stopPropagation();
                var v = opt.getAttribute('data-value');
                var l = opt.getAttribute('data-label');
                if (select) {
                    select.value = v;
                    select.dispatchEvent(new Event('change'));
                }
                if (label) {
                    label.textContent = l;
                    label.classList.remove('text-stone-400','font-semibold');
                }
                clearAvailabilityError();
                document.querySelectorAll('.hero-guest-option').forEach(function(o){
                    o.classList.remove('bg-[#FFF7ED]','text-[#C2410C]');
                    o.classList.add('text-stone-700');
                    o.querySelectorAll('.material-symbols-outlined').forEach(function(s){
                        if(s.textContent.trim()==='check') s.remove();
                    });
                });
                opt.classList.add('bg-[#FFF7ED]','text-[#C2410C]');
                opt.classList.remove('text-stone-700');
                var chk = document.createElement('span');
                chk.className = 'material-symbols-outlined text-[#F68A1E] text-[16px]';
                chk.textContent = 'check';
                opt.appendChild(chk);
                toggle(false);
            });
        });

        document.addEventListener('click', function(e){
            if(!e.target.closest('#heroGuestDropdown')) toggle(false);
        });

        document.addEventListener('keydown', function(e){
            if(e.key === 'Escape') toggle(false);
        });

        var heroForm = document.getElementById('heroAvailabilityForm');
        if (heroForm) {
            heroForm.addEventListener('submit', function(e){
                var checkIn = document.getElementById('check_in');
                var checkOut = document.getElementById('check_out');
                clearAvailabilityError();

                if (!checkIn || !checkIn.value) {
                    e.preventDefault();
                    showAvailabilityError('Please select a check-in date first.');
                    if (fpCheckIn) fpCheckIn.open();
                    return;
                }

                if (!checkOut || !checkOut.value || checkOut.value <= checkIn.value) {
                    e.preventDefault();
                    showAvailabilityError(checkOut && checkOut.value ? 'Check-out must be after check-in.' : 'Please select a check-out date.');
                    if (fpCheckOut) fpCheckOut.open();
                    return;
                }

                if (select && !select.value) {
                    e.preventDefault();
                    toggle(true);
                    showAvailabilityError('Please select the number of guests.');
                }
            });
        }
    }

    // Flatpickr Custom Luxury Datepicker Initialization
    if (typeof flatpickr !== 'undefined') {
        var fpCheckOut = flatpickr("#check_out", {
            dateFormat: "Y-m-d",
            minDate: "<?= date('Y-m-d', strtotime('+1 day')) ?>",
            position: "auto below",
            monthSelectorType: "dropdown",
            disableMobile: true
        });

        var fpCheckIn = flatpickr("#check_in", {
            dateFormat: "Y-m-d",
            minDate: "today",
            position: "auto below",
            monthSelectorType: "dropdown",
            disableMobile: true,
            onChange: function(selectedDates, dateStr) {
                clearAvailabilityError();
                if (selectedDates.length > 0) {
                    var nextDay = new Date(selectedDates[0]);
                    nextDay.setDate(nextDay.getDate() + 1);
                    if (fpCheckOut) {
                        fpCheckOut.set("minDate", nextDay);
                        if (fpCheckOut.selectedDates.length > 0 && fpCheckOut.selectedDates[0] <= selectedDates[0]) {
                            fpCheckOut.clear();
                        }
                    }
                }
            }
        });

        var inBox = document.getElementById('heroCheckInBox');
        var outBox = document.getElementById('heroCheckOutBox');
        if (inBox && fpCheckIn) inBox.addEventListener('click', function(){ fpCheckIn.open(); });
        if (outBox && fpCheckOut) outBox.addEventListener('click', function(){ fpCheckOut.open(); });
        fpCheckOut.config.onChange.push(function(){
            clearAvailabilityError();
        });
    }
})();
</script>


<script>
// Expand / Collapse Extra Tent Suites
(function(){
    var btn = document.getElementById('toggleAllTentsBtn');
    if (!btn) return;
    var textEl = document.getElementById('toggleTentsText');
    var iconEl = document.getElementById('toggleTentsIcon');
    var extraCards = Array.from(document.querySelectorAll('.tent-extra-card'));
    if (!extraCards.length) return;
    var isExpanded = false;
    var totalCount = extraCards.length + 3;

    btn.addEventListener('click', function(){
        isExpanded = !isExpanded;
        if (isExpanded) {
            extraCards.forEach(function(card, idx){
                card.classList.remove('hidden');
                setTimeout(function(){
                    card.classList.remove('opacity-0', 'translate-y-4');
                }, idx * 60 + 20);
            });
            if (textEl) textEl.textContent = 'Show Less';
            if (iconEl) iconEl.style.transform = 'rotate(180deg)';
        } else {
            extraCards.forEach(function(card){
                card.classList.add('opacity-0', 'translate-y-4');
                setTimeout(function(){
                    card.classList.add('hidden');
                }, 300);
            });
            if (textEl) textEl.textContent = 'View All Suites (' + totalCount + ')';
            if (iconEl) iconEl.style.transform = 'rotate(0deg)';
            
            var glampingSec = document.getElementById('glamping');
            if (glampingSec) {
                glampingSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });
})();
</script>

<script>
// Expand / Collapse Extra Adventure Packages
(function(){
    var btn = document.getElementById('toggleAllPkgsBtn');
    if (!btn) return;
    var textEl = document.getElementById('togglePkgsText');
    var iconEl = document.getElementById('togglePkgsIcon');
    var extraCards = Array.from(document.querySelectorAll('.pkg-extra-card'));
    if (!extraCards.length) { btn.closest('[data-reveal]').style.display = 'none'; return; }
    var isExpanded = false;
    var totalCount = extraCards.length + 3;

    btn.addEventListener('click', function(){
        isExpanded = !isExpanded;
        if (isExpanded) {
            extraCards.forEach(function(card, idx){
                card.classList.remove('hidden');
                setTimeout(function(){
                    card.classList.remove('opacity-0', 'translate-y-4');
                }, idx * 60 + 20);
            });
            if (textEl) textEl.textContent = 'Show Less';
            if (iconEl) iconEl.style.transform = 'rotate(180deg)';
        } else {
            extraCards.forEach(function(card){
                card.classList.add('opacity-0', 'translate-y-4');
                setTimeout(function(){
                    card.classList.add('hidden');
                }, 300);
            });
            if (textEl) textEl.textContent = 'View All Adventures (' + totalCount + ')';
            if (iconEl) iconEl.style.transform = 'rotate(0deg)';

            var pkgSec = document.getElementById('packages');
            if (pkgSec) {
                pkgSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });
})();
</script>

<script>
// Open Safari Package Details Modal on Homepage card click
(function(){
    document.querySelectorAll('.pkg-card').forEach(function(card){
        card.addEventListener('click', function(e){
            // If the user clicked the direct Book link, let navigation proceed
            if (e.target.closest('a') && !e.target.closest('.pkg-details-btn')) {
                return;
            }
            e.preventDefault();
            var raw = card.getAttribute('data-pkg');
            if (!raw) return;
            try {
                var pkg = JSON.parse(raw);
                var data = {
                    id: pkg.id,
                    name: pkg.name,
                    description: pkg.description,
                    duration: pkg.duration,
                    price: pkg.priceRaw || pkg.price,
                    formattedPrice: pkg.price,
                    slotLabel: pkg.slot,
                    images: pkg.images || []
                };
                if (typeof window.openSafariDetailsModal === 'function') {
                    window.openSafariDetailsModal(data);
                }
            } catch(err) {
                console.error(err);
            }
        });
    });
})();
</script>

<script>
// About Story Modal Controller
(function(){
    var openBtn = document.getElementById('openAboutStoryBtn');
    var modal = document.getElementById('aboutStoryModal');
    var backdrop = document.getElementById('aboutStoryModalBackdrop');
    var container = document.getElementById('aboutStoryModalContainer');
    var closeBtn = document.getElementById('closeAboutStoryModalBtn');
    var closeFooterBtn = document.getElementById('closeAboutStoryModalFooterBtn');

    if (!modal) return;

    function openModal() {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        setTimeout(function(){
            if (backdrop) backdrop.classList.remove('opacity-0');
            if (container) {
                container.classList.remove('opacity-0', 'scale-95');
                container.classList.add('opacity-100', 'scale-100');
            }
        }, 20);
    }

    function closeModal() {
        if (backdrop) backdrop.classList.add('opacity-0');
        if (container) {
            container.classList.remove('opacity-100', 'scale-100');
            container.classList.add('opacity-0', 'scale-95');
        }
        setTimeout(function(){
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }, 300);
    }

    if (openBtn) openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (closeFooterBtn) closeFooterBtn.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
})();
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
