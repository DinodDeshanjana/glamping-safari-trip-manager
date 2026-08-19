<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Notifications</h1>
        <?php if ($unreadCount > 0): ?>
            <form method="post" action="<?= url('/notifications/read-all') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="bg-safari-600 hover:bg-safari-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Mark all as read
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($notifications === []): ?>
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center">
            <div class="text-5xl mb-3">🔔</div>
            <h2 class="text-xl font-bold text-stone-700 mb-2">No notifications</h2>
            <p class="text-stone-500">You are all caught up.</p>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
            <ul class="divide-y divide-stone-100">
                <?php foreach ($notifications as $n): ?>
                    <li data-notif-item="<?= (int) $n['id'] ?>" class="flex items-start justify-between gap-4 px-5 py-4 <?= (int) $n['is_read'] ? '' : 'bg-safari-50' ?>">
                        <a href="<?= e(notification_url($n)) ?>"
                           <?= (int) $n['is_read'] ? '' : 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' ?>
                           class="flex-1 min-w-0">
                            <p data-notif-msg class="text-sm <?= (int) $n['is_read'] ? 'text-stone-600' : 'text-stone-900 font-semibold' ?>"><?= e($n['message']) ?></p>
                            <p class="text-xs text-stone-400 mt-0.5">
                                <?= e(format_datetime($n['created_at'])) ?>
                                <?php if (!$n['is_read']): ?>
                                    <span data-notif-unread-label class="ml-2 text-safari-600 font-semibold">Unread</span>
                                <?php endif; ?>
                            </p>
                        </a>
                        <?php if (!$n['is_read']): ?>
                            <form data-notif-form method="post" action="<?= url('/notifications/' . (int) $n['id'] . '/read') ?>" class="shrink-0">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-xs text-safari-600 hover:underline font-semibold">Mark read</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>