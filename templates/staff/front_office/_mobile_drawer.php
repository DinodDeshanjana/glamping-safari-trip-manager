<?php
/**
 * Shared Front Office Mobile Drawer Navigation
 */

$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isFoActive = static function (string $target) use ($currentPath): bool {
    if ($target === '/staff/front_office') {
        return $currentPath === '/staff/front_office' || $currentPath === '/staff/front_office/';
    }
    return $currentPath === $target || str_starts_with($currentPath, $target . '/') || str_starts_with($currentPath, $target . '?');
};

$arrivalsCount = $arrivalsCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::checkedInToday()) : 0);
$departuresCount = $departuresCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::checkedOutToday()) : 0);
$inHouseCount = $inHouseCount ?? (class_exists(\App\Models\Booking::class) ? count(\App\Models\Booking::inHouse()) : 0);
$safarisTodayCount = $safarisTodayCount ?? (class_exists(\App\Models\Safari::class) ? count(\App\Models\Safari::scheduleForDate(date('Y-m-d'))) : 0);
?>

<div id="mobileSidebarDrawer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden transition-opacity lg:hidden">
    <div class="fixed inset-y-0 left-0 w-72 bg-white shadow-2xl p-6 flex flex-col justify-between overflow-y-auto h-full">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <a href="<?= url('/staff/front_office') ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-md shrink-0">
                        <span class="material-symbols-outlined text-[22px]">desk</span>
                    </div>
                    <div>
                        <div class="font-display font-black text-base text-[#0F172A] leading-tight">Yala Glamping</div>
                        <span class="text-[10px] font-extrabold uppercase text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 inline-block mt-0.5">Front Desk</span>
                    </div>
                </a>
                <button type="button" id="mobileMenuCloseBtn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Drawer Links -->
            <nav class="space-y-1.5 text-sm font-semibold">
        <a href="<?= url('/staff/front_office') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-[19px]">desk</span>
            <span>Dashboard</span>
        </a>

        <a href="<?= url('/staff/front_office/arrivals') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/arrivals') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[19px]">flight_land</span>
                <span>Arrivals Roster</span>
            </div>
            <?php if ($arrivalsCount > 0): ?>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-700"><?= $arrivalsCount ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= url('/staff/front_office/departures') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/departures') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[19px]">flight_takeoff</span>
                <span>Departures</span>
            </div>
            <?php if ($departuresCount > 0): ?>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-[#FFF7ED] text-[#C2410C]"><?= $departuresCount ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= url('/staff/front_office/in-house') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/in-house') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[19px]">bed</span>
                <span>In-House Guests</span>
            </div>
            <?php if ($inHouseCount > 0): ?>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-sky-100 text-sky-700"><?= $inHouseCount ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= url('/staff/front_office/tent-status') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/tent-status') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-[19px]">cottage</span>
            <span>Tent PMS Matrix</span>
        </a>

        <a href="<?= url('/staff/front_office/safari-schedule') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/safari-schedule') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[19px]">pets</span>
                <span>Safari Schedule</span>
            </div>
            <?php if ($safarisTodayCount > 0): ?>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-700"><?= $safarisTodayCount ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= url('/staff/front_office/walkin') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/walkin') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-[19px]">person_add</span>
            <span>New Walk-In</span>
        </a>

        <a href="<?= url('/staff/front_office/reports') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/reports') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-[19px]">monitoring</span>
            <span>Shift Audit Reports</span>
        </a>

        <a href="<?= url('/staff/front_office/search') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFoActive('/staff/front_office/search') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
            <span class="material-symbols-outlined text-[19px]">search</span>
            <span>Search Booking</span>
        </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-100">
            <div class="text-xs font-bold text-[#0F172A] mb-2"><?= e($user['full_name'] ?? 'Front Officer') ?></div>
            <form method="post" action="<?= url('/auth/logout') ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-2xl bg-rose-50 text-rose-600 font-bold text-xs hover:bg-rose-100 transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</div>
