</main>

<?php
$role = auth_role();
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}
$isStaffUser = in_array($role, ['System Administrator', 'Front Office Officer', 'Safari Manager', 'Finance Officer'], true);
$isPublicGuestPage = ($isHome ?? false) || $currentPath === '/' || $currentPath === '' || $currentPath === '/search' || str_starts_with($currentPath, '/booking/step');
$isStaffArea = $isStaffUser && !$isPublicGuestPage;
?>

<?php if ($isStaffArea): ?>
<!-- Clean Minimal Staff/Admin Footer -->
<footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs">
    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
            <span class="font-bold text-[#0F172A]">Yala Green Trails</span>
            <span class="text-slate-300">&bull;</span>
            <span><?= e($role ?? 'Staff') ?> Portal</span>
        </div>
        <div class="flex items-center gap-4 text-[11px] text-slate-400">
            <span>&copy; <?= date('Y') ?> All rights reserved</span>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/profile') ?>" class="hover:text-[#C2410C] transition-colors font-medium">My Profile</a>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#C2410C] transition-colors font-medium">Live Website &rarr;</a>
        </div>
    </div>
</footer>
<?php else: ?>
<!-- Consumer / Guest Footer Component -->
<footer class="bg-[#0B1A12] text-stone-300 pt-16 sm:pt-20 pb-10 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-16">
            
            <!-- Column 1: Brand -->
            <div class="flex flex-col gap-5">
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight font-display flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <span>Yala Green Trails</span>
                </div>
                <p class="text-xs sm:text-sm text-stone-400 leading-relaxed max-w-sm">
                    Sri Lanka's premier luxury glamping and wildlife safari management service in Yala National Park.
                </p>
                <div class="flex gap-2.5 pt-2">
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all" href="#" aria-label="Facebook">
                        <span class="material-symbols-outlined text-[18px]">facebook</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all" href="#" aria-label="Instagram">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all" href="#" aria-label="YouTube">
                        <span class="material-symbols-outlined text-[18px]">play_circle</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all" href="#" aria-label="WhatsApp">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                    </a>
                </div>
            </div>

            <!-- Column 2: Navigation -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Navigation</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/') ?>">Home</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/#safari') ?>">Safari Tours</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/#glamping') ?>">Glamping Tents</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/#packages') ?>">Packages</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/#about') ?>">About Us</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/#contact') ?>">Contact</a>
                </nav>
            </div>

            <!-- Column 3: Guest Portals -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Portals</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/search') ?>">Book a Stay</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/dashboard') ?>">Guest Bookings</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/profile') ?>">My Profile</a>
                    <a class="text-xs sm:text-sm text-stone-300/80 hover:text-[#F68A1E] transition-colors" href="<?= url('/auth/login') ?>">Staff &amp; Guest Login</a>
                </nav>
            </div>

            <!-- Column 4: Contact -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Contact Resort</h4>
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">location_on</span>
                        <span>Yala National Park, Sri Lanka</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">call</span>
                        <a href="tel:+94771234567" class="hover:text-white transition-colors">+94 77 123 4567</a>
                    </div>
                    <div class="flex items-center gap-2.5 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">mail</span>
                        <a href="mailto:hello@yalagreentrails.com" class="hover:text-white transition-colors">hello@yalagreentrails.com</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-xs text-stone-400">&copy; <?= date('Y') ?> Yala Green Trails. All rights reserved.</p>
            <div class="flex items-center gap-2 text-xs text-stone-400">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E]"></span>
                <span>Designed for Adventure</span>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>

<!-- Floating Back to Top Button -->
<button type="button" id="toTop" aria-label="Back to top"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-full bg-[#F68A1E] text-white shadow-xl shadow-orange-500/30 flex items-center justify-center hover:bg-[#E57B10] hover:scale-110 active:scale-95 transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
    <span class="material-symbols-outlined text-[22px]">arrow_upward</span>
</button>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
</body>
</html>