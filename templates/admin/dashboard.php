<?php
/**
 * Modern Premium Admin Dashboard
 * Web-Based Glamping and Wildlife Safari Trip Management System
 * Perfectly matched with live website theme: Charcoal (#181514), Creamy Gold (#F6DE95), Safari Terracotta (#C86D44), and Sand Surface (#FAF7F2)
 */
include __DIR__ . '/../layouts/header.php';

// Helper for status badge styling matching live website palette
$statusBadgeClasses = static function (string $status): string {
    return match ($status) {
        'confirmed', 'checked_in' => 'bg-emerald-50 text-emerald-900 border-emerald-200/90',
        'payment_verified' => 'bg-[#FAF7F2] text-[#181514] border-[#E2D9CB] font-bold',
        'payment_slip_uploaded' => 'bg-[#FDF6F2] text-[#8C4A28] border-[#F5D6C7] font-bold',
        'payment_pending', 'pre_booking' => 'bg-amber-50 text-amber-900 border-[#F6DE95] font-bold',
        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/90',
        'checked_out', 'completed' => 'bg-stone-100 text-stone-700 border-stone-200/90',
        default => 'bg-[#FAF7F2] text-stone-700 border-[#E2D9CB]',
    };
};

$totalTentInventory = (int) ($tentCount ?? 0);
$availableTents = (int) ($tentStatusCounts['available'] ?? 0);
$occupiedTents = (int) ($tentStatusCounts['occupied'] ?? 0);
$maintenanceTents = (int) ($tentStatusCounts['maintenance'] ?? 0);

$availablePct = $totalTentInventory > 0 ? round(($availableTents / $totalTentInventory) * 100, 1) : 0;
$occupiedPct = $totalTentInventory > 0 ? round(($occupiedTents / $totalTentInventory) * 100, 1) : 0;
$maintenancePct = $totalTentInventory > 0 ? round(($maintenanceTents / $totalTentInventory) * 100, 1) : 0;
?>

<div class="min-h-screen bg-[#FAF7F2] pb-16 pt-6 text-[#1C1917]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- ================================================================= -->
        <!-- 1. Header Banner (Compact, Sleek Charcoal & Gold Luxury Strip)    -->
        <!-- ================================================================= -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gradient-to-r from-[#181514] via-[#24201E] to-[#181514] text-white py-4 px-6 sm:px-7 rounded-2xl shadow-md relative overflow-hidden border border-[#2E2825]">
            <!-- Decorative Ambient Glow -->
            <div class="absolute -top-16 -right-16 w-56 h-56 bg-[#F6DE95]/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-wrap items-center gap-3">
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight font-display text-white">
                    Administrator Command Center
                </h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-white/10 text-[#F6DE95] text-[11px] font-bold border border-[#F6DE95]/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F6DE95] animate-pulse"></span>
                    <?= e(date('D, d M Y', strtotime($today ?? date('Y-m-d')))) ?>
                </span>
            </div>

            <div class="relative z-10 flex items-center gap-2.5 shrink-0">
                <a href="<?= url('/admin/bookings') ?>"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F6DE95] hover:bg-[#EBD074] text-[#181514] text-xs font-extrabold shadow-sm hover:scale-105 active:scale-95 transition-all">
                    <svg class="w-3.5 h-3.5 text-[#181514]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                    </svg>
                    Manage Bookings
                </a>
                <a href="<?= url('/admin/payments') ?>"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/20 backdrop-blur-md transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Payment Overrides
                    <?php if (($pendingStalePaymentsCount ?? 0) > 0): ?>
                        <span class="w-2 h-2 rounded-full bg-[#C86D44] animate-ping"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- 2. Top Row: 4 Premium KPI Stat Cards                              -->
        <!-- ================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            
            <!-- Card 1: Total Revenue -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md hover:border-[#F6DE95] transition-all duration-200 relative group">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#78716C]">Total Revenue</span>
                    <div class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#E2D9CB] flex items-center justify-center text-[#8C4A28] group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#181514] tracking-tight font-display">
                        <?= lkr($stats['revenue'] ?? 0) ?>
                    </p>
                </div>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <?php if ($revenueGrowthPercent !== null): ?>
                        <?php if ($revenueGrowthPercent >= 0): ?>
                            <span class="inline-flex items-center gap-1 font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                                </svg>
                                +<?= $revenueGrowthPercent ?>%
                            </span>
                            <span class="text-stone-500 font-medium">vs last month</span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 font-bold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6 9 12.75l4.286-4.286a11.948 11.948 0 0 1 4.306 6.43l.776 2.898m0 0 3.182-5.511m-3.182 5.51-5.511-3.181" />
                                </svg>
                                <?= $revenueGrowthPercent ?>%
                            </span>
                            <span class="text-stone-500 font-medium">vs last month</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-stone-500">Current mo: <strong class="text-[#181514] font-semibold"><?= lkr($currentMonthRevenue ?? 0) ?></strong></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card 2: Total Bookings -->
            <div class="bg-white rounded-3xl p-6 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md hover:border-[#F6DE95] transition-all duration-200 relative group">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#78716C]">Total Bookings</span>
                    <div class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#E2D9CB] flex items-center justify-center text-[#181514] group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#181514] tracking-tight font-display">
                        <?= (int) ($stats['total_bookings'] ?? 0) ?>
                    </p>
                </div>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        <?= (int) ($stats['confirmed'] ?? 0) ?> Confirmed
                    </span>
                    <span class="text-stone-500 font-medium">&bull; <?= (int) ($stats['slips_uploaded'] ?? 0) ?> Slips</span>
                </div>
            </div>

            <!-- Card 3: Pending Verifications -->
            <a href="<?= url('/admin/payments') ?>" class="block bg-white rounded-3xl p-6 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md hover:border-[#F6DE95] transition-all duration-200 relative group">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#78716C]">Pending Actions</span>
                    <div class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#E2D9CB] flex items-center justify-center text-[#C86D44] group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#C86D44] tracking-tight font-display">
                        <?= (int) ($pendingVerificationsCount ?? 0) ?>
                    </p>
                </div>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <?php if (($pendingStalePaymentsCount ?? 0) > 0): ?>
                        <span class="inline-flex items-center gap-1 font-bold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                            <?= (int) $pendingStalePaymentsCount ?> Stale (&gt;24h)
                        </span>
                    <?php else: ?>
                        <span class="text-stone-500 font-medium">
                            <?= (int) ($pendingPayments ?? 0) ?> pending payments
                        </span>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Card 4: Occupancy Rate -->
            <a href="<?= url('/admin/tents') ?>" class="block bg-white rounded-3xl p-6 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md hover:border-[#F6DE95] transition-all duration-200 relative group">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#78716C]">Occupancy Today</span>
                    <div class="w-11 h-11 rounded-2xl bg-[#FAF7F2] border border-[#E2D9CB] flex items-center justify-center text-[#181514] group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#181514] tracking-tight font-display">
                        <?= (float) ($occupancyRate ?? 0) ?>%
                    </p>
                </div>
                <div class="mt-3 flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 font-bold text-[#181514] bg-[#FAF7F2] px-2.5 py-0.5 rounded-full border border-[#E2D9CB]">
                        <?= (int) ($occupiedTents ?? 0) ?> / <?= (int) $totalTentInventory ?> Tents
                    </span>
                    <span class="text-stone-500 font-medium">&bull; <?= (int) ($userCount ?? 0) ?> Users</span>
                </div>
            </a>

        </div>

        <!-- ================================================================= -->
        <!-- 3. Main Grid (2/3 Left Column, 1/3 Right Column)                  -->
        <!-- ================================================================= -->
        <div class="grid lg:grid-cols-3 gap-6 mb-8">

            <!-- LEFT COLUMN (2/3 width on desktop) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Monthly Revenue Chart -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-stone-100">
                        <div>
                            <h2 class="text-lg font-bold text-[#181514] font-display flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#C86D44]"></span>
                                Verified Revenue Trend
                            </h2>
                            <p class="text-xs text-stone-500 mt-0.5">Last 6 months verified cashflow from glamping &amp; safaris</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold px-3.5 py-1 rounded-full bg-[#FAF7F2] text-[#181514] border border-[#E2D9CB]">
                                6-Mo Total: <?= lkr(array_sum(array_column($monthlyRevenue ?? [], 'total'))) ?>
                            </span>
                        </div>
                    </div>

                    <div class="relative h-72 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Recent Bookings Table (Responsive & Clean) -->
                <div class="bg-white rounded-3xl shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-[#E2D9CB] bg-[#FAF7F2]/60">
                        <div>
                            <h2 class="text-lg font-bold text-[#181514] font-display flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#8C4A28]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                                Recent Bookings
                            </h2>
                            <p class="text-xs text-stone-500 mt-0.5">Latest guest reservations submitted through the platform</p>
                        </div>
                        <a href="<?= url('/admin/bookings') ?>"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#181514] hover:text-[#8C4A28] bg-white hover:bg-[#FAF7F2] px-3.5 py-1.5 rounded-full border border-[#E2D9CB] transition-colors shadow-sm">
                            View All
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left text-sm border-collapse min-w-[720px]">
                            <thead class="bg-[#FAF7F2]/90 text-[#78716C] text-[11px] font-bold uppercase tracking-wider border-b border-[#E2D9CB]">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5">Reference</th>
                                    <th scope="col" class="px-4 py-3.5">Customer</th>
                                    <th scope="col" class="px-4 py-3.5">Accommodation</th>
                                    <th scope="col" class="px-4 py-3.5">Stay Dates</th>
                                    <th scope="col" class="px-4 py-3.5 text-right">Total Amount</th>
                                    <th scope="col" class="px-5 py-3.5 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 text-stone-700">
                                <?php if (empty($recentBookings)): ?>
                                    <tr>
                                        <td colspan="6" class="px-5 py-12 text-center text-stone-400">
                                            <div class="flex flex-col items-center justify-center gap-2">
                                                <svg class="w-8 h-8 text-stone-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                </svg>
                                                <span>No recent bookings registered yet.</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentBookings as $b): ?>
                                        <?php $nights = nights_between((string) $b['check_in'], (string) $b['check_out']); ?>
                                        <tr class="hover:bg-[#FAF7F2]/60 transition-colors">
                                            <td class="px-5 py-3.5 whitespace-nowrap">
                                                <a href="<?= url('/admin/bookings?status=' . urlencode((string) $b['status'])) ?>" class="font-mono font-bold text-[#181514] hover:text-[#C86D44] hover:underline flex items-center gap-1.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#F6DE95]"></span>
                                                    <?= e($b['booking_reference']) ?>
                                                </a>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <div class="font-bold text-[#181514]"><?= e($b['full_name']) ?></div>
                                                <div class="text-xs text-stone-400 font-normal"><?= e($b['email']) ?></div>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-0.5 rounded-lg bg-[#FAF7F2] text-[#181514] border border-[#E2D9CB]">
                                                    <?= e($b['tent_number']) ?>
                                                </span>
                                                <span class="text-xs text-stone-600 ml-1"><?= e($b['tent_type_name']) ?></span>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap text-xs">
                                                <div class="text-stone-800 font-medium">
                                                    <?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>
                                                </div>
                                                <div class="text-[11px] text-stone-400">
                                                    <?= $nights ?> <?= $nights === 1 ? 'night' : 'nights' ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-extrabold text-[#181514]">
                                                <?= lkr($b['total_amount']) ?>
                                            </td>
                                            <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold capitalize border <?= $statusBadgeClasses($b['status']) ?>">
                                                    <?= e(str_replace('_', ' ', $b['status'])) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (1/3 width on desktop) -->
            <div class="space-y-6">

                <!-- 1. Pending Actions Panel -->
                <div class="bg-white rounded-3xl p-6 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB]">
                    <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-stone-100">
                        <h2 class="text-lg font-bold text-[#181514] font-display flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#C86D44]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            Pending Actions
                        </h2>
                        <?php if (($pendingStalePaymentsCount ?? 0) > 0 || ($unassignedSafaris ?? 0) > 0): ?>
                            <span class="px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-full bg-rose-50 text-rose-700 border border-rose-200">
                                Action Needed
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                                On Track
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-3">
                        <!-- Stale Payments -->
                        <a href="<?= url('/admin/payments') ?>"
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-[#E2D9CB]/70 hover:border-[#F6DE95] hover:bg-[#FAF7F2]/60 transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl <?= ($pendingStalePaymentsCount ?? 0) > 0 ? 'bg-rose-50 text-rose-600 border border-rose-100' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?> flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-[#181514] group-hover:text-[#8C4A28]">Stale Payments (&gt;24h)</div>
                                    <div class="text-[11px] text-stone-400">Payment verification override</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= ($pendingStalePaymentsCount ?? 0) > 0 ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?>">
                                <?= (int) ($pendingStalePaymentsCount ?? 0) ?>
                            </span>
                        </a>

                        <!-- Arrivals Today -->
                        <a href="<?= url('/admin/bookings') ?>"
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-[#E2D9CB]/70 hover:border-[#F6DE95] hover:bg-[#FAF7F2]/60 transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl <?= ($todayArrivals ?? 0) > 0 ? 'bg-sky-50 text-sky-700 border border-sky-100' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?> flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15M9 12l3 3m0 0 3-3m-3 3V2.25" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-[#181514] group-hover:text-[#8C4A28]">Today's Arrivals</div>
                                    <div class="text-[11px] text-stone-400">Scheduled guest check-ins</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= ($todayArrivals ?? 0) > 0 ? 'bg-sky-100 text-sky-800 border border-sky-200' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?>">
                                <?= (int) ($todayArrivals ?? 0) ?>
                            </span>
                        </a>

                        <!-- Departures Today -->
                        <a href="<?= url('/admin/bookings') ?>"
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-[#E2D9CB]/70 hover:border-[#F6DE95] hover:bg-[#FAF7F2]/60 transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl <?= ($todayDepartures ?? 0) > 0 ? 'bg-purple-50 text-purple-700 border border-purple-100' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?> flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3V15" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-[#181514] group-hover:text-[#8C4A28]">Today's Departures</div>
                                    <div class="text-[11px] text-stone-400">Scheduled guest check-outs</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= ($todayDepartures ?? 0) > 0 ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?>">
                                <?= (int) ($todayDepartures ?? 0) ?>
                            </span>
                        </a>

                        <!-- Unassigned Safaris -->
                        <a href="<?= url('/staff/safari_manager') ?>"
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-[#E2D9CB]/70 hover:border-[#F6DE95] hover:bg-[#FAF7F2]/60 transition-all duration-200 group">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl <?= ($unassignedSafaris ?? 0) > 0 ? 'bg-[#FDF6F2] text-[#8C4A28] border border-[#F5D6C7]' : 'bg-[#FAF7F2] text-stone-600 border border-[#E2D9CB]' ?> flex items-center justify-center group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-[#181514] group-hover:text-[#8C4A28]">Unassigned Safaris</div>
                                    <div class="text-[11px] text-stone-400">Needs guide &amp; vehicle allocation</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold <?= ($unassignedSafaris ?? 0) > 0 ? 'bg-[#FDF6F2] text-[#8C4A28] border border-[#F5D6C7]' : 'bg-emerald-100 text-emerald-800' ?>">
                                <?= (int) ($unassignedSafaris ?? 0) ?>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- 2. Quick Links Master Cards -->
                <div class="space-y-4">

                    <!-- Master Data Card -->
                    <div class="bg-white rounded-3xl p-5 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-2 mb-3 text-[#181514] font-bold font-display text-sm">
                            <span class="p-1.5 rounded-xl bg-[#FAF7F2] text-[#8C4A28] border border-[#E2D9CB]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                                </svg>
                            </span>
                            Master Data
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="<?= url('/admin/tent-types') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Tent Types</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/tents') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Tents</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/safari-packages') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Safari Packages</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/meal-plans') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Meal Plans</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Pricing & Access Card -->
                    <div class="bg-white rounded-3xl p-5 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-2 mb-3 text-[#181514] font-bold font-display text-sm">
                            <span class="p-1.5 rounded-xl bg-[#FAF7F2] text-[#8C4A28] border border-[#E2D9CB]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                            </span>
                            Pricing &amp; Access
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="<?= url('/admin/seasonal-pricing') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Seasonal Pricing</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/promotions') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Promotions</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/users') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Users &amp; Roles</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/settings') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>System Settings</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Operations Card -->
                    <div class="bg-white rounded-3xl p-5 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB] hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-2 mb-3 text-[#181514] font-bold font-display text-sm">
                            <span class="p-1.5 rounded-xl bg-[#FAF7F2] text-[#8C4A28] border border-[#E2D9CB]">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                                </svg>
                            </span>
                            Operations &amp; Controls
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <a href="<?= url('/admin/bookings') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>All Bookings</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                            <a href="<?= url('/admin/payments') ?>" class="p-2.5 rounded-xl bg-[#FAF7F2] hover:bg-[#F5F0E6] text-[#181514] font-bold border border-[#E2D9CB]/60 transition-colors flex items-center justify-between">
                                <span>Payment Overrides</span>
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- ================================================================= -->
        <!-- 4. Bottom Section: Tent Inventory & Occupancy Breakdown            -->
        <!-- ================================================================= -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_2px_15px_rgba(0,0,0,0.03)] border border-[#E2D9CB]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-5 border-b border-stone-100">
                <div>
                    <h2 class="text-lg font-bold text-[#181514] font-display flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#8C4A28]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5" />
                        </svg>
                        Tent Inventory Status Breakdown
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">Real-time status of physical glamping suites in Yala</p>
                </div>
                <a href="<?= url('/admin/tents') ?>"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#181514] hover:text-[#8C4A28] bg-[#FAF7F2] hover:bg-[#F5F0E6] px-3.5 py-1.5 rounded-full border border-[#E2D9CB] transition-colors shadow-sm">
                    Manage All Tents
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Multi-segment visual progress bar matching live website palette -->
            <div class="w-full bg-[#FAF7F2] h-4 rounded-full overflow-hidden flex gap-1 p-0.5 border border-[#E2D9CB] mb-6">
                <?php if ($availablePct > 0): ?>
                    <div class="bg-[#F6DE95] h-full rounded-full transition-all duration-500" style="width: <?= $availablePct ?>%" title="Available: <?= $availableTents ?> (<?= $availablePct ?>%)"></div>
                <?php endif; ?>
                <?php if ($occupiedPct > 0): ?>
                    <div class="bg-[#181514] h-full rounded-full transition-all duration-500" style="width: <?= $occupiedPct ?>%" title="Occupied: <?= $occupiedTents ?> (<?= $occupiedPct ?>%)"></div>
                <?php endif; ?>
                <?php if ($maintenancePct > 0): ?>
                    <div class="bg-[#C86D44] h-full rounded-full transition-all duration-500" style="width: <?= $maintenancePct ?>%" title="Maintenance: <?= $maintenanceTents ?> (<?= $maintenancePct ?>%)"></div>
                <?php endif; ?>
            </div>

            <!-- Mini Status Cards (20+ Luxury Tents card style) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="flex items-center justify-between p-4 rounded-2xl bg-[#FAF7F2] border border-[#E2D9CB]">
                    <div class="flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#F6DE95] shadow-sm border border-[#D4B34B]"></span>
                        <div>
                            <div class="text-xs font-bold text-[#181514]">Available Tents</div>
                            <div class="text-[11px] text-stone-500">Ready for guest check-in</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xl font-extrabold text-[#181514] font-display"><?= $availableTents ?></span>
                        <span class="text-xs text-stone-400 font-medium ml-1">(<?= $availablePct ?>%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 rounded-2xl bg-[#181514] border border-[#24201E] text-white">
                    <div class="flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#F6DE95] shadow-sm"></span>
                        <div>
                            <div class="text-xs font-bold text-white">Occupied Tents</div>
                            <div class="text-[11px] text-stone-400">Currently in-house</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xl font-extrabold text-[#F6DE95] font-display"><?= $occupiedTents ?></span>
                        <span class="text-xs text-stone-400 font-medium ml-1">(<?= $occupiedPct ?>%)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 rounded-2xl bg-[#FDF6F2] border border-[#F5D6C7]">
                    <div class="flex items-center gap-3">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#C86D44] shadow-sm"></span>
                        <div>
                            <div class="text-xs font-bold text-[#8C4A28]">In Maintenance</div>
                            <div class="text-[11px] text-stone-500">Cleaning &amp; repairs</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xl font-extrabold text-[#8C4A28] font-display"><?= $maintenanceTents ?></span>
                        <span class="text-xs text-stone-400 font-medium ml-1">(<?= $maintenancePct ?>%)</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ===================================================================== -->
<!-- 5. Chart.js CDN & Warm Gold/Terracotta Luxury Gradient Initialization   -->
<!-- ===================================================================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var canvas = document.getElementById('revenueChart');
    if (!canvas || typeof Chart === 'undefined') { return; }

    var revenueData = <?= json_encode($monthlyRevenue ?? $revenueSeries ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var currencySymbol = <?= json_encode(currency(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    var ctx = canvas.getContext('2d');
    
    // Create warm golden-sand to safari-terracotta gradient matching live website
    var barGradient = ctx.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, '#F6DE95');
    barGradient.addColorStop(1, '#C86D44');

    var barHoverGradient = ctx.createLinearGradient(0, 0, 0, 300);
    barHoverGradient.addColorStop(0, '#FFF0BE');
    barHoverGradient.addColorStop(1, '#D98157');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: revenueData.map(function (r) { return r.label || r.month; }),
            datasets: [{
                label: 'Verified Revenue (' + currencySymbol + ')',
                data: revenueData.map(function (r) { return Number(r.total || 0); }),
                backgroundColor: barGradient,
                hoverBackgroundColor: barHoverGradient,
                borderRadius: 10,
                borderSkipped: false,
                barPercentage: 0.55,
                categoryPercentage: 0.7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 750,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#181514',
                    titleColor: '#FAF7F2',
                    titleFont: {
                        family: 'Plus Jakarta Sans, Inter, sans-serif',
                        size: 13,
                        weight: 'bold'
                    },
                    bodyColor: '#F6DE95',
                    bodyFont: {
                        family: 'Inter, sans-serif',
                        size: 12,
                        weight: 'bold'
                    },
                    padding: 12,
                    cornerRadius: 12,
                    boxPadding: 4,
                    borderColor: '#2E2825',
                    borderWidth: 1,
                    callbacks: {
                        title: function (items) {
                            if (!items.length) { return ''; }
                            var idx = items[0].dataIndex;
                            return revenueData[idx].full_label || items[0].label;
                        },
                        label: function (ctx) {
                            var val = Number(ctx.raw || 0);
                            return ' Verified Revenue: ' + currencySymbol + ' ' + val.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#78716C',
                        font: {
                            family: 'Inter, sans-serif',
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#F5F0E6',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#78716C',
                        font: {
                            family: 'Inter, sans-serif',
                            size: 11
                        },
                        callback: function (value) {
                            if (value >= 1000000) {
                                return currencySymbol + ' ' + (value / 1000000).toFixed(1) + 'M';
                            }
                            if (value >= 1000) {
                                return currencySymbol + ' ' + (value / 1000).toFixed(0) + 'k';
                            }
                            return currencySymbol + ' ' + value;
                        }
                    }
                }
            }
        }
    });
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>