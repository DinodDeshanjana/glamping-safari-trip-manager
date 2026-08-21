</main>

<?php if (!empty($isAdminArea)): ?>
<!-- Clean Minimal Admin Footer -->
<footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs">
    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
            <span class="font-bold text-[#0F172A]">Yala Green Trails</span>
            <span class="text-slate-300">&bull;</span>
            <span>Administrator Control Center</span>
        </div>
        <div class="flex items-center gap-4 text-[11px] text-slate-400">
            <span>&copy; <?= date('Y') ?> All rights reserved</span>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/admin/settings') ?>" class="hover:text-[#C2410C] transition-colors font-medium">Settings</a>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#C2410C] transition-colors font-medium">Live Website &rarr;</a>
        </div>
    </div>
</footer>
<?php else: ?>
<!-- Consumer Footer Component -->
<footer class="bg-[#0B1A12] text-stone-300 pt-16 sm:pt-20 pb-10 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-16">
            <!-- Column 1: Brand -->
            <div class="flex flex-col gap-5">
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight font-display">
                    Yala Green Trails
                </div>
                <p class="text-xs sm:text-sm text-stone-400 leading-relaxed max-w-sm">
                    Sri Lanka's premier luxury glamping and wildlife safari management service.
                </p>
                <div class="flex gap-2.5 pt-2">
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F6DE95] hover:text-stone-950 hover:border-[#F6DE95] transition-all duration-300" href="#" aria-label="Facebook">
                        <span class="material-symbols-outlined text-[18px]">facebook</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F6DE95] hover:text-stone-950 hover:border-[#F6DE95] transition-all duration-300" href="#" aria-label="Instagram">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F6DE95] hover:text-stone-950 hover:border-[#F6DE95] transition-all duration-300" href="#" aria-label="YouTube">
                        <span class="material-symbols-outlined text-[18px]">play_circle</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F6DE95] hover:text-stone-950 hover:border-[#F6DE95] transition-all duration-300" href="#" aria-label="WhatsApp">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                    </a>
                </div>
            </div>

            <!-- Column 2: Navigation -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Navigation</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/') ?>">Home</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/#safari') ?>">Safari</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/#glamping') ?>">Glamping</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/#packages') ?>">Packages</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/#about') ?>">About Us</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/#contact') ?>">Contact</a>
                </nav>
            </div>

            <!-- Column 3: Support -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Support</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/search') ?>">FAQ</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/search') ?>">Booking Guide</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/search') ?>">Terms &amp; Conditions</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-white transition-colors" href="<?= url('/search') ?>">Privacy Policy</a>
                </nav>
            </div>

            <!-- Column 4: Contact -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Contact</h4>
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F6DE95] text-lg">location_on</span>
                        <span>Yala, Sri Lanka</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F6DE95] text-lg">call</span>
                        <a href="tel:+94771234567" class="hover:text-white transition-colors">+94 77 123 4567</a>
                    </div>
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F6DE95] text-lg">mail</span>
                        <a href="mailto:hello@yalagreentrails.com" class="hover:text-white transition-colors">hello@yalagreentrails.com</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-xs text-stone-400">&copy; <?= date('Y') ?> Yala Green Trails. All rights reserved.</p>
            <div class="flex items-center gap-2 text-xs text-stone-400">
                <span>Designed for Adventure</span>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>

<button id="toTop" class="fixed bottom-6 right-6 z-50 grid place-items-center w-11 h-11 rounded-full bg-[#F6DE95] hover:bg-[#EBD074] text-stone-900 shadow-xl shadow-black/20 hover:scale-105 active:scale-95 transition-all duration-300 opacity-0 pointer-events-none" aria-label="Back to top">
    <span class="material-symbols-outlined text-xl">arrow_upward</span>
</button>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
</body>
</html>