<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Strip -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">restaurant</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Dining & Meal Plans</h1>
                    <p class="text-xs text-slate-500 font-medium">Manage board options, meal slots, and culinary pricing</p>
                </div>
            </div>
            <a href="<?= url('/admin/meal-plans/create') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 transition-all">
                <span class="material-symbols-outlined text-[16px]">add</span>
                New Meal Plan
            </a>
        </div>

        <!-- Search Bar -->
        <form method="get" action="<?= url('/admin/meal-plans') ?>" class="mb-6 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-[20px] pointer-events-none">search</span>
                <input type="text" name="q" value="<?= e($q ?? '') ?>" placeholder="Search by plan name, type, description or schedule..."
                       class="w-full bg-white border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl pl-11 pr-4 py-3 text-sm text-[#0F172A] outline-none transition-all shadow-sm">
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 bg-[#0F172A] hover:bg-[#C2410C] text-white font-bold text-xs px-6 py-3 rounded-2xl shadow-md transition-all">
                <span class="material-symbols-outlined text-[16px]">search</span>
                Search
            </button>
            <?php if (($q ?? '') !== ''): ?>
                <a href="<?= url('/admin/meal-plans') ?>" class="inline-flex items-center justify-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-5 py-3 rounded-2xl transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                    Clear
                </a>
            <?php endif; ?>
        </form>

        <!-- Table Card -->
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] overflow-hidden">
            <?php if ($items === []): ?>
                <div class="py-14 text-center">
                    <span class="material-symbols-outlined text-[40px] text-slate-300 block mb-2">search_off</span>
                    <p class="text-sm font-bold text-slate-500">No meal plans found<?= ($q ?? '') !== '' ? ' for "' . e($q) . '"' : '' ?>.</p>
                    <p class="text-xs text-slate-400 mt-1">Try a different search term or clear the filter.</p>
                </div>
            <?php else: ?>
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-sm border-collapse min-w-[720px]">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-5 py-4 text-left">Plan Name</th>
                        <th class="px-4 py-4 text-left">Plan Type</th>
                        <th class="px-4 py-4 text-left">Meal Schedule</th>
                        <th class="px-4 py-4 text-right">Price/Person</th>
                        <th class="px-4 py-4 text-left">Description</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                            <td class="px-5 py-4 font-bold text-[#0F172A]"><?= e($item['name']) ?></td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold capitalize border <?= $item['plan_type'] === 'recurring' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-sky-50 text-sky-700 border-sky-200' ?>">
                                    <?= e($item['plan_type']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] text-xs font-bold px-2.5 py-0.5 rounded-full flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[13px]"><?= ($item['meal_type'] ?? '') === 'Dinner' ? 'dark_mode' : (($item['meal_type'] ?? '') === 'Lunch' ? 'wb_sunny' : 'wb_twilight') ?></span>
                                        <span><?= e($item['meal_type'] ?? $item['meal_name'] ?? 'Breakfast') ?></span>
                                    </span>
                                    <?php if (!empty($item['start_time']) && !empty($item['end_time'])): ?>
                                        <span class="text-[11px] font-mono text-slate-500 font-semibold pl-1">
                                            <?= e(substr((string) $item['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $item['end_time'], 0, 5)) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-right font-black text-[#0F172A]">
                                <?= (float) $item['base_price_per_person'] > 0 ? lkr($item['base_price_per_person']) : '<span class="text-slate-400 font-normal">Included / Flag</span>' ?>
                            </td>
                            <td class="px-4 py-4 text-slate-500 text-xs max-w-xs truncate"><?= e($item['description']) ?></td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="<?= url('/admin/meal-plans/' . (int) $item['id'] . '/edit') ?>" class="px-3.5 py-1.5 rounded-xl bg-[#FFF7ED] hover:bg-[#FED7AA] text-[#C2410C] font-bold text-xs transition-colors inline-block">Edit</a>
                                <form method="post" action="<?= url('/admin/meal-plans/' . (int) $item['id'] . '/delete') ?>" class="inline"
                                      onsubmit="return confirm('Delete this meal plan?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors ml-1.5">Delete</button>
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

<?php include __DIR__ . '/../../layouts/footer.php'; ?>