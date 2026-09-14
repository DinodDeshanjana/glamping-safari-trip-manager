<?php
/**
 * Shared Finance Officer Mobile Drawer Navigation
 */

$user = $user ?? auth_user();
$currentPath = $currentPath ?? (explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0]);
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isFinActive = static function (string $target) use ($currentPath): bool {
    if ($target === '/staff/finance') {
        return $currentPath === '/staff/finance' || $currentPath === '/staff/finance/';
    }
    return $currentPath === $target || str_starts_with($currentPath, $target . '/') || str_starts_with($currentPath, $target . '?');
};

$pendingCount = $pendingCount ?? (class_exists(\App\Models\Payment::class) ? (int) \App\Models\Payment::pendingCount() : 0);
?>

<div id="mobileSidebarDrawer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden transition-opacity lg:hidden">
    <div class="fixed inset-y-0 left-0 w-72 bg-white shadow-2xl p-6 flex flex-col justify-between overflow-y-auto h-full">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <a href="<?= url('/staff/finance') ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-md shrink-0">
                        <span class="material-symbols-outlined text-[22px]">account_balance_wallet</span>
                    </div>
                    <div>
                        <div class="font-display font-black text-base text-[#0F172A] leading-tight">Yala Glamping</div>
                        <span class="text-[10px] font-extrabold uppercase text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200 inline-block mt-0.5">Finance Desk</span>
                    </div>
                </a>
                <button type="button" id="mobileMenuCloseBtn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <!-- Drawer Links -->
            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="<?= url('/staff/finance') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFinActive('/staff/finance') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[19px]">account_balance_wallet</span>
                    <span>Dashboard</span>
                </a>

                <a href="<?= url('/staff/finance/pending') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold <?= $isFinActive('/staff/finance/pending') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[19px]">receipt_long</span>
                        <span>Verify Slips</span>
                    </div>
                    <?php if ($pendingCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white shadow-2xs"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>

                <a href="<?= url('/staff/finance/payments') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFinActive('/staff/finance/payments') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[19px]">history</span>
                    <span>Payment Ledger</span>
                </a>

                <a href="<?= url('/staff/finance/reports') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold <?= $isFinActive('/staff/finance/reports') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' ?>">
                    <span class="material-symbols-outlined text-[19px]">monitoring</span>
                    <span>Revenue Reports</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-slate-100">
            <div class="text-xs font-bold text-[#0F172A] mb-2"><?= e($user['full_name'] ?? 'Finance Officer') ?></div>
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
