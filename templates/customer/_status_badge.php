<?php
$statusColors = [
    'pre_booking' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-orange-50 text-orange-700 border-orange-200',
    'payment_verified' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-sky-50 text-sky-700 border-sky-200',
    'checked_out' => 'bg-slate-100 text-slate-700 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$badgeClass = $statusColors[$status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
?>
<span class="px-3 py-1 rounded-full text-xs font-bold border <?= $badgeClass ?>">
    <?= e(ucwords(str_replace('_', ' ', (string) $status))) ?>
</span>