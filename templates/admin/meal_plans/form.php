<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header Strip -->
        <div class="mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">restaurant</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit Meal Plan' : 'New Meal Plan' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Configure board plan settings, meal timing, and pricing</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/admin/meal-plans/' . (int) $item['id'] . '/update' : '/admin/meal-plans/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Plan Name *</label>
                <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all" placeholder="e.g. Full Board Safari Gourmet">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="plan_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Plan Type</label>
                    <select id="plan_type" name="plan_type" class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                        <option value="recurring" <?= ($item['plan_type'] ?? 'recurring') === 'recurring' ? 'selected' : '' ?>>Recurring (per night)</option>
                        <option value="one_time" <?= ($item['plan_type'] ?? '') === 'one_time' ? 'selected' : '' ?>>One-time (per stay/meal)</option>
                    </select>
                </div>
                <div>
                    <label for="base_price_per_person" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Base Price Per Person</label>
                    <input type="number" id="base_price_per_person" name="base_price_per_person" min="0" step="0.01"
                           value="<?= e($item['base_price_per_person'] ?? '0') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">Set to 0 for dietary preference flags (Vegetarian/Vegan/Kids).</p>
                </div>
            </div>
            <div>
                <label for="meal_time_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Assigned Meal Schedule</label>
                <select id="meal_time_id" name="meal_time_id" class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    <option value="">-- Not a fixed single meal (All-day / General) --</option>
                    <?php foreach ($mealTimes as $mt): ?>
                        <option value="<?= (int) $mt['id'] ?>" <?= (int) ($item['meal_time_id'] ?? 0) === (int) $mt['id'] ? 'selected' : '' ?>>
                            <?= e($mt['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"><?= e($item['description'] ?? '') ?></textarea>
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Meal Plan
                </button>
                <a href="<?= url('/admin/meal-plans') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>