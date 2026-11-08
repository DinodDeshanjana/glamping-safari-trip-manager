<?php
/**
 * Dedicated Dining & Meal Service Schedule (MELS)
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Rose/Crimson, Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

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

$mealChipColors = [
    'Breakfast' => 'bg-amber-50 text-amber-800 border-amber-200',
    'Lunch' => 'bg-sky-50 text-sky-700 border-sky-200',
    'Dinner' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
];
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">restaurant</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Dining &amp; Meal Bookings (MEALS)</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Track guest meal plan bookings, daily serving time windows, stay itineraries, and kitchen catering preparation</p>
                </div>
            </div>

            <!-- Header Action Buttons -->
            <div class="flex items-center gap-2.5">
                <a href="<?= url('/staff/operations_coordinator') ?>"
                   class="inline-flex items-center gap-2 bg-slate-50 hover:bg-white text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] px-4 py-2.5 rounded-2xl text-xs font-black transition-all shadow-2xs hover:shadow-xs cursor-pointer">
                    <span class="material-symbols-outlined text-[17px] text-[#F68A1E]">dashboard</span>
                    <span>Operations Center</span>
                </a>

                <a href="<?= url('/staff/operations_coordinator/daily-report?date=' . urlencode($mode === 'tomorrow' ? 'tomorrow' : ($mode === 'date' ? (string)$viewDate : 'today'))) ?>"
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white px-5 py-2.5 rounded-2xl text-xs font-black transition-all shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-98 cursor-pointer group">
                    <span class="material-symbols-outlined text-[18px] text-white group-hover:scale-110 transition-transform">picture_as_pdf</span>
                    <span>Daily Operations Manifest (PDF)</span>
                </a>
            </div>
        </div>

        <!-- Operations Navigation Quick Switcher -->
        <div data-reveal class="flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-1">
            <a href="<?= url('/staff/operations_coordinator') ?>" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-black text-xs transition-all bg-white text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] border border-slate-200/80 shadow-2xs hover:shadow-xs">
                <span class="material-symbols-outlined text-[17px] text-[#F68A1E]">explore</span>
                <span>Operations Center</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator/meals') ?>" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-black text-xs transition-all bg-[#F68A1E] text-white shadow-md shadow-orange-500/20">
                <span class="material-symbols-outlined text-[17px]">restaurant</span>
                <span>F&amp;B Meal Operations (MEALS)</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-black text-xs transition-all bg-white text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] border border-slate-200/80 shadow-2xs hover:shadow-xs">
                <span class="material-symbols-outlined text-[17px] text-emerald-600">directions_car</span>
                <span>4x4 Safari Fleet &amp; Drivers</span>
            </a>
            <a href="<?= url('/staff/operations_coordinator/daily-report?date=' . urlencode($mode === 'tomorrow' ? 'tomorrow' : ($mode === 'date' ? (string)$viewDate : 'today'))) ?>" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl font-black text-xs transition-all bg-white text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] border border-slate-200/80 shadow-2xs hover:shadow-xs">
                <span class="material-symbols-outlined text-[17px] text-sky-600">picture_as_pdf</span>
                <span>Daily Operations Manifest (PDF)</span>
            </a>
        </div>

        <!-- 1. Global High-Level Kitchen Operational KPI Summary Cards (Resort-Wide Overview) -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            
            <!-- Card 1: Today's Total Meal Covers -->
            <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>" data-reveal data-reveal-delay="0"
               class="group relative bg-white hover:bg-[#FFFBF5]/70 rounded-3xl p-5 border border-[#E2E8F0] hover:border-[#FED7AA] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'today' ? 'border-2 border-[#F68A1E] bg-[#FFFBF5] shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-[#F68A1E] to-[#FB923C] transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Today's Dining Covers</span>
                        <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">restaurant</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) ($stats['todayCoversTotal'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-[#F68A1E] mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Live Dining Operations Today</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 2: Tomorrow's Meal Lineup -->
            <a href="<?= url('/staff/operations_coordinator/meals?date=tomorrow') ?>" data-reveal data-reveal-delay="50"
               class="group relative bg-white hover:bg-sky-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-sky-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'tomorrow' ? 'border-2 border-sky-500 bg-sky-50/30 shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-sky-400 to-blue-500 transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Tomorrow's Covers</span>
                        <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">wb_sunny</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-slate-900 font-display mt-2"><?= (int) ($stats['tomorrowCoversTotal'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-sky-600 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Next Day Kitchen Catering Prep</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 3: All Upcoming Orders -->
            <a href="<?= url('/staff/operations_coordinator/meals?date=upcoming') ?>" data-reveal data-reveal-delay="100"
               class="group relative bg-white hover:bg-purple-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-purple-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full outline-none focus:outline-none <?= $mode === 'upcoming' ? 'border-2 border-purple-500 bg-purple-50/30 shadow-md' : '' ?>">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-purple-400 to-indigo-500 transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Upcoming Orders</span>
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-purple-900 font-display mt-2"><?= (int) ($stats['globalUpcomingOrders'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-slate-400 group-hover:text-purple-700 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between transition-colors">
                    <span>Upcoming Active Stay Orders</span>
                    <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </div>
            </a>

            <!-- Card 4: Dietary & Special Notes -->
            <div data-reveal data-reveal-delay="150"
                 class="group relative bg-white rounded-3xl p-5 border <?= (int) ($stats['dietaryNotesTotal'] ?? 0) > 0 ? 'border-rose-300 bg-rose-50/15' : 'border-[#E2E8F0]' ?> shadow-[0_8px_30px_rgba(15,23,42,0.03)] overflow-hidden flex flex-col justify-between text-left w-full outline-none focus:outline-none">
                <div class="absolute -top-[1px] -left-[1px] -right-[1px] h-1.5 rounded-t-[23px] bg-gradient-to-r from-rose-400 to-red-500 transition-all duration-200 opacity-90 pointer-events-none"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black <?= (int) ($stats['dietaryNotesTotal'] ?? 0) > 0 ? 'text-rose-700' : 'text-slate-400' ?> uppercase tracking-wider">
                            Dietary &amp; Special Notes
                        </span>
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center shrink-0 shadow-2xs">
                            <span class="material-symbols-outlined text-[20px]">warning</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-rose-700 font-display mt-2"><?= (int) ($stats['dietaryNotesTotal'] ?? 0) ?></div>
                </div>
                <div class="text-xs font-bold text-rose-600 mt-3 pt-2.5 border-t border-rose-100 flex items-center justify-between">
                    <span>Reservations with allergies / requests</span>
                    <span class="material-symbols-outlined text-[16px]">priority_high</span>
                </div>
            </div>

        </div>

        <!-- 2. Integrated Scope & Filter Toolbar (Below KPI Cards, Above Tables) -->
        <div data-reveal class="bg-white p-4 sm:p-5 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            
            <!-- Scope Tabs Navigation Bar -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                    <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">today</span>
                        <span>Today (<?= (int) ($stats['todayCoversTotal'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=tomorrow') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'tomorrow' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">wb_sunny</span>
                        <span>Tomorrow (<?= (int) ($stats['tomorrowCoversTotal'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=upcoming') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">date_range</span>
                        <span>All Upcoming (<?= (int) ($stats['globalUpcomingCovers'] ?? 0) ?>)</span>
                    </a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=all') ?>"
                       class="px-4 py-2 rounded-2xl text-xs font-black transition-all whitespace-nowrap flex items-center gap-1.5 <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-50 text-slate-600 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                        <span class="material-symbols-outlined text-[16px]">history</span>
                        <span>All Time</span>
                    </a>
                    <?php if ($mode === 'date'): ?>
                        <span class="px-4 py-2 rounded-2xl text-xs font-black whitespace-nowrap flex items-center gap-1.5 bg-[#F68A1E] text-white shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">event</span>
                            <span><?= e(format_date((string) $viewDate)) ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Custom Date Picker Form -->
                <form method="get" action="<?= url('/staff/operations_coordinator/meals') ?>" class="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shrink-0">
                    <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-white outline-none shadow-2xs">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer">
                        Go
                    </button>
                </form>
            </div>

            <!-- View Mode Switcher, Slot Filters & Live Search Toolbar -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                
                <!-- Left: View Mode Toggle (By Reservation vs By Daily Date) -->
                <div class="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shadow-2xs shrink-0">
                    <button type="button" onclick="switchMealViewMode('booking')" id="view-mode-btn-booking"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 bg-[#0F172A] text-white shadow-xs cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                        <span>By Reservation (<?= count($mealsByBooking) ?>)</span>
                    </button>
                    <button type="button" onclick="switchMealViewMode('date')" id="view-mode-btn-date"
                            class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 text-slate-600 hover:text-[#C2410C] hover:bg-white cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                        <span>Daily Kitchen Roster (<?= count($mealsGrouped) ?> Dates)</span>
                    </button>
                </div>

                <!-- Middle: Meal Slot Filter Pills -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="filterMealRoster('all')" data-meal-filter="all" class="meal-filter-btn active px-3.5 py-2 rounded-2xl text-xs font-black bg-[#0F172A] text-white transition-all cursor-pointer">
                        All Slots
                    </button>
                    <button type="button" onclick="filterMealRoster('Breakfast')" data-meal-filter="Breakfast" class="meal-filter-btn px-3 py-2 rounded-2xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-800 transition-all cursor-pointer flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">wb_twilight</span>
                        <span>Breakfast (<?= (int) $stats['breakfastCount'] ?>)</span>
                    </button>
                    <button type="button" onclick="filterMealRoster('Lunch')" data-meal-filter="Lunch" class="meal-filter-btn px-3 py-2 rounded-2xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-sky-50 hover:text-sky-700 transition-all cursor-pointer flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">wb_sunny</span>
                        <span>Lunch (<?= (int) $stats['lunchCount'] ?>)</span>
                    </button>
                    <button type="button" onclick="filterMealRoster('Dinner')" data-meal-filter="Dinner" class="meal-filter-btn px-3 py-2 rounded-2xl text-xs font-black bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 transition-all cursor-pointer flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">dark_mode</span>
                        <span>Dinner (<?= (int) $stats['dinnerCount'] ?>)</span>
                    </button>
                </div>

                <!-- Right: Instant Live Search -->
                <div class="relative min-w-[260px] xl:w-72">
                    <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text" id="liveSearchInput" onkeyup="handleLiveSearch(this.value)" placeholder="Search guest, booking ID, tent, plan, dietary..."
                           class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-100 rounded-2xl pl-10 pr-8 py-2 text-xs font-bold text-[#0F172A] outline-none transition-all placeholder:text-slate-400">
                    <button type="button" onclick="clearLiveSearch()" id="clearSearchBtn" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">cancel</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Empty Filter State -->
        <div id="mealEmptyFiltered" class="hidden bg-white rounded-3xl border border-dashed border-[#E2E8F0] p-12 text-center">
            <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">filter_alt_off</span>
            <p class="text-sm font-bold text-slate-600">No meal bookings match the active filter or search query.</p>
            <button type="button" onclick="filterMealRoster('all'); clearLiveSearch();" class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-50 text-rose-600 font-bold text-xs hover:underline cursor-pointer">
                Reset Filter
            </button>
        </div>

        <!-- VIEW 1: Grouped By Reservation / Booking (PRIMARY VIEW - Consolidated) -->
        <div id="meal-view-booking" class="space-y-6">
            <?php if ($mealsByBooking === []): ?>
                <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-dashed border-slate-300 p-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 border border-rose-200 flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">restaurant</span>
                    </div>
                    <h3 class="font-bold text-base text-[#0F172A]">No Meal Bookings For This Date Range</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        <?= $mode === 'all' ? 'No guests have added meal plans to their reservations yet.' : 'There are no dining meal plans scheduled for this view. Try another date, "All Upcoming", or "All Time".' ?>
                    </p>
                </div>
            <?php else: ?>
                <?php $bIdx = 0; foreach ($mealsByBooking as $bookingId => $b): ?>
                    <?php 
                        $bookingNotes = trim((string) ($b['special_requests'] ?? ''));
                        $searchableBooking = strtolower($b['booking_reference'] . ' ' . $b['customer_name'] . ' ' . $b['plan_name'] . ' ' . ($b['tent_number'] ? 'tent ' . $b['tent_number'] : '') . ' ' . ($b['customer_phone'] ?? '') . ' ' . $bookingNotes);
                        $bookingSlots = [];
                        foreach ($b['schedule_days'] as $slotMeals) {
                            foreach ($slotMeals as $slotMeal) {
                                $slotName = (string) ($slotMeal['meal_name'] ?? '');
                                if ($slotName !== '') {
                                    $bookingSlots[$slotName] = true;
                                }
                            }
                        }
                        $nights = 1;
                        if (!empty($b['check_in']) && !empty($b['check_out'])) {
                            $nights = max(1, (int) round((strtotime((string) $b['check_out']) - strtotime((string) $b['check_in'])) / 86400));
                        }
                    ?>
                    <div data-reveal data-reveal-delay="<?= ($bIdx++ * 70) ?>" 
                         data-booking-card 
                         data-meal-slots="<?= e(implode(' ', array_keys($bookingSlots))) ?>"
                         data-search="<?= e($searchableBooking) ?>"
                         class="booking-meal-card bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                        
                        <!-- Luxury Booking Header Strip -->
                        <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-[#FFFBF5] via-rose-50/20 to-white">
                            <div class="flex items-start sm:items-center gap-3.5">
                                <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-500 border border-rose-200/80 flex items-center justify-center shadow-2xs shrink-0">
                                    <span class="material-symbols-outlined text-[24px]">room_service</span>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $b['booking_id']) ?>" 
                                           class="font-mono font-black text-sm text-[#C2410C] bg-[#FFF7ED] px-2.5 py-0.5 rounded-lg border border-[#FED7AA] hover:underline"
                                           title="Click to view full operations breakdown">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                        <h3 class="font-black text-sm text-[#0F172A] font-display"><?= e($b['customer_name']) ?></h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $bookingStatusColors[$b['booking_status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                            <?= e(str_replace('_', ' ', $b['booking_status'])) ?>
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-400 font-semibold mt-1 flex flex-wrap items-center gap-2">
                                        <?php if (!empty($b['tent_number'])): ?>
                                            <span class="text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md font-bold">Tent <?= e($b['tent_number']) ?><?= !empty($b['tent_type_name']) ? ' (' . e($b['tent_type_name']) . ')' : '' ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($b['customer_phone'])): ?>
                                            <span>&middot; Phone: <strong class="text-slate-700"><?= e($b['customer_phone']) ?></strong></span>
                                        <?php endif; ?>
                                        <?php if (!empty($b['check_in']) && !empty($b['check_out'])): ?>
                                            <span>&middot; Stay: <strong class="text-slate-700"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></strong> (<?= $nights ?> <?= $nights === 1 ? 'Night' : 'Nights' ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Actions & Summary Badges -->
                            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 px-3.5 py-1.5 rounded-2xl font-black text-xs shadow-2xs">
                                    <span class="material-symbols-outlined text-[15px]">group</span>
                                    <span><?= (int) $b['guest_count'] ?> <?= (int) $b['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 border border-slate-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs">
                                    <span class="material-symbols-outlined text-[15px]">restaurant</span>
                                    <span><?= (int) $b['total_servings'] ?> <?= (int) $b['total_servings'] === 1 ? 'Serving' : 'Servings' ?> in view</span>
                                </span>
                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $b['booking_id']) ?>" 
                                   class="inline-flex items-center gap-1.5 bg-white hover:bg-sky-50 text-sky-700 hover:text-sky-800 border border-sky-200 px-3.5 py-1.5 rounded-2xl font-bold text-xs transition-colors shadow-2xs">
                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                    <span>Full Booking Details</span>
                                </a>
                            </div>
                        </div>

                        <!-- Meal Plan Info & Multi-Day Service Timeline -->
                        <div class="p-5 space-y-4">
                            <!-- Plan Banner -->
                            <div class="flex flex-wrap items-center justify-between gap-3 bg-[#F8FAFC] p-3.5 rounded-2xl border border-slate-200/80">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="font-black text-sm text-[#0F172A]"><?= e($b['plan_name']) ?></span>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold border <?= $mealChipColors[$b['meal_name']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                        <span class="material-symbols-outlined text-[14px]"><?= $b['meal_name'] === 'Dinner' ? 'dark_mode' : ($b['meal_name'] === 'Lunch' ? 'wb_sunny' : 'wb_twilight') ?></span>
                                        <span><?= e($b['meal_name'] ?? 'Flexible Dining') ?></span>
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-white border border-slate-200 text-slate-600 capitalize">
                                        <?= $b['plan_type'] === 'recurring' ? 'Daily Per Night Plan' : 'Special Dining' ?>
                                    </span>
                                </div>
                                <span class="text-xs font-semibold text-slate-500">
                                    <?= count($b['schedule_days']) ?> <?= count($b['schedule_days']) === 1 ? 'service day' : 'service days' ?> in view
                                </span>
                            </div>

                            <?php if ($bookingNotes !== ''): ?>
                                <div class="flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50/70 px-3.5 py-2.5">
                                    <span class="material-symbols-outlined text-[17px] text-rose-600 shrink-0">warning</span>
                                    <div class="min-w-0 text-xs">
                                        <span class="font-black text-rose-700">Dietary / special request:</span>
                                        <span class="font-semibold text-rose-800"><?= e($bookingNotes) ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Day-by-Day Service Breakdown Cards -->
                            <div>
                                <div class="text-[11px] font-black text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px] text-rose-500">date_range</span>
                                    <span>Stay Dining Itinerary:</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                    <?php $dayNum = 1; foreach ($b['schedule_days'] as $serviceDate => $dayMeals): ?>
                                        <div class="bg-white p-3.5 rounded-2xl border border-rose-100 shadow-2xs hover:border-rose-300 transition-colors">
                                            <div class="flex items-center justify-between gap-1 mb-2">
                                                <span class="text-[10px] font-black uppercase tracking-wider text-rose-500 bg-rose-50 px-2 py-0.5 rounded-md">
                                                    Day <?= $dayNum++ ?> &middot; <?= e(date('D, d M', strtotime((string) $serviceDate))) ?>
                                                </span>
                                                <span class="text-[11px] font-bold text-slate-400 font-mono"><?= e($serviceDate) ?></span>
                                            </div>
                                            <div class="space-y-1.5">
                                                <?php foreach ($dayMeals as $dm): ?>
                                                    <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-50">
                                                        <span class="font-bold text-slate-800 flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-[13px] text-slate-400">
                                                                <?= $dm['meal_name'] === 'Dinner' ? 'dark_mode' : ($dm['meal_name'] === 'Lunch' ? 'wb_sunny' : 'wb_twilight') ?>
                                                            </span>
                                                            <?= e($dm['meal_name'] ?? 'Serving') ?>
                                                        </span>
                                                        <span class="text-[11px] font-semibold text-slate-500 font-mono">
                                                            <?= !empty($dm['start_time']) ? e(substr((string) $dm['start_time'], 0, 5)) . '&ndash;' . e(substr((string) $dm['end_time'], 0, 5)) : 'Service' ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- VIEW 2: Grouped By Service Date (Daily Kitchen Prep Roster) -->
        <div id="meal-view-date" class="hidden space-y-6">
            <?php if ($mealsGrouped === []): ?>
                <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-dashed border-slate-300 p-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 border border-rose-200 flex items-center justify-center mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">restaurant</span>
                    </div>
                    <h3 class="font-bold text-base text-[#0F172A]">No Meal Bookings For This Date Range</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        <?= $mode === 'all' ? 'No guests have added meal plans to their bookings yet.' : 'There are no dining meal plans scheduled for this view. Try another date, "All Upcoming", or "All Time".' ?>
                    </p>
                </div>
            <?php else: ?>
                <?php $mealIdx = 0; foreach ($mealsGrouped as $mealDate => $meals): ?>
                    <?php $dayGuests = array_sum(array_map(static fn ($m) => (int) ($m['guest_count'] ?? 1), $meals)); ?>
                    <div data-reveal data-reveal-delay="<?= ($mealIdx++ * 80) ?>" data-meal-group class="meal-group bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">

                        <!-- Luxury Date Header -->
                        <div class="p-4 sm:p-5 border-b border-rose-100 flex items-center justify-between bg-gradient-to-r from-rose-50/70 via-orange-50/40 to-white">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-white text-rose-500 border border-rose-200 flex items-center justify-center shadow-2xs">
                                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                                </div>
                                <div>
                                    <h3 class="font-black text-sm text-[#0F172A] font-display"><?= e(format_date($mealDate)) ?></h3>
                                    <span class="text-[11px] text-slate-400 font-medium">Daily Dining &amp; Catering Service Roster</span>
                                </div>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 shadow-2xs">
                                <?= count($meals) ?> <?= count($meals) === 1 ? 'Serving' : 'Servings' ?> &middot; <?= $dayGuests ?> <?= $dayGuests === 1 ? 'Guest' : 'Guests' ?>
                            </span>
                        </div>

                        <!-- Meal Rows -->
                        <div class="divide-y divide-slate-100 text-xs">
                            <?php foreach ($meals as $m): ?>
                                <?php 
                                    $mealSlot = (string) ($m['meal_name'] ?? 'Flexible');
                                    $mealNotes = trim((string) ($m['special_requests'] ?? ''));
                                    $searchableMeal = strtolower($m['booking_reference'] . ' ' . ($m['customer_name'] ?? '') . ' ' . $m['plan_name'] . ' ' . $mealSlot . ' ' . ($m['tent_number'] ? 'tent ' . $m['tent_number'] : '') . ' ' . $mealNotes);
                                ?>
                                <div data-meal-item 
                                     data-meal-slot="<?= e($mealSlot) ?>" 
                                     data-search="<?= e($searchableMeal) ?>"
                                     class="meal-item p-5 hover:bg-[#FFFBF5]/50 transition-colors">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                                        <!-- Left: Meal Plan & Customer Details -->
                                        <div class="space-y-2.5 flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-black text-sm text-[#0F172A]"><?= e($m['plan_name']) ?></span>
                                                
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border <?= $mealChipColors[$m['meal_name']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                                    <span class="material-symbols-outlined text-[14px]">
                                                        <?= $m['meal_name'] === 'Dinner' ? 'dark_mode' : ($m['meal_name'] === 'Lunch' ? 'wb_sunny' : 'wb_twilight') ?>
                                                    </span>
                                                    <span><?= e($m['meal_name'] ?? 'Flexible Dining') ?></span>
                                                    <?php if (!empty($m['start_time'])): ?>
                                                        <span class="opacity-80 font-mono">&middot; <?= e(substr((string) $m['start_time'], 0, 5)) ?>&ndash;<?= e(substr((string) $m['end_time'], 0, 5)) ?></span>
                                                    <?php endif; ?>
                                                </span>

                                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 capitalize">
                                                    <?= $m['plan_type'] === 'recurring' ? 'Daily Per Night' : 'Special Dining' ?>
                                                </span>
                                            </div>

                                            <div class="text-slate-500 text-xs flex flex-wrap items-center gap-2">
                                                <span>Booking:</span>
                                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $m['booking_id']) ?>" 
                                                   class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-0.5 rounded-md border border-[#FED7AA] hover:underline"
                                                   title="Click to view detailed booking operations">
                                                    <?= e($m['booking_reference']) ?>
                                                </a>
                                                <span>&middot; Guest: <strong class="text-slate-800 font-bold"><?= e($m['customer_name']) ?></strong></span>
                                                <?php if (!empty($m['customer_phone'])): ?>
                                                    <span>&middot; Phone: <strong class="text-slate-700"><?= e($m['customer_phone']) ?></strong></span>
                                                <?php endif; ?>
                                                <?php if (!empty($m['tent_number'])): ?>
                                                    <span class="bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-md font-bold">&middot; Tent <?= e($m['tent_number']) ?></span>
                                                <?php endif; ?>
                                            </div>

                                            <?php if ($mealNotes !== ''): ?>
                                                <div class="inline-flex items-start gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-700">
                                                    <span class="material-symbols-outlined text-[14px] shrink-0">warning</span>
                                                    <span>Dietary: <?= e($mealNotes) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Right: Guest Count, Booking Status & Detail Action -->
                                        <div class="flex flex-wrap items-center gap-3 shrink-0">
                                            <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 px-3.5 py-2 rounded-2xl font-black text-xs shadow-2xs">
                                                <span class="material-symbols-outlined text-[16px]">group</span>
                                                <span><?= (int) $m['guest_count'] ?> <?= (int) $m['guest_count'] === 1 ? 'Guest' : 'Guests' ?></span>
                                            </span>

                                            <span class="px-3.5 py-2 rounded-2xl font-bold text-xs border <?= $bookingStatusColors[$m['booking_status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                                <?= e(str_replace('_', ' ', $m['booking_status'])) ?>
                                            </span>

                                            <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $m['booking_id']) ?>" 
                                               class="inline-flex items-center gap-1.5 bg-white hover:bg-sky-50 text-sky-700 hover:text-sky-800 border border-sky-200 px-4 py-2 rounded-2xl font-bold text-xs transition-colors shadow-2xs">
                                                <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                                <span>Booking Details</span>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
(function(){
    var activeSlot = 'all';
    var activeQuery = '';

    function updateFilterPills(slot){
        document.querySelectorAll('.meal-filter-btn').forEach(function(btn){
            if (btn.getAttribute('data-meal-filter') === slot) {
                btn.classList.add('active', 'bg-[#0F172A]', 'text-white');
                btn.classList.remove('bg-slate-100', 'text-slate-600');
            } else {
                btn.classList.remove('active', 'bg-[#0F172A]', 'text-white');
                btn.classList.add('bg-slate-100', 'text-slate-600');
            }
        });
    }

    // Slot + search are combined so one filter never cancels the other.
    function applyMealFilters(){
        var slot = activeSlot || 'all';
        var q = (activeQuery || '').toLowerCase().trim();
        var bookingView = document.getElementById('meal-view-booking');
        var bookingActive = bookingView ? !bookingView.classList.contains('hidden') : true;

        var bookingVisible = 0;
        document.querySelectorAll('.booking-meal-card').forEach(function(card){
            var text = (card.getAttribute('data-search') || '').toLowerCase();
            var slots = (card.getAttribute('data-meal-slots') || '').toLowerCase().split(/\s+/);
            var matchQuery = (q === '' || text.indexOf(q) !== -1);
            var matchSlot = (slot === 'all' || slots.indexOf(slot.toLowerCase()) !== -1);
            var show = matchQuery && matchSlot;
            card.style.display = show ? '' : 'none';
            if (show) bookingVisible++;
        });

        var mealVisible = 0;
        document.querySelectorAll('.meal-item').forEach(function(item){
            var text = (item.getAttribute('data-search') || '').toLowerCase();
            var itemSlot = (item.getAttribute('data-meal-slot') || '').toLowerCase();
            var matchQuery = (q === '' || text.indexOf(q) !== -1);
            var matchSlot = (slot === 'all' || itemSlot === slot.toLowerCase());
            var show = matchQuery && matchSlot;
            item.style.display = show ? '' : 'none';
            if (show) mealVisible++;
        });

        document.querySelectorAll('.meal-group').forEach(function(group){
            var visible = group.querySelectorAll('.meal-item:not([style*="display: none"])').length;
            group.style.display = visible > 0 ? '' : 'none';
        });

        var emptyMsg = document.getElementById('mealEmptyFiltered');
        if (emptyMsg) {
            var isFiltering = (slot !== 'all' || q !== '');
            var activeVisible = bookingActive ? bookingVisible : mealVisible;
            emptyMsg.classList.toggle('hidden', !(isFiltering && activeVisible === 0));
        }
    }

    // View Mode Toggle (Booking vs Date)
    window.switchMealViewMode = function(mode){
        var bookingView = document.getElementById('meal-view-booking');
        var dateView = document.getElementById('meal-view-date');
        var btnBooking = document.getElementById('view-mode-btn-booking');
        var btnDate = document.getElementById('view-mode-btn-date');

        if (mode === 'booking') {
            if (bookingView) bookingView.classList.remove('hidden');
            if (dateView) dateView.classList.add('hidden');
            if (btnBooking) {
                btnBooking.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 bg-[#0F172A] text-white shadow-xs cursor-pointer';
            }
            if (btnDate) {
                btnDate.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 text-slate-600 hover:text-[#C2410C] hover:bg-white cursor-pointer';
            }
        } else {
            if (bookingView) bookingView.classList.add('hidden');
            if (dateView) dateView.classList.remove('hidden');
            if (btnDate) {
                btnDate.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 bg-[#0F172A] text-white shadow-xs cursor-pointer';
            }
            if (btnBooking) {
                btnBooking.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 text-slate-600 hover:text-[#C2410C] hover:bg-white cursor-pointer';
            }
        }

        applyMealFilters();
    };

    window.filterMealRoster = function(slot){
        activeSlot = slot || 'all';
        updateFilterPills(activeSlot);
        applyMealFilters();
    };

    window.handleLiveSearch = function(query){
        activeQuery = query || '';
        var clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn) {
            clearBtn.classList.toggle('hidden', activeQuery.trim() === '');
        }
        applyMealFilters();
    };

    window.clearLiveSearch = function(){
        var input = document.getElementById('liveSearchInput');
        if (input) {
            input.value = '';
        }
        window.handleLiveSearch('');
    };

    updateFilterPills(activeSlot);
    applyMealFilters();
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>