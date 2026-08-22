<?php
/**
 * Modern Luxury Authentication - Registration Page
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-[calc(100vh-140px)] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8 bg-[#F8FAFC]">
    
    <!-- Main Dual-Pane Registration Container -->
    <div data-reveal class="w-full max-w-5xl bg-white rounded-3xl sm:rounded-[36px] shadow-[0_20px_60px_rgba(15,23,42,0.06)] border border-[#E2E8F0] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[640px]">
        
        <!-- Left Pane: Showcase & Member Perks (5 Columns) -->
        <div class="lg:col-span-5 relative bg-[#0F172A] p-8 sm:p-10 flex flex-col justify-between overflow-hidden text-white min-h-[320px] lg:min-h-full">
            <!-- Background Visual with Ambient Gradient -->
            <img src="<?= url('/assets/images/Background.jpg') ?>" alt="Yala Safari Glamping"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-40 mix-blend-luminosity filter contrast-125 scale-105 transition-transform duration-1000 hover:scale-100">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/70 to-transparent"></div>
            
            <!-- Top Branding -->
            <div class="relative z-10 space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[#F68A1E] text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                    <span>Join Yala Glamping</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white mt-3">
                    Your Safari Adventure<br>
                    <span class="text-[#F68A1E]">Starts Here.</span>
                </h2>
            </div>

            <!-- Member Perks List -->
            <div class="relative z-10 space-y-4 pt-8">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Exclusive Guest Member Privileges</p>
                <div class="space-y-2.5 text-xs text-slate-300 font-medium leading-relaxed">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#F68A1E] text-base shrink-0 mt-0.5">hotel</span>
                        <span>Instant online luxury canvas tent reservations</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#F68A1E] text-base shrink-0 mt-0.5">pets</span>
                        <span>Guaranteed 4x4 Leopard safari seat allocations</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#F68A1E] text-base shrink-0 mt-0.5">receipt_long</span>
                        <span>Seamless bank slip upload &amp; direct receipt tracking</span>
                    </div>
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[#F68A1E] text-base shrink-0 mt-0.5">room_service</span>
                        <span>Personalized dining &amp; bush BBQ meal package booking</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/15 text-[11px] text-slate-400">
                    &copy; <?= date('Y') ?> Yala Glamping. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right Pane: Registration Form (7 Columns) -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-between bg-white">
            
            <div class="space-y-6">
                <!-- Header -->
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#C2410C]">Create Guest Account</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight mt-1">
                        Register Your Profile
                    </h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">
                        Enter your details to manage bookings and secure your stay in Yala.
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
                <form method="post" action="<?= url('/auth/register') ?>" class="space-y-4">
                    <?= csrf_field() ?>

                    <!-- Full Name -->
                    <div>
                        <label for="full_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Full Name <span class="text-[#F68A1E]">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">person</span>
                            <input type="text" id="full_name" name="full_name" required
                                   class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                   placeholder="e.g. Johnathan Doe"
                                   value="<?= e(old('full_name')) ?>">
                        </div>
                    </div>

                    <!-- Email & Phone Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Email Address <span class="text-[#F68A1E]">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">mail</span>
                                <input type="email" id="email" name="email" required
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="name@domain.com"
                                       value="<?= e(old('email')) ?>">
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Phone Number
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">phone</span>
                                <input type="tel" id="phone" name="phone"
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="+94 77 123 4567"
                                       value="<?= e(old('phone')) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Nationality & Passport/NIC Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nationality" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nationality
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">public</span>
                                <input type="text" id="nationality" name="nationality"
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="e.g. Sri Lankan / British"
                                       value="<?= e(old('nationality')) ?>">
                            </div>
                        </div>

                        <div>
                            <label for="passport_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Passport / NIC No.
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">badge</span>
                                <input type="text" id="passport_number" name="passport_number"
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-4 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="e.g. N1234567 / 951234567V"
                                       value="<?= e(old('passport_number')) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Password & Confirmation Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Password <span class="text-[#F68A1E]">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">lock</span>
                                <input type="password" id="password" name="password" required minlength="8"
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-10 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="Min. 8 characters">
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Confirm Password <span class="text-[#F68A1E]">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">lock_clock</span>
                                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-10 py-3 text-xs sm:text-sm font-semibold text-[#0F172A] placeholder-slate-400 outline-none transition-all"
                                       placeholder="Re-enter password">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm py-3.5 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-xl hover:scale-[1.01] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 mt-4 cursor-pointer">
                        <span>Complete Registration &rarr;</span>
                    </button>
                </form>

                <!-- Switch Link -->
                <p class="text-xs text-slate-500 text-center font-medium pt-2">
                    Already registered?
                    <a href="<?= url('/auth/login') ?>" class="text-[#C2410C] font-bold hover:underline ml-1">Sign in to your account &rarr;</a>
                </p>
            </div>

            <!-- Footer note -->
            <div class="pt-6 border-t border-[#E2E8F0] text-center text-[11px] text-slate-400">
                By creating an account, you agree to Yala Glamping privacy &amp; booking terms.
            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>