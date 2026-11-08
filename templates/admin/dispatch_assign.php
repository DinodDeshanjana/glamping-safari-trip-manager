<?php
/**
 * Admin-native dispatch detail for a single booking.
 * Mirrors the Operations Coordinator assign screen but keeps the admin layout.
 */
include __DIR__ . '/../layouts/header.php';

$nights = max(1, (int) round((strtotime((string) $booking['check_out']) - strtotime((string) $booking['check_in'])) / 86400));
$bookingStatusColors = [
    'pre_booking' => 'bg-slate-100 text-slate-600 border-slate-200',
    'payment_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'payment_slip_uploaded' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'payment_verified' => 'bg-sky-50 text-sky-700 border-sky-200',
    'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_in' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'checked_out' => 'bg-slate-100 text-slate-600 border-slate-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$safariStatusColors = [
    'scheduled' => 'bg-amber-50 text-amber-800 border-amber-200',
    'assigned' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'ready' => 'bg-sky-50 text-sky-700 border-sky-200',
    'in_progress' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
    'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
];
$mealChipColors = [
    'Breakfast' => 'bg-amber-50 text-amber-800 border-amber-200',
    'Lunch' => 'bg-sky-50 text-sky-700 border-sky-200',
    'Dinner' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
];
$flashStyles = [
    'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'error' => 'bg-rose-50 text-rose-700 border-rose-200',
    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
    'info' => 'bg-sky-50 text-sky-700 border-sky-200',
];
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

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
        <div data-reveal class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">assignment_turned_in</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Dispatch &mdash; Booking Operations</h1>
                    <p class="text-sm text-slate-500 font-medium">
                        Booking <span class="font-mono font-bold text-[#C2410C]"><?= e($booking['booking_reference']) ?></span>
                        &middot; <?= e($booking['full_name']) ?>
                        &middot; Tent <?= e($booking['tent_number']) ?> (<?= e($booking['tent_type_name']) ?>)
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1.5 rounded-xl font-bold text-xs border <?= $bookingStatusColors[$booking['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                    <?= e(str_replace('_', ' ', $booking['status'])) ?>
                </span>
                <a href="<?= url('/admin/dispatch') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dispatch</span>
                </a>
                <form method="post" action="<?= url('/admin/dispatch/assign/booking') ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">bolt</span>
                        <span>Auto-Assign All</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Guest & Stay Summary -->
        <div data-reveal data-reveal-delay="50" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center gap-2.5 bg-gradient-to-r from-[#FFFBF5] to-white">
                <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </div>
                <h2 class="font-black text-sm text-[#0F172A] font-display">Guest &amp; Stay Summary</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-100 text-xs">
                <div class="p-4 sm:p-5 lg:col-span-1 space-y-3">
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Customer</p>
                        <p class="font-black text-xs text-[#0F172A] mt-1"><?= e($booking['full_name']) ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Contact</p>
                        <p class="font-semibold text-xs text-slate-600 mt-1 break-all">
                            <?= e($booking['email']) ?><?php if (!empty($booking['phone'])): ?><br><?= e($booking['phone']) ?><?php endif; ?>
                        </p>
                    </div>
                </div>
                <div class="p-4 sm:p-5 space-y-3">
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Stay</p>
                        <p class="font-black text-xs text-[#0F172A] mt-1"><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></p>
                        <p class="font-semibold text-slate-500 mt-0.5"><?= $nights ?> <?= $nights === 1 ? 'Night' : 'Nights' ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Guests</p>
                        <p class="font-black text-xs text-[#0F172A] mt-1"><?= (int) $booking['number_of_guests'] ?> <?= (int) $booking['number_of_guests'] === 1 ? 'Guest' : 'Guests' ?></p>
                    </div>
                </div>
                <div class="p-4 sm:p-5 space-y-3">
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Accommodation</p>
                        <p class="font-black text-xs text-[#0F172A] mt-1">Tent <?= e($booking['tent_number']) ?></p>
                        <p class="font-semibold text-slate-500 mt-0.5"><?= e($booking['tent_type_name']) ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Booking Status</p>
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full font-bold text-xs border <?= $bookingStatusColors[$booking['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                            <?= e(str_replace('_', ' ', $booking['status'])) ?>
                        </span>
                    </div>
                </div>
                <div class="p-4 sm:p-5 space-y-3">
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Total Amount</p>
                        <p class="font-black text-xs text-[#0F172A] mt-1"><?= lkr((float) $booking['total_amount']) ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Balance</p>
                        <p class="font-black text-xs <?= (float) $booking['balance_amount'] > 0 ? 'text-[#C2410C]' : 'text-emerald-600' ?> mt-1"><?= lkr((float) $booking['balance_amount']) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Game Drive Assignments -->
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">pets</span>
                    </div>
                    <h2 class="font-black text-base text-[#0F172A] font-display">Game Drives &amp; Vehicle Assignment</h2>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                    <?= count($safaris) ?> <?= count($safaris) === 1 ? 'Drive' : 'Drives' ?>
                </span>
            </div>

        <?php if ($safaris === []): ?>
            <div data-reveal data-reveal-delay="100" class="bg-white border border-dashed border-slate-300 rounded-3xl p-10 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)]">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">pets</span>
                <p class="font-bold text-[#0F172A] text-sm">No Safaris In This Booking</p>
                <p class="text-sm text-slate-400 mt-1">This reservation does not include any scheduled game drive packages.</p>
            </div>
        <?php else: ?>
            <div data-reveal data-reveal-delay="100" class="space-y-4">
                <?php foreach ($safaris as $s): ?>
                    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 hover:shadow-md transition-shadow">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                            <div class="space-y-1.5 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-black text-sm text-[#0F172A]"><?= e($s['package_name']) ?></h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= $safariStatusColors[$s['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                        <?= e(str_replace('_', ' ', $s['status'])) ?>
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border <?= ($s['assignment_status'] ?? '') === 'assigned' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                        <?= ($s['assignment_status'] ?? '') === 'assigned' ? 'Resources Assigned' : 'Assignment Pending' ?>
                                    </span>
                                </div>
                                <div class="text-sm text-slate-500">
                                    <?= e(format_date($s['safari_date'])) ?> &middot; <?= e($s['slot_name']) ?> Slot (<?= e(substr((string) $s['start_time'], 0, 5)) ?> &ndash; <?= e(substr((string) $s['end_time'], 0, 5)) ?>) &middot; <?= (int) $s['guest_count'] ?> Guests
                                </div>
                                <div class="pt-1">
                                    <?php if (($s['assignment_status'] ?? '') === 'assigned'): ?>
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-xl font-bold text-xs">
                                            <span class="material-symbols-outlined text-[14px]">directions_car</span>
                                            <span>Vehicle: <strong><?= e($s['vehicle_name'] ?? 'None') ?></strong><?php if (!empty($s['license_plate'])): ?> (<?= e($s['license_plate']) ?>)<?php endif; ?></span>
                                            <?php if (!empty($s['driver_name'])): ?>
                                                <span class="text-emerald-900/30">&middot;</span>
                                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-800">
                                                    <span class="material-symbols-outlined text-[13px]">person</span>
                                                    <span>Driver: <strong><?= e($s['driver_name']) ?></strong><?php if (!empty($s['driver_phone'])): ?> (<?= e($s['driver_phone']) ?>)<?php endif; ?></span>
                                                </span>
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1 rounded-xl font-bold text-xs">
                                            <span class="material-symbols-outlined text-[14px]">hourglass_top</span>
                                            <span>Awaiting vehicle assignment</span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Assignment Form -->
                            <form method="post" action="<?= url('/admin/dispatch/assign/safari') ?>" class="flex flex-wrap gap-2 items-end shrink-0">
                                <?= csrf_field() ?>
                                <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                <div>
                                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-wider mb-1">4x4 Jeep &amp; Driver</label>
                                    <select name="vehicle_id" class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-1 focus:ring-orange-200 rounded-xl px-3 py-1.5 text-xs bg-[#F8FAFC] font-bold text-[#0F172A] outline-none cursor-pointer">
                                        <option value="">-- Choose --</option>
                                        <?php $busyVehiclesIds = $busyVehicles[(int) $s['id']] ?? []; ?>
                                        <?php foreach ($vehicles as $vehicle): ?>
                                            <?php
                                                $isSelected = (int) ($s['vehicle_id'] ?? 0) === (int) $vehicle['id'];
                                                $isBusy = in_array((int) $vehicle['id'], $busyVehiclesIds, true);
                                                $tooSmall = (int) $vehicle['capacity'] < (int) $s['guest_count'];
                                            ?>
                                            <option value="<?= (int) $vehicle['id'] ?>" <?= $isSelected ? 'selected' : '' ?> <?= (($isBusy || $tooSmall) && !$isSelected) ? 'disabled' : '' ?>>
                                                <?= e($vehicle['name']) ?><?php if (!empty($vehicle['license_plate'])): ?> [<?= e($vehicle['license_plate']) ?>]<?php endif; ?> (<?= (int) $vehicle['capacity'] ?> seats<?php if (!empty($vehicle['driver_name'])): ?> &middot; <?= e($vehicle['driver_name']) ?><?php endif; ?>)<?= ($isBusy && !$isSelected) ? ' - Busy in this slot' : (($tooSmall && !$isSelected) ? ' - Insufficient capacity' : '') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="submit" class="bg-[#F68A1E] hover:bg-[#EA580C] text-white text-xs font-black px-4 py-2 rounded-xl shadow-md shadow-orange-500/20 transition-all h-[34px] cursor-pointer">
                                    Assign
                                </button>
                            </form>

                        </div>

                        <!-- Status Transition Actions -->
                        <?php if (in_array($s['status'], ['assigned', 'ready', 'in_progress'], true)): ?>
                            <div class="flex flex-wrap gap-2 mt-4 pt-3 border-t border-slate-100">
                                <?php if ($s['status'] === 'assigned'): ?>
                                    <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        <button type="submit" name="new_status" value="ready"
                                                class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Mark Ready</button>
                                    </form>
                                    <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        <button type="submit" name="new_status" value="in_progress"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Start Drive</button>
                                    </form>
                                <?php elseif ($s['status'] === 'ready'): ?>
                                    <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        <button type="submit" name="new_status" value="in_progress"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Start Drive</button>
                                    </form>
                                <?php elseif ($s['status'] === 'in_progress'): ?>
                                    <form method="post" action="<?= url('/admin/dispatch/update-status') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="safari_id" value="<?= (int) $s['id'] ?>">
                                        <button type="submit" name="new_status" value="completed"
                                                class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all cursor-pointer">Complete Drive</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </div>

        <!-- Dining & Meal Service Schedule -->
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 border border-rose-200/60 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">restaurant</span>
                    </div>
                    <h2 class="font-black text-base text-[#0F172A] font-display">Dining &amp; Meal Service Schedule</h2>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                    <?= count($meals) ?> <?= count($meals) === 1 ? 'Serving' : 'Servings' ?>
                </span>
            </div>

            <?php if ($meals === []): ?>
                <div data-reveal data-reveal-delay="150" class="bg-white border border-dashed border-slate-300 rounded-3xl p-10 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)]">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">restaurant</span>
                    <p class="font-bold text-[#0F172A] text-sm">No Meal Plans On This Booking</p>
                    <p class="text-sm text-slate-400 mt-1">The guest did not add a dining plan to this reservation.</p>
                </div>
            <?php else: ?>
                <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-xs border-collapse min-w-[640px]">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-black uppercase tracking-wider border-b border-[#E2E8F0]">
                                <tr>
                                    <th class="px-5 py-3.5 text-left">Date</th>
                                    <th class="px-4 py-3.5 text-left">Meal Slot &amp; Time</th>
                                    <th class="px-4 py-3.5 text-left">Meal Plan</th>
                                    <th class="px-4 py-3.5 text-left">Type</th>
                                    <th class="px-5 py-3.5 text-right">Guests</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($meals as $m): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-3.5 font-black text-[#0F172A] whitespace-nowrap"><?= e(format_date($m['meal_date'])) ?></td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold border <?= $mealChipColors[$m['meal_name']] ?? 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                                <span class="material-symbols-outlined text-[13px]"><?= ($m['meal_name'] ?? '') === 'Dinner' ? 'dark_mode' : (($m['meal_name'] ?? '') === 'Lunch' ? 'wb_sunny' : 'wb_twilight') ?></span>
                                                <?= e($m['meal_name'] ?? 'Flexible') ?>
                                            </span>
                                            <?php if (!empty($m['start_time'])): ?>
                                                <span class="text-slate-400 font-bold ml-1.5"><?= e(substr((string) $m['start_time'], 0, 5)) ?>&ndash;<?= e(substr((string) $m['end_time'], 0, 5)) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3.5 font-bold text-[#0F172A]"><?= e($m['plan_name']) ?></td>
                                        <td class="px-4 py-3.5"><span class="capitalize font-semibold text-slate-500"><?= e($m['plan_type']) ?></span></td>
                                        <td class="px-5 py-3.5 text-right font-black text-rose-500 whitespace-nowrap"><?= (int) $m['guest_count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-5 py-3 bg-[#F8FAFC] border-t border-slate-100 text-[11px] text-slate-400 font-semibold">
                        Recurring plans are shown per night of the stay, matching how they are billed. Serving times come from the kitchen meal-time schedule.
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
