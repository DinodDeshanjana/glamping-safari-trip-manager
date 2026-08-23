<?php
/**
 * Modern Front Office Officer Dashboard
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">desk</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Front Office Operations</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1"><?= e(format_date(date('Y-m-d'))) ?> &middot; Real-time arrivals, departures &amp; in-house guest management</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="<?= url('/staff/front_office/search') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs border border-slate-200/80 hover:border-[#FED7AA] transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">search</span>
                    <span>Search Booking</span>
                </a>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>+ New Walk-In</span>
                </a>
            </div>
        </div>

        <!-- KPI Operational Cards (6-Grid) -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            
            <!-- Arrivals Today -->
            <a href="<?= url('/staff/front_office/arrivals') ?>" data-reveal data-reveal-delay="0"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-emerald-200 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Arrivals Today</span>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">flight_land</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-emerald-600 font-display mt-2"><?= (int) $arrivalsCount ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-emerald-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Check-in Roster</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Departures Today -->
            <a href="<?= url('/staff/front_office/departures') ?>" data-reveal data-reveal-delay="50"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-orange-500"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Departures Today</span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">flight_takeoff</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#C2410C] font-display mt-2"><?= (int) $departuresCount ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#C2410C] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>View Check-outs</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- In-House Guests -->
            <a href="<?= url('/staff/front_office/in-house') ?>" data-reveal data-reveal-delay="100"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-sky-200 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-400 to-blue-500"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">In-House Guests</span>
                        <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-sky-600 group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">bed</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) $inHouseCount ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-sky-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Active Stays</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Occupancy (Tent PMS) -->
            <a href="<?= url('/staff/front_office/tent-status') ?>" data-reveal data-reveal-delay="150"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#F68A1E] to-[#FB923C]"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Tent PMS Occupancy</span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">cottage</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) $occupiedTents ?> <span class="text-xs text-slate-400 font-semibold">/ <?= (int) $totalTents ?></span></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Live PMS Grid</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Safaris Today -->
            <a href="<?= url('/staff/front_office/safari-schedule') ?>" data-reveal data-reveal-delay="200"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-emerald-200 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Safaris Today</span>
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">pets</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) ($safarisTodayCount ?? 0) ?> <span class="text-xs text-slate-400 font-semibold">Drives</span></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-emerald-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Daily Schedule</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Reports -->
            <a href="<?= url('/staff/front_office/reports') ?>" data-reveal data-reveal-delay="250"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-indigo-200 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-400 to-purple-500"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Shift Reports</span>
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <span class="material-symbols-outlined text-[20px]">monitoring</span>
                        </div>
                    </div>
                    <div class="text-2xl font-black text-[#0F172A] font-display mt-2 truncate">Daily Audit</div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-indigo-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Front Office Stats</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

        </div>

        <!-- 2-Column Split Table Grid -->
        <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Today's Check-ins -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Today's Scheduled Check-ins</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <?= count($checkInsToday) ?> Guests
                    </span>
                </div>

                <?php if ($checkInsToday === []): ?>
                    <div class="p-10 sm:p-12 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 border border-emerald-200/60 shadow-2xs">
                            <span class="material-symbols-outlined text-[24px]">task_alt</span>
                        </div>
                        <h4 class="font-black text-sm text-[#0F172A]">All Check-ins Up to Date</h4>
                        <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">No guest arrivals scheduled for today.</p>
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

            <!-- Today's Check-outs -->
            <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A] font-display">Today's Scheduled Departures</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                        <?= count($checkOutsToday) ?> Guests
                    </span>
                </div>

                <?php if ($checkOutsToday === []): ?>
                    <div class="p-10 sm:p-12 text-center">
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
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>