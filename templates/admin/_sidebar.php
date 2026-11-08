<?php
/**
 * Shared Admin Left Sidebar Navigation
 * Primary Brand Color: #F68A1E (Sunset Orange)
 * Complementary Palette: Slate (#0F172A), Soft Canvas (#F8FAFC)
 */

$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isSidebarActive = static function (string $target) use ($currentPath): bool {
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

<aside id="sidebarNav" class="hidden lg:flex flex-col h-screen overflow-hidden w-64 xl:w-72 bg-white border-r border-[#E2E8F0] shrink-0 sticky top-0 z-40 select-none">
    <!-- Pinned Brand / Logo Header -->
    <div class="p-4 sm:p-5 border-b border-slate-100 shrink-0">
        <div id="sidebarHeaderRow" class="flex items-center justify-between">
            <a href="<?= url('/admin') ?>" class="flex items-center gap-3 group min-w-0" id="sidebarBrandLink" title="Yala Glamping Resort Manager">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#FB923C] text-white flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-white">camping</span>
                </div>
                <div class="sidebar-brand-text min-w-0 transition-opacity">
                    <div class="font-display font-black text-base tracking-tight text-[#0F172A] leading-none truncate">
                        Yala Glamping
                    </div>
                    <span class="text-[11px] font-bold text-[#F68A1E] uppercase tracking-wider block mt-0.5 whitespace-nowrap">
                        Resort Manager
                    </span>
                </div>
            </a>

            <!-- Collapse / Back Icon Button -->
            <button type="button" id="sidebarCollapseBtn" class="w-8 h-8 rounded-full border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-700 transition-all cursor-pointer shrink-0" title="Toggle Sidebar">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>
        </div>
    </div>

    <!-- Scrollable Navigation (Hidden Native Scrollbar) -->
    <div class="flex-1 min-h-0 overflow-y-auto p-3.5 space-y-3.5 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden sidebar-scroll-area">
        <!-- Primary Navigation Links -->
        <nav class="space-y-1 text-sm font-semibold">
            
            <!-- HOME / Dashboard -->
            <?php $activeHome = $isSidebarActive('/admin'); ?>
            <a href="<?= url('/admin') ?>"
               class="sidebar-nav-link group relative flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-black text-xs sm:text-sm transition-all duration-200 <?= $activeHome ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="HOME / Dashboard">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeHome ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">cottage</span>
                    <span class="tracking-wide sidebar-label">HOME</span>
                </div>
                <?php if ($activeHome): ?>
                    <span class="sidebar-badge ml-auto w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <?php endif; ?>
            </a>

            <!-- All Bookings -->
            <?php $activeBookings = $isSidebarActive('/admin/bookings'); ?>
            <a href="<?= url('/admin/bookings') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeBookings ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="All Bookings">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeBookings ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">calendar_month</span>
                    <span class="sidebar-label truncate">All Bookings</span>
                </div>
                <?php if ($totalBookingsCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeBookings ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-orange-100 group-hover:text-[#C2410C]' ?> transition-colors">
                        <?= $totalBookingsCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- In-House Guests -->
            <?php $activeInHouse = $isSidebarActive('/admin/in-house'); ?>
            <a href="<?= url('/admin/in-house') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeInHouse ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="In-House Guests">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeInHouse ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">bed</span>
                    <span class="sidebar-label truncate">In-House Guests</span>
                </div>
                <?php if ((int) ($inHouseGuestCount ?? 0) > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeInHouse ? 'bg-white/25 text-white' : 'bg-sky-100 text-sky-700 group-hover:bg-sky-100' ?> transition-colors">
                        <?= (int) $inHouseGuestCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Safari Dispatch -->
            <?php $activeDispatch = $isSidebarActive('/admin/dispatch'); ?>
            <a href="<?= url('/admin/dispatch') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeDispatch ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Safari Dispatch">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeDispatch ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">explore</span>
                    <span class="sidebar-label truncate">Safari Dispatch</span>
                </div>
                <?php if ($unassignedCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeDispatch ? 'bg-white/25 text-white' : 'bg-rose-500 text-white' ?> shadow-xs">
                        <?= $unassignedCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Payments Queue -->
            <?php $activePayments = $isSidebarActive('/admin/payments'); ?>
            <a href="<?= url('/admin/payments') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePayments ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Payments">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePayments ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">receipt_long</span>
                    <span class="sidebar-label truncate">Payments</span>
                </div>
                <?php if ($pendingSlipsCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500 text-white shadow-xs">
                        <?= $pendingSlipsCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Revenue Report -->
            <?php $activeRevenue = $isSidebarActive('/admin/revenue'); ?>
            <a href="<?= url('/admin/revenue') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeRevenue ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Revenue">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeRevenue ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">monitoring</span>
                    <span class="sidebar-label truncate">Revenue</span>
                </div>
            </a>

            <!-- Operational Reports -->
            <?php $activeReports = $isSidebarActive('/admin/reports'); ?>
            <a href="<?= url('/admin/reports') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeReports ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Reports">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeReports ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">summarize</span>
                    <span class="sidebar-label truncate">Reports</span>
                </div>
            </a>

            <hr class="border-slate-100 my-1 hidden sidebar-collapsed-divider">
            <div class="sidebar-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 pt-2">
                Inventory &amp; Tours
            </div>

            <!-- Tent Inventory -->
            <?php $activeTents = $isSidebarActive('/admin/tents'); ?>
            <a href="<?= url('/admin/tents') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeTents ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Tent Inventory">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeTents ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">cabin</span>
                    <span class="sidebar-label truncate">Tent Inventory</span>
                </div>
                <?php if ($totalTentInventory > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeTents ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-orange-100 group-hover:text-[#C2410C]' ?> transition-colors">
                        <?= $totalTentInventory ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Tent Types -->
            <?php $activeTentTypes = $isSidebarActive('/admin/tent-types'); ?>
            <a href="<?= url('/admin/tent-types') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeTentTypes ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Tent Types">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeTentTypes ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">camping</span>
                    <span class="sidebar-label truncate">Tent Types</span>
                </div>
            </a>

            <!-- Safari Packages -->
            <?php $activePackages = $isSidebarActive('/admin/safari-packages'); ?>
            <a href="<?= url('/admin/safari-packages') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePackages ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Safari Packages">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePackages ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">pets</span>
                    <span class="sidebar-label truncate">Safari Packages</span>
                </div>
            </a>

            <!-- Meal Plans -->
            <?php $activeMealPlans = $isSidebarActive('/admin/meal-plans'); ?>
            <a href="<?= url('/admin/meal-plans') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeMealPlans ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Meal Plans">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeMealPlans ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">restaurant</span>
                    <span class="sidebar-label truncate">Meal Plans</span>
                </div>
            </a>

            <hr class="border-slate-100 my-1 hidden sidebar-collapsed-divider">
            <div class="sidebar-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 pt-2">
                Pricing &amp; Marketing
            </div>

            <!-- Seasonal Pricing -->
            <?php $activePricing = $isSidebarActive('/admin/seasonal-pricing'); ?>
            <a href="<?= url('/admin/seasonal-pricing') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePricing ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Seasonal Pricing">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePricing ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">event_repeat</span>
                    <span class="sidebar-label truncate">Seasonal Pricing</span>
                </div>
            </a>

            <!-- Promotions -->
            <?php $activePromotions = $isSidebarActive('/admin/promotions'); ?>
            <a href="<?= url('/admin/promotions') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePromotions ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Promotions">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePromotions ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">local_offer</span>
                    <span class="sidebar-label truncate">Promotions</span>
                </div>
            </a>

            <hr class="border-slate-100 my-1 hidden sidebar-collapsed-divider">
            <div class="sidebar-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 pt-2">
                Administration
            </div>

            <!-- Users & Roles -->
            <?php $activeUsers = $isSidebarActive('/admin/users'); ?>
            <a href="<?= url('/admin/users') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeUsers ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Users & Roles">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeUsers ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">group</span>
                    <span class="sidebar-label truncate">Users &amp; Roles</span>
                </div>
                <?php if (($userCount ?? 0) > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeUsers ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-orange-100 group-hover:text-[#C2410C]' ?> transition-colors">
                        <?= (int) $userCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- System Settings -->
            <?php $activeSettings = $isSidebarActive('/admin/settings'); ?>
            <a href="<?= url('/admin/settings') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeSettings ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="System Settings">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeSettings ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">settings</span>
                    <span class="sidebar-label truncate">System Settings</span>
                </div>
            </a>
        </nav>

        <!-- Resort Desks -->
        <div class="pt-3 border-t border-slate-100 space-y-1">
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 sidebar-label">
                Resort Desks
            </span>
            
            <a href="<?= url('/staff/front_office') ?>" target="_blank" rel="noopener"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors" title="Front Office Desk (opens in new tab)">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="sidebar-label truncate">Front Office Desk</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>

            <a href="<?= url('/staff/operations_coordinator') ?>" target="_blank" rel="noopener"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED] transition-colors" title="Operations Coordinator Desk (opens in new tab)">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                    <span class="sidebar-label truncate">Operations Desk</span>
                </span>
                <?php if ($unassignedCount > 0): ?>
                    <span class="sidebar-badge px-1.5 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">
                        <?= $unassignedCount ?>
                    </span>
                <?php else: ?>
                    <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
                <?php endif; ?>
            </a>

            <a href="<?= url('/staff/finance') ?>" target="_blank" rel="noopener"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-sky-700 hover:bg-sky-50 transition-colors" title="Finance Ledger (opens in new tab)">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500 shrink-0"></span>
                    <span class="sidebar-label truncate">Finance Ledger</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Sidebar Footer: Pinned Profile & Logout (Shrink-0) -->
    <div class="sidebar-footer-container p-3.5 border-t border-[#E2E8F0] bg-slate-50/70 shrink-0 space-y-2.5">
        <div class="sidebar-user-row flex items-center gap-3 px-1">
            <div class="w-8 h-8 rounded-full bg-[#0F172A] text-white flex items-center justify-center font-black text-xs shrink-0 ring-2 ring-orange-200" title="<?= e($user['full_name'] ?? 'System Admin') ?>">
                <?= strtoupper(substr($user['full_name'] ?? 'AD', 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1 sidebar-label">
                <p class="text-xs font-black text-[#0F172A] truncate leading-tight">
                    <?= e($user['full_name'] ?? 'System Admin') ?>
                </p>
                <p class="text-[10px] font-semibold text-slate-400 truncate">Administrator</p>
            </div>
        </div>

        <form method="post" action="<?= url('/auth/logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="sidebar-logout-btn w-full flex items-center justify-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer" title="Logout">
                <span class="material-symbols-outlined text-[16px]">logout</span>
                <span class="sidebar-label">Logout</span>
            </button>
        </form>
    </div>
</aside>
