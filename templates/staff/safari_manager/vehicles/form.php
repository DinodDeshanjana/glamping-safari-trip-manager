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
        <div class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">directions_car</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit 4x4 Vehicle' : 'Register New Vehicle' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Fleet details, model type, and passenger seat capacity</p>
                </div>
            </div>
            <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back to Fleet</span>
            </a>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url($item ? '/staff/safari_manager/vehicles/' . (int) $item['id'] . '/update' : '/staff/safari_manager/vehicles/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Vehicle Identifier / Name *</label>
                    <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" placeholder="e.g. Safari Jeep 01 (WP-CAA-1234)"
                           class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Vehicle Class / Type</label>
                    <select id="type" name="type" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                        <?php foreach (['4x4 Safari Jeep', 'Extended Safari Cruiser', 'Van', 'SUV', 'Other'] as $t): ?>
                            <option value="<?= e($t) ?>" <?= ($item['type'] ?? '4x4 Safari Jeep') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label for="capacity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Guest Seating Capacity *</label>
                <input type="number" id="capacity" name="capacity" required min="1" max="20" value="<?= (int) ($item['capacity'] ?? 6) ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Save Vehicle</span>
                </button>
                <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>