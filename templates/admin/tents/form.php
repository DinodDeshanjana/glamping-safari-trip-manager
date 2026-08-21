<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header Strip -->
        <div class="mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">cottage</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit Tent ' . e($item['tent_number']) : 'New Tent Unit' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Configure tent identifiers, types, and operational availability</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/admin/tents/' . (int) $item['id'] . '/update' : '/admin/tents/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tent_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tent Number / ID *</label>
                    <input type="text" id="tent_number" name="tent_number" required value="<?= e($item['tent_number'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] uppercase outline-none transition-all" placeholder="e.g. T-01">
                </div>
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Operational Status</label>
                    <select id="status" name="status" class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all capitalize">
                        <?php foreach (['available', 'maintenance', 'occupied'] as $s): ?>
                            <option value="<?= e($s) ?>" <?= ($item['status'] ?? 'available') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label for="tent_type_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tent Category / Type *</label>
                <select id="tent_type_id" name="tent_type_id" required class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int) $type['id'] ?>" <?= (int) ($item['tent_type_id'] ?? 0) === (int) $type['id'] ? 'selected' : '' ?>>
                            <?= e($type['name']) ?> (Capacity: <?= (int) $type['capacity'] ?> guests)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Tent
                </button>
                <a href="<?= url('/admin/tents') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>