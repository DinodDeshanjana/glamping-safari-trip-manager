<?php
/**
 * Modern Luxury Authentication - Sign In Page
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8 bg-[#F8FAFC]">
    
    <!-- Main Dual-Pane Auth Container -->
    <div data-reveal class="w-full max-w-5xl bg-white rounded-3xl sm:rounded-[36px] shadow-[0_20px_60px_rgba(15,23,42,0.06)] border border-[#E2E8F0] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">
        
        <!-- Left Pane: Showcase & Sanctuary Mood (5 Columns) -->
        <div class="lg:col-span-5 relative bg-[#0F172A] p-8 sm:p-10 flex flex-col justify-between overflow-hidden text-white min-h-[300px] lg:min-h-full">
            <!-- Background Visual with Ambient Gradient -->
            <img src="<?= url('/assets/images/Background.jpg') ?>" alt="Yala Safari Glamping"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-40 mix-blend-luminosity filter contrast-125 scale-105 transition-transform duration-1000 hover:scale-100">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/70 to-transparent"></div>
            
            <!-- Top Branding -->
            <div class="relative z-10 space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[#F68A1E] text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                    <span>Yala Glamping</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white mt-3">
                    Untamed Wild.<br>
                    <span class="text-[#F68A1E]">Refined Luxury.</span>
                </h2>
            </div>

            <!-- Bottom Highlights & Testimonial Quote -->
            <div class="relative z-10 space-y-4 pt-12">
                <div class="space-y-2 text-xs text-slate-300 font-medium leading-relaxed">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E] text-sm">verified</span>
                        <span>Official Guest &amp; Staff Operations Portal</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E] text-sm">shield</span>
                        <span>256-Bit Encrypted Session Security</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E] text-sm">star</span>
                        <span>Premier Wildlife Sanctuary in Sri Lanka</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/15 text-[11px] text-slate-400">
                    &copy; <?= date('Y') ?> Yala Glamping. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right Pane: Login Form (7 Columns) -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-between bg-white">
            
            <div class="space-y-6">
                <!-- Header -->
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#C2410C]">Welcome Back</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight mt-1">
                        Sign In to Your Account
                    </h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">
                        Access your safari reservations, glamping suites, and resort management tools.
                    </p>
                </div>

                <!-- Flash Errors (if any) -->
                <?php if (has_flash('error')): ?>
                    <?php foreach (flash('error') as $msg): ?>
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2.5 mb-2">
                        <span class="material-symbols-outlined text-[18px]">error</span>
                        <span><?= e($msg) ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php if (has_flash('success')): ?>
                    <?php foreach (flash('success') as $msg): ?>
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2.5 mb-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span><?= e($msg) ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Form -->
                <form method="post" action="<?= url('/auth/login') ?>" class="space-y-4" id="loginForm">
                    <?= csrf_field() ?>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Email Address
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">mail</span>
                            <input type="email" id="email" name="email" required
                                   class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                   placeholder="name@domain.com"
                                   value="<?= e(old('email')) ?>">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Password
                            </label>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">lock</span>
                            <input type="password" id="password" name="password" required
                                   class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-11 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                   placeholder="••••••••">
                            <button type="button" id="togglePassword" aria-label="Toggle password visibility"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <span class="material-symbols-outlined text-[18px]" id="eyeIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Sign In Submit Button -->
                    <button type="submit"
                            class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm py-3.5 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-xl hover:scale-[1.01] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 mt-2 cursor-pointer">
                        <span>Sign In</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

                <!-- Switch Link -->
                <p class="text-xs text-slate-500 text-center font-medium">
                    Don't have an account?
                    <a href="<?= url('/auth/register') ?>" class="text-[#C2410C] font-bold hover:underline ml-1">Create Guest Account &rarr;</a>
                </p>
            </div>

            <!-- Quick Demo Accounts One-Click Fill -->
            <div class="mt-8 pt-6 border-t border-[#E2E8F0]">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">⚡ Quick Demo Login (1-Click Fill)</span>
                    <span class="text-[10px] text-slate-400">Click a role below</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="fillDemo('admin@srilankayalasafari.lk', 'Admin@123')"
                            class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] text-[11px] font-bold transition-all shadow-2xs">
                        👑 Admin
                    </button>
                    <button type="button" onclick="fillDemo('frontoffice@demo.lk', 'Demo@123')"
                            class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] text-[11px] font-bold transition-all shadow-2xs">
                        🏢 Front Office
                    </button>
                    <button type="button" onclick="fillDemo('safarimanager@demo.lk', 'Demo@123')"
                            class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] text-[11px] font-bold transition-all shadow-2xs">
                        🐆 Safari Dispatch
                    </button>
                    <button type="button" onclick="fillDemo('finance@demo.lk', 'Demo@123')"
                            class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] text-[11px] font-bold transition-all shadow-2xs">
                        💳 Finance
                    </button>
                    <button type="button" onclick="fillDemo('customer@demo.lk', 'Customer@123')"
                            class="px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] text-[11px] font-bold transition-all shadow-2xs">
                        🏕️ Guest
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
function fillDemo(email, password) {
    var emailInput = document.getElementById('email');
    var passInput = document.getElementById('password');
    if (emailInput && passInput) {
        emailInput.value = email;
        passInput.value = password;
        emailInput.focus();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('togglePassword');
    var passInput = document.getElementById('password');
    var eyeIcon = document.getElementById('eyeIcon');
    if (toggleBtn && passInput && eyeIcon) {
        toggleBtn.addEventListener('click', function() {
            var isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            eyeIcon.textContent = isPass ? 'visibility_off' : 'visibility';
        });
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>