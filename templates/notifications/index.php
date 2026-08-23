<?php
/**
 * Modern Notifications Center View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';

$backUrl = '/dashboard';
$backLabel = 'Back to My Bookings';

switch ($role) {
    case 'System Administrator':
        $backUrl = '/admin';
        $backLabel = 'Back to Admin Control Center';
        break;
    case 'Front Office Officer':
        $backUrl = '/staff/front_office';
        $backLabel = 'Back to Front Office';
        break;
    case 'Operations Coordinator':
        $backUrl = '/staff/operations_coordinator';
        $backLabel = 'Back to Safari Dispatch';
        break;
    case 'Finance Officer':
        $backUrl = '/staff/finance';
        $backLabel = 'Back to Finance Desk';
        break;
}
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Header Strip -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">notifications</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Notification Center</h1>
                    <p class="text-xs text-slate-500 font-medium">Real-time alerts, booking updates &amp; administrative notices</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="<?= url($backUrl) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span><?= e($backLabel) ?></span>
                </a>
                <?php if ($unreadCount > 0): ?>
                    <form method="post" action="<?= url('/notifications/read-all') ?>" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-4 py-2 rounded-full shadow-md shadow-orange-500/20 transition-all">
                            <span class="material-symbols-outlined text-[16px]">done_all</span>
                            <span>Mark all as read</span>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notifications Content Card -->
        <?php if ($notifications === []): ?>
            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-12 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)] space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-[32px]">task_alt</span>
                </div>
                <h3 class="text-lg font-bold text-[#0F172A]">All Caught Up!</h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">You have no new alerts or pending notices at this time.</p>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-4 px-6 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Activity Stream (<?= count($notifications) ?>)</span>
                    <?php if ($unreadCount > 0): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <?= $unreadCount ?> Unread
                        </span>
                    <?php endif; ?>
                </div>

                <ul class="divide-y divide-slate-100 text-xs">
                    <?php foreach ($notifications as $n): ?>
                        <?php $isUnread = !(int) $n['is_read']; ?>
                        <li data-notif-item="<?= (int) $n['id'] ?>"
                            class="flex items-start justify-between gap-4 p-5 transition-colors <?= $isUnread ? 'bg-[#FFFBF5]/90 hover:bg-[#FFF7ED]' : 'hover:bg-slate-50/80' ?>">
                            
                            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5 <?= $isUnread ? 'bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]' : 'bg-slate-100 text-slate-400' ?>">
                                    <span class="material-symbols-outlined text-[18px]"><?= $isUnread ? 'notifications_active' : 'mark_chat_read' ?></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="<?= e(notification_url($n)) ?>"
                                       <?= $isUnread ? 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' : '' ?>
                                       class="block group">
                                        <p class="text-sm font-semibold transition-colors <?= $isUnread ? 'text-[#0F172A] group-hover:text-[#C2410C]' : 'text-slate-600 group-hover:text-[#0F172A]' ?>">
                                            <?= e($n['message']) ?>
                                        </p>
                                        <div class="flex items-center gap-2 mt-1.5">
                                            <span class="text-[11px] text-slate-400 font-medium"><?= e(format_datetime($n['created_at'])) ?></span>
                                            <?php if ($isUnread): ?>
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E]"></span>
                                                <span class="text-[10px] font-bold text-[#C2410C] uppercase tracking-wider">New</span>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <?php if ($isUnread): ?>
                                <form method="post" action="<?= url('/notifications/' . (int) $n['id'] . '/read') ?>" class="shrink-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                                        Mark read
                                    </button>
                                </form>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>