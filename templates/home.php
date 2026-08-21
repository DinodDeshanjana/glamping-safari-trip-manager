<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- Hero Section -->
<section id="home" class="w-full max-w-[1600px] mx-auto px-3 sm:px-5 md:px-8 pt-2 sm:pt-3 pb-6 sm:pb-8">
    <div class="relative w-full rounded-[28px] sm:rounded-[36px] md:rounded-[42px] overflow-hidden h-[calc(100vh-135px)] min-h-[480px] max-h-[660px] flex flex-col items-center justify-between p-4 sm:p-6 md:p-8 pt-5 sm:pt-7 md:pt-8 pb-4 sm:pb-5 bg-stone-900 shadow-[0_20px_50px_rgba(0,0,0,0.12)]">
        
        <!-- Background Image -->
        <img id="heroBgImg" alt="Glamping & Safari Sanctuary" class="hero-bg-img absolute inset-0 w-full h-full object-cover object-center z-0 filter brightness-[1.02] contrast-[1.02]" src="<?= url('/assets/images/Background.jpg') ?>"/>
        
        <!-- Soft Atmospheric Overlay -->
        <div class="absolute inset-0 bg-black/20 z-[1]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 z-[1]"></div>

        <!-- Center Hero Typography & Badges -->
        <div class="relative z-10 text-center px-4 my-auto pt-1 pb-1">
            <h1 data-reveal class="font-display text-3xl sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold text-white text-center leading-[1.08] tracking-tight text-glow mb-2.5">
                Experience Yala's<br/>
                Wild Luxury <span class="text-[#F6DE95]">Glamping</span>
            </h1>
            <p data-reveal data-reveal-delay="100" class="text-white/90 text-xs sm:text-sm md:text-base font-medium max-w-lg mx-auto text-center leading-relaxed text-glow mb-3.5">
                Immerse yourself in Sri Lanka's premier wildlife haven. Luxury canvas suites, guided leopard safaris, and starlit wilderness dining.
            </p>
            
            <!-- Floating Feature Pills -->
            <div data-reveal data-reveal-delay="180" class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <div class="bg-black/40 backdrop-blur-md border border-white/20 text-white px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-medium shadow-sm flex items-center gap-2 hover:bg-black/50 transition-colors cursor-default">
                    <span class="text-[#F6DE95] text-[10px]">◆</span> Guided 4x4 Leopard Safari
                </div>
                <div class="bg-black/40 backdrop-blur-md border border-white/25 text-white px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-medium shadow-sm flex items-center gap-2 hover:bg-black/50 transition-colors cursor-default">
                    <span class="text-[#F6DE95] text-[10px]">◆</span> Luxury Eco-Glamping Suites
                </div>
            </div>
        </div>

        <!-- Bottom Floating Search Bar -->
        <div id="availability" data-reveal data-reveal-delay="250" class="relative z-20 w-full max-w-3xl mx-auto mb-1.5 sm:mb-2">
            <form method="post" action="<?= url('/search') ?>" class="bg-white/95 backdrop-blur-2xl rounded-3xl sm:rounded-full p-2 sm:p-2.5 shadow-[0_20px_50px_rgba(0,0,0,0.22)] border border-stone-200/80 flex flex-col md:flex-row items-center gap-2 md:gap-0 md:divide-x divide-stone-200/80">
                <?= csrf_field() ?>
                
                <!-- Check-in -->
                <div class="flex-1 px-4 py-1.5 flex items-center gap-3 w-full">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0">calendar_today</span>
                    <div class="w-full min-w-0">
                        <label for="check_in" class="block text-[11px] font-bold text-stone-500 mb-0.5">Check-in</label>
                        <input type="date" id="check_in" name="check_in" required min="<?= e($today) ?>" value="<?= e($today) ?>" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer">
                    </div>
                </div>

                <!-- Check-out -->
                <div class="flex-1 px-4 py-1.5 flex items-center gap-3 w-full">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0">calendar_month</span>
                    <div class="w-full min-w-0">
                        <label for="check_out" class="block text-[11px] font-bold text-stone-500 mb-0.5">Check-out</label>
                        <input type="date" id="check_out" name="check_out" required min="<?= e($today) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer">
                    </div>
                </div>

                <!-- Guests -->
                <div class="flex-1 px-4 py-1.5 flex items-center gap-3 w-full">
                    <span class="material-symbols-outlined text-stone-500 text-xl flex-shrink-0">group</span>
                    <div class="w-full min-w-0">
                        <label for="guests" class="block text-[11px] font-bold text-stone-500 mb-0.5">Guests</label>
                        <select id="guests" name="guests" class="bg-transparent text-stone-900 font-bold text-xs sm:text-sm block w-full outline-none border-none p-0 focus:ring-0 cursor-pointer">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <option value="<?= $g ?>" <?= $g === 4 ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <!-- Button -->
                <div class="p-1 w-full md:w-auto">
                    <button type="submit" class="w-full md:w-auto bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-2xl sm:rounded-full transition-all duration-300 shadow-md shadow-orange-500/25 hover:shadow-lg hover:scale-105 active:scale-95 whitespace-nowrap">
                        Book Your Stay &rarr;
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>

<!-- Philosophy Section -->
<section id="philosophy" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <!-- Left: Image with text overlay -->
        <div data-reveal="left" class="relative rounded-[32px] overflow-hidden aspect-[4/5] shadow-[0_15px_35px_rgba(0,0,0,0.08)] bg-stone-900">
            <img alt="Glamping Interior" class="w-full h-full object-cover" src="<?= url('/assets/images/Background.jpg') ?>"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <p class="font-display text-2xl md:text-3xl font-bold text-white text-glow">
                    Uncompromised Comfort
                </p>
            </div>
        </div>

        <!-- Right: Text & Stats -->
        <div data-reveal="right" data-reveal-delay="150">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Our Philosophy</span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight mb-6">
                Where Luxury Meets the Wild
            </h2>
            <p class="text-stone-600 text-sm sm:text-base leading-relaxed mb-10">
                Immerse yourself in the untamed beauty of Yala without sacrificing the comforts of modern luxury. Our hand-crafted experiences blend sustainable practices with premium hospitality, ensuring your journey into the wild is as elegant as it is thrilling.
            </p>

            <div class="grid grid-cols-3 gap-4 sm:gap-6">
                <div data-reveal="zoom" data-reveal-delay="200" class="bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm hover:shadow-md transition-shadow">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1">20+</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Luxury Tents</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="300" class="bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm hover:shadow-md transition-shadow">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1">12</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Custom Jeeps</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="400" class="bg-[#F7F7F5] rounded-2xl p-5 sm:p-6 text-center border border-stone-200/60 shadow-sm hover:shadow-md transition-shadow">
                    <span class="block font-display text-2xl sm:text-3xl md:text-4xl font-extrabold text-stone-900 mb-1">10</span>
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-stone-500">Expert Guides</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section id="packages" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-16" data-reveal>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Our Packages</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Choose Your Adventure
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div data-reveal class="bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group">
            <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                <img alt="Yala Sunrise Safari" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=800&q=80"/>
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm">
                    Half Day
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-6">Yala Sunrise Safari</h3>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$150 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="text-xs font-bold text-stone-900 flex items-center gap-1 hover:text-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div data-reveal data-reveal-delay="100" class="bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group">
            <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                <img alt="Wild Explorer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=800&q=80"/>
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm">
                    Full Day
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-6">Wild Explorer</h3>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$280 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="text-xs font-bold text-stone-900 flex items-center gap-1 hover:text-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div data-reveal data-reveal-delay="200" class="bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group">
            <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                <img alt="Luxury Safari Escape" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80"/>
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm">
                    2 Nights
                </div>
            </div>
            <div class="p-6 sm:p-7 flex flex-col flex-grow">
                <h3 class="font-display text-xl font-bold text-stone-900 mb-6">Luxury Safari Escape</h3>
                <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                        <span class="font-display text-lg font-bold text-stone-900">$850 <span class="text-xs text-stone-500 font-normal">/ person</span></span>
                    </div>
                    <a href="<?= url('/search') ?>" class="text-xs font-bold text-stone-900 flex items-center gap-1 hover:text-[#F68A1E] transition-colors">
                        View Package <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Glamping Suites Section -->
<section id="glamping" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-16" data-reveal>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Luxury Suites</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Our Glamping Tents
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php
        $tentCards = [
            ['Pine Log Luxury Tent', '2 Guests', '$220', url('/assets/images/Tent/279124493.jpg'), ['AC', 'Private Bath', 'Plunge Pool']],
            ['Royal Safari Pavilion', '4 Guests', '$350', url('/assets/images/Tent/320214946.jpg'), ['AC', 'Private Bath', 'Savannah View']],
            ['Wilderness Family Lodge', '6 Guests', '$480', url('/assets/images/Tent/320214986.jpg'), ['AC', '2 Bathrooms', 'Private Deck']],
        ];
        if (!empty($tentTypes)) {
            foreach ($tentTypes as $i => $type) {
                $img = tent_type_image((int) $type['id']) ?? $tentCards[$i % 3][3];
                ?>
                <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group">
                    <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                        <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $img ?>"/>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm">
                            Sleeps <?= (int)$type['capacity'] ?>
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($type['name']) ?></h3>
                        <p class="text-stone-600 text-xs sm:text-sm line-clamp-2 mb-4 leading-relaxed"><?= e($type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.') ?></p>
                        <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                            <div>
                                <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Per Night</span>
                                <span class="font-display text-lg font-bold text-stone-900"><?= lkr($type['base_price_per_night']) ?></span>
                            </div>
                            <a href="<?= url('/search') ?>" class="text-xs font-bold text-stone-900 flex items-center gap-1 hover:text-[#F68A1E] transition-colors">
                                Book Suite <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            foreach ($tentCards as $i => [$name, $cap, $price, $img, $amenities]) {
                ?>
                <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="bg-[#F7F7F6] rounded-[28px] overflow-hidden border border-stone-200/70 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group">
                    <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                        <img alt="<?= e($name) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $img ?>"/>
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md text-stone-900 font-semibold px-3.5 py-1 rounded-full text-xs shadow-sm">
                            <?= e($cap) ?>
                        </div>
                    </div>
                    <div class="p-6 sm:p-7 flex flex-col flex-grow">
                        <h3 class="font-display text-xl font-bold text-stone-900 mb-2"><?= e($name) ?></h3>
                        <p class="text-stone-600 text-xs sm:text-sm line-clamp-2 mb-4 leading-relaxed">Spacious canvas pavilion featuring luxury bedding, private en-suite bathroom, and panoramic savanna views.</p>
                        <div class="flex items-center justify-between pt-4 border-t border-stone-200/80 mt-auto">
                            <div>
                                <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">Starting From</span>
                                <span class="font-display text-lg font-bold text-stone-900"><?= e($price) ?> <span class="text-xs text-stone-500 font-normal">/ night</span></span>
                            </div>
                            <a href="<?= url('/search') ?>" class="text-xs font-bold text-stone-900 flex items-center gap-1 hover:text-[#F68A1E] transition-colors">
                                Book Suite <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>
</section>

<!-- Safari Expeditions Section -->
<section id="safari" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-16" data-reveal>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Expeditions</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Wildlife Safaris
        </h2>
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
            <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="bg-[#F7F7F5] rounded-3xl p-8 border border-stone-200/70 shadow-sm hover:shadow-md transition-all">
                <span class="material-symbols-outlined text-stone-900 text-4xl mb-4 block"><?= $icon ?></span>
                <h3 class="font-display text-lg font-bold text-stone-900 mb-2"><?= e($title) ?></h3>
                <p class="text-stone-600 text-xs sm:text-sm leading-relaxed"><?= e($desc) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Story Section -->
<section id="about" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <!-- Left: Text -->
        <div data-reveal="right">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Our Story</span>
            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight mb-6">
                Commitment to Conservation &amp; Luxury
            </h2>
            <p class="text-stone-600 text-sm sm:text-base leading-relaxed mb-6">
                Born out of a deep love for Sri Lanka's pristine wilderness, Yala Green Trails was founded on the belief that experiencing nature shouldn't mean compromising on comfort. We've created a sanctuary where luxury eco-tourism meets passionate wildlife conservation.
            </p>
            <p class="text-stone-600 text-sm sm:text-base leading-relaxed mb-8">
                Every aspect of our glamping experience is designed to minimize our environmental footprint while maximizing your connection to the natural world. From solar-powered amenities to supporting local wildlife preservation efforts, your stay with us helps protect Yala for generations to come.
            </p>
            <a href="<?= url('/search') ?>" class="inline-flex items-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-8 py-3.5 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg hover:scale-105 active:scale-95 transition-all duration-300">
                <span>Learn More About Us</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <!-- Right: Image -->
        <div data-reveal="left" class="relative rounded-[32px] overflow-hidden aspect-square shadow-[0_15px_35px_rgba(0,0,0,0.08)] bg-stone-900">
            <img alt="Leopard in Yala Tree" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=1000&q=80"/>
        </div>
    </div>
</section>

<!-- Contact Us Section -->
<section id="contact" class="py-20 md:py-28 px-4 sm:px-6 md:px-8 max-w-7xl mx-auto border-t border-stone-200/60">
    <div class="text-center mb-16" data-reveal>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-stone-500 mb-3 block">Contact Us</span>
        <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold text-stone-900 tracking-tight">
            Get in Touch
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
        <!-- Form -->
        <div data-reveal="left" class="bg-[#FAFAF8] rounded-3xl p-8 sm:p-10 border border-stone-200/80 shadow-sm">
            <form class="flex flex-col gap-5" onsubmit="event.preventDefault(); alert('Thank you for contacting Yala Green Trails! We will get in touch shortly.');">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="firstName">First Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all placeholder:text-stone-400" id="firstName" placeholder="John" type="text" required/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1.5" for="lastName">Last Name</label>
                        <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all placeholder:text-stone-400" id="lastName" placeholder="Doe" type="text" required/>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="email">Email Address</label>
                    <input class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all placeholder:text-stone-400" id="email" placeholder="john@example.com" type="email" required/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1.5" for="message">Message</label>
                    <textarea class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-stone-900 text-sm focus:outline-none focus:border-stone-900 focus:ring-1 focus:ring-stone-900 transition-all placeholder:text-stone-400 resize-none" id="message" placeholder="How can we help you plan your adventure?" rows="4" required></textarea>
                </div>
                <button type="submit" class="w-full bg-black hover:bg-stone-800 text-white font-bold text-sm py-4 rounded-full transition-all duration-300 shadow-md hover:shadow-lg mt-2">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Info Cards & Map -->
        <div data-reveal="right" data-reveal-delay="150" class="flex flex-col gap-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-[#FAFAF8] rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <span class="material-symbols-outlined text-stone-900 text-2xl mb-3 block">location_on</span>
                    <h4 class="font-display text-base font-bold text-stone-900 mb-1.5">Location</h4>
                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                        Yala National Park Road,<br/>
                        Palatupana, Yala,<br/>
                        Sri Lanka
                    </p>
                </div>
                <div class="bg-[#FAFAF8] rounded-2xl p-6 border border-stone-200/80 shadow-sm">
                    <span class="material-symbols-outlined text-stone-900 text-2xl mb-3 block">contact_support</span>
                    <h4 class="font-display text-base font-bold text-stone-900 mb-1.5">Contact</h4>
                    <p class="text-stone-600 text-xs sm:text-sm leading-relaxed">
                        <a href="tel:+94771234567" class="hover:text-stone-950 transition-colors block font-medium">+94 77 123 4567</a>
                        <a href="mailto:hello@yalagreentrails.com" class="hover:text-stone-950 transition-colors block font-medium mt-1">hello@yalagreentrails.com</a>
                    </p>
                </div>
            </div>

            <!-- Map View Container -->
            <div class="rounded-3xl overflow-hidden flex-grow min-h-[220px] relative border border-stone-200/80 shadow-sm group bg-stone-900">
                <img alt="Yala Location Map" class="w-full h-full object-cover opacity-80 filter grayscale group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700" src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=800&q=80"/>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-12 h-12 bg-black text-white rounded-full flex items-center justify-center shadow-xl border-2 border-white">
                        <span class="material-symbols-outlined text-xl">explore</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>