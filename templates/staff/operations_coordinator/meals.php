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
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 border border-rose-200/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">restaurant</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Dining &amp; Meal Bookings (MELS)</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Track guest meal plan bookings, daily serving time windows, stay itineraries, and kitchen catering preparation</p>
                </div>
            </div>

            <!-- Date & Mode Filters Toolbar -->
            <div class="flex flex-wrap items-center gap-2.5">
                <form method="get" action="<?= url('/staff/operations_coordinator/meals') ?>" class="flex items-center gap-1.5 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shadow-2xs">
                    <input type="date" name="date" value="<?= e($viewDate ?? '') ?>"
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-white outline-none shadow-2xs">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shadow-2xs cursor-pointer">
                        Go
                    </button>
                </form>
                
                <div class="flex items-center gap-1 bg-[#F8FAFC] p-1.5 rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-x-auto">
                    <a href="<?= url('/staff/operations_coordinator/meals?date=today') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">Today</a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=tomorrow') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $mode === 'tomorrow' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">Tomorrow</a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=upcoming') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $mode === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">Upcoming</a>
                    <a href="<?= url('/staff/operations_coordinator/meals?date=all') ?>"
                       class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $mode === 'all' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-white' ?>">All Time</a>
                </div>

                <a href="<?= url('/staff/operations_coordinator') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[16px]">explore</span>
                    <span>Dispatch Center</span>
                </a>
            </div>
        </div>

        <!-- Kitchen Catering KPI Cards -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Card 1: Total Servings & Guests -->
            <button type="button" onclick="filterMealRoster('all')" data-meal-kpi="all"
               class="group relative bg-white hover:bg-rose-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-rose-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-rose-400 to-pink-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Total Dining Servings</span>
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-500 border border-rose-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">room_service</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-[#0F172A] font-display mt-2"><?= (int) $stats['meals'] ?></div>
                </div>
                <div class="text-xs font-bold text-rose-600 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                    <span><?= (int) $stats['mealGuests'] ?> Total Guests to Serve</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </div>
            </button>

            <!-- Card 2: Breakfast Prep -->
            <button type="button" onclick="filterMealRoster('Breakfast')" data-meal-kpi="Breakfast"
               class="group relative bg-white hover:bg-amber-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-amber-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-yellow-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Breakfast Service</span>
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">wb_twilight</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-amber-900 font-display mt-2"><?= (int) $stats['breakfastGuests'] ?> <span class="text-sm font-bold text-slate-400">Guests</span></div>
                </div>
                <div class="text-xs font-bold text-amber-800 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                    <span><?= (int) $stats['breakfastCount'] ?> Breakfast Orders</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </div>
            </button>

            <!-- Card 3: Lunch Prep -->
            <button type="button" onclick="filterMealRoster('Lunch')" data-meal-kpi="Lunch"
               class="group relative bg-white hover:bg-sky-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-sky-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-400 to-cyan-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Lunch Service</span>
                        <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-700 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">wb_sunny</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-sky-900 font-display mt-2"><?= (int) $stats['lunchGuests'] ?> <span class="text-sm font-bold text-slate-400">Guests</span></div>
                </div>
                <div class="text-xs font-bold text-sky-800 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                    <span><?= (int) $stats['lunchCount'] ?> Lunch Orders</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </div>
            </button>

            <!-- Card 4: Dinner Prep -->
            <button type="button" onclick="filterMealRoster('Dinner')" data-meal-kpi="Dinner"
               class="group relative bg-white hover:bg-indigo-50/20 rounded-3xl p-5 border border-[#E2E8F0] hover:border-indigo-300 shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer text-left w-full">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-400 to-purple-500 transition-all duration-200 opacity-90"></div>
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Dinner Service</span>
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-700 border border-indigo-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">dark_mode</span>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-indigo-900 font-display mt-2"><?= (int) $stats['dinnerGuests'] ?> <span class="text-sm font-bold text-slate-400">Guests</span></div>
                </div>
                <div class="text-xs font-bold text-indigo-800 mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                    <span><?= (int) $stats['dinnerCount'] ?> Dinner Orders</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </div>
            </button>

        </div>

        <!-- View Mode Switcher, Slot Filters & Live Search Toolbar -->
        <div data-reveal class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 bg-white p-4 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            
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
                <button type="button" onclick="filterMealRoster('all')" data-meal-filter="all" class="meal-filter-btn active px-3.5 py-2 rounded-2xl text-xs font-black bg-rose-500 text-white transition-all cursor-pointer">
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
                <input type="text" id="liveSearchInput" onkeyup="handleLiveSearch(this.value)" placeholder="Search guest, booking ID, tent, plan..."
                       class="w-full bg-[#F8FAFC] border border-[#E2E8F0] focus:border-rose-400 focus:bg-white focus:ring-2 focus:ring-rose-100 rounded-2xl pl-10 pr-8 py-2 text-xs font-bold text-[#0F172A] outline-none transition-all placeholder:text-slate-400">
                <button type="button" onclick="clearLiveSearch()" id="clearSearchBtn" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">cancel</span>
                </button>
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
                        <?= $mode === 'all' ? 'No guests have added meal plans to their reservations yet.' : 'There are no dining meal plans scheduled for this view. Try "Tomorrow", "Upcoming", or "All Time".' ?>
                    </p>
                </div>
            <?php else: ?>
                <?php $bIdx = 0; foreach ($mealsByBooking as $bookingId => $b): ?>
                    <?php 
                        $searchableBooking = strtolower($b['booking_reference'] . ' ' . $b['customer_name'] . ' ' . $b['plan_name'] . ' ' . ($b['tent_number'] ? 'tent ' . $b['tent_number'] : '') . ' ' . ($b['customer_phone'] ?? ''));
                        $nights = 1;
                        if (!empty($b['check_in']) && !empty($b['check_out'])) {
                            $nights = max(1, (int) round((strtotime((string) $b['check_out']) - strtotime((string) $b['check_in'])) / 86400));
                        }
                    ?>
                    <div data-reveal data-reveal-delay="<?= ($bIdx++ * 70) ?>" 
                         data-booking-card 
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
                                    <span><?= (int) $b['total_servings'] ?> Total Servings</span>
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
                                    Scheduled across <?= count($b['schedule_days']) ?> <?= count($b['schedule_days']) === 1 ? 'service day' : 'service days' ?>
                                </span>
                            </div>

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
                        <?= $mode === 'all' ? 'No guests have added meal plans to their bookings yet.' : 'There are no dining meal plans scheduled for this view. Try "Tomorrow", "Upcoming", or "All Time".' ?>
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
                                    $searchableMeal = strtolower($m['booking_reference'] . ' ' . ($m['customer_name'] ?? '') . ' ' . $m['plan_name'] . ' ' . $mealSlot . ' ' . ($m['tent_number'] ? 'tent ' . $m['tent_number'] : ''));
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
    };

    window.filterMealRoster = function(slot){
        var items = document.querySelectorAll('.meal-item');
        var groups = document.querySelectorAll('.meal-group');
        var emptyMsg = document.getElementById('mealEmptyFiltered');
        var visibleCount = 0;

        document.querySelectorAll('.meal-filter-btn').forEach(function(btn){
            if (btn.getAttribute('data-meal-filter') === slot) {
                btn.classList.add('active', 'bg-rose-500', 'text-white');
                btn.classList.remove('bg-slate-100', 'text-slate-600');
            } else {
                btn.classList.remove('active', 'bg-rose-500', 'text-white');
                btn.classList.add('bg-slate-100', 'text-slate-600');
            }
        });

        items.forEach(function(el){
            var mealSlot = el.getAttribute('data-meal-slot');
            var show = (slot === 'all' || mealSlot === slot);
            el.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        groups.forEach(function(g){
            var visibleInGroup = g.querySelectorAll('.meal-item:not([style*="display: none"])').length;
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

        // Filter Booking-mode cards
        var bookingCards = document.querySelectorAll('.booking-meal-card');
        var bookingVisible = 0;
        bookingCards.forEach(function(c){
            var text = c.getAttribute('data-search') || '';
            var match = (q === '' || text.indexOf(q) !== -1);
            c.style.display = match ? '' : 'none';
            if (match) bookingVisible++;
        });

        // Filter Date-mode items
        var mealItems = document.querySelectorAll('.meal-item');
        var mealGroups = document.querySelectorAll('.meal-group');
        var mealVisible = 0;

        mealItems.forEach(function(el){
            var text = el.getAttribute('data-search') || '';
            var match = (q === '' || text.indexOf(q) !== -1);
            el.style.display = match ? '' : 'none';
            if (match) mealVisible++;
        });

        mealGroups.forEach(function(g){
            var visible = g.querySelectorAll('.meal-item:not([style*="display: none"])').length;
            g.style.display = visible > 0 ? '' : 'none';
        });

        var emptyMsg = document.getElementById('mealEmptyFiltered');
        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', (bookingVisible > 0 || mealVisible > 0 || q === ''));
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