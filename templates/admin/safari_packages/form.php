<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header Strip -->
        <div class="mb-6 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(40,55,120,0.04)] border border-[#E2E8F0] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] flex items-center justify-center text-[#C2410C] shadow-sm">
                    <span class="material-symbols-outlined text-[22px]">pets</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display"><?= $item ? 'Edit Safari Package' : 'New Safari Package' ?></h1>
                    <p class="text-xs text-slate-500 font-medium">Configure safari itinerary, slots, pricing, and showcase photos</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" enctype="multipart/form-data" action="<?= url($item ? '/admin/safari-packages/' . (int) $item['id'] . '/update' : '/admin/safari-packages/store') ?>" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5">
            <?= csrf_field() ?>
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Package Name *</label>
                <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>"
                       class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all" placeholder="e.g. Yala Dawn Leopard Safari">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="duration" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Duration</label>
                    <input type="text" id="duration" name="duration" placeholder="e.g. 3.5 Hours" value="<?= e($item['duration'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="base_price_per_person" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Base Price Per Person *</label>
                    <input type="number" id="base_price_per_person" name="base_price_per_person" min="0" step="0.01" required
                           value="<?= e($item['base_price_per_person'] ?? '') ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
            </div>
            <div>
                <label for="time_slot_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Time Slot *</label>
                <select id="time_slot_id" name="time_slot_id" required class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    <option value="">-- Select a time slot --</option>
                    <?php foreach ($slots as $slot): ?>
                        <option value="<?= (int) $slot['id'] ?>" <?= (int) ($item['time_slot_id'] ?? 0) === (int) $slot['id'] ? 'selected' : '' ?>>
                            <?= e($slot['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all"><?= e($item['description'] ?? '') ?></textarea>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <h2 class="font-black text-sm text-[#0F172A] mb-1">Package Images</h2>
                <p class="text-xs text-slate-400 mb-4 font-medium">Upload one or more photos for this package. JPG, PNG, WEBP or AVIF, max 4MB each.</p>
                <label class="block">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 block">Add Images</span>
                    <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                           class="w-full text-xs text-slate-600 border border-[#E2E8F0] bg-[#F8FAFC] rounded-2xl p-3 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#FFF7ED] file:text-[#C2410C] file:font-bold hover:file:bg-[#FED7AA]">
                </label>
            </div>

            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="flex-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Package
                </button>
                <a href="<?= url('/admin/safari-packages') ?>" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-sm transition-all">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
