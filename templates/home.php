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

        <!-- Premium top eyebrow / Hero Badge -->
        <div class="relative z-10 w-full flex justify-center pt-1">
            <span class="hero-badge inline-flex items-center gap-2 bg-white/10 backdrop-blur-xl border border-white/15 text-white/90 px-4 py-1.5 rounded-full text-[10px] sm:text-xs font-extrabold tracking-[0.18em] uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span>
                Est. Yala National Park — Since 2018
            </span>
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
            <form method="post" action="<?= url('/search') ?>" class="relative z-40 bg-white/95 backdrop-blur-2xl rounded-3xl sm:rounded-full p-2 sm:p-2.5 shadow-[0_20px_50px_rgba(0,0,0,0.22)] border border-stone-200/80 flex flex-col md:flex-row items-center gap-2 md:gap-0 md:divide-x divide-stone-200/80">
                <?= csrf_field() ?>
                
                <!-- Check-in -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full cursor-pointer" style="--bar-delay: 40ms;" id="heroCheckInBox">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">calendar_today</span>
                    <div class="w-full min-w-0">
                        <label for="check_in" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Check-in</label>
                        <input type="text" id="check_in" name="check_in" required readonly value="<?= e($today) ?>" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer">
                    </div>
                </div>

                <!-- Check-out -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full cursor-pointer" style="--bar-delay: 100ms;" id="heroCheckOutBox">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">calendar_month</span>
                    <div class="w-full min-w-0">
                        <label for="check_out" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Check-out</label>
                        <input type="text" id="check_out" name="check_out" required readonly value="<?= date('Y-m-d', strtotime('+2 days')) ?>" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer">
                    </div>
                </div>

                <!-- Guests - Custom Premium Dropdown -->
                <div class="hero-bar-item flex-1 px-4 py-1.5 flex items-center gap-3 w-full relative z-50" style="--bar-delay: 160ms;" id="heroGuestDropdown">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0 pointer-events-none">group</span>
                    <div class="w-full min-w-0">
                        <label for="heroGuestBtn" class="block text-[11px] font-bold text-stone-500 mb-0.5 cursor-pointer">Guests</label>
                        <button type="button" id="heroGuestBtn" aria-haspopup="listbox" aria-expanded="false" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full text-left outline-none border-none p-0 pr-2 focus:ring-0 cursor-pointer flex items-center justify-between">
                            <span id="heroGuestLabel">2 Adults</span>
                            <span class="material-symbols-outlined text-stone-400 text-[16px] transition-transform duration-200" id="heroGuestChevron">expand_more</span>
                        </button>
                    </div>

                    <!-- Floating Dropdown Menu (Opens upwards above the search bar, matching date picker) -->
                    <div id="heroGuestMenu" class="hidden absolute left-0 right-0 sm:left-auto sm:right-0 md:left-0 md:right-auto bottom-[calc(100%+14px)] bg-white border border-stone-200 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.25)] z-[100] overflow-hidden min-w-[210px] w-full" style="background-color:#ffffff !important;">
                        <div class="max-h-60 overflow-y-auto py-1.5 no-scrollbar" role="listbox" style="background-color:#ffffff !important;">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <button type="button" role="option" data-value="<?= $g ?>" data-label="<?= $g ?> Adult<?= $g > 1 ? 's' : '' ?>" class="hero-guest-option w-full text-left px-4 py-2.5 text-sm font-semibold flex items-center justify-between hover:bg-[#FFF7ED] hover:text-[#C2410C] transition-colors <?= $g === 2 ? 'bg-[#FFF7ED] text-[#C2410C]' : 'text-stone-700' ?>">
                                    <span class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[17px] opacity-60">person</span>
                                        <span><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></span>
                                    </span>
                                    <?php if ($g === 2): ?><span class="material-symbols-outlined text-[#F68A1E] text-[16px]">check</span><?php endif; ?>
                                </button>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <select id="guests" name="guests" class="hidden" aria-hidden="true" tabindex="-1">
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= $g === 2 ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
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
            <p class="hero-trust relative z-10 text-center text-white/70 text-[11px] font-medium mt-2.5 hidden sm:block">Free cancellation • Instant confirmation • Best rate guarantee</p>
        </div>

    </div>
</section>

<!-- Philosophy Section - Premium Editorial -->
<section id="philosophy" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
        <!-- Left: Image with text overlay - warm placeholder prevents black flash -->
        <div data-reveal="left" class="media-wrap relative rounded-[32px] overflow-hidden aspect-[4/5] shadow-[0_18px_50px_rgba(0,0,0,0.10)] is-loading group">
            <img alt="Glamping Interior" class="media-img w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700" src="<?= url('/assets/images/Background.jpg') ?>" loading="lazy" decoding="async" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/15 to-transparent"></div>
            <div class="absolute bottom-7 left-7 right-7 flex items-end justify-between">
                <p class="font-display text-2xl md:text-3xl font-bold text-white text-glow leading-tight">
                    Uncompromised<br/>Comfort
                </p>
                <span class="hidden sm:inline-flex items-center gap-1.5 bg-white/15 backdrop-blur-md border border-white/20 text-white px-3 py-1.5 rounded-full text-xs font-bold">4.9 ★ Guest Rated</span>
            </div>
        </div>

        <!-- Right: Text & Stats -->
        <div data-reveal="right" data-reveal-delay="150">
            <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Our Philosophy</span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-[42px] font-extrabold text-stone-900 tracking-tight leading-[0.98] mb-5">
                Where Luxury<br/>Meets the Wild
            </h2>
            <div class="w-10 h-1 rounded-full bg-[#F68A1E] mb-6"></div>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed mb-8">
                Immerse yourself in the untamed beauty of Yala without sacrificing the comforts of modern luxury. Our hand-crafted experiences blend sustainable practices with premium hospitality, ensuring your journey into the wild is as elegant as it is thrilling.
            </p>

            <div class="grid grid-cols-3 gap-4 sm:gap-6">
                <div data-reveal="zoom" data-reveal-delay="200" class="premium-card bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1" data-count="20">20+</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Luxury Tents</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="300" class="premium-card bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1" data-count="12">12</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Custom Jeeps</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="400" class="premium-card bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1" data-count="10">10</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Expert Guides</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8"><div class="premium-divider landing-divider" data-reveal></div></div>

<!-- Packages Section - Premium -->
<section id="packages" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Curated Escapes</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Choose Your Adventure
        </h2>
        <p class="text-stone-500 text-sm sm:text-[15px] mt-3 max-w-2xl mx-auto">Hand-crafted safari packages balancing wilderness thrill with boutique comfort.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
        <!-- Card 1 -->
        <div data-reveal class="premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group">
            <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative">
                <img alt="Yala Sunrise Safari" class="premium-card-img media-img w-full h-full object-cover" src="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=800&q=80" loading="lazy" decoding="async" />
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-bold px-3.5 py-1 rounded-full text-xs shadow-sm border border-white/60">
                    Half Day
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-2">Yala Sunrise Safari</h3>
                <p class="text-stone-500 text-xs sm:text-sm leading-relaxed mb-6 line-clamp-2">Dawn patrol through Block 1 — best leopard odds with gourmet bush breakfast.</p>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$150 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="inline-flex items-center gap-1 text-xs font-bold bg-stone-900 text-white px-4 py-2 rounded-full hover:bg-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div data-reveal data-reveal-delay="100" class="premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group">
            <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative">
                <img alt="Wild Explorer" class="premium-card-img media-img w-full h-full object-cover" src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80" loading="lazy" decoding="async" />
                <div class="absolute top-4 right-4 bg-[#0F172A] text-white font-bold px-3.5 py-1 rounded-full text-xs shadow-sm">
                    Full Day • Popular
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-2">Wild Explorer</h3>
                <p class="text-stone-500 text-xs sm:text-sm leading-relaxed mb-6 line-clamp-2">Full-day immersion with 4x4, naturalist, picnic lunch & sunset lagoon stop.</p>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$280 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="inline-flex items-center gap-1 text-xs font-bold bg-stone-900 text-white px-4 py-2 rounded-full hover:bg-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div data-reveal data-reveal-delay="200" class="premium-card bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm flex flex-col justify-between group">
            <div class="media-wrap is-loading aspect-[4/3] overflow-hidden relative">
                <img alt="Luxury Safari Escape" class="premium-card-img media-img w-full h-full object-cover" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80" loading="lazy" decoding="async" />
                <div class="absolute top-4 right-4 bg-[#F68A1E] text-white font-bold px-3.5 py-1 rounded-full text-xs shadow-sm">
                    2 Nights • Retreat
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-2">Luxury Safari Escape</h3>
                <p class="text-stone-500 text-xs sm:text-sm leading-relaxed mb-6 line-clamp-2">Two-night glamping + daily safaris + spa & stargazing deck.</p>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$850 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="inline-flex items-center gap-1 text-xs font-bold bg-stone-900 text-white px-4 py-2 rounded-full hover:bg-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Glamping Suites Section - Premium -->
<section id="glamping" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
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

<!-- Tent Details Modal - Modern Professional -->
<div id="tentModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-3 sm:p-5 md:p-6" style="display: none;" aria-hidden="true">
    <!-- Dark Backdrop -->
    <div id="tentModalBackdrop" class="fixed inset-0 bg-[#0F172A]/75 backdrop-blur-[6px] opacity-0 transition-opacity duration-300"></div>
    
    <!-- Modal Card - Centered in Viewport, Max 88vh -->
    <div id="tentModalPanel" class="relative z-10 w-full max-w-5xl bg-white rounded-[24px] sm:rounded-[32px] shadow-[0_25px_80px_rgba(0,0,0,0.40)] overflow-hidden opacity-0 scale-[0.96] translate-y-2 transition-all duration-300 max-h-[88vh] flex flex-col">
        <button id="tentModalClose" type="button" aria-label="Close" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/95 backdrop-blur border border-stone-200 shadow-sm flex items-center justify-center hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
        <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] flex-1 min-h-0 overflow-hidden">
            <!-- Left: Gallery -->
            <div class="relative bg-stone-900 flex flex-col min-h-[260px] sm:min-h-[320px] lg:min-h-0 overflow-hidden">
                <div class="relative flex-1 overflow-hidden bg-stone-900 flex items-center justify-center min-h-[220px]">
                    <img id="tentModalImage" src="" alt="" class="w-full h-full object-cover transition-opacity duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>
                    <!-- Nav arrows -->
                    <button id="tentModalPrev" type="button" aria-label="Previous image" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_left</span>
                    </button>
                    <button id="tentModalNext" type="button" aria-label="Next image" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_right</span>
                    </button>
                    <!-- Counter -->
                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/15 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]">image</span>
                        <span id="tentModalCounter">1 / 3</span>
                    </div>
                </div>
                <!-- Thumbnails -->
                <div class="bg-[#0F172A] p-2.5 sm:p-3 border-t border-white/10 shrink-0">
                    <div id="tentModalThumbs" class="flex gap-2 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth"></div>
                    <div id="tentModalDots" class="flex justify-center gap-1.5 mt-2"></div>
                </div>
            </div>
            
            <!-- Right: Details (Scrollable) -->
            <div class="p-5 sm:p-7 flex flex-col overflow-y-auto max-h-[88vh] bg-[#FFFBF5]">
                <div class="flex items-start justify-between gap-3 pr-8">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-[10px] sm:text-[11px] font-extrabold tracking-widest uppercase px-3 py-0.5 rounded-full">Sanctuary Suite</span>
                        <h3 id="tentModalTitle" class="font-display text-xl sm:text-2xl font-extrabold text-stone-900 leading-tight mt-2 sm:mt-3"></h3>
                        <p id="tentModalCapacity" class="text-xs font-bold text-stone-500 mt-1 flex items-center gap-1.5"></p>
                    </div>
                </div>
                <div class="mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-widest text-stone-400">Per Night From</span>
                        <span id="tentModalPrice" class="font-display text-xl sm:text-2xl font-black text-stone-900"></span>
                        <span class="text-xs text-stone-400">incl. taxes</span>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> Available</span>
                        <p class="text-[10px] text-stone-400 mt-0.5">Free cancellation</p>
                    </div>
                </div>
                <p id="tentModalDesc" class="text-xs sm:text-sm text-stone-600 leading-relaxed mt-3 sm:mt-4"></p>
                <div class="mt-3 sm:mt-4">
                    <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900 mb-2">Amenities &amp; Features</h4>
                    <div id="tentModalAmenities" class="flex flex-wrap gap-1.5"></div>
                    <ul class="mt-3 space-y-1.5 text-xs text-stone-600">
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> Hardwood deck &amp; private veranda with savanna view</li>
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> King / twin luxury bedding, daily housekeeping</li>
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> Starlit wilderness dining &amp; guided safari access</li>
                    </ul>
                </div>
                <div class="flex gap-2.5 mt-4 sm:mt-6 pt-4 border-t border-stone-200 mt-auto">
                    <a id="tentModalBook" href="<?= url('/search') ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg transition-all">
                        Book This Suite <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                    <button id="tentModalClose2" type="button" class="px-5 py-3 rounded-full bg-white border border-stone-200 text-stone-700 font-bold text-xs sm:text-sm hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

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

<!-- Story Section - Premium Editorial -->
<section id="about" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
        <!-- Left: Text -->
        <div data-reveal="right">
            <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Our Story</span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-[42px] font-extrabold text-stone-900 tracking-tight leading-[0.98] mb-4">
                Commitment to<br/>Conservation & Luxury
            </h2>
            <div class="w-10 h-1 rounded-full bg-[#F68A1E] mb-6"></div>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed mb-5">
                Born out of a deep love for Sri Lanka's pristine wilderness, Yala Green Trails was founded on the belief that experiencing nature shouldn't mean compromising on comfort. We've created a sanctuary where luxury eco-tourism meets passionate wildlife conservation.
            </p>
            <p class="text-stone-600 text-sm sm:text-[15.5px] leading-relaxed mb-8">
                Every aspect of our glamping experience is designed to minimize our environmental footprint while maximizing your connection to the natural world. From solar-powered amenities to supporting local wildlife preservation efforts, your stay with us helps protect Yala for generations to come.
            </p>
            <a href="<?= url('/search') ?>" class="inline-flex items-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-all duration-300">
                <span>Learn More About Us</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <!-- Right: Image -->
        <div data-reveal="left" class="media-wrap is-loading relative rounded-[32px] overflow-hidden aspect-square shadow-[0_18px_50px_rgba(0,0,0,0.10)] group">
            <img alt="Leopard in Yala Tree" class="premium-card-img media-img w-full h-full object-cover" src="https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=1000&q=80" loading="lazy" decoding="async" />
            <div class="absolute inset-0 ring-1 ring-white/10 rounded-[32px] pointer-events-none"></div>
        </div>
    </div>
</section>

<!-- Contact Us Section - Premium -->
<section id="contact" class="py-16 sm:py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-12 sm:mb-16" data-reveal>
        <span class="premium-eyebrow text-xs text-stone-500 mb-3 block">Concierge</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Get in Touch
        </h2>
        <p class="text-stone-500 text-sm sm:text-[15px] mt-3 max-w-2xl mx-auto">Bespoke trip planning — we reply within 2 hours, 8am–8pm daily.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
        <!-- Form -->
        <div data-reveal="left" class="bg-[#FAFAF8] rounded-3xl p-7 sm:p-10 border border-stone-200/80 shadow-sm">
            <form class="flex flex-col gap-5" onsubmit="event.preventDefault(); alert('Thank you for contacting Yala Green Trails! We will get in touch shortly.');">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="firstName">First Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="firstName" placeholder="John" type="text" required/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="lastName">Last Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="lastName" placeholder="Doe" type="text" required/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="email">Email Address</label>
                    <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400" id="email" placeholder="john@example.com" type="email" required/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="message">Message</label>
                    <textarea class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 transition-all placeholder:text-stone-400 resize-none" id="message" placeholder="How can we help you plan your adventure?" rows="4" required></textarea>
                </div>
                <button type="submit" class="w-full bg-stone-900 hover:bg-black text-white font-bold text-sm py-4 rounded-full transition-all duration-300 shadow-md hover:shadow-lg mt-2 hover:scale-[1.01] active:scale-95">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Info Cards & Map -->
        <div data-reveal="right" data-reveal-delay="150" class="flex flex-col gap-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="premium-card bg-[#FAFAF8] rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <span class="w-10 h-10 rounded-xl bg-white border border-stone-200 flex items-center justify-center mb-3 shadow-sm">
                        <span class="material-symbols-outlined text-stone-900 text-xl">location_on</span>
                    </span>
                    <h4 class="font-display text-base font-bold text-stone-900 mb-1.5">Location</h4>
                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                        Yala National Park Road,<br/>
                        Palatupana, Yala,<br/>
                        Sri Lanka
                    </p>
                </div>
                <div class="premium-card bg-[#FAFAF8] rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <span class="w-10 h-10 rounded-xl bg-white border border-stone-200 flex items-center justify-center mb-3 shadow-sm">
                        <span class="material-symbols-outlined text-stone-900 text-xl">contact_support</span>
                    </span>
                    <h4 class="font-display text-base font-bold text-stone-900 mb-1.5">Contact</h4>
                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                        <a href="tel:+94771234567" class="hover:text-[#F68A1E] transition-colors block font-medium">+94 77 123 4567</a>
                        <a href="mailto:hello@yalagreentrails.com" class="hover:text-[#F68A1E] transition-colors block font-medium mt-1">hello@yalagreentrails.com</a>
                    </p>
                </div>
            </div>

            <!-- Map View Container -->
            <div class="media-wrap is-loading rounded-3xl overflow-hidden flex-grow min-h-[260px] relative border border-stone-200/80 shadow-sm group">
                <img alt="Yala Location Map" class="media-img w-full h-full object-cover opacity-80 filter grayscale group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700" src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=800&q=80" loading="lazy" decoding="async" />
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-12 h-12 bg-white text-stone-900 rounded-full flex items-center justify-center shadow-xl border border-stone-200">
                        <span class="material-symbols-outlined text-xl">explore</span>
                    </div>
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
                if (label) label.textContent = l;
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
    }

    // Flatpickr Custom Luxury Datepicker Initialization
    if (typeof flatpickr !== 'undefined') {
        var fpCheckOut = flatpickr("#check_out", {
            dateFormat: "Y-m-d",
            minDate: "<?= date('Y-m-d', strtotime('+1 day')) ?>",
            defaultDate: "<?= date('Y-m-d', strtotime('+2 days')) ?>",
            position: "auto above",
            monthSelectorType: "dropdown",
            disableMobile: true
        });

        var fpCheckIn = flatpickr("#check_in", {
            dateFormat: "Y-m-d",
            minDate: "today",
            defaultDate: "<?= e($today) ?>",
            position: "auto above",
            monthSelectorType: "dropdown",
            disableMobile: true,
            onChange: function(selectedDates, dateStr) {
                if (selectedDates.length > 0) {
                    var nextDay = new Date(selectedDates[0]);
                    nextDay.setDate(nextDay.getDate() + 1);
                    if (fpCheckOut) {
                        fpCheckOut.set("minDate", nextDay);
                        if (fpCheckOut.selectedDates.length === 0 || fpCheckOut.selectedDates[0] <= selectedDates[0]) {
                            var twoDays = new Date(selectedDates[0]);
                            twoDays.setDate(twoDays.getDate() + 2);
                            fpCheckOut.setDate(twoDays, true);
                        }
                    }
                }
            }
        });

        var inBox = document.getElementById('heroCheckInBox');
        var outBox = document.getElementById('heroCheckOutBox');
        if (inBox && fpCheckIn) inBox.addEventListener('click', function(){ fpCheckIn.open(); });
        if (outBox && fpCheckOut) outBox.addEventListener('click', function(){ fpCheckOut.open(); });
    }
})();
</script>

<script>
// Tent Details Modal - standalone robust handler
(function(){
    var modal = document.getElementById('tentModal');
    var backdrop = document.getElementById('tentModalBackdrop');
    var panel = document.getElementById('tentModalPanel');
    var imgEl = document.getElementById('tentModalImage');
    var counterEl = document.getElementById('tentModalCounter');
    var thumbsEl = document.getElementById('tentModalThumbs');
    var dotsEl = document.getElementById('tentModalDots');
    var titleEl = document.getElementById('tentModalTitle');
    var capEl = document.getElementById('tentModalCapacity');
    var priceEl = document.getElementById('tentModalPrice');
    var descEl = document.getElementById('tentModalDesc');
    var amenEl = document.getElementById('tentModalAmenities');
    var prevBtn = document.getElementById('tentModalPrev');
    var nextBtn = document.getElementById('tentModalNext');
    var closeBtn = document.getElementById('tentModalClose');
    var closeBtn2 = document.getElementById('tentModalClose2');

    if (!modal || !panel) { console.warn('tentModal not found'); return; }

    var currentImages = [];
    var currentIndex = 0;
    var startX = 0;

    function renderThumbs(){
        if (!thumbsEl || !dotsEl) return;
        thumbsEl.innerHTML = '';
        dotsEl.innerHTML = '';
        currentImages.forEach(function(src, idx){
            var b = document.createElement('button');
            b.type='button';
            b.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all ' + (idx===currentIndex ? 'border-[#F68A1E] ring-2 ring-[#F68A1E]/30' : 'border-white/20 hover:border-white/50');
            var imgThumb = document.createElement('img');
            imgThumb.src = src;
            imgThumb.alt = '';
            imgThumb.className = 'w-full h-full object-cover';
            imgThumb.onerror = function(){ this.src = '<?= url('/assets/images/Tent/279124493.jpg') ?>'; };
            b.appendChild(imgThumb);
            b.addEventListener('click', function(e){ e.stopPropagation(); goTo(idx); });
            thumbsEl.appendChild(b);
            var dot = document.createElement('button');
            dot.type='button';
            dot.className = 'w-1.5 h-1.5 rounded-full transition-all ' + (idx===currentIndex ? 'bg-[#F68A1E] w-6' : 'bg-white/40 hover:bg-white/70');
            dot.addEventListener('click', function(e){ e.stopPropagation(); goTo(idx); });
            dotsEl.appendChild(dot);
        });
        var single = currentImages.length <= 1;
        if (prevBtn) prevBtn.style.display = single ? 'none' : '';
        if (nextBtn) nextBtn.style.display = single ? 'none' : '';
        if (thumbsEl.parentElement) thumbsEl.parentElement.style.display = single ? 'none' : '';
        if (dotsEl) dotsEl.style.display = single ? 'none' : 'flex';
    }

    function updateImage(){
        if (!currentImages.length || !imgEl) return;
        imgEl.onerror = function(){
            this.src = '<?= url('/assets/images/Tent/279124493.jpg') ?>';
        };
        imgEl.style.opacity = '0';
        setTimeout(function(){
            imgEl.src = currentImages[currentIndex];
            if (titleEl) imgEl.alt = titleEl.textContent;
            imgEl.style.opacity = '1';
        }, 80);
        if (counterEl) counterEl.textContent = (currentIndex+1) + ' / ' + currentImages.length;
        if (thumbsEl) Array.from(thumbsEl.children).forEach(function(el, i){
            el.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all ' + (i===currentIndex ? 'border-[#F68A1E] ring-2 ring-[#F68A1E]/30' : 'border-white/20 hover:border-white/50');
        });
        if (dotsEl) Array.from(dotsEl.children).forEach(function(el,i){
            el.className = 'w-1.5 h-1.5 rounded-full transition-all ' + (i===currentIndex ? 'bg-[#F68A1E] w-6' : 'bg-white/40 hover:bg-white/70');
        });
        var activeThumb = thumbsEl ? thumbsEl.children[currentIndex] : null;
        if (activeThumb) activeThumb.scrollIntoView({behavior:'smooth', block:'nearest', inline:'center'});
    }

    function goTo(idx){
        var n = currentImages.length;
        if (n===0) return;
        currentIndex = (idx % n + n) % n;
        renderThumbs();
        updateImage();
    }
    // Ensure modal is directly attached to body to prevent containing block / transform clipping
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    function next(){ goTo(currentIndex+1); }
    function prev(){ goTo(currentIndex-1); }

    function openModal(data){
        if (!data || !modal || !panel) return;

        currentImages = data.images && data.images.length ? data.images : [];
        currentIndex = 0;
        if (titleEl) titleEl.textContent = data.name || '';
        if (capEl) capEl.innerHTML = '<span class="material-symbols-outlined text-[15px] text-stone-400">group</span> Sleeps ' + (data.capacity||2) + ' Guests &middot; ' + (data.has_ac ? 'AC' : 'Natural Ventilation') + (data.has_private_pool ? ' &middot; Private Plunge Pool' : '');
        if (priceEl) priceEl.textContent = data.price || '';
        if (descEl) descEl.textContent = data.description || '';
        var bookBtn = document.getElementById('tentModalBook');
        if (bookBtn) {
            bookBtn.href = "<?= url('/search') ?>?guests=" + encodeURIComponent(data.capacity || 2);
        }
        if (amenEl){
            var am = [];
            if (data.has_ac) am.push('<span class="inline-flex items-center gap-1.5 bg-sky-50 border border-sky-200 text-sky-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">ac_unit</span> Air Conditioning</span>');
            else am.push('<span class="inline-flex items-center gap-1.5 bg-stone-50 border border-stone-200 text-stone-600 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">air</span> Natural Ventilation</span>');
            if (data.has_private_bath) am.push('<span class="inline-flex items-center gap-1.5 bg-orange-50 border border-orange-200 text-orange-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">bathtub</span> Private En-suite Bath</span>');
            if (data.has_private_pool) am.push('<span class="inline-flex items-center gap-1.5 bg-cyan-50 border border-cyan-200 text-cyan-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">pool</span> Private Plunge Pool</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-stone-900 text-white text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">king_bed</span> ' + (data.capacity||2) + ' Guests</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-white border border-stone-200 text-stone-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">deck</span> Hardwood Deck</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-white border border-stone-200 text-stone-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">balcony</span> Private Veranda</span>');
            amenEl.innerHTML = am.join('');
        }
        renderThumbs();
        updateImage();
        
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        
        requestAnimationFrame(function(){
            if (backdrop) backdrop.classList.remove('opacity-0');
            if (panel) panel.classList.remove('opacity-0','scale-[0.96]','translate-y-2');
        });
        modal.setAttribute('aria-hidden','false');
    }
    window.openTentModal = openModal;

    function closeModal(){
        if (backdrop) backdrop.classList.add('opacity-0');
        if (panel) panel.classList.add('opacity-0','scale-[0.96]','translate-y-2');
        setTimeout(function(){
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden','true');
            }
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        }, 250);
    }
    window.closeTentModal = closeModal;

    // Delegated click - works even if cards added later
    document.addEventListener('click', function(e){
        var card = e.target.closest('.tent-card');
        if (!card) return;
        if (e.target.closest('a')) return; // Book link
        var raw = card.getAttribute('data-tent');
        if (!raw) return;
        e.preventDefault();
        try {
            var data = JSON.parse(raw);
            openModal(data);
        } catch(err){ console.error('tent parse error', err); }
    });
    // Explicit Details button fallback
    document.addEventListener('click', function(e){
        var btn = e.target.closest('.tent-details-btn');
        if (!btn) return;
        var card = btn.closest('.tent-card');
        if (!card) return;
        if (e.target.closest('a')) return;
        e.preventDefault(); e.stopPropagation();
        try { openModal(JSON.parse(card.getAttribute('data-tent')||'{}')); } catch(err){}
    });

    if (prevBtn) prevBtn.addEventListener('click', function(e){ e.stopPropagation(); prev(); });
    if (nextBtn) nextBtn.addEventListener('click', function(e){ e.stopPropagation(); next(); });
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (closeBtn2) closeBtn2.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', function(e){
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowRight') next();
        if (e.key === 'ArrowLeft') prev();
    });
    if (imgEl){
        imgEl.addEventListener('click', function(e){ e.stopPropagation(); next(); });
        imgEl.addEventListener('touchstart', function(e){ startX = e.touches[0].clientX; }, {passive:true});
        imgEl.addEventListener('touchend', function(e){
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) { if (dx < 0) next(); else prev(); }
        }, {passive:true});
    }
})();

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

<?php include __DIR__ . '/layouts/footer.php'; ?>
