<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#FFF7ED] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        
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

        <?php if ($item && $images !== []): ?>
        <!-- Gallery Card (outside main form to avoid nested <form> bug) -->
        <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(40,55,120,0.05)] border border-[#E2E8F0] p-6 sm:p-8 mb-6">
            <h2 class="font-black text-sm text-[#0F172A] mb-1">Package Gallery Photos</h2>
            <p class="text-xs text-slate-400 mb-4 font-medium">Existing photos for this package. Click × to remove an image.</p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <?php foreach ($images as $img): ?>
                    <div class="relative border border-[#E2E8F0] rounded-2xl overflow-hidden group shadow-sm">
                        <img src="<?= url($img['image_path']) ?>" alt="<?= e($item['name']) ?>" class="w-full h-28 object-cover">
                        <?php if ((int) $img['sort_order'] === 0): ?>
                            <span class="absolute top-2 left-2 bg-[#C2410C] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">Main</span>
                        <?php endif; ?>
                        <form method="post" action="<?= url('/admin/safari-packages/' . (int) $item['id'] . '/images/' . (int) $img['id'] . '/delete') ?>" class="absolute top-2 right-2">
                            <?= csrf_field() ?>
                            <button type="submit" onclick="return confirm('Remove this image?')" class="bg-white/95 hover:bg-rose-600 hover:text-white text-rose-600 rounded-full w-7 h-7 flex items-center justify-center shadow-sm transition-colors" title="Remove image">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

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
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="safari_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Safari Type *</label>
                    <select id="safari_type" name="safari_type" required class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                        <option value="Morning" <?= ($item['safari_type'] ?? 'Morning') === 'Morning' ? 'selected' : '' ?>>Morning</option>
                        <option value="Evening" <?= ($item['safari_type'] ?? '') === 'Evening' ? 'selected' : '' ?>>Evening</option>
                        <option value="Full Day" <?= ($item['safari_type'] ?? '') === 'Full Day' ? 'selected' : '' ?>>Full Day</option>
                        <option value="Night" <?= ($item['safari_type'] ?? '') === 'Night' ? 'selected' : '' ?>>Night</option>
                    </select>
                </div>
                <div>
                    <label for="start_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Operating Start Time *</label>
                    <input type="time" id="start_time" name="start_time" required
                           value="<?= e(substr((string) ($item['start_time'] ?? '06:00:00'), 0, 5)) ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
                <div>
                    <label for="end_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Operating End Time *</label>
                    <input type="time" id="end_time" name="end_time" required
                           value="<?= e(substr((string) ($item['end_time'] ?? '09:00:00'), 0, 5)) ?>"
                           class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                </div>
            </div>
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full border border-[#E2E8F0] focus:border-[#C2410C] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all" placeholder="Describe the safari drive route, highlights, and wildlife encounters"><?= e($item['description'] ?? '') ?></textarea>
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
