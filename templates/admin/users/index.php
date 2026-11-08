<?php
/**
 * Admin Users & Roles Index View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-6">

        <?php include __DIR__ . '/../_flash.php'; ?>
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">manage_accounts</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Users &amp; Roles</h1>
                    <p class="text-xs text-slate-500 font-medium">Manage team members, administrative permissions, and customer accounts</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-2.5">
                <form method="get" action="<?= url('/admin/users') ?>" class="flex items-center gap-2">
                    <?php if ($currentRole !== null): ?>
                        <input type="hidden" name="role" value="<?= (int) $currentRole ?>">
                    <?php endif; ?>
                    <input type="text" name="q" value="<?= e($currentQ) ?>" placeholder="Search user or email..."
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-full px-4 py-2 text-xs font-medium text-[#0F172A] bg-[#F8FAFC] outline-none w-52 shadow-sm">
                    <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-4 py-2 rounded-full text-xs font-bold transition-all shadow-sm cursor-pointer">Search</button>
                    <?php if ($currentQ !== '' || $currentRole !== null): ?>
                        <a href="<?= url('/admin/users') ?>" class="text-xs text-[#C2410C] hover:underline font-bold px-2">Clear</a>
                    <?php endif; ?>
                </form>
                <a href="<?= url('/admin/users/create') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    New User
                </a>
            </div>
        </div>

        <!-- Role Filter Pills -->
        <div data-reveal data-reveal-delay="50" class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/admin/users' . ($currentQ !== '' ? '?q=' . urlencode($currentQ) : '')) ?>"
               class="px-4 py-2 rounded-full text-xs font-bold transition-all <?= $currentRole === null ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/20' : 'bg-white text-slate-600 border border-[#E2E8F0] hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                All Users (<?= array_sum(array_column($roleCounts, 'cnt')) ?>)
            </a>
            <?php foreach ($roleCounts as $rc): ?>
                <?php $rcId = (int) ($rc['role_id'] ?? $rc['id'] ?? 0); $rcName = (string) ($rc['name'] ?? $rc['role_name'] ?? ''); ?>
                <a href="<?= url('/admin/users?role=' . $rcId . ($currentQ !== '' ? '&q=' . urlencode($currentQ) : '')) ?>"
                   class="px-4 py-2 rounded-full text-xs font-bold transition-all <?= (int) $currentRole === $rcId ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/20' : 'bg-white text-slate-600 border border-[#E2E8F0] hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">
                    <?= e($rcName) ?> (<?= (int) $rc['cnt'] ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Users Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-sm border-collapse min-w-[700px]">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-5 py-4 text-left">User Name</th>
                        <th class="px-4 py-4 text-left">Email Address</th>
                        <th class="px-4 py-4 text-left">Contact</th>
                        <th class="px-4 py-4 text-left">Role Access</th>
                        <th class="px-4 py-4 text-left">Status</th>
                        <th class="px-4 py-4 text-left">Created Date</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if ($items === []): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                No users found<?= $currentQ !== '' || $currentRole !== null ? ' matching your search query' : '' ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($items as $item): ?>
                        <?php $isActive = (int) ($item['is_active'] ?? 1) === 1; ?>
                        <tr class="hover:bg-[#FFFBF5]/60 transition-colors <?= $isActive ? '' : 'bg-slate-50/70 opacity-70' ?>">
                            <td class="px-5 py-4 font-bold text-[#0F172A]">
                                <?= e($item['full_name']) ?>
                                <?php if ((int) $item['id'] === (int) auth_id()): ?>
                                    <span class="text-[10px] bg-[#FFF7ED] text-[#C2410C] px-2 py-0.5 rounded-full font-bold ml-1.5 border border-[#FED7AA]">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 text-xs font-semibold text-slate-600"><?= e($item['email']) ?></td>
                            <td class="px-4 py-4 text-xs text-slate-500"><?= e($item['phone'] ?? '-') ?></td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold border
                                    <?= $item['role_name'] === 'System Administrator' ? 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]'
                                        : ($item['role_name'] === 'Customer' ? 'bg-slate-100 text-slate-600 border-slate-200'
                                        : 'bg-sky-50 text-sky-700 border-sky-200') ?>">
                                    <?= e($item['role_name']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <?php if ($isActive): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-500"><?= e(format_date($item['created_at'])) ?></td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="<?= url('/admin/users/' . (int) $item['id'] . '/edit') ?>" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] font-bold text-xs transition-colors inline-block">Edit</a>
                                <?php if ((int) $item['id'] !== (int) auth_id()): ?>
                                    <?php if ($isActive): ?>
                                        <form method="post" action="<?= url('/admin/users/' . (int) $item['id'] . '/deactivate') ?>" class="inline"
                                              onsubmit="return confirm('Deactivate this account? The user will no longer be able to sign in. Bookings and payment history are kept.');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors ml-1.5">Deactivate</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" action="<?= url('/admin/users/' . (int) $item['id'] . '/activate') ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs transition-colors ml-1.5">Activate</button>
                                        </form>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>