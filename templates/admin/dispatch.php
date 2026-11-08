<?php
/**
 * Admin-native Safari Dispatch screen.
 *
 * Uses the same DispatchService rules as the Operations Coordinator dashboard,
 * but renders inside the admin layout so the administrator never leaves /admin.
 */
include __DIR__ . '/../layouts/header.php';

$safariStatusColors = [
    'scheduled' => 'bg-amber-50 text-amber-800 border-amber-200',
    'assigned' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'ready' => 'bg-sky-50 text-sky-700 border-sky-200',
    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];

$flashStyles = [
    'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'error' => 'bg-rose-50 text-rose-700 border-rose-200',
    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
    'info' => 'bg-sky-50 text-sky-700 border-sky-200',
];

$filters = [
    'today' => 'Today',
    'tomorrow' => 'Tomorrow',
    'upcoming' => 'Upcoming',
    'pending' => 'Unassigned',
    'all' => 'All',
];

$filterUrl = static function (string $mode, string $currentPath): string {
    return url('/admin/dispatch') . ($mode === '' ? '' : '?date=' . $mode);
};
?>

<div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-6">

        <?php foreach (['success', 'error', 'warning', 'info'] as $flashType): ?>
            <?php if (has_flash($flashType)): ?>
                <div class="rounded-2xl border px-4 py-3 text-xs font-semibold space-y-1 <?= $flashStyles[$flashType] ?>">
                    <?php foreach (flash($flashType) as $flashMessage): ?>
                        <p class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px]"><?= $flashType === 'success' ? 'check_circle' : ($flashType === 'error' ? 'error' : 'info') ?></span>
                            <span><?= e($flashMessage) ?></span>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- Header Strip -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0]">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">explore</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Safari Dispatch</h1>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium">Assign 4x4 jeeps and drivers to confirmed safaris — without leaving the admin area.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/admin/bookings') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all">
                    <span class="material-symbols-outlined text-[16px]">calendar_month</span> All Bookings
                </a>
                <a href="<?= url('/admin/dispatch?date=pending') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[16px]">pending_actions</span>
                    <?= (int) ($stats['globalPending'] ?? 0) ?> Awaiting Assignment
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">
            <?php
            $statCards = [
                ['label' => 'Shown', 'value' => (int) ($stats['total'] ?? 0), 'icon' => 'format_list_bulleted', 'tone' => 'slate'],
                ['label' => 'Unassigned', 'value' => (int) ($stats['pending'] ?? 0), 'icon' => 'hourglass_top', 'tone' => 'amber'],
                ['label' => 'Assigned', 'value' => (int) ($stats['assigned'] ?? 0), 'icon' => 'directions_car', 'tone' => 'emerald'],
                ['label' => 'Ready', 'value' => (int) ($stats['ready'] ?? 0), 'icon' => 'verified', 'tone' => 'sky'],
                ['label' => 'In Progress', 'value' => (int) ($stats['inProgress'] ?? 0), 'icon' => 'route', 'tone' => 'teal'],
                ['label' => 'Fleet', 'value' => (int) ($stats['vehicles'] ?? 0), 'icon' => 'local_shipping', 'tone' => 'slate'],
            ];
            $toneMap = [
                'slate' => 'bg-slate-50 text-slate-600 border-slate-200',
                'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
                'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'sky' => 'bg-sky-50 text-sky-700 border-sky-200',
                'teal' => 'bg-teal-50 text-teal-700 border-teal-200',
            ];
            ?>
            <?php foreach ($statCards as $card): ?>
                <div data-reveal class="bg-white rounded-2xl border border-[#E2E8F0] shadow-[0_4px_16px_rgba(15,23,42,0.03)] p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0 <?= $toneMap[$card['tone']] ?>">
                        <span class="material-symbols-outlined text-[19px]"><?= $card['icon'] ?></span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400"><?= e($card['label']) ?></p>
                        <p class="text-lg font-black text-[#0F172A] leading-tight"><?= $card['value'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-2">
            <?php foreach ($filters as $modeKey => $modeLabel): ?>
                <?php $isActive = ($mode ?? '') === $modeKey; ?>
                <a href="<?= $filterUrl($modeKey, $currentPath ?? '') ?>"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border transition-all <?= $isActive ? 'bg-[#F68A1E] text-white border-[#F68A1E] shadow-sm' : 'bg-white text-slate-600 border-[#E2E8F0] hover:bg-[#FFF7ED] hover:text-[#C2410C] hover:border-[#FED7AA]' ?>">
                    <?= e($modeLabel) ?>
                </a>
            <?php endforeach; ?>

            <form method="get" action="<?= url('/admin/dispatch') ?>" class="flex items-center gap-2 ml-auto">
                <input type="date" name="date" value="<?= e(($mode ?? '') === 'date' ? (string) ($viewDate ?? '') : '') ?>"
                       class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-white outline-none cursor-pointer">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#0F172A] hover:bg-black text-white font-bold text-xs transition-colors">Go</button>
            </form>
        </div>

        <?php if ($safaris === []): ?>
            <div class="bg-white border border-dashed border-slate-300 rounded-3xl p-12 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)]">
                <span class="material-symbols-outlined text-5xl text-slate-300 mb-3">check_circle</span>
                <p class="font-black text-[#0F172A] text-base">Nothing to dispatch here</p>
                <p class="text-sm text-slate-400 mt-1">No safaris match this filter. Try <a href="<?= url('/admin/dispatch?date=upcoming') ?>" class="font-bold text-[#C2410C] hover:underline">Upcoming</a> or <a href="<?= url('/admin/dispatch?date=all') ?>" class="font-bold text-[#C2410C] hover:underline">All</a>.</p>
            </div>
        <?php else: ?>
            <?php foreach ($grouped as $date => $rows): ?>
                <div data-reveal class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-[#E2E8F0] bg-gradient-to-r from-[#FFFBF5] to-white flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">event</span>
                            </span>
                            <div>
                                <p class="font-black text-sm text-[#0F172A]"><?= e(format_date($date)) ?></p>
                                <p class="text-[11px] font-semibold text-slate-400"><?= count($rows) ?> <?= count($rows) === 1 ? 'game drive' : 'game drives' ?></p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white border border-[#E2E8F0] text-slate-500">
                            <?= $date === $today ? 'Today' : ($date === $tomorrow ? 'Tomorrow' : 'Scheduled') ?>
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs min-w-[980px]">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-black uppercase tracking-wider border-b border-[#E2E8F0]">
                                <tr>
                                    <th class="px-4 py-3 text-left">Drive</th>
                                    <th class="px-4 py-3 text-left">Booking &amp; Guest</th>
                                    <th class="px-3 py-3 text-center">Guests</th>
                                    <th class="px-4 py-3 text-left">Vehicle &amp; Driver</th>
                                    <th class="px-3 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($rows as $s): ?>
                                    <?php
                                    $isAssigned = ($s['assignment_status'] ?? '') === 'assigned' && !empty($s['vehicle_id']);
                                    $busyIds = $busyVehicles[(int) $s['id']] ?? [];
                                    ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors align-top">
                                        <td class="px-4 py-3.5">
                                            <p class="font-black text-[#0F172A]"><?= e($s['package_name']) ?></p>
                                            <p class="text-[11px] text-slate-500 font-semibold mt-0.5"><?= e($s['slot_name']) ?> &middot; <?= e(substr((string) $s['start_time'], 0, 5)) ?>&ndash;<?= e(substr((string) $s['end_time'], 0, 5)) ?></p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <a href="<?= url('/admin/dispatch/assign/' . (int) $s['booking_id']) ?>" class="font-mono font-bold text-[#C2410C] hover:underline"><?= e($s['booking_reference']) ?></a>
                                            <p class="text-[11px] text-slate-500 font-semibold mt-0.5"><?= e($s['customer_name']) ?> &middot; Tent <?= e($s['tent_number']) ?></p>
                                        </td>
                                        <td class="px-3 py-3.5 text-center font-black text-[#0F172A]"><?= (int) $s['guest_count'] ?></td>
                                        <td class="px-4 py-3.5">
                                            <form method="post" action="<?= url('/admin/dispatch/assign/safari') ?>" class="flex items-center gap-1.5">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                <select name="vehicle_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-2.5 py-1.5 text-[11px] bg-[#F8FAFC] font-bold text-[#0F172A] outline-none cursor-pointer max-w-[230px]">
                                                    <option value="">-- Choose --</option>
                                                    <?php foreach ($vehicles as $vehicle): ?>
                                                        <?php
                                                        $isSelected = (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'];
                                                        $isBusy = in_array((int) $vehicle['id'], $busyIds, true);
                                                        $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count'];
                                                        ?>
                                                        <option value="<?= (int) $vehicle['id'] ?>" <?= $isSelected ? 'selected' : '' ?> <?= (($isBusy || $tooSmall) && !$isSelected) ? 'disabled' : '' ?>>
                                                            <?= e($vehicle['name']) ?><?php if (!empty($vehicle['license_plate'])): ?> [<?= e($vehicle['license_plate']) ?>]<?php endif; ?> (<?= (int) $vehicle['capacity'] ?> seats<?php if (!empty($vehicle['driver_name'])): ?> &middot; <?= e($vehicle['driver_name']) ?><?php endif; ?>)<?= ($isBusy && !$isSelected) ? ' - Busy' : (($tooSmall && !$isSelected) ? ' - Too small' : '') ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-[11px] shadow-xs transition-colors shrink-0"><?= $isAssigned ? 'Change' : 'Assign' ?></button>
                                            </form>
                                            <?php if ($isAssigned): ?>
                                                <p class="mt-1.5 text-[11px] text-emerald-700 font-semibold inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-[13px]">directions_car</span>
                                                    <?= e($s['vehicle_name'] ?? '') ?><?php if (!empty($s['driver_name'])): ?> &middot; <?= e($s['driver_name']) ?><?php endif; ?><?php if (!empty($s['driver_phone'])): ?> (<?= e($s['driver_phone']) ?>)<?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-3.5">
                                            <div class="space-y-1.5">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black border <?= $isAssigned ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                                    <?= $isAssigned ? 'Assigned' : 'Pending' ?>
                                                </span>
                                                <br>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $safariStatusColors[$s['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                                    <?= e(str_replace('_', ' ', $s['status'])) ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right">
                                            <div class="inline-flex flex-col items-end gap-1.5">
                                                <a href="<?= url('/admin/dispatch/assign/' . (int) $s['booking_id']) ?>" class="text-[11px] font-bold text-slate-500 hover:text-[#C2410C] hover:underline">Booking ops</a>
                                                <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                                                    <div class="flex flex-wrap justify-end gap-1.5">
                                                        <?php if ($s['status'] === 'assigned'): ?>
                                                            <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                                <button type="submit" name="new_status" value="ready" class="px-2.5 py-1 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold text-[10px] transition-colors">Mark Ready</button>
                                                            </form>
                                                        <?php endif; ?>
                                                        <?php if (in_array($s['status'], ['assigned', 'ready'], true)): ?>
                                                            <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                                <button type="submit" name="new_status" value="in_progress" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] transition-colors">Start</button>
                                                            </form>
                                                        <?php elseif ($s['status'] === 'in_progress'): ?>
                                                            <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                                                <button type="submit" name="new_status" value="completed" class="px-2.5 py-1 rounded-lg bg-[#0F172A] hover:bg-black text-white font-bold text-[10px] transition-colors">Complete</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>

            <p class="text-[11px] text-slate-400 font-semibold text-center">
                Same rules as the Operations Coordinator dashboard — vehicle capacity, slot conflicts and driver assignment are enforced on the server.
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
