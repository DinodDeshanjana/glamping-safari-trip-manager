<?php include __DIR__ . '/../../layouts/header.php';

$statusColors = [
    'available' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
    'occupied' => 'bg-red-100 text-red-800 border-red-300',
    'maintenance' => 'bg-amber-100 text-amber-800 border-amber-300',
    'cleaning' => 'bg-sky-100 text-sky-800 border-sky-300',
];
$statusLabels = [
    'available' => 'Available',
    'occupied' => 'Occupied',
    'maintenance' => 'Maintenance',
    'cleaning' => 'Cleaning',
];
?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">Tent Status</h1>
            <p class="text-sm text-stone-500">Live occupancy board</p>
        </div>
        <div class="flex items-center gap-4 text-xs">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Available</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500"></span> Occupied</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Maintenance</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-sky-500"></span> Cleaning</span>
        </div>
    </div>

    <?php foreach ($groups as $typeName => $tents): ?>
        <?php
        $availableCount = count(array_filter($tents, static fn (array $t): bool => $t['status'] === 'available'));
        ?>
        <div class="mb-8">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-safari-800 text-lg"><?= e($typeName) ?></h2>
                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-emerald-100 text-emerald-800">
                    <?= $availableCount ?> of <?= count($tents) ?> available
                </span>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($tents as $tent): ?>
                    <div class="rounded-xl shadow border bg-white p-4 border-stone-200">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-safari-800 text-lg"><?= e($tent['tent_number']) ?></p>
                                <p class="text-xs text-stone-500">Capacity <?= (int) $tent['capacity'] ?><?= $tent['has_ac'] ? ' - AC' : '' ?></p>
                            </div>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full border <?= e($statusColors[$tent['status']] ?? $statusColors['available']) ?>">
                                <?= e($statusLabels[$tent['status']] ?? ucfirst((string) $tent['status'])) ?>
                            </span>
                        </div>
                        <?php if ($tent['status'] === 'occupied' && !empty($tent['active_booking_id'])): ?>
                            <div class="mt-3 pt-3 border-t border-stone-100">
                                <p class="text-xs text-stone-500 mb-2">
                                    Active booking: <span class="font-mono"><?= e($tent['active_booking_reference']) ?></span>
                                </p>
                                <a href="<?= url('/staff/front_office/check_out/' . (int) $tent['active_booking_id']) ?>"
                                   class="inline-block bg-amber-500 hover:bg-amber-400 text-safari-900 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                    View Booking
                                </a>
                            </div>
                        <?php elseif ($tent['status'] === 'occupied'): ?>
                            <p class="mt-3 pt-3 border-t border-stone-100 text-xs text-stone-400">No active booking in house</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
