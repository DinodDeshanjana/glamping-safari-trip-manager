<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Tent Type' : 'New Tent Type' ?></h1>

    <form method="post" enctype="multipart/form-data" action="<?= url($item ? '/admin/tent-types/' . (int) $item['id'] . '/update' : '/admin/tent-types/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Name *</label>
            <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="capacity" class="block text-sm font-medium mb-1">Capacity *</label>
                <input type="number" id="capacity" name="capacity" min="1" required value="<?= e($item['capacity'] ?? 2) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="base_price_per_night" class="block text-sm font-medium mb-1">Base price per night *</label>
                <input type="number" id="base_price_per_night" name="base_price_per_night" min="0" step="0.01" required
                       value="<?= e($item['base_price_per_night'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="has_ac" value="1" <?= (int) ($item['has_ac'] ?? 0) ? 'checked' : '' ?> class="h-4 w-4"> Air conditioning
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="has_private_bath" value="1" <?= (int) ($item['has_private_bath'] ?? 1) ? 'checked' : '' ?> class="h-4 w-4"> Private bath
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="has_private_pool" value="1" <?= (int) ($item['has_private_pool'] ?? 0) ? 'checked' : '' ?> class="h-4 w-4"> Private pool
            </label>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea id="description" name="description" rows="3" class="w-full border border-stone-300 rounded-lg px-3 py-2"><?= e($item['description'] ?? '') ?></textarea>
        </div>

        <div class="border-t border-stone-200 pt-4">
            <h2 class="font-bold text-safari-800 mb-1">Tent Images</h2>
            <p class="text-xs text-stone-500 mb-4">Upload one or more photos for this tent type. The first image is used as the main photo. JPG, PNG, WEBP or AVIF, max 4MB each.</p>

            <?php if ($item && $images !== []): ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                    <?php foreach ($images as $img): ?>
                        <div class="relative border border-stone-200 rounded-xl overflow-hidden group">
                            <img src="<?= url($img['image_path']) ?>" alt="<?= e($item['name']) ?>" class="w-full h-28 object-cover">
                            <?php if ((int) $img['sort_order'] === 0): ?>
                                <span class="absolute top-2 left-2 bg-safari-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Main</span>
                            <?php endif; ?>
                            <form method="post" action="<?= url('/admin/tent-types/' . (int) $item['id'] . '/images/' . (int) $img['id'] . '/delete') ?>" class="absolute top-2 right-2">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-white/95 hover:bg-red-600 hover:text-white text-red-600 rounded-full w-7 h-7 flex items-center justify-center shadow-sm transition-colors" title="Remove image">
                                    <span class="material-symbols-outlined text-[16px]">close</span>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <label class="block">
                <span class="text-sm font-medium mb-1 block">Add images</span>
                <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                       class="w-full text-sm text-stone-600 border border-stone-300 rounded-lg p-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-safari-600 file:text-white hover:file:bg-safari-700">
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/tent-types') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>