<?php
/**
 * Shared Admin Mobile Drawer Navigation
 */

$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isSidebarActive = $isSidebarActive ?? static function (string $target) use ($currentPath): bool {
    if ($target === '/admin') {
        return $currentPath === '/admin' || $currentPath === '/admin/';
    }
    return $currentPath === $target || str_starts_with($currentPath, $target . '/') || str_starts_with($currentPath, $target . '?');
};

$totalBookingsCount = $totalBookingsCount ?? (class_exists(\App\Models\Booking::class) ? (int) \App\Models\Booking::count() : 0);
$pendingSlipsCount = $pendingSlipsCount ?? (class_exists(\App\Models\Payment::class) ? (int) \App\Models\Payment::count('status', 'payment_slip_uploaded') : 0);
$totalTentInventory = $totalTentInventory ?? ($tentCount ?? (class_exists(\App\Models\Tent::class) ? (int) \App\Models\Tent::count() : 0));
$userCount = $userCount ?? (class_exists(\App\Models\User::class) ? (int) \App\Models\User::count() : 0);
$unassignedCount = $unassignedCount ?? (class_exists(\App\Models\Safari::class) ? (int) count(\App\Models\Safari::unassigned()) : 0);
?>

<div id="mobileSidebarDrawer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden transition-opacity">
    <div class="fixed inset-y-0 left-0 w-72 bg-white shadow-2xl p-6 flex flex-col justify-between overflow-y-auto">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#FB923C] text-white flex items-center justify-center shadow-md shadow-orange-500/30 shrink-0">
                        <span class="material-symbols-outlined text-[22px] text-white">camping</span>
                    </div>
                    <span class="font-black text-[#0F172A] font-display text-lg">Yala Glamping</span>
                </div>
                <button type="button" id="mobileMenuCloseBtn" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <nav class="space-y-1.5 text-sm font-semibold">
                <!-- HOME / Dashboard -->
                <?php $mActiveHome = $isSidebarActive('/admin'); ?>
                <a href="<?= url('/admin') ?>" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl font-bold text-sm <?= $mActiveHome ? 'bg-[#F68A1E] text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px]">cottage</span>
                    <span>Dashboard</span>
                </a>

                <!-- All Bookings -->
                <?php $mActiveBookings = $isSidebarActive('/admin/bookings'); ?>
                <a href="<?= url('/admin/bookings') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveBookings ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">calendar_month</span>
                        <span>All Bookings</span>
                    </div>
                    <?php if ($totalBookingsCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                            <?= $totalBookingsCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- In-House Guests -->
                <?php $mActiveInHouse = $isSidebarActive('/admin/in-house'); ?>
                <a href="<?= url('/admin/in-house') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveInHouse ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">bed</span>
                        <span>In-House Guests</span>
                    </div>
                    <?php if ((int) ($inHouseGuestCount ?? 0) > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-100 text-sky-700">
                            <?= (int) $inHouseGuestCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Safari Dispatch -->
                <?php $mActiveDispatch = $isSidebarActive('/admin/dispatch'); ?>
                <a href="<?= url('/admin/dispatch') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveDispatch ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">explore</span>
                        <span>Safari Dispatch</span>
                    </div>
                    <?php if ($unassignedCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">
                            <?= $unassignedCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Payments Queue -->
                <?php $mActivePayments = $isSidebarActive('/admin/payments'); ?>
                <a href="<?= url('/admin/payments') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActivePayments ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">receipt_long</span>
                        <span>Payments</span>
                    </div>
                    <?php if ($pendingSlipsCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500 text-white">
                            <?= $pendingSlipsCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Revenue Report -->
                <?php $mActiveRevenue = $isSidebarActive('/admin/revenue'); ?>
                <a href="<?= url('/admin/revenue') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveRevenue ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">monitoring</span>
                        <span>Revenue</span>
                    </div>
                </a>

                <!-- Operational Reports -->
                <?php $mActiveReports = $isSidebarActive('/admin/reports'); ?>
                <a href="<?= url('/admin/reports') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveReports ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">summarize</span>
                        <span>Reports</span>
                    </div>
                </a>

                <div class="pt-2 text-[10px] font-black tracking-wider text-slate-400 uppercase px-2">
                    Inventory &amp; Tours
                </div>

                <!-- Tent Inventory -->
                <?php $mActiveTents = $isSidebarActive('/admin/tents'); ?>
                <a href="<?= url('/admin/tents') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveTents ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">cabin</span>
                        <span>Tent Inventory</span>
                    </div>
                    <?php if ($totalTentInventory > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                            <?= $totalTentInventory ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Tent Types -->
                <?php $mActiveTentTypes = $isSidebarActive('/admin/tent-types'); ?>
                <a href="<?= url('/admin/tent-types') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveTentTypes ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">camping</span>
                    <span>Tent Types</span>
                </a>

                <!-- Safari Packages -->
                <?php $mActivePackages = $isSidebarActive('/admin/safari-packages'); ?>
                <a href="<?= url('/admin/safari-packages') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActivePackages ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">pets</span>
                    <span>Safari Packages</span>
                </a>

                <!-- Meal Plans -->
                <?php $mActiveMealPlans = $isSidebarActive('/admin/meal-plans'); ?>
                <a href="<?= url('/admin/meal-plans') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveMealPlans ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">restaurant</span>
                    <span>Meal Plans</span>
                </a>

                <div class="pt-2 text-[10px] font-black tracking-wider text-slate-400 uppercase px-2">
                    Pricing &amp; Marketing
                </div>

                <!-- Seasonal Pricing -->
                <?php $mActivePricing = $isSidebarActive('/admin/seasonal-pricing'); ?>
                <a href="<?= url('/admin/seasonal-pricing') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActivePricing ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">event_repeat</span>
                    <span>Seasonal Pricing</span>
                </a>

                <!-- Promotions -->
                <?php $mActivePromotions = $isSidebarActive('/admin/promotions'); ?>
                <a href="<?= url('/admin/promotions') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActivePromotions ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">local_offer</span>
                    <span>Promotions</span>
                </a>

                <div class="pt-2 text-[10px] font-black tracking-wider text-slate-400 uppercase px-2">
                    Administration
                </div>

                <!-- Users & Roles -->
                <?php $mActiveUsers = $isSidebarActive('/admin/users'); ?>
                <a href="<?= url('/admin/users') ?>" class="flex items-center justify-between px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveUsers ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">group</span>
                        <span>Users &amp; Roles</span>
                    </div>
                    <?php if (($userCount ?? 0) > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                            <?= (int) $userCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- System Settings -->
                <?php $mActiveSettings = $isSidebarActive('/admin/settings'); ?>
                <a href="<?= url('/admin/settings') ?>" class="flex items-center gap-3 px-4 py-2 rounded-xl font-bold text-sm <?= $mActiveSettings ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[20px] text-slate-400">settings</span>
                    <span>System Settings</span>
                </a>

                <div class="pt-2 text-[10px] font-black tracking-wider text-slate-400 uppercase px-2">
                    Resort Desks
                </div>

                <!-- Front Office Desk -->
                <a href="<?= url('/staff/front_office') ?>" target="_blank" rel="noopener" class="flex items-center justify-between px-4 py-2 rounded-xl text-slate-700 font-bold text-xs hover:bg-emerald-50 hover:text-emerald-700">
                    <span class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>Front Office Desk</span>
                    </span>
                    <span class="material-symbols-outlined text-[16px] text-slate-400">arrow_forward</span>
                </a>

                <!-- Operations Coordinator Desk -->
                <a href="<?= url('/staff/operations_coordinator') ?>" target="_blank" rel="noopener" class="flex items-center justify-between px-4 py-2 rounded-xl text-slate-700 font-bold text-xs hover:bg-orange-50 hover:text-[#C2410C]">
                    <span class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                        <span>Operations Desk</span>
                    </span>
                    <?php if ($unassignedCount > 0): ?>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">
                            <?= $unassignedCount ?>
                        </span>
                    <?php else: ?>
                        <span class="material-symbols-outlined text-[16px] text-slate-400">arrow_forward</span>
                    <?php endif; ?>
                </a>

                <!-- Finance Ledger -->
                <a href="<?= url('/staff/finance') ?>" target="_blank" rel="noopener" class="flex items-center justify-between px-4 py-2 rounded-xl text-slate-700 font-bold text-xs hover:bg-sky-50 hover:text-sky-700">
                    <span class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500 shrink-0"></span>
                        <span>Finance Ledger</span>
                    </span>
                    <span class="material-symbols-outlined text-[16px] text-slate-400">arrow_forward</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-100">
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-rose-50 text-rose-600 font-bold text-xs cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>
