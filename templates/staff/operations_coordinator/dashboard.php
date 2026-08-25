<?php
/**
 * Modern Operations Coordinator / Safari Dispatch Command Center
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$statusColors = [
    'scheduled' => 'bg-amber-50 text-amber-800 border-amber-200',
    'assigned' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'ready' => 'bg-sky-50 text-sky-700 border-sky-200',
    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$bookingStatusColors = [
    'pre_booking' => 'bg-slate-100 text-slate-600 border-slate-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'payment_verified' => 'bg-sky-50 text-sky-700 border-sky-200',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_out' => 'bg-slate-100 text-slate-600 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$totalLabel = 'Today\'s Scheduled Safaris';
switch ($mode) {
    case 'all':
        $totalLabel = 'All Scheduled Safaris';
        break;
    case 'tomorrow':
        $totalLabel = 'Tomorrow\'s Safaris';
        break;
    case 'upcoming':
        $totalLabel = 'Upcoming Safaris';
        break;
    case 'date':
        $totalLabel = 'Safaris on ' . format_date($viewDate ?? '');
        break;
}

$activeDrivesCount = (int) $stats['ready'] + (int) $stats['inProgress'];
$availVehiclesCount = max(0, (int) $stats['vehicles'] - (int) $stats['vehiclesBusy']);
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">explore</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Game Drive Dispatch Center</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Assign 4x4 Jeeps to upcoming game drives, manage vehicle pairing, and monitor live safari fleet status</p>
                </div>
            </div>

            <!-- Export Manifest Action -->
            <div class="flex items-center gap-2.5">
                <a href="<?= url('/staff/operations_coordinator/daily-report?date=' . urlencode($mode === 'tomorrow' ? 'tomorrow' : ($mode === 'date' ? (string)$viewDate : 'today'))) ?>"
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white px-5 py-3 rounded-2xl text-xs font-black transition-all shadow-sm shadow-slate-900/10 hover:shadow-md cursor-pointer">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">picture_as_pdf</span>
                    <span>Export Daily Manifest</span>
                </a>
            </div>
        </div>

        <!-- 1. Global High-Level Operational KPI Summary Cards (Resort-Wide Overview) -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            
            <!-- Card 1: Global Pending Pairing (Action Required) -->
            <a href="<?= url('/staff/operations_coordinator?date=pending') ?>" data-reveal data-reveal-delay="0"
               class="group relative bg-white hover:bg-[#FFF7ED]/40 rounded-3xl p-5 border <?= (int) ($stats['globalPending'] ?? 0) > 0 ? 'border-amber-300 bg-amber-50/15' : 'border-[#E2E8F0]' ?> hover:border-[#F68A1E] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'pending' ? 'border-2 border-[#F68A1E] bg-[#FFF7ED]/30 shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-amber-400 to-[#F68A1E] transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black <?= (int) ($stats['globalPending'] ?? 0) > 0 ? 'text-[#C2410C]' : 'text-slate-400' ?> uppercase tracking-wider">
                            Pending Vehicle Pairing
                        </span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#C2410C] font-display mt-2"><?= (int) ($stats['globalPending'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-[#C2410C] group-hover:text-[#EA580C] mt-3 pt-2.5 border-t border-amber-100 flex items-center justify-between transition-colors">
                    <span><?= (int) ($stats['globalPending'] ?? 0) > 0 ? 'Action Required &bull; Click to Pair' : 'All Drives Paired' ?></span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 2: Today's Scheduled Safaris -->
            <a href="<?= url('/staff/operations_coordinator?date=today') ?>" data-reveal data-reveal-delay="50"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'today' ? 'border-2 border-[#F68A1E] bg-[#FFFBF5] shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-[#F68A1E] to-[#FB923C] transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Today's Safaris</span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">explore</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) ($stats['todayTotal'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span><?= (int) ($stats['activeDrivesToday'] ?? 0) ?> Active Live Drives</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 3: Tomorrow's Safaris -->
            <a href="<?= url('/staff/operations_coordinator?date=tomorrow') ?>" data-reveal data-reveal-delay="100"
               class="group relative bg-white hover:bg-sky-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-sky-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'tomorrow' ? 'border-2 border-sky-500 bg-sky-50/30 shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-sky-400 to-blue-500 transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Tomorrow's Safaris</span>
                        <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">wb_sunny</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-slate-900 font-display mt-2"><?= (int) ($stats['tomorrowTotal'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-sky-600 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Next Day Operations Prep</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 4: Fleet Readiness -->
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" data-reveal data-reveal-delay="150"
               class="group relative bg-white hover:bg-emerald-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-emerald-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between text-left w-full outline-none focus:outline-none">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Fleet Status</span>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">directions_car</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-emerald-600 font-display mt-2">
                        <?= $availVehiclesCount ?> <span class="text-base text-slate-400 font-bold">/ <?= (int) $stats['vehicles'] ?> Free</span>
                    </div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-emerald-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Manage 4x4 Fleet</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

        </div>

        <!-- 2. Integrated Dispatch Workstation Toolbar (Below KPI Cards, Above Table) -->
        <div data-reveal class="bg-white p-4 sm:p-5 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            
            <!-- Scope Tabs Navigation Bar -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <a href="<?= url('/staff/operations_coordinator?date=pending') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'pending' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">pending_actions</span>
                        <span>Pending Pairing (<?= (int) ($stats['globalPending'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator?date=today') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">today</span>
                        <span>Today (<?= (int) ($stats['todayTotal'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator?date=tomorrow') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'tomorrow' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">wb_sunny</span>
                        <span>Tomorrow (<?= (int) ($stats['tomorrowTotal'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator?date=upcoming') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">date_range</span>
                        <span>All Upcoming (<?= (int) ($stats['upcomingTotal'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator?date=all') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">history</span>
                        <span>All Time</span>
                    </a>
                </div>

                <!-- Custom Date Picker Form -->
                <form method="get" action="<?= url('/staff/operations_coordinator') ?>" class="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shrink-0">
                    <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-white outline-none shadow-2xs">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer">
                        Go
                    </button>
                </form>
            </div>

            <!-- In-Table Quick Filter Pills & Live Search Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="filterSafariDispatch('all')" data-filter-btn="all" class="dispatch-filter-btn active px-3.5 py-1.5 rounded-xl text-xs font-black bg-[#0F172A] text-white transition-all cursor-pointer">
                        All in View (<?= (int) $stats['total'] ?>)
                    </button>
                    <button type="button" onclick="filterSafariDispatch('pending')" data-filter-btn="pending" class="dispatch-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C] transition-all cursor-pointer flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">pending_actions</span>
                        <span>Pending (<?= (int) $stats['pending'] ?>)</span>
                    </button>
                    <button type="button" onclick="filterSafariDispatch('assigned')" data-filter-btn="assigned" class="dispatch-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition-all cursor-pointer flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                        <span>Assigned (<?= (int) $stats['assigned'] ?>)</span>
                    </button>
                    <button type="button" onclick="filterSafariDispatch('active')" data-filter-btn="active" class="dispatch-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-sky-50 hover:text-sky-700 transition-all cursor-pointer flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">directions_car</span>
                        <span>Ready / In Drive (<?= $activeDrivesCount ?>)</span>
                    </button>
                </div>

                <!-- Instant Live Search Input -->
                <div class="relative min-w-[280px]">
                    <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text" id="liveSearchInput" onkeyup="handleLiveSearch(this.value)" placeholder="Search guest, booking ID, jeep..."
                           class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-100 rounded-2xl pl-10 pr-8 py-2 text-xs font-bold text-[#0F172A] outline-none transition-all placeholder:text-slate-400">
                    <button type="button" onclick="clearLiveSearch()" id="clearSearchBtn" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">cancel</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Empty Filter Message -->
        <div id="dispatchEmptyFiltered" class="hidden bg-white rounded-3xl border border-dashed border-[#E2E8F0] p-12 text-center">
            <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">filter_alt_off</span>
            <p class="text-sm font-bold text-slate-600">No game drives match the active filter or search query.</p>
            <button type="button" onclick="filterSafariDispatch('all'); clearLiveSearch();" class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#FFF7ED] text-[#C2410C] font-bold text-xs hover:underline cursor-pointer">
                Reset Filter
            </button>
        </div>

        <!-- Safari Game Drives Roster Grouped by Date -->
        <?php if ($grouped === []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-dashed border-slate-300 p-16 text-center">
                <div class="w-16 h-16 rounded-full bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-3xl">pets</span>
                </div>
                <h3 class="font-bold text-base text-[#0F172A]">No Safaris To Assign</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    <?= $mode === 'all' ? 'All safaris have been completed or none are scheduled yet.' : 'No scheduled safaris for this view. Try "Tomorrow", "Upcoming", or "All Time".' ?>
                </p>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php $groupIdx = 0; foreach ($grouped as $date => $safaris): ?>
                    <div data-reveal data-reveal-delay="<?= ($groupIdx++ * 80) ?>" data-dispatch-group class="dispatch-group bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                        
                        <!-- Luxury Date Header -->
                        <div class="p-4 sm:p-5 border-b border-[#FED7AA]/60 flex items-center justify-between bg-gradient-to-r from-[#FFF7ED] via-orange-50/40 to-white">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-white text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs">
                                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                                </div>
                                <div>
                                    <h3 class="font-black text-sm text-[#0F172A] font-display"><?= e(format_date($date)) ?></h3>
                                    <span class="text-[11px] text-slate-400 font-medium">Daily Game Drive Dispatch Roster</span>
                                </div>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] shadow-2xs">
                                <?= count($safaris) ?> Game <?= count($safaris) === 1 ? 'Drive' : 'Drives' ?>
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-xs">
                            <?php foreach ($safaris as $s): ?>
                                <?php 
                                    $isAssigned = ($s['assignment_status'] === 'assigned'); 
                                    $searchableText = strtolower($s['booking_reference'] . ' ' . ($s['customer_name'] ?? '') . ' ' . $s['package_name'] . ' ' . ($s['vehicle_name'] ?? '') . ' ' . ($s['tent_type_name'] ?? ''));
                                    $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? [];
                                ?>
                                <div data-dispatch-item 
                                     data-assignment="<?= $isAssigned ? 'assigned' : 'pending' ?>" 
                                     data-status="<?= e($s['status']) ?>"
                                     data-search="<?= e($searchableText) ?>"
                                     class="dispatch-item p-5 hover:bg-[#FFFBF5]/50 transition-colors">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                        
                                        <!-- Left: Safari & Booking Details -->
                                        <div class="space-y-2.5 flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></span>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                                    <?= e(str_replace('_', ' ', $s['status'])) ?>
                                                </span>
                                                <span class="text-slate-600 font-bold text-xs bg-slate-100 px-3 py-1 rounded-full inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                                    <?= e($s['slot_name']) ?>: <?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>
                                                </span>
                                            </div>

                                            <div class="text-slate-500 text-xs flex flex-wrap items-center gap-2">
                                                <span>Booking:</span>
                                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                   class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-0.5 rounded-md border border-[#FED7AA] hover:underline"
                                                   title="Click to view detailed booking operations">
                                                    <?= e($s['booking_reference']) ?>
                                                </a>
                                                <span>&middot; Guest: <strong class="text-slate-800 font-bold"><?= e($s['customer_name'] ?? 'Guest') ?></strong></span>
                                                <span>&middot; <strong class="text-slate-800 font-bold"><?= (int) $s['guest_count'] ?></strong> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                                <?php if (!empty($s['tent_type_name'])): ?>
                                                    <span>&middot; <span class="text-slate-600 font-medium"><?= e($s['tent_type_name']) ?></span></span>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Assigned Resources Indicator -->
                                            <div class="pt-0.5 flex flex-wrap items-center gap-2">
                                                <?php if ($s['assignment_status'] === 'assigned'): ?>
                                                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                        <span class="material-symbols-outlined text-[15px]">verified</span>
                                                        <span>Vehicle: <strong><?= e($s['vehicle_name'] ?? 'Assigned') ?></strong></span>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                        <span class="material-symbols-outlined text-[15px]">pending_actions</span>
                                                        <span>Pending Vehicle Assignment</span>
                                                    </span>
                                                <?php endif; ?>

                                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                   class="inline-flex items-center gap-1 bg-white hover:bg-sky-50 text-sky-700 hover:text-sky-800 border border-sky-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs transition-colors shadow-2xs">
                                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                    <span>Booking Details</span>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Right: Quick Assign Form with Busy Detection -->
                                        <form method="post" action="<?= url('/staff/operations_coordinator/assign/safari') ?>" class="flex flex-wrap sm:flex-nowrap items-end gap-2.5 shrink-0 bg-[#F8FAFC] p-3 rounded-2xl border border-slate-200/80 shadow-2xs">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                            <div class="min-w-[140px] flex-1">
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Jeep</label>
                                                <select name="vehicle_id" class="w-full border border-slate-200 focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-2.5 py-1.5 text-xs bg-white font-bold text-[#0F172A] outline-none shadow-2xs cursor-pointer">
                                                    <option value="">-- Assign Jeep --</option>
                                                    <?php foreach ($vehicles as $vehicle): ?>
                                                        <?php 
                                                            $isSelected = (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'];
                                                            $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true);
                                                            $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count'];
                                                        ?>
                                                        <option value="<?= (int) $vehicle['id'] ?>" <?= $isSelected ? 'selected' : '' ?> <?= (($isBusy || $tooSmall) && !$isSelected) ? 'disabled' : '' ?>>
                                                            <?= e($vehicle['name']) ?> (<?= (int) $vehicle['capacity'] ?> seats)<?= ($isBusy && !$isSelected) ? ' - Busy' : (($tooSmall && !$isSelected) ? ' - Small' : '') ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <button type="submit" class="bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black px-4 py-2 rounded-xl shadow-md transition-all cursor-pointer h-[34px]">
                                                <?= $isAssigned ? 'Update' : 'Assign' ?>
                                            </button>
                                        </form>

                                    </div>

                                    <!-- Status Transition Actions -->
                                    <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                        <div class="flex flex-wrap items-center gap-2 mt-3 pt-2.5 border-t border-slate-100">
                                            <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider mr-1">Drive Lifecycle:</span>
                                            <?php if ($s['status'] === 'assigned'): ?>
                                                <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <button type="submit" name="new_status" value="ready"
                                                            class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">flag</span>
                                                        <span>Mark Ready</span>
                                                    </button>
                                                </form>
                                                <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <button type="submit" name="new_status" value="in_progress"
                                                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                                        <span>Start Drive</span>
                                                    </button>
                                                </form>
                                            <?php elseif ($s['status'] === 'ready'): ?>
                                                <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <button type="submit" name="new_status" value="in_progress"
                                                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                                        <span>Start Drive</span>
                                                    </button>
                                                </form>
                                            <?php elseif ($s['status'] === 'in_progress'): ?>
                                                <form method="post" action="<?= url('/staff/operations_coordinator/update-status') ?>" class="inline">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <button type="submit" name="new_status" value="completed"
                                                            class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer flex items-center gap-1">
                                                        <span class="material-symbols-outlined text-[14px]">task_alt</span>
                                                        <span>Complete Drive</span>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Quick Resource Status Cards -->
        <div data-reveal-group class="grid grid-cols-1 gap-6 pt-4">
            <!-- Vehicle Fleet Roster -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:border-emerald-200 transition-all">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">directions_car</span>
                        </div>
                        <div>
                            <h3 class="font-black text-sm text-[#0F172A] font-display">4x4 Safari Fleet (<?= (int) $stats['vehicles'] ?>)</h3>
                            <p class="text-[11px] text-slate-400 font-semibold"><?= (int) $stats['vehiclesBusy'] ?> in service today &middot; <?= $availVehiclesCount ?> ready</p>
                        </div>
                    </div>
                    <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                        <span>Manage Fleet</span>
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>

                <div class="divide-y divide-slate-100 text-xs max-h-[300px] overflow-y-auto">
                    <?php if ($vehicles === []): ?>
                        <p class="p-8 text-center text-slate-400">No vehicles registered yet.</p>
                    <?php else: ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <?php $busyToday = in_array((int) $vehicle['id'], $busyVehicleIdsToday, true); ?>
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center text-xs">
                                        <span class="material-symbols-outlined text-[15px]">directions_car</span>
                                    </div>
                                    <div>
                                        <div class="font-bold text-[#0F172A] text-xs"><?= e($vehicle['name']) ?></div>
                                        <div class="text-[11px] text-slate-400"><?= e($vehicle['type']) ?> &middot; <?= (int) $vehicle['capacity'] ?> Seats Max</div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                                    <?= $busyToday ? '● On Drive' : '○ Available' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
(function(){
    window.filterSafariDispatch = function(filter){
        var items = document.querySelectorAll('.dispatch-item');
        var groups = document.querySelectorAll('.dispatch-group');
        var emptyMsg = document.getElementById('dispatchEmptyFiltered');
        var visibleCount = 0;

        document.querySelectorAll('.dispatch-filter-btn').forEach(function(btn){
            if (btn.getAttribute('data-filter-btn') === filter) {
                btn.classList.add('active', 'bg-[#0F172A]', 'text-white');
                btn.classList.remove('bg-slate-100', 'text-slate-600', 'bg-[#F68A1E]');
            } else {
                btn.classList.remove('active', 'bg-[#0F172A]', 'bg-[#F68A1E]', 'text-white');
                btn.classList.add('bg-slate-100', 'text-slate-600');
            }
        });

        items.forEach(function(el){
            var assignment = el.getAttribute('data-assignment');
            var status = el.getAttribute('data-status');
            var show = false;

            if (filter === 'all') show = true;
            else if (filter === 'pending') show = (assignment === 'pending');
            else if (filter === 'assigned') show = (assignment === 'assigned');
            else if (filter === 'active') show = (status === 'ready' || status === 'in_progress');

            el.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        groups.forEach(function(g){
            var visibleInGroup = g.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            g.style.display = visibleInGroup > 0 ? '' : 'none';
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
    };

    window.handleLiveSearch = function(query){
        var q = (query || '').toLowerCase().trim();
        var clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn) {
            clearBtn.classList.toggle('hidden', q === '');
        }

        var safariItems = document.querySelectorAll('.dispatch-item');
        var safariGroups = document.querySelectorAll('.dispatch-group');
        var emptyMsg = document.getElementById('dispatchEmptyFiltered');
        var safariVisible = 0;

        safariItems.forEach(function(el){
            var text = el.getAttribute('data-search') || '';
            var match = (q === '' || text.indexOf(q) !== -1);
            el.style.display = match ? '' : 'none';
            if (match) safariVisible++;
        });

        safariGroups.forEach(function(g){
            var visible = g.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            g.style.display = visible > 0 ? '' : 'none';
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', safariVisible > 0);
        }
    };

    window.clearLiveSearch = function(){
        var input = document.getElementById('liveSearchInput');
        if (input) {
            input.value = '';
            handleLiveSearch('');
        }
    };
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>