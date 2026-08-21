<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header Strip -->
        <div class="mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">loyalty</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit Promotion ' . e($item['code']) : 'New Promotion Coupon' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Configure promotional discount codes, limits, and valid time windows</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/admin/promotions/' . (int) $item['id'] . '/update' : '/admin/promotions/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Coupon Code *</label>
                    <input type="text" id="code" name="code" required value="<?= e($item['code'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm font-mono font-bold text-[#C2410C] bg-[#F8FAFC] uppercase outline-none transition-all" placeholder="e.g. WILD20">
                </div>
                <div>
                    <label for="discount_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Discount Type</label>
                    <select id="discount_type" name="discount_type" class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                        <option value="percent" <?= ($item['discount_type'] ?? 'percent') === 'percent' ? 'selected' : '' ?>>Percentage (%)</option>
                        <option value="fixed" <?= ($item['discount_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Fixed (LKR)</option>
                    </select>
                </div>
                <div>
                    <label for="value" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Value *</label>
                    <input type="number" id="value" name="value" min="0.01" step="0.01" required
                           value="<?= e($item['value'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="valid_from" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Valid From *</label>
                    <input type="date" id="valid_from" name="valid_from" required value="<?= e($item['valid_from'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="valid_to" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Valid To *</label>
                    <input type="date" id="valid_to" name="valid_to" required value="<?= e($item['valid_to'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="min_nights" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Min Nights</label>
                    <input type="number" id="min_nights" name="min_nights" min="1" value="<?= e($item['min_nights'] ?? 1) ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Promotion
                </button>
                <a href="<?= url('/admin/promotions') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>