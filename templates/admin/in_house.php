<?php
/**
 * Admin In-House Guests View
 * Shows guests who have been checked in at the Front Office.
 * Primary Brand Color: #F68A1E (Sunset Orange) · Slate (#0F172A)
 */
include __DIR__ . '/../layouts/header.php';

$arrivalsCount = is_array($arrivalsToday ?? null) ? count($arrivalsToday) : 0;
$departuresCount = is_array($departuresToday ?? null) ? count($departuresToday) : 0;
$suiteCount = count($bookings ?? []);
$guestTotal = (int) ($guestTotal ?? 0);
$todayTs = strtotime($today ?? date('Y-m-d'));

if (!function_exists('admin_inhouse_status_class')) {
    function admin_inhouse_status_class(string $status): string
    {
        $map = [
            'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200',
            'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
        ];

        return $map[$status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
    }
}
?>

<div class="px-3 sm:px-6 lg:px-8 py-5 space-y-5 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-4">

        <!-- Header Strip -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200/70 flex items-center justify-center text-sky-600 shrink-0">
                    <span class="material-symbols-outlined text-[22px]">bed</span>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">In-House Guests</h1>
                    <p class="text-xs text-slate-500 font-medium">Resident guests currently checked in &middot; live suite occupancy</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/admin') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/admin/bookings') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">list_alt</span>
                    <span>All Bookings</span>
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Resident Guests</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= $guestTotal ?></p>
                    <span class="material-symbols-outlined text-sky-500">groups</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Occupied Suites</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= $suiteCount ?></p>
                    <span class="material-symbols-outlined text-indigo-500">cottage</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Arrivals Today</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= $arrivalsCount ?></p>
                    <span class="material-symbols-outlined text-emerald-500">flight_land</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-[0_4px_20px_rgba(15,23,42,0.03)]">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Departures Today</span>
                <div class="mt-1.5 flex items-end justify-between gap-2">
                    <p class="text-2xl font-black text-[#0F172A] font-display leading-none"><?= $departuresCount ?></p>
                    <span class="material-symbols-outlined text-amber-500">flight_takeoff</span>
                </div>
            </div>
        </div>

        <!-- In-House Table -->
        <div class="bg-white rounded-2xl shadow-[0_4px_25px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-gradient-to-r from-sky-50/50 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                    <div>
                        <h2 class="font-black text-sm text-[#0F172A] font-display">Resident Guests (<?= $suiteCount ?>)</h2>
                        <p class="text-[11px] text-slate-400 font-medium mt-0.5">Guests appear here after Front Office check-in</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-sky-50 text-sky-700 border border-sky-200">
                    Live
                </span>
            </div>

            <?php if (($bookings ?? []) === []): ?>
                <div class="p-16 text-center">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300 mb-3">
                        <span class="material-symbols-outlined text-[28px]">hotel</span>
                    </div>
                    <p class="font-black text-sm text-[#0F172A]">No In-House Guests</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">There are no guests checked in right now. A guest moves here once the Front Office completes check-in.</p>
                    <a href="<?= url('/staff/front_office/arrivals') ?>" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs transition-all">
                        <span class="material-symbols-outlined text-[16px]">flight_land</span>
                        <span>Open Arrivals Roster</span>
                    </a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                        <tr>
                            <th class="pl-5 pr-3 py-3.5 font-bold whitespace-nowrap">Guest Details</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Booking Ref</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Suite</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Party</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Stay Dates</th>
                            <th class="px-3 py-3.5 font-bold whitespace-nowrap">Nights Left</th>
                            <th class="px-3 py-3.5 text-right font-bold whitespace-nowrap">Balance</th>
                            <th class="px-3 py-3.5 text-center font-bold whitespace-nowrap">Status</th>
                            <th class="pl-3 pr-5 py-3.5 text-right font-bold whitespace-nowrap">Action</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                        <?php foreach ($bookings as $b): ?>
                            <?php
                            $checkOutTs = strtotime((string) $b['check_out']);
                            $nightsLeft = $checkOutTs !== false ? max(0, (int) round(($checkOutTs - $todayTs) / 86400)) : 0;
                            ?>
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="pl-5 pr-3 py-4 align-middle">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-full bg-sky-600 text-white flex items-center justify-center font-black text-[11px] shrink-0">
                                            <?= e(strtoupper(substr((string) ($b['full_name'] ?? 'G'), 0, 2))) ?>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-black text-[#0F172A] truncate"><?= e($b['full_name'] ?? 'Guest') ?></p>
                                            <p class="text-[11px] text-slate-400 truncate"><?= e($b['email'] ?? '') ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <span class="font-mono font-bold text-[#C2410C]"><?= e($b['booking_reference']) ?></span>
                                </td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <p class="font-bold text-[#0F172A]">Suite <?= e($b['tent_number'] ?? '-') ?></p>
                                    <p class="text-[11px] text-slate-400"><?= e($b['tent_type_name'] ?? '') ?></p>
                                </td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                        <span class="material-symbols-outlined text-[13px]">groups</span>
                                        <?= (int) ($b['number_of_guests'] ?? 1) ?>
                                    </span>
                                </td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <p class="font-bold text-[#0F172A]"><?= e(format_date($b['check_in'])) ?></p>
                                    <p class="text-[11px] text-slate-400">to <?= e(format_date($b['check_out'])) ?></p>
                                </td>
                                <td class="px-3 py-4 align-middle whitespace-nowrap">
                                    <?php if ($nightsLeft <= 0): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-bold text-[11px]">Departing today</span>
                                    <?php else: ?>
                                        <span class="font-black text-[#0F172A]"><?= $nightsLeft ?></span>
                                        <span class="text-[11px] text-slate-400">night<?= $nightsLeft === 1 ? '' : 's' ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-4 align-middle text-right whitespace-nowrap">
                                    <?php $bal = (float) ($b['balance_amount'] ?? 0); ?>
                                    <?php if ($bal > 0): ?>
                                        <span class="font-black text-amber-700"><?= lkr($bal) ?></span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px]">Settled</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-4 align-middle text-center whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold capitalize border inline-block tracking-wide <?= admin_inhouse_status_class((string) $b['status']) ?>">
                                        <?= e(str_replace('_', ' ', (string) $b['status'])) ?>
                                    </span>
                                </td>
                                <td class="pl-3 pr-5 py-4 align-middle text-right whitespace-nowrap">
                                    <a href="<?= url('/admin/bookings?q=' . urlencode((string) $b['booking_reference'])) ?>"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-2xs transition-colors"
                                       title="Find this booking in All Bookings">
                                        <span class="material-symbols-outlined text-[14px]">manage_search</span>
                                        Manage
                                    </a>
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

<?php include __DIR__ . '/../layouts/footer.php'; ?>
