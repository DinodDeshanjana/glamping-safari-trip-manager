<?php include __DIR__ . '/../../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit Guide' : 'New Guide' ?></h1>

    <form method="post" action="<?= url($item ? '/staff/safari_manager/guides/' . (int) $item['id'] . '/update' : '/staff/safari_manager/guides/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Name *</label>
            <input type="text" id="name" name="name" required value="<?= e($item['name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="skill" class="block text-sm font-medium mb-1">Skill / Speciality</label>
            <input type="text" id="skill" name="skill" value="<?= e($item['skill'] ?? '') ?>" placeholder="e.g. Bird Watching Specialist" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= e($item['phone'] ?? '') ?>" placeholder="e.g. 0711112222" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/staff/safari_manager/guides') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../../layouts/footer.php'; ?>