<?php
/**
 * Modern & Cohesive Admin Operations Dashboard
 * Primary Brand Color: #F68A1E (Sunset Orange / Warm Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Eco Emerald (#10B981), Warm Sand (#FFF7ED)
 * Web-Based Glamping and Wildlife Safari Trip Management System (Yala, Sri Lanka)
 */
include __DIR__ . '/../layouts/header.php';

// Helper for status badge styling
$statusBadgeClasses = static function (string $status): string {
    $map = [
        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200 font-bold',
        'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200 font-bold',
        'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA] font-bold',
        'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200 font-bold',
        'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200 font-bold',
        'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200 font-bold',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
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

$totalRevenueVal = (float) ($stats['revenue'] ?? ($stats['total_revenue'] ?? 0));
$currentMonthRevVal = (float) ($currentMonthRevenue ?? ($monthlyRevenue[0]['total'] ?? $totalRevenueVal));
$confirmedBookingsCount = (int) ($stats['confirmed'] ?? ($stats['confirmed_bookings'] ?? 0));
$totalBookingsCount = (int) ($stats['total_bookings'] ?? 0);

$staleCount = is_array($stalePayments ?? null) ? count($stalePayments) : (int) ($pendingStalePaymentsCount ?? 0);
$arrivalsCount = is_array($arrivalsToday ?? null) ? count($arrivalsToday) : (int) ($todayArrivals ?? 0);
$departuresCount = is_array($departuresToday ?? null) ? count($departuresToday) : (int) ($todayDepartures ?? 0);
$unassignedCount = is_array($unassignedSafarisList ?? null) ? count($unassignedSafarisList) : (int) ($unassignedSafaris ?? 0);
$pendingSlipsCount = is_array($pendingSlips ?? null) ? count($pendingSlips) : 0;
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-6 text-[#0F172A] relative overflow-hidden">
    
    <!-- Subtle Ambient Background Glows -->
    <div class="absolute top-12 right-20 w-96 h-96 rounded-full bg-[#F68A1E]/5 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-20 left-16 w-96 h-96 rounded-full bg-[#F68A1E]/4 blur-3xl pointer-events-none"></div>

    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6 relative z-10">

        <!-- ========================================================================= -->
        <!-- 1. TOP HEADER & OPERATIONS GREETING STRIP                                 -->
        <!-- ========================================================================= -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white rounded-3xl p-5 sm:p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#F68A1E] shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">cabin</span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight">Resort Operations Dashboard</h1>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-sm font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Live System
                        </span>
                    </div>
                    <p class="text-sm sm:text-base text-slate-500 font-medium mt-0.5">
                        <?= e(format_date(date('Y-m-d'))) ?> &middot; Yala Glamping Luxury Safari Resort &amp; Wilderness Camp
                    </p>
                </div>
            </div>

            <!-- Quick Action Toolbar -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/admin/seasonal-pricing') ?>" class="inline-flex items-center gap-1.5 bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-sm sm:text-sm px-4 py-2.5 rounded-2xl border border-[#E2E8F0] hover:border-[#FED7AA] transition-all shadow-xs group">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:rotate-45 transition-transform">event_repeat</span>
                    Seasonal Pricing
                </a>
                <a href="<?= url('/admin/payments') ?>" class="inline-flex items-center gap-1.5 bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-sm sm:text-sm px-4 py-2.5 rounded-2xl border border-[#E2E8F0] hover:border-[#FED7AA] transition-all shadow-xs group">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:scale-110 transition-transform">receipt_long</span>
                    Payment Overrides <?php if ($staleCount > 0): ?><span class="px-1.5 py-0.2 text-sm font-extrabold rounded-full bg-amber-100 text-amber-800 ml-0.5">(<?= $staleCount ?>)</span><?php endif; ?>
                </a>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm sm:text-sm px-4 py-2.5 rounded-2xl shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    New Walk-In Stay
                </a>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 2. FOUR TOP EXECUTIVE KPI STAT CARDS                                      -->
        <!-- ========================================================================= -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            
            <!-- KPI 1: Total Verified Revenue -->
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-[28px] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between hover:-translate-y-0.5 transition-all">
                <div class="min-w-0">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider block">Total Net Revenue</span>
                    <h3 class="text-2xl font-black text-[#0F172A] mt-1.5 truncate" title="<?= lkr($totalRevenueVal) ?>"><?= lkr($totalRevenueVal) ?></h3>
                    <div class="flex items-center gap-1.5 mt-2 text-sm font-bold text-emerald-600">
                        <span class="material-symbols-outlined text-[14px]">trending_up</span>
                        <span><?= $revenueGrowthPercent !== null ? (($revenueGrowthPercent >= 0 ? '+' : '') . $revenueGrowthPercent . '% vs last month') : 'Verified net total' ?></span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-inner shrink-0 ml-3">
                    <span class="material-symbols-outlined text-[24px]">account_balance_wallet</span>
                </div>
            </div>

            <!-- KPI 2: Monthly Cashflow -->
            <div data-reveal data-reveal-delay="90" class="bg-white rounded-[28px] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between hover:-translate-y-0.5 transition-all">
                <div class="min-w-0">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider block">Monthly Cashflow</span>
                    <h3 class="text-2xl font-black text-[#0F172A] mt-1.5 truncate" title="<?= lkr($currentMonthRevVal) ?>"><?= lkr($currentMonthRevVal) ?></h3>
                    <div class="flex items-center gap-1.5 mt-2 text-sm font-bold text-[#C2410C]">
                        <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                        <span><?= date('F Y') ?> Billing</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-inner shrink-0 ml-3">
                    <span class="material-symbols-outlined text-[24px]">payments</span>
                </div>
            </div>

            <!-- KPI 3: Total Bookings -->
            <div data-reveal data-reveal-delay="180" class="bg-white rounded-[28px] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between hover:-translate-y-0.5 transition-all">
                <div class="min-w-0">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider block">Total Bookings</span>
                    <h3 class="text-2xl font-black text-[#0F172A] mt-1.5"><?= $totalBookingsCount ?></h3>
                    <div class="flex items-center gap-2 mt-2 text-sm font-bold flex-wrap">
                        <span class="text-emerald-600"><?= $confirmedBookingsCount ?> Confirmed</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-amber-700"><?= (int) ($stats['payment_pending'] ?? 0) ?> Pending</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-inner shrink-0 ml-3">
                    <span class="material-symbols-outlined text-[24px]">confirmation_number</span>
                </div>
            </div>

            <!-- KPI 4: Live In-House Occupancy -->
            <div data-reveal data-reveal-delay="270" class="bg-white rounded-[28px] p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between hover:-translate-y-0.5 transition-all">
                <div class="min-w-0">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-wider block">Live Occupancy Rate</span>
                    <h3 class="text-2xl font-black text-[#0F172A] mt-1.5"><?= $occupancyRate ?>%</h3>
                    <div class="flex items-center gap-1.5 mt-2 text-sm font-bold text-emerald-600">
                        <span><?= $availableTents ?> of <?= $totalTentInventory ?> Tents Ready Today</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shadow-inner shrink-0 ml-3">
                    <span class="material-symbols-outlined text-[24px]">hotel</span>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 3. OPERATIONAL ACTION CENTER (3 Columns with Direct Department Navigation)  -->
        <!-- ========================================================================= -->
        <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
            
            <!-- Col 1: Front Desk Guest Flow -->
            <div data-reveal data-reveal-delay="0" class="bg-white rounded-[32px] p-6 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col justify-between hover:border-[#FED7AA] transition-all group">
                <div class="space-y-4">
                    <!-- Clickable Header: Direct link to Front Office Hub -->
                    <a href="<?= url('/staff/front_office/arrivals') ?>" class="flex items-center justify-between group/head cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center shrink-0 group-hover/head:bg-[#F68A1E] group-hover/head:text-white transition-colors">
                                <span class="material-symbols-outlined text-[22px]">luggage</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="text-base font-black text-[#0F172A] group-hover/head:text-[#C2410C] transition-colors truncate">Today's Guest Flow</h3>
                                    <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover/head:text-[#C2410C] group-hover/head:translate-x-0.5 group-hover/head:-translate-y-0.5 transition-transform">arrow_outward</span>
                                </div>
                                <p class="text-sm text-slate-500 font-medium"><?= date('l, d F Y') ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="px-2.5 py-1 rounded-full text-sm font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                <?= $arrivalsCount ?> In
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-sm font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <?= $departuresCount ?> Out
                            </span>
                        </div>
                    </a>

                    <!-- List Items -->
                    <div class="space-y-2.5 pt-1">
                        <?php if (empty($arrivalsToday) && empty($departuresToday)): ?>
                            <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                </div>
                                <div class="font-bold text-sm text-slate-700">All caught up for today</div>
                                <p class="text-sm text-slate-400">No pending check-ins or check-outs scheduled for <?= date('d M Y') ?>.</p>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($arrivalsToday)): ?>
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Arrivals Scheduled Today</span>
                                        <span class="text-sm font-bold text-emerald-600"><?= count($arrivalsToday) ?> pending</span>
                                    </div>
                                    <?php foreach (array_slice($arrivalsToday, 0, 2) as $arr): ?>
                                        <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 hover:border-[#FED7AA] hover:bg-[#FFFBF5] transition-all mb-2">
                                            <div class="min-w-0 pr-2">
                                                <div class="font-bold text-sm sm:text-sm text-[#0F172A] truncate"><?= e($arr['full_name']) ?></div>
                                                <div class="text-sm text-slate-500 truncate">Tent <?= e($arr['tent_number']) ?> &middot; <?= e($arr['tent_type_name']) ?></div>
                                            </div>
                                            <a href="<?= url('/staff/front_office/check_in/' . (int) $arr['id']) ?>" class="px-3 py-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap shrink-0">
                                                Check In
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($departuresToday)): ?>
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-sm font-bold text-slate-400 uppercase tracking-wider">Departures Due Today</span>
                                        <span class="text-sm font-bold text-amber-700"><?= count($departuresToday) ?> pending</span>
                                    </div>
                                    <?php foreach (array_slice($departuresToday, 0, 2) as $dep): ?>
                                        <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] border border-slate-100 hover:border-[#FED7AA] hover:bg-[#FFFBF5] transition-all mb-2">
                                            <div class="min-w-0 pr-2">
                                                <div class="font-bold text-sm sm:text-sm text-[#0F172A] truncate"><?= e($dep['full_name']) ?></div>
                                                <div class="text-sm text-slate-500 truncate">Tent <?= e($dep['tent_number']) ?> &middot; <?= e($dep['tent_type_name']) ?></div>
                                            </div>
                                            <a href="<?= url('/staff/front_office/check_out/' . (int) $dep['id']) ?>" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap shrink-0">
                                                Check Out
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-3 mt-4 border-t border-slate-100">
                    <a href="<?= url('/staff/front_office') ?>" class="text-sm font-bold text-[#C2410C] hover:underline flex items-center justify-between">
                        <span class="flex items-center gap-1">
                            <span>Open Front Office Operations Hub</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </span>
                        <span class="text-slate-400 text-sm">Full Roster</span>
                    </a>
                </div>
            </div>

            <!-- Col 2: Pending Bank Slip Verifications -->
            <div data-reveal data-reveal-delay="120" class="bg-white rounded-[32px] p-6 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col justify-between hover:border-[#FED7AA] transition-all group">
                <div class="space-y-4">
                    <!-- Clickable Header: Direct link to Finance Pending Queue -->
                    <a href="<?= url('/staff/finance/pending') ?>" class="flex items-center justify-between group/head cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center shrink-0 group-hover/head:bg-[#F68A1E] group-hover/head:text-white transition-colors">
                                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="text-base font-black text-[#0F172A] group-hover/head:text-[#C2410C] transition-colors truncate">Payment Slips Review</h3>
                                    <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover/head:text-[#C2410C] group-hover/head:translate-x-0.5 group-hover/head:-translate-y-0.5 transition-transform">arrow_outward</span>
                                </div>
                                <p class="text-sm text-slate-500 font-medium">Bank transfer verification queue</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-sm font-bold <?= $pendingSlipsCount > 0 ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?> shrink-0">
                            <?= $pendingSlipsCount ?> <?= $pendingSlipsCount === 1 ? 'Slip' : 'Slips' ?>
                        </span>
                    </a>

                    <!-- List Items -->
                    <div class="space-y-2.5 pt-1">
                        <?php if (empty($pendingSlips)): ?>
                            <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">task_alt</span>
                                </div>
                                <div class="font-bold text-sm text-slate-700">All payment slips verified!</div>
                                <p class="text-sm text-slate-400">No customer deposit slips currently awaiting review.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($pendingSlips as $slip): ?>
                                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-slate-100 hover:border-[#FED7AA] hover:bg-[#FFFBF5] transition-all space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <div class="min-w-0 pr-2">
                                            <div class="font-bold text-sm sm:text-sm text-[#0F172A] truncate"><?= e($slip['full_name']) ?></div>
                                            <div class="text-sm font-mono font-bold text-[#C2410C]"><?= e($slip['booking_reference']) ?></div>
                                        </div>
                                        <span class="text-sm sm:text-sm font-black text-[#0F172A] whitespace-nowrap"><?= lkr((float) $slip['amount']) ?></span>
                                    </div>
                                    <div class="flex items-center justify-between pt-1 border-t border-slate-200/60 text-sm">
                                        <span class="text-slate-400 text-sm truncate">Uploaded: <?= e(format_datetime($slip['evidence_uploaded_at'] ?? $slip['payment_date'])) ?></span>
                                        <a href="<?= url('/staff/finance/booking/' . (int) $slip['booking_id']) ?>" class="px-3 py-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap shrink-0 ml-2">
                                            Review Slip
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-3 mt-4 border-t border-slate-100">
                    <a href="<?= url('/staff/finance/pending') ?>" class="text-sm font-bold text-[#C2410C] hover:underline flex items-center justify-between">
                        <span class="flex items-center gap-1">
                            <span>Open Finance Review Queue</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </span>
                        <span class="text-slate-400 text-sm">Manage Slips</span>
                    </a>
                </div>
            </div>

            <!-- Col 3: Safari Jeep & Naturalist Guide Dispatch -->
            <div data-reveal data-reveal-delay="240" class="bg-white rounded-[32px] p-6 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col justify-between hover:border-[#FED7AA] transition-all group">
                <div class="space-y-4">
                    <!-- Clickable Header: Direct link to Safari Operations Hub -->
                    <a href="<?= url('/staff/safari_manager') ?>" class="flex items-center justify-between group/head cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover/head:bg-emerald-600 group-hover/head:text-white transition-colors">
                                <span class="material-symbols-outlined text-[22px]">explore</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="text-base font-black text-[#0F172A] group-hover/head:text-emerald-700 transition-colors truncate">Safari Resource Dispatch</h3>
                                    <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover/head:text-emerald-700 group-hover/head:translate-x-0.5 group-hover/head:-translate-y-0.5 transition-transform">arrow_outward</span>
                                </div>
                                <p class="text-sm text-slate-500 font-medium">Jeep &amp; Guide assignment</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-sm font-bold <?= $unassignedCount > 0 ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-emerald-50 text-emerald-600 border border-emerald-200' ?> shrink-0">
                            <?= $unassignedCount ?> <?= $unassignedCount === 1 ? 'Pending' : 'Pending' ?>
                        </span>
                    </a>

                    <!-- List Items -->
                    <div class="space-y-2.5 pt-1">
                        <?php if (empty($unassignedSafarisList)): ?>
                            <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-100 text-center space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[20px]">verified</span>
                                </div>
                                <div class="font-bold text-sm text-slate-700">All game drives allocated!</div>
                                <p class="text-sm text-slate-400">Naturalist guides and safari jeeps are fully assigned.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach (array_slice($unassignedSafarisList, 0, 2) as $saf): ?>
                                <?php $guestCount = (int) ($saf['guest_count'] ?? 1); ?>
                                <div class="p-3.5 rounded-2xl bg-[#F8FAFC] border border-slate-100 hover:border-[#FED7AA] hover:bg-[#FFFBF5] transition-all space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="min-w-0 pr-2">
                                            <div class="font-bold text-sm sm:text-sm text-[#0F172A] truncate"><?= e($saf['package_name']) ?></div>
                                            <div class="text-sm text-slate-500 truncate"><?= e(format_date($saf['safari_date'])) ?> &middot; <?= e($saf['slot_name']) ?> Slot</div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-md text-sm font-bold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                            <?= $guestCount ?> <?= $guestCount === 1 ? 'Guest' : 'Guests' ?>
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between pt-1.5 border-t border-slate-200/60 text-sm">
                                        <span class="font-mono font-bold text-slate-600 text-sm"><?= e($saf['booking_reference']) ?></span>
                                        <a href="<?= url('/staff/safari_manager/assign/' . (int) $saf['booking_id']) ?>" class="px-3 py-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap shrink-0 ml-2">
                                            Assign Jeep &amp; Guide
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-3 mt-4 border-t border-slate-100">
                    <a href="<?= url('/staff/safari_manager') ?>" class="text-sm font-bold text-[#C2410C] hover:underline flex items-center justify-between">
                        <span class="flex items-center gap-1">
                            <span>Open Safari Operations Center</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </span>
                        <span class="text-slate-400 text-sm">Fleet &amp; Guides</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- 4. PHYSICAL GLAMPING TENTS & OCCUPANCY MATRIX (Redesigned & Crystal Clear) -->
        <!-- ========================================================================= -->
        <div data-reveal data-reveal-delay="80" class="bg-white rounded-[32px] p-6 sm:p-7 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-6">
            
            <!-- Section Header & Live Filter Tabs -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-[24px]">cottage</span>
                    </div>
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-[#0F172A]">Physical Glamping Suites &amp; Live Occupancy Matrix</h3>
                        <p class="text-sm sm:text-sm text-slate-500 font-medium mt-0.5">Real-time status of all <?= $totalTentInventory ?> luxury safari suites, in-house active guests &amp; upcoming reservations</p>
                    </div>
                </div>

                <!-- Interactive Filter Tabs -->
                <div class="flex flex-wrap items-center gap-2" id="tentFilterTabs">
                    <button type="button" data-filter="all" class="tent-filter-btn active inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold bg-[#0F172A] text-white border border-[#0F172A] shadow-xs transition-all">
                        All Suites (<?= $totalTentInventory ?>)
                    </button>
                    <button type="button" data-filter="available" class="tent-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-xs transition-all">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Ready &amp; Vacant (<?= $availableTents ?>)
                    </button>
                    <button type="button" data-filter="occupied" class="tent-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold bg-[#FFF7ED] hover:bg-orange-100 text-[#C2410C] border border-[#FED7AA] shadow-xs transition-all">
                        <span class="w-2 h-2 rounded-full bg-[#F68A1E]"></span> In-House (<?= $occupiedTents ?>)
                    </button>
                    <button type="button" data-filter="reserved" class="tent-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 shadow-xs transition-all">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Upcoming Reserved (<?= $reservedTents ?>)
                    </button>
                    <?php if ($maintenanceTents > 0): ?>
                    <button type="button" data-filter="maintenance" class="tent-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 shadow-xs transition-all">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span> Maintenance (<?= $maintenanceTents ?>)
                    </button>
                    <?php endif; ?>
                    <a href="<?= url('/admin/tents') ?>" class="text-sm font-bold text-[#C2410C] hover:underline ml-1 px-2 py-1">
                        Manage Units &rarr;
                    </a>
                </div>
            </div>

            <!-- Balanced 3-Column Responsive Grid (3x3 for 9 tents) -->
            <div data-reveal-group class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="tentCardsContainer">
                <?php $tentIdx = 0; foreach ($physicalTents as $tent): ?>
                    <?php
                    $isActiveOccupied = !empty($tent['active_booking_id']);
                    $isOccupied = ($tent['status'] ?? '') === 'occupied' || $isActiveOccupied;
                    $isReserved = !$isOccupied && !empty($tent['next_booking_id']);
                    $isMaintenance = ($tent['status'] ?? '') === 'maintenance';
                    $isAvailable = !$isOccupied && !$isReserved && !$isMaintenance;
                    
                    $cardFilterType = $isOccupied ? 'occupied' : ($isReserved ? 'reserved' : ($isMaintenance ? 'maintenance' : 'available'));
                    ?>
                    <div data-reveal data-reveal-delay="<?= ($tentIdx++ * 40) ?>" 
                         data-tent-status="<?= $cardFilterType ?>"
                         class="tent-card bg-white rounded-3xl p-5 border <?= $isOccupied ? 'border-[#FED7AA] bg-[#FFFBF5]/90 shadow-sm' : ($isReserved ? 'border-amber-200 bg-amber-50/20 shadow-xs' : ($isAvailable ? 'border-slate-200 hover:border-emerald-300 shadow-xs' : 'border-slate-200 bg-slate-50/75')) ?> hover:shadow-md transition-all duration-200 flex flex-col justify-between space-y-4">
                        
                        <!-- Top Suite Identification & Status Badge -->
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="px-3 py-1 rounded-xl <?= $isOccupied ? 'bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]' : ($isAvailable ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($isReserved ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600 border border-slate-200')) ?> font-mono font-black text-sm shadow-xs shrink-0">
                                        <?= e($tent['tent_number']) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm sm:text-base text-[#0F172A] leading-tight truncate" title="<?= e($tent['tent_type_name']) ?>">
                                            <?= e($tent['tent_type_name']) ?>
                                        </h4>
                                        <div class="text-sm font-semibold text-slate-400 mt-0.5">
                                            <span class="font-bold text-slate-600"><?= lkr((float) ($tent['base_price_per_night'] ?? 0)) ?></span><span class="font-normal text-slate-400">/night</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Badge -->
                                <?php if ($isOccupied): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E]"></span>
                                        In-House
                                    </span>
                                <?php elseif ($isReserved): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-extrabold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Reserved
                                    </span>
                                <?php elseif ($isAvailable): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Available
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-sm font-extrabold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Service
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Amenity Tags Strip -->
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-sm font-semibold bg-slate-50 text-slate-600 border border-slate-200/70">
                                    <span class="material-symbols-outlined text-[13px] text-slate-400">group</span> <?= (int) $tent['capacity'] ?> Guests
                                </span>
                                <?php if (!empty($tent['has_ac'])): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-sm font-semibold bg-slate-50 text-slate-600 border border-slate-200/70">
                                        <span class="material-symbols-outlined text-[13px] text-slate-400">ac_unit</span> AC
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($tent['has_private_pool'])): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-sm font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                        <span class="material-symbols-outlined text-[13px] text-blue-500">pool</span> Private Pool
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($tent['has_private_bath'])): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-sm font-semibold bg-slate-50 text-slate-600 border border-slate-200/70">
                                        <span class="material-symbols-outlined text-[13px] text-slate-400">shower</span> Bath
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Mid & Bottom Operational Stay Details & Direct Action -->
                        <div class="pt-3 border-t <?= $isOccupied ? 'border-[#FED7AA]/80' : ($isReserved ? 'border-amber-200/80' : 'border-slate-100') ?> space-y-2.5">
                            
                            <?php if ($isOccupied): ?>
                                <!-- In-House Active Guest Details -->
                                <div class="bg-white/80 rounded-2xl p-2.5 border border-[#FED7AA] space-y-1">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-bold text-[#0F172A] truncate max-w-[150px]"><?= e($tent['active_guest_name'] ?? 'In-House Guest') ?></span>
                                        <span class="font-mono font-bold text-[#C2410C] text-sm">#<?= e($tent['active_booking_reference'] ?? '') ?></span>
                                    </div>
                                    <?php if (!empty($tent['active_check_out'])): ?>
                                    <div class="text-sm text-slate-500 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[13px] text-[#F68A1E]">logout</span>
                                        <span>Check-out: <strong><?= date('d M Y', strtotime($tent['active_check_out'])) ?></strong></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span class="text-sm font-bold text-[#C2410C] flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E]"></span> Occupied Today
                                    </span>
                                    <?php if (!empty($tent['active_booking_id'])): ?>
                                    <a href="<?= url('/booking/' . (int) $tent['active_booking_id']) ?>" class="px-3 py-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap">
                                        View Active Stay
                                    </a>
                                    <?php else: ?>
                                    <a href="<?= url('/admin/tents/' . (int) $tent['id'] . '/edit') ?>" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-xl transition-all whitespace-nowrap">
                                        Manage
                                    </a>
                                    <?php endif; ?>
                                </div>

                            <?php elseif ($isReserved): ?>
                                <!-- Upcoming Reservation Details (Vacant Today) -->
                                <div class="bg-white/90 rounded-2xl p-2.5 border border-amber-200 space-y-1">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-bold text-[#0F172A] truncate max-w-[150px]"><?= e($tent['next_guest_name'] ?? 'Upcoming Guest') ?></span>
                                        <span class="font-mono font-bold text-amber-700 text-sm"><?= e($tent['next_booking_reference'] ?? '') ?></span>
                                    </div>
                                    <div class="text-sm text-slate-600 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[13px] text-amber-600">event</span>
                                        <span>Stay: <strong><?= date('d M', strtotime($tent['next_booking_check_in'])) ?> &ndash; <?= date('d M', strtotime($tent['next_booking_check_out'])) ?></strong></span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span class="text-sm font-bold text-slate-500">
                                        Vacant Today &middot; Next: <?= date('d M', strtotime($tent['next_booking_check_in'])) ?>
                                    </span>
                                    <a href="<?= url('/booking/' . (int) $tent['next_booking_id']) ?>" class="px-3 py-1.5 bg-white hover:bg-amber-50 text-amber-800 border border-amber-200 font-bold text-sm rounded-xl shadow-xs transition-all whitespace-nowrap">
                                        View Booking
                                    </a>
                                </div>

                            <?php elseif ($isAvailable): ?>
                                <!-- Available & Ready for Check-in / Walk-in -->
                                <div class="flex items-center justify-between py-1">
                                    <span class="text-sm font-bold text-emerald-700 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Ready for Arrival
                                    </span>
                                    <span class="text-sm text-slate-400 font-medium">Clean &amp; Prepared</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <a href="<?= url('/staff/front_office/walkin') ?>" class="text-sm font-bold text-emerald-700 hover:underline flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">add</span> Assign Walk-In
                                    </a>
                                    <a href="<?= url('/admin/tents/' . (int) $tent['id'] . '/edit') ?>" class="px-3 py-1.5 bg-slate-50 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] font-bold text-sm rounded-xl transition-all whitespace-nowrap">
                                        Edit Unit
                                    </a>
                                </div>

                            <?php else: ?>
                                <!-- Maintenance Status -->
                                <div class="flex items-center justify-between py-1">
                                    <span class="text-sm font-bold text-slate-500 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-slate-400"></span> Maintenance Mode
                                    </span>
                                    <span class="text-sm text-slate-400 font-medium">Out of Service</span>
                                </div>
                                <div class="flex items-center justify-end gap-2 pt-1">
                                    <a href="<?= url('/admin/tents/' . (int) $tent['id'] . '/edit') ?>" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-xl transition-all whitespace-nowrap">
                                        Edit Unit
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- 5. RECENT GUEST BOOKINGS FEED & FINANCIAL ANALYTICS SPLIT                 -->
        <!-- ========================================================================= -->
        <div data-reveal-group class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            
            <!-- Left: Recent Guest Bookings Stream (8 cols on xl) -->
            <div data-reveal data-reveal-delay="0" class="xl:col-span-8 bg-white rounded-[32px] p-5 sm:p-7 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h3 class="text-lg font-black text-[#0F172A]">Recent Guest Bookings Stream</h3>
                        <p class="text-sm sm:text-sm text-slate-500 font-medium">Live reservation feed across all accommodations &amp; safari excursions</p>
                    </div>
                    <a href="<?= url('/admin/bookings') ?>" class="text-sm font-bold text-[#C2410C] hover:underline">
                        View All Bookings (<?= $totalBookingsCount ?>) &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-100">
                    <table class="w-full text-sm border-collapse">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-sm font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-3.5 py-3 text-left">Booking Ref</th>
                                <th class="px-3.5 py-3 text-left">Guest Name</th>
                                <th class="px-3.5 py-3 text-left">Tent Allocated</th>
                                <th class="px-3.5 py-3 text-left">Stay Dates</th>
                                <th class="px-3.5 py-3 text-right">Total Amount</th>
                                <th class="px-3.5 py-3 text-center">Status</th>
                                <th class="px-3.5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php if (empty($recentBookings)): ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400 text-sm">No bookings found in database.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentBookings as $b): ?>
                                    <tr class="hover:bg-[#FFFBF5] transition-colors">
                                        <td class="px-3.5 py-3 whitespace-nowrap">
                                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="font-mono font-bold text-[#C2410C] hover:underline bg-[#FFF7ED] px-2.5 py-1 rounded-lg border border-[#FED7AA]/60 text-sm inline-block">
                                                <?= e($b['booking_reference']) ?>
                                            </a>
                                        </td>
                                        <td class="px-3.5 py-3">
                                            <div class="font-bold text-sm sm:text-sm text-[#0F172A] truncate max-w-[130px] sm:max-w-[170px]" title="<?= e($b['full_name']) ?>">
                                                <?= e($b['full_name']) ?>
                                            </div>
                                            <div class="text-sm text-slate-400 truncate max-w-[130px] sm:max-w-[170px]" title="<?= e($b['email']) ?>">
                                                <?= e($b['email']) ?>
                                            </div>
                                        </td>
                                        <td class="px-3.5 py-3">
                                            <div class="font-bold text-sm sm:text-sm text-[#0F172A] whitespace-nowrap">
                                                Tent <?= e($b['tent_number']) ?>
                                            </div>
                                            <div class="text-sm text-slate-400 truncate max-w-[110px] sm:max-w-[140px]" title="<?= e($b['tent_type_name']) ?>">
                                                <?= e($b['tent_type_name']) ?>
                                            </div>
                                        </td>
                                        <td class="px-3.5 py-3 text-sm font-semibold text-slate-600 whitespace-nowrap">
                                            <?= date('d M', strtotime($b['check_in'])) ?> &ndash; <?= date('d M Y', strtotime($b['check_out'])) ?>
                                        </td>
                                        <td class="px-3.5 py-3 text-right whitespace-nowrap">
                                            <?php if ((float) $b['total_amount'] > 0): ?>
                                                <span class="font-black text-sm sm:text-sm text-[#0F172A]"><?= lkr((float) $b['total_amount']) ?></span>
                                            <?php else: ?>
                                                <span class="text-slate-400 text-sm font-medium">Pending Quote</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3.5 py-3 text-center whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm border whitespace-nowrap <?= $statusBadgeClasses((string) $b['status']) ?>">
                                                <?= e(ucwords(str_replace('_', ' ', (string) $b['status']))) ?>
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-3 text-right whitespace-nowrap">
                                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-colors inline-block">
                                                Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Financial Trends & Executive Management Hub (4 cols on xl) -->
            <div data-reveal data-reveal-delay="180" class="xl:col-span-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-1 gap-6">
                
                <!-- Chart Container Card -->
                <div class="bg-white rounded-[32px] p-6 shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-black text-[#0F172A]">Revenue Collections</h3>
                            <p class="text-sm text-slate-500 font-medium">Verified cashflow (Last 6 Months)</p>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">bar_chart</span>
                        </div>
                    </div>

                    <div class="h-52 relative">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>

                <!-- Admin Management Quick Center (Deep Charcoal Slate Card) -->
                <div class="bg-[#0F172A] text-white rounded-[32px] p-6 shadow-xl shadow-slate-900/10 space-y-4 relative overflow-hidden border border-slate-800">
                    <div class="relative z-10 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-base font-black">Management Hub</h4>
                            <span class="px-2 py-0.5 rounded-full text-sm font-bold bg-[#F68A1E]/20 text-[#F68A1E] border border-[#F68A1E]/40">Admin Tools</span>
                        </div>
                        <p class="text-sm text-slate-400 font-medium">Direct shortcuts to configure resort modules &amp; team access</p>

                        <div class="grid grid-cols-2 gap-2.5 pt-2 text-sm font-bold">
                            <a href="<?= url('/admin/tent-types') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">holiday_village</span>
                                <span class="truncate">Tent Types</span>
                            </a>
                            <a href="<?= url('/admin/safari-packages') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">directions_car</span>
                                <span class="truncate">Safari Tours</span>
                            </a>
                            <a href="<?= url('/admin/meal-plans') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">restaurant</span>
                                <span class="truncate">Meal Plans</span>
                            </a>
                            <a href="<?= url('/admin/promotions') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">loyalty</span>
                                <span class="truncate">Promo Vouchers</span>
                            </a>
                            <a href="<?= url('/admin/users') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">group</span>
                                <span class="truncate">Team &amp; Roles</span>
                            </a>
                            <a href="<?= url('/admin/settings') ?>" class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/60 flex items-center gap-2 transition-all group">
                                <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">settings</span>
                                <span class="truncate">System Config</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<!-- Interactive Client-side Filter for Tents Matrix -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var filterButtons = document.querySelectorAll('#tentFilterTabs .tent-filter-btn');
    var tentCards = document.querySelectorAll('#tentCardsContainer .tent-card');

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = this.getAttribute('data-filter');

            // Toggle active styling
            filterButtons.forEach(function (b) {
                b.classList.remove('active', 'bg-[#0F172A]', 'text-white', 'border-[#0F172A]');
                if (b.getAttribute('data-filter') === 'all') {
                    b.classList.add('bg-white', 'text-slate-700', 'border-[#E2E8F0]');
                }
            });

            this.classList.remove('bg-white', 'text-slate-700', 'border-[#E2E8F0]');
            this.classList.add('active', 'bg-[#0F172A]', 'text-white', 'border-[#0F172A]');

            // Filter cards
            tentCards.forEach(function (card) {
                var cardStatus = card.getAttribute('data-tent-status');
                if (filter === 'all' || cardStatus === filter) {
                    card.style.display = 'flex';
                    card.style.opacity = '1';
                } else {
                    card.style.display = 'none';
                    card.style.opacity = '0';
                }
            });
        });
    });
});
</script>

<!-- Chart.js initialization script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('performanceChart');
    if (!ctx) return;

    var chartData = <?= json_encode($monthlyRevenue ?? []) ?>;
    var labels = chartData.map(function(item) { return item.label || item.month || ''; });
    var revenues = chartData.map(function(item) { return parseFloat(item.total || item.revenue || 0); });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Verified Revenue (LKR)',
                    data: revenues,
                    backgroundColor: '#F68A1E',
                    hoverBackgroundColor: '#E57B10',
                    borderRadius: 8,
                    barPercentage: 0.5,
                    categoryPercentage: 0.7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'LKR ' + Number(context.raw).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94A3B8', font: { size: 11, weight: '600' } }
                },
                y: {
                    grid: { color: '#F1F5F9' },
                    ticks: {
                        color: '#94A3B8',
                        font: { size: 10 },
                        maxTicksLimit: 5,
                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                            if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                            return value;
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>