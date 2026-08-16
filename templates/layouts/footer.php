</main>

<!-- Footer component -->
<footer class="bg-primary dark:bg-inverse-surface full-width pt-20 pb-10 rounded-t-[40px] text-on-primary">
    <div class="max-w-7xl mx-auto px-container-padding-mobile md:px-container-padding">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Column 1: Brand -->
            <div class="flex flex-col gap-6">
                <div class="text-headline-md font-headline-md font-bold text-on-primary">Yala Green Trails</div>
                <p class="font-body-md text-on-primary/80">Sri Lanka's premier luxury glamping and wildlife safari management service.</p>
                <div class="flex gap-4">
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-secondary transition-colors" href="#" aria-label="Facebook">
                        <span class="material-symbols-outlined text-[20px] text-on-primary">facebook</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-secondary transition-colors" href="#" aria-label="Instagram">
                        <span class="material-symbols-outlined text-[20px] text-on-primary">photo_camera</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-secondary transition-colors" href="#" aria-label="YouTube">
                        <span class="material-symbols-outlined text-[20px] text-on-primary">play_circle</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-secondary transition-colors" href="#" aria-label="WhatsApp">
                        <span class="material-symbols-outlined text-[20px] text-on-primary">chat</span>
                    </a>
                </div>
            </div>
            <!-- Column 2: Navigation -->
            <div class="flex flex-col gap-6">
                <h4 class="font-label-md text-label-md text-secondary-fixed uppercase tracking-widest">Navigation</h4>
                <nav class="flex flex-col gap-3">
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/') ?>">Home</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/#safari') ?>">Safari</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/#glamping') ?>">Glamping</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/#packages') ?>">Packages</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/#about') ?>">About Us</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/#contact') ?>">Contact</a>
                </nav>
            </div>
            <!-- Column 3: Support -->
            <div class="flex flex-col gap-6">
                <h4 class="font-label-md text-label-md text-secondary-fixed uppercase tracking-widest">Support</h4>
                <nav class="flex flex-col gap-3">
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/search') ?>">FAQ</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/search') ?>">Booking Guide</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/search') ?>">Terms &amp; Conditions</a>
                    <a class="font-body-md text-on-primary/80 hover:text-secondary-fixed transition-colors" href="<?= url('/search') ?>">Privacy Policy</a>
                </nav>
            </div>
            <!-- Column 4: Contact -->
            <div class="flex flex-col gap-6">
                <h4 class="font-label-md text-label-md text-secondary-fixed uppercase tracking-widest">Contact</h4>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3 text-on-primary/80">
                        <span class="material-symbols-outlined text-secondary-fixed">location_on</span>
                        <span class="font-body-md">Yala, Sri Lanka</span>
                    </div>
                    <div class="flex items-center gap-3 text-on-primary/80">
                        <span class="material-symbols-outlined text-secondary-fixed">call</span>
                        <span class="font-body-md">+94 77 123 4567</span>
                    </div>
                    <div class="flex items-center gap-3 text-on-primary/80">
                        <span class="material-symbols-outlined text-secondary-fixed">mail</span>
                        <span class="font-body-md">hello@yalagreentrails.com</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="font-label-md text-label-md text-on-primary/60">&copy; <?= date('Y') ?> Yala Green Trails. All rights reserved.</p>
            <div class="flex gap-6">
                <span class="font-label-md text-label-md text-on-primary/40">Designed for Adventure</span>
            </div>
        </div>
    </div>
</footer>

<button id="toTop" class="fixed bottom-6 right-6 z-50 grid place-items-center w-12 h-12 rounded-full bg-secondary-container hover:bg-secondary text-on-secondary-container hover:text-on-secondary shadow-xl transition-all duration-300" aria-label="Back to top">
    <span class="material-symbols-outlined">arrow_upward</span>
</button>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
</body>
</html>