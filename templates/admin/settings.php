<?php
/**
 * Admin System Settings View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex items-center gap-3.5 hover:shadow-md transition-shadow">
            <div class="w-10 h-10 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/60 flex items-center justify-center text-[#F68A1E] shadow-sm">
                <span class="material-symbols-outlined text-[22px]">settings</span>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">System Settings</h1>
                <p class="text-xs text-slate-500 font-medium">Configure financial parameters, tax rates, and default currency</p>
            </div>
        </div>

        <!-- Form Card -->
        <form method="post" action="<?= url('/admin/settings') ?>" data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-5 hover:shadow-md transition-shadow">
            <?= csrf_field() ?>
            <div>
                <label for="deposit_percentage" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deposit percentage (%)</label>
                <input type="number" id="deposit_percentage" name="deposit_percentage" min="0" max="100" step="0.01" required
                       value="<?= e($settings['deposit_percentage']) ?>" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                <p class="text-xs text-slate-400 mt-1">Percentage of the total amount collected as deposit at booking time.</p>
            </div>
            <div>
                <label for="tax_rate" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tax rate (%)</label>
                <input type="number" id="tax_rate" name="tax_rate" min="0" max="100" step="0.01" required
                       value="<?= e($settings['tax_rate']) ?>" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                <p class="text-xs text-slate-400 mt-1">Applied to invoices at check-out (set to 0 to disable).</p>
            </div>
            <div>
                <label for="extra_guest_fee" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Extra guest fee per night</label>
                <input type="number" id="extra_guest_fee" name="extra_guest_fee" min="0" step="0.01" required
                       value="<?= e($settings['extra_guest_fee']) ?>" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div>
                <label for="currency" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Currency code</label>
                <input type="text" id="currency" name="currency" maxlength="10" required
                       value="<?= e($settings['currency']) ?>" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-sm text-[#0F172A] uppercase bg-[#F8FAFC] outline-none transition-all">
            </div>
            <div class="pt-3">
                <button type="submit" class="w-full bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-orange-500/20 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>