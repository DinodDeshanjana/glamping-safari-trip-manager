</main>

<!-- Footer component -->
<footer class="bg-primary dark:bg-inverse-surface full-width pt-20 pb-10 rounded-t-[40px] text-stone-300 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-container-padding-mobile md:px-container-padding">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Column 1: Brand -->
            <div class="flex flex-col gap-6">
                <div class="text-headline-md font-headline-md font-bold text-white tracking-tight flex items-center gap-1.5">
                    <span>Yala</span>
                    <span class="text-terracotta-400 font-medium">Safari Camp</span>
                </div>
                <p class="font-body-md text-stone-300/80 leading-relaxed">Sri Lanka's premier luxury glamping and wildlife safari management service.</p>
                <div class="flex gap-3">
                    <a class="w-10 h-10 rounded-full bg-white/[0.08] border border-white/10 flex items-center justify-center text-stone-300 hover:bg-terracotta-500 hover:text-white hover:border-terracotta-400 hover:scale-110 shadow-sm transition-all duration-300" href="#" aria-label="Facebook">
                        <span class="material-symbols-outlined text-[20px]">facebook</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/[0.08] border border-white/10 flex items-center justify-center text-stone-300 hover:bg-terracotta-500 hover:text-white hover:border-terracotta-400 hover:scale-110 shadow-sm transition-all duration-300" href="#" aria-label="Instagram">
                        <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/[0.08] border border-white/10 flex items-center justify-center text-stone-300 hover:bg-terracotta-500 hover:text-white hover:border-terracotta-400 hover:scale-110 shadow-sm transition-all duration-300" href="#" aria-label="YouTube">
                        <span class="material-symbols-outlined text-[20px]">play_circle</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/[0.08] border border-white/10 flex items-center justify-center text-stone-300 hover:bg-terracotta-500 hover:text-white hover:border-terracotta-400 hover:scale-110 shadow-sm transition-all duration-300" href="#" aria-label="WhatsApp">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                    </a>
                </div>
            </div>
            <!-- Column 2: Navigation -->
            <div class="flex flex-col gap-5">
                <h4 class="font-label-md text-xs text-terracotta-400 uppercase tracking-[0.2em] font-semibold">Navigation</h4>
                <nav class="flex flex-col gap-3">
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/') ?>">Home</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/#safari') ?>">Safari</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/#glamping') ?>">Glamping</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/#packages') ?>">Packages</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/#about') ?>">About Us</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/#contact') ?>">Contact</a>
                </nav>
            </div>
            <!-- Column 3: Support -->
            <div class="flex flex-col gap-5">
                <h4 class="font-label-md text-xs text-terracotta-400 uppercase tracking-[0.2em] font-semibold">Support</h4>
                <nav class="flex flex-col gap-3">
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/search') ?>">FAQ</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/search') ?>">Booking Guide</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/search') ?>">Terms &amp; Conditions</a>
                    <a class="font-body-md text-stone-300/80 hover:text-terracotta-300 transition-colors" href="<?= url('/search') ?>">Privacy Policy</a>
                </nav>
            </div>
            <!-- Column 4: Contact -->
            <div class="flex flex-col gap-5">
                <h4 class="font-label-md text-xs text-terracotta-400 uppercase tracking-[0.2em] font-semibold">Contact</h4>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3 text-stone-300/80">
                        <span class="material-symbols-outlined text-terracotta-400 text-xl">location_on</span>
                        <span class="font-body-md">Yala, Sri Lanka</span>
                    </div>
                    <div class="flex items-center gap-3 text-stone-300/80">
                        <span class="material-symbols-outlined text-terracotta-400 text-xl">call</span>
                        <a href="tel:+94771234567" class="font-body-md hover:text-terracotta-300 transition-colors">+94 77 123 4567</a>
                    </div>
                    <div class="flex items-center gap-3 text-stone-300/80">
                        <span class="material-symbols-outlined text-terracotta-400 text-xl">mail</span>
                        <a href="mailto:hello@yalagreentrails.com" class="font-body-md hover:text-terracotta-300 transition-colors">hello@yalagreentrails.com</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="font-label-md text-label-md text-stone-400">&copy; <?= date('Y') ?> Yala Safari Camp. All rights reserved.</p>
            <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md text-stone-400">Crafted for Luxury Wilderness</span>
                <span class="text-terracotta-400">✦</span>
            </div>
        </div>
    </div>
</footer>

<button id="toTop" class="fixed bottom-6 right-6 z-50 grid place-items-center w-12 h-12 rounded-full bg-terracotta-500 hover:bg-terracotta-600 text-white shadow-xl shadow-terracotta-500/30 hover:scale-105 active:scale-95 transition-all duration-300" aria-label="Back to top">
    <span class="material-symbols-outlined">arrow_upward</span>
</button>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
</body>
</html>