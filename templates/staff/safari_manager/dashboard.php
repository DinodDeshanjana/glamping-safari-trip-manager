<?php
/**
 * Modern Safari Manager / Operations Dashboard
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
$totalLabel = 'Today\'s Scheduled Safaris';
switch ($mode) {
    case 'all':
        $totalLabel = 'All Scheduled Safaris';
        break;
    case 'upcoming':
        $totalLabel = 'Upcoming Safaris';
        break;
    case 'date':
        $totalLabel = 'Safaris on ' . format_date($viewDate ?? '');
        break;
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">pets</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Safari Dispatch &amp; Operations</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Assign naturalist guides, manage 4x4 safari fleet, and monitor live game drives</p>
                </div>
            </div>

            <!-- Date & Mode Filters Toolbar -->
            <div class="flex flex-wrap items-center gap-3">
                <form method="get" action="<?= url('/staff/safari_manager') ?>" class="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shadow-2xs">
                    <div class="relative flex items-center">
                        <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                               class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-white outline-none shadow-2xs">
                    </div>
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer">
                        Filter
                    </button>
                </form>
                
                <div class="flex items-center gap-1 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shadow-2xs">
                    <a href="<?= url('/staff/safari_manager?date=today') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">Today</a>
                    <a href="<?= url('/staff/safari_manager?date=upcoming') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">Upcoming</a>
                    <a href="<?= url('/staff/safari_manager?date=all') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">All</a>
                </div>
            </div>
        </div>

        <!-- KPI Operational Cards (4-Grid Interactive Cards) — click to filter/open relevant section -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Card 1: Today's Scheduled Safaris — shows all in dispatch roster -->
            <button type="button" onclick="filterSafariDispatch('all')" data-reveal data-reveal-delay="0" data-kpi-filter="all"
               class="kpi-card group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full" aria-label="Show all scheduled safaris" aria-pressed="false">
                <div class="kpi-top-line absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#F68A1E] to-[#FB923C] transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider"><?= $totalLabel ?></span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">explore</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) $stats['total'] ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>View Scheduled Drives</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </button>

            <!-- Card 2: Pending Assignment — filters to pending guide & vehicle pairing -->
            <button type="button" onclick="filterSafariDispatch('pending')" data-reveal data-reveal-delay="50" data-kpi-filter="pending"
               class="kpi-card group relative bg-white hover:bg-[#FFF7ED]/30 rounded-3xl p-5 border border-[#FED7AA] hover:border-[#F68A1E] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full" aria-label="Show pending assignments" aria-pressed="false">
                <div class="kpi-top-line absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-orange-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-[#C2410C] uppercase tracking-wider">Pending Assignment</span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#C2410C] font-display mt-2"><?= (int) $stats['pending'] ?></div>
                </div>
                <div class="text-xs font-bold text-[#C2410C] group-hover:text-[#EA580C] mt-3 pt-2.5 border-t border-amber-100 flex items-center justify-between transition-colors">
                    <span>Pair Guide &amp; Jeep Now</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </button>

            <!-- Card 3: Fully Assigned — filters to assigned -->
            <button type="button" onclick="filterSafariDispatch('assigned')" data-reveal data-reveal-delay="100" data-kpi-filter="assigned"
               class="kpi-card group relative bg-white hover:bg-emerald-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-emerald-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full" aria-label="Show fully assigned safaris" aria-pressed="false">
                <div class="kpi-top-line absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Fully Assigned</span>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-emerald-600 font-display mt-2"><?= (int) $stats['assigned'] ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-emerald-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>View Assigned Only</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </button>

            <!-- Card 4: Queue (Today+) — scrolls to roster and keeps pending filter -->
            <button type="button" onclick="filterSafariDispatch('unassigned')" data-reveal data-reveal-delay="150" data-kpi-filter="unassigned"
               class="kpi-card group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full" aria-label="Show unassigned queue" aria-pressed="false">
                <div class="kpi-top-line absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-400 to-purple-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Queue (Today+)</span>
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">queue</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) $stats['unassigned'] ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>View Assignment Queue</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </button>

        </div>

        <!-- Guides & Vehicles Operational Status — click card to open relevant section -->
        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Guide Team — click anywhere to open Guides management -->
            <div id="guidesSection" onclick="if(!event.target.closest('a')) window.location='<?= url('/staff/safari_manager/guides') ?>'" data-reveal data-reveal-delay="0" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden cursor-pointer hover:border-[#FED7AA] hover:shadow-md transition-all group" role="button" tabindex="0" onkeydown="if(event.key==='Enter') window.location='<?= url('/staff/safari_manager/guides') ?>'" title="Click to manage guides">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-[#FFFBF5] to-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">person_search</span>
                        </div>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Naturalist Guides Team (<?= (int) $stats['guides'] ?>)</h3>
                    </div>
                    <a href="<?= url('/staff/safari_manager/guides') ?>" class="text-xs font-bold text-[#C2410C] hover:underline flex items-center gap-1">
                        <span>Manage Guides</span>
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <?php if ($guides === []): ?>
                        <p class="p-8 text-center text-slate-400">No guides registered yet.</p>
                    <?php else: ?>
                        <?php foreach ($guides as $guide): ?>
                            <?php $busyToday = in_array((int) $guide['id'], $busyGuideIdsToday, true); ?>
                            <div class="p-4 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-xs"><?= e($guide['name']) ?></div>
                                    <div class="text-xs text-slate-400 mt-0.5"><?= $guide['skill'] !== null && $guide['skill'] !== '' ? e($guide['skill']) : 'Senior Naturalist' ?></div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                                    <?= $busyToday ? '● On Drive' : '○ Available' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Vehicle Fleet — click anywhere to open Fleet management -->
            <div id="vehiclesSection" onclick="if(!event.target.closest('a')) window.location='<?= url('/staff/safari_manager/vehicles') ?>'" data-reveal data-reveal-delay="120" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden cursor-pointer hover:border-emerald-200 hover:shadow-md transition-all group" role="button" tabindex="0" onkeydown="if(event.key==='Enter') window.location='<?= url('/staff/safari_manager/vehicles') ?>'" title="Click to manage fleet">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">directions_car</span>
                        </div>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">4x4 Safari Fleet (<?= (int) $stats['vehicles'] ?>)</h3>
                    </div>
                    <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                        <span>Manage Fleet</span>
                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    <?php if ($vehicles === []): ?>
                        <p class="p-8 text-center text-slate-400">No vehicles registered yet.</p>
                    <?php else: ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <?php $busyToday = in_array((int) $vehicle['id'], $busyVehicleIdsToday, true); ?>
                            <div class="p-4 flex items-center justify-between gap-3 hover:bg-[#FFFBF5]/60 transition-colors">
                                <div>
                                    <div class="font-bold text-[#0F172A] text-xs"><?= e($vehicle['name']) ?></div>
                                    <div class="text-xs text-slate-400 mt-0.5"><?= e($vehicle['type']) ?> &middot; <?= (int) $vehicle['capacity'] ?> Seats Max</div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $busyToday ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border-emerald-200' ?>">
                                    <?= $busyToday ? '● On Drive' : '○ Available' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Scheduled Safaris Dispatch Stream — filterable by KPI cards -->
        <div id="dispatch-roster" class="space-y-6">
            <div id="dispatchFilterBar" class="hidden flex flex-wrap items-center gap-2 bg-white p-3 rounded-2xl border border-[#E2E8F0] shadow-sm">
                <span class="text-xs font-black text-slate-400 uppercase tracking-wider px-2">Filter:</span>
                <button type="button" onclick="filterSafariDispatch('all')" data-filter-btn="all" class="filter-btn active px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#F68A1E] text-white border border-[#F68A1E]">All (<?= (int) $stats['total'] ?>)</button>
                <button type="button" onclick="filterSafariDispatch('pending')" data-filter-btn="pending" class="filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-[#E2E8F0] hover:bg-[#FFF7ED]">Pending (<?= (int) $stats['pending'] ?>)</button>
                <button type="button" onclick="filterSafariDispatch('assigned')" data-filter-btn="assigned" class="filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-[#E2E8F0] hover:bg-emerald-50">Assigned (<?= (int) $stats['assigned'] ?>)</button>
                <button type="button" onclick="filterSafariDispatch('unassigned')" data-filter-btn="unassigned" class="filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-slate-600 border border-[#E2E8F0] hover:bg-indigo-50">Queue (<?= (int) $stats['unassigned'] ?>)</button>
                <span id="dispatchFilterCount" class="ml-auto text-xs font-bold text-slate-400"></span>
                <button type="button" onclick="filterSafariDispatch('all')" class="text-xs font-bold text-[#C2410C] hover:underline ml-2">Clear</button>
            </div>
            <div id="dispatchEmptyFiltered" class="hidden bg-white rounded-3xl border border-dashed border-[#E2E8F0] p-8 text-center">
                <span class="material-symbols-outlined text-3xl text-slate-300">filter_alt_off</span>
                <p class="text-sm font-bold text-slate-500 mt-1">No safaris match this filter.</p>
                <button type="button" onclick="filterSafariDispatch('all')" class="mt-2 text-xs font-bold text-[#F68A1E] hover:underline">Show all</button>
            </div>
        <?php if ($grouped === []): ?>
            <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-12 text-center">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">pets</span>
                <h3 class="font-bold text-sm text-[#0F172A]">No Safaris To Assign</h3>
                <p class="text-xs text-slate-400 mt-1"><?= $mode === 'all' ? 'All safaris have been assigned or none are scheduled yet.' : 'No scheduled safaris for this view. Try "Upcoming" or "All".' ?></p>
            </div>
        <?php else: ?>
            <?php $groupIdx = 0; foreach ($grouped as $date => $safaris): ?>
                <div data-reveal data-reveal-delay="<?= ($groupIdx++ * 110) ?>" data-dispatch-group class="dispatch-group bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                    
                    <!-- Warm Luxury Date Header -->
                    <div class="p-4 sm:p-5 border-b border-[#FED7AA]/60 flex items-center justify-between bg-gradient-to-r from-[#FFF7ED] via-orange-50/40 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-white text-[#F68A1E] border border-[#FED7AA] flex items-center justify-center shadow-2xs">
                                <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                            </div>
                            <div>
                                <h3 class="font-black text-sm text-[#0F172A] font-display"><?= e(format_date($date)) ?></h3>
                                <span class="text-[11px] text-slate-400 font-medium">Daily Game Drive Dispatch Roster</span>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <?= count($safaris) ?> Game <?= count($safaris) === 1 ? 'Drive' : 'Drives' ?>
                        </span>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($safaris as $s): ?>
                            <?php $isAssigned = ($s['assignment_status'] === 'assigned'); $isUnassigned = !$isAssigned; ?>
                            <div data-dispatch-item data-assignment="<?= $isAssigned ? 'assigned' : 'pending' ?>" data-unassigned="<?= $isUnassigned ? '1' : '0' ?>" data-status="<?= e($s['status']) ?>" class="dispatch-item p-5 hover:bg-[#FFFBF5]/40 transition-colors">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                    
                                    <!-- Left: Safari & Booking Details -->
                                    <div class="space-y-2 flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></span>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $statusColors[$s['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                                <?= e(str_replace('_', ' ', $s['status'])) ?>
                                            </span>
                                            <span class="text-slate-500 font-bold text-xs bg-slate-100 px-2.5 py-0.5 rounded-lg">
                                                <?= e($s['slot_name']) ?> Slot: <?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>
                                            </span>
                                        </div>

                                        <div class="text-slate-500 text-xs flex flex-wrap items-center gap-2">
                                            <span>Booking</span>
                                            <a href="<?= url('/booking/' . (int) $s['booking_id']) ?>" class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2 py-0.5 rounded-md border border-[#FED7AA] hover:underline">
                                                <?= e($s['booking_reference']) ?>
                                            </a>
                                            <span>&middot; <?= (int) $s['guest_count'] ?> <?= (int) $s['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                            <span>&middot; <?= e($s['tent_type_name']) ?></span>
                                        </div>

                                        <div class="pt-0.5">
                                            <?php if ($s['assignment_status'] === 'assigned'): ?>
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-xl font-bold text-xs">
                                                    <span class="material-symbols-outlined text-[15px]">check_circle</span>
                                                    <span>Assigned: <?= e($s['guide_name'] ?? 'No guide') ?> &plus; <?= e($s['vehicle_name'] ?? 'No vehicle') ?></span>
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1 rounded-xl font-bold text-xs">
                                                    <span class="material-symbols-outlined text-[15px]">schedule</span>
                                                    <span>Pending Guide &amp; Vehicle Pairing</span>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Right: Quick Assign Form -->
                                    <form method="post" action="<?= url('/staff/safari_manager/assign/safari') ?>" class="flex flex-wrap sm:flex-nowrap items-end gap-2.5 shrink-0 bg-[#F8FAFC] p-3 rounded-2xl border border-slate-200/80 shadow-2xs">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        
                                        <!-- Guide Select -->
                                        <div class="min-w-[150px] flex-1 sm:flex-initial">
                                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1">Guide</label>
                                            <div class="relative">
                                                <select name="guide_id" class="w-full appearance-none border border-slate-200 focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl pl-3 pr-8 py-2 text-xs bg-white font-bold text-[#0F172A] outline-none shadow-2xs transition-all cursor-pointer">
                                                    <option value="">-- Select Guide --</option>
                                                    <?php $busyGuidesIds = $busyGuides[(int) $s['id']] ?? []; ?>
                                                    <?php foreach ($guides as $guide): ?>
                                                        <?php $isBusy = in_array((int) $guide['id'], $busyGuidesIds, true); ?>
                                                        <option value="<?= (int) $guide['id'] ?>" <?= (int) ($s['guide_id'] ?? 0) === (int) $guide['id'] ? 'selected' : '' ?> <?= $isBusy ? 'disabled' : '' ?>>
                                                            <?= e($guide['name']) ?><?= $isBusy ? ' (busy)' : '' ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="material-symbols-outlined text-[16px] text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none">expand_more</span>
                                            </div>
                                        </div>

                                        <!-- Vehicle Select -->
                                        <div class="min-w-[150px] flex-1 sm:flex-initial">
                                            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1">Vehicle</label>
                                            <div class="relative">
                                                <select name="vehicle_id" class="w-full appearance-none border border-slate-200 focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl pl-3 pr-8 py-2 text-xs bg-white font-bold text-[#0F172A] outline-none shadow-2xs transition-all cursor-pointer">
                                                    <option value="">-- Select Jeep --</option>
                                                    <?php $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? []; ?>
                                                    <?php foreach ($vehicles as $vehicle): ?>
                                                        <?php $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true); ?>
                                                        <?php $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count']; ?>
                                                        <option value="<?= (int) $vehicle['id'] ?>" <?= (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'] ? 'selected' : '' ?> <?= ($isBusy || $tooSmall) ? 'disabled' : '' ?>>
                                                            <?= e($vehicle['name']) ?> (<?= (int) $vehicle['capacity'] ?> seats)<?= $isBusy ? ' - busy' : ($tooSmall ? ' - small' : '') ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="material-symbols-outlined text-[16px] text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none">expand_more</span>
                                            </div>
                                        </div>

                                        <!-- Assign Button -->
                                        <button type="submit" class="bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black px-4 py-2 rounded-xl shadow-md shadow-orange-500/20 hover:shadow-lg transition-all cursor-pointer h-[34px] flex items-center justify-center shrink-0">
                                            Assign
                                        </button>
                                    </form>

                                </div>

                                <!-- Status Transition Actions -->
                                <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                    <div class="flex flex-wrap gap-2 mt-3 pt-2.5 border-t border-slate-100">
                                        <?php if ($s['status'] === 'assigned'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="ready"
                                                        class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Mark Ready</button>
                                            </form>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="in_progress"
                                                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Start Drive</button>
                                            </form>
                                        <?php elseif ($s['status'] === 'ready'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="in_progress"
                                                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Start Drive</button>
                                            </form>
                                        <?php elseif ($s['status'] === 'in_progress'): ?>
                                            <form method="post" action="<?= url('/staff/safari_manager/update-status') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <button type="submit" name="new_status" value="completed"
                                                        class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Complete Drive</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

<script>
(function(){
  var filterBar = document.getElementById('dispatchFilterBar');
  var emptyMsg = document.getElementById('dispatchEmptyFiltered');
  var barVisible = false;
  function updateKpiActive(filter){
    document.querySelectorAll('.kpi-card').forEach(function(c){
      var f = c.getAttribute('data-kpi-filter');
      var topLine = c.querySelector('.kpi-top-line');
      var isActive = (f === filter);
      if(isActive){
        c.classList.add('ring-2','ring-[#F68A1E]','ring-offset-2','border-[#F68A1E]');
        if(topLine){ topLine.classList.remove('h-1','opacity-90'); topLine.classList.add('h-1.5','opacity-100','shadow-sm'); }
        c.setAttribute('aria-pressed','true');
      } else {
        c.classList.remove('ring-2','ring-[#F68A1E]','ring-offset-2','border-[#F68A1E]');
        if(topLine){ topLine.classList.add('h-1','opacity-90'); topLine.classList.remove('h-1.5','shadow-sm'); }
        c.setAttribute('aria-pressed','false');
      }
    });
    document.querySelectorAll('#dispatchFilterBar .filter-btn').forEach(function(b){
      var f = b.getAttribute('data-filter-btn');
      if(f === filter){
        b.classList.add('bg-[#F68A1E]','text-white','border-[#F68A1E]');
        b.classList.remove('bg-white','text-slate-600','border-[#E2E8F0]');
      } else {
        b.classList.remove('bg-[#F68A1E]','text-white','border-[#F68A1E]');
        b.classList.add('bg-white','text-slate-600','border-[#E2E8F0]');
      }
    });
  }
  window.filterSafariDispatch = function(filter){
    var items = document.querySelectorAll('.dispatch-item');
    var groups = document.querySelectorAll('.dispatch-group');
    var visibleCount = 0;
    if(filter !== 'all' && !barVisible){
      filterBar.classList.remove('hidden');
      barVisible = true;
    }
    if(filter === 'all'){
      // keep bar visible after first filter for UX, unless user clears
    }
    updateKpiActive(filter);
    // filter items
    items.forEach(function(el){
      var assignment = el.getAttribute('data-assignment');
      var unassigned = el.getAttribute('data-unassigned');
      var show = false;
      if(filter === 'all') show = true;
      else if(filter === 'pending') show = (assignment === 'pending');
      else if(filter === 'assigned') show = (assignment === 'assigned');
      else if(filter === 'unassigned') show = (unassigned === '1');
      el.style.display = show ? '' : 'none';
      if(show) visibleCount++;
    });
    // hide empty groups
    groups.forEach(function(g){
      var visibleInGroup = g.querySelectorAll('.dispatch-item:not([style*=\"display: none\"])').length;
      // fallback if style not yet applied
      if(visibleInGroup === 0){
        var totalInGroup = g.querySelectorAll('.dispatch-item').length;
        if(visibleCount === 0 && totalInGroup > 0){
          // will handle emptyMsg
        }
        g.style.display = 'none';
      } else {
        g.style.display = '';
      }
    });
    // count and empty state
    var countEl = document.getElementById('dispatchFilterCount');
    if(countEl) countEl.textContent = visibleCount + ' shown';
    if(emptyMsg){
      if(visibleCount === 0 && document.querySelectorAll('.dispatch-item').length > 0){
        emptyMsg.classList.remove('hidden');
      } else {
        emptyMsg.classList.add('hidden');
      }
    }
    // scroll to roster smoothly on first filter
    var roster = document.getElementById('dispatch-roster');
    if(roster){
      var y = roster.getBoundingClientRect().top + window.pageYOffset - 96;
      window.scrollTo({top: y, behavior: 'smooth'});
    }
  };
  // auto open relevant section if hash present
  if(window.location.hash === '#dispatch-roster'){
    setTimeout(function(){ filterBar && filterBar.classList.remove('hidden'); barVisible=true; }, 200);
  }
  // guides/vehicles cards already navigate, no extra JS needed
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>