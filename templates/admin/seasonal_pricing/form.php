<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header Strip -->
        <div class="mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">event_repeat</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit Seasonal Rule' : 'New Seasonal Rule' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Configure date intervals and pricing multiplier factors</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/admin/seasonal-pricing/' . (int) $item['id'] . '/update' : '/admin/seasonal-pricing/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div>
                <label for="season_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Season / Holiday Name *</label>
                <input type="text" id="season_name" name="season_name" required value="<?= e($item['season_name'] ?? '') ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all" placeholder="e.g. Peak Wildlife Migration Season">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="start_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" required value="<?= e($item['start_date'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-xs text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">End Date *</label>
                    <input type="date" id="end_date" name="end_date" required value="<?= e($item['end_date'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-xs text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="multiplier" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Multiplier *</label>
                    <input type="number" id="multiplier" name="multiplier" min="0.01" max="5" step="0.01" required
                           value="<?= e($item['multiplier'] ?? '1.00') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">1.20 = +20% surge, 0.85 = 15% off</p>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Rule
                </button>
                <a href="<?= url('/admin/seasonal-pricing') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>