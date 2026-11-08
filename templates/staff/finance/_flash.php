<?php
/**
 * Shared Finance flash messages (success / error / warning / info).
 * Included by the finance screens that perform actions so the officer gets
 * visible confirmation without leaving the finance area.
 */
$financeFlashStyles = [
    'success' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'check_circle'],
    'error' => ['bg-rose-50 text-rose-700 border-rose-200', 'error'],
    'warning' => ['bg-amber-50 text-amber-800 border-amber-200', 'warning'],
    'info' => ['bg-sky-50 text-sky-700 border-sky-200', 'info'],
];
?>
<?php foreach (['success', 'error', 'warning', 'info'] as $financeFlashType): ?>
    <?php if (has_flash($financeFlashType)): ?>
        <?php [$financeFlashClass, $financeFlashIcon] = $financeFlashStyles[$financeFlashType]; ?>
        <div class="rounded-2xl border px-4 py-3 text-xs font-semibold space-y-1 <?= $financeFlashClass ?>">
            <?php foreach (flash($financeFlashType) as $financeFlashMessage): ?>
                <p class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[16px]"><?= $financeFlashIcon ?></span>
                    <span><?= e($financeFlashMessage) ?></span>
                </p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
