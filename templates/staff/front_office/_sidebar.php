<?php
/**
 * Shared Front Office Left Sidebar Navigation
 * Primary Brand Color: #F68A1E (Sunset Orange)
 * Complementary Palette: Slate (#0F172A), Emerald (#10B981), Soft Canvas (#F8FAFC)
 */

$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isFoActive = static function (string $target) use ($currentPath): bool {
    if ($target === '/staff/front_office') {
        return $currentPath === '/staff/front_office' || $currentPath === '/staff/front_office/';
    }
    return $currentPath === $target || str_starts_with($currentPath, $target . '/') || str_starts_with($currentPath, $target . '?');
};

$arrivalsCount = $arrivalsCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::checkedInToday()) : 0);
$departuresCount = $departuresCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::checkedOutToday()) : 0);
$inHouseCount = $inHouseCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::inHouse()) : 0);
$safarisTodayCount = $safarisTodayCount ?? (class_exists(\App\Models\Safari::class) ? count(\App\Models\Safari::scheduleForDate(date('Y-m-d'))) : 0);
?>

<aside id="sidebarNav" class="hidden lg:flex flex-col h-screen overflow-hidden w-64 xl:w-72 bg-white border-r border-[#E2E8F0] shrink-0 sticky top-0 z-40 select-none">
    <!-- Pinned Brand / Logo Header -->
    <div class="p-4 sm:p-5 border-b border-slate-100 shrink-0">
        <div id="sidebarHeaderRow" class="flex items-center justify-between">
            <a href="<?= url('/staff/front_office') ?>" class="flex items-center gap-3 group min-w-0" id="sidebarBrandLink" title="Yala Glamping Front Desk">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-white">desk</span>
                </div>
                <div class="sidebar-brand-text min-w-0 transition-opacity">
                    <div class="font-display font-black text-base tracking-tight text-[#0F172A] leading-none truncate">
                        Yala Glamping
                    </div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 inline-block mt-1">
                        Front Desk
                    </span>
                </div>
            </a>

            <!-- Collapse / Back Icon Button -->
            <button type="button" id="sidebarCollapseBtn" class="w-8 h-8 rounded-full border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-700 transition-all cursor-pointer shrink-0" title="Toggle Sidebar">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>
        </div>
    </div>

    <!-- Scrollable Navigation Area (Hidden Native Scrollbar) -->
    <div class="flex-1 min-h-0 overflow-y-auto p-3.5 space-y-3.5 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden sidebar-scroll-area">
        <!-- Primary Navigation Links -->
        <nav class="space-y-1 text-sm font-semibold">
            <div class="sidebar-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 mb-1">
                Front Office Desk
            </div>

            <!-- Home / Front Office Dashboard -->
            <?php $activeHome = $isFoActive('/staff/front_office'); ?>
            <a href="<?= url('/staff/front_office') ?>"
               class="sidebar-nav-link group relative flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-black text-xs sm:text-sm transition-all duration-200 <?= $activeHome ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Front Office Dashboard">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeHome ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">desk</span>
                    <span class="tracking-wide sidebar-label">HOME</span>
                </div>
                <?php if ($activeHome): ?>
                    <span class="sidebar-badge ml-auto w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <?php endif; ?>
            </a>

            <!-- Arrivals Roster -->
            <?php $activeArrivals = $isFoActive('/staff/front_office/arrivals'); ?>
            <a href="<?= url('/staff/front_office/arrivals') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeArrivals ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Arrivals Roster">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeArrivals ? 'text-white' : 'text-slate-400 group-hover:text-emerald-600' ?>">flight_land</span>
                    <span class="sidebar-label truncate">Arrivals Roster</span>
                </div>
                <?php if ($arrivalsCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeArrivals ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-700' ?>">
                        <?= $arrivalsCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Departures -->
            <?php $activeDepartures = $isFoActive('/staff/front_office/departures'); ?>
            <a href="<?= url('/staff/front_office/departures') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeDepartures ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Departures">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeDepartures ? 'text-white' : 'text-slate-400 group-hover:text-[#C2410C]' ?>">flight_takeoff</span>
                    <span class="sidebar-label truncate">Departures</span>
                </div>
                <?php if ($departuresCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeDepartures ? 'bg-white/25 text-white' : 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' ?>">
                        <?= $departuresCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- In-House Guests -->
            <?php $activeInHouse = $isFoActive('/staff/front_office/in-house'); ?>
            <a href="<?= url('/staff/front_office/in-house') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeInHouse ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="In-House Guests">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeInHouse ? 'text-white' : 'text-slate-400 group-hover:text-sky-600' ?>">bed</span>
                    <span class="sidebar-label truncate">In-House Guests</span>
                </div>
                <?php if ($inHouseCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeInHouse ? 'bg-white/25 text-white' : 'bg-sky-100 text-sky-700' ?>">
                        <?= $inHouseCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Tent PMS Matrix -->
            <?php $activeTentStatus = $isFoActive('/staff/front_office/tent-status'); ?>
            <a href="<?= url('/staff/front_office/tent-status') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeTentStatus ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Tent PMS Matrix">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeTentStatus ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">cottage</span>
                    <span class="sidebar-label truncate">Tent PMS Matrix</span>
                </div>
            </a>

            <!-- Safari Schedule -->
            <?php $activeSafaris = $isFoActive('/staff/front_office/safari-schedule'); ?>
            <a href="<?= url('/staff/front_office/safari-schedule') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeSafaris ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Safari Schedule">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeSafaris ? 'text-white' : 'text-slate-400 group-hover:text-emerald-600' ?>">pets</span>
                    <span class="sidebar-label truncate">Safari Schedule</span>
                </div>
                <?php if ($safarisTodayCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activeSafaris ? 'bg-white/25 text-white' : 'bg-slate-100 text-slate-600' ?>">
                        <?= $safarisTodayCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Walk-In Booking -->
            <?php $activeWalkin = $isFoActive('/staff/front_office/walkin'); ?>
            <a href="<?= url('/staff/front_office/walkin') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeWalkin ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="New Walk-In Booking">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeWalkin ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">person_add</span>
                    <span class="sidebar-label truncate">New Walk-In</span>
                </div>
            </a>

            <!-- Shift Audit Reports -->
            <?php $activeReports = $isFoActive('/staff/front_office/reports'); ?>
            <a href="<?= url('/staff/front_office/reports') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeReports ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Shift Audit Reports">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeReports ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">monitoring</span>
                    <span class="sidebar-label truncate">Shift Audit Reports</span>
                </div>
            </a>

            <!-- Search Booking -->
            <?php $activeSearch = $isFoActive('/staff/front_office/search'); ?>
            <a href="<?= url('/staff/front_office/search') ?>"
               class="sidebar-nav-link flex items-center gap-3 px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeSearch ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Search Booking">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeSearch ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">search</span>
                    <span class="sidebar-label truncate">Search Booking</span>
                </div>
            </a>
        </nav>

        <!-- Other Resort Desks -->
        <div class="pt-3 border-t border-slate-100 space-y-1">
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 sidebar-label">
                Other Desks
            </span>
            
            <a href="<?= url('/staff/operations_coordinator') ?>"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED] transition-colors" title="Safari Dispatch">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                    <span class="sidebar-label truncate">Safari Dispatch</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>

            <a href="<?= url('/staff/finance') ?>"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-sky-700 hover:bg-sky-50 transition-colors" title="Finance Ledger">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500 shrink-0"></span>
                    <span class="sidebar-label truncate">Finance Ledger</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>

            <?php if (($user['role'] ?? '') === 'System Administrator'): ?>
                <a href="<?= url('/admin') ?>"
                   class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-700 hover:bg-purple-50 transition-colors" title="Admin Console">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500 shrink-0"></span>
                        <span class="sidebar-label truncate">Admin Console</span>
                    </span>
                    <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar Footer: Pinned Profile & Logout (Shrink-0) -->
    <div class="sidebar-footer-container p-3.5 border-t border-[#E2E8F0] bg-slate-50/70 shrink-0 space-y-2.5">
        <div class="sidebar-user-row flex items-center gap-3 px-1">
            <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-black text-xs shrink-0 ring-2 ring-emerald-200" title="<?= e($user['full_name'] ?? 'Front Officer') ?>">
                <?= strtoupper(substr($user['full_name'] ?? 'FO', 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1 sidebar-label">
                <p class="text-xs font-black text-[#0F172A] truncate leading-tight">
                    <?= e($user['full_name'] ?? 'Front Officer') ?>
                </p>
                <p class="text-[10px] font-semibold text-slate-400 truncate">Front Office Officer</p>
            </div>
        </div>

        <div class="sidebar-footer-buttons flex items-center gap-2 pt-0.5">
            <a href="<?= url('/profile') ?>" class="sidebar-label flex-1 text-center px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] text-xs font-bold transition-colors">
                Profile
            </a>
            <form method="post" action="<?= url('/auth/logout') ?>" class="flex-1 m-0">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-logout-btn w-full flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-colors cursor-pointer" title="Logout">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span class="sidebar-label">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>
