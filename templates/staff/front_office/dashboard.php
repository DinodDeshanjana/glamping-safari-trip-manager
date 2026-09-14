<?php
/**
 * Redesigned Front Office Officer Dashboard — Modern Tablet SaaS Layout
 * Adapted for Yala Glamping & Wildlife Safari Trip Management System
 * Primary Palette: Sunset Orange (#F68A1E), Charcoal Slate (#0F172A), Soft Canvas (#F4F6FA)
 */

include __DIR__ . '/../../layouts/header.php';

$occupancyRate = ($totalTents > 0) ? round(($occupiedTents / $totalTents) * 100, 1) : 0;
$availableTents = (int) ($availableTents ?? max(0, (int) $totalTents - (int) $occupiedTents));
$reservedTents = (int) ($reservedTents ?? 0);
$inHouseGuestsEstimate = (int) ($inHouseGuestsEstimate ?? (($occupiedTents * 2) + $arrivalsCount));
?>

<div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1650px] mx-auto w-full flex-1">
            
            <!-- Page Title & Date Subheader -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight">Front Office Command Center</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-0.5">
                        <?= e(format_date(date('Y-m-d'))) ?> &middot; Real-time arrivals, departures &amp; in-house guest management
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-black bg-white border border-[#E2E8F0] shadow-2xs text-slate-600 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
                        <span>Shift: Active Roster</span>
                    </span>
                </div>
            </div>

            <!-- 4 Top Modern KPI Cards (Styled like Admin Dashboard) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                
                <!-- Card 1: Arrivals Today -->
                <a href="<?= url('/staff/front_office/arrivals') ?>"
                   class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-emerald-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Arrivals Today</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= (int) $arrivalsCount ?> <span class="text-xs font-bold text-slate-400">Scheduled</span>
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span>Check-In Roster</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">flight_land</span>
                    </div>
                </a>

                <!-- Card 2: Departures Today -->
                <a href="<?= url('/staff/front_office/departures') ?>"
                   class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-orange-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Departures Today</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= (int) $departuresCount ?> <span class="text-xs font-bold text-slate-400">Scheduled</span>
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-[#C2410C] bg-[#FFF7ED] px-2 py-0.5 rounded-full border border-[#FED7AA]">
                            <span>Pending Check-Out</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">flight_takeoff</span>
                    </div>
                </a>

                <!-- Card 3: In-House Guests / Residents -->
                <a href="<?= url('/staff/front_office/in-house') ?>"
                   class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-sky-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">In-House Residents</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= (int) $inHouseGuestsEstimate ?> <span class="text-xs font-bold text-slate-400">Guests</span>
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full border border-sky-200">
                            <span><?= (int) $occupiedTents ?> Suites Occupied</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-sky-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">groups</span>
                    </div>
                </a>

                <!-- Card 4: Suite Occupancy Rate -->
                <a href="<?= url('/staff/front_office/tent-status') ?>"
                   class="group bg-white rounded-3xl p-5 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between gap-3 hover:shadow-md hover:border-purple-200 transition-all cursor-pointer block">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Suite Occupancy</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-1">
                            <?= $occupancyRate ?>%
                        </h3>
                        <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-black text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">
                            <span><?= $availableTents ?> of <?= (int) $totalTents ?> Available</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 group-hover:bg-purple-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[24px]">hotel</span>
                    </div>
                </a>

            </div>

            <!-- Middle Bento Grid (Spline Movement Chart + Radial Occupancy Arc) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Left 8-Cols: 7-Day Movement Spline Wave Chart & Details Summary -->
                <div class="lg:col-span-8 bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
                    
                    <!-- Chart Header with Interactive Range Toggle & Legend -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]" id="movementChartDot"></span>
                                <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider" id="movementChartTitle">Weekly Guest Movements</h3>
                            </div>
                            <p class="text-xs font-medium text-slate-400 mt-0.5" id="movementChartSubtitle">
                                Week of <?= date('M j', strtotime($weekStartDate ?? 'this week monday')) ?> &ndash; <?= date('M j, Y', strtotime($weekEndDate ?? 'this week sunday')) ?> &middot; Arrivals vs Departures
                            </p>
                        </div>
                        
                        <!-- Toggle Buttons & Legend Badges -->
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <!-- Toggle Pills -->
                            <div class="inline-flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1">
                                <button type="button" id="btnModeWeekly"
                                        class="px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer">
                                    This Week (7 Days)
                                </button>
                                <button type="button" id="btnMode30Days"
                                        class="px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer">
                                    Past 30 Days
                                </button>
                            </div>

                            <!-- Legend Badges -->
                            <div class="hidden sm:flex items-center gap-1.5 text-xs font-bold bg-[#F4F6FA] p-1 rounded-full border border-slate-200/80 shrink-0">
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-black flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                                    <span>Arrivals: <strong id="legendArrivalsTotal"><?= (int) ($weeklyArrivalsTotal ?? 0) ?></strong></span>
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-orange-50 text-[#C2410C] text-[11px] font-black flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
                                    <span>Departures: <strong id="legendDeparturesTotal"><?= (int) ($weeklyDeparturesTotal ?? 0) ?></strong></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Summary Metric Strip (4 Stat Cards) -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100/90">
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider" id="statCardArrivalsLabel">Weekly Arrivals</div>
                            <div class="text-xl sm:text-2xl font-black text-emerald-600 font-display mt-0.5" id="statCardArrivalsVal"><?= (int) ($weeklyArrivalsTotal ?? 0) ?></div>
                            <div class="text-[10px] text-slate-400 font-semibold mt-0.5" id="statCardArrivalsSub">Scheduled check-ins</div>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100/90">
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider" id="statCardDeparturesLabel">Weekly Departures</div>
                            <div class="text-xl sm:text-2xl font-black text-[#C2410C] font-display mt-0.5" id="statCardDeparturesVal"><?= (int) ($weeklyDeparturesTotal ?? 0) ?></div>
                            <div class="text-[10px] text-slate-400 font-semibold mt-0.5" id="statCardDeparturesSub">Scheduled check-outs</div>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100/90">
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider" id="statCardNetFlowLabel">Net Movement</div>
                            <?php $netFlow = (int) ($weeklyArrivalsTotal ?? 0) - (int) ($weeklyDeparturesTotal ?? 0); ?>
                            <div class="text-xl sm:text-2xl font-black <?= $netFlow >= 0 ? 'text-emerald-600' : 'text-amber-600' ?> font-display mt-0.5" id="statCardNetFlowVal">
                                <?= ($netFlow >= 0 ? '+' : '') . $netFlow ?>
                            </div>
                            <div class="text-[10px] text-slate-400 font-semibold mt-0.5" id="statCardNetFlowSub">In-house turnover</div>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-2xl p-3 border border-slate-100/90">
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Next Upcoming</div>
                            <?php if (!empty($nextUpcoming)): ?>
                                <div class="text-xs font-black text-[#0F172A] font-mono mt-1 truncate" id="statCardNextUpcomingRef" title="<?= e($nextUpcoming[0]['booking_reference']) ?>">
                                    <?= e($nextUpcoming[0]['booking_reference']) ?>
                                </div>
                                <div class="text-[10px] font-bold text-[#F68A1E] mt-0.5 truncate" id="statCardNextUpcomingDetail">
                                    <?= date('M j', strtotime($nextUpcoming[0]['check_in'])) ?> &bull; Suite <?= e($nextUpcoming[0]['tent_number']) ?>
                                </div>
                            <?php else: ?>
                                <div class="text-xs font-bold text-slate-400 mt-1" id="statCardNextUpcomingRef">None scheduled</div>
                                <div class="text-[10px] text-slate-400 mt-0.5" id="statCardNextUpcomingDetail">No upcoming arrivals</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Zero Notice Banner (Shown when selected range has 0 movement) -->
                    <div id="zeroNoticeBanner" class="<?= (($weeklyArrivalsTotal ?? 0) === 0 && ($weeklyDeparturesTotal ?? 0) === 0) ? 'flex' : 'hidden' ?> items-center gap-2.5 px-3.5 py-2.5 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-amber-900 text-xs">
                        <span class="material-symbols-outlined text-[18px] text-amber-600 shrink-0">info</span>
                        <span class="font-medium leading-tight">
                            Zero check-ins or check-outs scheduled for this week (<?= date('M j', strtotime($weekStartDate ?? 'today')) ?> &ndash; <?= date('M j', strtotime($weekEndDate ?? 'today')) ?>). Displaying live baseline activity. Click <strong>"Past 30 Days"</strong> to inspect previous turnover.
                        </span>
                    </div>

                    <!-- Chart Canvas -->
                    <div class="relative h-56 sm:h-64 w-full">
                        <canvas id="frontOfficeMovementChart"></canvas>
                    </div>

                    <!-- 7-Day Daily Movement Summary Strip (Mon - Sun) -->
                    <div class="pt-2 border-t border-slate-100" id="weeklySummaryStrip">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">7-Day Daily Breakdown</div>
                        <div class="grid grid-cols-7 gap-1.5 text-center">
                            <?php foreach ($weeklyDays as $dayItem): ?>
                                <div class="p-2 rounded-xl transition-all <?= $dayItem['isToday'] ? 'bg-[#FFF7ED] border border-[#FED7AA] shadow-2xs' : 'bg-slate-50/70 border border-slate-100' ?>">
                                    <div class="text-[10px] font-black <?= $dayItem['isToday'] ? 'text-[#C2410C]' : 'text-slate-600' ?>">
                                        <?= e($dayItem['day']) ?>
                                    </div>
                                    <div class="text-[9px] font-bold text-slate-400">
                                        <?= date('j M', strtotime($dayItem['date'])) ?>
                                    </div>
                                    <?php if ($dayItem['isToday']): ?>
                                        <span class="inline-block mt-0.5 text-[8px] font-black uppercase tracking-wider px-1 py-0.2 rounded bg-[#F68A1E] text-white">Today</span>
                                    <?php endif; ?>
                                    <div class="mt-1.5 flex items-center justify-center gap-1 text-[10px]">
                                        <span class="inline-flex items-center justify-center px-1 rounded font-black <?= $dayItem['arrivals'] > 0 ? 'bg-emerald-100 text-emerald-800' : 'text-slate-300' ?>" title="Arrivals">
                                            <?= $dayItem['arrivals'] ?>
                                        </span>
                                        <span class="text-slate-300 text-[8px]">/</span>
                                        <span class="inline-flex items-center justify-center px-1 rounded font-black <?= $dayItem['departures'] > 0 ? 'bg-orange-100 text-orange-800' : 'text-slate-300' ?>" title="Departures">
                                            <?= $dayItem['departures'] ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- Right 4-Cols: Suite Occupancy Radial Gauge & Safari Callout -->
                <div class="lg:col-span-4 flex flex-col gap-4 sm:gap-5">
                    
                    <!-- Suite Occupancy Gauge Card (Chart.js Luxury Semi-Circle Matching Admin Dashboard) -->
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-black text-[#0F172A] font-display">Suite Occupancy Rate</h3>
                                <p class="text-[11px] text-slate-400 font-medium">Live glamping capacity &amp; PMS allocation</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-50 text-[#C2410C] border border-orange-200">
                                Live In-House
                            </span>
                        </div>
                        
                        <!-- Semi-Circular Arc Gauge with Centered Indicator -->
                        <div class="flex flex-col items-center justify-center py-2 relative">
                            <div class="w-48 h-28 relative flex items-end justify-center overflow-hidden">
                                <canvas id="foOccupancyGaugeChart"></canvas>
                                <!-- Centered Percentage Inside Arc -->
                                <div class="absolute bottom-1 text-center">
                                    <div class="text-2xl font-black text-[#0F172A] font-display">
                                        <?= $occupancyRate ?>%
                                    </div>
                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-bold <?= $occupancyRate >= 50 ? 'text-emerald-600' : 'text-slate-500' ?>">
                                        <?= (int) $occupiedTents ?> of <?= (int) $totalTents ?> occupied
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- 3-Column Suite Breakdown -->
                        <div class="pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Occupied</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= (int) $occupiedTents ?> Suites</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Reserved</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= (int) $reservedTents ?> Suites</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-200 shrink-0"></span>
                                <div class="min-w-0">
                                    <span class="text-slate-400 block text-[10px] truncate">Vacant</span>
                                    <span class="font-black text-[#0F172A] truncate block"><?= (int) $availableTents ?> Suites</span>
                                </div>
                            </div>
                        </div>

                        <!-- Room PMS Matrix Quick Action -->
                        <div class="pt-3 border-t border-slate-100">
                            <a href="<?= url('/staff/front_office/tent-status') ?>"
                               class="flex items-center justify-between px-3.5 py-2 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] text-xs font-bold transition-all group border border-slate-200/80">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:text-[#F68A1E] transition-colors">cottage</span>
                                    <span>Manage Tent Matrix</span>
                                </span>
                                <span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Safari Drives Today Callout -->
                    <div class="bg-gradient-to-br from-[#0F172A] to-slate-800 text-white rounded-3xl p-5 shadow-lg relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-[#F68A1E]/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#F68A1E]">Game Drives</span>
                                <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">pets</span>
                            </div>
                            <h4 class="text-base font-black font-display">Safaris Today</h4>
                            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                                <span class="font-bold text-white"><?= (int) $safarisTodayCount ?></span> game drives departing today.
                            </p>
                        </div>
                        <a href="<?= url('/staff/front_office/safari-schedule') ?>"
                           class="mt-4 flex items-center justify-between w-full px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold backdrop-blur-sm transition-colors">
                            <span>View Safari Schedule</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>

                </div>

            </div>

            <!-- Operational Activity Rosters (Check-ins & Departures) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Today's Scheduled Check-ins -->
                <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/50 to-white">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider">Scheduled Check-ins Today</h3>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <?= count($checkInsToday) ?> Guests
                        </span>
                    </div>

                    <?php if ($checkInsToday === []): ?>
                        <div class="p-10 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200/60 shadow-2xs">
                                <span class="material-symbols-outlined text-[24px]">task_alt</span>
                            </div>
                            <h4 class="font-black text-sm text-[#0F172A]">All Check-ins Clear</h4>
                            <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">No additional guest arrivals scheduled for today.</p>
                            <div class="mt-4">
                                <a href="<?= url('/staff/front_office/arrivals') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-colors">
                                    <span>View 14-Day Arrivals Roster</span>
                                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Guest Name</th>
                                        <th class="px-3 py-3 text-left">Suite</th>
                                        <th class="px-3 py-3 text-center">Status</th>
                                        <th class="px-4 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    <?php foreach ($checkInsToday as $b): ?>
                                        <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                            <td class="px-4 py-3.5">
                                                <div class="font-bold text-[#0F172A] text-xs"><?= e($b['full_name']) ?></div>
                                                <div class="font-mono text-xs text-[#C2410C] font-bold"><?= e($b['booking_reference']) ?></div>
                                            </td>
                                            <td class="px-3 py-3.5">
                                                <span class="font-mono font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 text-xs">
                                                    <?= e($b['tent_number']) ?>
                                                </span>
                                                <span class="text-slate-500 ml-1 text-xs"><?= e($b['tent_type_name']) ?></span>
                                            </td>
                                            <td class="px-3 py-3.5 text-center">
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $b['status'] === 'checked_in' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                                    <?= e(str_replace('_', ' ', $b['status'])) ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors mr-1">View</a>
                                                <?php if ($b['status'] === 'checked_in'): ?>
                                                    <span class="text-xs text-emerald-600 font-bold">Checked In</span>
                                                <?php else: ?>
                                                    <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-xs transition-all">Check In</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Today's Scheduled Departures -->
                <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.02)] border border-[#E2E8F0] overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/50 to-white">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                            <h3 class="font-black text-sm text-[#0F172A] font-display uppercase tracking-wider">Scheduled Departures Today</h3>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <?= count($checkOutsToday) ?> Guests
                        </span>
                    </div>

                    <?php if ($checkOutsToday === []): ?>
                        <div class="p-10 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F68A1E] flex items-center justify-center mx-auto mb-3 border border-orange-200/60 shadow-2xs">
                                <span class="material-symbols-outlined text-[24px]">flight_takeoff</span>
                            </div>
                            <h4 class="font-black text-sm text-[#0F172A]">All Departures Clear</h4>
                            <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">No guest departures scheduled for today.</p>
                            <div class="mt-4">
                                <a href="<?= url('/staff/front_office/departures') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-colors">
                                    <span>View Upcoming Departures</span>
                                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Guest Name</th>
                                        <th class="px-3 py-3 text-left">Suite</th>
                                        <th class="px-3 py-3 text-right">Balance</th>
                                        <th class="px-4 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    <?php foreach ($checkOutsToday as $b): ?>
                                        <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                            <td class="px-4 py-3.5">
                                                <div class="font-bold text-[#0F172A] text-xs"><?= e($b['full_name']) ?></div>
                                                <div class="font-mono text-xs text-[#C2410C] font-bold"><?= e($b['booking_reference']) ?></div>
                                            </td>
                                            <td class="px-3 py-3.5">
                                                <span class="font-mono font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 text-xs">
                                                    <?= e($b['tent_number']) ?>
                                                </span>
                                                <span class="text-slate-500 ml-1 text-xs"><?= e($b['tent_type_name']) ?></span>
                                            </td>
                                            <td class="px-3 py-3.5 text-right font-black text-[#0F172A] text-xs">
                                                <?= lkr((float) $b['balance_amount']) ?>
                                            </td>
                                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors mr-1">View</a>
                                                <?php if ($b['status'] === 'checked_out'): ?>
                                                    <span class="text-xs text-slate-400 font-bold">Completed</span>
                                                <?php else: ?>
                                                    <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>" class="px-3 py-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold rounded-xl text-xs shadow-xs transition-all">Check Out</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

</div>

<!-- Chart.js for Spline Wave Chart & Semi-Circle Gauge -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 4. Spline Wave Movement Chart (Interactive Range Switcher: This Week vs Past 30 Days)
    var chartElem = document.getElementById('frontOfficeMovementChart');
    if (chartElem) {
        var ctx = chartElem.getContext('2d');
        var weeklyData = <?= json_encode($weeklyDays ?? []) ?>;
        var past30Data = <?= json_encode($past30Days ?? []) ?>;

        var weeklyLabels = weeklyData.map(function (d) {
            return d.day + ' ' + (d.shortDate ? d.shortDate.split(' ')[0] : '');
        });
        var weeklyArrivals = weeklyData.map(function (d) { return d.arrivals; });
        var weeklyDepartures = weeklyData.map(function (d) { return d.departures; });

        var thirtyLabels = past30Data.map(function (d) {
            return d.label;
        });
        var thirtyArrivals = past30Data.map(function (d) { return d.arrivals; });
        var thirtyDepartures = past30Data.map(function (d) { return d.departures; });

        var currentRangeMode = 'weekly';

        var movementChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: weeklyLabels,
                datasets: [
                    {
                        label: 'Arrivals (Check-ins)',
                        data: weeklyArrivals,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        borderWidth: 2.8,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Departures (Check-outs)',
                        data: weeklyDepartures,
                        borderColor: '#F68A1E',
                        backgroundColor: 'rgba(246, 138, 30, 0.08)',
                        borderWidth: 2.8,
                        fill: true,
                        tension: 0.35,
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
                        padding: 12,
                        cornerRadius: 12,
                        callbacks: {
                            title: function(items) {
                                var idx = items[0].dataIndex;
                                if (currentRangeMode === 'weekly') {
                                    return weeklyData[idx] ? weeklyData[idx].fullLabel : items[0].label;
                                } else {
                                    return past30Data[idx] ? past30Data[idx].fullLabel : items[0].label;
                                }
                            },
                            label: function(context) {
                                return ' ' + context.dataset.label + ': ' + context.parsed.y + ' guest' + (context.parsed.y === 1 ? '' : 's');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { family: 'Inter', size: 10, weight: '600' },
                            color: '#94A3B8',
                            maxTicksLimit: 14
                        }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 3,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                            font: { family: 'Inter', size: 11 },
                            color: '#94A3B8'
                        }
                    }
                }
            }
        });

        // Range Mode Switcher Handlers
        var btnWeekly = document.getElementById('btnModeWeekly');
        var btn30Days = document.getElementById('btnMode30Days');
        var chartTitle = document.getElementById('movementChartTitle');
        var chartSub = document.getElementById('movementChartSubtitle');
        var noticeBanner = document.getElementById('zeroNoticeBanner');
        var weeklyStrip = document.getElementById('weeklySummaryStrip');

        var legArr = document.getElementById('legendArrivalsTotal');
        var legDep = document.getElementById('legendDeparturesTotal');

        var cardArrLabel = document.getElementById('statCardArrivalsLabel');
        var cardArrVal = document.getElementById('statCardArrivalsVal');
        var cardArrSub = document.getElementById('statCardArrivalsSub');

        var cardDepLabel = document.getElementById('statCardDeparturesLabel');
        var cardDepVal = document.getElementById('statCardDeparturesVal');
        var cardDepSub = document.getElementById('statCardDeparturesSub');

        var cardNetLabel = document.getElementById('statCardNetFlowLabel');
        var cardNetVal = document.getElementById('statCardNetFlowVal');
        var cardNetSub = document.getElementById('statCardNetFlowSub');

        var weeklyArrTotal = <?= (int) ($weeklyArrivalsTotal ?? 0) ?>;
        var weeklyDepTotal = <?= (int) ($weeklyDeparturesTotal ?? 0) ?>;
        var thirtyArrTotal = <?= (int) ($total30Arrivals ?? 0) ?>;
        var thirtyDepTotal = <?= (int) ($total30Departures ?? 0) ?>;

        if (btnWeekly && btn30Days) {
            btnWeekly.addEventListener('click', function () {
                if (currentRangeMode === 'weekly') return;
                currentRangeMode = 'weekly';

                btnWeekly.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btn30Days.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartTitle) chartTitle.textContent = 'Weekly Guest Movements';
                if (chartSub) chartSub.innerHTML = 'Week of <?= date('M j', strtotime($weekStartDate ?? 'this week monday')) ?> &ndash; <?= date('M j, Y', strtotime($weekEndDate ?? 'this week sunday')) ?> &middot; Arrivals vs Departures';

                if (legArr) legArr.textContent = weeklyArrTotal;
                if (legDep) legDep.textContent = weeklyDepTotal;

                if (cardArrLabel) cardArrLabel.textContent = 'Weekly Arrivals';
                if (cardArrVal) cardArrVal.textContent = weeklyArrTotal;
                if (cardArrSub) cardArrSub.textContent = 'Scheduled check-ins';

                if (cardDepLabel) cardDepLabel.textContent = 'Weekly Departures';
                if (cardDepVal) cardDepVal.textContent = weeklyDepTotal;
                if (cardDepSub) cardDepSub.textContent = 'Scheduled check-outs';

                var net = weeklyArrTotal - weeklyDepTotal;
                if (cardNetLabel) cardNetLabel.textContent = 'Net Movement';
                if (cardNetVal) {
                    cardNetVal.textContent = (net >= 0 ? '+' : '') + net;
                    cardNetVal.className = 'text-xl sm:text-2xl font-black ' + (net >= 0 ? 'text-emerald-600' : 'text-amber-600') + ' font-display mt-0.5';
                }

                if (noticeBanner) {
                    if (weeklyArrTotal === 0 && weeklyDepTotal === 0) {
                        noticeBanner.classList.remove('hidden');
                        noticeBanner.classList.add('flex');
                    } else {
                        noticeBanner.classList.add('hidden');
                        noticeBanner.classList.remove('flex');
                    }
                }
                if (weeklyStrip) weeklyStrip.style.display = 'block';

                movementChart.data.labels = weeklyLabels;
                movementChart.data.datasets[0].data = weeklyArrivals;
                movementChart.data.datasets[1].data = weeklyDepartures;
                movementChart.options.scales.y.suggestedMax = Math.max(3, Math.max.apply(null, weeklyArrivals.concat(weeklyDepartures)) + 1);
                movementChart.update();
            });

            btn30Days.addEventListener('click', function () {
                if (currentRangeMode === '30days') return;
                currentRangeMode = '30days';

                btn30Days.className = 'px-3.5 py-1 rounded-xl text-xs font-extrabold transition-all bg-[#0F172A] text-white shadow-xs cursor-pointer';
                btnWeekly.className = 'px-3.5 py-1 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-[#0F172A] cursor-pointer';

                if (chartTitle) chartTitle.textContent = 'Past 30 Days Guest Movements';
                if (chartSub) chartSub.innerHTML = 'Past 30 Days (<?= date('M j', strtotime('-29 days')) ?> &ndash; <?= date('M j, Y') ?>) &middot; Historical check-in &amp; check-out turnover';

                if (legArr) legArr.textContent = thirtyArrTotal;
                if (legDep) legDep.textContent = thirtyDepTotal;

                if (cardArrLabel) cardArrLabel.textContent = '30-Day Arrivals';
                if (cardArrVal) cardArrVal.textContent = thirtyArrTotal;
                if (cardArrSub) cardArrSub.textContent = 'Recorded check-ins';

                if (cardDepLabel) cardDepLabel.textContent = '30-Day Departures';
                if (cardDepVal) cardDepVal.textContent = thirtyDepTotal;
                if (cardDepSub) cardDepSub.textContent = 'Recorded check-outs';

                var net = thirtyArrTotal - thirtyDepTotal;
                if (cardNetLabel) cardNetLabel.textContent = '30-Day Turnover';
                if (cardNetVal) {
                    cardNetVal.textContent = (net >= 0 ? '+' : '') + net;
                    cardNetVal.className = 'text-xl sm:text-2xl font-black ' + (net >= 0 ? 'text-emerald-600' : 'text-amber-600') + ' font-display mt-0.5';
                }

                if (noticeBanner) {
                    noticeBanner.classList.add('hidden');
                    noticeBanner.classList.remove('flex');
                }
                if (weeklyStrip) weeklyStrip.style.display = 'none';

                movementChart.data.labels = thirtyLabels;
                movementChart.data.datasets[0].data = thirtyArrivals;
                movementChart.data.datasets[1].data = thirtyDepartures;
                movementChart.options.scales.y.suggestedMax = Math.max(3, Math.max.apply(null, thirtyArrivals.concat(thirtyDepartures)) + 1);
                movementChart.update();
            });
        }
    }

    // 5. Suite Occupancy Semi-Circle Radial Gauge (Matching Admin Dashboard)
    var gaugeCtx = document.getElementById('foOccupancyGaugeChart');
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

<?php include __DIR__ . '/../../layouts/footer.php'; ?>