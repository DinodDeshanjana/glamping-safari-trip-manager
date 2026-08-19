<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-safari-800">In-House Guests</h1>
            <p class="text-sm text-stone-500">Currently checked-in guests (<?= count($bookings) ?>)</p>
        </div>
        <a href="<?= url('/staff/front_office/walkin') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-5 py-2.5 rounded-lg">
            + Walk-in Booking
        </a>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <?php if ($bookings === []): ?>
            <p class="p-5 text-sm text-stone-500">No guests are currently checked in.</p>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-stone-100 text-stone-600 text-left">
                <tr>
                    <th class="px-4 py-2">Guest</th>
                    <th class="px-4 py-2">Booking</th>
                    <th class="px-4 py-2">Tent</th>
                    <th class="px-4 py-2">Party Size</th>
                    <th class="px-4 py-2">Check-out</th>
                    <th class="px-4 py-2">Days Left</th>
                    <th class="px-4 py-2 text-right">Action</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                <?php foreach ($bookings as $b):
                    $daysLeft = max(0, (int) ceil((strtotime((string) $b['check_out']) - strtotime($today)) / 86400));
                    ?>
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold"><?= e($b['full_name']) ?></p>
                            <p class="text-xs text-stone-500"><?= e($b['email']) ?></p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs"><?= e($b['booking_reference']) ?></td>
                        <td class="px-4 py-3">
                            <p class="font-semibold"><?= e($b['tent_number']) ?></p>
                            <p class="text-xs text-stone-500"><?= e($b['tent_type_name']) ?></p>
                        </td>
                        <td class="px-4 py-3"><?= (int) $b['number_of_guests'] ?> guests</td>
                        <td class="px-4 py-3"><?= e(format_date($b['check_out'])) ?></td>
                        <td class="px-4 py-3">
                            <?php if ($daysLeft <= 1): ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-800"><?= $daysLeft === 0 ? 'Today' : 'Tomorrow' ?></span>
                            <?php else: ?>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full bg-emerald-100 text-emerald-800"><?= $daysLeft ?> days</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                               class="text-safari-600 font-semibold text-xs hover:underline">View</a>
                            &middot;
                            <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                               class="bg-amber-500 hover:bg-amber-400 text-safari-900 text-xs font-semibold px-3 py-1.5 rounded-lg">
                                Check Out
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
