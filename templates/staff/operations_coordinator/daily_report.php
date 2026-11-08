<?php
/**
 * Daily Operations Schedule & Dispatch Manifest (PDF / Print-Ready)
 * Role: Operations Coordinator
 */
$formattedDate = date('l, d F Y', strtotime($selectedDate));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Operations Manifest - <?= e($formattedDate) ?> | Yala Glamping Resort</title>
    
    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        brand: '#F68A1E',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            font-feature-settings: "tnum", "cv02", "cv03", "cv04";
        }
        @media print {
            body {
                background: #FFFFFF !important;
                color: #000000 !important;
                font-size: 10.5pt;
            }
            .no-print, header, nav, footer {
                display: none !important;
            }
            .print-container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
            .page-break-inside-avoid {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .page-break-before {
                break-before: page;
                page-break-before: always;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-sans antialiased min-h-screen py-6 sm:py-10">

    <!-- Top Action Toolbar (Hidden on Print / PDF) -->
    <div class="no-print max-w-[1200px] mx-auto px-4 sm:px-6 mb-6">
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <div class="flex items-center gap-3">
                <a href="<?= url('/staff/operations_coordinator') ?>" 
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Operations Center</span>
                </a>
                <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 leading-tight">Daily Operations Export</h2>
                    <p class="text-[11px] font-semibold text-slate-500">Target Date: <span class="text-[#F68A1E] font-bold"><?= e($formattedDate) ?></span></p>
                </div>
            </div>

            <!-- Date Selector Toolbar -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/staff/operations_coordinator/daily-report?date=today') ?>"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $mode === 'today' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                    Today
                </a>
                <a href="<?= url('/staff/operations_coordinator/daily-report?date=tomorrow') ?>"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $mode === 'tomorrow' ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                    Tomorrow
                </a>

                <form method="get" action="<?= url('/staff/operations_coordinator/daily-report') ?>" class="flex items-center gap-1.5 bg-slate-50 p-1 rounded-xl border border-slate-200">
                    <input type="date" name="date" value="<?= e($selectedDate) ?>"
                           class="border border-slate-300 focus:border-[#F68A1E] rounded-lg px-2.5 py-1 text-xs font-bold text-slate-800 bg-white outline-none">
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer">
                        Go
                    </button>
                </form>

                <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>

                <!-- Print / Save as PDF Action -->
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white px-4 py-2 rounded-xl text-xs font-bold shadow-md shadow-orange-500/20 hover:shadow-lg transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">print</span>
                    <span>Print / Save as PDF</span>
                </button>
            </div>

        </div>
    </div>

    <!-- Main Printable Sheet Container -->
    <div class="print-container max-w-[1200px] mx-auto bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-slate-200/80">
        
        <!-- Header Ribbon -->
        <div class="border-b-2 border-slate-900 pb-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                        <span class="text-[11px] font-black uppercase tracking-widest text-[#F68A1E]">Sri Lanka Yala Safari Resort</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight uppercase">
                        DAILY OPERATIONS &amp; DISPATCH MANIFEST
                    </h1>
                    <p class="text-xs font-medium text-slate-500 mt-1">
                        Master operational schedule for Safari Game Drives, 4x4 Fleet Dispatches &amp; Culinary Meal Preps
                    </p>
                </div>

                <div class="text-left sm:text-right bg-slate-50 p-4 rounded-2xl border border-slate-200/80 shrink-0">
                    <span class="block text-[10px] uppercase font-extrabold tracking-wider text-slate-400">Operational Target Date</span>
                    <span class="text-base sm:text-lg font-black text-slate-900 block mt-0.5"><?= e($formattedDate) ?></span>
                    <span class="text-[10px] text-slate-400 font-semibold mt-1 block">
                        Generated: <?= date('d M Y, h:i A') ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- KPI Metrics Grid (Summary Overview) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-8">
            <div class="bg-slate-50/80 border border-slate-200 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">Safari Tours</span>
                    <span class="material-symbols-outlined text-[16px] text-[#F68A1E]">explore</span>
                </div>
                <div class="text-2xl font-black text-slate-900 leading-none"><?= (int) $stats['totalSafaris'] ?></div>
                <span class="text-[10px] font-bold text-slate-500 mt-1.5">
                    <?= (int) ($stats['uniqueSafariGuests'] ?? 0) ?> Guest<?= ($stats['uniqueSafariGuests'] ?? 0) != 1 ? 's' : '' ?> (<?= (int) ($stats['totalSafariSeats'] ?? 0) ?> Seats)
                </span>
            </div>

            <div class="bg-slate-50/80 border border-slate-200 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">4x4 Jeeps</span>
                    <span class="material-symbols-outlined text-[16px] text-emerald-600">directions_car</span>
                </div>
                <div class="text-2xl font-black text-slate-900 leading-none"><?= (int) $stats['assignedJeeps'] ?></div>
                <span class="text-[10px] font-bold text-emerald-600 mt-1.5">Assigned &amp; Ready</span>
            </div>

            <div class="bg-slate-50/80 border border-slate-200 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">Unassigned</span>
                    <span class="material-symbols-outlined text-[16px] <?= $stats['unassignedSafaris'] > 0 ? 'text-amber-500' : 'text-slate-400' ?>">warning</span>
                </div>
                <div class="text-2xl font-black <?= $stats['unassignedSafaris'] > 0 ? 'text-amber-600' : 'text-slate-900' ?> leading-none">
                    <?= (int) $stats['unassignedSafaris'] ?>
                </div>
                <span class="text-[10px] font-bold text-slate-500 mt-1.5">Need Vehicles</span>
            </div>

            <div class="bg-amber-50/70 border border-amber-200/80 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-amber-800 tracking-wider">Breakfast</span>
                    <span class="material-symbols-outlined text-[16px] text-amber-700">breakfast_dining</span>
                </div>
                <div class="text-2xl font-black text-amber-900 leading-none"><?= (int) $stats['breakfastGuests'] ?></div>
                <span class="text-[10px] font-bold text-amber-700 mt-1.5"><?= (int) $stats['breakfastCount'] ?> Covers</span>
            </div>

            <div class="bg-sky-50/70 border border-sky-200/80 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-sky-800 tracking-wider">Lunch</span>
                    <span class="material-symbols-outlined text-[16px] text-sky-700">lunch_dining</span>
                </div>
                <div class="text-2xl font-black text-sky-900 leading-none"><?= (int) $stats['lunchGuests'] ?></div>
                <span class="text-[10px] font-bold text-sky-700 mt-1.5"><?= (int) $stats['lunchCount'] ?> Covers</span>
            </div>

            <div class="bg-purple-50/70 border border-purple-200/80 p-3.5 rounded-2xl flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1 mb-1">
                    <span class="text-[10px] font-extrabold uppercase text-purple-800 tracking-wider">Dinner</span>
                    <span class="material-symbols-outlined text-[16px] text-purple-700">dinner_dining</span>
                </div>
                <div class="text-2xl font-black text-purple-900 leading-none"><?= (int) $stats['dinnerGuests'] ?></div>
                <span class="text-[10px] font-bold text-purple-700 mt-1.5"><?= (int) $stats['dinnerCount'] ?> Covers</span>
            </div>
        </div>

        <!-- SECTION 1: Safari Game Drives & 4x4 Jeep Dispatch Manifest -->
        <div class="mb-10 page-break-inside-avoid">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-orange-50 text-[#F68A1E] border border-orange-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[17px]">directions_car</span>
                    </div>
                    <h2 class="text-sm sm:text-base font-black text-slate-900 uppercase tracking-tight">
                        1. Safari Game Drives &amp; 4x4 Fleet Dispatch Sheet
                    </h2>
                </div>
                <span class="text-xs font-extrabold text-slate-500">
                    Total: <?= count($safaris) ?> Expeditions &middot; <?= (int)($stats['uniqueSafariGuests'] ?? 0) ?> Guest<?= ($stats['uniqueSafariGuests'] ?? 0) != 1 ? 's' : '' ?>
                </span>
            </div>

            <?php if (!empty($safarisByBooking)): ?>
                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-2xs">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white font-extrabold uppercase tracking-wider text-[10px]">
                                <th class="py-3.5 px-4 w-[240px]">Guest &amp; Tent Profile</th>
                                <th class="py-3.5 px-4">Scheduled Game Drives &amp; 4x4 Fleet Dispatches</th>
                                <th class="py-3.5 px-4 text-center w-[70px]">Pax</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 font-semibold text-slate-700 bg-white">
                            <?php foreach ($safarisByBooking as $bId => $grp): ?>
                                <tr class="hover:bg-slate-50/40 transition-colors">
                                    <td class="py-4 px-4 align-top">
                                        <span class="font-black text-slate-900 text-sm block"><?= e($grp['customer_name']) ?></span>
                                        <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                            <?php if (!empty($grp['tent_number'])): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-orange-50 text-[#C2410C] border border-orange-200/80 text-[10px] font-black uppercase">
                                                    Tent <?= e($grp['tent_number']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <span class="text-xs text-slate-500 font-semibold"><?= e($grp['tent_type_name'] ?? 'Luxury Tent') ?></span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 font-mono block mt-1">Ref: <?= e($grp['booking_reference']) ?></span>
                                    </td>
                                    <td class="py-4 px-4 align-top">
                                        <div class="space-y-2">
                                            <?php foreach ($grp['items'] as $sIdx => $s): 
                                                $slotName = trim((string)($s['slot_name'] ?? ''));
                                                $startTime = !empty($s['start_time']) ? date('h:i A', strtotime($s['start_time'])) : '06:00 AM';
                                                $endTime = !empty($s['end_time']) ? date('h:i A', strtotime($s['end_time'])) : '09:30 AM';
                                                $vehicleName = $s['vehicle_name'] ?? null;
                                                $status = (string)($s['status'] ?? 'scheduled');
                                            ?>
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 p-3 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                                    <div class="flex items-center gap-3">
                                                        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[#C2410C] text-[10px] font-black uppercase tracking-wide shrink-0">
                                                            <?= e($slotName) ?>
                                                        </span>
                                                        <div>
                                                            <span class="font-black text-slate-900 block text-xs"><?= e($s['package_name']) ?></span>
                                                            <span class="text-[10px] text-slate-500 font-bold flex items-center gap-1 mt-0.5">
                                                                <span class="material-symbols-outlined text-[13px] text-slate-400">schedule</span>
                                                                <?= e($startTime) ?> &ndash; <?= e($endTime) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <?php if ($vehicleName): ?>
                                                            <div class="flex flex-col items-start sm:items-end">
                                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-50 text-emerald-900 border border-emerald-300 text-xs font-black">
                                                                    <span class="material-symbols-outlined text-[14px] text-emerald-700">directions_car</span>
                                                                    <span><?= e($vehicleName) ?><?php if (!empty($s['license_plate'])): ?> <span class="font-mono text-[10px] font-bold text-emerald-800">(<?= e($s['license_plate']) ?>)</span><?php endif; ?></span>
                                                                </span>
                                                                <?php if (!empty($s['driver_name'])): ?>
                                                                    <span class="text-[10px] text-emerald-800 font-bold mt-0.5">
                                                                        Driver: <?= e($s['driver_name']) ?><?php if (!empty($s['driver_phone'])): ?> <span class="font-mono text-emerald-700 font-medium">(<?= e($s['driver_phone']) ?>)</span><?php endif; ?>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-300 text-[11px] font-black">
                                                                <span class="material-symbols-outlined text-[13px] text-amber-600">warning</span>
                                                                <span>Unassigned</span>
                                                            </span>
                                                        <?php endif; ?>
                                                        <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider
                                                            <?= $status === 'ready' ? 'bg-sky-100 text-sky-900 border border-sky-300' : ($status === 'in_progress' ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : ($status === 'completed' ? 'bg-slate-100 text-slate-700 border border-slate-300' : 'bg-amber-100 text-amber-900 border border-amber-300')) ?>">
                                                            <?= str_replace('_', ' ', $status) ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 align-top text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-100 border border-slate-200 text-slate-900 font-black text-xs">
                                            <?= (int) ($grp['guest_count'] ?? 1) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-8 text-center bg-slate-50/70 rounded-2xl border border-dashed border-slate-200 text-slate-400 text-xs font-semibold">
                    <span class="material-symbols-outlined text-[28px] text-slate-300 block mb-1">explore_off</span>
                    No safari game drives scheduled for this operational date.
                </div>
            <?php endif; ?>
        </div>

        <!-- SECTION 2: Kitchen & F&B Meal Preparation Manifest -->
        <div class="mb-10 page-break-inside-avoid">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-orange-50 text-[#F68A1E] border border-orange-200 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[17px]">restaurant</span>
                    </div>
                    <h2 class="text-sm sm:text-base font-black text-slate-900 uppercase tracking-tight">
                        2. Kitchen &amp; F&amp;B Daily Meal Preparation Manifest
                    </h2>
                </div>
                <span class="text-xs font-extrabold text-slate-500">
                    Total: <?= count($meals) ?> Service Orders &middot; <?= (int) ($stats['uniqueMealGuests'] ?? 0) ?> Guest<?= ($stats['uniqueMealGuests'] ?? 0) != 1 ? 's' : '' ?>
                </span>
            </div>

            <?php if (!empty($mealsByBooking)): ?>
                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-2xs">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white font-extrabold uppercase tracking-wider text-[10px]">
                                <th class="py-3.5 px-4 w-[240px]">Guest &amp; Tent Profile</th>
                                <th class="py-3.5 px-4">Daily Dining Services &amp; Meal Plans</th>
                                <th class="py-3.5 px-4 text-center w-[70px]">Pax</th>
                                <th class="py-3.5 px-4 w-[240px]">Dietary Notes &amp; Special Requests</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 font-semibold text-slate-700 bg-white">
                            <?php foreach ($mealsByBooking as $bId => $grp): ?>
                                <tr class="hover:bg-slate-50/40 transition-colors">
                                    <td class="py-4 px-4 align-top">
                                        <span class="font-black text-slate-900 text-sm block"><?= e($grp['customer_name']) ?></span>
                                        <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                            <?php if (!empty($grp['tent_number'])): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-orange-50 text-[#C2410C] border border-orange-200/80 text-[10px] font-black uppercase">
                                                    Tent <?= e($grp['tent_number']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <span class="text-xs text-slate-500 font-semibold"><?= e($grp['tent_type_name'] ?? 'Luxury Tent') ?></span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 font-mono block mt-1">Ref: <?= e($grp['booking_reference']) ?></span>
                                    </td>
                                    <td class="py-4 px-4 align-top">
                                        <div class="space-y-2">
                                            <?php foreach ($grp['items'] as $mIdx => $m): 
                                                $planName = (string)($m['plan_name'] ?? '');
                                                $rawMealName = (string)($m['meal_name'] ?? '');
                                                
                                                if (empty($rawMealName) || $rawMealName === 'Custom Meal') {
                                                    if (stripos($planName, 'Breakfast') !== false && stripos($planName, 'Dinner') !== false) {
                                                        $mealDisplay = 'Breakfast & Dinner';
                                                        $mealClass = 'bg-amber-100 text-amber-950 border border-amber-400';
                                                    } elseif (stripos($planName, 'Breakfast') !== false) {
                                                        $mealDisplay = 'Breakfast';
                                                        $mealClass = 'bg-amber-100 text-amber-950 border border-amber-300';
                                                    } elseif (stripos($planName, 'Lunch') !== false) {
                                                        $mealDisplay = 'Lunch';
                                                        $mealClass = 'bg-sky-100 text-sky-950 border border-sky-300';
                                                    } elseif (stripos($planName, 'Dinner') !== false || stripos($planName, 'Buffet') !== false || stripos($planName, 'BBQ') !== false) {
                                                        $mealDisplay = 'Dinner';
                                                        $mealClass = 'bg-purple-100 text-purple-950 border border-purple-300';
                                                    } else {
                                                        $mealDisplay = 'Meal Plan';
                                                        $mealClass = 'bg-slate-100 text-slate-800 border border-slate-300';
                                                    }
                                                } else {
                                                    $mealDisplay = $rawMealName;
                                                    $mealClass = ($rawMealName === 'Breakfast' ? 'bg-amber-100 text-amber-950 border border-amber-300' : ($rawMealName === 'Lunch' ? 'bg-sky-100 text-sky-950 border border-sky-300' : 'bg-purple-100 text-purple-950 border border-purple-300'));
                                                }
                                            ?>
                                                <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50/80 border border-slate-200/80">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider <?= $mealClass ?>">
                                                            <?= e($mealDisplay) ?>
                                                        </span>
                                                        <span class="font-black text-slate-900 text-xs"><?= e($m['plan_name']) ?></span>
                                                    </div>
                                                    <span class="text-[9px] text-slate-500 font-extrabold uppercase px-2 py-0.5 rounded bg-slate-200/70 shrink-0">
                                                        <?= e(str_replace('_', ' ', $m['plan_type'] ?? '')) ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 align-top text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-100 border border-slate-200 text-slate-900 font-black text-xs">
                                            <?= (int) ($grp['guest_count'] ?? 1) ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 align-top">
                                        <?php 
                                            $dietary = trim((string)($grp['dietary_requirements'] ?? ''));
                                            $requests = trim((string)($grp['special_requests'] ?? ''));
                                        ?>
                                        <?php if ($dietary !== '' || $requests !== ''): ?>
                                            <div class="space-y-1.5">
                                                <?php if ($dietary !== ''): ?>
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-900 border border-rose-200 text-[11px] font-black">
                                                        <span class="material-symbols-outlined text-[13px] text-rose-600">warning</span>
                                                        <?= e($dietary) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if ($requests !== ''): ?>
                                                    <p class="text-[11px] text-slate-600 italic bg-amber-50/60 p-2 rounded-xl border border-amber-200/70 leading-relaxed">
                                                        &ldquo;<?= e($requests) ?>&rdquo;
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="flex items-center gap-1.5 text-slate-400 text-xs font-semibold pt-1">
                                                <span class="material-symbols-outlined text-[16px] text-emerald-500">check_circle</span>
                                                <span>Standard culinary preference</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-8 text-center bg-slate-50/70 rounded-2xl border border-dashed border-slate-200 text-slate-400 text-xs font-semibold">
                    <span class="material-symbols-outlined text-[28px] text-slate-300 block mb-1">no_meals</span>
                    No kitchen meal orders scheduled for this operational date.
                </div>
            <?php endif; ?>
        </div>

        <!-- SECTION 3: Operations Sign-Off & Verification Box -->
        <div class="page-break-inside-avoid border-t-2 border-slate-900 pt-6">
            <h3 class="text-[11px] font-extrabold uppercase tracking-widest text-slate-400 mb-4">
                Operational Handover &amp; Verification Sign-off
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 text-xs text-slate-700">
                <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/80">
                    <span class="font-black text-slate-900 block uppercase text-[11px]">Operations Coordinator</span>
                    <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Fleet &amp; Dispatch Controller</p>
                    <div class="mt-6 border-b border-dashed border-slate-300"></div>
                    <div class="flex justify-between items-center text-[10px] font-bold text-slate-400 mt-2">
                        <span>Sign: _________________</span>
                        <span>Time: _______</span>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/80">
                    <span class="font-black text-slate-900 block uppercase text-[11px]">Lead Safari Ranger</span>
                    <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Field Guide &amp; Jeep Driver</p>
                    <div class="mt-6 border-b border-dashed border-slate-300"></div>
                    <div class="flex justify-between items-center text-[10px] font-bold text-slate-400 mt-2">
                        <span>Sign: _________________</span>
                        <span>Time: _______</span>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50/80">
                    <span class="font-black text-slate-900 block uppercase text-[11px]">Executive Chef / Kitchen</span>
                    <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Culinary Service Supervisor</p>
                    <div class="mt-6 border-b border-dashed border-slate-300"></div>
                    <div class="flex justify-between items-center text-[10px] font-bold text-slate-400 mt-2">
                        <span>Sign: _________________</span>
                        <span>Time: _______</span>
                    </div>
                </div>
            </div>

            <div class="text-center text-[10px] font-semibold text-slate-400 mt-6 pt-4 border-t border-slate-100">
                Yala Glamping &amp; Wildlife Safari Management System &middot; Confidential Internal Operations Document
            </div>
        </div>

    </div>

</body>
</html>
