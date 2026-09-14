<?php
/**
 * Redesigned Operations Coordinator Dashboard — Modern Tablet SaaS Layout
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

include __DIR__ . '/../../layouts/header.php';

// Safe fallbacks to prevent undefined variable warnings
$safaris = $safaris ?? [];
$grouped = $grouped ?? [];
$vehicles = $vehicles ?? [];
$stats = $stats ?? [];
$chart7Days = $chart7Days ?? [];
$chart30Days = $chart30Days ?? [];
$filter = $filter ?? 'today';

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

$slotDesignConfig = [
    'Morning' => [
        'name' => 'Morning Safari Session',
        'icon' => 'wb_twilight',
        'label' => 'Morning',
        'headerBg' => 'bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-white',
        'sectionBorder' => 'border-amber-200/90',
        'iconBox' => 'bg-amber-100 text-amber-800 border-amber-300/80',
        'pill' => 'bg-amber-50 text-amber-800 border-amber-200',
    ],
    'Evening' => [
        'name' => 'Evening Safari Session',
        'icon' => 'routine',
        'label' => 'Evening',
        'headerBg' => 'bg-gradient-to-r from-orange-500/10 via-orange-500/5 to-white',
        'sectionBorder' => 'border-orange-200/90',
        'iconBox' => 'bg-orange-100 text-orange-800 border-orange-300/80',
        'pill' => 'bg-orange-50 text-orange-800 border-orange-200',
    ],
    'Full Day' => [
        'name' => 'Full Day Safari Expedition',
        'icon' => 'wb_sunny',
        'label' => 'Full Day',
        'headerBg' => 'bg-gradient-to-r from-sky-500/10 via-sky-500/5 to-white',
        'sectionBorder' => 'border-sky-200/90',
        'iconBox' => 'bg-sky-100 text-sky-800 border-sky-300/80',
        'pill' => 'bg-sky-50 text-sky-800 border-sky-200',
    ],
    'Night' => [
        'name' => 'Night Nature Walk & Drive',
        'icon' => 'dark_mode',
        'label' => 'Night',
        'headerBg' => 'bg-gradient-to-r from-indigo-500/10 via-indigo-500/5 to-white',
        'sectionBorder' => 'border-indigo-200/90',
        'iconBox' => 'bg-indigo-100 text-indigo-800 border-indigo-300/80',
        'pill' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    ],
];

$activeDrivesCount = (int) ($stats['ready'] ?? 0) + (int) ($stats['inProgress'] ?? 0);
$availVehiclesCount = max(0, (int) ($stats['vehicles'] ?? 0) - (int) ($stats['vehiclesBusy'] ?? 0));
$fleetUtilization = ((int) ($stats['vehicles'] ?? 0) > 0) ? round(((int) ($stats['vehiclesBusy'] ?? 0) / (int) $stats['vehicles']) * 100, 1) : 0;
?>

<div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1650px] mx-auto w-full flex-1">
    
    <!-- Page Title & Dispatch Subheader -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">Game Drive Dispatch Center</h1>
            <p class="text-xs font-semibold text-slate-400 mt-0.5">
                Assign 4x4 Jeeps to upcoming game drives, manage driver pairing, and monitor live safari fleet status
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-black bg-white border border-[#E2E8F0] shadow-2xs text-slate-600 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Park Dispatch: Active</span>
            </span>
        </div>
    </div>

    <!-- 4 Top Operations KPI Cards (Tablet Layout matching Admin, FO & Finance) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Card 1: Pending Pairing -->
        <a href="<?= url('/staff/operations_coordinator?date=pending') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-orange-200 transition-all cursor-pointer block <?= $mode === 'pending' ? 'ring-2 ring-[#F68A1E]' : '' ?>">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Pairing</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                    <?= (int) ($stats['globalPending'] ?? 0) ?> <span class="text-xs font-bold text-slate-400">Drives</span>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black <?= (int) ($stats['globalPending'] ?? 0) > 0 ? 'text-[#C2410C] bg-[#FFF7ED] border border-[#FED7AA]' : 'text-emerald-700 bg-emerald-50 border border-emerald-200' ?> px-2 py-0.5 rounded-full">
                    <span><?= (int) ($stats['globalPending'] ?? 0) > 0 ? 'Action Required &bull; Pair Jeeps' : 'All Drives Paired' ?></span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">pending_actions</span>
            </div>
        </a>

        <!-- Card 2: Today's Safaris -->
        <a href="<?= url('/staff/operations_coordinator?date=today') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-amber-200 transition-all cursor-pointer block <?= $mode === 'today' ? 'ring-2 ring-[#F68A1E]' : '' ?>">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Today's Safaris</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                    <?= (int) ($stats['todayTotal'] ?? 0) ?> <span class="text-xs font-bold text-slate-400">Drives</span>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-amber-800 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                    <span><?= (int) ($stats['activeDrivesToday'] ?? 0) ?> Active Live Drives</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">explore</span>
            </div>
        </a>

        <!-- Card 3: Tomorrow's Safaris -->
        <a href="<?= url('/staff/operations_coordinator?date=tomorrow') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-sky-200 transition-all cursor-pointer block <?= $mode === 'tomorrow' ? 'ring-2 ring-sky-500' : '' ?>">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Tomorrow's Safaris</span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                    <?= (int) ($stats['tomorrowTotal'] ?? 0) ?> <span class="text-xs font-bold text-slate-400">Scheduled</span>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200">
                    <span>Next Day Prep &bull; <?= (int) ($stats['upcomingTotal'] ?? 0) ?> Upcoming</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">wb_sunny</span>
            </div>
        </a>

        <!-- Card 4: 4x4 Fleet Status -->
        <a href="<?= url('/staff/operations_coordinator/vehicles') ?>"
           class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-emerald-200 transition-all cursor-pointer block">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">4x4 Fleet Readiness</span>
                <h3 class="text-xl sm:text-2xl font-black text-emerald-600 font-display mt-1">
                    <?= $availVehiclesCount ?> <span class="text-xs font-bold text-slate-400">/ <?= (int) ($stats['vehicles'] ?? 0) ?> Free</span>
                </h3>
                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    <span><?= (int) ($stats['vehiclesBusy'] ?? 0) ?> In Service &bull; Fleet Ready</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                <span class="material-symbols-outlined text-[24px]">directions_car</span>
            </div>
        </a>

    </div>

    <!-- Middle Bento Grid (Game Drive Demand Spline Chart + 4x4 Fleet Gauge) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left 8-Cols: Real Safari Activity & Demand Spline Wave Chart -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
            
            <!-- Chart Header with Interactive Range Toggle & Legend -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]" id="safariChartDot"></span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider" id="safariChartTitle">Game Drive Dispatch &amp; Demand Flow</h3>
                    </div>
                    <p class="text-xs font-medium text-slate-400 mt-0.5" id="safariChartSubtitle">
                        7-day operational schedule &bull; Morning vs Evening game drives
                    </p>
                </div>
                
                <!-- Toggle Buttons & Legend Badges -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <!-- Toggle Pills -->
                    <div class="inline-flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1">
                        <button type="button" id="btnMode7Days"
                                class="px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer">
                            Upcoming 7 Days
                        </button>
                        <button type="button" id="btnMode30Days"
                                class="px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer">
                            Past 30 Days
                        </button>
                    </div>

                    <!-- Legend Badges -->
                    <div class="hidden sm:flex items-center gap-1.5 text-xs font-bold bg-[#F4F6FA] p-1 rounded-full border border-slate-200/80 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-black border border-amber-200" id="legendBadge1">
                            &bull; Morning Safari
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-[#C2410C] text-[11px] font-black border border-orange-200" id="legendBadge2">
                            &bull; Evening Safari
                        </span>
                    </div>
                </div>
            </div>

            <!-- Real-Time Metrics Strip -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryDrivesLabel">Period Game Drives</span>
                    <span class="text-base sm:text-lg font-black text-[#F68A1E] font-display" id="summaryDrivesValue">
                        <?= array_sum(array_column($safariVolume7Days ?? [], 'safaris')) ?> Drives
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryGuestsLabel">Guest Seats Dispatched</span>
                    <span class="text-base sm:text-lg font-black text-[#0F172A] font-display" id="summaryGuestsValue">
                        <?= array_sum(array_column($safariVolume7Days ?? [], 'guests')) ?> Guests
                    </span>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block" id="summaryFleetLabel">Fleet In Service</span>
                    <span class="text-base sm:text-lg font-black text-emerald-600 font-display" id="summaryFleetValue">
                        <?= (int) ($stats['vehiclesBusy'] ?? 0) ?> / <?= (int) ($stats['vehicles'] ?? 0) ?> Jeeps
                    </span>
                </div>
            </div>

            <!-- Chart Canvas -->
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="safariDispatchChart"></canvas>
            </div>
        </div>

        <!-- Right 4-Cols: Fleet Utilization Arc & Meal Operations Card -->
        <div class="lg:col-span-4 space-y-5 flex flex-col justify-between">
            
            <!-- Fleet Utilization 180° Semi-Circular Gauge (Matching Admin, FO & Finance) -->
            <div class="bg-white rounded-3xl p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)]">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-black text-xs text-slate-400 uppercase tracking-wider">4x4 Fleet Utilization</h3>
                    <span class="text-xs font-bold text-slate-500">Today's Dispatch</span>
                </div>
                
                <!-- Semi-Circular Radial Doughnut Gauge -->
                <div class="relative w-48 h-28 mx-auto my-3 flex items-center justify-center">
                    <canvas id="fleetUtilizationGaugeChart"></canvas>
                    <div class="absolute bottom-2 text-center">
                        <span class="text-2xl font-black text-[#0F172A] font-display"><?= $fleetUtilization ?>%</span>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide">In Service</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 text-center text-xs">
                    <div class="bg-orange-50/60 rounded-xl p-2.5 border border-orange-100">
                        <span class="block text-[10px] font-black text-[#C2410C] uppercase">In Service</span>
                        <span class="text-xs font-black text-[#C2410C] truncate block mt-0.5">
                            <?= (int) ($stats['vehiclesBusy'] ?? 0) ?> Jeeps
                        </span>
                    </div>
                    <div class="bg-emerald-50/60 rounded-xl p-2.5 border border-emerald-100">
                        <span class="block text-[10px] font-black text-emerald-800 uppercase">Available</span>
                        <span class="text-xs font-black text-emerald-700 truncate block mt-0.5">
                            <?= $availVehiclesCount ?> Free
                        </span>
                    </div>
                </div>
            </div>

            <!-- F&B Meal Operations Callout Card -->
            <div class="bg-gradient-to-br from-[#0F172A] to-slate-800 text-white rounded-3xl p-5 shadow-lg relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#F68A1E]/10 rounded-full blur-2xl pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#F68A1E]">Dining &amp; Kitchen</span>
                        <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">restaurant</span>
                    </div>
                    <h4 class="text-base font-black font-display">F&amp;B Meal Operations</h4>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        <?= (int) ($stats['meals'] ?? 0) ?> meal servings scheduled today across <?= (int) ($stats['mealGuests'] ?? 0) ?> resident guests.
                    </p>
                    <div class="flex items-center gap-2 mt-2.5 text-[11px] text-slate-400">
                        <span>B'fast: <strong class="text-white"><?= (int) ($stats['breakfastCount'] ?? 0) ?></strong></span>
                        <span>&bull;</span>
                        <span>Lunch: <strong class="text-white"><?= (int) ($stats['lunchCount'] ?? 0) ?></strong></span>
                        <span>&bull;</span>
                        <span>Dinner: <strong class="text-white"><?= (int) ($stats['dinnerCount'] ?? 0) ?></strong></span>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <a href="<?= url('/staff/operations_coordinator/meals') ?>"
                       class="flex-1 inline-flex items-center justify-center gap-1 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-sm transition-colors">
                        <span>Open Meal Operations</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                </div>
            </div>

        </div>

    </div>

    <!-- Scope Navigation Pills & Toolbar -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] space-y-4">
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
                    <span class="material-symbols-outlined text-[16px]">event_upcoming</span>
                    <span>Upcoming (<?= (int) ($stats['upcomingTotal'] ?? 0) ?>)</span>
                </a>
                <a href="<?= url('/staff/operations_coordinator?date=all') ?>"
                   class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                    <span class="material-symbols-outlined text-[16px]">all_inclusive</span>
                    <span>All Scheduled Drives</span>
                </a>
            </div>

            <!-- Custom Date Picker Form -->
            <form method="get" action="<?= url('/staff/operations_coordinator') ?>" class="flex items-center gap-2">
                <input type="date" name="date" value="<?= e($viewDate ?? $today) ?>"
                       class="bg-slate-50 hover:bg-white text-slate-700 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none focus:border-[#F68A1E] transition-all">
                <button type="submit" class="bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-colors cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        <!-- Instant Sub-filter buttons -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1 text-xs">
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Quick Filter:</span>
                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200/80">
                    <button type="button" onclick="applyDispatchFilter('all', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-black transition-all bg-white text-[#0F172A] shadow-2xs">
                        All Drives
                    </button>
                    <button type="button" onclick="applyDispatchFilter('pending', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-[#C2410C]">
                        Unpaired Only
                    </button>
                    <button type="button" onclick="applyDispatchFilter('assigned', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-emerald-700">
                        Paired Jeeps
                    </button>
                    <button type="button" onclick="applyDispatchFilter('active', this)" class="dispatch-filter-btn px-3 py-1 rounded-lg text-xs font-bold transition-all text-slate-600 hover:text-sky-700">
                        Active Live
                    </button>
                </div>
            </div>

            <span class="text-slate-400 font-semibold text-[11px]">
                Showing <strong class="text-[#0F172A] font-black"><?= count($safaris) ?></strong> drives in view
            </span>
        </div>
    </div>

    <!-- Safari Dispatch Stream (Grouped by Date & Slot) -->
    <?php if (empty($safaris)): ?>
        <div class="bg-white rounded-3xl p-12 text-center border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)]">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200 shadow-2xs">
                <span class="material-symbols-outlined text-[30px]">explore_off</span>
            </div>
            <h3 class="text-base font-black text-[#0F172A]">No Safaris Found in Selected Scope</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">All game drive dispatch allocations are currently up to date for this period.</p>
            <div class="mt-4">
                <a href="<?= url('/staff/operations_coordinator?date=all') ?>" class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-colors">
                    <span>View All Scheduled Drives</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php
            // Group safaris by date
            $safarisByDate = [];
            foreach ($safaris as $s) {
                $dateKey = (string) $s['safari_date'];
                $safarisByDate[$dateKey][] = $s;
            }
            ksort($safarisByDate);
        ?>

        <div class="space-y-6">
            <div id="dispatchEmptyFiltered" class="hidden bg-white rounded-3xl p-8 text-center border border-[#E2E8F0]">
                <p class="text-xs text-slate-400 font-bold">No game drives match your filter query.</p>
            </div>

            <?php foreach ($safarisByDate as $date => $dateSafaris): ?>
                <?php
                    $safarisBySlot = [];
                    foreach ($dateSafaris as $s) {
                        $slotKey = (string) ($s['slot_name'] ?? 'Flexible');
                        $safarisBySlot[$slotKey][] = $s;
                    }
                ?>
                <div class="dispatch-group bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
                    
                    <!-- Date Header Strip -->
                    <div class="p-4 sm:p-5 border-b border-[#FED7AA]/60 flex flex-col md:flex-row md:items-center justify-between gap-3.5 bg-gradient-to-r from-[#FFF7ED] via-orange-50/40 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-white text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs shrink-0">
                                <span class="material-symbols-outlined text-[24px]">calendar_month</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-black text-base text-[#0F172A] font-display"><?= e(format_date($date)) ?></h3>
                                    <?php if ($date === $today): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-[#F68A1E] text-white tracking-wider uppercase">Today</span>
                                    <?php elseif ($date === $tomorrow): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-sky-500 text-white tracking-wider uppercase">Tomorrow</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-[11px] text-slate-400 font-medium">Daily Game Drive Dispatch Roster</span>
                            </div>
                        </div>

                        <!-- Session Breakdown Pills -->
                        <div class="flex flex-wrap items-center gap-2">
                            <?php foreach ($safarisBySlot as $slotK => $slotItems): ?>
                                <?php 
                                    $sConf = $slotDesignConfig[$slotK] ?? [
                                        'name' => $slotK,
                                        'icon' => 'schedule',
                                        'label' => $slotK,
                                        'pill' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    ]; 
                                ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold border <?= $sConf['pill'] ?> shadow-2xs">
                                    <span class="material-symbols-outlined text-[15px]"><?= $sConf['icon'] ?></span>
                                    <span class="font-extrabold uppercase tracking-wide text-[11px]"><?= e($sConf['label']) ?>:</span>
                                    <strong><?= count($slotItems) ?> <?= count($slotItems) === 1 ? 'Drive' : 'Drives' ?></strong>
                                </span>
                            <?php endforeach; ?>
                            <span class="px-3 py-1 rounded-xl text-xs font-black bg-[#0F172A] text-white shadow-2xs">
                                <?= count($dateSafaris) ?> Total
                            </span>
                        </div>
                    </div>

                    <!-- Session Blocks Inside Date -->
                    <div class="p-4 sm:p-6 space-y-6 bg-[#FAFBFD]">
                        <?php foreach ($safarisBySlot as $slotName => $slotSafaris): ?>
                            <?php
                                $config = $slotDesignConfig[$slotName] ?? [
                                    'name' => $slotName . ' Safari Session',
                                    'icon' => 'schedule',
                                    'tag' => $slotName,
                                    'headerBg' => 'bg-gradient-to-r from-slate-100 to-white',
                                    'sectionBorder' => 'border-slate-200',
                                    'iconBox' => 'bg-slate-100 text-slate-700 border-slate-300',
                                    'pill' => 'bg-slate-100 text-slate-700 border-slate-200',
                                ];

                                $slotGuests = array_sum(array_map(static fn($item) => (int) ($item['guest_count'] ?? 1), $slotSafaris));
                                $slotAssigned = count(array_filter($slotSafaris, static fn($item) => ($item['assignment_status'] ?? '') === 'assigned' && !empty($item['vehicle_id'])));
                                $slotAllAssigned = ($slotAssigned === count($slotSafaris));
                                $firstSlotItem = $slotSafaris[0] ?? null;
                                $slotTimeRange = ($firstSlotItem && !empty($firstSlotItem['start_time'])) 
                                    ? substr((string) $firstSlotItem['start_time'], 0, 5) . ' – ' . substr((string) $firstSlotItem['end_time'], 0, 5)
                                    : '';
                            ?>

                            <div data-slot-section="<?= e($slotName) ?>" class="dispatch-slot-section bg-white rounded-2xl border-2 <?= $config['sectionBorder'] ?> overflow-hidden shadow-xs hover:shadow-md transition-all">
                                
                                <!-- Time Slot Header -->
                                <div class="p-3.5 sm:p-4 border-b <?= $config['sectionBorder'] ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3 <?= $config['headerBg'] ?>">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl <?= $config['iconBox'] ?> border flex items-center justify-center shadow-2xs shrink-0">
                                            <span class="material-symbols-outlined text-[20px]"><?= $config['icon'] ?></span>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="font-black text-sm sm:text-base text-[#0F172A] font-display tracking-tight">
                                                    <?= e($config['name']) ?>
                                                </h4>
                                                <?php if ($slotTimeRange): ?>
                                                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-white/90 text-slate-700 border border-slate-200/80 shadow-2xs">
                                                        <?= e($slotTimeRange) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="text-[11px] text-slate-500 font-semibold">
                                                <?= count($slotSafaris) ?> <?= count($slotSafaris) === 1 ? 'Game Drive' : 'Game Drives' ?> &middot; <?= $slotGuests ?> Guests
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <?php if ($slotAllAssigned): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                                <span class="material-symbols-outlined text-[15px] text-emerald-600">verified</span>
                                                <span>All Jeeps Assigned (<?= $slotAssigned ?>/<?= count($slotSafaris) ?>)</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs">
                                                <span class="material-symbols-outlined text-[15px] text-amber-600">pending_actions</span>
                                                <span><?= $slotAssigned ?>/<?= count($slotSafaris) ?> Assigned</span>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Rows -->
                                <div class="divide-y divide-slate-100 text-xs">
                                    <?php foreach ($slotSafaris as $s): ?>
                                        <?php 
                                            $isAssigned = ($s['assignment_status'] === 'assigned'); 
                                            $searchableText = strtolower($s['booking_reference'] . ' ' . ($s['customer_name'] ?? '') . ' ' . $s['package_name'] . ' ' . ($s['vehicle_name'] ?? '') . ' ' . ($s['driver_name'] ?? '') . ' ' . ($s['driver_phone'] ?? '') . ' ' . ($s['license_plate'] ?? '') . ' ' . ($s['tent_type_name'] ?? '') . ' ' . $slotName);
                                            $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? [];
                                        ?>
                                        <div data-dispatch-item 
                                             data-slot-name="<?= e($slotName) ?>"
                                             data-assignment="<?= $isAssigned ? 'assigned' : 'pending' ?>" 
                                             data-status="<?= e($s['status']) ?>"
                                             data-search="<?= e($searchableText) ?>"
                                             class="dispatch-item p-4 sm:p-5 hover:bg-[#FFFBF5]/60 transition-colors">
                                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                                
                                                <!-- Left: Safari & Booking Details -->
                                                <div class="space-y-2.5 flex-1 min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></span>
                                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                                            <?= e(str_replace('_', ' ', $s['status'])) ?>
                                                        </span>
                                                        <span class="text-slate-600 font-bold text-xs bg-slate-100 px-3 py-0.5 rounded-full inline-flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-[13px]">schedule</span>
                                                            <?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>
                                                        </span>
                                                    </div>

                                                    <div class="text-slate-500 text-xs flex flex-wrap items-center gap-2">
                                                        <span>Booking:</span>
                                                        <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                           class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-0.5 rounded-md border border-[#FED7AA] hover:underline">
                                                            <?= e($s['booking_reference']) ?>
                                                        </a>
                                                        <span>&middot; Guest: <strong class="text-slate-800 font-bold"><?= e($s['customer_name'] ?? 'Guest') ?></strong></span>
                                                        <span>&middot; <strong class="text-slate-800 font-bold"><?= (int) $s['guest_count'] ?></strong> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                                        <?php if (!empty($s['tent_number'])): ?>
                                                            <span>&middot; <span class="text-slate-700 font-bold">Tent <?= e($s['tent_number']) ?></span> (<?= e($s['tent_type_name'] ?? '') ?>)</span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- Assigned Resources Indicator -->
                                                    <div class="pt-0.5 flex flex-wrap items-center gap-2">
                                                        <?php if ($s['assignment_status'] === 'assigned'): ?>
                                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                                <span class="material-symbols-outlined text-[15px]">verified</span>
                                                                <span>Vehicle: <strong><?= e($s['vehicle_name'] ?? 'Assigned') ?></strong><?php if (!empty($s['license_plate'])): ?> <span class="font-mono text-[11px] font-semibold text-emerald-800">(<?= e($s['license_plate']) ?>)</span><?php endif; ?></span>
                                                                <?php if (!empty($s['driver_name'])): ?>
                                                                    <span class="text-emerald-900/30">&middot;</span>
                                                                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-800">
                                                                        <span class="material-symbols-outlined text-[14px]">person</span>
                                                                        <span>Driver: <strong><?= e($s['driver_name']) ?></strong><?php if (!empty($s['driver_phone'])): ?> <span class="font-mono text-[11px] text-emerald-700">(<?= e($s['driver_phone']) ?>)</span><?php endif; ?></span>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs shadow-2xs">
                                                                <span class="material-symbols-outlined text-[15px]">pending_actions</span>
                                                                <span>Pending Vehicle Assignment</span>
                                                            </span>
                                                        <?php endif; ?>

                                                        <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $s['booking_id']) ?>" 
                                                           class="inline-flex items-center gap-1 bg-white hover:bg-sky-50 text-sky-700 hover:text-sky-800 border border-sky-200 px-3 py-1 rounded-2xl font-bold text-xs transition-colors shadow-2xs">
                                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                            <span>Booking Details</span>
                                                        </a>
                                                    </div>
                                                </div>

                                                <!-- Right: Quick Assign Form -->
                                                <form method="post" action="<?= url('/staff/operations_coordinator/assign/safari') ?>" class="flex flex-wrap sm:flex-nowrap items-end gap-2.5 shrink-0 bg-[#F8FAFC] p-3 rounded-2xl border border-slate-200/80 shadow-2xs">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                    <div class="min-w-[170px] flex-1">
                                                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Jeep &amp; Driver</label>
                                                        <select name="vehicle_id" class="w-full border border-slate-200 focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-2.5 py-1.5 text-xs bg-white font-bold text-[#0F172A] outline-none shadow-2xs cursor-pointer">
                                                            <option value="">-- Assign Jeep --</option>
                                                            <?php foreach ($vehicles as $vehicle): ?>
                                                                <?php 
                                                                    $isSelected = (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'];
                                                                    $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true);
                                                                    $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count'];
                                                                ?>
                                                                <option value="<?= (int) $vehicle['id'] ?>" <?= $isSelected ? 'selected' : '' ?> <?= (($isBusy || $tooSmall) && !$isSelected) ? 'disabled' : '' ?>>
                                                                    <?= e($vehicle['name']) ?><?php if (!empty($vehicle['license_plate'])): ?> [<?= e($vehicle['license_plate']) ?>]<?php endif; ?> (<?= (int) $vehicle['capacity'] ?> seats<?php if (!empty($vehicle['driver_name'])): ?> &middot; <?= e($vehicle['driver_name']) ?><?php endif; ?>)<?= ($isBusy && !$isSelected) ? ' - Busy' : (($tooSmall && !$isSelected) ? ' - Full' : '') ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <button type="submit" class="bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black px-4 py-2 rounded-xl shadow-md transition-all cursor-pointer h-[34px]">
                                                        <?= $isAssigned ? 'Update' : 'Assign' ?>
                                                    </button>
                                                </form>

                                            </div>

                                            <!-- Status Transition Lifecycle Actions -->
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
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Fleet Roster Summary Box -->
    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/40 to-white">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">directions_car</span>
                </div>
                <div>
                    <h3 class="font-black text-sm text-[#0F172A] font-display">4x4 Safari Fleet Status (<?= (int) ($stats['vehicles'] ?? 0) ?>)</h3>
                    <p class="text-[11px] text-slate-400 font-semibold"><?= (int) ($stats['vehiclesBusy'] ?? 0) ?> in service today &middot; <?= $availVehiclesCount ?> ready</p>
                </div>
            </div>
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                <span>Manage Fleet</span>
                <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
        </div>

        <div class="divide-y divide-slate-100 text-xs max-h-[300px] overflow-y-auto">
            <?php if (empty($vehicles)): ?>
                <p class="p-8 text-center text-slate-400">No vehicles registered yet.</p>
            <?php else: ?>
                <?php foreach ($vehicles as $vehicle): ?>
                    <?php $busyToday = in_array((int) $vehicle['id'], $busyVehicleIdsToday ?? [], true); ?>
                    <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center text-xs border border-emerald-200 shadow-2xs shrink-0">
                                <span class="material-symbols-outlined text-[16px]">directions_car</span>
                            </div>
                            <div>
                                <div class="font-bold text-[#0F172A] text-xs flex items-center gap-1.5">
                                    <span><?= e($vehicle['name']) ?></span>
                                    <?php if (!empty($vehicle['license_plate'])): ?>
                                        <span class="text-[10px] font-mono font-bold px-1.5 py-0.2 rounded bg-slate-100 text-slate-700 border border-slate-200"><?= e($vehicle['license_plate']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    <?= e($vehicle['type']) ?> &middot; <?= (int) $vehicle['capacity'] ?> Seats
                                    <?php if (!empty($vehicle['driver_name'])): ?>
                                        &middot; <strong class="text-slate-700">Driver: <?= e($vehicle['driver_name']) ?></strong><?php if (!empty($vehicle['driver_phone'])): ?> <span class="font-mono text-[10px] text-slate-600">(<?= e($vehicle['driver_phone']) ?>)</span><?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                            <span class="material-symbols-outlined text-[13px]"><?= $busyToday ? 'sync' : 'check_circle' ?></span>
                            <span><?= $busyToday ? 'On Drive' : 'Available' ?></span>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Chart.js CDN (Fast & Responsive) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Data Preparation for Game Drive Activity Chart
    var volume7Days = <?= json_encode($safariVolume7Days ?? []) ?>;
    var volume30Days = <?= json_encode($safariVolume30Days ?? []) ?>;

    var labels7 = volume7Days.map(function(item) { return item.label; });
    var morning7 = volume7Days.map(function(item) { return item.morning; });
    var evening7 = volume7Days.map(function(item) { return item.evening; });
    var guests7 = volume7Days.map(function(item) { return item.guests; });

    var labels30 = volume30Days.map(function(item) { return item.label; });
    var safaris30 = volume30Days.map(function(item) { return item.safaris; });
    var guests30 = volume30Days.map(function(item) { return item.guests; });

    var total7Safaris = volume7Days.reduce(function(a, b) { return a + b.safaris; }, 0);
    var total7Guests = volume7Days.reduce(function(a, b) { return a + b.guests; }, 0);
    var total30Safaris = volume30Days.reduce(function(a, b) { return a + b.safaris; }, 0);
    var total30Guests = volume30Days.reduce(function(a, b) { return a + b.guests; }, 0);

    // 2. Initialize Game Drive Dispatch Spline Wave Chart
    var chartElem = document.getElementById('safariDispatchChart');
    if (chartElem) {
        var ctx = chartElem.getContext('2d');

        var gradMorning = ctx.createLinearGradient(0, 0, 0, 300);
        gradMorning.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
        gradMorning.addColorStop(1, 'rgba(245, 158, 11, 0.00)');

        var gradEvening = ctx.createLinearGradient(0, 0, 0, 300);
        gradEvening.addColorStop(0, 'rgba(246, 138, 30, 0.28)');
        gradEvening.addColorStop(1, 'rgba(246, 138, 30, 0.00)');

        var safariChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels7,
                datasets: [
                    {
                        label: 'Morning Safari',
                        data: morning7,
                        borderColor: '#F59E0B',
                        backgroundColor: gradMorning,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F59E0B',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Evening Safari',
                        data: evening7,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                        bodyFont: { family: 'Inter', size: 12 },
                        padding: 10,
                        cornerRadius: 12
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Inter', size: 11, weight: '600' }, color: '#94A3B8' }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 4,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            precision: 0,
                            font: { family: 'Inter', size: 11 },
                            color: '#94A3B8'
                        }
                    }
                }
            }
        });

        // 3. Interactive Range Toggle Buttons (Upcoming 7 Days vs Past 30 Days)
        var btn7 = document.getElementById('btnMode7Days');
        var btn30 = document.getElementById('btnMode30Days');
        var chartSub = document.getElementById('safariChartSubtitle');
        var summaryDrivesLabel = document.getElementById('summaryDrivesLabel');
        var summaryDrivesVal = document.getElementById('summaryDrivesValue');
        var summaryGuestsLabel = document.getElementById('summaryGuestsLabel');
        var summaryGuestsVal = document.getElementById('summaryGuestsValue');
        var legendBadge1 = document.getElementById('legendBadge1');
        var legendBadge2 = document.getElementById('legendBadge2');

        if (btn7 && btn30) {
            btn7.addEventListener('click', function () {
                btn7.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn30.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartSub) chartSub.textContent = '7-day operational schedule \u2022 Morning vs Evening game drives';
                if (summaryDrivesLabel) summaryDrivesLabel.textContent = '7-Day Game Drives';
                if (summaryDrivesVal) summaryDrivesVal.textContent = total7Safaris + ' Drives';
                if (summaryGuestsLabel) summaryGuestsLabel.textContent = '7-Day Guest Seats';
                if (summaryGuestsVal) summaryGuestsVal.textContent = total7Guests + ' Guests';
                if (legendBadge1) legendBadge1.textContent = '\u2022 Morning Safari';
                if (legendBadge2) legendBadge2.textContent = '\u2022 Evening Safari';

                safariChart.data.labels = labels7;
                safariChart.data.datasets = [
                    {
                        label: 'Morning Safari',
                        data: morning7,
                        borderColor: '#F59E0B',
                        backgroundColor: gradMorning,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F59E0B',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Evening Safari',
                        data: evening7,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ];
                safariChart.update();
            });

            btn30.addEventListener('click', function () {
                btn30.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn7.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartSub) chartSub.textContent = '30-day recorded game drives & guest turnover';
                if (summaryDrivesLabel) summaryDrivesLabel.textContent = '30-Day Game Drives';
                if (summaryDrivesVal) summaryDrivesVal.textContent = total30Safaris + ' Drives';
                if (summaryGuestsLabel) summaryGuestsLabel.textContent = '30-Day Guest Seats';
                if (summaryGuestsVal) summaryGuestsVal.textContent = total30Guests + ' Guests';
                if (legendBadge1) legendBadge1.textContent = '\u2022 Game Drives';
                if (legendBadge2) legendBadge2.textContent = '\u2022 Guest Seats';

                safariChart.data.labels = labels30;
                safariChart.data.datasets = [
                    {
                        label: 'Game Drives',
                        data: safaris30,
                        borderColor: '#F68A1E',
                        backgroundColor: gradEvening,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F68A1E',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Guest Seats',
                        data: guests30,
                        borderColor: '#0284C7',
                        backgroundColor: 'rgba(2, 132, 199, 0.08)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#0284C7',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ];
                safariChart.update();
            });
        }
    }

    // 4. Fleet Utilization 180° Semi-Circular Gauge (Matching Admin, FO & Finance)
    var gaugeElem = document.getElementById('fleetUtilizationGaugeChart');
    if (gaugeElem) {
        var utilPct = <?= (float) $fleetUtilization ?>;
        var remainingPct = Math.max(0, 100 - utilPct);

        new Chart(gaugeElem, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [utilPct, remainingPct],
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

    // 5. Client-side Dispatch Filters
    window.applyDispatchFilter = function(filter, activeBtn){
        var items = document.querySelectorAll('.dispatch-item');
        var groups = document.querySelectorAll('.dispatch-group');
        var emptyMsg = document.getElementById('dispatchEmptyFiltered');
        var visibleCount = 0;

        document.querySelectorAll('.dispatch-filter-btn').forEach(function(btn){
            btn.classList.remove('bg-white', 'text-[#0F172A]', 'shadow-2xs');
            btn.classList.add('text-slate-600');
        });
        if (activeBtn) {
            activeBtn.classList.remove('text-slate-600');
            activeBtn.classList.add('bg-white', 'text-[#0F172A]', 'shadow-2xs');
        }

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

        document.querySelectorAll('.dispatch-slot-section').forEach(function(s){
            var visibleInSlot = s.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            s.style.display = visibleInSlot > 0 ? '' : 'none';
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

        document.querySelectorAll('.dispatch-slot-section').forEach(function(s){
            var visibleInSlot = s.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            s.style.display = visibleInSlot > 0 ? '' : 'none';
        });

        safariGroups.forEach(function(g){
            var visible = g.querySelectorAll('.dispatch-item:not([style*="display: none"])').length;
            g.style.display = visible > 0 ? '' : 'none';
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', safariVisible > 0);
        }
    };
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>