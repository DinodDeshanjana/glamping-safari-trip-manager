<?php
/**
 * Redesigned User-Friendly Customer Dashboard
 * Web-Based Glamping and Wildlife Safari Trip Management System (Yala, Sri Lanka)
 * 
 * Focus: Clean, intuitive, modern guest experience.
 * Primary Brand Colors: Sunset Orange (#F68A1E), Deep Charcoal Slate (#0F172A), Soft Canvas (#F8FAFC)
 */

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
$loyalty = $loyalty ?? [
    'tier' => 'Bronze Safari Explorer',
    'progress' => 30,
    'nextTier' => 'Silver Trailblazer',
    'staysNeeded' => 2,
    'completed' => 0,
];

$user = auth_user();
$userName = $user['full_name'] ?? 'Guest';
$userFirstName = explode(' ', trim($userName))[0] ?? 'Guest';

// Find any pending action bookings (pre_booking or payment_pending)
$pendingBookings = [];
foreach ($bookings as $item) {
    if (in_array($item['status'], ['pre_booking', 'payment_pending', 'payment_slip_uploaded'], true)) {
        $pendingBookings[] = $item;
    }
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-20 pt-6 text-[#0F172A]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- =========================================================================
             1. FLASH MESSAGES (Alerts for Success / Errors)
             ========================================================================= -->
        <?php if (has_flash('success')): ?>
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center justify-between gap-3 text-emerald-800 text-sm shadow-xs animate-fadeIn">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-emerald-600 text-[22px]">check_circle</span>
                    <span class="font-bold"><?= e(get_flash('success')) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if (has_flash('error')): ?>
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 flex items-center justify-between gap-3 text-rose-800 text-sm shadow-xs animate-fadeIn">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-rose-600 text-[22px]">error</span>
                    <span class="font-bold"><?= e(get_flash('error')) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- =========================================================================
             2. WELCOME BANNER & QUICK ACTIONS
             ========================================================================= -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-orange-50 text-[#C2410C] border border-[#FED7AA]">
                        <span class="w-2 h-2 rounded-full bg-[#F68A1E] animate-pulse"></span>
                        <span><?= e($loyalty['tier']) ?></span>
                        <span class="text-amber-500">&star;</span>
                    </span>
                    <span class="text-xs font-bold text-slate-400">Yala Glamping Guest Portal</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight">
                    Welcome back, <?= e($userFirstName) ?>!
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-500 max-w-2xl leading-relaxed">
                    Track your upcoming wilderness expeditions, review past safari memories, and manage your luxury glamping stays.
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="<?= url('/search') ?>"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white text-xs sm:text-sm font-bold shadow-md shadow-orange-500/25 hover:shadow-lg transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    <span>Book New Stay</span>
                </a>
                <a href="<?= url('/profile') ?>"
                   class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] text-xs sm:text-sm font-bold transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px] text-slate-400">account_circle</span>
                    <span>My Profile</span>
                </a>
            </div>
        </div>

        <!-- =========================================================================
             3. ACTION REQUIRED NOTICE (If user has pending bookings or slips)
             ========================================================================= -->
        <?php if (!empty($pendingBookings)): ?>
            <?php $firstPending = $pendingBookings[0]; ?>
            <div class="rounded-3xl bg-gradient-to-r from-amber-50 via-[#FFFBF5] to-orange-50 border border-amber-200/90 p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-amber-500/20">
                        <span class="material-symbols-outlined text-[24px]">priority_high</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-black uppercase tracking-wider text-amber-800">Action Required</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white text-amber-900 border border-amber-200 font-mono">
                                <?= e($firstPending['booking_reference']) ?>
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-700 mt-0.5">
                            <?php if ($firstPending['status'] === 'pre_booking'): ?>
                                You have an incomplete booking for <strong><?= e($firstPending['tent_type_name']) ?></strong> (Tent <?= e($firstPending['tent_number']) ?>). Complete your reservation to secure your stay dates.
                            <?php elseif ($firstPending['status'] === 'payment_pending'): ?>
                                Your reservation is placed, but payment slip upload is required to confirm your glamping stay.
                            <?php else: ?>
                                Your payment slip has been uploaded and is currently awaiting verification by our Finance team.
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <div class="shrink-0 flex items-center gap-2">
                    <a href="<?= url('/booking/' . (int) $firstPending['id']) ?>"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition-all whitespace-nowrap">
                        <span><?= $firstPending['status'] === 'pre_booking' ? 'Continue Booking' : 'View Booking & Slip' ?></span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- =========================================================================
             4. NEXT UPCOMING EXPEDITION (FEATURE SPOTLIGHT CARD)
             ========================================================================= -->
        <?php if (!empty($summary['nextBooking'])): ?>
            <?php 
                $next = $summary['nextBooking']; 
                $checkInDate = new \DateTime($next['check_in']);
                $today = new \DateTime('today');
                $daysAway = (int) $today->diff($checkInDate)->format('%r%a');
                $stayNights = nights_between($next['check_in'], $next['check_out']);
            ?>
            <div class="relative bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_12px_40px_rgba(15,23,42,0.03)] overflow-hidden">
                <!-- Decorative Top Ribbon -->
                <div class="h-1.5 bg-gradient-to-r from-[#F68A1E] via-[#EA580C] to-amber-500"></div>

                <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-4 flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200">
                                <span class="material-symbols-outlined text-[14px]">flight_takeoff</span>
                                <span>Your Next Adventure</span>
                            </span>
                            <?php if ($daysAway > 0): ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                    Arriving in <?= $daysAway ?> day<?= $daysAway === 1 ? '' : 's' ?>
                                </span>
                            <?php elseif ($daysAway === 0): ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 animate-pulse">
                                    Arriving Today!
                                </span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                    Current Stay
                                </span>
                            <?php endif; ?>
                            <span class="font-mono text-xs font-bold text-slate-400">
                                Ref: <?= e($next['booking_reference']) ?>
                            </span>
                        </div>

                        <div>
                            <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">
                                <?= e($next['tent_type_name']) ?>
                            </h2>
                            <p class="text-xs sm:text-sm font-semibold text-slate-500 mt-1 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white font-mono text-[11px] font-bold">Tent <?= e($next['tent_number']) ?></span>
                                <span>&bull;</span>
                                <span>Luxury Glamping Suite &middot; Yala Wilderness Sanctuary</span>
                            </p>
                        </div>

                        <!-- Date & Guest Key Strip -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-1 text-xs">
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100">
                                <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Check-In</span>
                                <span class="font-bold text-[#0F172A] text-xs sm:text-sm"><?= e(format_date($next['check_in'])) ?></span>
                            </div>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100">
                                <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Check-Out</span>
                                <span class="font-bold text-[#0F172A] text-xs sm:text-sm"><?= e(format_date($next['check_out'])) ?></span>
                            </div>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 col-span-2 sm:col-span-1 flex items-center justify-between sm:block">
                                <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Duration &amp; Guests</span>
                                <span class="font-bold text-[#0F172A] text-xs sm:text-sm"><?= $stayNights ?> Night<?= $stayNights === 1 ? '' : 's' ?> &middot; <?= (int) $next['number_of_guests'] ?> Guests</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Status, Total & CTA -->
                    <div class="lg:w-72 flex flex-col justify-between p-5 rounded-2xl bg-gradient-to-br from-slate-50 to-[#FFF7ED]/50 border border-slate-200/80 space-y-4 shrink-0">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Stay Status</span>
                            <?php $status = $next['status']; ?>
                            <?php include __DIR__ . '/_status_badge.php'; ?>
                        </div>

                        <div>
                            <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Price</span>
                            <span class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">
                                <?= lkr((float) $next['total_amount']) ?>
                            </span>
                        </div>

                        <div class="space-y-2 pt-2">
                            <a href="<?= url('/booking/' . (int) $next['id']) ?>"
                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[16px]">visibility</span>
                                <span>View Stay &amp; Itinerary</span>
                            </a>
                            <a href="tel:+94771234567"
                               class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold transition-colors">
                                <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">support_agent</span>
                                <span>Ranger Concierge Help</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Warm Invitation Card if no active upcoming booking -->
            <div class="bg-gradient-to-r from-orange-50 via-white to-amber-50 rounded-3xl p-6 sm:p-8 border border-orange-200/80 shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white border border-orange-200 text-[#F68A1E] flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[30px]">nature_people</span>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">
                            Ready for your next wilderness getaway?
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1 max-w-xl">
                            Experience Sri Lanka's wildest leopard habitat. Reserve your luxury safari glamping tent and private guided game drives today.
                        </p>
                    </div>
                </div>
                <a href="<?= url('/search') ?>"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs sm:text-sm font-black shadow-md shadow-orange-500/25 transition-all hover:scale-105 shrink-0">
                    <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                    <span>Explore Available Tents</span>
                </a>
            </div>
        <?php endif; ?>

        <!-- =========================================================================
             5. KEY SUMMARY HIGHLIGHTS (4 FRIENDLY GUEST CARDS)
             ========================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            
            <!-- Card 1: Total Stays -->
            <a href="<?= url('/dashboard?filter=all') ?>"
               class="group bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-orange-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-lg transition-all flex items-center justify-between">
                <div class="min-w-0 pr-2">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">All Bookings</span>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display"><?= (int) $summary['allCount'] ?></span>
                        <span class="text-xs font-bold text-slate-400">Total Stays</span>
                    </div>
                    <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                        <span class="material-symbols-outlined text-[13px]">payments</span>
                        <span class="truncate"><?= lkr($summary['totalSpent']) ?> Invested</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">cottage</span>
                </div>
            </a>

            <!-- Card 2: Upcoming Stays -->
            <a href="<?= url('/dashboard?filter=upcoming') ?>"
               class="group bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-sky-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-lg transition-all flex items-center justify-between">
                <div class="min-w-0 pr-2">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Upcoming Expeditions</span>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="text-2xl sm:text-3xl font-black text-sky-600 font-display"><?= (int) $summary['upcomingCount'] ?></span>
                        <span class="text-xs font-bold text-slate-400">Scheduled</span>
                    </div>
                    <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                        <span class="material-symbols-outlined text-[13px]">calendar_month</span>
                        <span class="truncate"><?= $summary['nextBooking'] ? 'Next: ' . format_date($summary['nextBooking']['check_in']) : 'No upcoming stays' ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">event_upcoming</span>
                </div>
            </a>

            <!-- Card 3: Wilderness Memories (Past Stays) -->
            <a href="<?= url('/dashboard?filter=past') ?>"
               class="group bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] hover:border-emerald-300 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-lg transition-all flex items-center justify-between">
                <div class="min-w-0 pr-2">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Past Memories</span>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-display"><?= (int) $summary['pastCount'] ?></span>
                        <span class="text-xs font-bold text-slate-400">Completed</span>
                    </div>
                    <div class="inline-flex items-center gap-1 mt-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="material-symbols-outlined text-[13px]">bedtime</span>
                        <span class="truncate"><?= (int) $summary['totalNights'] ?> Nights in Yala</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">history_edu</span>
                </div>
            </a>

            <!-- Card 4: Safari Club Tier -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] flex items-center justify-between">
                <div class="min-w-0 pr-2 flex-1">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Safari Club Tier</span>
                    <div class="mt-2">
                        <span class="text-base sm:text-lg font-black text-purple-700 font-display block truncate"><?= e($loyalty['tier']) ?></span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-3 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-[#F68A1E] h-2 rounded-full transition-all duration-500" style="width: <?= (int) $loyalty['progress'] ?>%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 mt-1.5">
                        <span><?= (int) $loyalty['progress'] ?>% Progress</span>
                        <span><?= $loyalty['staysNeeded'] > 0 ? $loyalty['staysNeeded'] . ' stays to next tier' : 'Top VIP Status' ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center shrink-0 ml-3">
                    <span class="material-symbols-outlined text-[24px]">military_tech</span>
                </div>
            </div>

        </div>

        <!-- =========================================================================
             6. SAFARI CLUB PRIVILEGES & CONCIERGE BANNER
             ========================================================================= -->
        <div class="bg-white rounded-3xl p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">stars</span>
                </div>
                <div>
                    <h3 class="text-sm font-black text-[#0F172A]">Priority 4x4 Jeep Allocation</h3>
                    <p class="text-xs text-slate-400 font-medium">Guaranteed front-row safari vehicles on morning drives</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">local_bar</span>
                </div>
                <div>
                    <h3 class="text-sm font-black text-[#0F172A]">Arrival Sundowner Cocktails</h3>
                    <p class="text-xs text-slate-400 font-medium">Complimentary fresh tropical welcome drinks &amp; refreshments</p>
                </div>
            </div>

            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[#F68A1E] text-[20px]">support_agent</span>
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#C2410C] tracking-wider block">Ranger Concierge</span>
                        <span class="text-xs font-bold text-slate-800">+94 (77) 123-4567</span>
                    </div>
                </div>
                <a href="tel:+94771234567" class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-bold shadow-xs transition-colors">
                    Call
                </a>
            </div>
        </div>

        <!-- =========================================================================
             7. MY BOOKINGS SECTION (FILTER TABS & USER-FRIENDLY TRIP CARDS)
             ========================================================================= -->
        <div class="space-y-5">
            
            <!-- Section Header & Filter Tabs -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">
                        My Safari Reservations
                    </h2>
                    <p class="text-xs font-medium text-slate-400 mt-0.5">
                        Viewing <?= $filter === 'all' ? 'all' : e($filter) ?> bookings (<?= (int) $total ?> total records)
                    </p>
                </div>

                <!-- Clean Segmented Filter Tabs -->
                <div class="flex items-center gap-1.5 p-1 rounded-2xl bg-white border border-[#E2E8F0] shadow-2xs overflow-x-auto [scrollbar-width:none]">
                    <a href="<?= url('/dashboard?filter=all') ?>"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'all' ? 'bg-[#F68A1E] text-white shadow-sm' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        All (<?= (int) $summary['allCount'] ?>)
                    </a>
                    <a href="<?= url('/dashboard?filter=upcoming') ?>"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-sm' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        Upcoming (<?= (int) $summary['upcomingCount'] ?>)
                    </a>
                    <a href="<?= url('/dashboard?filter=past') ?>"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'past' ? 'bg-[#F68A1E] text-white shadow-sm' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        Past Stays (<?= (int) $summary['pastCount'] ?>)
                    </a>
                    <a href="<?= url('/dashboard?filter=cancelled') ?>"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'cancelled' ? 'bg-[#F68A1E] text-white shadow-sm' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        Cancelled (<?= (int) $summary['cancelledCount'] ?>)
                    </a>
                </div>
            </div>

            <!-- Booking Cards List -->
            <?php if (empty($bookings)): ?>
                <div class="bg-white rounded-3xl p-12 text-center border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.02)] space-y-4">
                    <div class="w-16 h-16 rounded-3xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center mx-auto shadow-sm">
                        <span class="material-symbols-outlined text-[32px]">travel_explore</span>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-[#0F172A]">
                            <?= $filter === 'all' ? 'No bookings found yet' : 'No ' . e($filter) . ' bookings found' ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-400 max-w-md mx-auto mt-1 leading-relaxed">
                            Discover our luxury safari tents, lake suites, and game drives in Yala National Park.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="<?= url('/search') ?>" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#F68A1E] hover:bg-[#EA580C] text-white font-bold text-xs shadow-md shadow-orange-500/25 transition-all">
                            <span>Browse Luxury Tents</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                    <?php foreach ($bookings as $b): ?>
                        <?php 
                            $cancelPolicy = $cancellationPolicy->canCustomerCancel($b); 
                            $nights = nights_between($b['check_in'], $b['check_out']);
                        ?>
                        <div class="bg-white rounded-3xl border border-[#E2E8F0] hover:border-orange-300/80 shadow-[0_8px_30px_rgba(15,23,42,0.02)] hover:shadow-xl transition-all duration-300 p-5 sm:p-6 flex flex-col justify-between space-y-4">
                            
                            <!-- Card Header: Ref, Tent and Status -->
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                           class="inline-flex items-center gap-1.5 font-mono font-bold text-xs text-[#C2410C] hover:underline">
                                            <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span>
                                            <span><?= e($b['booking_reference']) ?></span>
                                        </a>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white font-mono text-[10px] font-bold">
                                            Tent <?= e($b['tent_number']) ?>
                                        </span>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-black text-[#0F172A] mt-1 font-display">
                                        <?= e($b['tent_type_name']) ?>
                                    </h3>
                                </div>
                                <div class="shrink-0">
                                    <?php $status = $b['status']; ?>
                                    <?php include __DIR__ . '/_status_badge.php'; ?>
                                </div>
                            </div>

                            <!-- Key Trip Details Box -->
                            <div class="bg-[#F8FAFC] rounded-2xl p-3.5 border border-slate-100 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Stay Dates</span>
                                    <span class="font-bold text-slate-800 text-xs mt-0.5 block">
                                        <?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>
                                    </span>
                                    <span class="text-[11px] text-slate-500 font-medium">
                                        <?= $nights ?> Night<?= $nights === 1 ? '' : 's' ?>
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Price</span>
                                    <span class="font-black text-[#0F172A] text-sm mt-0.5 block">
                                        <?= lkr((float) $b['total_amount']) ?>
                                    </span>
                                    <span class="text-[11px] text-slate-500 font-medium">
                                        <?= (int) $b['number_of_guests'] ?> Guest<?= (int) $b['number_of_guests'] === 1 ? '' : 's' ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Card Footer Actions -->
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                <?php if ($b['status'] === 'pre_booking'): ?>
                                    <span class="text-[11px] font-semibold text-amber-700 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">edit_note</span>
                                        <span>Draft reservation</span>
                                    </span>
                                <?php elseif ($b['status'] === 'payment_pending'): ?>
                                    <span class="text-[11px] font-semibold text-amber-700 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">upload_file</span>
                                        <span>Slip required</span>
                                    </span>
                                <?php else: ?>
                                    <span class="text-[11px] font-semibold text-slate-400">
                                        Booked on <?= e(format_date($b['created_at'] ?? '')) ?>
                                    </span>
                                <?php endif; ?>

                                <div class="flex items-center gap-2">
                                    <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                       class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold transition-all shadow-2xs">
                                        <span class="material-symbols-outlined text-[15px]">visibility</span>
                                        <span>View Stay</span>
                                    </a>

                                    <?php if ($cancelPolicy['allowed']): ?>
                                        <button type="button"
                                                data-cancel-booking-id="<?= (int) $b['id'] ?>"
                                                data-cancel-booking-ref="<?= e($b['booking_reference']) ?>"
                                                data-cancel-booking-dates="<?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>"
                                                data-cancel-booking-total="<?= lkr((float) $b['total_amount']) ?>"
                                                data-cancel-policy-msg="<?= e($cancelPolicy['message']) ?>"
                                                data-cancel-badge-class="<?= e($cancelPolicy['badge_class']) ?>"
                                                data-cancel-refund-tier="<?= e($cancelPolicy['refund_tier']) ?>"
                                                class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[14px]">cancel</span>
                                            <span>Cancel</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Modern Pagination Controls -->
                <?php if ($totalPages > 1): ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-3xl bg-white border border-[#E2E8F0] text-xs text-slate-500 shadow-2xs">
                        <span class="text-center sm:text-left font-semibold">
                            Showing <?= count($bookings) ?> of <?= $total ?> bookings
                        </span>
                        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5">
                            <?php if ($page > 1): ?>
                                <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">
                                    Previous
                                </a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="<?= url('/dashboard?page=' . $i . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3.5 py-2 rounded-xl font-bold transition-colors <?= $i === $page ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">
                                    Next
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>
</div>

<!-- =========================================================================
     8. CUSTOMER CANCELLATION MODAL (PRESERVED FUNCTIONALITY)
     ========================================================================= -->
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
     9. JAVASCRIPT: CANCELLATION MODAL
     ========================================================================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {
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
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
