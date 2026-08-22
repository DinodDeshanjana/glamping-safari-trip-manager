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
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">desk</span>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Front Office Operations</h1>
                    <p class="text-sm sm:text-base text-slate-500 font-medium mt-0.5"><?= e(format_date(date('Y-m-d'))) ?> &middot; Real-time arrivals, departures &amp; in-house guest management</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?= url('/staff/front_office/search') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    <span>Search Booking</span>
                </a>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>+ Walk-in Booking</span>
                </a>
            </div>
        </div>

        <!-- KPI Operational Cards (6-Grid) -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            
            <a href="<?= url('/staff/front_office/arrivals') ?>" data-reveal data-reveal-delay="0" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-emerald-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Arrivals Today</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">flight_land</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-emerald-600 mt-2"><?= (int) $arrivalsCount ?></div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-emerald-700 mt-2 flex items-center gap-1">
                    <span>View Check-in Roster</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <a href="<?= url('/staff/front_office/departures') ?>" data-reveal data-reveal-delay="50" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Departures Today</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#C2410C] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">flight_takeoff</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#C2410C] mt-2"><?= (int) $departuresCount ?></div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-[#C2410C] mt-2 flex items-center gap-1">
                    <span>View Check-outs</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <a href="<?= url('/staff/front_office/in-house') ?>" data-reveal data-reveal-delay="100" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-sky-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">In-House Guests</span>
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">bed</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#0F172A] mt-2"><?= (int) $inHouseCount ?></div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-sky-700 mt-2 flex items-center gap-1">
                    <span>Active Stays</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <a href="<?= url('/staff/front_office/tent-status') ?>" data-reveal data-reveal-delay="150" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Occupancy</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">cottage</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#0F172A] mt-2"><?= (int) $occupiedTents ?> <span class="text-base text-slate-400 font-semibold">/ <?= (int) $totalTents ?></span></div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-[#F68A1E] mt-2 flex items-center gap-1">
                    <span>Live PMS Grid</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <a href="<?= url('/staff/front_office/safari-schedule') ?>" data-reveal data-reveal-delay="200" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-emerald-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Safaris Today</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">pets</span>
                    </span>
                </div>
                <div class="text-lg font-black text-[#0F172A] mt-3 truncate"><?= e(format_date($today)) ?></div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-emerald-700 mt-2 flex items-center gap-1">
                    <span>Daily Schedule</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <a href="<?= url('/staff/front_office/reports') ?>" data-reveal data-reveal-delay="250" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#E2E8F0] hover:border-indigo-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Reports</span>
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">monitoring</span>
                    </span>
                </div>
                <div class="text-lg font-black text-[#0F172A] mt-3">Daily Audit</div>
                <div class="text-sm font-bold text-slate-400 group-hover:text-indigo-700 mt-2 flex items-center gap-1">
                    <span>Front Office Stats</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

        </div>

        <!-- 2-Column Split Table Grid -->
        <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Today's Check-ins -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50/50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Today's Scheduled Check-ins</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-sm font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <?= count($checkInsToday) ?> Guests
                    </span>
                </div>

                <?php if ($checkInsToday === []): ?>
                    <p class="p-8 text-center text-sm text-slate-400">No arrivals scheduled for today.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-sm font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="px-5 py-3 text-left">Guest Name</th>
                                    <th class="px-4 py-3 text-left">Suite</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-5 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($checkInsToday as $b): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-[#0F172A]"><?= e($b['full_name']) ?></div>
                                            <div class="font-mono text-sm text-[#C2410C]"><?= e($b['booking_reference']) ?></div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-sm">
                                                <?= e($b['tent_number']) ?>
                                            </span>
                                            <span class="text-slate-500 ml-1"><?= e($b['tent_type_name']) ?></span>
                                        </td>
                                        <td class="px-4 py-3.5 text-center">
                                            <span class="px-2.5 py-0.5 rounded-full text-sm font-bold border <?= $b['status'] === 'checked_in' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                                <?= e(str_replace('_', ' ', $b['status'])) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-sm transition-colors mr-1">View</a>
                                            <?php if ($b['status'] === 'checked_in'): ?>
                                                <span class="text-sm text-emerald-600 font-bold">Checked In</span>
                                            <?php else: ?>
                                                <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-sm shadow-xs transition-all">Check In</a>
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
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-orange-50/50 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Today's Scheduled Departures</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-sm font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                        <?= count($checkOutsToday) ?> Guests
                    </span>
                </div>

                <?php if ($checkOutsToday === []): ?>
                    <p class="p-8 text-center text-sm text-slate-400">No departures scheduled for today.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-sm font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="px-5 py-3 text-left">Guest Name</th>
                                    <th class="px-4 py-3 text-left">Suite</th>
                                    <th class="px-4 py-3 text-right">Balance</th>
                                    <th class="px-5 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($checkOutsToday as $b): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-[#0F172A]"><?= e($b['full_name']) ?></div>
                                            <div class="font-mono text-sm text-[#C2410C]"><?= e($b['booking_reference']) ?></div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-sm">
                                                <?= e($b['tent_number']) ?>
                                            </span>
                                            <span class="text-slate-500 ml-1"><?= e($b['tent_type_name']) ?></span>
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-black text-[#0F172A]">
                                            <?= lkr((float) $b['balance_amount']) ?>
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-sm transition-colors mr-1">View</a>
                                            <?php if ($b['status'] === 'checked_out'): ?>
                                                <span class="text-sm text-slate-400 font-bold">Completed</span>
                                            <?php else: ?>
                                                <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>" class="px-3 py-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold rounded-lg text-sm shadow-xs transition-all">Check Out</a>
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