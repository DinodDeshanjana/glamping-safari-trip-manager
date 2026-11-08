<?php
/**
 * Shared Admin flash messages (success / error / warning / info).
 * Included by admin screens that perform actions so the administrator gets
 * visible confirmation instead of a silent redirect.
 */
$adminFlashStyles = [
    'success' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'check_circle'],
    'error' => ['bg-rose-50 text-rose-700 border-rose-200', 'error'],
    'warning' => ['bg-amber-50 text-amber-800 border-amber-200', 'warning'],
    'info' => ['bg-sky-50 text-sky-700 border-sky-200', 'info'],
];
?>
<?php foreach (['success', 'error', 'warning', 'info'] as $adminFlashType): ?>
    <?php if (has_flash($adminFlashType)): ?>
        <?php [$adminFlashClass, $adminFlashIcon] = $adminFlashStyles[$adminFlashType]; ?>
        <div class="rounded-2xl border px-4 py-3 text-xs font-semibold space-y-1 <?= $adminFlashClass ?>">
            <?php foreach (flash($adminFlashType) as $adminFlashMessage): ?>
                <p class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[16px]"><?= $adminFlashIcon ?></span>
                    <span><?= e($adminFlashMessage) ?></span>
                </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
