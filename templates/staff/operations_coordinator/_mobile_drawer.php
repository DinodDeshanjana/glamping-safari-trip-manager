<?php
/**
 * Shared Operations Coordinator Mobile Off-Canvas Drawer Navigation
 */
$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isOpActive = static function (string $target) use ($currentPath): bool {
    if ($target === '/staff/operations_coordinator') {
        return $currentPath === '/staff/operations_coordinator' || $currentPath === '/staff/operations_coordinator/';
    }
    return $currentPath === $target || str_starts_with($currentPath, $target . '/') || str_starts_with($currentPath, $target . '?');
};

$globalPendingCount = $stats['globalPending'] ?? (class_exists(\App\Models\Safari::class) ? \App\Models\Safari::unassignedCount() : 0);
$mealCoversBadge = (int) ($stats['todayMealCovers'] ?? $stats['todayCoversTotal'] ?? 0);

$activeHome = false;
if ($currentPath === '/staff/operations_coordinator' || $currentPath === '/staff/operations_coordinator/') {
    $activeHome = (string) ($_GET['date'] ?? '') !== 'pending';
} elseif (str_starts_with($currentPath, '/staff/operations_coordinator/assign/')) {
    $activeHome = true;
}
?>

<div id="mobileSidebarDrawer" class="hidden fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Mobile Navigation Drawer">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity duration-300"></div>

    <!-- Drawer Panel -->
    <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white shadow-2xl flex flex-col z-10">
        <!-- Drawer Header -->
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-md">
                    <span class="material-symbols-outlined text-[20px]">explore</span>
                </div>
                <div>
                    <span class="font-display font-black text-sm text-[#0F172A] block leading-tight">Yala Glamping</span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        Operations Center
                    </span>
                </div>
            </div>
            <button type="button" id="mobileMenuCloseBtn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <!-- Drawer Navigation -->
        <div class="flex-1 overflow-y-auto p-3.5 space-y-3">
            <nav class="space-y-1 text-sm font-semibold">
                <div class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 mb-1">
                    Daily Operations
                </div>

                <a href="<?= url('/staff/operations_coordinator') ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-bold text-xs <?= $activeHome ? 'text-white bg-gradient-to-r from-[#F68A1E] to-[#EA580C] shadow-sm' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    <span>Operations Center</span>
                </a>

                <a href="<?= url('/staff/operations_coordinator?date=pending') ?>"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs <?= ($currentPath === '/staff/operations_coordinator' && ($_GET['date'] ?? '') === 'pending') ? 'text-white bg-gradient-to-r from-[#F68A1E] to-[#EA580C] shadow-sm' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                        <span>Pending Pairing</span>
                    </span>
                    <?php if ($globalPendingCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">
                            <?= $globalPendingCount ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="<?= url('/staff/operations_coordinator/meals') ?>"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs <?= $isOpActive('/staff/operations_coordinator/meals') ? 'text-white bg-gradient-to-r from-[#F68A1E] to-[#EA580C] shadow-sm' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[18px]">restaurant</span>
                        <span>Meal Operations</span>
                    </span>
                    <?php if ($mealCoversBadge > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black <?= $isOpActive('/staff/operations_coordinator/meals') ? 'bg-white/25 text-white' : 'bg-rose-50 text-rose-700 border border-rose-200' ?>">
                            <?= $mealCoversBadge ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="<?= url('/staff/operations_coordinator/vehicles') ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-xs <?= $isOpActive('/staff/operations_coordinator/vehicles') ? 'text-white bg-gradient-to-r from-[#F68A1E] to-[#EA580C] shadow-sm' : 'text-slate-700 hover:bg-slate-50' ?>">
                    <span class="material-symbols-outlined text-[18px]">directions_car</span>
                    <span>4x4 Safari Fleet</span>
                </a>

                <a href="<?= url('/staff/operations_coordinator/daily-report') ?>" target="_blank" rel="noopener"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                        <span>Daily Manifest (PDF)</span>
                    </span>
                    <span class="material-symbols-outlined text-[14px] text-slate-400">open_in_new</span>
                </a>
            </nav>

            <?php if (($user['role'] ?? '') === 'System Administrator'): ?>
                <div class="pt-3 border-t border-slate-100 space-y-1">
                    <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase px-3 block">
                        Other Desks
                    </span>
                    <a href="<?= url('/admin') ?>" class="flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-purple-50">
                        <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                        <span>Admin Console</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Drawer Footer -->
        <div class="p-3.5 border-t border-slate-100 bg-slate-50/70 space-y-2">
            <div class="flex items-center gap-3 px-1">
                <div class="w-8 h-8 rounded-full bg-amber-600 text-white flex items-center justify-center font-black text-xs">
                    <?= strtoupper(substr($user['full_name'] ?? 'OC', 0, 2)) ?>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-black text-[#0F172A] truncate"><?= e($user['full_name'] ?? 'Coordinator') ?></div>
                    <div class="text-[10px] text-slate-400 font-bold">Operations Coordinator</div>
                </div>
            </div>
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-600 font-bold text-xs">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </div>
</div>
