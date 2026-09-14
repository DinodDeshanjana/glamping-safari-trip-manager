<?php
/**
 * Shared Finance Officer Left Sidebar Navigation
 * Primary Brand Color: #F68A1E (Sunset Orange)
 * Complementary Palette: Slate (#0F172A), Purple/Indigo (#8B5CF6), Soft Canvas (#F8FAFC)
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

<aside id="sidebarNav" class="hidden lg:flex flex-col h-screen overflow-hidden w-64 xl:w-72 bg-white border-r border-[#E2E8F0] shrink-0 sticky top-0 z-40 select-none">
    <!-- Pinned Brand / Logo Header -->
    <div class="p-4 sm:p-5 border-b border-slate-100 shrink-0">
        <div id="sidebarHeaderRow" class="flex items-center justify-between">
            <a href="<?= url('/staff/finance') ?>" class="flex items-center gap-3 group min-w-0" id="sidebarBrandLink" title="Yala Glamping Finance Desk">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#F68A1E] to-[#EA580C] text-white flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-white">account_balance_wallet</span>
                </div>
                <div class="sidebar-brand-text min-w-0 transition-opacity">
                    <div class="font-display font-black text-base tracking-tight text-[#0F172A] leading-none truncate">
                        Yala Glamping
                    </div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-200/80 inline-block mt-1">
                        Finance Desk
                    </span>
                </div>
            </a>

            <!-- Collapse / Back Icon Button -->
            <button type="button" id="sidebarCollapseBtn" class="w-8 h-8 rounded-full border border-slate-200 hover:border-slate-300 bg-slate-50 flex items-center justify-center text-slate-400 hover:text-slate-700 transition-all cursor-pointer shrink-0" title="Toggle Sidebar">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>
        </div>
    </div>

    <!-- Scrollable Navigation Area (Hidden Native Scrollbar) -->
    <div class="flex-1 min-h-0 overflow-y-auto p-3.5 space-y-3.5 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden sidebar-scroll-area">
        <!-- Primary Navigation Links -->
        <nav class="space-y-1 text-sm font-semibold">
            <div class="sidebar-label text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 mb-1">
                Finance &amp; Treasury
            </div>

            <!-- Home / Finance Dashboard -->
            <?php $activeHome = $isFinActive('/staff/finance'); ?>
            <a href="<?= url('/staff/finance') ?>"
               class="sidebar-nav-link group relative flex items-center justify-between px-3.5 py-2.5 rounded-2xl font-black text-xs sm:text-sm transition-all duration-200 <?= $activeHome ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Finance Dashboard">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeHome ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">account_balance_wallet</span>
                    <span class="tracking-wide sidebar-label">HOME</span>
                </div>
                <?php if ($activeHome): ?>
                    <span class="sidebar-badge ml-auto w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <?php endif; ?>
            </a>

            <!-- Verify Bank Slips -->
            <?php $activePending = $isFinActive('/staff/finance/pending'); ?>
            <a href="<?= url('/staff/finance/pending') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePending ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Verify Bank Slips">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePending ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">receipt_long</span>
                    <span class="sidebar-label truncate">Verify Slips</span>
                </div>
                <?php if ($pendingCount > 0): ?>
                    <span class="sidebar-badge px-2 py-0.5 rounded-full text-[10px] font-black <?= $activePending ? 'bg-white/25 text-white' : 'bg-rose-500 text-white shadow-2xs animate-pulse' ?>">
                        <?= $pendingCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Payment Ledger -->
            <?php $activePayments = $isFinActive('/staff/finance/payments'); ?>
            <a href="<?= url('/staff/finance/payments') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activePayments ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Payment History Ledger">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activePayments ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">history</span>
                    <span class="sidebar-label truncate">Payment Ledger</span>
                </div>
            </a>

            <!-- Revenue Reports -->
            <?php $activeReports = $isFinActive('/staff/finance/reports'); ?>
            <a href="<?= url('/staff/finance/reports') ?>"
               class="sidebar-nav-link flex items-center justify-between px-3.5 py-2 rounded-xl font-bold text-xs sm:text-sm transition-colors group <?= $activeReports ? 'text-white shadow-[0_8px_18px_-4px_rgba(246,138,30,0.45)] bg-gradient-to-r from-[#F68A1E] to-[#EA580C]' : 'text-slate-600 hover:text-[#0F172A] hover:bg-slate-50' ?>" title="Financial Reports & Analytics">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="material-symbols-outlined text-[19px] shrink-0 <?= $activeReports ? 'text-white' : 'text-slate-400 group-hover:text-[#F68A1E]' ?>">monitoring</span>
                    <span class="sidebar-label truncate">Revenue Reports</span>
                </div>
            </a>
        </nav>

        <!-- Other Resort Desks -->
        <div class="pt-3 border-t border-slate-100 space-y-1">
            <span class="text-[10px] font-black tracking-wider text-slate-400 uppercase block px-3 sidebar-label">
                Other Desks
            </span>
            
            <a href="<?= url('/staff/front_office') ?>"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 transition-colors" title="Front Office Desk">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="sidebar-label truncate">Front Office Desk</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>

            <a href="<?= url('/staff/operations_coordinator') ?>"
               class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED] transition-colors" title="Safari Dispatch">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <span class="sidebar-label truncate">Safari Dispatch</span>
                </span>
                <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
            </a>

            <?php if (($user['role'] ?? '') === 'System Administrator'): ?>
                <a href="<?= url('/admin') ?>"
                   class="sidebar-desk-link flex items-center justify-between px-3.5 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-700 hover:bg-purple-50 transition-colors" title="Admin Console">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500 shrink-0"></span>
                        <span class="sidebar-label truncate">Admin Console</span>
                    </span>
                    <span class="material-symbols-outlined text-[15px] text-slate-400 sidebar-desk-arrow">arrow_forward</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar Footer: Pinned Profile & Logout (Shrink-0) -->
    <div class="sidebar-footer-container p-3.5 border-t border-[#E2E8F0] bg-slate-50/70 shrink-0 space-y-2.5">
        <div class="sidebar-user-row flex items-center gap-3 px-1">
            <div class="w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-black text-xs shrink-0 ring-2 ring-purple-200" title="<?= e($user['full_name'] ?? 'Finance Officer') ?>">
                <?= strtoupper(substr($user['full_name'] ?? 'FN', 0, 2)) ?>
            </div>
            <div class="min-w-0 flex-1 sidebar-label">
                <p class="text-xs font-black text-[#0F172A] truncate leading-tight">
                    <?= e($user['full_name'] ?? 'Finance Officer') ?>
                </p>
                <p class="text-[10px] font-semibold text-slate-400 truncate">Finance Officer</p>
            </div>
        </div>

        <div class="sidebar-footer-buttons flex items-center gap-2 pt-0.5">
            <a href="<?= url('/profile') ?>" class="sidebar-label flex-1 text-center px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C] text-xs font-bold transition-colors">
                Profile
            </a>
            <form method="post" action="<?= url('/auth/logout') ?>" class="flex-1 m-0">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-logout-btn w-full flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-bold transition-colors cursor-pointer" title="Logout">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span class="sidebar-label">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>
