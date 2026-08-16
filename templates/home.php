<?php include __DIR__ . '/layouts/header.php'; ?>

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
?>

<!-- Hero Section -->
<section id="home" class="relative h-[90vh] min-h-[620px] flex items-center justify-center overflow-hidden p-4 md:p-8">
    <div class="absolute inset-4 md:inset-8 z-0 rounded-[40px] overflow-hidden">
        <img id="heroBgImg" alt="Safari Landscape" class="hero-bg-img w-full h-full object-cover object-center" src="<?= url('/assets/images/Background.jpg') ?>"/>
        <!-- Soft cinematic scrim for contrast while preserving natural photograph details -->
        <div class="absolute inset-0 bg-black/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>
    </div>
    
    <div class="relative z-10 text-center px-container-padding-mobile md:px-container-padding max-w-7xl mx-auto mt-[-80px]">
        <h1 data-reveal class="font-display-lg text-display-lg-mobile md:text-5xl lg:text-6xl text-white mb-5 leading-tight font-bold tracking-tight text-glow">Find Your<br/>Perfect Escape</h1>
        <p data-reveal data-reveal-delay="120" class="font-body-lg text-body-lg text-white/90 max-w-xl mx-auto mb-8 font-normal leading-relaxed text-glow">Discover handpicked luxury glamping in breathtaking locations. Unplug, unwind, and reconnect with nature.</p>
        <div data-reveal data-reveal-delay="240" class="flex flex-col sm:flex-row items-center justify-center gap-3.5 mb-10">
            <a class="glass-panel text-white font-medium font-label-md text-label-md px-5 py-2.5 rounded-full border border-white/25 bg-black/30 backdrop-blur-md hover:bg-white/20 transition-all duration-300 flex items-center gap-2 shadow-sm" href="#glamping">
                <span class="material-symbols-outlined text-[18px] text-terracotta-300">wifi</span> Wi-Fi 100 Mbps
            </a>
            <a class="glass-panel text-white font-medium font-label-md text-label-md px-5 py-2.5 rounded-full border border-white/25 bg-black/30 backdrop-blur-md hover:bg-white/20 transition-all duration-300 flex items-center gap-2 shadow-sm" href="#glamping">
                <span class="material-symbols-outlined text-[18px] text-terracotta-300">pets</span> Pet Friendly
            </a>
        </div>
    </div>

    <!-- Booking Widget Overlay -->
    <div data-reveal data-reveal-delay="360" class="absolute bottom-12 md:bottom-20 left-1/2 w-[calc(100%-48px)] md:w-auto max-w-5xl z-20">
        <div id="availability" class="-translate-x-1/2">
        <form method="post" action="<?= url('/search') ?>" class="bg-white/95 backdrop-blur-2xl rounded-3xl p-3 md:p-4 shadow-[0_20px_50px_rgba(0,0,0,0.18)] flex flex-col md:flex-row items-center gap-3 md:gap-4 max-w-5xl mx-auto border border-stone-200/80">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4 w-full md:divide-x divide-stone-200/80">
                <div class="px-3 py-1.5 flex items-center gap-3">
                    <span class="material-symbols-outlined text-terracotta-500 text-2xl">calendar_today</span>
                    <div class="w-full min-w-0">
                        <label for="check_in" class="block font-label-md text-[11px] uppercase tracking-wider text-stone-500 font-semibold mb-0.5">Check-in</label>
                        <input type="date" id="check_in" name="check_in" required min="<?= e($today) ?>" value="<?= e($today) ?>" class="bg-transparent font-body-md text-stone-900 font-semibold block w-full outline-none border-none p-0 focus:ring-0 text-sm cursor-pointer">
                    </div>
                </div>
                <div class="px-3 py-1.5 flex items-center gap-3 sm:pl-4">
                    <span class="material-symbols-outlined text-terracotta-500 text-2xl">event_busy</span>
                    <div class="w-full min-w-0">
                        <label for="check_out" class="block font-label-md text-[11px] uppercase tracking-wider text-stone-500 font-semibold mb-0.5">Check-out</label>
                        <input type="date" id="check_out" name="check_out" required min="<?= e($today) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" class="bg-transparent font-body-md text-stone-900 font-semibold block w-full outline-none border-none p-0 focus:ring-0 text-sm cursor-pointer">
                    </div>
                </div>
                <div class="px-3 py-1.5 flex items-center gap-3 sm:pl-4">
                    <span class="material-symbols-outlined text-terracotta-500 text-2xl">group</span>
                    <div class="w-full min-w-0">
                        <label for="guests" class="block font-label-md text-[11px] uppercase tracking-wider text-stone-500 font-semibold mb-0.5">Guests</label>
                        <select id="guests" name="guests" class="bg-transparent font-body-md text-stone-900 font-semibold block w-full outline-none border-none p-0 focus:ring-0 text-sm cursor-pointer pr-4">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <option value="<?= $g ?>" <?= $g === 4 ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="bg-terracotta-500 hover:bg-terracotta-600 text-white font-button text-button px-8 py-3.5 rounded-2xl md:rounded-full font-semibold transition-all duration-300 w-full md:w-auto whitespace-nowrap h-full shadow-md shadow-terracotta-500/25 hover:shadow-lg hover:shadow-terracotta-500/35 hover:-translate-y-0.5 active:translate-y-0">Book Your Stay</button>
        </form>
        </div>
    </div>
</section>

<!-- Introduction Section -->
<section id="philosophy" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div data-reveal="left" class="relative rounded-[32px] overflow-hidden aspect-[4/5] shadow-[0_20px_40px_rgba(24,21,20,0.08)]">
            <img alt="Luxury Glamping Interior" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1000&q=80"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <p class="font-headline-lg text-headline-lg text-white font-semibold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-terracotta-400"></span>
                    Uncompromised Comfort
                </p>
            </div>
        </div>
        <div data-reveal="right" data-reveal-delay="150" class="">
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Our Philosophy</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold mb-6">Where Luxury Meets the Wild</h2>
            <p class="font-body-lg text-body-lg text-stone-600 mb-8 leading-relaxed">
                Immerse yourself in the untamed beauty of Yala without sacrificing the comforts of modern luxury. Our hand-crafted experiences blend sustainable practices with premium hospitality, ensuring your journey into the wild is as elegant as it is thrilling.
            </p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div data-reveal="zoom" data-reveal-delay="200" class="bg-white rounded-3xl p-6 border border-stone-200/70 shadow-sm hover:shadow-md hover:border-terracotta-300 transition-all duration-300">
                    <span class="block font-headline-md text-headline-md text-terracotta-500 font-bold mb-2">20+</span>
                    <span class="font-label-md text-label-md text-stone-500 uppercase tracking-wider font-semibold">Luxury Tents</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="300" class="bg-white rounded-3xl p-6 border border-stone-200/70 shadow-sm hover:shadow-md hover:border-terracotta-300 transition-all duration-300">
                    <span class="block font-headline-md text-headline-md text-terracotta-500 font-bold mb-2">12</span>
                    <span class="font-label-md text-label-md text-stone-500 uppercase tracking-wider font-semibold">Custom Jeeps</span>
                </div>
                <div data-reveal="zoom" data-reveal-delay="400" class="bg-white rounded-3xl p-6 border border-stone-200/70 shadow-sm hover:shadow-md hover:border-terracotta-300 transition-all duration-300">
                    <span class="block font-headline-md text-headline-md text-terracotta-500 font-bold mb-2">10</span>
                    <span class="font-label-md text-label-md text-stone-500 uppercase tracking-wider font-semibold">Expert Guides</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Glamping Tents Section -->
<section id="glamping" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-reveal>
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Luxury Suites</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold">Our Luxury Tents</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (!empty($tentTypes)): ?>
                <?php foreach ($tentTypes as $i => $type): ?>
                    <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="bg-white rounded-[32px] overflow-hidden group shadow-sm hover:shadow-xl hover:shadow-stone-900/10 transition-all duration-500 border border-stone-200/70 hover:border-terracotta-400/50 flex flex-col justify-between">
                        <div class="aspect-[4/3] overflow-hidden relative bg-stone-900">
                            <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $tentImages[$i % count($tentImages)] ?>"/>
                            <div class="absolute top-4 right-4 bg-stone-900/80 text-white backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold border border-white/10">Sleeps <?= (int)$type['capacity'] ?></div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="font-headline-md text-headline-md text-stone-900 font-bold mb-3"><?= e($type['name']) ?></h3>
                            <p class="font-body-md text-stone-600 mb-6 line-clamp-3 flex-grow leading-relaxed"><?= e($type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.') ?></p>
                            
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php if (!empty($type['has_ac'])): ?><span class="bg-stone-100 text-stone-700 border border-stone-200/70 font-label-md text-xs px-3 py-1 rounded-full font-medium">AC</span><?php endif; ?>
                                <?php if (!empty($type['has_private_bath'])): ?><span class="bg-stone-100 text-stone-700 border border-stone-200/70 font-label-md text-xs px-3 py-1 rounded-full font-medium">Private Bath</span><?php endif; ?>
                                <?php if (!empty($type['has_private_pool'])): ?><span class="bg-stone-100 text-stone-700 border border-stone-200/70 font-label-md text-xs px-3 py-1 rounded-full font-medium">Private Pool</span><?php endif; ?>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-stone-200/70 mt-auto">
                                <div>
                                    <span class="block font-label-md text-xs text-stone-500 uppercase tracking-wider mb-1 font-semibold">Per Night</span>
                                    <span class="font-headline-md text-xl text-terracotta-600 font-bold"><?= lkr($type['base_price_per_night']) ?></span>
                                </div>
                                <a class="font-button text-button text-stone-900 group-hover:text-terracotta-600 flex items-center gap-2 transition-colors font-semibold" href="<?= url('/search') ?>">
                                    Book Suite <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback Luxury Tent Cards -->
                <div data-reveal class="bg-white rounded-[32px] overflow-hidden group shadow-sm hover:shadow-xl hover:shadow-stone-900/10 transition-all duration-500 border border-stone-200/70 hover:border-terracotta-400/50">
                    <div class="aspect-[4/3] overflow-hidden relative">
                        <img alt="Royal Safari Tent" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $tentImages[0] ?>"/>
                        <div class="absolute top-4 right-4 bg-stone-900/80 text-white backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold border border-white/10">2 Guests</div>
                    </div>
                    <div class="p-8 flex flex-col">
                        <h3 class="font-headline-md text-headline-md text-stone-900 font-bold mb-3">Royal Safari Suite</h3>
                        <p class="font-body-md text-stone-600 mb-6 line-clamp-3">Spacious canvas pavilion featuring a king bed, private plunge pool, and panoramic view of Yala savannah.</p>
                        <div class="flex items-center justify-between pt-4 border-t border-stone-200/70">
                            <div>
                                <span class="block font-label-md text-xs text-stone-500 uppercase tracking-wider mb-1 font-semibold">Starting From</span>
                                <span class="font-headline-md text-xl text-terracotta-600 font-bold">$220 <span class="font-body-md text-sm text-stone-500 font-normal">/night</span></span>
                            </div>
                            <a class="font-button text-button text-stone-900 group-hover:text-terracotta-600 flex items-center gap-2 transition-colors font-semibold" href="<?= url('/search') ?>">
                                Book Suite <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section id="packages" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-reveal>
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Our Packages</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold">Choose Your Adventure</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div data-reveal class="bg-white rounded-[32px] overflow-hidden group shadow-sm hover:shadow-xl hover:shadow-stone-900/10 transition-all duration-500 border border-stone-200/70 hover:border-terracotta-400/50 flex flex-col justify-between">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Yala Sunrise Safari" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $tentImages[1] ?>"/>
                    <div class="absolute top-4 right-4 bg-stone-900/80 text-white backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold border border-white/10">Half Day</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-stone-900 font-bold mb-3">Yala Sunrise Safari</h3>
                    <p class="font-body-md text-stone-600 mb-8 line-clamp-3 flex-grow leading-relaxed">Experience the magic of Yala at dawn. Witness the park come alive as the sun rises over the horizon, maximizing your chances of spotting the elusive leopard.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-stone-200/70 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-stone-500 uppercase tracking-wider mb-1 font-semibold">Starting From</span>
                            <span class="font-headline-md text-xl text-terracotta-600 font-bold">$150 <span class="font-body-md text-sm text-stone-500 font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-stone-900 group-hover:text-terracotta-600 flex items-center gap-2 transition-colors font-semibold" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-[32px] overflow-hidden group shadow-sm hover:shadow-xl hover:shadow-stone-900/10 transition-all duration-500 border border-stone-200/70 hover:border-terracotta-400/50 flex flex-col justify-between">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Wild Explorer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $tentImages[2] ?>"/>
                    <div class="absolute top-4 right-4 bg-stone-900/80 text-white backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold border border-white/10">Full Day</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-stone-900 font-bold mb-3">Wild Explorer</h3>
                    <p class="font-body-md text-stone-600 mb-8 line-clamp-3 flex-grow leading-relaxed">A comprehensive full-day immersion into Yala's diverse ecosystems. Includes a luxury picnic lunch deep within the park and guided photography sessions.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-stone-200/70 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-stone-500 uppercase tracking-wider mb-1 font-semibold">Starting From</span>
                            <span class="font-headline-md text-xl text-terracotta-600 font-bold">$280 <span class="font-body-md text-sm text-stone-500 font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-stone-900 group-hover:text-terracotta-600 flex items-center gap-2 transition-colors font-semibold" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div data-reveal data-reveal-delay="200" class="bg-white rounded-[32px] overflow-hidden group shadow-sm hover:shadow-xl hover:shadow-stone-900/10 transition-all duration-500 border border-stone-200/70 hover:border-terracotta-400/50 flex flex-col justify-between">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Luxury Safari Escape" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= $tentImages[3] ?>"/>
                    <div class="absolute top-4 right-4 bg-stone-900/80 text-white backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold border border-white/10">2 Nights</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-stone-900 font-bold mb-3">Luxury Safari Escape</h3>
                    <p class="font-body-md text-stone-600 mb-8 line-clamp-3 flex-grow leading-relaxed">The ultimate wilderness retreat. Combine multiple safari drives with unforgettable nights in our premium glamping suites under the starry skies.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-stone-200/70 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-stone-500 uppercase tracking-wider mb-1 font-semibold">Starting From</span>
                            <span class="font-headline-md text-xl text-terracotta-600 font-bold">$850 <span class="font-body-md text-sm text-stone-500 font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-stone-900 group-hover:text-terracotta-600 flex items-center gap-2 transition-colors font-semibold" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Safari Section -->
<section id="safari" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-reveal>
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Expeditions</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold">Wildlife Safaris</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $safariFeatures = [
                ['explore', 'Leopard Tracking', 'Expert naturalist guides with decades of Yala tracking experience.'],
                ['photo_camera', 'Wildlife Photography', 'Customized open-top 4x4 jeeps optimized for unobstructed views.'],
                ['flatware', 'Bush Dining', 'Gourmet outdoor breakfasts and sunset champagne in private park spots.'],
                ['nature_people', 'Conservation First', 'Eco-friendly safaris adhering strictly to park wildlife guidelines.'],
            ];
            foreach ($safariFeatures as $i => [$icon, $title, $desc]): ?>
                <div data-reveal data-reveal-delay="<?= $i * 100 ?>" class="bg-white rounded-3xl p-8 border border-stone-200/70 hover:shadow-lg hover:border-terracotta-300 transition-all duration-300">
                    <span class="material-symbols-outlined text-terracotta-500 text-4xl mb-4 block"><?= $icon ?></span>
                    <h3 class="font-headline-md text-xl text-stone-900 font-bold mb-3"><?= e($title) ?></h3>
                    <p class="font-body-md text-stone-600 leading-relaxed"><?= e($desc) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div data-reveal="right" class="order-2 lg:order-1">
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Our Story</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold mb-6">Commitment to Conservation &amp; Luxury</h2>
            <p class="font-body-lg text-body-lg text-stone-600 mb-6 leading-relaxed">
                Born out of a deep love for Sri Lanka's pristine wilderness, Yala Safari Camp was founded on the belief that experiencing nature shouldn't mean compromising on comfort. We've created a sanctuary where luxury eco-tourism meets passionate wildlife conservation.
            </p>
            <p class="font-body-lg text-body-lg text-stone-600 mb-10 leading-relaxed">
                Every aspect of our glamping experience is designed to minimize our environmental footprint while maximizing your connection to the natural world. From solar-powered amenities to supporting local wildlife preservation efforts, your stay with us helps protect Yala for generations to come.
            </p>
            <a class="inline-flex items-center gap-2 font-button text-button text-white font-semibold bg-terracotta-500 hover:bg-terracotta-600 px-8 py-3.5 rounded-full shadow-md shadow-terracotta-500/25 hover:shadow-lg hover:shadow-terracotta-500/35 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0" href="<?= url('/search') ?>">
                Learn More About Us <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </a>
        </div>
        <div data-reveal="left" class="order-1 lg:order-2 relative rounded-[32px] overflow-hidden aspect-square shadow-[0_20px_40px_rgba(24,21,20,0.08)]">
            <img alt="Leopard in Yala" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=1000&q=80"/>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-reveal>
            <span class="font-label-md text-label-md text-terracotta-600 font-bold tracking-widest uppercase mb-4 block">Contact Us</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-stone-900 font-bold">Get in Touch</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Contact Form -->
            <div data-reveal="left" class="bg-white rounded-[32px] p-8 md:p-12 shadow-sm border border-stone-200/70">
                <form class="flex flex-col gap-6" onsubmit="event.preventDefault(); alert('Thank you for reaching out! We will contact you shortly.');">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-label-md text-stone-700 font-medium mb-2" for="firstName">First Name</label>
                            <input class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 focus:outline-none focus:border-terracotta-500 focus:bg-white focus:ring-2 focus:ring-terracotta-500/20 transition-all text-body-md" id="firstName" placeholder="John" type="text" required/>
                        </div>
                        <div>
                            <label class="block font-label-md text-stone-700 font-medium mb-2" for="lastName">Last Name</label>
                            <input class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 focus:outline-none focus:border-terracotta-500 focus:bg-white focus:ring-2 focus:ring-terracotta-500/20 transition-all text-body-md" id="lastName" placeholder="Doe" type="text" required/>
                        </div>
                    </div>
                    <div>
                        <label class="block font-label-md text-stone-700 font-medium mb-2" for="email">Email Address</label>
                        <input class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 focus:outline-none focus:border-terracotta-500 focus:bg-white focus:ring-2 focus:ring-terracotta-500/20 transition-all text-body-md" id="email" placeholder="john@example.com" type="email" required/>
                    </div>
                    <div>
                        <label class="block font-label-md text-stone-700 font-medium mb-2" for="message">Message</label>
                        <textarea class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 focus:outline-none focus:border-terracotta-500 focus:bg-white focus:ring-2 focus:ring-terracotta-500/20 transition-all text-body-md resize-none" id="message" placeholder="How can we help you plan your adventure?" rows="5" required></textarea>
                    </div>
                    <button class="bg-terracotta-500 hover:bg-terracotta-600 text-white font-button text-button px-8 py-3.5 rounded-full transition-all duration-300 shadow-md shadow-terracotta-500/25 hover:shadow-lg hover:shadow-terracotta-500/35 hover:-translate-y-0.5 active:translate-y-0 w-full mt-2 font-semibold" type="submit">
                        Send Message
                    </button>
                </form>
            </div>
            <!-- Contact Details & Map -->
            <div data-reveal="right" data-reveal-delay="150" class="flex flex-col gap-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/70 shadow-sm hover:border-terracotta-300 transition-colors">
                        <span class="material-symbols-outlined text-terracotta-500 text-3xl mb-4 block">location_on</span>
                        <h4 class="font-headline-md text-xl text-stone-900 font-bold mb-2">Location</h4>
                        <p class="font-body-md text-stone-600">Yala National Park Road,<br/>Palatupana, Yala,<br/>Sri Lanka</p>
                    </div>
                    <div class="bg-white rounded-3xl p-6 border border-stone-200/70 shadow-sm hover:border-terracotta-300 transition-colors">
                        <span class="material-symbols-outlined text-terracotta-500 text-3xl mb-4 block">contact_support</span>
                        <h4 class="font-headline-md text-xl text-stone-900 font-bold mb-2">Contact</h4>
                        <p class="font-body-md text-stone-600 mb-2">
                            <a class="hover:text-terracotta-600 transition-colors block font-medium" href="tel:+94771234567">+94 77 123 4567</a>
                        </p>
                        <p class="font-body-md text-stone-600">
                            <a class="hover:text-terracotta-600 transition-colors block font-medium" href="mailto:hello@yalagreentrails.com">hello@yalagreentrails.com</a>
                        </p>
                    </div>
                </div>
                <div class="rounded-[32px] overflow-hidden flex-grow min-h-[300px] bg-stone-100 relative border border-stone-200/70 group shadow-sm">
                    <img alt="Map Location" class="w-full h-full object-cover opacity-85 mix-blend-luminosity group-hover:mix-blend-normal group-hover:opacity-100 transition-all duration-500" src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=800&q=80"/>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-14 h-14 bg-terracotta-500 text-white rounded-full flex items-center justify-center shadow-xl shadow-terracotta-500/30 transform -translate-y-4 animate-bounce">
                            <span class="material-symbols-outlined text-2xl font-bold">explore</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layouts/footer.php'; ?>