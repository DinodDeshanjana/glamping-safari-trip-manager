<?php include __DIR__ . '/layouts/header.php'; ?>

<!-- Hero Section -->
<section id="home" class="relative h-[90vh] min-h-[600px] flex items-center justify-center overflow-hidden p-4 md:p-8">
    <div class="absolute inset-4 md:inset-8 z-0 rounded-[40px] overflow-hidden">
        <img alt="Safari Landscape" class="w-full h-full object-cover object-center" src="<?= url('/assets/images/Background.jpg') ?>"/>
        <div class="absolute inset-0 bg-primary/35"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/70 via-transparent to-primary/30"></div>
    </div>
    
    <div class="relative z-10 text-center px-container-padding-mobile md:px-container-padding max-w-7xl mx-auto mt-[-100px] fade-in-up visible">
        <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-on-primary mb-6 text-glow leading-tight">Find Your<br/>Perfect <span class="text-secondary-fixed">Escape</span></h1>
        <p class="font-body-lg text-body-lg text-on-primary/90 max-w-2xl mx-auto mb-10 text-glow">Discover handpicked luxury glamping in breathtaking locations. Unplug, unwind, and reconnect with nature.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
            <a class="glass-panel text-on-primary font-label-md text-label-md px-6 py-3 rounded-full border border-white/30 hover:bg-white/20 transition-all duration-300 flex items-center gap-2" href="#glamping">
                <span class="material-symbols-outlined text-[18px]">wifi</span> Wi-Fi 100 Mbps
            </a>
            <a class="glass-panel text-on-primary font-label-md text-label-md px-6 py-3 rounded-full border border-white/30 hover:bg-white/20 transition-all duration-300 flex items-center gap-2" href="#glamping">
                <span class="material-symbols-outlined text-[18px]">pets</span> Pet Friendly
            </a>
        </div>
    </div>

    <!-- Booking Widget Overlay -->
    <div id="availability" class="absolute bottom-16 md:bottom-24 left-1/2 -translate-x-1/2 w-[calc(100%-64px)] md:w-auto z-20">
        <form method="post" action="<?= url('/search') ?>" class="bg-surface/95 backdrop-blur-xl rounded-[32px] p-4 shadow-[0_20px_40px_rgba(0,0,0,0.15)] flex flex-col md:flex-row items-center gap-4 max-w-5xl mx-auto border border-outline-variant/30">
            <?= csrf_field() ?>
            <div class="flex flex-col md:flex-row gap-4 w-full md:divide-x divide-outline-variant/30">
                <div class="px-4 py-2 flex-1 flex items-center gap-4">
                    <span class="material-symbols-outlined text-outline">calendar_today</span>
                    <div class="w-full">
                        <label for="check_in" class="block font-label-md text-label-md text-on-surface mb-0.5">Check-in</label>
                        <input type="date" id="check_in" name="check_in" required min="<?= e($today) ?>" value="<?= e($today) ?>" class="bg-transparent font-body-md text-on-surface-variant block w-full outline-none border-none p-0 focus:ring-0 text-sm">
                    </div>
                </div>
                <div class="px-4 py-2 flex-1 flex items-center gap-4">
                    <span class="material-symbols-outlined text-outline">event_busy</span>
                    <div class="w-full">
                        <label for="check_out" class="block font-label-md text-label-md text-on-surface mb-0.5">Check-out</label>
                        <input type="date" id="check_out" name="check_out" required min="<?= e($today) ?>" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" class="bg-transparent font-body-md text-on-surface-variant block w-full outline-none border-none p-0 focus:ring-0 text-sm">
                    </div>
                </div>
                <div class="px-4 py-2 flex-1 flex items-center gap-4">
                    <span class="material-symbols-outlined text-outline">group</span>
                    <div class="w-full">
                        <label for="guests" class="block font-label-md text-label-md text-on-surface mb-0.5">Guests</label>
                        <select id="guests" name="guests" class="bg-transparent font-body-md text-on-surface-variant block w-full outline-none border-none p-0 focus:ring-0 text-sm">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <option value="<?= $g ?>" <?= $g === 4 ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="bg-secondary-container text-on-secondary-container font-button text-button px-8 py-4 rounded-full hover:bg-secondary hover:text-on-secondary transition-colors duration-300 w-full md:w-auto whitespace-nowrap h-full shadow-sm">Book Your Stay</button>
        </form>
    </div>
</section>

<!-- Introduction Section -->
<section id="philosophy" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="relative rounded-[32px] overflow-hidden aspect-[4/5] shadow-[0_20px_40px_rgba(27,48,34,0.08)] fade-in-up">
            <img alt="Luxury Glamping Interior" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1000&q=80"/>
            <div class="absolute inset-0 bg-gradient-to-t from-primary/70 via-primary/20 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <p class="font-headline-lg text-headline-lg text-on-primary">Uncompromised Comfort</p>
            </div>
        </div>
        <div class="fade-in-up" style="transition-delay: 0.2s;">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Our Philosophy</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary mb-6">Where Luxury Meets the Wild</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-8">
                Immerse yourself in the untamed beauty of Yala without sacrificing the comforts of modern luxury. Our hand-crafted experiences blend sustainable practices with premium hospitality, ensuring your journey into the wild is as elegant as it is thrilling.
            </p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-surface-container rounded-3xl p-6 border border-outline-variant/30">
                    <span class="block font-headline-md text-headline-md text-primary mb-2">20+</span>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Luxury Tents</span>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 border border-outline-variant/30">
                    <span class="block font-headline-md text-headline-md text-primary mb-2">12</span>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Custom Jeeps</span>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 border border-outline-variant/30">
                    <span class="block font-headline-md text-headline-md text-primary mb-2">10</span>
                    <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Expert Guides</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Glamping Tents Section -->
<section id="glamping" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 fade-in-up">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Luxury Suites</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary">Our Luxury Tents</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (!empty($tentTypes)): ?>
                <?php foreach ($tentTypes as $i => $type): ?>
                    <div class="bg-surface-container rounded-[32px] overflow-hidden group shadow-[0_4px_20px_rgba(27,48,34,0.05)] hover:shadow-[0_12px_30px_rgba(27,48,34,0.1)] transition-all duration-300 border border-outline-variant/30 fade-in-up flex flex-col justify-between" style="transition-delay: <?= $i * 0.1 ?>s;">
                        <div class="aspect-[4/3] overflow-hidden relative bg-primary-container">
                            <img alt="<?= e($type['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80"/>
                            <div class="absolute top-4 right-4 bg-surface/90 backdrop-blur-md px-4 py-2 rounded-full text-primary font-label-md">Sleeps <?= (int)$type['capacity'] ?></div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="font-headline-md text-headline-md text-primary mb-3"><?= e($type['name']) ?></h3>
                            <p class="font-body-md text-on-surface-variant mb-6 line-clamp-3 flex-grow"><?= e($type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.') ?></p>
                            
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php if (!empty($type['has_ac'])): ?><span class="bg-surface-variant text-on-surface-variant font-label-md text-xs px-3 py-1 rounded-full">AC</span><?php endif; ?>
                                <?php if (!empty($type['has_private_bath'])): ?><span class="bg-surface-variant text-on-surface-variant font-label-md text-xs px-3 py-1 rounded-full">Private Bath</span><?php endif; ?>
                                <?php if (!empty($type['has_private_pool'])): ?><span class="bg-surface-variant text-on-surface-variant font-label-md text-xs px-3 py-1 rounded-full">Private Pool</span><?php endif; ?>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-outline-variant/30 mt-auto">
                                <div>
                                    <span class="block font-label-md text-xs text-on-surface-variant uppercase tracking-wider mb-1">Per Night</span>
                                    <span class="font-headline-md text-xl text-primary"><?= lkr($type['base_price_per_night']) ?></span>
                                </div>
                                <a class="font-button text-button text-primary hover:text-secondary flex items-center gap-2 transition-colors" href="<?= url('/search') ?>">
                                    Book Suite <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback Luxury Tent Cards -->
                <div class="bg-surface-container rounded-[32px] overflow-hidden group shadow-[0_4px_20px_rgba(27,48,34,0.05)] hover:shadow-[0_12px_30px_rgba(27,48,34,0.1)] transition-all duration-300 border border-outline-variant/30 fade-in-up">
                    <div class="aspect-[4/3] overflow-hidden relative">
                        <img alt="Royal Safari Tent" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80"/>
                        <div class="absolute top-4 right-4 bg-surface/90 backdrop-blur-md px-4 py-2 rounded-full text-primary font-label-md">2 Guests</div>
                    </div>
                    <div class="p-8 flex flex-col">
                        <h3 class="font-headline-md text-headline-md text-primary mb-3">Royal Safari Suite</h3>
                        <p class="font-body-md text-on-surface-variant mb-6 line-clamp-3">Spacious canvas pavilion featuring a king bed, private plunge pool, and panoramic view of Yala savannah.</p>
                        <div class="flex items-center justify-between pt-4 border-t border-outline-variant/30">
                            <div>
                                <span class="block font-label-md text-xs text-on-surface-variant uppercase tracking-wider mb-1">Starting From</span>
                                <span class="font-headline-md text-xl text-primary">$220 <span class="font-body-md text-sm text-on-surface-variant font-normal">/night</span></span>
                            </div>
                            <a class="font-button text-button text-primary hover:text-secondary flex items-center gap-2 transition-colors" href="<?= url('/search') ?>">
                                Book Suite <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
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
        <div class="text-center mb-16 fade-in-up">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Our Packages</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary">Choose Your Adventure</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-surface-container rounded-[32px] overflow-hidden group shadow-[0_4px_20px_rgba(27,48,34,0.05)] hover:shadow-[0_12px_30px_rgba(27,48,34,0.1)] transition-all duration-300 border border-outline-variant/30 fade-in-up flex flex-col justify-between">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Yala Sunrise Safari" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=800&q=80"/>
                    <div class="absolute top-4 right-4 bg-surface/90 backdrop-blur-md px-4 py-2 rounded-full text-primary font-label-md">Half Day</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-primary mb-3">Yala Sunrise Safari</h3>
                    <p class="font-body-md text-on-surface-variant mb-8 line-clamp-3 flex-grow">Experience the magic of Yala at dawn. Witness the park come alive as the sun rises over the horizon, maximizing your chances of spotting the elusive leopard.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-outline-variant/30 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-on-surface-variant uppercase tracking-wider mb-1">Starting From</span>
                            <span class="font-headline-md text-xl text-primary">$150 <span class="font-body-md text-sm text-on-surface-variant font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-primary hover:text-secondary flex items-center gap-2 transition-colors" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-surface-container rounded-[32px] overflow-hidden group shadow-[0_4px_20px_rgba(27,48,34,0.05)] hover:shadow-[0_12px_30px_rgba(27,48,34,0.1)] transition-all duration-300 border border-outline-variant/30 fade-in-up flex flex-col justify-between" style="transition-delay: 0.1s;">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Wild Explorer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=800&q=80"/>
                    <div class="absolute top-4 right-4 bg-surface/90 backdrop-blur-md px-4 py-2 rounded-full text-primary font-label-md">Full Day</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-primary mb-3">Wild Explorer</h3>
                    <p class="font-body-md text-on-surface-variant mb-8 line-clamp-3 flex-grow">A comprehensive full-day immersion into Yala's diverse ecosystems. Includes a luxury picnic lunch deep within the park and guided photography sessions.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-outline-variant/30 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-on-surface-variant uppercase tracking-wider mb-1">Starting From</span>
                            <span class="font-headline-md text-xl text-primary">$280 <span class="font-body-md text-sm text-on-surface-variant font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-primary hover:text-secondary flex items-center gap-2 transition-colors" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-surface-container rounded-[32px] overflow-hidden group shadow-[0_4px_20px_rgba(27,48,34,0.05)] hover:shadow-[0_12px_30px_rgba(27,48,34,0.1)] transition-all duration-300 border border-outline-variant/30 fade-in-up flex flex-col justify-between" style="transition-delay: 0.2s;">
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img alt="Luxury Safari Escape" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80"/>
                    <div class="absolute top-4 right-4 bg-surface/90 backdrop-blur-md px-4 py-2 rounded-full text-primary font-label-md">2 Nights</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <h3 class="font-headline-md text-headline-md text-primary mb-3">Luxury Safari Escape</h3>
                    <p class="font-body-md text-on-surface-variant mb-8 line-clamp-3 flex-grow">The ultimate wilderness retreat. Combine multiple safari drives with unforgettable nights in our premium glamping suites under the starry skies.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-outline-variant/30 mt-auto">
                        <div>
                            <span class="block font-label-md text-xs text-on-surface-variant uppercase tracking-wider mb-1">Starting From</span>
                            <span class="font-headline-md text-xl text-primary">$850 <span class="font-body-md text-sm text-on-surface-variant font-normal">/person</span></span>
                        </div>
                        <a class="font-button text-button text-primary hover:text-secondary flex items-center gap-2 transition-colors" href="<?= url('/search') ?>">
                            View Package <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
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
        <div class="text-center mb-16 fade-in-up">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Expeditions</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary">Wildlife Safaris</h2>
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
                <div class="bg-surface rounded-3xl p-8 border border-outline-variant/30 fade-in-up hover:shadow-lg transition-all duration-300" style="transition-delay: <?= $i * 0.1 ?>s;">
                    <span class="material-symbols-outlined text-secondary text-4xl mb-4 block"><?= $icon ?></span>
                    <h3 class="font-headline-md text-xl text-primary mb-3"><?= e($title) ?></h3>
                    <p class="font-body-md text-on-surface-variant leading-relaxed"><?= e($desc) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface overflow-hidden">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="order-2 lg:order-1 fade-in-up">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Our Story</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary mb-6">Commitment to Conservation &amp; Luxury</h2>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">
                Born out of a deep love for Sri Lanka's pristine wilderness, Yala Green Trails was founded on the belief that experiencing nature shouldn't mean compromising on comfort. We've created a sanctuary where luxury eco-tourism meets passionate wildlife conservation.
            </p>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10">
                Every aspect of our glamping experience is designed to minimize our environmental footprint while maximizing your connection to the natural world. From solar-powered amenities to supporting local wildlife preservation efforts, your stay with us helps protect Yala for generations to come.
            </p>
            <a class="inline-flex items-center gap-2 font-button text-button text-on-secondary-container bg-secondary-container px-8 py-4 rounded-full hover:bg-secondary hover:text-on-secondary transition-colors duration-300 shadow-sm" href="<?= url('/search') ?>">
                Learn More About Us
            </a>
        </div>
        <div class="order-1 lg:order-2 relative rounded-[32px] overflow-hidden aspect-square shadow-[0_20px_40px_rgba(27,48,34,0.08)] fade-in-up">
            <img alt="Leopard in Yala" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=1000&q=80"/>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-24 px-container-padding-mobile md:px-container-padding bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 fade-in-up">
            <span class="font-label-md text-label-md text-secondary tracking-widest uppercase mb-4 block">Contact Us</span>
            <h2 class="font-display-lg-mobile md:text-display-lg-mobile text-primary">Get in Touch</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Contact Form -->
            <div class="bg-surface rounded-[32px] p-8 md:p-12 shadow-sm border border-outline-variant/30 fade-in-up">
                <form class="flex flex-col gap-6" onsubmit="event.preventDefault(); alert('Thank you for reaching out! We will contact you shortly.');">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-label-md text-on-surface mb-2" for="firstName">First Name</label>
                            <input class="w-full bg-surface border border-outline-variant/50 rounded-xl px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-body-md" id="firstName" placeholder="John" type="text" required/>
                        </div>
                        <div>
                            <label class="block font-label-md text-on-surface mb-2" for="lastName">Last Name</label>
                            <input class="w-full bg-surface border border-outline-variant/50 rounded-xl px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-body-md" id="lastName" placeholder="Doe" type="text" required/>
                        </div>
                    </div>
                    <div>
                        <label class="block font-label-md text-on-surface mb-2" for="email">Email Address</label>
                        <input class="w-full bg-surface border border-outline-variant/50 rounded-xl px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-body-md" id="email" placeholder="john@example.com" type="email" required/>
                    </div>
                    <div>
                        <label class="block font-label-md text-on-surface mb-2" for="message">Message</label>
                        <textarea class="w-full bg-surface border border-outline-variant/50 rounded-xl px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors text-body-md resize-none" id="message" placeholder="How can we help you plan your adventure?" rows="5" required></textarea>
                    </div>
                    <button class="bg-primary text-on-primary font-button text-button px-8 py-4 rounded-full hover:bg-primary-container hover:text-on-primary-container transition-colors w-full mt-2 duration-300 shadow-sm" type="submit">
                        Send Message
                    </button>
                </form>
            </div>
            <!-- Contact Details & Map -->
            <div class="flex flex-col gap-8 fade-in-up" style="transition-delay: 0.2s;">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="bg-surface rounded-3xl p-6 border border-outline-variant/30">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-4 block">location_on</span>
                        <h4 class="font-headline-md text-xl text-primary mb-2">Location</h4>
                        <p class="font-body-md text-on-surface-variant">Yala National Park Road,<br/>Palatupana, Yala,<br/>Sri Lanka</p>
                    </div>
                    <div class="bg-surface rounded-3xl p-6 border border-outline-variant/30">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-4 block">contact_support</span>
                        <h4 class="font-headline-md text-xl text-primary mb-2">Contact</h4>
                        <p class="font-body-md text-on-surface-variant mb-2">
                            <a class="hover:text-primary transition-colors block" href="tel:+94771234567">+94 77 123 4567</a>
                        </p>
                        <p class="font-body-md text-on-surface-variant">
                            <a class="hover:text-primary transition-colors block" href="mailto:hello@yalagreentrails.com">hello@yalagreentrails.com</a>
                        </p>
                    </div>
                </div>
                <div class="rounded-[32px] overflow-hidden flex-grow min-h-[300px] bg-surface-variant relative border border-outline-variant/30 group">
                    <img alt="Map Location" class="w-full h-full object-cover opacity-80 mix-blend-luminosity group-hover:mix-blend-normal group-hover:opacity-100 transition-all duration-500" src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=800&q=80"/>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-14 h-14 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-[0_8px_24px_rgba(0,0,0,0.2)] transform -translate-y-4 animate-bounce">
                            <span class="material-symbols-outlined">explore</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });
    });
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>