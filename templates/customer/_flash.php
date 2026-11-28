<?php
/**
 * Shared customer flash messages (success / error / warning / info).
 *
 * Every customer action screen sets flash messages on redirect (booking steps,
 * profile, cancellations, payment uploads) but most templates never rendered
 * them, so failures bounced the user back with no feedback at all. Including
 * this partial right after the page header makes every one of those messages
 * visible.
 */

$customerFlashStyles = [
    'success' => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'text-emerald-600', 'check_circle'],
    'error'   => ['bg-rose-50 border-rose-200 text-rose-800', 'text-rose-600', 'error'],
    'warning' => ['bg-amber-50 border-amber-200 text-amber-800', 'text-amber-600', 'warning'],
    'info'    => ['bg-sky-50 border-sky-200 text-sky-800', 'text-sky-600', 'info'],
];

$customerFlashLines = [];
foreach ($customerFlashStyles as $customerFlashType => $customerFlashStyle) {
    if (!has_flash($customerFlashType)) {
        continue;
    }
    foreach (flash($customerFlashType) as $customerFlashMessage) {
        $customerFlashLines[] = [$customerFlashStyle, $customerFlashMessage];
    }
}

if ($customerFlashLines === []) {
    return;
}
?>
<div class="space-y-3 mb-6">
    <?php foreach ($customerFlashLines as [$customerFlashStyle, $customerFlashMessage]): ?>
        <?php [$customerFlashBg, $customerFlashIconColor, $customerFlashIcon] = $customerFlashStyle; ?>
        <div class="rounded-2xl border p-4 flex items-start gap-3 text-sm shadow-xs animate-fadeIn <?= $customerFlashBg ?>">
            <span class="material-symbols-outlined <?= $customerFlashIconColor ?> text-[22px] leading-none"><?= $customerFlashIcon ?></span>
            <p class="font-bold flex-1"><?= e($customerFlashMessage) ?></p>
        </div>
    <?php endforeach; ?>
</div>
