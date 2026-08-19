<?php
$statusColors = [
    'pre_booking' => 'bg-stone-100 text-stone-700',
    'payment_pending' => 'bg-amber-100 text-amber-800',
    'payment_slip_uploaded' => 'bg-sky-100 text-sky-800',
    'payment_verified' => 'bg-teal-100 text-teal-800',
    'confirmed' => 'bg-emerald-100 text-emerald-800',
    'checked_in' => 'bg-emerald-100 text-emerald-800',
    'checked_out' => 'bg-stone-100 text-stone-600',
    'completed' => 'bg-stone-100 text-stone-600',
    'cancelled' => 'bg-red-100 text-red-700',
];
$badgeClass = $statusColors[$status] ?? 'bg-stone-100 text-stone-700';
?>
<span class="px-3 py-1 rounded-lg text-xs font-semibold <?= $badgeClass ?>">
    <?= e(str_replace('_', ' ', $status)) ?>
</span>