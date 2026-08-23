<?php
/**
 * Modern Safari Naturalist Guides Management Index
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">person_search</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Naturalist Guides Team</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Manage safari guides and wildlife specialists for game drive assignments</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="<?= url('/staff/safari_manager') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Back to Dispatch</span>
                </a>
                <a href="<?= url('/staff/safari_manager/guides/create') ?>" class="inline-flex items-center gap-2 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>+ New Guide</span>
                </a>
            </div>
        </div>

        <!-- Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                <h3 class="font-black text-sm text-[#0F172A] font-display">Registered Guides (<?= count($items) ?>)</h3>
            </div>

            <?php if ($items === []): ?>
                <div class="p-16 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">person_off</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Guides Registered Yet</p>
                    <p class="mt-1">Add your first naturalist guide to start assigning game drives.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3.5 text-left">Guide Name</th>
                                <th class="px-4 py-3.5 text-left">Skill / Speciality</th>
                                <th class="px-4 py-3.5 text-left">Contact Phone</th>
                                <th class="px-4 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($items as $item): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5 font-bold text-[#0F172A] flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-xl bg-[#FFF7ED] text-[#F68A1E] font-black flex items-center justify-center text-xs border border-[#FED7AA]/50 shadow-2xs">
                                            <?= strtoupper(substr((string) $item['name'], 0, 1)) ?>
                                        </div>
                                        <span class="text-xs"><?= e($item['name']) ?></span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <?php if ($item['skill']): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                                                <?= e($item['skill']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-400 text-xs">General Naturalist</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-600 text-xs"><?= e($item['phone'] ?? '-') ?></td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <a href="<?= url('/staff/safari_manager/guides/' . (int) $item['id'] . '/edit') ?>" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200 hover:border-[#FED7AA] font-bold text-xs transition-colors inline-block cursor-pointer">Edit</a>
                                        <form method="post" action="<?= url('/staff/safari_manager/guides/' . (int) $item['id'] . '/delete') ?>" class="inline"
                                              onsubmit="return confirm('Delete guide <?= e($item['name']) ?>?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors ml-1.5 cursor-pointer">Delete</button>
                                        </form>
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

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>