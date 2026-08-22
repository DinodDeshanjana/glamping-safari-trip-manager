<?php
/**
 * Modern Finance Officer Dashboard
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$slipIsImage = static function (array $p): bool {
    return trim((string) ($p['evidence_path'] ?? '')) !== ''
        && in_array(strtolower((string) pathinfo((string) $p['evidence_path'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
};
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">account_balance_wallet</span>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Finance &amp; Revenue Operations</h1>
                    <p class="text-sm sm:text-base text-slate-500 font-medium mt-0.5">Verify bank slips, audit cashflows, and manage guest payments</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance/pending') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                    <span>Verify Slips (<?= (int) $pendingCount ?>)</span>
                </a>
                <a href="<?= url('/staff/finance/payments') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-white hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">history</span>
                    <span>Payment History</span>
                </a>
                <a href="<?= url('/staff/finance/reports') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">monitoring</span>
                    <span>Revenue Reports</span>
                </a>
            </div>
        </div>

        <!-- 4 Top Financial KPI Cards -->
        <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <a href="<?= url('/staff/finance/pending') ?>" data-reveal data-reveal-delay="0" class="group bg-white hover:bg-[#FFFBF5]/70 rounded-2xl p-5 border border-[#FED7AA] bg-[#FFF7ED]/25 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#C2410C] uppercase tracking-wider">Pending Slip Verifications</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">pending</span>
                    </span>
                </div>
                <div class="text-3xl font-black text-[#C2410C] mt-2"><?= (int) $pendingCount ?></div>
                <div class="text-xs font-bold text-[#C2410C] group-hover:underline mt-2 flex items-center gap-1">
                    <span>Review Bank Slips</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                </div>
            </a>

            <div data-reveal data-reveal-delay="50" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Verified Today</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">today</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-emerald-700 mt-2 truncate"><?= lkr((float) $verifiedToday) ?></div>
                <div class="text-xs font-medium text-slate-400 mt-1">Deposits &amp; balances collected</div>
            </div>

            <div data-reveal data-reveal-delay="100" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Revenue This Month</span>
                    <span class="w-8 h-8 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">trending_up</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-[#0F172A] mt-2 truncate"><?= lkr((float) $revenueThisMonth) ?></div>
                <div class="text-xs font-medium text-slate-400 mt-1">Verified earnings (MTD)</div>
            </div>

            <div data-reveal data-reveal-delay="150" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-rose-700 uppercase tracking-wider">Outstanding Balances</span>
                    <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">credit_card_off</span>
                    </span>
                </div>
                <div class="text-2xl font-black text-rose-600 mt-2 truncate"><?= lkr((float) $outstandingTotal) ?></div>
                <div class="text-xs font-medium text-slate-400 mt-1">Pending at check-out</div>
            </div>

        </div>

        <!-- 2-Column Split Tables -->
        <div data-reveal-group class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Pending Verifications Stream -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-orange-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Recent Pending Slips Queue</h3>
                    </div>
                    <a href="<?= url('/staff/finance/pending') ?>" class="text-xs font-bold text-[#C2410C] hover:underline">View All Queue &rarr;</a>
                </div>

                <?php if ($pendingPayments === []): ?>
                    <div class="p-12 text-center text-xs text-slate-400">
                        <span class="material-symbols-outlined text-4xl text-emerald-400 mb-2">task_alt</span>
                        <p class="font-bold text-[#0F172A]">All Clear!</p>
                        <p>No payments currently awaiting verification.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="px-5 py-3 text-left">Booking</th>
                                    <th class="px-4 py-3 text-left">Guest</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-5 py-3 text-right">Verification Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($pendingPayments as $p): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-3.5 font-mono font-bold text-[#C2410C]">
                                            <?= e($p['booking_reference']) ?>
                                        </td>
                                        <td class="px-4 py-3.5 font-semibold text-[#0F172A]"><?= e($p['full_name']) ?></td>
                                        <td class="px-4 py-3.5 text-right font-black text-[#0F172A]"><?= lkr((float) $p['amount']) ?></td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                                   data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                                   class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-xs transition-colors">Slip</a>
                                                
                                                <form method="post" action="<?= url('/staff/finance/verify/' . (int) $p['id']) ?>" class="inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow-xs transition-all">Verify</button>
                                                </form>

                                                <form method="post" action="<?= url('/staff/finance/reject/' . (int) $p['id']) ?>" class="inline"
                                                      onsubmit="return confirm('Reject this payment? The customer can upload a new slip.');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-lg text-xs transition-colors">Reject</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Verified Payments -->
            <div data-reveal data-reveal-delay="120" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-linear-to-r from-emerald-50/40 to-white">
                    <div class="flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                        <h3 class="font-black text-sm text-[#0F172A]">Recent Verified Payments Log</h3>
                    </div>
                    <a href="<?= url('/staff/finance/payments') ?>" class="text-xs font-bold text-emerald-700 hover:underline">View History &rarr;</a>
                </div>

                <?php if ($recentVerified === []): ?>
                    <p class="p-12 text-center text-xs text-slate-400">No verified payment transactions recorded yet.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="px-5 py-3 text-left">Booking</th>
                                    <th class="px-4 py-3 text-left">Type</th>
                                    <th class="px-4 py-3 text-left">Method</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-4 py-3 text-left">Date</th>
                                    <th class="px-5 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <?php foreach ($recentVerified as $p): ?>
                                    <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                        <td class="px-5 py-3.5 font-mono font-bold text-[#C2410C]">
                                            <?= e($p['booking_reference']) ?>
                                        </td>
                                        <td class="px-4 py-3.5 capitalize font-semibold text-[#0F172A]"><?= e($p['payment_type']) ?></td>
                                        <td class="px-4 py-3.5 capitalize text-slate-600"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                        <td class="px-4 py-3.5 text-right font-black text-[#0F172A] <?= $p['payment_type'] === 'refund' ? 'text-rose-600' : '' ?>">
                                            <?= lkr((float) $p['amount']) ?>
                                        </td>
                                        <td class="px-4 py-3.5 text-slate-500"><?= e(format_date($p['payment_date'])) ?></td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>"
                                               class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-xs transition-colors">Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>