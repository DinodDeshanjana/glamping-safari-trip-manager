<?php
/**
 * Modern User & Customer Profile View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';

$isAdminUser = auth_role() === 'System Administrator';
$backUrl = $isAdminUser ? '/admin' : '/dashboard';
$backLabel = $isAdminUser ? 'Back to Admin Dashboard' : 'Back to my bookings';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">

        <!-- Flash Messages (success / error / warning / info) -->
        <?php include __DIR__ . '/_flash.php'; ?>

        <!-- Back Navigation Strip -->
        <div class="flex items-center justify-between">
            <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span><?= e($backLabel) ?></span>
            </a>
            
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                <?= e(auth_role() ?? 'User') ?>
            </span>
        </div>

        <!-- Profile Form Card -->
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-6">
            
            <div class="flex items-center gap-3.5 pb-5 border-b border-slate-100">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">account_circle</span>
                </div>
                <div>
                    <h1 class="text-xl font-black text-[#0F172A] font-display">My Profile Settings</h1>
                    <p class="text-xs text-slate-500 font-medium">Update your account credentials, security, and personal info</p>
                </div>
            </div>

            <form method="post" action="<?= url('/profile') ?>" class="space-y-4">
                <?= csrf_field() ?>
                
                <div>
                    <label for="full_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required
                           class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                           value="<?= e(old('full_name', (string) ($user['full_name'] ?? ''))) ?>">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                               value="<?= e(old('email', (string) ($user['email'] ?? ''))) ?>">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="text" id="phone" name="phone"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                               value="<?= e(old('phone', (string) ($user['phone'] ?? ''))) ?>" placeholder="+94 77 123 4567">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nationality" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nationality</label>
                        <input type="text" id="nationality" name="nationality"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                               value="<?= e(old('nationality', (string) ($customer['nationality'] ?? ''))) ?>" placeholder="e.g. Sri Lankan">
                    </div>
                    <div>
                        <label for="passport_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Passport / NIC</label>
                        <input type="text" id="passport_number" name="passport_number"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                               value="<?= e(old('passport_number', (string) ($customer['passport_number'] ?? ''))) ?>" placeholder="Passport or NIC number">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Home / Office Address</label>
                    <input type="text" id="address" name="address"
                           class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                           value="<?= e(old('address', (string) ($customer['address'] ?? ''))) ?>" placeholder="Street address, city">
                </div>

                <!-- Password Change Section -->
                <div class="pt-4 border-t border-slate-100 space-y-4">
                    <h3 class="text-sm font-bold text-[#0F172A] flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">lock</span>
                        <span>Change Password</span>
                    </h3>
                    
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Current Password</label>
                        <input type="password" id="current_password" name="current_password"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                               autocomplete="current-password" placeholder="Required only if changing password">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">New Password</label>
                            <input type="password" id="new_password" name="new_password" minlength="8"
                                   class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                                   autocomplete="new-password" placeholder="Min 8 characters">
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" minlength="8"
                                   class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"
                                   autocomplete="new-password" placeholder="Repeat new password">
                        </div>
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Save Profile Changes</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>