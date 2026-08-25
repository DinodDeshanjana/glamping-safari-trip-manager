<?php
/**
 * Admin Bookings Management View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';

$currentSafari = $currentSafariStatus ?? '';
$currentStatus = $currentStatus ?? '';
$searchQuery = $searchQuery ?? '';
$stats = $operationalStats ?? ['total' => count($bookings), 'pending_assignment' => 0, 'assigned' => 0, 'no_safari' => 0];
?>

<div class="px-3 sm:px-6 lg:px-8 py-5 space-y-5 bg-[#F8FAFC]">
    <div class="max-w-[1650px] mx-auto space-y-4">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl shadow-[0_4px_20px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-xs shrink-0">
                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                </div>
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-[#0F172A] font-display">All Guest Bookings</h1>
                    <p class="text-xs text-slate-500 font-medium">Manage reservations, monitor safari dispatch status, and inspect bookings in 1-click</p>
                </div>
            </div>

            <!-- Filters & Search Toolbar -->
            <form method="get" action="<?= url('/admin/bookings') ?>" class="flex flex-wrap items-center gap-2">
                <?php if ($currentSafari !== ''): ?>
                    <input type="hidden" name="safari_status" value="<?= e($currentSafari) ?>">
                <?php endif; ?>

                <!-- Search Input -->
                <div class="relative">
                    <span class="material-symbols-outlined text-slate-400 text-[16px] absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search ref, guest, tent..."
                           class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl pl-8 pr-3 py-1.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] placeholder:text-slate-400 outline-none w-44 sm:w-52 transition-all">
                </div>

                <!-- Booking Status Dropdown -->
                <select name="status" onchange="this.form.submit()" class="border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-xl px-3 py-1.5 text-xs font-bold text-[#0F172A] bg-[#F8FAFC] shadow-xs outline-none cursor-pointer">
                    <option value="">All booking statuses</option>
                    <option value="checkout" <?= $currentStatus === 'checkout' ? 'selected' : '' ?>>Checked Out / Completed</option>
                    <?php foreach (['pre_booking', 'payment_pending', 'payment_slip_uploaded', 'payment_verified', 'confirmed', 'checked_in', 'cancelled'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= $currentStatus === $s ? 'selected' : '' ?>><?= e(ucfirst(str_replace('_', ' ', $s))) ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shadow-xs cursor-pointer">
                    Filter
                </button>

                <?php if (!empty($currentStatus) || !empty($currentSafari) || !empty($searchQuery)): ?>
                    <a href="<?= url('/admin/bookings') ?>" class="text-xs text-[#C2410C] hover:underline font-bold px-2.5 py-1.5 rounded-xl bg-[#FFF7ED] border border-[#FED7AA] transition-colors">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Operational Dispatch Filter Pills -->
        <div data-reveal data-reveal-delay="50" class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/admin/bookings' . ($currentStatus ? '?status=' . urlencode($currentStatus) : '')) ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition-all <?= $currentSafari === '' ? 'bg-[#0F172A] text-white border-[#0F172A] shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50' ?>">
                <span>All Reservations</span>
                <span class="px-1.5 py-0.2 rounded-full text-[11px] font-extrabold <?= $currentSafari === '' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' ?>">
                    <?= (int) ($stats['total'] ?? count($bookings)) ?>
                </span>
            </a>

            <a href="<?= url('/admin/bookings?safari_status=pending_assignment' . ($currentStatus ? '&status=' . urlencode($currentStatus) : '')) ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition-all <?= $currentSafari === 'pending_assignment' ? 'bg-amber-500 text-white border-amber-500 shadow-xs' : 'bg-white text-amber-900 border-amber-200/80 hover:bg-amber-50/60' ?>">
                <span class="flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full <?= $currentSafari === 'pending_assignment' ? 'bg-white' : 'bg-amber-500 animate-pulse' ?>"></span>
                    Pending Safari Dispatch
                </span>
                <span class="px-1.5 py-0.2 rounded-full text-[11px] font-extrabold <?= $currentSafari === 'pending_assignment' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-900' ?>">
                    <?= (int) ($stats['pending_assignment'] ?? 0) ?>
                </span>
            </a>

            <a href="<?= url('/admin/bookings?safari_status=assigned' . ($currentStatus ? '&status=' . urlencode($currentStatus) : '')) ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition-all <?= $currentSafari === 'assigned' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-emerald-900 border-emerald-200 hover:bg-emerald-50/60' ?>">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">directions_car</span>
                    Safaris Assigned &amp; Ready
                </span>
                <span class="px-1.5 py-0.2 rounded-full text-[11px] font-extrabold <?= $currentSafari === 'assigned' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' ?>">
                    <?= (int) ($stats['assigned'] ?? 0) ?>
                </span>
            </a>

            <a href="<?= url('/admin/bookings?safari_status=none' . ($currentStatus ? '&status=' . urlencode($currentStatus) : '')) ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition-all <?= $currentSafari === 'none' ? 'bg-slate-700 text-white border-slate-700 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">bed</span>
                    Accommodation Only
                </span>
                <span class="px-1.5 py-0.2 rounded-full text-[11px] font-extrabold <?= $currentSafari === 'none' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' ?>">
                    <?= (int) ($stats['no_safari'] ?? 0) ?>
                </span>
            </a>
        </div>

        <!-- Bookings Card Table -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-2xl shadow-[0_4px_25px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                    <tr>
                        <th class="pl-5 pr-3 py-3.5 font-bold whitespace-nowrap">Reference</th>
                        <th class="px-3 py-3.5 font-bold whitespace-nowrap">Customer</th>
                        <th class="px-3 py-3.5 font-bold whitespace-nowrap">Accommodation</th>
                        <th class="px-3 py-3.5 font-bold whitespace-nowrap">Safari Operations</th>
                        <th class="px-3 py-3.5 font-bold whitespace-nowrap">Dates &amp; Stay</th>
                        <th class="px-3 py-3.5 text-right font-bold whitespace-nowrap">Total</th>
                        <th class="px-3 py-3.5 text-center font-bold whitespace-nowrap">Status</th>
                        <th class="pl-3 pr-5 py-3.5 text-right font-bold whitespace-nowrap">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                    <?php if ($bookings === []): ?>
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center text-slate-400">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 mx-auto mb-2">
                                    <span class="material-symbols-outlined text-[20px]">search_off</span>
                                </div>
                                <p class="font-bold text-slate-600 text-xs">No reservations found matching your criteria</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Try resetting filters or adjusting search terms</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $b): ?>
                        <?php
                        $totalSafaris = (int) ($b['total_safaris'] ?? 0);
                        $unassignedSafaris = (int) ($b['unassigned_safaris'] ?? 0);
                        $assignedSafaris = (int) ($b['assigned_safaris'] ?? 0);
                        $isCancelled = $b['status'] === 'cancelled';
                        $isFinished = in_array($b['status'], ['checked_out', 'completed'], true);
                        ?>
                        <tr class="hover:bg-[#FFFBF5]/70 transition-colors">
                            
                            <!-- Reference -->
                            <td class="pl-5 pr-3 py-4 align-middle font-mono font-bold text-[#C2410C] whitespace-nowrap text-xs">
                                <button type="button" 
                                        onclick="openBookingQuickView(<?= (int) $b['id'] ?>)"
                                        class="hover:underline text-left cursor-pointer font-mono font-bold text-[#C2410C] block"
                                        title="Click to open popup summary">
                                    <span><?= e($b['booking_reference']) ?></span>
                                </button>
                                <span class="text-[11px] font-sans text-slate-400 block font-normal mt-1">
                                    <?= e(date('d M Y', strtotime($b['created_at'] ?? 'now'))) ?>
                                </span>
                            </td>

                            <!-- Customer -->
                            <td class="px-3 py-4 align-middle">
                                <div class="font-bold text-[#0F172A] text-xs leading-snug truncate max-w-[150px]" title="<?= e($b['full_name']) ?>"><?= e($b['full_name']) ?></div>
                                <div class="text-[11px] text-slate-400 font-normal truncate max-w-[150px] mt-0.5" title="<?= e($b['email']) ?>"><?= e($b['email']) ?></div>
                            </td>

                            <!-- Accommodation -->
                            <td class="px-3 py-4 align-middle">
                                <span class="inline-flex items-center gap-1 text-[11px] font-extrabold px-2.5 py-0.5 rounded-md bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] whitespace-nowrap">
                                    Tent <?= e($b['tent_number']) ?>
                                </span>
                                <span class="text-[11px] text-slate-600 block mt-1 font-medium leading-tight truncate max-w-[140px]" title="<?= e($b['tent_type_name']) ?>"><?= e($b['tent_type_name']) ?></span>
                            </td>

                            <!-- Safari Operations Status -->
                            <td class="px-3 py-4 align-middle">
                                <?php if ($totalSafaris === 0): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-50 text-slate-400 border border-slate-200/80 text-[11px] font-medium whitespace-nowrap">
                                        <span class="material-symbols-outlined text-[13px] text-slate-300">bed</span>
                                        Stay Only
                                    </span>
                                <?php elseif ($unassignedSafaris > 0 && !$isCancelled && !$isFinished): ?>
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold whitespace-nowrap shadow-2xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                                            <?= $unassignedSafaris ?> of <?= $totalSafaris ?> Safari<?= $totalSafaris > 1 ? 's' : '' ?> Unassigned
                                        </span>
                                        <?php if (!empty($b['safari_summary'])): ?>
                                            <div class="text-[11px] text-slate-500 font-medium truncate max-w-[160px]" title="<?= e($b['safari_summary']) ?>">
                                                <?= e($b['safari_summary']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ($isCancelled): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-medium whitespace-nowrap">
                                        <span class="material-symbols-outlined text-[13px]">cancel</span>
                                        <?= $totalSafaris ?> Safari<?= $totalSafaris > 1 ? 's' : '' ?> Cancelled
                                    </span>
                                <?php elseif ($isFinished): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-semibold whitespace-nowrap">
                                        <span class="material-symbols-outlined text-[13px]">task_alt</span>
                                        <?= $totalSafaris ?> Safari<?= $totalSafaris > 1 ? 's' : '' ?> Done
                                    </span>
                                <?php else: ?>
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold whitespace-nowrap shadow-2xs">
                                            <span class="material-symbols-outlined text-[13px] text-emerald-600 shrink-0">directions_car</span>
                                            <?= $totalSafaris ?> Safari<?= $totalSafaris > 1 ? 's' : '' ?> Ready
                                        </span>
                                        <?php if (!empty($b['safari_summary'])): ?>
                                            <div class="text-[11px] text-slate-500 font-medium truncate max-w-[160px]" title="<?= e($b['safari_summary']) ?>">
                                                <?= e($b['safari_summary']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Dates & Stay -->
                            <td class="px-3 py-4 align-middle whitespace-nowrap">
                                <div class="text-slate-900 font-bold text-xs">
                                    <?= e(date('d M', strtotime($b['check_in']))) ?> &rarr; <?= e(date('d M Y', strtotime($b['check_out']))) ?>
                                </div>
                                <div class="text-[11px] text-slate-400 font-medium mt-1">
                                    <?= nights_between($b['check_in'], $b['check_out']) ?> Nights &bull; <?= (int)$b['number_of_guests'] ?> Guest<?= (int)$b['number_of_guests'] > 1 ? 's' : '' ?>
                                </div>
                            </td>

                            <!-- Total Amount -->
                            <td class="px-3 py-4 align-middle text-right whitespace-nowrap">
                                <div class="font-black text-[#0F172A] text-xs leading-tight"><?= lkr($b['total_amount']) ?></div>
                                <?php if ((float)($b['balance_amount'] ?? 0) > 0 && !in_array($b['status'], ['cancelled', 'pre_booking'], true)): ?>
                                    <div class="text-[11px] text-amber-700 font-bold mt-1">Bal: <?= lkr($b['balance_amount']) ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- Booking Status -->
                            <td class="px-3 py-4 align-middle text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold capitalize border inline-block tracking-wide
                                    <?= $b['status'] === 'cancelled' ? 'bg-rose-50 text-rose-700 border-rose-200'
                                        : (in_array($b['status'], ['confirmed', 'checked_in'], true) ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                        : (in_array($b['status'], ['checked_out', 'completed'], true) ? 'bg-slate-100 text-slate-600 border-slate-200'
                                        : 'bg-amber-50 text-amber-800 border-amber-200')) ?>">
                                    <?= e(str_replace('_', ' ', $b['status'])) ?>
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="pl-3 pr-5 py-4 align-middle text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button" 
                                            onclick="openBookingQuickView(<?= (int) $b['id'] ?>)"
                                            class="px-3 py-1.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-2xs transition-colors inline-block cursor-pointer"
                                            title="Quick view popup panel">
                                        View
                                    </button>

                                    <?php if ($unassignedSafaris > 0 && !$isCancelled && !$isFinished): ?>
                                        <a href="<?= url('/staff/operations_coordinator?date=all') ?>" 
                                           class="px-2.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-2xs transition-colors inline-flex items-center gap-1"
                                           title="Assign 4x4 Jeep in Operations Coordinator Dispatch">
                                            <span class="material-symbols-outlined text-[13px]">explore</span>
                                            <span>Dispatch</span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (!in_array($b['status'], ['completed', 'cancelled', 'checked_out'], true)): ?>
                                        <button type="button" data-cancel-booking="<?= (int) $b['id'] ?>" data-reference="<?= e($b['booking_reference']) ?>"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors border border-rose-100 cursor-pointer">
                                            Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick View Popup Information Modal -->
        <div id="quick-view-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] w-full max-w-3xl my-6 overflow-hidden flex flex-col max-h-[90vh] transition-all transform">
                
                <!-- Modal Top Header -->
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center font-bold border border-[#FED7AA]/60">
                            <span class="material-symbols-outlined text-[20px]">info</span>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-[#0F172A] font-display">Reservation Details</h2>
                            <p class="text-[11px] text-slate-400">Glamping &amp; Safari Trip Information</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBookingQuickView()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <!-- Modal Body (Scrollable & AJAX Loaded) -->
                <div id="quick-view-content" class="p-6 overflow-y-auto no-scrollbar flex-1 space-y-4">
                    <!-- Dynamic AJAX content inserted here -->
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-3.5 bg-[#F8FAFC] border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 shrink-0">
                    <div id="quick-view-footer-actions" class="flex items-center gap-2">
                        <!-- Dynamic buttons (Open Full Details, Print Invoice, etc.) -->
                    </div>
                    <button type="button" onclick="closeBookingQuickView()" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Cancel Modal -->
        <div id="cancel-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <form method="post" action="<?= url('/admin/bookings/cancel') ?>" class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-md space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" id="cancel-booking-id" value="">
                <h2 class="text-lg font-bold text-[#0F172A]">Cancel booking <span id="cancel-booking-ref" class="font-mono text-[#C2410C]"></span></h2>
                <div>
                    <label for="cancellation_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cancellation reason *</label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" required
                              class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-3.5 py-2.5 text-xs text-[#0F172A] outline-none"
                              placeholder="Why is this booking being cancelled?"></textarea>
                </div>
                <label class="flex items-start gap-2.5 text-xs text-slate-600 bg-[#F8FAFC] p-3 rounded-2xl border border-[#E2E8F0]">
                    <input type="checkbox" name="refund_override" value="1" class="h-4 w-4 mt-0.5 rounded text-[#F68A1E]">
                    <span>This booking is fully paid. I confirm a refund will be handled separately.</span>
                </label>
                <div class="flex gap-2.5 pt-2">
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs py-2.5 rounded-xl shadow-sm transition-all cursor-pointer">Cancel booking</button>
                    <button type="button" id="cancel-modal-close" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-2.5 rounded-xl transition-all cursor-pointer">Close</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
window.openBookingQuickView = function (id) {
    var modal = document.getElementById('quick-view-modal');
    var content = document.getElementById('quick-view-content');
    var footerActions = document.getElementById('quick-view-footer-actions');
    if (!modal || !content) { return; }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    content.innerHTML = '<div class="py-16 text-center text-slate-400 space-y-3"><div class="w-8 h-8 border-3 border-[#F68A1E] border-t-transparent rounded-full animate-spin mx-auto"></div><p class="text-xs font-bold text-slate-500">Loading reservation details...</p></div>';
    
    if (footerActions) {
        footerActions.innerHTML = '<a href="<?= url('/booking/') ?>' + id + '" class="px-4 py-2 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs shadow-xs transition-all inline-flex items-center gap-1.5"><span>Open Full Page</span><span class="material-symbols-outlined text-[15px]">open_in_new</span></a>';
    }

    fetch('<?= url('/admin/bookings') ?>/' + id + '/quick-view', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) {
        if (!r.ok) { throw new Error('HTTP error ' + r.status); }
        return r.text();
    })
    .then(function (html) {
        content.innerHTML = html;
    })
    .catch(function (err) {
        content.innerHTML = '<div class="p-8 text-center text-rose-500 font-bold text-xs">Failed to load reservation data. <a href="<?= url('/booking/') ?>' + id + '" class="underline ml-1 font-bold">Click here to open full page</a>.</div>';
    });
};

window.closeBookingQuickView = function () {
    var modal = document.getElementById('quick-view-modal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
};

(function () {
    var quickModal = document.getElementById('quick-view-modal');
    if (quickModal) {
        quickModal.addEventListener('click', function (e) {
            if (e.target === quickModal) { closeBookingQuickView(); }
        });
    }

    // Cancel Modal Setup
    var cancelModal = document.getElementById('cancel-modal');
    var idInput = document.getElementById('cancel-booking-id');
    var refSpan = document.getElementById('cancel-booking-ref');
    var cancelCloseBtn = document.getElementById('cancel-modal-close');
    if (cancelModal && idInput && refSpan) {
        document.querySelectorAll('[data-cancel-booking]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                idInput.value = btn.getAttribute('data-cancel-booking');
                refSpan.textContent = btn.getAttribute('data-reference');
                cancelModal.classList.remove('hidden');
            });
        });
        if (cancelCloseBtn) { cancelCloseBtn.addEventListener('click', function () { cancelModal.classList.add('hidden'); }); }
        cancelModal.addEventListener('click', function (e) {
            if (e.target === cancelModal) { cancelModal.classList.add('hidden'); }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeBookingQuickView();
            if (cancelModal) { cancelModal.classList.add('hidden'); }
        }
    });
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>