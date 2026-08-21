<?php
/**
 * Modern Finance Payment History & Audit View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';

$statusBadges = [
    'pending' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
];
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
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">history</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Payment History &amp; Audit</h1>
                    <p class="text-xs text-slate-500 font-medium">All financial transactions, bank transfers, cash payments &amp; refunds</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/finance') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Back to Dashboard</span>
                </a>
                <a href="<?= url('/staff/finance/pending') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Verify Slips</span>
                </a>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="get" action="<?= url('/staff/finance/payments') ?>" data-reveal data-reveal-delay="50"
              class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end hover:shadow-md transition-shadow">
            <div class="lg:col-span-2">
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="fq">Search Reference or Guest</label>
                <input type="text" id="fq" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Booking ref or guest name"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="ffrom">From Date</label>
                <input type="date" id="ffrom" name="from" value="<?= e($filters['from'] ?? '') ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="fto">To Date</label>
                <input type="date" id="fto" name="to" value="<?= e($filters['to'] ?? '') ?>"
                       class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="fstatus">Status</label>
                <select id="fstatus" name="status" class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
                    <option value="">All Statuses</option>
                    <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending Verification</option>
                    <option value="verified" <?= ($filters['status'] ?? '') === 'verified' ? 'selected' : '' ?>>Verified</option>
                    <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1" for="ftype">Type</label>
                <select id="ftype" name="type" class="w-full text-xs font-semibold text-[#0F172A] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 bg-[#F8FAFC] outline-none transition-all">
                    <option value="">All Types</option>
                    <option value="deposit" <?= ($filters['type'] ?? '') === 'deposit' ? 'selected' : '' ?>>Deposit</option>
                    <option value="balance" <?= ($filters['type'] ?? '') === 'balance' ? 'selected' : '' ?>>Balance</option>
                    <option value="refund" <?= ($filters['type'] ?? '') === 'refund' ? 'selected' : '' ?>>Refund</option>
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-6 flex items-center gap-2 pt-1">
                <button type="submit" class="bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-xs transition-all">Apply Filter</button>
                <a href="<?= url('/staff/finance/payments') ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-5 py-2.5 rounded-full transition-all">Reset</a>
            </div>
        </form>

        <!-- Payments Table Card -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                <h3 class="font-black text-sm text-[#0F172A]">Transactions Log (<?= count($payments) ?>)</h3>
            </div>

            <?php if ($payments === []): ?>
                <div class="p-16 text-center text-xs text-slate-400">
                    <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">search_off</span>
                    <p class="font-bold text-[#0F172A]">No Transactions Found</p>
                    <p>No payment records matched your search filters.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-xs">
                        <thead class="bg-[#F8FAFC] text-slate-400 text-[10px] font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Booking Ref</th>
                                <th class="px-4 py-3.5 text-left">Guest</th>
                                <th class="px-4 py-3.5 text-left">Type</th>
                                <th class="px-4 py-3.5 text-left">Method</th>
                                <th class="px-4 py-3.5 text-right">Amount</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                                <th class="px-4 py-3.5 text-left">Date</th>
                                <th class="px-5 py-3.5 text-right">Bank Slip</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($payments as $p): ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    <td class="px-5 py-4 font-mono font-bold text-[#C2410C]">
                                        <a href="<?= url('/booking/' . (int) $p['booking_id']) ?>" class="hover:underline">
                                            <?= e($p['booking_reference']) ?>
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 font-bold text-[#0F172A]"><?= e($p['full_name']) ?></td>
                                    <td class="px-4 py-4 capitalize font-semibold"><?= e($p['payment_type']) ?></td>
                                    <td class="px-4 py-4 capitalize text-slate-500"><?= e(str_replace('_', ' ', (string) $p['payment_method'])) ?></td>
                                    <td class="px-4 py-4 text-right font-black text-[#0F172A] <?= $p['payment_type'] === 'refund' ? 'text-rose-600' : '' ?>">
                                        <?= lkr((float) $p['amount']) ?>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $statusBadges[$p['status']] ?? 'bg-slate-100 text-slate-600' ?>">
                                            <?= e(ucfirst((string) $p['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-slate-500"><?= e(format_date($p['payment_date'])) ?></td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <?php if ($p['evidence_path']): ?>
                                            <a href="<?= url('/staff/finance/slip/' . (int) $p['id']) ?>" target="_blank" rel="noopener"
                                               data-slip-modal data-slip-type="<?= $slipIsImage($p) ? 'image' : 'pdf' ?>"
                                               class="px-3 py-1 bg-white hover:bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] font-bold rounded-xl text-xs transition-colors inline-flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px]">attachment</span>
                                                <span>View Slip</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-slate-300 font-mono">-</span>
                                        <?php endif; ?>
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

<?php include __DIR__ . '/../../layouts/footer.php'; ?>

<?php include __DIR__ . '/_slip_modal.php'; ?>