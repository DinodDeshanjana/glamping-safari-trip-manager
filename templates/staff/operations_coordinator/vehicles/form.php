<?php
/**
 * Modern Safari Vehicle Create/Edit Form
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Header Strip -->
        <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">directions_car</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight"><?= $item ? 'Edit 4x4 Vehicle' : 'Register New Vehicle' ?></h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Fleet details, model type, and passenger seat capacity</p>
                </div>
            </div>
            <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Back to Fleet</span>
            </a>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/staff/operations_coordinator/vehicles/' . (int) $item['id'] . '/update' : '/staff/operations_coordinator/vehicles/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-5 sm:p-6 space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Vehicle Identifier / Name *</label>
                    <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" placeholder="e.g. Safari Jeep 01 (WP-CAA-1234)"
                           class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all shadow-2xs">
                </div>
                <div>
                    <label for="type" class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Vehicle Class / Type</label>
                    <select id="type" name="type" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all shadow-2xs">
                        <?php foreach (['4x4 Safari Jeep', 'Extended Safari Cruiser', 'Van', 'SUV', 'Other'] as $t): ?>
                            <option value="<?= e($t) ?>" <?= ($item['type'] ?? '4x4 Safari Jeep') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label for="capacity" class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Guest Seating Capacity *</label>
                <input type="number" id="capacity" name="capacity" required min="1" max="20" value="<?= (int) ($item['capacity'] ?? 6) ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all shadow-2xs">
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs py-3 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Save Vehicle</span>
                </button>
                <a href="<?= url('/staff/operations_coordinator/vehicles') ?>" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all">Cancel</a>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>