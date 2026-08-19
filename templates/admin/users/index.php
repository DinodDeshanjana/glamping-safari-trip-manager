<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Users &amp; Roles</h1>
        <div class="flex items-center gap-3">
            <form method="get" action="<?= url('/admin/users') ?>" class="flex items-center gap-2">
                <?php if ($currentRole !== null): ?>
                    <input type="hidden" name="role" value="<?= (int) $currentRole ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= e($currentQ) ?>" placeholder="Search name, email, phone..."
                       class="border border-stone-300 rounded-lg px-3 py-2 text-sm w-64">
                <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Search</button>
                <?php if ($currentQ !== '' || $currentRole !== null): ?>
                    <a href="<?= url('/admin/users') ?>" class="text-safari-600 hover:underline text-sm font-semibold">Clear</a>
                <?php endif; ?>
            </form>
            <a href="<?= url('/admin/users/create') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-4 py-2 rounded-lg text-sm">+ New</a>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-4">
        <a href="<?= url('/admin/users' . ($currentQ !== '' ? '?q=' . urlencode($currentQ) : '')) ?>"
           class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $currentRole === null ? 'bg-safari-600 text-white border-safari-600' : 'bg-white text-stone-600 border-stone-300 hover:border-safari-400' ?>">
            All (<?= array_sum(array_column($roleCounts, 'cnt')) ?>)
        </a>
        <?php foreach ($roleCounts as $rc): ?>
            <a href="<?= url('/admin/users?role=' . (int) $rc['id'] . ($currentQ !== '' ? '&q=' . urlencode($currentQ) : '')) ?>"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $currentRole === (int) $rc['id'] ? 'bg-safari-600 text-white border-safari-600' : 'bg-white text-stone-600 border-stone-300 hover:border-safari-400' ?>">
                <?= e($rc['role_name']) ?> (<?= (int) $rc['cnt'] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Created</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php if ($items === []): ?>
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-stone-500">
                        No users found<?= $currentQ !== '' || $currentRole !== null ? ' matching your search' : ' yet' ?>.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-semibold"><?= e($item['full_name']) ?><?= (int) $item['id'] === (int) auth_id() ? ' <span class="text-xs text-stone-400">(you)</span>' : '' ?></td>
                    <td class="px-4 py-3"><?= e($item['email']) ?></td>
                    <td class="px-4 py-3"><?= e($item['phone'] ?? '-') ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            <?= $item['role_name'] === 'System Administrator' ? 'bg-purple-100 text-purple-800'
                                : ($item['role_name'] === 'Customer' ? 'bg-stone-100 text-stone-600'
                                : 'bg-safari-100 text-safari-800') ?>">
                            <?= e($item['role_name']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3"><?= e(format_date($item['created_at'])) ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="<?= url('/admin/users/' . (int) $item['id'] . '/edit') ?>" class="text-safari-600 hover:underline font-semibold text-xs">Edit</a>
                        <?php if ((int) $item['id'] !== (int) auth_id()): ?>
                            <form method="post" action="<?= url('/admin/users/' . (int) $item['id'] . '/delete') ?>" class="inline"
                                  onsubmit="return confirm('Delete this user?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-red-600 hover:underline font-semibold text-xs ml-2">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>