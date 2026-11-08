<?php
/**
 * Redesigned Admin Dashboard — Inspired by Modern Sales Analytics Tablet Design
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

$hideAdminHeader = true; // Use dedicated app-style sidebar & top bar
$hideAdminFooter = true; // Use integrated dashboard footer inside right workspace
include __DIR__ . '/../layouts/header.php';

$statusBadgeClasses = static function (string $status): string {
    $map = [
        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80 font-bold',
        'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200/80 font-bold',
        'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA] font-bold',
        'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200/80 font-bold',
        'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200/80 font-bold',
        'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200/80 font-bold',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/80 font-bold',
        'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200 font-medium',
        'completed' => 'bg-slate-100 text-slate-700 border-slate-200 font-medium',
    ];
    return $map[$status] ?? 'bg-slate-50 text-slate-700 border-slate-200 font-medium';
};

$totalTentInventory = (int) ($tentCount ?? count($physicalTents ?? []));
$availableTents = (int) ($tentStatusCounts['available'] ?? 0);
$occupiedTents = (int) ($tentStatusCounts['occupied'] ?? 0);
$reservedTents = (int) ($tentStatusCounts['reserved'] ?? 0);
$maintenanceTents = (int) ($tentStatusCounts['maintenance'] ?? 0);

$totalRevenueVal = (float) ($totalVerifiedRevenue ?? ($stats['revenue'] ?? ($stats['total_revenue'] ?? 0)));
$currentMonthRevVal = (float) ($currentMonthRevenue ?? ($monthlyRevenue[0]['total'] ?? $totalRevenueVal));
$confirmedBookingsCount = (int) ($stats['confirmed'] ?? ($stats['confirmed_bookings'] ?? 0));
$totalBookingsCount = (int) ($stats['total_bookings'] ?? 0);

$staleCount = is_array($stalePayments ?? null) ? count($stalePayments) : (int) ($pendingStalePaymentsCount ?? 0);
$arrivalsCount = is_array($arrivalsToday ?? null) ? count($arrivalsToday) : (int) ($todayArrivals ?? 0);
$departuresCount = is_array($departuresToday ?? null) ? count($departuresToday) : (int) ($todayDepartures ?? 0);
$unassignedCount = is_array($unassignedSafarisList ?? null) ? count($unassignedSafarisList) : (int) ($unassignedSafaris ?? 0);
$pendingSlipsCount = is_array($pendingSlips ?? null) ? count($pendingSlips) : 0;
$inHouseGuestsEstimate = (int) ($inHouseGuestCount ?? 0);

$monthlyRevenue = $monthlyRevenue ?? [];
$monthlyBookings = $monthlyBookings ?? [];
$sixMonthTotalRevenue = (float) array_sum(array_column($monthlyRevenue, 'total'));
$sixMonthTotalBookings = (int) array_sum(array_column($monthlyBookings, 'total_bookings'));
$sixMonthConfirmedBookings = (int) array_sum(array_column($monthlyBookings, 'confirmed_bookings'));
$sixMonthAvgRevenue = count($monthlyRevenue) > 0 ? ($sixMonthTotalRevenue / count($monthlyRevenue)) : 0.0;
$isNewRevenueThisMonth = (float) ($lastMonthRevenue ?? 0) <= 0.0 && $currentMonthRevVal > 0;

$peakRevenueMonth = null;
$peakRevenueVal = 0.0;
foreach ($monthlyRevenue as $mr) {
    if ((float) ($mr['total'] ?? 0) >= $peakRevenueVal && (float) ($mr['total'] ?? 0) > 0) {
        $peakRevenueVal = (float) $mr['total'];
        $peakRevenueMonth = $mr['label'] ?? ($mr['full_label'] ?? '');
    }
}

$peakBookingsMonth = null;
$peakBookingsVal = 0;
foreach ($monthlyBookings as $mb) {
    if ((int) ($mb['total_bookings'] ?? 0) >= $peakBookingsVal && (int) ($mb['total_bookings'] ?? 0) > 0) {
        $peakBookingsVal = (int) $mb['total_bookings'];
        $peakBookingsMonth = $mb['label'] ?? ($mb['full_label'] ?? '');
    }
}
$sixMonthAvgBookings = count($monthlyBookings) > 0 ? round($sixMonthTotalBookings / count($monthlyBookings), 1) : 0.0;
?>

<style>
/* Collapsible Left Navigation Bar */
#sidebarNav {
    transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    will-change: width;
}
#sidebarNav.is-collapsed {
    width: 5rem !important; /* 80px */
}
#sidebarNav.is-collapsed .sidebar-label,
#sidebarNav.is-collapsed .sidebar-brand-text,
#sidebarNav.is-collapsed .sidebar-badge,
#sidebarNav.is-collapsed .sidebar-section-header,
#sidebarNav.is-collapsed .sidebar-desk-arrow {
    display: none !important;
}
#sidebarNav.is-collapsed .sidebar-collapsed-divider {
    display: block !important;
    margin: 0.5rem auto !important;
    width: 2rem !important;
    border-color: #E2E8F0 !important;
}
#sidebarNav.is-collapsed #sidebarHeaderRow {
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.625rem !important;
    padding: 1rem 0.5rem !important;
}
#sidebarNav.is-collapsed #sidebarCollapseBtn {
    transform: rotate(180deg);
}
#sidebarNav.is-collapsed .sidebar-scroll-area {
    padding-left: 0.75rem !important;
    padding-right: 0.75rem !important;
}
#sidebarNav.is-collapsed .sidebar-nav-link {
    width: 2.75rem !important; /* 44px */
    height: 2.75rem !important; /* 44px */
    padding: 0 !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-top: 0.25rem !important;
    margin-bottom: 0.25rem !important;
    justify-content: center !important;
    align-items: center !important;
    display: flex !important;
    border-radius: 1rem !important;
}
#sidebarNav.is-collapsed .sidebar-nav-link > div {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100% !important;
    height: 100% !important;
    gap: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}
#sidebarNav.is-collapsed .sidebar-nav-link .material-symbols-outlined {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    text-align: center !important;
    margin: 0 auto !important;
    font-size: 20px !important;
}
#sidebarNav.is-collapsed .sidebar-desk-link {
    width: 2.5rem !important;
    height: 2.5rem !important;
    padding: 0 !important;
    margin-left: auto !important;
    margin-right: auto !important;
    margin-top: 0.25rem !important;
    margin-bottom: 0.25rem !important;
    justify-content: center !important;
    align-items: center !important;
    display: flex !important;
    border-radius: 0.75rem !important;
}
#sidebarNav.is-collapsed .sidebar-desk-link > span:first-child {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 100% !important;
    margin: 0 auto !important;
}
#sidebarNav.is-collapsed .sidebar-footer-container {
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
}
#sidebarNav.is-collapsed .sidebar-user-row {
    justify-content: center !important;
    padding: 0 !important;
}
#sidebarNav.is-collapsed .sidebar-logout-btn {
    width: 2.25rem !important;
    height: 2.25rem !important;
    padding: 0 !important;
    margin-left: auto !important;
    margin-right: auto !important;
    border-radius: 0.75rem !important;
}
</style>

<div class="min-h-screen bg-[#F4F6FA] flex antialiased selection:bg-[#F68A1E] selection:text-white">

    <!-- =========================================================================
         LEFT SIDEBAR NAVIGATION (Matching Reference Design)
         ========================================================================= -->
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <!-- =========================================================================
         MAIN APPLICATION WORKSPACE (Top Bar + Main Dashboard)
         ========================================================================= -->
    <div class="flex-1 min-w-0 flex flex-col">

        <!-- Top Navigation Bar (Matching Capsule Search, Balance Pill & User Chip) -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5">
            <div class="flex items-center justify-between gap-4 max-w-[1600px] mx-auto">
                
                <!-- Left: Mobile Toggle, Desktop Toggle & Capsule Search Bar -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative" id="headerSearchArea">
                    <!-- Mobile Drawer Toggle -->
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <!-- Desktop Sidebar Toggle Button -->
                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Capsule Search Bar (like reference image) -->
                    <form action="<?= url('/admin/bookings') ?>" method="get" id="adminSearchForm" class="relative w-full flex items-center">
                        <button type="submit" class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#F68A1E] text-[18px] transition-colors cursor-pointer" title="Search Bookings">search</button>
                        <input type="text" name="q" id="adminSearchInput" autocomplete="off" placeholder="Search bookings, guests, tents... (Press Enter)"
                               class="w-full pl-10 pr-9 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#F68A1E] hover:bg-[#EA580C] text-white flex items-center justify-center transition-transform hover:scale-105 shadow-2xs cursor-pointer" title="Submit Search">
                            <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                        </button>
                    </form>

                    <!-- Instant Live Search Dropdown -->
                    <div id="adminSearchDropdown" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-[#E2E8F0] z-50 overflow-hidden text-xs">
                        <div class="px-3.5 py-2 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-400">
                            <span>Matching Bookings</span>
                            <span id="adminSearchCount" class="text-[#F68A1E] font-black"></span>
                        </div>
                        <div id="adminSearchList" class="max-h-60 overflow-y-auto divide-y divide-slate-100"></div>
                        <div class="p-2.5 text-center bg-slate-50 border-t border-slate-100">
                            <a id="adminSearchViewAll" href="<?= url('/admin/bookings') ?>" class="text-xs font-bold text-[#C2410C] hover:underline inline-flex items-center gap-1">
                                <span>View all results in All Guest Bookings &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Bell Notification Popup, Net Revenue Pill & User Chip -->
                <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                    
                    <!-- Notification Bell with Interactive Popup Panel -->
                    <div class="relative notif-menu-wrapper shrink-0">
                        <button type="button" id="notifBellButton" aria-label="Notifications"
                                class="w-10 h-10 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] flex items-center justify-center text-slate-600 hover:text-[#C2410C] transition-all relative shadow-2xs cursor-pointer"
                                title="Notifications">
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
                                            <a href="<?= e(notification_url($n)) ?>"
                                               class="flex items-start gap-3 px-4 py-3">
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

                    <!-- Verified Revenue Balance Pill -->
                    <a href="<?= url('/admin/revenue') ?>" class="hidden sm:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FAF5FF] hover:bg-purple-100 border border-purple-200 shadow-2xs shrink-0 whitespace-nowrap transition-colors" title="Open the verified revenue report">
                        <span class="text-[10px] font-black uppercase text-purple-600 tracking-wider">Revenue</span>
                        <span class="text-xs font-black font-mono text-purple-800"><?= lkr($totalRevenueVal) ?></span>
                    </a>

                    <!-- User Profile Dropdown -->
                    <div class="relative user-menu-wrapper shrink-0">
                        <button type="button" id="userMenuButton" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-[#F8FAFC] hover:bg-slate-100 border border-slate-200/90 shadow-2xs shrink-0 whitespace-nowrap cursor-pointer transition-colors" title="Account Menu">
                            <div class="w-7 h-7 rounded-full bg-[#F68A1E] text-white flex items-center justify-center font-black text-[11px] ring-2 ring-[#FED7AA]">
                                <?= strtoupper(substr($user['full_name'] ?? 'AD', 0, 2)) ?>
                            </div>
                            <span class="text-xs font-bold text-[#0F172A] hidden md:inline">
                                Hi, <?= e(explode(' ', trim($user['full_name'] ?? 'Admin'))[0]) ?>
                            </span>
                            <span class="material-symbols-outlined text-[16px] text-slate-400">expand_more</span>
                        </button>
                        <div id="userDropdownMenu" class="hidden absolute right-0 mt-2.5 w-52 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 text-sm">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <div class="font-bold text-xs text-[#0F172A] truncate"><?= e($user['full_name'] ?? 'Admin') ?></div>
                                <div class="text-[11px] text-slate-400">System Administrator</div>
                            </div>
                            <a href="<?= url('/profile') ?>" class="flex items-center gap-2.5 px-4 py-2 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-semibold text-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]">account_circle</span> My Profile
                            </a>
                            <hr class="border-slate-100 my-1">
                            <form method="post" action="<?= url('/auth/logout') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2 hover:bg-rose-50 text-rose-600 font-bold text-xs transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">logout</span> Logout
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- "+ New Walk-In" Primary Action Button -->
                    <a href="<?= url('/staff/front_office/walkin') ?>" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        <span class="hidden sm:inline">New Walk-In</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- =========================================================================
             DASHBOARD CONTENT CANVAS
             ========================================================================= -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1600px] mx-auto w-full">

            <!-- Section 1: Page Header with Badge, Period Selector & Download CTA -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <!-- Left Title with Purple/Amber Icon Badge (Matches Reference Image) -->
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-purple-500/25 shrink-0">
                        <span class="material-symbols-outlined text-[24px]">dashboard</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">Dashboard</h1>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live System
                            </span>
                        </div>
                        <p class="text-xs font-semibold text-slate-400 mt-0.5">
                            <?= e(format_date(date('Y-m-d'))) ?> &bull; Yala Glamping Operations Console
                        </p>
                    </div>
                </div>

                <!-- Right Action Controls: Report Preview & Download -->
                <div class="flex items-center gap-2.5">
                    <a href="<?= url('/admin/reports') ?>"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-white hover:bg-slate-50 text-[#0F172A] border border-[#E2E8F0] font-bold text-xs transition-all"
                       title="Preview the operational report">
                        <span class="material-symbols-outlined text-[18px] text-slate-500">visibility</span>
                        <span class="hidden sm:inline">View Report</span>
                    </a>
                    <!-- Download Report Pill (Green Glowing Button from Reference Image) -->
                    <a href="<?= url('/admin/reports/export') ?>"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-black text-xs shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/35 hover:scale-[1.02] active:scale-95 transition-all"
                       title="Download the operational report as CSV">
                        <span class="material-symbols-outlined text-[18px]">cloud_download</span>
                        <span>Download Report</span>
                    </a>
                </div>
            </div>

            <!-- =========================================================================
                 Section 2: Key Metric KPI Cards (Top 4 Cards in Reference Style)
                 ========================================================================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- Card 1: Total Verified Revenue -->
                <a href="<?= url('/admin/revenue') ?>" class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-orange-200 transition-all cursor-pointer block" title="View verified revenue report">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Verified Revenue</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1 truncate" title="<?= lkr($totalRevenueVal) ?>">
                            <?= lkr($totalRevenueVal) ?>
                        </h3>
                        <?php if ($revenueGrowthPercent !== null): ?>
                            <?php if ($revenueGrowthPercent > 0): ?>
                                <?php if ($isNewRevenueThisMonth): ?>
                                    <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                        <span class="material-symbols-outlined text-[13px]">fiber_new</span>
                                        <span>New this month</span>
                                    </div>
                                <?php else: ?>
                                    <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                        <span>&uarr;</span>
                                        <span>+<?= $revenueGrowthPercent ?>% MoM</span>
                                    </div>
                                <?php endif; ?>
                            <?php elseif ($revenueGrowthPercent < 0): ?>
                                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                                    <span>&darr;</span>
                                    <span><?= $revenueGrowthPercent ?>% MoM</span>
                                </div>
                            <?php else: ?>
                                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full border border-slate-200">
                                    <span>0.0% MoM</span>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                <span>Verified Ledger</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
                    </div>
                </a>

                <!-- Card 2: Today's Guest Flow & In-House -->
                <a href="<?= url('/admin/in-house') ?>" class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-indigo-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">In-House Guests</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= $inHouseGuestsEstimate ?> <span class="text-xs font-bold text-slate-400">Residents</span>
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                            <span><?= $arrivalsCount ?> In</span>
                            <span>&bull;</span>
                            <span><?= $departuresCount ?> Out</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">groups</span>
                    </div>
                </a>

                <!-- Card 3: All Guest Bookings -->
                <a href="<?= url('/admin/bookings') ?>" class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-teal-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">All Guest Bookings</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= $totalBookingsCount ?>
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span>&uarr;</span>
                            <span><?= $confirmedBookingsCount ?> Confirmed</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-teal-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                    </div>
                </a>

                <!-- Card 4: Suite Occupancy Rate -->
                <a href="#tentCardsContainer" onclick="var el=document.getElementById('tentCardsContainer'); if(el){ el.scrollIntoView({behavior:'smooth'}); return false; }" class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-purple-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Suite Occupancy</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= $occupancyRate ?>%
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">
                            <span><?= $availableTents ?> of <?= $totalTentInventory ?> Available</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-purple-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">hotel</span>
                    </div>
                </a>

            </div>

            <!-- =========================================================================
                 Section 3: Middle Bento Grid — Live Revenue & Occupancy Analytics
                 Left: Performance & Revenue Trend Wave Chart (~62% width)
                 Right: Operations Dispatch Hub + Suite Occupancy Radial Gauge (~38% width)
                 ========================================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                
                <!-- Left Panel: Performance & Revenue Flow Spline Chart (Col 8) -->
                <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E2E8F0] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-6">
                    
                    <!-- Sub-header with Title & "View Report" Pill -->
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-black text-[#0F172A] font-display">Revenue &amp; Booking Analytics</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Verified payment receipts &amp; reservation flow across the last 6 months</p>
                        </div>
                        <a href="<?= url('/admin/bookings') ?>"
                           class="px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-[#FFF7ED] text-slate-600 hover:text-[#C2410C] font-bold text-xs border border-slate-200/80 transition-colors">
                            View All Bookings &rarr;
                        </a>
                    </div>

                    <!-- Highlight Counter Metric -->
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-orange-50 text-[#F68A1E] flex items-center justify-center border border-orange-200/70">
                                <span class="material-symbols-outlined text-[22px]">payments</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">6-Month Verified Revenue</span>
                                <div class="text-2xl font-black text-[#0F172A] font-display">
                                    <?= lkr($sixMonthTotalRevenue) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Real Data Badges -->
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span><?= $sixMonthTotalBookings ?> Total Bookings</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
                                <span><?= $sixMonthConfirmedBookings ?> Confirmed</span>
                            </span>
                        </div>
                    </div>

                    <!-- Spline Wave Chart Header: Dynamic Mode Indicator & Switcher Buttons -->
                    <div class="pt-2 flex items-center justify-between flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]" id="chartActiveColorDot"></span>
                            <span class="text-xs font-black text-slate-700 uppercase tracking-wider" id="chartViewTitle">
                                Monthly Verified Revenue (LKR)
                            </span>
                        </div>
                        
                        <!-- Toggle Buttons -->
                        <div class="inline-flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1">
                            <button type="button" id="btnModeRevenue"
                                    class="px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer">
                                Revenue (LKR)
                            </button>
                            <button type="button" id="btnModeBookings"
                                    class="px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer">
                                Bookings Volume
                            </button>
                        </div>
                    </div>

                    <!-- Spline Line Wave Chart Canvas -->
                    <div class="h-64 relative w-full">
                        <canvas id="splineSessionsChart"></canvas>
                    </div>

                    <!-- 3-Column Analytics Summary Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryPeriodTotalLabel">Period Total</span>
                            <span class="text-xs font-black text-[#0F172A] block mt-0.5" id="summaryPeriodTotal">
                                <?= lkr($sixMonthTotalRevenue) ?>
                            </span>
                            <span class="text-[10px] font-medium text-slate-400" id="summaryPeriodTotalSub">Verified cash inflow</span>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryPeriodAvgLabel">Monthly Average</span>
                            <span class="text-xs font-black text-[#0F172A] block mt-0.5" id="summaryPeriodAvg">
                                <?= lkr($sixMonthAvgRevenue) ?>/mo
                            </span>
                            <span class="text-[10px] font-medium text-slate-400" id="summaryPeriodAvgSub">Across 6 recorded months</span>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryPeriodPeakLabel">Peak Month</span>
                            <span class="text-xs font-black text-[#0F172A] block mt-0.5" id="summaryPeriodPeak">
                                <?= $peakRevenueMonth ? e($peakRevenueMonth) . ' (' . lkr($peakRevenueVal) . ')' : 'No Peak Yet' ?>
                            </span>
                            <span class="text-[10px] font-medium text-slate-400" id="summaryPeriodPeakSub">Highest grossing cycle</span>
                        </div>
                    </div>

                </div>

                <!-- Right Column: Quick Dispatch Callout + Suite Occupancy Radial Gauge (Col 4) -->
                <div class="lg:col-span-4 space-y-5">
                    
                    <!-- Top Card: Quick Operations Callout -->
                    <div class="bg-white rounded-3xl border border-[#E2E8F0] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-4 overflow-hidden relative">
                        <div class="space-y-2.5 z-10 max-w-[65%]">
                            <span class="text-[10px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200 inline-block">
                                Safari Dispatch
                            </span>
                            <h3 class="text-sm font-black text-[#0F172A] font-display">Need Action?</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                <?= $unassignedCount > 0 ? $unassignedCount . ' safaris need driver assignment.' : 'All safari tours are assigned and on schedule.' ?>
                            </p>
                            <a href="<?= url('/admin/dispatch') ?>"
                               class="inline-block px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 font-black text-xs shadow-md shadow-amber-400/25 transition-all">
                                Open Dispatch &rarr;
                            </a>
                        </div>

                        <!-- 3D Upward Arrow Graphic -->
                        <div class="shrink-0 flex items-center justify-center">
                            <svg class="w-24 h-24 drop-shadow-lg text-amber-400" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="arrowGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#F59E0B" />
                                        <stop offset="100%" stop-color="#FBBF24" />
                                    </linearGradient>
                                </defs>
                                <path d="M25 75 L65 35 M65 35 L40 35 M65 35 L65 60" stroke="url(#arrowGrad)" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Bottom Card: Suite Occupancy Radial Gauge -->
                    <div class="bg-white rounded-3xl border border-[#E2E8F0] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-black text-[#0F172A] font-display">Suite Occupancy Rate</h3>
                                <p class="text-[11px] text-slate-400 font-medium">Live glamping capacity &amp; allocation</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-50 text-[#C2410C] border border-orange-200">
                                Live In-House
                            </span>
                        </div>

                        <!-- Semi-Circular Arc Gauge -->
                        <div class="flex flex-col items-center justify-center py-2 relative">
                            <div class="w-48 h-28 relative flex items-end justify-center overflow-hidden">
                                <canvas id="conversionGaugeChart"></canvas>
                                <!-- Centered Percentage Inside Arc -->
                                <div class="absolute bottom-1 text-center">
                                    <div class="text-2xl font-black text-[#0F172A] font-display">
                                        <?= $occupancyRate ?>%
                                    </div>
                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-bold <?= $occupancyRate >= 50 ? 'text-emerald-600' : 'text-slate-500' ?>">
                                        <?= $occupiedTents ?> of <?= $totalTentInventory ?> occupied
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Split Metrics -->
                        <div class="pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Occupied</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= $occupiedTents ?> Suites</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Reserved</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= $reservedTents ?> Suites</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-200 shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Vacant</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= $availableTents ?> Suites</span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- =========================================================================
                 Section 4: Real-Time Operations Dispatch Hub (3 Action Cards)
                 ========================================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">
                
                <!-- Guest Flow Desk -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">luggage</span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-[#0F172A] font-display">Guest Flow Today</h3>
                                    <p class="text-[11px] font-medium text-slate-400"><?= date('l, d M Y') ?></p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                <?= $arrivalsCount ?> In &bull; <?= $departuresCount ?> Out
                            </span>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <?php if (empty($arrivalsToday) && empty($departuresToday)): ?>
                                <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                                    <span class="material-symbols-outlined text-slate-300 text-[32px] block mb-1">task_alt</span>
                                    <p class="text-xs font-bold text-slate-600">All caught up for today</p>
                                    <p class="text-[11px] text-slate-400">No pending check-ins or check-outs scheduled</p>
                                </div>
                            <?php else: ?>
                                <?php foreach (array_slice($arrivalsToday ?? [], 0, 2) as $arr): ?>
                                    <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 border border-slate-200/70 transition-colors">
                                        <div class="min-w-0 flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-xl bg-emerald-50 text-emerald-700 font-black text-[11px] flex items-center justify-center shrink-0 border border-emerald-200">
                                                IN
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($arr['full_name']) ?></p>
                                                <p class="text-[11px] text-slate-500 font-medium">Suite <?= e($arr['tent_number']) ?> &bull; <?= e($arr['booking_reference']) ?></p>
                                            </div>
                                        </div>
                                        <a href="<?= url('/staff/front_office/check_in/' . (int) $arr['id']) ?>" target="_blank" rel="noopener"
                                           class="px-3 py-1.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold transition-all shrink-0">
                                            Check In
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                                <?php foreach (array_slice($departuresToday ?? [], 0, 2) as $dep): ?>
                                    <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] hover:bg-amber-50/60 border border-slate-200/70 transition-colors">
                                        <div class="min-w-0 flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-xl bg-amber-50 text-amber-700 font-black text-[11px] flex items-center justify-center shrink-0 border border-amber-200">
                                                OUT
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($dep['full_name']) ?></p>
                                                <p class="text-[11px] text-slate-500 font-medium">Suite <?= e($dep['tent_number']) ?> &bull; <?= e($dep['booking_reference']) ?></p>
                                            </div>
                                        </div>
                                        <a href="<?= url('/staff/front_office/check_out/' . (int) $dep['id']) ?>" target="_blank" rel="noopener"
                                           class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition-all shrink-0">
                                            Check Out
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <a href="<?= url('/staff/front_office') ?>" target="_blank" rel="noopener" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] inline-flex items-center gap-1.5 hover:underline">
                            <span>Open Front Office Operations</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Payment Slip Verification Queue -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-[#0F172A] font-display">Payment Slips Queue</h3>
                                    <p class="text-[11px] font-medium text-slate-400">Finance Verification</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= $pendingSlipsCount > 0 ? 'bg-orange-50 text-orange-700 border border-orange-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                <?= $pendingSlipsCount ?> Pending
                            </span>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <?php if (empty($pendingSlips)): ?>
                                <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                                    <span class="material-symbols-outlined text-emerald-400 text-[32px] block mb-1">verified_user</span>
                                    <p class="text-xs font-bold text-slate-600">All slips verified</p>
                                    <p class="text-[11px] text-slate-400">No bank transfer slips waiting in queue</p>
                                </div>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingSlips, 0, 3) as $slip): ?>
                                    <div class="p-3 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 border border-slate-200/70 flex items-center justify-between gap-2.5 transition-colors">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($slip['full_name']) ?></p>
                                            <p class="text-[11px] font-mono font-bold text-[#C2410C] mt-0.5">
                                                <?= e($slip['booking_reference']) ?> &bull; <?= lkr((float) $slip['amount']) ?>
                                            </p>
                                        </div>
                                        <a href="<?= url('/staff/finance/booking/' . (int) $slip['booking_id']) ?>" target="_blank" rel="noopener"
                                           class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white text-xs font-bold transition-all shrink-0 shadow-2xs">
                                            Review
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <a href="<?= url('/staff/finance/pending') ?>" target="_blank" rel="noopener" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] inline-flex items-center gap-1.5 hover:underline">
                            <span>Open Finance Desk</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Safari Game Drive Dispatch -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">explore</span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-[#0F172A] font-display">Safari Dispatch</h3>
                                    <p class="text-[11px] font-medium text-slate-400">Jeep &amp; Guide Allocation</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= $unassignedCount > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                <?= $unassignedCount ?> Unassigned
                            </span>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <?php if (empty($unassignedSafarisList)): ?>
                                <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                                    <span class="material-symbols-outlined text-emerald-400 text-[32px] block mb-1">check_circle</span>
                                    <p class="text-xs font-bold text-slate-600">All safaris allocated</p>
                                    <p class="text-[11px] text-slate-400">Jeeps and naturalist guides are assigned</p>
                                </div>
                            <?php else: ?>
                                <?php foreach (array_slice($unassignedSafarisList, 0, 2) as $saf): ?>
                                    <div class="p-3 rounded-2xl bg-[#F8FAFC] hover:bg-emerald-50/60 border border-slate-200/70 space-y-1.5 transition-colors">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-[#0F172A] truncate"><?= e($saf['package_name']) ?></span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                                <?= (int) ($saf['guest_count'] ?? 1) ?> Guests
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 font-medium">
                                            <?= e(format_date($saf['safari_date'])) ?> &bull; <?= e($saf['slot_name']) ?>
                                        </div>
                                        <a href="<?= url('/admin/dispatch/assign/' . (int) $saf['booking_id']) ?>"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-2xs">
                                            <span>Assign Jeep &amp; Guide</span>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <a href="<?= url('/admin/dispatch') ?>" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1.5 hover:underline">
                            <span>Open Safari Dispatch Center</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- =========================================================================
                 Section 5: Interactive Glamping Suites & Occupancy Matrix
                 ========================================================================= -->
            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] p-5 sm:p-6 space-y-5">
                
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                            <span class="material-symbols-outlined text-[22px]">cottage</span>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Glamping Suites &amp; Live Rack</h2>
                            <p class="text-xs font-semibold text-slate-400">
                                <?= $totalTentInventory ?> Suites &bull; <span class="text-emerald-600 font-bold"><?= $availableTents ?> Available</span> &bull; <span class="text-[#C2410C] font-bold"><?= $occupiedTents ?> In-House</span>
                            </p>
                        </div>
                    </div>

                    <!-- Segmented Filter Control -->
                    <div class="flex flex-wrap items-center gap-2" id="tentFilterTabs">
                        <button type="button" data-filter="all"
                                class="tent-filter-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#0F172A] text-white shadow-xs">
                            All Suites (<?= $totalTentInventory ?>)
                        </button>
                        <button type="button" data-filter="available"
                                class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200/80">
                            Available (<?= $availableTents ?>)
                        </button>
                        <button type="button" data-filter="occupied"
                                class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED] border border-slate-200/80">
                            In-House (<?= $occupiedTents ?>)
                        </button>
                        <button type="button" data-filter="reserved"
                                class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-amber-800 hover:bg-amber-50 border border-slate-200/80">
                            Reserved (<?= $reservedTents ?>)
                        </button>
                        <a href="<?= url('/admin/tents') ?>" class="px-3.5 py-2 text-xs font-bold text-[#C2410C] hover:underline inline-flex items-center gap-1">
                            <span>Manage Inventory &rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Suite Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="tentCardsContainer">
                    <?php foreach ($physicalTents as $tent): ?>
                        <?php
                        // Match the summary card: live stays define occupancy, the
                        // stored tents.status value is only used for maintenance.
                        $isActiveOccupied = !empty($tent['active_booking_id']);
                        $isOccupied = $isActiveOccupied;
                        $isMaintenance = !$isOccupied && ($tent['status'] ?? '') === 'maintenance';
                        $isReserved = !$isOccupied && !$isMaintenance && !empty($tent['next_booking_id']);
                        $isAvailable = !$isOccupied && !$isReserved && !$isMaintenance;
                        $cardFilterType = $isOccupied ? 'occupied' : ($isReserved ? 'reserved' : ($isMaintenance ? 'maintenance' : 'available'));
                        ?>
                        <div data-tent-status="<?= $cardFilterType ?>"
                             class="tent-card rounded-2xl p-4 border flex flex-col justify-between gap-3.5 transition-all hover:shadow-md <?= $isOccupied ? 'bg-[#FFFBF5] border-orange-200' : ($isReserved ? 'bg-amber-50/30 border-amber-200' : ($isAvailable ? 'bg-white border-slate-200/80 hover:border-emerald-300' : 'bg-slate-50 border-slate-200')) ?>">
                            
                            <div>
                                <!-- Header Row: Tent Number + Type + Status Badge -->
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="px-2.5 py-1 rounded-xl font-mono font-black text-xs border shadow-2xs <?= $isOccupied ? 'bg-white text-[#C2410C] border-orange-200' : ($isAvailable ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-white text-slate-700 border-slate-200') ?>">
                                            <?= e($tent['tent_number']) ?>
                                        </span>
                                        <div class="min-w-0">
                                            <h4 class="text-xs sm:text-sm font-bold text-[#0F172A] truncate"><?= e($tent['tent_type_name']) ?></h4>
                                            <p class="text-[11px] font-semibold text-slate-400"><?= lkr((float) ($tent['base_price_per_night'] ?? 0)) ?> / night</p>
                                        </div>
                                    </div>

                                    <?php if ($isOccupied): ?>
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] shadow-2xs shrink-0">In-House</span>
                                    <?php elseif ($isReserved): ?>
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 shadow-2xs shrink-0">Reserved</span>
                                    <?php elseif ($isAvailable): ?>
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-2xs shrink-0">Available</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-200 text-slate-600 shrink-0">Service</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Amenities Pills -->
                                <div class="flex flex-wrap items-center gap-1.5 mt-3">
                                    <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                        <?= (int) $tent['capacity'] ?> Guests
                                    </span>
                                    <?php if (!empty($tent['has_ac'])): ?>
                                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/80">AC</span>
                                    <?php endif; ?>
                                    <?php if (!empty($tent['has_private_pool'])): ?>
                                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">Plunge Pool</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Stay Info & Action Row -->
                            <div class="pt-3 border-t <?= $isOccupied ? 'border-orange-200/70' : 'border-slate-100' ?> flex items-center justify-between gap-2 text-xs">
                                <?php if ($isOccupied): ?>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#0F172A] truncate">
                                            <?= !empty($tent['active_guest_name']) ? e($tent['active_guest_name']) : 'In-House Resident' ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">
                                            <?= !empty($tent['active_booking_reference']) ? e($tent['active_booking_reference']) : 'Stay Active' ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($tent['active_booking_id'])): ?>
                                        <a href="<?= url('/booking/' . (int) $tent['active_booking_id']) ?>"
                                           class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white font-bold text-xs transition-all shadow-2xs shrink-0 inline-flex items-center gap-1">
                                            <span>View</span>
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= url('/admin/bookings') ?>"
                                           class="px-3 py-1.5 rounded-xl bg-[#FFF7ED] hover:bg-orange-100 text-[#C2410C] border border-[#FED7AA] font-bold text-xs transition-all shrink-0">
                                            Manage
                                        </a>
                                    <?php endif; ?>
                                <?php elseif ($isReserved): ?>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-[#0F172A] truncate">
                                            <?= !empty($tent['next_guest_name']) ? e($tent['next_guest_name']) : 'Upcoming Booking' ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            <?= !empty($tent['next_booking_check_in']) ? e(date('d M', strtotime($tent['next_booking_check_in']))) : '' ?>
                                        </div>
                                    </div>
                                    <a href="<?= !empty($tent['next_booking_id']) ? url('/booking/' . (int) $tent['next_booking_id']) : url('/admin/bookings') ?>"
                                       class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs transition-all shadow-2xs shrink-0">
                                        View
                                    </a>
                                <?php elseif ($isAvailable): ?>
                                    <div class="flex items-center gap-1.5 text-emerald-700 font-bold min-w-0">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span class="truncate">Ready for check-in</span>
                                    </div>
                                    <a href="<?= url('/staff/front_office/walkin') ?>" target="_blank" rel="noopener"
                                       class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-all shadow-2xs shrink-0">
                                        Assign
                                    </a>
                                <?php else: ?>
                                    <span class="text-slate-500 font-bold text-[11px]">Under Maintenance</span>
                                    <a href="<?= url('/admin/tents') ?>"
                                       class="px-3 py-1.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-all shrink-0">
                                        Manage
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- =========================================================================
                 Section 6: Recent Bookings Ledger Table
                 ========================================================================= -->
            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-black text-[#0F172A] font-display">Recent Bookings Stream</h3>
                        <p class="text-xs text-slate-400">Live reservation transactions &amp; stays</p>
                    </div>
                    <a href="<?= url('/admin/bookings') ?>" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] hover:underline inline-flex items-center gap-1">
                        <span>View all (<?= $totalBookingsCount ?>)</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-100">
                    <table class="w-full text-xs border-collapse min-w-[720px] lg:min-w-0">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                            <tr>
                                <th class="px-4 py-3 text-left">Reference</th>
                                <th class="px-4 py-3 text-left">Guest</th>
                                <th class="px-4 py-3 text-left">Suite</th>
                                <th class="px-4 py-3 text-left">Stay Dates</th>
                                <th class="px-4 py-3 text-right">Total Price</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            <?php foreach ($recentBookings as $b): ?>
                                <tr class="hover:bg-[#FFF7ED]/40 transition-colors">
                                    <td class="px-4 py-3.5">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                           class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-1 rounded-lg border border-[#FED7AA] hover:bg-[#FED7AA]/50 transition-colors">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-[#0F172A] truncate max-w-[140px]"><?= e($b['full_name']) ?></div>
                                        <div class="text-[11px] text-slate-400 truncate max-w-[140px]"><?= e($b['email']) ?></div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-[#0F172A]">Suite <?= e($b['tent_number']) ?></div>
                                        <div class="text-[11px] text-slate-400"><?= e($b['tent_type_name']) ?></div>
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                        <?= date('d M', strtotime($b['check_in'])) ?> &rarr; <?= date('d M', strtotime($b['check_out'])) ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-black text-[#0F172A]">
                                        <?= lkr((float) $b['total_amount']) ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] border <?= $statusBadgeClasses((string) $b['status']) ?>">
                                            <?= e(str_replace('_', ' ', (string) $b['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                           class="px-3 py-1.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-[11px] font-bold transition-all shadow-2xs">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

        <!-- Integrated Dashboard Workspace Footer -->
        <footer class="mt-auto px-6 py-4 border-t border-[#E2E8F0] bg-white/70 backdrop-blur-md text-slate-500 text-xs flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping</span>
                <span class="text-slate-300">&bull;</span>
                <span>System Administrator Console</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/profile') ?>" class="hover:text-[#F68A1E] font-medium transition-colors">My Profile</a>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] font-medium transition-colors">Live Website &rarr;</a>
            </div>
        </footer>
    </div>

</div>

<!-- Mobile Drawer Modal -->
<?php include __DIR__ . '/_mobile_drawer.php'; ?>

<!-- =========================================================================
     SCRIPTS: Chart.js Wave & Gauge + Interactions
     ========================================================================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // Notification Dropdown Popup Toggle
    var notifBtn = document.getElementById('notifBellButton');
    var notifMenu = document.getElementById('notifDropdownMenu');
    var userBtn = document.getElementById('userMenuButton');
    var userMenu = document.getElementById('userDropdownMenu');

    if (notifBtn && notifMenu) {
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (userMenu) userMenu.classList.add('hidden');
            if (searchDropdown) searchDropdown.classList.add('hidden');
            notifMenu.classList.toggle('hidden');
        });
    }

    if (userBtn && userMenu) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (notifMenu) notifMenu.classList.add('hidden');
            if (searchDropdown) searchDropdown.classList.add('hidden');
            userMenu.classList.toggle('hidden');
        });
    }

    // Header Search Autocomplete & Instant Dropdown
    var searchInput = document.getElementById('adminSearchInput');
    var searchDropdown = document.getElementById('adminSearchDropdown');
    var searchList = document.getElementById('adminSearchList');
    var searchCount = document.getElementById('adminSearchCount');
    var searchViewAll = document.getElementById('adminSearchViewAll');
    var recentBookingsData = <?= json_encode($recentBookings ?? []) ?>;

    if (searchInput && searchDropdown && searchList) {
        searchInput.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            if (q.length === 0) {
                searchDropdown.classList.add('hidden');
                return;
            }

            var matches = recentBookingsData.filter(function (b) {
                var ref = (b.booking_reference || '').toLowerCase();
                var name = (b.full_name || '').toLowerCase();
                var email = (b.email || '').toLowerCase();
                var tent = (b.tent_number || '').toLowerCase();
                return ref.indexOf(q) !== -1 || name.indexOf(q) !== -1 || email.indexOf(q) !== -1 || tent.indexOf(q) !== -1;
            });

            if (matches.length === 0) {
                searchList.innerHTML = '<div class="p-4 text-center text-slate-400 text-xs">No direct matches in recent cache. Press <strong>Enter</strong> to search all database records.</div>';
                searchCount.textContent = '0 matches';
            } else {
                searchCount.textContent = matches.length + ' found';
                var html = '';
                matches.forEach(function (b) {
                    var bookingUrl = '<?= url('/booking/') ?>' + b.id;
                    html += '<a href="' + bookingUrl + '" class="flex items-center justify-between p-3 hover:bg-[#FFF7ED] transition-colors gap-2.5">';
                    html += '  <div class="min-w-0">';
                    html += '    <div class="flex items-center gap-2">';
                    html += '      <span class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-1.5 py-0.5 rounded text-[11px] border border-[#FED7AA]">' + (b.booking_reference || '') + '</span>';
                    html += '      <span class="font-bold text-[#0F172A] text-xs truncate">' + (b.full_name || '') + '</span>';
                    html += '    </div>';
                    html += '    <div class="text-[11px] text-slate-400 mt-0.5">Suite ' + (b.tent_number || '') + ' &bull; ' + (b.check_in || '') + ' &rarr; ' + (b.check_out || '') + '</div>';
                    html += '  </div>';
                    html += '  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 capitalize shrink-0">' + (b.status || '').replace(/_/g, ' ') + '</span>';
                    html += '</a>';
                });
                searchList.innerHTML = html;
            }

            if (searchViewAll) {
                searchViewAll.href = '<?= url('/admin/bookings?q=') ?>' + encodeURIComponent(q);
                searchViewAll.innerHTML = '<span>Search <strong>&ldquo;' + q + '&rdquo;</strong> across All Guest Bookings &rarr;</span>';
            }
            searchDropdown.classList.remove('hidden');
        });

        searchInput.addEventListener('focus', function () {
            if (this.value.trim().length > 0) {
                searchDropdown.classList.remove('hidden');
            }
        });
    }

    // Global click-outside closer for all popups
    document.addEventListener('click', function (e) {
        if (notifMenu && !notifMenu.contains(e.target) && notifBtn && !notifBtn.contains(e.target)) {
            notifMenu.classList.add('hidden');
        }
        if (userMenu && !userMenu.contains(e.target) && userBtn && !userBtn.contains(e.target)) {
            userMenu.classList.add('hidden');
        }
        var searchArea = document.getElementById('headerSearchArea');
        if (searchDropdown && searchArea && !searchArea.contains(e.target)) {
            searchDropdown.classList.add('hidden');
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (notifMenu) notifMenu.classList.add('hidden');
            if (userMenu) userMenu.classList.add('hidden');
            if (searchDropdown) searchDropdown.classList.add('hidden');
        }
    });

    // 1. Mobile Sidebar Toggle
    var openBtn = document.getElementById('mobileMenuOpenBtn');
    var closeBtn = document.getElementById('mobileMenuCloseBtn');
    var drawer = document.getElementById('mobileSidebarDrawer');
    if (openBtn && drawer) {
        openBtn.addEventListener('click', function () {
            drawer.classList.remove('hidden');
        });
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', function () {
            drawer.classList.add('hidden');
        });
    }

    // 2. Desktop Sidebar Collapse Toggle
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');
    var brandLink = document.getElementById('sidebarBrandLink');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed', 'w-20');
            sidebar.classList.remove('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed', 'w-20');
            sidebar.classList.add('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (brandLink) {
        brandLink.addEventListener('click', function (e) {
            if (sidebar && sidebar.classList.contains('is-collapsed')) {
                e.preventDefault();
                applySidebarState(false);
            }
        });
    }

    // Initialize sidebar state on page load from localStorage
    try {
        var savedSidebarState = localStorage.getItem('admin_sidebar_collapsed');
        if (savedSidebarState === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    // 3. Suites Rack Status Filtering Tabs
    var tabBtns = document.querySelectorAll('#tentFilterTabs .tent-filter-btn');
    var tentCards = document.querySelectorAll('#tentCardsContainer .tent-card');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = this.getAttribute('data-filter');
            tabBtns.forEach(function (b) {
                b.classList.remove('bg-[#0F172A]', 'text-white', 'shadow-xs');
                b.classList.add('bg-[#F8FAFC]', 'text-slate-600');
            });
            this.classList.remove('bg-[#F8FAFC]', 'text-slate-600');
            this.classList.add('bg-[#0F172A]', 'text-white', 'shadow-xs');
            tentCards.forEach(function (card) {
                var status = card.getAttribute('data-tent-status');
                card.style.display = (filter === 'all' || status === filter) ? 'flex' : 'none';
            });
        });
    });

    // 4. Multi-Mode Revenue & Bookings Performance Chart
    var splineCtx = document.getElementById('splineSessionsChart');
    if (splineCtx) {
        var revenueData = <?= json_encode($monthlyRevenue ?? []) ?>;
        var bookingsData = <?= json_encode($monthlyBookings ?? []) ?>;

        var labels = revenueData.length 
            ? revenueData.map(function (m) { return m.label || m.month || ''; }) 
            : ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'];

        var revenueValues = revenueData.map(function (m) { return parseFloat(m.total || 0); });
        var bookingsValues = bookingsData.map(function (m) { return parseInt(m.total_bookings || 0, 10); });
        var confirmedValues = bookingsData.map(function (m) { return parseInt(m.confirmed_bookings || 0, 10); });

        var orangeGradient = splineCtx.getContext('2d').createLinearGradient(0, 0, 0, 240);
        orangeGradient.addColorStop(0, 'rgba(246, 138, 30, 0.32)');
        orangeGradient.addColorStop(0.7, 'rgba(246, 138, 30, 0.05)');
        orangeGradient.addColorStop(1, 'rgba(246, 138, 30, 0.0)');

        var tealGradient = splineCtx.getContext('2d').createLinearGradient(0, 0, 0, 240);
        tealGradient.addColorStop(0, 'rgba(13, 148, 136, 0.32)');
        tealGradient.addColorStop(0.7, 'rgba(13, 148, 136, 0.05)');
        tealGradient.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

        var currentChartMode = 'revenue';

        var analyticsChart = new Chart(splineCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Verified Revenue (LKR)',
                    data: revenueValues,
                    borderColor: '#F68A1E',
                    borderWidth: 3.5,
                    tension: 0.45,
                    fill: true,
                    backgroundColor: orangeGradient,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#F68A1E',
                    pointBorderWidth: 2.5,
                    pointRadius: 4.5,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#F68A1E',
                    pointHoverBorderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleFont: { size: 12, weight: 'bold', family: 'Plus Jakarta Sans' },
                        bodyFont: { size: 12, weight: '600', family: 'Inter' },
                        padding: 12,
                        cornerRadius: 14,
                        callbacks: {
                            label: function (ctx) {
                                if (currentChartMode === 'revenue') {
                                    return 'Revenue: LKR ' + Number(ctx.raw).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                } else {
                                    var idx = ctx.dataIndex;
                                    var confirmed = confirmedValues[idx] || 0;
                                    return 'Bookings: ' + ctx.raw + ' (' + confirmed + ' Confirmed)';
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94A3B8', font: { size: 11, weight: '600', family: 'Inter' } }
                    },
                    y: {
                        grid: { color: '#F1F5F9', drawBorder: false },
                        ticks: {
                            color: '#94A3B8',
                            font: { size: 10, weight: '500', family: 'Inter' },
                            maxTicksLimit: 5,
                            callback: function (v) {
                                if (currentChartMode === 'revenue') {
                                    if (v >= 1e6) return 'LKR ' + (v / 1e6).toFixed(1) + 'M';
                                    if (v >= 1e3) return 'LKR ' + (v / 1e3).toFixed(0) + 'k';
                                    return 'LKR ' + v;
                                } else {
                                    return Number.isInteger(v) ? v : '';
                                }
                            }
                        }
                    }
                }
            }
        });

        // Mode Switching Logic
        var btnRevenue = document.getElementById('btnModeRevenue');
        var btnBookings = document.getElementById('btnModeBookings');
        var chartTitle = document.getElementById('chartViewTitle');
        var colorDot = document.getElementById('chartActiveColorDot');

        var sumTotal = document.getElementById('summaryPeriodTotal');
        var sumTotalSub = document.getElementById('summaryPeriodTotalSub');
        var sumAvg = document.getElementById('summaryPeriodAvg');
        var sumAvgSub = document.getElementById('summaryPeriodAvgSub');
        var sumPeak = document.getElementById('summaryPeriodPeak');
        var sumPeakSub = document.getElementById('summaryPeriodPeakSub');

        var revenueTotalFormatted = '<?= lkr($sixMonthTotalRevenue) ?>';
        var revenueAvgFormatted = '<?= lkr($sixMonthAvgRevenue) ?>/mo';
        var revenuePeakFormatted = <?= json_encode($peakRevenueMonth ? $peakRevenueMonth . ' (' . lkr($peakRevenueVal) . ')' : 'No Peak Yet') ?>;

        var bookingsTotalFormatted = '<?= $sixMonthTotalBookings ?> Bookings (<?= $sixMonthConfirmedBookings ?> Confirmed)';
        var bookingsAvgFormatted = '<?= $sixMonthAvgBookings ?> Bookings/mo';
        var bookingsPeakFormatted = <?= json_encode($peakBookingsMonth ? $peakBookingsMonth . ' (' . $peakBookingsVal . ' Bookings)' : 'No Peak Yet') ?>;

        if (btnRevenue && btnBookings) {
            btnRevenue.addEventListener('click', function () {
                if (currentChartMode === 'revenue') return;
                currentChartMode = 'revenue';

                btnRevenue.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btnBookings.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartTitle) chartTitle.textContent = 'Monthly Verified Revenue (LKR)';
                if (colorDot) colorDot.className = 'w-2.5 h-2.5 rounded-full bg-[#F68A1E]';

                if (sumTotal) sumTotal.textContent = revenueTotalFormatted;
                if (sumTotalSub) sumTotalSub.textContent = 'Verified cash inflow';
                if (sumAvg) sumAvg.textContent = revenueAvgFormatted;
                if (sumAvgSub) sumAvgSub.textContent = 'Across 6 recorded months';
                if (sumPeak) sumPeak.textContent = revenuePeakFormatted;
                if (sumPeakSub) sumPeakSub.textContent = 'Highest grossing cycle';

                analyticsChart.data.datasets[0].label = 'Verified Revenue (LKR)';
                analyticsChart.data.datasets[0].data = revenueValues;
                analyticsChart.data.datasets[0].borderColor = '#F68A1E';
                analyticsChart.data.datasets[0].backgroundColor = orangeGradient;
                analyticsChart.data.datasets[0].pointBorderColor = '#F68A1E';
                analyticsChart.data.datasets[0].pointHoverBackgroundColor = '#F68A1E';
                analyticsChart.update();
            });

            btnBookings.addEventListener('click', function () {
                if (currentChartMode === 'bookings') return;
                currentChartMode = 'bookings';

                btnBookings.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btnRevenue.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartTitle) chartTitle.textContent = 'Monthly Bookings Volume';
                if (colorDot) colorDot.className = 'w-2.5 h-2.5 rounded-full bg-[#0D9488]';

                if (sumTotal) sumTotal.textContent = bookingsTotalFormatted;
                if (sumTotalSub) sumTotalSub.textContent = 'Total reservations logged';
                if (sumAvg) sumAvg.textContent = bookingsAvgFormatted;
                if (sumAvgSub) sumAvgSub.textContent = 'Across 6 recorded months';
                if (sumPeak) sumPeak.textContent = bookingsPeakFormatted;
                if (sumPeakSub) sumPeakSub.textContent = 'Highest reservation activity';

                analyticsChart.data.datasets[0].label = 'Bookings Volume';
                analyticsChart.data.datasets[0].data = bookingsValues;
                analyticsChart.data.datasets[0].borderColor = '#0D9488';
                analyticsChart.data.datasets[0].backgroundColor = tealGradient;
                analyticsChart.data.datasets[0].pointBorderColor = '#0D9488';
                analyticsChart.data.datasets[0].pointHoverBackgroundColor = '#0D9488';
                analyticsChart.update();
            });
        }
    }

    // 5. Conversion / Occupancy Semi-Circle Radial Gauge (Matching Reference Image)
    var gaugeCtx = document.getElementById('conversionGaugeChart');
    if (gaugeCtx) {
        var occupancyPct = <?= (float) $occupancyRate ?>;
        var remainingPct = Math.max(0, 100 - occupancyPct);

        new Chart(gaugeCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [occupancyPct, remainingPct],
                    backgroundColor: ['#F68A1E', '#F1F5F9'],
                    borderWidth: 0,
                    circumference: 180,
                    rotation: -90,
                    borderRadius: [12, 12]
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

<?php include __DIR__ . '/../layouts/footer.php'; ?>
