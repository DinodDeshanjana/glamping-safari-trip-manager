<?php include __DIR__ . '/../../layouts/header.php';

$statusColors = [
    'scheduled' => 'bg-stone-100 text-stone-600',
    'assigned' => 'bg-amber-100 text-amber-800',
    'ready' => 'bg-sky-100 text-sky-800',
    'in_progress' => 'bg-emerald-100 text-emerald-800',
    'completed' => 'bg-emerald-600 text-white',
    'cancelled' => 'bg-red-100 text-red-800',
];
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Safari Schedule</h1>
            <p class="text-sm text-stone-500"><?= e(format_date($date)) ?> - <?= count($safaris) ?> safari session(s)</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('/staff/front_office/safari-schedule?date=' . $prevDate) ?>"
               class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 font-semibold px-4 py-2 rounded-lg">
                &larr; Previous
            </a>
            <a href="<?= url('/staff/front_office/safari-schedule?date=' . $nextDate) ?>"
               class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 font-semibold px-4 py-2 rounded-lg">
                Next &rarr;
            </a>
        </div>
    </div>

    <form method="get" action="<?= url('/staff/front_office/safari-schedule') ?>" class="flex items-end gap-3 mb-6 bg-white rounded-xl shadow border border-stone-200 p-4">
        <div class="flex-1 max-w-xs">
            <label for="date" class="block text-sm font-medium text-stone-600 mb-1">Schedule date</label>
            <input type="date" id="date" name="date" value="<?= e($date) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-safari-600 hover:bg-safari-500 text-white font-semibold px-5 py-2 rounded-lg">Show</button>
    </form>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <?php if ($safaris === []): ?>
            <p class="p-5 text-sm text-stone-500">No safaris scheduled on <?= e(format_date($date)) ?>.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-4 py-2">Time Slot</th>
                    <th class="px-4 py-2">Package</th>
                    <th class="px-4 py-2">Guests</th>
                    <th class="px-4 py-2">Booking</th>
                    <th class="px-4 py-2">Guest</th>
                    <th class="px-4 py-2">Guide</th>
                    <th class="px-4 py-2">Vehicle</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($safaris as $s): ?>
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold"><?= e($s['slot_name']) ?></p>
                            <p class="text-xs text-stone-500"><?= e(date('h:i A', strtotime((string) $s['start_time']))) ?> - <?= e(date('h:i A', strtotime((string) $s['end_time']))) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold"><?= e($s['package_name']) ?></p>
                            <p class="text-xs text-stone-500"><?= e($s['duration']) ?></p>
                        </td>
                        <td class="px-4 py-3"><?= (int) $s['guest_count'] ?></td>
                        <td class="px-4 py-3 font-mono text-xs"><?= e($s['booking_reference']) ?></td>
                        <td class="px-4 py-3"><?= e($s['guest_name']) ?></td>
                        <td class="px-4 py-3"><?= e($s['guide_name'] ?? '-') ?></td>
                        <td class="px-4 py-3"><?= e($s['vehicle_name'] ?? '-') ?></td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full <?= e($statusColors[$s['status']] ?? 'bg-stone-100 text-stone-600') ?>">
                                <?= e(str_replace('_', ' ', $s['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
