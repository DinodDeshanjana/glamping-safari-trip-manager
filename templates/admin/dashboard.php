<?php
/**
 * Admin Dashboard — Modern Luxury Resort Operations Console
 * Primary Brand Colors: Sunset Amber/Orange (#F68A1E), Charcoal Slate (#0F172A), Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';

$statusBadgeClasses = static function (string $status): string {
    $map = [
        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80 font-bold',
        'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200/80 font-bold',
        'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA] font-bold',
        'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200/80 font-bold',
        'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200/80 font-bold',
        'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200/80 font-bold',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/80 font-bold',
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

<div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6 bg-[#F8FAFC]">

    <!-- 1. Executive Greeting & Operations Control Strip -->
    <div data-reveal class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 bg-white rounded-3xl p-5 sm:p-6 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-[#F68A1E] text-white flex items-center justify-center shadow-lg shadow-orange-500/25 shrink-0">
                <span class="material-symbols-outlined text-[26px]">cabin</span>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Resort Operations Center</h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live System
                    </span>
                </div>
                <p class="text-xs font-semibold text-slate-400 mt-1 flex items-center gap-2 truncate">
                    <span><?= e(format_date(date('Y-m-d'))) ?></span>
                    <span>&bull;</span>
                    <span>Yala Glamping &amp; Safari Luxury Management</span>
                </p>
            </div>
        </div>

        <!-- Quick Action Launchers -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="<?= url('/admin/seasonal-pricing') ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs border border-slate-200/80 hover:border-[#FED7AA] transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">event_repeat</span>
                <span>Seasonal Pricing</span>
            </a>
            <a href="<?= url('/admin/payments') ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs border border-slate-200/80 hover:border-[#FED7AA] transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">receipt_long</span>
                <span>Payments Queue</span>
                <?php if ($staleCount > 0): ?>
                    <span class="px-1.5 py-0.5 text-[10px] font-black rounded-full bg-amber-500 text-white"><?= $staleCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= url('/staff/operations_coordinator') ?>"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F8FAFC] hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 font-bold text-xs border border-slate-200/80 hover:border-emerald-200 transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[18px] text-emerald-600">explore</span>
                <span>Safari Dispatch</span>
            </a>
            <a href="<?= url('/staff/front_office/walkin') ?>"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span>+ New Walk-In</span>
            </a>
        </div>
    </div>

    <!-- 2. High-Impact Performance KPI Metric Cards (Interactive) -->
    <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        
        <!-- Total Net Verified Revenue -->
        <a href="<?= url('/admin/payments') ?>" data-reveal
           class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 hover:border-orange-200 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#F68A1E] to-[#FB923C]"></div>
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-black tracking-wider text-slate-400 uppercase">Total Verified Revenue</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-2 truncate" title="<?= lkr($totalRevenueVal) ?>">
                            <?= lkr($totalRevenueVal) ?>
                        </h3>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-[#F68A1E] group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200/60">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                    <span><?= $revenueGrowthPercent !== null ? (($revenueGrowthPercent >= 0 ? '+' : '') . $revenueGrowthPercent . '% vs last mo') : 'Verified Ledger' ?></span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400 font-bold group-hover:text-[#C2410C] transition-colors">
                <span>View Payment Ledger</span>
                <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
        </a>

        <!-- Monthly Cashflow -->
        <a href="#performanceChart" onclick="var el=document.getElementById('performanceChart'); if(el){ el.scrollIntoView({behavior:'smooth'}); return false; }" data-reveal data-reveal-delay="60"
           class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 hover:border-sky-200 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-400 to-blue-500"></div>
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-black tracking-wider text-slate-400 uppercase">Monthly Cashflow</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-2 truncate" title="<?= lkr($currentMonthRevVal) ?>">
                            <?= lkr($currentMonthRevVal) ?>
                        </h3>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-sky-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[22px]">payments</span>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-sky-700 bg-sky-50 px-2.5 py-1 rounded-full border border-sky-200/60">
                    <span class="material-symbols-outlined text-[14px]">calendar_month</span>
                    <span><?= date('F Y') ?> Revenue</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400 font-bold group-hover:text-sky-700 transition-colors">
                <span>View Monthly Analytics</span>
                <span class="material-symbols-outlined text-[16px] group-hover:translate-y-0.5 transition-transform">arrow_downward</span>
            </div>
        </a>

        <!-- Total Reservations -->
        <a href="<?= url('/admin/bookings') ?>" data-reveal data-reveal-delay="120"
           class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 hover:border-emerald-200 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-500"></div>
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-black tracking-wider text-slate-400 uppercase">Total Reservations</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-2">
                            <?= $totalBookingsCount ?>
                        </h3>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-1.5 text-xs font-bold">
                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/60"><?= $confirmedBookingsCount ?> Confirmed</span>
                    <span class="text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200/60"><?= (int) ($stats['payment_pending'] ?? 0) ?> Pending</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400 font-bold group-hover:text-emerald-700 transition-colors">
                <span>Manage All Bookings</span>
                <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </div>
        </a>

        <!-- Occupancy Rate -->
        <a href="#tentCardsContainer" onclick="var el=document.getElementById('tentCardsContainer'); if(el){ el.scrollIntoView({behavior:'smooth'}); return false; }" data-reveal data-reveal-delay="180"
           class="group relative bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] hover:shadow-xl hover:-translate-y-1 hover:border-violet-200 transition-all duration-300 overflow-hidden flex flex-col justify-between cursor-pointer">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-violet-400 to-indigo-500"></div>
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-black tracking-wider text-slate-400 uppercase">Suite Occupancy</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display mt-2">
                            <?= $occupancyRate ?>%
                        </h3>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-violet-50 text-violet-600 border border-violet-200/60 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white transition-all">
                        <span class="material-symbols-outlined text-[22px]">hotel</span>
                    </div>
                </div>
                <div class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-violet-700 bg-violet-50 px-2.5 py-1 rounded-full border border-violet-200/60">
                    <span><?= $availableTents ?> of <?= $totalTentInventory ?> Suites Ready</span>
                </div>
                <!-- Occupancy Progress Bar -->
                <div class="mt-3.5 h-2 bg-slate-100 rounded-full overflow-hidden flex gap-0.5">
                    <div class="h-full bg-gradient-to-r from-[#F68A1E] to-[#EA580C] rounded-full transition-all" style="width: <?= max(0, min(100, (float) $occupancyRate)) ?>%"></div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400 font-bold group-hover:text-violet-700 transition-colors">
                <span>Inspect Suites Matrix</span>
                <span class="material-symbols-outlined text-[16px] group-hover:translate-y-0.5 transition-transform">arrow_downward</span>
            </div>
        </a>

    </div>

    <!-- 3. Real-Time Operations Dispatch Hub (3 Executive Action Cards) -->
    <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">
        
        <!-- Guest Flow Desk -->
        <div data-reveal class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">luggage</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A] font-display">Guest Flow Today</h3>
                            <p class="text-[11px] font-medium text-slate-400"><?= date('l, d M Y') ?></p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                        <?= $arrivalsCount ?> In &bull; <?= $departuresCount ?> Out
                    </span>
                </div>

                <div class="mt-4 space-y-2.5">
                    <?php if (empty($arrivalsToday) && empty($departuresToday)): ?>
                        <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                            <span class="material-symbols-outlined text-slate-300 text-[32px] block mb-1">task_alt</span>
                            <p class="text-xs font-bold text-slate-600">All caught up for today</p>
                            <p class="text-[11px] text-slate-400">No pending check-ins or check-outs scheduled</p>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($arrivalsToday ?? [], 0, 2) as $arr): ?>
                            <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 border border-slate-200/70 transition-colors">
                                <div class="min-w-0 flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 font-black text-xs flex items-center justify-center shrink-0 border border-emerald-200">
                                        IN
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($arr['full_name']) ?></p>
                                        <p class="text-[11px] text-slate-500 font-medium">Suite <?= e($arr['tent_number']) ?> &bull; <?= e($arr['booking_reference']) ?></p>
                                    </div>
                                </div>
                                <a href="<?= url('/staff/front_office/check_in/' . (int) $arr['id']) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold transition-all shrink-0">
                                    Check In
                                </a>
                            </div>
                        <?php endforeach; ?>
                        <?php foreach (array_slice($departuresToday ?? [], 0, 2) as $dep): ?>
                            <div class="flex items-center justify-between p-3 rounded-2xl bg-[#F8FAFC] hover:bg-amber-50/60 border border-slate-200/70 transition-colors">
                                <div class="min-w-0 flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 font-black text-xs flex items-center justify-center shrink-0 border border-amber-200">
                                        OUT
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($dep['full_name']) ?></p>
                                        <p class="text-[11px] text-slate-500 font-medium">Suite <?= e($dep['tent_number']) ?> &bull; <?= e($dep['booking_reference']) ?></p>
                                    </div>
                                </div>
                                <a href="<?= url('/staff/front_office/check_out/' . (int) $dep['id']) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition-all shrink-0">
                                    Check Out
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="<?= url('/staff/front_office') ?>" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] inline-flex items-center gap-1.5 hover:underline">
                    <span>Open Front Office Operations</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Payment Slip Verification Queue -->
        <div data-reveal data-reveal-delay="70" class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A] font-display">Payment Slips Queue</h3>
                            <p class="text-[11px] font-medium text-slate-400">Finance Verification</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= $pendingSlipsCount > 0 ? 'bg-orange-50 text-orange-700 border border-orange-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                        <?= $pendingSlipsCount ?> Pending
                    </span>
                </div>

                <div class="mt-4 space-y-2.5">
                    <?php if (empty($pendingSlips)): ?>
                        <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                            <span class="material-symbols-outlined text-emerald-400 text-[32px] block mb-1">verified_user</span>
                            <p class="text-xs font-bold text-slate-600">All slips verified</p>
                            <p class="text-[11px] text-slate-400">No bank transfer slips waiting in queue</p>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($pendingSlips, 0, 3) as $slip): ?>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 border border-slate-200/70 flex items-center justify-between gap-2.5 transition-colors">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-[#0F172A] truncate"><?= e($slip['full_name']) ?></p>
                                    <p class="text-[11px] font-mono font-bold text-[#C2410C] mt-0.5">
                                        <?= e($slip['booking_reference']) ?> &bull; <?= lkr((float) $slip['amount']) ?>
                                    </p>
                                </div>
                                <a href="<?= url('/staff/finance/booking/' . (int) $slip['booking_id']) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white text-xs font-bold transition-all shrink-0 shadow-2xs">
                                    Review
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="<?= url('/staff/finance/pending') ?>" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] inline-flex items-center gap-1.5 hover:underline">
                    <span>Open Finance Desk</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Safari Game Drive Dispatch -->
        <div data-reveal data-reveal-delay="140" class="bg-white rounded-3xl p-5 sm:p-6 border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">explore</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#0F172A] font-display">Safari Dispatch</h3>
                            <p class="text-[11px] font-medium text-slate-400">Jeep &amp; Ranger Allocation</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= $unassignedCount > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                        <?= $unassignedCount ?> Unassigned
                    </span>
                </div>

                <div class="mt-4 space-y-2.5">
                    <?php if (empty($unassignedSafarisList)): ?>
                        <div class="py-8 text-center rounded-2xl bg-[#F8FAFC] border border-slate-100">
                            <span class="material-symbols-outlined text-emerald-400 text-[32px] block mb-1">check_circle</span>
                            <p class="text-xs font-bold text-slate-600">All safaris allocated</p>
                            <p class="text-[11px] text-slate-400">Jeeps and naturalist guides are assigned</p>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($unassignedSafarisList, 0, 2) as $saf): ?>
                            <div class="p-3 rounded-2xl bg-[#F8FAFC] hover:bg-emerald-50/60 border border-slate-200/70 space-y-1.5 transition-colors">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#0F172A] truncate"><?= e($saf['package_name']) ?></span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                        <?= (int) ($saf['guest_count'] ?? 1) ?> Guests
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium">
                                    <?= e(format_date($saf['safari_date'])) ?> &bull; <?= e($saf['slot_name']) ?>
                                </div>
                                <a href="<?= url('/staff/operations_coordinator/assign/' . (int) $saf['booking_id']) ?>"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-2xs">
                                    <span>Assign Jeep &amp; Guide</span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="<?= url('/staff/operations_coordinator') ?>" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1.5 hover:underline">
                    <span>Open Safari Dispatch Center</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        </div>

    </div>

    <!-- 4. Interactive Glamping Suites & Occupancy Matrix -->
    <div data-reveal class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] p-5 sm:p-6 space-y-5">
        
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[22px]">cottage</span>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0F172A] font-display">Glamping Suites &amp; Live Rack</h2>
                    <p class="text-xs font-semibold text-slate-400">
                        <?= $totalTentInventory ?> Suites &bull; <span class="text-emerald-600 font-bold"><?= $availableTents ?> Available</span> &bull; <span class="text-[#C2410C] font-bold"><?= $occupiedTents ?> In-House</span>
                    </p>
                </div>
            </div>

            <!-- Segmented Filter Control -->
            <div class="flex flex-wrap items-center gap-2" id="tentFilterTabs">
                <button type="button" data-filter="all"
                        class="tent-filter-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#0F172A] text-white shadow-xs">
                    All Suites (<?= $totalTentInventory ?>)
                </button>
                <button type="button" data-filter="available"
                        class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200/80">
                    Available (<?= $availableTents ?>)
                </button>
                <button type="button" data-filter="occupied"
                        class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED] border border-slate-200/80">
                    In-House (<?= $occupiedTents ?>)
                </button>
                <button type="button" data-filter="reserved"
                        class="tent-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-[#F8FAFC] text-slate-600 hover:text-amber-800 hover:bg-amber-50 border border-slate-200/80">
                    Reserved (<?= $reservedTents ?>)
                </button>
                <a href="<?= url('/admin/tents') ?>" class="px-3.5 py-2 text-xs font-bold text-[#C2410C] hover:underline inline-flex items-center gap-1">
                    <span>Manage Inventory &rarr;</span>
                </a>
            </div>
        </div>

        <!-- Suite Cards Grid -->
        <div data-reveal-group class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="tentCardsContainer">
            <?php $tentIdx = 0; foreach ($physicalTents as $tent): ?>
                <?php
                $isActiveOccupied = !empty($tent['active_booking_id']);
                $isOccupied = ($tent['status'] ?? '') === 'occupied' || $isActiveOccupied;
                $isReserved = !$isOccupied && !empty($tent['next_booking_id']);
                $isMaintenance = ($tent['status'] ?? '') === 'maintenance';
                $isAvailable = !$isOccupied && !$isReserved && !$isMaintenance;
                $cardFilterType = $isOccupied ? 'occupied' : ($isReserved ? 'reserved' : ($isMaintenance ? 'maintenance' : 'available'));
                ?>
                <div data-reveal data-reveal-delay="<?= ($tentIdx++ * 20) ?>" data-tent-status="<?= $cardFilterType ?>"
                     class="tent-card rounded-2xl p-4 border flex flex-col justify-between gap-3.5 transition-all hover:shadow-md <?= $isOccupied ? 'bg-[#FFFBF5] border-orange-200' : ($isReserved ? 'bg-amber-50/30 border-amber-200' : ($isAvailable ? 'bg-white border-slate-200/80 hover:border-emerald-300' : 'bg-slate-50 border-slate-200')) ?>">
                    
                    <div>
                        <!-- Header Row: Tent Number + Type + Status Badge -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="px-2.5 py-1 rounded-xl font-mono font-black text-xs border shadow-2xs <?= $isOccupied ? 'bg-white text-[#C2410C] border-orange-200' : ($isAvailable ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-white text-slate-700 border-slate-200') ?>">
                                    <?= e($tent['tent_number']) ?>
                                </span>
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-bold text-[#0F172A] truncate"><?= e($tent['tent_type_name']) ?></h4>
                                    <p class="text-[11px] font-semibold text-slate-400"><?= lkr((float) ($tent['base_price_per_night'] ?? 0)) ?> / night</p>
                                </div>
                            </div>

                            <?php if ($isOccupied): ?>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] shadow-2xs shrink-0">In-House</span>
                            <?php elseif ($isReserved): ?>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 shadow-2xs shrink-0">Reserved</span>
                            <?php elseif ($isAvailable): ?>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-2xs shrink-0">Available</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-200 text-slate-600 shrink-0">Service</span>
                            <?php endif; ?>
                        </div>

                        <!-- Amenities Pills -->
                        <div class="flex flex-wrap items-center gap-1.5 mt-3">
                            <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                <?= (int) $tent['capacity'] ?> Guests
                            </span>
                            <?php if (!empty($tent['has_ac'])): ?>
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200/80">AC</span>
                            <?php endif; ?>
                            <?php if (!empty($tent['has_private_pool'])): ?>
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">Plunge Pool</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Stay Info & Action Row -->
                    <div class="pt-3 border-t <?= $isOccupied ? 'border-orange-200/70' : 'border-slate-100' ?> flex items-center justify-between gap-2 text-xs">
                        <?php if ($isOccupied): ?>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold text-[#0F172A] truncate">
                                    <?= !empty($tent['active_guest_name']) ? e($tent['active_guest_name']) : 'In-House Resident' ?>
                                </div>
                                <div class="text-[11px] text-slate-400 font-mono">
                                    <?= !empty($tent['active_booking_reference']) ? e($tent['active_booking_reference']) : 'Stay Active' ?>
                                </div>
                            </div>
                            <?php if (!empty($tent['active_booking_id'])): ?>
                                <a href="<?= url('/booking/' . (int) $tent['active_booking_id']) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-[#F68A1E] hover:bg-[#EA580C] text-white font-bold text-xs transition-all shadow-2xs shrink-0 inline-flex items-center gap-1">
                                    <span>View</span>
                                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                </a>
                            <?php else: ?>
                                <a href="<?= url('/admin/bookings') ?>"
                                   class="px-3 py-1.5 rounded-xl bg-[#FFF7ED] hover:bg-orange-100 text-[#C2410C] border border-[#FED7AA] font-bold text-xs transition-all shrink-0">
                                    Manage
                                </a>
                            <?php endif; ?>
                        <?php elseif ($isReserved): ?>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold text-[#0F172A] truncate">
                                    <?= !empty($tent['next_guest_name']) ? e($tent['next_guest_name']) : 'Upcoming Booking' ?>
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    <?= !empty($tent['next_booking_check_in']) ? e(date('d M', strtotime($tent['next_booking_check_in']))) : '' ?>
                                </div>
                            </div>
                            <a href="<?= !empty($tent['next_booking_id']) ? url('/booking/' . (int) $tent['next_booking_id']) : url('/admin/bookings') ?>"
                               class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs transition-all shadow-2xs shrink-0">
                                View
                            </a>
                        <?php elseif ($isAvailable): ?>
                            <div class="flex items-center gap-1.5 text-emerald-700 font-bold min-w-0">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                <span class="truncate">Ready for check-in</span>
                            </div>
                            <a href="<?= url('/staff/front_office/walkin') ?>"
                               class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-all shadow-2xs shrink-0">
                                Assign
                            </a>
                        <?php else: ?>
                            <span class="text-slate-500 font-bold text-[11px]">Under Maintenance</span>
                            <a href="<?= url('/admin/tents') ?>"
                               class="px-3 py-1.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-all shrink-0">
                                Manage
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. Financial Analytics & Recent Reservations Live Feed -->
    <div data-reveal-group class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        
        <!-- Recent Bookings Table (Col 8) -->
        <div data-reveal class="xl:col-span-8 bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-black text-[#0F172A] font-display">Recent Bookings Stream</h3>
                    <p class="text-xs text-slate-400">Live reservation transactions &amp; stays</p>
                </div>
                <a href="<?= url('/admin/bookings') ?>" class="text-xs font-bold text-[#C2410C] hover:text-[#EA580C] hover:underline inline-flex items-center gap-1">
                    <span>View all (<?= $totalBookingsCount ?>)</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-xs border-collapse min-w-[720px] lg:min-w-0">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="px-4 py-3 text-left">Reference</th>
                            <th class="px-4 py-3 text-left">Guest</th>
                            <th class="px-4 py-3 text-left">Suite</th>
                            <th class="px-4 py-3 text-left">Stay Dates</th>
                            <th class="px-4 py-3 text-right">Total Price</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <?php foreach ($recentBookings as $b): ?>
                            <tr class="hover:bg-[#FFF7ED]/40 transition-colors">
                                <td class="px-4 py-3.5">
                                    <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                       class="font-mono font-bold text-[#C2410C] bg-[#FFF7ED] px-2.5 py-1 rounded-lg border border-[#FED7AA] hover:bg-[#FED7AA]/50 transition-colors">
                                        <?= e($b['booking_reference']) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-[#0F172A] truncate max-w-[140px]"><?= e($b['full_name']) ?></div>
                                    <div class="text-[11px] text-slate-400 truncate max-w-[140px]"><?= e($b['email']) ?></div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-[#0F172A]">Suite <?= e($b['tent_number']) ?></div>
                                    <div class="text-[11px] text-slate-400"><?= e($b['tent_type_name']) ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">
                                    <?= date('d M', strtotime($b['check_in'])) ?> &rarr; <?= date('d M', strtotime($b['check_out'])) ?>
                                </td>
                                <td class="px-4 py-3.5 text-right font-black text-[#0F172A]">
                                    <?= lkr((float) $b['total_amount']) ?>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] border <?= $statusBadgeClasses((string) $b['status']) ?>">
                                        <?= e(str_replace('_', ' ', (string) $b['status'])) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="<?= url('/booking/' . (int) $b['id']) ?>"
                                       class="px-3 py-1.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white text-[11px] font-bold transition-all shadow-2xs">
                                        Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics & Management Launchpad (Col 4) -->
        <div data-reveal data-reveal-delay="100" class="xl:col-span-4 space-y-5">
            
            <!-- Revenue Performance Bar Chart -->
            <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-[0_8px_30px_rgba(15,23,42,0.03)] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-[#0F172A] font-display">Revenue Analytics</h3>
                        <p class="text-xs text-slate-400">Verified cashflow — last 6 months</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs">
                        <span class="material-symbols-outlined text-[20px]">bar_chart</span>
                    </div>
                </div>
                <div class="h-48 relative">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>

            <!-- Resort Management Launchpad Bento -->
            <div class="bg-[#0F172A] text-white rounded-3xl p-5 sm:p-6 border border-slate-800 shadow-xl space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-black font-display">Management Hub</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Quick resort inventory &amp; system modules</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-500 text-[22px]">grid_view</span>
                </div>
                
                <div class="grid grid-cols-2 gap-2.5 text-xs font-bold">
                    <a href="<?= url('/admin/tent-types') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">holiday_village</span>
                        <span>Tent Types</span>
                    </a>
                    <a href="<?= url('/admin/safari-packages') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">pets</span>
                        <span>Safari Tours</span>
                    </a>
                    <a href="<?= url('/admin/meal-plans') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">restaurant</span>
                        <span>Meal Plans</span>
                    </a>
                    <a href="<?= url('/admin/promotions') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">loyalty</span>
                        <span>Promotions</span>
                    </a>
                    <a href="<?= url('/admin/users') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">group</span>
                        <span>Staff &amp; Roles</span>
                    </a>
                    <a href="<?= url('/admin/settings') ?>"
                       class="p-3 bg-slate-800/80 hover:bg-[#F68A1E] rounded-2xl border border-slate-700/80 flex items-center gap-2.5 transition-all group">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E] group-hover:text-white transition-colors">settings</span>
                        <span>System Config</span>
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Interactive Tab Script for Suites Rack -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var btns = document.querySelectorAll('#tentFilterTabs .tent-filter-btn');
    var cards = document.querySelectorAll('#tentCardsContainer .tent-card');
    btns.forEach(function (b) {
        b.addEventListener('click', function () {
            var f = this.getAttribute('data-filter');
            btns.forEach(function (x) {
                x.classList.remove('bg-[#0F172A]', 'text-white', 'shadow-xs');
                x.classList.add('bg-[#F8FAFC]', 'text-slate-600');
            });
            this.classList.remove('bg-[#F8FAFC]', 'text-slate-600');
            this.classList.add('bg-[#0F172A]', 'text-white', 'shadow-xs');
            cards.forEach(function (c) {
                var s = c.getAttribute('data-tent-status');
                c.style.display = (f === 'all' || s === f) ? 'flex' : 'none';
            });
        });
    });
});
</script>

<!-- Chart.js Revenue Analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('performanceChart');
    if (!ctx) return;
    var data = <?= json_encode($monthlyRevenue ?? []) ?>;
    var labels = data.map(function (i) { return i.label || i.month || ''; });
    var vals = data.map(function (i) { return parseFloat(i.total || i.revenue || 0); });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue',
                data: vals,
                backgroundColor: '#F68A1E',
                hoverBackgroundColor: '#EA580C',
                borderRadius: 10,
                barPercentage: 0.52
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12, weight: '600' },
                    padding: 10,
                    cornerRadius: 10,
                    callbacks: {
                        label: function (c) {
                            return 'LKR ' + Number(c.raw).toLocaleString('en-US', { minimumFractionDigits: 2 });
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
                        font: { size: 10, weight: '500' },
                        maxTicksLimit: 5,
                        callback: function (v) {
                            if (v >= 1e6) return (v / 1e6).toFixed(1) + 'M';
                            if (v >= 1e3) return (v / 1e3).toFixed(0) + 'k';
                            return v;
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
