<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6"><?= $item ? 'Edit User' : 'New User' ?></h1>

    <form method="post" action="<?= url($item ? '/admin/users/' . (int) $item['id'] . '/update' : '/admin/users/store') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="full_name" class="block text-sm font-medium mb-1">Full name *</label>
            <input type="text" id="full_name" name="full_name" required value="<?= e($item['full_name'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email *</label>
                <input type="email" id="email" name="email" required value="<?= e($item['email'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= e($item['phone'] ?? '') ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="role_id" class="block text-sm font-medium mb-1">Role</label>
                <select id="role_id" name="role_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= (int) $role['id'] ?>" <?= (int) ($item['role_id'] ?? 1) === (int) $role['id'] ? 'selected' : '' ?>>
                            <?= e($role['role_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium mb-1"><?= $item ? 'New password (optional)' : 'Password *' ?></label>
                <input type="password" id="password" name="password" minlength="8" <?= $item ? '' : 'required' ?>
                       class="w-full border border-stone-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">Save</button>
            <a href="<?= url('/admin/users') ?>" class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>