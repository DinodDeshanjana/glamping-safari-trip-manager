<?php
/**
 * Modern Customer / User Dashboard
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
$cancellationPolicy = new \App\Services\CancellationPolicyService();
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Welcome & Action Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-2xs shrink-0">
                    <span class="material-symbols-outlined text-[26px]">camping</span>
                </div>
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-tight">My Safari Bookings</h1>
                    <p class="text-xs font-semibold text-slate-400 mt-1">Welcome back, <span class="font-bold text-[#0F172A]"><?= e(auth_user()['full_name'] ?? 'Guest') ?></span> &middot; Manage your Yala glamping getaways</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0 w-full sm:w-auto">
                <a href="<?= url('/profile') ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-slate-200/80 hover:border-[#FED7AA] font-bold text-xs transition-all shadow-2xs flex-1 sm:flex-none">
                    <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">account_circle</span>
                    <span>My Profile</span>
                </a>
                <a href="<?= url('/search') ?>" class="inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all flex-1 sm:flex-none whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    <span>+ New Booking</span>
                </a>
            </div>
        </div>

        <!-- Filter Status Bar - Wide Luxury Segmented Control -->
        <div data-reveal data-reveal-delay="50" class="bg-white p-3 sm:p-4 rounded-3xl border border-[#E2E8F0] shadow-2xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex items-center gap-2 px-2 text-slate-500 shrink-0">
                    <span class="material-symbols-outlined text-[20px] text-[#F68A1E]">tune</span>
                    <span class="text-[11px] font-black uppercase tracking-wider text-slate-400">Filter Reservations</span>
                </div>

                <!-- Wide Filter Tabs -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full lg:w-auto p-1 bg-[#F8FAFC] rounded-2xl border border-slate-200/80">
                    <a href="<?= url('/dashboard?filter=all') ?>"
                       class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'all' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">list_alt</span>
                        <span>All (<?= $total ?>)</span>
                    </a>
                    <a href="<?= url('/dashboard?filter=upcoming') ?>"
                       class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'upcoming' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">event_upcoming</span>
                        <span>Upcoming</span>
                    </a>
                    <a href="<?= url('/dashboard?filter=past') ?>"
                       class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'past' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">history</span>
                        <span>Past Stays</span>
                    </a>
                    <a href="<?= url('/dashboard?filter=cancelled') ?>"
                       class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $filter === 'cancelled' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">cancel</span>
                        <span>Cancelled</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bookings Content Card -->
        <?php if ($bookings === []): ?>
            <div data-reveal data-reveal-delay="100" class="relative z-10 bg-white border border-[#E2E8F0] rounded-3xl p-10 sm:p-12 text-center shadow-[0_8px_30px_rgba(15,23,42,0.03)]">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F68A1E] border border-orange-200/60 flex items-center justify-center mx-auto mb-3 shadow-2xs">
                    <span class="material-symbols-outlined text-[24px]">cottage</span>
                </div>
                <h3 class="text-base font-black text-[#0F172A] mb-1 font-display">
                    <?= $filter === 'all' ? 'No bookings found yet' : 'No ' . e($filter) . ' bookings found' ?>
                </h3>
                <p class="text-xs text-slate-400 max-w-sm mx-auto mb-5 leading-relaxed">Search our luxury tent inventory and plan your unforgettable wildlife adventure in Yala.</p>
                <a href="<?= url('/search') ?>" class="inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#EA580C] text-white font-black text-xs px-5 py-2.5 rounded-xl shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35 hover:scale-[1.02] active:scale-95 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    <span>Explore Available Tents</span>
                </a>
            </div>
        <?php else: ?>
            <!-- Desktop Table (hidden on mobile) -->
            <div data-reveal data-reveal-delay="100" class="relative z-10 hidden md:block bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse min-w-[860px] lg:min-w-0 lg:w-full">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-3.5 text-left whitespace-nowrap">Reference</th>
                                <th class="px-4 py-3.5 text-left whitespace-nowrap">Accommodation</th>
                                <th class="px-4 py-3.5 text-left whitespace-nowrap">Stay Dates</th>
                                <th class="px-4 py-3.5 text-left whitespace-nowrap">Guests</th>
                                <th class="px-4 py-3.5 text-right whitespace-nowrap">Total Price</th>
                                <th class="px-4 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="px-4 py-3.5 text-right whitespace-nowrap min-w-[170px]">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 align-middle">
                            <?php foreach ($bookings as $b): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1.5 font-mono font-bold text-[#C2410C] hover:underline">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] shrink-0"></span>
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-mono font-bold px-2 py-0.5 rounded-md bg-slate-900 text-white text-[11px] whitespace-nowrap shrink-0">
                                                Tent <?= e($b['tent_number']) ?>
                                            </span>
                                            <span class="font-bold text-[#0F172A] whitespace-nowrap"><?= e($b['tent_type_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                        <?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-600 whitespace-nowrap">
                                        <?= (int) $b['number_of_guests'] ?> <?= (int) $b['number_of_guests'] === 1 ? 'Guest' : 'Guests' ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-black text-[#0F172A] whitespace-nowrap">
                                        <?= lkr((float) $b['total_amount']) ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        <?php $status = $b['status']; ?>
                                        <?php include __DIR__ . '/_status_badge.php'; ?>
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap min-w-[170px]">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold rounded-xl text-xs shadow-xs transition-all whitespace-nowrap cursor-pointer">
                                                <span class="material-symbols-outlined text-[14px]">visibility</span> View Stay
                                            </a>
                                            <?php 
                                                $cancelPolicy = $cancellationPolicy->canCustomerCancel($b);
                                                if ($cancelPolicy['allowed']): 
                                            ?>
                                                <button type="button"
                                                        data-cancel-booking-id="<?= (int) $b['id'] ?>"
                                                        data-cancel-booking-ref="<?= e($b['booking_reference']) ?>"
                                                        data-cancel-booking-dates="<?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>"
                                                        data-cancel-booking-total="<?= lkr((float) $b['total_amount']) ?>"
                                                        data-cancel-policy-msg="<?= e($cancelPolicy['message']) ?>"
                                                        data-cancel-badge-class="<?= e($cancelPolicy['badge_class']) ?>"
                                                        data-cancel-refund-tier="<?= e($cancelPolicy['refund_tier']) ?>"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-xl text-xs border border-rose-200 transition-colors whitespace-nowrap cursor-pointer">
                                                    <span class="material-symbols-outlined text-[14px]">cancel</span> Cancel
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500 bg-[#F8FAFC]">
                        <span class="text-center sm:text-left font-medium">Showing <?= count($bookings) ?> of <?= $total ?> bookings</span>
                        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5">
                            <?php if ($page > 1): ?>
                                <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">Previous</a>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="<?= url('/dashboard?page=' . $i . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3 py-1.5 rounded-xl font-bold transition-colors <?= $i === $page ? 'bg-[#F68A1E] text-white shadow-xs' : 'bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700' ?>"><?= $i ?></a>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>"
                                   class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-[#FFF7ED] text-slate-700 font-bold transition-colors">Next</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Mobile Cards (visible only on mobile) -->
            <div class="md:hidden space-y-3" data-reveal data-reveal-delay="100">
                <?php foreach ($bookings as $b): ?>
                    <?php $cancelPolicy = $cancellationPolicy->canCustomerCancel($b); ?>
                    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1.5 font-mono font-bold text-[#C2410C] text-xs">
                                <span class="w-2 h-2 rounded-full bg-[#F68A1E] shrink-0"></span>
                                <?= e($b['booking_reference']) ?>
                            </a>
                            <?php $status = $b['status']; ?>
                            <?php include __DIR__ . '/_status_badge.php'; ?>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-mono font-bold px-2 py-0.5 rounded-md bg-slate-900 text-white text-[11px]">Tent <?= e($b['tent_number']) ?></span>
                            <span class="font-bold text-[#0F172A] text-xs"><?= e($b['tent_type_name']) ?></span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-xs bg-[#F8FAFC] rounded-xl p-3 border border-slate-100">
                            <div>
                                <span class="block text-[11px] font-black uppercase tracking-wider text-slate-400">Stay Dates</span>
                                <span class="font-semibold text-slate-700 text-xs"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[11px] font-black uppercase tracking-wider text-slate-400">Total</span>
                                <span class="font-black text-[#0F172A] text-xs"><?= lkr((float) $b['total_amount']) ?></span>
                            </div>
                            <div>
                                <span class="block text-[11px] font-black uppercase tracking-wider text-slate-400">Guests</span>
                                <span class="font-semibold text-slate-700 text-xs"><?= (int) $b['number_of_guests'] ?> Guests</span>
                            </div>
                            <div class="text-right flex items-end justify-end">
                                <a href="<?= url('/booking/' . (int) $b['id']) ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold rounded-xl text-xs">View Stay <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
                            </div>
                        </div>
                        <?php if ($cancelPolicy['allowed']): ?>
                            <button type="button"
                                    data-cancel-booking-id="<?= (int) $b['id'] ?>"
                                    data-cancel-booking-ref="<?= e($b['booking_reference']) ?>"
                                    data-cancel-booking-dates="<?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>"
                                    data-cancel-booking-total="<?= lkr((float) $b['total_amount']) ?>"
                                    data-cancel-policy-msg="<?= e($cancelPolicy['message']) ?>"
                                    data-cancel-badge-class="<?= e($cancelPolicy['badge_class']) ?>"
                                    data-cancel-refund-tier="<?= e($cancelPolicy['refund_tier']) ?>"
                                    class="w-full inline-flex items-center justify-center gap-1 py-2 bg-rose-50 border border-rose-200 text-rose-600 font-bold rounded-xl text-xs cursor-pointer hover:bg-rose-100 transition-colors">
                                <span class="material-symbols-outlined text-[14px]">cancel</span> Cancel Booking
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if ($totalPages > 1): ?>
                    <div class="flex items-center justify-between gap-2 px-1 py-2 text-xs">
                        <?php if ($page > 1): ?>
                            <a href="<?= url('/dashboard?page=' . ($page - 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 font-bold">Previous</a>
                        <?php else: ?><span></span><?php endif; ?>
                        <span class="text-slate-500 font-medium">Page <?= $page ?> / <?= $totalPages ?></span>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= url('/dashboard?page=' . ($page + 1) . ($filter !== 'all' ? '&filter=' . urlencode($filter) : '')) ?>" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 font-bold">Next</a>
                        <?php else: ?><span></span><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Customer Cancellation Modal -->
<div id="customer-cancel-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 animate-fade-in">
    <div class="bg-white rounded-3xl shadow-2xl border border-[#E2E8F0] p-6 sm:p-7 w-full max-w-lg space-y-4 relative">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3.5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">cancel</span>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-black text-[#0F172A]">Cancel Booking</h3>
                    <p class="text-xs text-slate-500 font-medium font-mono" id="modal-cancel-ref">Reference</p>
                </div>
            </div>
            <button type="button" id="modal-cancel-close-x" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Summary & Policy Notice -->
        <div class="space-y-3 text-xs">
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex justify-between items-center text-slate-700">
                <div>
                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Stay Duration</span>
                    <span class="font-bold text-slate-800" id="modal-cancel-dates">--</span>
                </div>
                <div class="text-right">
                    <span class="block text-[10px] font-black uppercase tracking-wider text-slate-400">Total Price</span>
                    <span class="font-black text-[#0F172A]" id="modal-cancel-total">--</span>
                </div>
            </div>

            <div id="modal-cancel-policy-box" class="p-3.5 rounded-2xl border text-xs font-medium space-y-1">
                <div class="font-bold flex items-center gap-1.5 text-xs">
                    <span class="material-symbols-outlined text-[16px]">info</span>
                    <span>Cancellation &amp; Refund Policy</span>
                </div>
                <p id="modal-cancel-policy-msg" class="leading-relaxed text-[11px]"></p>
            </div>
        </div>

        <form id="customer-cancel-form" method="post" action="" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="modal_cancellation_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Reason for Cancellation <span class="text-slate-400 font-normal">(Optional)</span>
                </label>
                <textarea id="modal_cancellation_reason" name="cancellation_reason" rows="2"
                          class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:border-[#F68A1E] focus:ring-1 focus:ring-[#F68A1E] focus:outline-none placeholder:text-slate-400 text-slate-700 transition-colors"
                          placeholder="e.g., Change in travel plans, medical emergency, reschedule..."></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" id="modal-cancel-keep-btn"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition-colors cursor-pointer">
                    Keep Booking
                </button>
                <button type="submit" id="modal-cancel-submit-btn"
                        class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-all cursor-pointer inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>Confirm Cancellation</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('customer-cancel-modal');
    var form = document.getElementById('customer-cancel-form');
    var refElem = document.getElementById('modal-cancel-ref');
    var datesElem = document.getElementById('modal-cancel-dates');
    var totalElem = document.getElementById('modal-cancel-total');
    var policyBox = document.getElementById('modal-cancel-policy-box');
    var policyMsg = document.getElementById('modal-cancel-policy-msg');
    var closeX = document.getElementById('modal-cancel-close-x');
    var keepBtn = document.getElementById('modal-cancel-keep-btn');

    function closeModal() {
        if (modal) modal.classList.add('hidden');
    }

    if (closeX) closeX.addEventListener('click', closeModal);
    if (keepBtn) keepBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    document.querySelectorAll('[data-cancel-booking-id]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-cancel-booking-id');
            var ref = btn.getAttribute('data-cancel-booking-ref');
            var dates = btn.getAttribute('data-cancel-booking-dates');
            var total = btn.getAttribute('data-cancel-booking-total');
            var msg = btn.getAttribute('data-cancel-policy-msg');
            var badgeClass = btn.getAttribute('data-cancel-badge-class');

            if (form) form.action = '<?= url('/booking/') ?>' + id + '/cancel';
            if (refElem) refElem.textContent = ref;
            if (datesElem) datesElem.innerHTML = dates;
            if (totalElem) totalElem.textContent = total;
            if (policyMsg) policyMsg.textContent = msg;

            if (policyBox) {
                policyBox.className = 'p-3.5 rounded-2xl border text-xs font-medium space-y-1 ' + (badgeClass || 'bg-slate-50 text-slate-700 border-slate-200');
            }

            if (modal) modal.classList.remove('hidden');
        });
    });
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
