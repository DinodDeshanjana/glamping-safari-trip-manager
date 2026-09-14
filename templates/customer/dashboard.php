<?php
/**
 * Redesigned Customer / User Dashboard — Modern Tablet SaaS Layout
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

$hideRoleHeader = true; // Use dedicated app-style sidebar & top bar
$hideRoleFooter = true; // Use integrated dashboard footer inside right workspace
include __DIR__ . '/../layouts/header.php';

$cancellationPolicy = new \App\Services\CancellationPolicyService();

// Safe fallbacks to prevent undefined variable warnings
$summary = $summary ?? [
    'allCount' => count($bookings ?? []),
    'upcomingCount' => 0,
    'pastCount' => 0,
    'cancelledCount' => 0,
    'totalSafaris' => 0,
    'totalSpent' => 0.0,
    'totalNights' => 0,
    'nextBooking' => null,
];
$monthlyActivity = $monthlyActivity ?? [];
$loyalty = $loyalty ?? [
    'tier' => 'Bronze Safari Explorer',
    'progress' => 30,
    'nextTier' => 'Silver Trailblazer',
    'staysNeeded' => 2,
    'completed' => 0,
];

// Activity series for Chart.js
$chartLabels = array_column($monthlyActivity, 'label');
$chartNights = array_column($monthlyActivity, 'nights');
$chartSafaris = array_column($monthlyActivity, 'safaris');
$chartStays = array_column($monthlyActivity, 'stays');
$chartSpend = array_column($monthlyActivity, 'spend');
?>

<div class="flex min-h-screen bg-[#F4F6FA] text-[#0F172A] font-sans antialiased selection:bg-[#F68A1E] selection:text-white">

    <!-- =========================================================================
         1. LEFT SLIDE BAR (Desktop Sticky Top-0 Sidebar — Never Scrolls Away)
         ========================================================================= -->
    <aside id="sidebarNav"
           class="hidden lg:flex flex-col h-screen overflow-hidden w-64 xl:w-72 bg-white border-r border-[#E2E8F0] shrink-0 sticky top-0 z-40 select-none transition-all duration-300">
        
        <!-- Top Brand & Desktop Collapse Button -->
        <div class="p-4 sm:p-5 border-b border-slate-100 shrink-0 flex items-center justify-between">
            <a href="<?= url('/dashboard') ?>" class="flex items-center gap-3 group min-w-0" title="Yala Glamping Guest Portal">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center font-black text-lg shadow-md shadow-orange-500/30 group-hover:scale-105 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-[22px]">camping</span>
                </div>
                <div class="sidebar-text-label min-w-0 transition-opacity duration-200">
                    <span class="font-black text-base tracking-tight text-[#0F172A] block leading-tight truncate">Yala Glamping</span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-orange-50 text-[#C2410C] border border-orange-200/80 inline-block mt-0.5">
                        Guest Portal
                    </span>
                </div>
            </a>

            <!-- Desktop Collapse Toggle Button -->
            <button type="button" id="sidebarCollapseBtn" class="w-8 h-8 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/80 hover:border-[#FED7AA] text-slate-500 hover:text-[#C2410C] flex items-center justify-center transition-all cursor-pointer shrink-0 shadow-2xs" title="Collapse Sidebar">
                <span class="material-symbols-outlined text-[18px]" id="sidebarCollapseIcon">first_page</span>
            </button>
        </div>

        <!-- Middle Scrollable Navigation Area (Independent Hidden Scrollbar) -->
        <div class="flex-1 min-h-0 overflow-y-auto p-3.5 space-y-3.5 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
            <!-- Navigation Links -->
            <nav class="space-y-1 text-sm font-semibold">
                <span class="sidebar-text-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 mb-1">
                    My Safari Getaways
                </span>

                <!-- Home / My Bookings (Glowing Sunset Pill) -->
                <a href="<?= url('/dashboard') ?>"
                   title="My Bookings"
                   class="group relative flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-white font-black text-xs sm:text-sm transition-all duration-200 shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]">
                    <span class="material-symbols-outlined text-[20px] shrink-0">camping</span>
                    <span class="sidebar-text-label tracking-wide whitespace-nowrap">MY BOOKINGS</span>
                    <span class="sidebar-text-label ml-auto w-2 h-2 rounded-full bg-white animate-pulse"></span>
                </a>

                <!-- All Reservations -->
                <a href="<?= url('/dashboard?filter=all') ?>"
                   title="All Reservations (<?= (int) $summary['allCount'] ?>)"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group <?= $filter === 'all' ? 'text-[#C2410C] bg-[#FFF7ED]' : '' ?>">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-[#F68A1E] transition-colors shrink-0">list_alt</span>
                        <span class="sidebar-text-label truncate">All Reservations</span>
                    </div>
                    <span class="sidebar-text-label px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                        <?= (int) $summary['allCount'] ?>
                    </span>
                </a>

                <!-- Upcoming Safaris -->
                <a href="<?= url('/dashboard?filter=upcoming') ?>"
                   title="Upcoming Stays (<?= (int) $summary['upcomingCount'] ?>)"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group <?= $filter === 'upcoming' ? 'text-[#C2410C] bg-[#FFF7ED]' : '' ?>">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-sky-600 transition-colors shrink-0">event_upcoming</span>
                        <span class="sidebar-text-label truncate">Upcoming Stays</span>
                    </div>
                    <?php if ($summary['upcomingCount'] > 0): ?>
                        <span class="sidebar-text-label px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-100 text-sky-700">
                            <?= (int) $summary['upcomingCount'] ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Past Adventures -->
                <a href="<?= url('/dashboard?filter=past') ?>"
                   title="Past Adventures (<?= (int) $summary['pastCount'] ?>)"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group <?= $filter === 'past' ? 'text-[#C2410C] bg-[#FFF7ED]' : '' ?>">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-emerald-600 transition-colors shrink-0">history</span>
                        <span class="sidebar-text-label truncate">Past Adventures</span>
                    </div>
                    <span class="sidebar-text-label px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                        <?= (int) $summary['pastCount'] ?>
                    </span>
                </a>

                <!-- Cancelled -->
                <a href="<?= url('/dashboard?filter=cancelled') ?>"
                   title="Cancelled (<?= (int) $summary['cancelledCount'] ?>)"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group <?= $filter === 'cancelled' ? 'text-[#C2410C] bg-[#FFF7ED]' : '' ?>">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-rose-600 transition-colors shrink-0">cancel</span>
                        <span class="sidebar-text-label truncate">Cancelled</span>
                    </div>
                    <?php if ($summary['cancelledCount'] > 0): ?>
                        <span class="sidebar-text-label px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-600">
                            <?= (int) $summary['cancelledCount'] ?>
                        </span>
                    <?php endif; ?>
                </a>

                <div class="pt-2"></div>
                <span class="sidebar-text-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 mb-1">
                    Explore &amp; Account
                </span>

                <!-- Explore & Book Tents -->
                <a href="<?= url('/search') ?>"
                   title="Explore & Book Tents"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group">
                    <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-[#F68A1E] transition-colors shrink-0">travel_explore</span>
                    <span class="sidebar-text-label truncate">Explore &amp; Book Tents</span>
                </a>

                <!-- My Guest Profile -->
                <a href="<?= url('/profile') ?>"
                   title="My Profile"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-[#0F172A] hover:bg-slate-50 font-bold text-xs sm:text-sm transition-colors group">
                    <span class="material-symbols-outlined text-[20px] text-slate-400 group-hover:text-[#F68A1E] transition-colors shrink-0">account_circle</span>
                    <span class="sidebar-text-label truncate">My Profile</span>
                </a>
            </nav>

            <!-- Ranger Concierge Card (Hidden when sidebar is collapsed) -->
            <div class="sidebar-text-label pt-3 border-t border-slate-100">
                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-[#0F172A] to-slate-800 text-white space-y-2 shadow-xs">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">support_agent</span>
                        <span class="text-[11px] font-black uppercase tracking-wider text-[#F68A1E]">Ranger Concierge</span>
                    </div>
                    <p class="text-[11px] text-slate-300 leading-relaxed font-medium">
                        Need safari timing adjustments, jeep pairing info, or dietary requests?
                    </p>
                    <a href="tel:+94771234567" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-300 hover:text-orange-200">
                        <span>+94 (77) 123-4567</span>
                        <span class="material-symbols-outlined text-[13px]">call</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar Footer: Pinned Profile & Logout (Shrink-0) -->
        <div class="sidebar-footer-container p-3.5 border-t border-[#E2E8F0] bg-slate-50/70 shrink-0 space-y-2.5">
            <div class="sidebar-user-row flex items-center gap-3 px-1">
                <div class="w-8 h-8 rounded-full bg-[#F68A1E] text-white flex items-center justify-center font-black text-xs shrink-0 ring-2 ring-[#FED7AA]" title="<?= e(auth_user()['full_name'] ?? 'Guest') ?>">
                    <?= strtoupper(substr(auth_user()['full_name'] ?? 'GU', 0, 2)) ?>
                </div>
                <div class="sidebar-text-label min-w-0 flex-1">
                    <p class="text-xs font-black text-[#0F172A] truncate"><?= e(auth_user()['full_name'] ?? 'Guest') ?></p>
                    <p class="text-[10px] text-slate-400 truncate"><?= e(auth_user()['email'] ?? 'Member') ?></p>
                </div>
            </div>
            <div class="sidebar-text-label flex items-center gap-2 pt-0.5">
                <a href="<?= url('/profile') ?>" class="flex-1 text-center px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] text-xs font-bold transition-colors">
                    Profile
                </a>
                <form method="post" action="<?= url('/auth/logout') ?>" class="flex-1">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full text-center px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-colors cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
            <!-- Compact Logout Icon for Collapsed Mode -->
            <div class="sidebar-collapsed-logout hidden justify-center pt-1">
                <form method="post" action="<?= url('/auth/logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-8 h-8 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors cursor-pointer" title="Sign Out">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- =========================================================================
         2. MOBILE OFF-CANVAS DRAWER
         ========================================================================= -->
    <div id="mobileSidebarDrawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Mobile Navigation Drawer">
        <!-- Backdrop -->
        <div id="mobileBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300"></div>

        <!-- Drawer Panel -->
        <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white shadow-2xl flex flex-col z-10 h-full">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-md">
                        <span class="material-symbols-outlined text-[20px]">camping</span>
                    </div>
                    <div>
                        <span class="font-display font-black text-sm text-[#0F172A] block leading-tight">Yala Glamping</span>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-orange-50 text-[#C2410C] border border-orange-200">
                            Guest Portal
                        </span>
                    </div>
                </div>
                <button type="button" id="mobileMenuCloseBtn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-3.5 space-y-3">
                <nav class="space-y-1 text-sm font-semibold">
                    <div class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1">
                        My Safari Getaways
                    </div>
                    <a href="<?= url('/dashboard') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-xs text-white bg-gradient-to-r from-[#F68A1E] to-[#EA580C] shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">camping</span>
                        <span>MY BOOKINGS</span>
                    </a>
                    <a href="<?= url('/dashboard?filter=all') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[18px] text-slate-400">list_alt</span>
                            <span>All Reservations</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                            <?= (int) $summary['allCount'] ?>
                        </span>
                    </a>
                    <a href="<?= url('/dashboard?filter=upcoming') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[18px] text-slate-400">event_upcoming</span>
                            <span>Upcoming Stays</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-100 text-sky-700">
                            <?= (int) $summary['upcomingCount'] ?>
                        </span>
                    </a>
                    <a href="<?= url('/dashboard?filter=past') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[18px] text-slate-400">history</span>
                            <span>Past Adventures</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-600">
                            <?= (int) $summary['pastCount'] ?>
                        </span>
                    </a>
                    <a href="<?= url('/dashboard?filter=cancelled') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[18px] text-slate-400">cancel</span>
                            <span>Cancelled</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-600">
                            <?= (int) $summary['cancelledCount'] ?>
                        </span>
                    </a>
                    <div class="pt-2"></div>
                    <div class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1">
                        Explore &amp; Account
                    </div>
                    <a href="<?= url('/search') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="material-symbols-outlined text-[18px] text-slate-400">travel_explore</span>
                        <span>Explore &amp; Book Tents</span>
                    </a>
                    <a href="<?= url('/profile') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                        <span class="material-symbols-outlined text-[18px] text-slate-400">account_circle</span>
                        <span>My Profile</span>
                    </a>
                </nav>

                <div class="p-3.5 rounded-2xl bg-gradient-to-br from-[#0F172A] to-slate-800 text-white space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">support_agent</span>
                        <span class="text-[11px] font-black uppercase tracking-wider text-[#F68A1E]">Ranger Concierge</span>
                    </div>
                    <p class="text-[11px] text-slate-300">Need safari adjustments or custom dietary meals?</p>
                    <a href="tel:+94771234567" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-300">
                        <span>+94 (77) 123-4567</span>
                        <span class="material-symbols-outlined text-[13px]">call</span>
                    </a>
                </div>
            </div>

            <div class="p-3.5 border-t border-slate-100 bg-slate-50/80 shrink-0">
                <form method="post" action="<?= url('/auth/logout') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full text-center px-3 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-colors cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         3. MAIN WORKSPACE CONTAINER (Flexible, Natural Width Flow)
         ========================================================================= -->
    <div id="workspaceWrapper" class="flex-1 min-w-0 flex flex-col min-h-screen transition-all duration-300">

        <!-- Top Navigation Bar -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5">
            <div class="flex items-center justify-between gap-4 max-w-[1650px] mx-auto w-full">
                
                <!-- Left: Mobile Drawer Toggle & Desktop Sidebar Toggle & Search -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative">
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Search Bar -->
                    <form action="<?= url('/search') ?>" method="get" class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" name="q" placeholder="Explore safari packages, luxury tents..."
                               class="w-full pl-10 pr-9 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#F68A1E] hover:bg-[#EA580C] text-white flex items-center justify-center transition-transform hover:scale-105 shadow-2xs cursor-pointer">
                            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                        </button>
                    </form>
                </div>

                <!-- Right: Loyalty Pill, Notifications & User Menu -->
                <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                    
                    <!-- Loyalty Status Pill -->
                    <div class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200/80 shadow-2xs shrink-0 whitespace-nowrap">
                        <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                        <span class="text-[10px] font-black uppercase text-[#C2410C] tracking-wider"><?= e($loyalty['tier']) ?></span>
                        <span class="text-xs font-black text-[#C2410C]">&star; Club Member</span>
                    </div>

                    <!-- Notification Bell with Dropdown -->
                    <div class="relative notif-menu-wrapper shrink-0">
                        <button type="button" id="notifBellButton" aria-label="Notifications"
                                class="w-10 h-10 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] flex items-center justify-center text-slate-600 hover:text-[#C2410C] transition-all relative shadow-2xs cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">notifications</span>
                            <?php if ($unreadCount > 0): ?>
                                <span class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-[#F68A1E] ring-2 ring-white"></span>
                            <?php endif; ?>
                        </button>

                        <!-- Notification Dropdown Panel -->
                        <div id="notifDropdownMenu" class="hidden absolute right-0 mt-2.5 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-[#E2E8F0] z-50 overflow-hidden text-[#0F172A] transition-all">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-xs uppercase tracking-wider text-[#0F172A]">Notifications</span>
                                    <?php if ($unreadCount > 0): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                            <?= $unreadCount ?> new
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($unreadCount > 0): ?>
                                    <form method="post" action="<?= url('/notifications/read-all') ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-xs text-[#C2410C] hover:text-[#EA580C] hover:underline font-bold cursor-pointer">Mark all as read</button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <ul class="max-h-80 overflow-y-auto divide-y divide-slate-100 text-sm">
                                <?php if (empty($latestNotifications)): ?>
                                    <li class="px-4 py-8 text-slate-400 text-center text-xs">
                                        <span class="material-symbols-outlined text-3xl text-slate-300 block mb-1">notifications_off</span>
                                        No notifications yet.
                                    </li>
                                <?php else: ?>
                                    <?php foreach ($latestNotifications as $n): ?>
                                        <?php $isUnread = !(int) $n['is_read']; ?>
                                        <li class="<?= $isUnread ? 'bg-[#FFFBF5]/90 hover:bg-[#FFF7ED]' : 'hover:bg-slate-50' ?> transition-colors">
                                            <a href="<?= e(notification_url($n)) ?>" class="flex items-start gap-3 px-4 py-3">
                                                <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 <?= $isUnread ? 'bg-[#F68A1E] ring-2 ring-orange-200' : 'bg-transparent' ?>"></div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-xs leading-snug <?= $isUnread ? 'text-[#0F172A] font-bold' : 'text-slate-600 font-medium' ?>">
                                                        <?= e($n['message']) ?>
                                                    </p>
                                                    <p class="text-[10px] text-slate-400 font-medium mt-1 flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[12px]">schedule</span>
                                                        <span><?= e(format_datetime($n['created_at'])) ?></span>
                                                    </p>
                                                </div>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>

                            <div class="px-4 py-2.5 border-t border-slate-100 text-center bg-[#F8FAFC]">
                                <a href="<?= url('/notifications') ?>" class="text-xs text-[#C2410C] hover:text-[#EA580C] hover:underline font-bold">View all notifications &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative user-menu-wrapper shrink-0">
                        <button type="button" id="userMenuButton" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-[#F8FAFC] hover:bg-slate-100 border border-slate-200/90 shadow-2xs shrink-0 whitespace-nowrap cursor-pointer transition-colors">
                            <div class="w-7 h-7 rounded-full bg-[#F68A1E] text-white flex items-center justify-center font-black text-[11px] ring-2 ring-[#FED7AA]">
                                <?= strtoupper(substr(auth_user()['full_name'] ?? 'GU', 0, 2)) ?>
                            </div>
                            <span class="text-xs font-bold text-[#0F172A] hidden md:inline">
                                Hi, <?= e(explode(' ', trim(auth_user()['full_name'] ?? 'Guest'))[0]) ?>
                            </span>
                            <span class="material-symbols-outlined text-[16px] text-slate-400">expand_more</span>
                        </button>
                        <div id="userDropdownMenu" class="hidden absolute right-0 mt-2.5 w-52 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 text-sm">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <div class="font-bold text-xs text-[#0F172A] truncate"><?= e(auth_user()['full_name'] ?? 'Guest') ?></div>
                                <div class="text-[11px] text-slate-400"><?= e($loyalty['tier']) ?></div>
                            </div>
                            <a href="<?= url('/profile') ?>" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">account_circle</span>
                                <span>My Profile</span>
                            </a>
                            <a href="<?= url('/search') ?>" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[16px]">travel_explore</span>
                                <span>Book A Safari</span>
                            </a>
                            <hr class="border-slate-100 my-1">
                            <form method="post" action="<?= url('/auth/logout') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 font-bold transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">logout</span>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Primary Action Button: Book New Stay -->
                    <a href="<?= url('/search') ?>"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white text-xs font-black shadow-md shadow-orange-500/25 hover:shadow-lg transition-all hover:scale-105 active:scale-95">
                        <span class="material-symbols-outlined text-[16px]">add</span>
                        <span class="hidden sm:inline">Book New Stay</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Dashboard Content -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1650px] mx-auto w-full flex-1">
            
            <!-- Page Title & Greeting Subheader -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">My Wilderness Adventures</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-0.5">
                        Welcome back, <strong class="text-[#0F172A]"><?= e(auth_user()['full_name'] ?? 'Guest') ?></strong> &middot; Track your luxury glamping suites, game drives and itineraries
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?= url('/search') ?>" class="px-4 py-2 rounded-full text-xs font-black bg-white border border-[#E2E8F0] shadow-2xs text-[#C2410C] hover:bg-[#FFF7ED] flex items-center gap-1.5 transition-colors">
                        <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">travel_explore</span>
                        <span>Discover Yala National Park</span>
                    </a>
                </div>
            </div>

            <!-- =========================================================================
                 4. STANDARDIZED 4 LUXURY TABLET KPI SQUIRCLE CARDS
                 ========================================================================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- Card 1: Total Adventures -->
                <div class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-orange-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Adventures</span>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display"><?= (int) $summary['allCount'] ?></span>
                            <span class="text-xs font-extrabold text-slate-400">Stays</span>
                        </div>
                        <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <span class="material-symbols-outlined text-[13px]">payments</span>
                            <span><?= lkr($summary['totalSpent']) ?> Invested</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">camping</span>
                    </div>
                </div>

                <!-- Card 2: Upcoming Expeditions -->
                <a href="<?= url('/dashboard?filter=upcoming') ?>"
                   class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-sky-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-xl transition-all duration-300 flex items-center justify-between cursor-pointer">
                    <div class="min-w-0 pr-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Upcoming Expeditions</span>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-2xl sm:text-3xl font-black text-sky-600 font-display"><?= (int) $summary['upcomingCount'] ?></span>
                            <span class="text-xs font-extrabold text-slate-400">Stays</span>
                        </div>
                        <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                            <span class="material-symbols-outlined text-[13px]">calendar_today</span>
                            <span class="truncate"><?= $summary['nextBooking'] ? 'Next: ' . format_date($summary['nextBooking']['check_in']) : 'No Active Stays' ?></span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">event_upcoming</span>
                    </div>
                </a>

                <!-- Card 3: Wilderness Memories -->
                <a href="<?= url('/dashboard?filter=past') ?>"
                   class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-emerald-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-xl transition-all duration-300 flex items-center justify-between cursor-pointer">
                    <div class="min-w-0 pr-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Wilderness Memories</span>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-display"><?= (int) $summary['pastCount'] ?></span>
                            <span class="text-xs font-extrabold text-slate-400">Completed</span>
                        </div>
                        <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="material-symbols-outlined text-[13px]">explore</span>
                            <span><?= (int) $summary['totalSafaris'] ?> Safari Drives Enjoyed</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">history</span>
                    </div>
                </a>

                <!-- Card 4: Safari Explorer Club -->
                <div class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-purple-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-xl transition-all duration-300 flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Safari Club Tier</span>
                        <div class="mt-2">
                            <span class="text-base sm:text-lg font-black text-purple-700 font-display block truncate"><?= e($loyalty['tier']) ?></span>
                        </div>
                        <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                            <span class="material-symbols-outlined text-[13px]">support_agent</span>
                            <span><?= $loyalty['staysNeeded'] > 0 ? $loyalty['staysNeeded'] . ' stays to ' . $loyalty['nextTier'] : 'Top Tier VIP Status' ?></span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">military_tech</span>
                    </div>
                </div>

            </div>

            <!-- =========================================================================
                 5. ANALYTICAL CHARTS & LOYALTY PROGRESS ROW
                 ========================================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Left: Wilderness Adventure Spline Chart (8 Cols) -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col justify-between">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">timeline</span>
                                <h3 class="text-base font-black text-[#0F172A] font-display">Wilderness Journey &amp; Safari Activity</h3>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">Glamping stay nights, retreat visits, and game drive activity over the past 6 months</p>
                        </div>

                        <!-- Dual Range / Metric Switcher -->
                        <div class="flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/80 shrink-0">
                            <button type="button" id="toggleNightsBtn" onclick="switchAdventureMetric('nights')"
                                    class="px-3 py-1 rounded-lg text-xs font-bold transition-all bg-white text-[#0F172A] shadow-2xs">
                                Stay Nights
                            </button>
                            <button type="button" id="toggleSafarisBtn" onclick="switchAdventureMetric('safaris')"
                                    class="px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-[#C2410C]">
                                Safari Excursions
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic 3-Column Metric Highlights -->
                    <div class="grid grid-cols-3 gap-3 my-4 p-3.5 rounded-2xl bg-[#F8FAFC] border border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Nights</span>
                            <span id="metricTotalNights" class="text-base sm:text-lg font-black text-[#0F172A] font-display"><?= (int) $summary['totalNights'] ?> Nights</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Safari Drives</span>
                            <span id="metricTotalSafaris" class="text-base sm:text-lg font-black text-[#F68A1E] font-display"><?= (int) $summary['totalSafaris'] ?> Booked</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Completed Stays</span>
                            <span id="metricCompletedStays" class="text-base sm:text-lg font-black text-emerald-600 font-display"><?= (int) $summary['pastCount'] ?> Stays</span>
                        </div>
                    </div>

                    <!-- Spline Chart Canvas -->
                    <div class="relative w-full h-[220px] sm:h-[260px] mt-2">
                        <canvas id="customerAdventureChart"></canvas>
                    </div>
                </div>

                <!-- Right: Safari Explorer Club 180° Semi-Circular Gauge (4 Cols) -->
                <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col justify-between">
                    
                    <div class="pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-purple-600 text-[20px]">stars</span>
                            <h3 class="text-base font-black text-[#0F172A] font-display">Safari Club Status</h3>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">Your progress towards next luxury glamping perks</p>
                    </div>

                    <!-- Gauge Canvas Container -->
                    <div class="relative flex flex-col items-center justify-center my-3">
                        <div class="w-48 h-28 relative">
                            <canvas id="loyaltyGaugeChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-end pb-1 pointer-events-none">
                                <span class="text-2xl font-black text-[#0F172A] font-display"><?= (int) $loyalty['progress'] ?>%</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400"><?= e($loyalty['tier']) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Tier Perks & Ranger Hotline Callout -->
                    <div class="space-y-3 pt-2">
                        <div class="p-3 rounded-2xl bg-purple-50/60 border border-purple-100 text-xs text-purple-900 space-y-1.5">
                            <div class="font-bold flex items-center gap-1.5 text-purple-800">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                <span>Active Tier Privileges</span>
                            </div>
                            <ul class="text-[11px] text-purple-700 space-y-1 pl-1">
                                <li class="flex items-center gap-1.5">&bull; Priority 4x4 Jeep allocation on safari mornings</li>
                                <li class="flex items-center gap-1.5">&bull; Complimentary arrival sundowner refreshment</li>
                                <li class="flex items-center gap-1.5">&bull; Flexible 24h cancellation window tier</li>
                            </ul>
                        </div>

                        <div class="p-3 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-black uppercase text-[#C2410C] tracking-wider block">Concierge Hotline</span>
                                <span class="text-xs font-bold text-slate-800">+94 (77) 123-4567</span>
                            </div>
                            <a href="tel:+94771234567" class="w-8 h-8 rounded-xl bg-[#F68A1E] text-white flex items-center justify-center shadow-xs hover:bg-[#EA580C] transition-colors">
                                <span class="material-symbols-outlined text-[16px]">call</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- =========================================================================
                 6. FILTER STATUS BAR & SEGMENTED TABS
                 ========================================================================= -->
            <div class="bg-white p-3 sm:p-4 rounded-3xl border border-[#E2E8F0] shadow-2xs">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="flex items-center gap-2 px-2 text-slate-500 shrink-0">
                        <span class="material-symbols-outlined text-[20px] text-[#F68A1E]">tune</span>
                        <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Filter Reservations</span>
                    </div>

                    <!-- Wide Filter Tabs -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full lg:w-auto p-1 bg-[#F8FAFC] rounded-2xl border border-slate-200/80">
                        <a href="<?= url('/dashboard?filter=all') ?>"
                           class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'all' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                            <span class="material-symbols-outlined text-[16px]">list_alt</span>
                            <span>All (<?= (int) $summary['allCount'] ?>)</span>
                        </a>
                        <a href="<?= url('/dashboard?filter=upcoming') ?>"
                           class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                            <span class="material-symbols-outlined text-[16px]">event_upcoming</span>
                            <span>Upcoming (<?= (int) $summary['upcomingCount'] ?>)</span>
                        </a>
                        <a href="<?= url('/dashboard?filter=past') ?>"
                           class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'past' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                            <span class="material-symbols-outlined text-[16px]">history</span>
                            <span>Past Stays (<?= (int) $summary['pastCount'] ?>)</span>
                        </a>
                        <a href="<?= url('/dashboard?filter=cancelled') ?>"
                           class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'cancelled' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                            <span class="material-symbols-outlined text-[16px]">cancel</span>
                            <span>Cancelled (<?= (int) $summary['cancelledCount'] ?>)</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- =========================================================================
                 7. RESERVATIONS LIST & TABLE
                 ========================================================================= -->
            <?php if ($bookings === []): ?>
                <div class="bg-white border border-[#E2E8F0] rounded-3xl p-10 sm:p-14 text-center shadow-[0_8px_30px_rgba(15,23,42,0.02)]">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center mx-auto mb-3 shadow-2xs">
                        <span class="material-symbols-outlined text-[28px]">cottage</span>
                    </div>
                    <h3 class="text-base font-black text-[#0F172A] mb-1 font-display">
                        <?= $filter === 'all' ? 'No bookings found yet' : 'No ' . e($filter) . ' bookings found' ?>
                    </h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mb-5 leading-relaxed">Search our luxury tent inventory and plan your unforgettable wildlife adventure in Yala National Park.</p>
                    <a href="<?= url('/search') ?>" class="inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/25 hover:shadow-lg transition-all cursor-pointer hover:scale-105">
                        <span class="material-symbols-outlined text-[18px]">search</span>
                        <span>Explore Available Tents</span>
                    </a>
                </div>
            <?php else: ?>
                <!-- Desktop Table View -->
                <div class="hidden md:block bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs border-collapse">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                                <tr>
                                    <th class="px-5 py-3.5 text-left whitespace-nowrap">Reference</th>
                                    <th class="px-4 py-3.5 text-left whitespace-nowrap">Accommodation</th>
                                    <th class="px-4 py-3.5 text-left whitespace-nowrap">Stay Dates</th>
                                    <th class="px-4 py-3.5 text-left whitespace-nowrap">Guests</th>
                                    <th class="px-4 py-3.5 text-right whitespace-nowrap">Total Price</th>
                                    <th class="px-4 py-3.5 text-center whitespace-nowrap">Status</th>
                                    <th class="px-5 py-3.5 text-right whitespace-nowrap min-w-[170px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 align-middle">
                                <?php foreach ($bookings as $b): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1.5 font-mono font-bold text-[#C2410C] hover:underline">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                                                <?= e($b['booking_reference']) ?>
                                            </a>
                                        </td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="font-mono font-bold px-2 py-0.5 rounded-md bg-slate-900 text-white text-[11px] whitespace-nowrap shrink-0">
                                                    Tent <?= e($b['tent_number']) ?>
                                                </span>
                                                <span class="font-bold text-[#0F172A] whitespace-nowrap"><?= e($b['tent_type_name']) ?></span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 font-medium text-slate-600 whitespace-nowrap">
                                            <?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>
                                        </td>
                                        <td class="px-4 py-4 font-semibold text-slate-600 whitespace-nowrap">
                                            <?= (int) $b['number_of_guests'] ?> <?= (int) $b['number_of_guests'] === 1 ? 'Guest' : 'Guests' ?>
                                        </td>
                                        <td class="px-4 py-4 text-right font-black text-[#0F172A] whitespace-nowrap">
                                            <?= lkr((float) $b['total_amount']) ?>
                                        </td>
                                        <td class="px-4 py-4 text-center whitespace-nowrap">
                                            <?php $status = $b['status']; ?>
                                            <?php include __DIR__ . '/_status_badge.php'; ?>
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap min-w-[170px]">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1 px-3.5 py-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold rounded-xl text-xs shadow-xs transition-all whitespace-nowrap cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]">visibility</span>
                                                    <span>View Stay</span>
                                                </a>
                                                <?php 
                                                    $cancelPolicy = $cancellationPolicy->canCustomerCancel($b);
                                                    if ($cancelPolicy['allowed']): 
                                                ?>
                                                    <button type="button"
                                                            data-cancel-booking-id="<?= (int) $b['id'] ?>"
                                                            data-cancel-booking-ref="<?= e($b['booking_reference']) ?>"
                                                            data-cancel-booking-dates="<?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>"
                                                            data-cancel-booking-total="<?= lkr((float) $b['total_amount']) ?>"
                                                            data-cancel-policy-msg="<?= e($cancelPolicy['message']) ?>"
                                                            data-cancel-badge-class="<?= e($cancelPolicy['badge_class']) ?>"
                                                            data-cancel-refund-tier="<?= e($cancelPolicy['refund_tier']) ?>"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl text-xs border border-rose-200 transition-colors whitespace-nowrap cursor-pointer">
                                                        <span class="material-symbols-outlined text-[14px]">cancel</span>
                                                        <span>Cancel</span>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500 bg-[#F8FAFC]">
                            <span class="text-center sm:text-left font-medium">Showing <?= count($bookings) ?> of <?= $total ?> bookings</span>
                            <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5">
                                <?php if ($page > 1): ?>
                                    <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                       class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">Previous</a>
                                <?php endif; ?>
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="<?= url('/dashboard?page=' . $i . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                       class="px-3 py-1.5 rounded-xl font-bold transition-colors <?= $i === $page ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700' ?>"><?= $i ?></a>
                                <?php endfor; ?>
                                <?php if ($page < $totalPages): ?>
                                    <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                       class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">Next</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Mobile Cards View -->
                <div class="md:hidden space-y-3">
                    <?php foreach ($bookings as $b): ?>
                        <?php $cancelPolicy = $cancellationPolicy->canCustomerCancel($b); ?>
                        <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1.5 font-mono font-bold text-[#C2410C] text-xs">
                                    <span class="w-2 h-2 rounded-full bg-[#F68A1E] shrink-0"></span>
                                    <?= e($b['booking_reference']) ?>
                                </a>
                                <?php $status = $b['status']; ?>
                                <?php include __DIR__ . '/_status_badge.php'; ?>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="font-mono font-bold px-2 py-0.5 rounded-md bg-slate-900 text-white text-[11px]">Tent <?= e($b['tent_number']) ?></span>
                                <span class="font-bold text-[#0F172A] text-xs"><?= e($b['tent_type_name']) ?></span>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-xs bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100">
                                <div>
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Stay Dates</span>
                                    <span class="font-semibold text-slate-700 text-xs"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total</span>
                                    <span class="font-black text-[#0F172A] text-xs"><?= lkr((float) $b['total_amount']) ?></span>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Guests</span>
                                    <span class="font-semibold text-slate-700 text-xs"><?= (int) $b['number_of_guests'] ?> Guests</span>
                                </div>
                                <div class="text-right flex items-end justify-end">
                                    <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold rounded-xl text-xs">View Stay <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
                                </div>
                            </div>
                            <?php if ($cancelPolicy['allowed']): ?>
                                <button type="button"
                                        data-cancel-booking-id="<?= (int) $b['id'] ?>"
                                        data-cancel-booking-ref="<?= e($b['booking_reference']) ?>"
                                        data-cancel-booking-dates="<?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>"
                                        data-cancel-booking-total="<?= lkr((float) $b['total_amount']) ?>"
                                        data-cancel-policy-msg="<?= e($cancelPolicy['message']) ?>"
                                        data-cancel-badge-class="<?= e($cancelPolicy['badge_class']) ?>"
                                        data-cancel-refund-tier="<?= e($cancelPolicy['refund_tier']) ?>"
                                        class="w-full inline-flex items-center justify-center gap-1 py-2 bg-rose-50 border border-rose-200 text-rose-600 font-bold rounded-xl text-xs cursor-pointer hover:bg-rose-100 transition-colors">
                                    <span class="material-symbols-outlined text-[14px]">cancel</span>
                                    <span>Cancel Booking</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($totalPages > 1): ?>
                        <div class="flex items-center justify-between gap-2 px-1 py-2 text-xs">
                            <?php if ($page > 1): ?>
                                <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 font-bold">Previous</a>
                            <?php else: ?><span></span><?php endif; ?>
                            <span class="text-slate-500 font-medium">Page <?= $page ?> / <?= $totalPages ?></span>
                            <?php if ($page < $totalPages): ?>
                                <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 font-bold">Next</a>
                            <?php else: ?><span></span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </main>

        <!-- Integrated Clean Workspace Footer -->
        <footer class="bg-white border-t border-[#E2E8F0] px-6 py-4 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2 mt-auto">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping System</span>
                <span>&bull;</span>
                <span>Guest Adventures Portal</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span>&bull;</span>
                <a href="<?= url('/search') ?>" class="hover:text-[#F68A1E] transition-colors font-medium">Explore Safaris</a>
                <span>&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] transition-colors font-medium">Live Website &rarr;</a>
            </div>
        </footer>

    </div>
</div>

<!-- Customer Cancellation Modal -->
<div id="customer-cancel-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-lg space-y-4 relative">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">cancel</span>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Cancel Booking</h3>
                    <p class="text-xs text-slate-500 font-medium font-mono" id="modal-cancel-ref">Reference</p>
                </div>
            </div>
            <button type="button" id="modal-cancel-close-x" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Summary & Policy Notice -->
        <div class="space-y-3 text-xs">
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center text-slate-700">
                <div>
                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Stay Duration</span>
                    <span class="font-bold text-slate-800" id="modal-cancel-dates">--</span>
                </div>
                <div class="text-right">
                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Price</span>
                    <span class="font-black text-[#0F172A]" id="modal-cancel-total">--</span>
                </div>
            </div>

            <div id="modal-cancel-policy-box" class="p-3.5 rounded-2xl border text-xs font-medium space-y-1">
                <div class="font-bold flex items-center gap-1.5 text-xs">
                    <span class="material-symbols-outlined text-[16px]">info</span>
                    <span>Cancellation &amp; Refund Policy</span>
                </div>
                <p id="modal-cancel-policy-msg" class="leading-relaxed text-[11px]"></p>
            </div>
        </div>

        <form id="customer-cancel-form" method="post" action="" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="modal_cancellation_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Reason for Cancellation <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <textarea id="modal_cancellation_reason" name="cancellation_reason" rows="2"
                          class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:border-[#F68A1E] focus:ring-1 focus:ring-[#F68A1E] focus:outline-none placeholder:text-slate-400 text-slate-700 transition-colors"
                          placeholder="e.g., Change in travel plans, medical emergency, reschedule..."></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" id="modal-cancel-keep-btn"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition-colors cursor-pointer">
                    Keep Booking
                </button>
                <button type="submit" id="modal-cancel-submit-btn"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-all cursor-pointer inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>Confirm Cancellation</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     8. JAVASCRIPT: SIDEBAR COLLAPSE, MODALS, NOTIFICATIONS & CHART.JS
     ========================================================================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Collapsible Sticky Slide Bar
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed');
            sidebar.style.width = '5rem';
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed');
            sidebar.style.width = '';
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('customer_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem('customer_sidebar_collapsed') === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    // 2. Mobile Drawer
    var mobileDrawer = document.getElementById('mobileSidebarDrawer');
    var mobileOpenBtn = document.getElementById('mobileMenuOpenBtn');
    var mobileCloseBtn = document.getElementById('mobileMenuCloseBtn');
    var mobileBackdrop = document.getElementById('mobileBackdrop');

    function openMobileDrawer() {
        if (mobileDrawer) mobileDrawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileDrawer() {
        if (mobileDrawer) mobileDrawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    if (mobileOpenBtn) mobileOpenBtn.addEventListener('click', openMobileDrawer);
    if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', closeMobileDrawer);
    if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeMobileDrawer);

    // 3. Notification Dropdown Toggle
    var notifBtn = document.getElementById('notifBellButton');
    var notifMenu = document.getElementById('notifDropdownMenu');
    if (notifBtn && notifMenu) {
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            notifMenu.classList.toggle('hidden');
            var userMenu = document.getElementById('userDropdownMenu');
            if (userMenu) userMenu.classList.add('hidden');
        });
    }

    // 4. User Avatar Menu Toggle
    var userBtn = document.getElementById('userMenuButton');
    var userMenu = document.getElementById('userDropdownMenu');
    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
            if (notifMenu) notifMenu.classList.add('hidden');
        });
    }

    // Close dropdowns on outside click
    document.addEventListener('click', function (e) {
        if (notifMenu && !notifMenu.contains(e.target) && notifBtn && !notifBtn.contains(e.target)) {
            notifMenu.classList.add('hidden');
        }
        if (userMenu && !userMenu.contains(e.target) && userBtn && !userBtn.contains(e.target)) {
            userMenu.classList.add('hidden');
        }
    });

    // 5. Cancellation Modal
    var modal = document.getElementById('customer-cancel-modal');
    var form = document.getElementById('customer-cancel-form');
    var refElem = document.getElementById('modal-cancel-ref');
    var datesElem = document.getElementById('modal-cancel-dates');
    var totalElem = document.getElementById('modal-cancel-total');
    var policyBox = document.getElementById('modal-cancel-policy-box');
    var policyMsg = document.getElementById('modal-cancel-policy-msg');
    var closeX = document.getElementById('modal-cancel-close-x');
    var keepBtn = document.getElementById('modal-cancel-keep-btn');

    function closeModal() {
        if (modal) modal.classList.add('hidden');
    }

    if (closeX) closeX.addEventListener('click', closeModal);
    if (keepBtn) keepBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    document.querySelectorAll('[data-cancel-booking-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-cancel-booking-id');
            var ref = btn.getAttribute('data-cancel-booking-ref');
            var dates = btn.getAttribute('data-cancel-booking-dates');
            var total = btn.getAttribute('data-cancel-booking-total');
            var msg = btn.getAttribute('data-cancel-policy-msg');
            var badgeClass = btn.getAttribute('data-cancel-badge-class');

            if (form) form.action = '<?= url('/booking/') ?>' + id + '/cancel';
            if (refElem) refElem.textContent = ref;
            if (datesElem) datesElem.innerHTML = dates;
            if (totalElem) totalElem.textContent = total;
            if (policyMsg) policyMsg.textContent = msg;

            if (policyBox) {
                policyBox.className = 'p-3.5 rounded-2xl border text-xs font-medium space-y-1 ' + (badgeClass || 'bg-slate-50 text-slate-700 border-slate-200');
            }

            if (modal) modal.classList.remove('hidden');
        });
    });

    // 6. Chart.js: Wilderness Journey Spline Chart
    var chartCanvas = document.getElementById('customerAdventureChart');
    var adventureChart = null;

    var chartLabels = <?= json_encode($chartLabels) ?>;
    var chartNights = <?= json_encode($chartNights) ?>;
    var chartSafaris = <?= json_encode($chartSafaris) ?>;
    var currentMetric = 'nights';

    if (chartCanvas && typeof Chart !== 'undefined') {
        var ctx = chartCanvas.getContext('2d');

        var gradientOrange = ctx.createLinearGradient(0, 0, 0, 240);
        gradientOrange.addColorStop(0, 'rgba(246, 138, 30, 0.35)');
        gradientOrange.addColorStop(1, 'rgba(246, 138, 30, 0.00)');

        var gradientSky = ctx.createLinearGradient(0, 0, 0, 240);
        gradientSky.addColorStop(0, 'rgba(14, 165, 233, 0.35)');
        gradientSky.addColorStop(1, 'rgba(14, 165, 233, 0.00)');

        adventureChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Stay Nights',
                    data: chartNights,
                    borderColor: '#F68A1E',
                    backgroundColor: gradientOrange,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#F68A1E',
                    pointBorderWidth: 2.5,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#F68A1E',
                    pointHoverBorderColor: '#FFFFFF',
                    pointHoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FED7AA',
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 12, weight: 'bold' },
                        padding: 10,
                        cornerRadius: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                var val = context.parsed.y || 0;
                                return currentMetric === 'nights' ? (val + ' Stay Night' + (val === 1 ? '' : 's')) : (val + ' Safari Drive' + (val === 1 ? '' : 's'));
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#94A3B8',
                            font: { size: 11, weight: '600' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(226, 232, 240, 0.7)',
                            drawBorder: false
                        },
                        ticks: {
                            stepSize: 1,
                            color: '#94A3B8',
                            font: { size: 11, weight: '600' }
                        }
                    }
                }
            }
        });

        window.switchAdventureMetric = function (metric) {
            currentMetric = metric;
            var toggleNightsBtn = document.getElementById('toggleNightsBtn');
            var toggleSafarisBtn = document.getElementById('toggleSafarisBtn');

            if (metric === 'nights') {
                if (toggleNightsBtn) {
                    toggleNightsBtn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all bg-white text-[#0F172A] shadow-2xs';
                }
                if (toggleSafarisBtn) {
                    toggleSafarisBtn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-[#C2410C]';
                }
                adventureChart.data.datasets[0].label = 'Stay Nights';
                adventureChart.data.datasets[0].data = chartNights;
                adventureChart.data.datasets[0].borderColor = '#F68A1E';
                adventureChart.data.datasets[0].backgroundColor = gradientOrange;
                adventureChart.data.datasets[0].pointBorderColor = '#F68A1E';
                adventureChart.data.datasets[0].pointHoverBackgroundColor = '#F68A1E';
            } else {
                if (toggleNightsBtn) {
                    toggleNightsBtn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-[#C2410C]';
                }
                if (toggleSafarisBtn) {
                    toggleSafarisBtn.className = 'px-3 py-1 rounded-lg text-xs font-bold transition-all bg-white text-sky-700 shadow-2xs';
                }
                adventureChart.data.datasets[0].label = 'Safari Excursions';
                adventureChart.data.datasets[0].data = chartSafaris;
                adventureChart.data.datasets[0].borderColor = '#0284C7';
                adventureChart.data.datasets[0].backgroundColor = gradientSky;
                adventureChart.data.datasets[0].pointBorderColor = '#0284C7';
                adventureChart.data.datasets[0].pointHoverBackgroundColor = '#0284C7';
            }
            adventureChart.update();
        };
    }

    // 7. Chart.js: 180° Semi-Circular Safari Club Loyalty Gauge
    var gaugeCanvas = document.getElementById('loyaltyGaugeChart');
    if (gaugeCanvas && typeof Chart !== 'undefined') {
        var gCtx = gaugeCanvas.getContext('2d');
        var progressVal = Math.min(100, Math.max(0, <?= (int) $loyalty['progress'] ?>));
        var remainingVal = 100 - progressVal;

        new Chart(gCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [progressVal, remainingVal],
                    backgroundColor: ['#9333EA', '#F1F5F9'],
                    borderWidth: 0,
                    circumference: 180,
                    rotation: -90,
                    borderRadius: [10, 10]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: false }
                }
            }
        });
    }
});
</script>

<style>
/* Pinned Sticky Sidebar: Stays firmly in view during scroll */
#sidebarNav {
    position: sticky !important;
    top: 0 !important;
    height: 100vh !important;
    max-height: 100vh !important;
}

/* Collapsed state styles for sidebar */
#sidebarNav.is-collapsed {
    width: 5rem !important;
}
#sidebarNav.is-collapsed .sidebar-text-label {
    display: none !important;
}
#sidebarNav.is-collapsed nav a {
    justify-content: center !important;
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
}
#sidebarNav.is-collapsed > div:first-child {
    padding: 1rem 0.5rem !important;
    justify-content: center !important;
}
#sidebarNav.is-collapsed #sidebarCollapseBtn {
    display: none !important;
}
#sidebarNav.is-collapsed .sidebar-footer-container {
    padding: 0.75rem 0.5rem !important;
}
#sidebarNav.is-collapsed .sidebar-user-row {
    justify-content: center !important;
    padding: 0 !important;
}
#sidebarNav.is-collapsed .sidebar-collapsed-logout {
    display: flex !important;
}
</style>

<?php include __DIR__ . '/../layouts/footer.php'; ?>