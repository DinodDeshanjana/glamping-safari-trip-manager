<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-6">System Settings</h1>

    <form method="post" action="<?= url('/admin/settings') ?>" class="bg-white rounded-xl shadow border border-stone-200 p-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="deposit_percentage" class="block text-sm font-medium mb-1">Deposit percentage (%)</label>
            <input type="number" id="deposit_percentage" name="deposit_percentage" min="0" max="100" step="0.01" required
                   value="<?= e($settings['deposit_percentage']) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            <p class="text-xs text-stone-400 mt-1">Percentage of the total amount collected as deposit at booking time.</p>
        </div>
        <div>
            <label for="tax_rate" class="block text-sm font-medium mb-1">Tax rate (%)</label>
            <input type="number" id="tax_rate" name="tax_rate" min="0" max="100" step="0.01" required
                   value="<?= e($settings['tax_rate']) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
            <p class="text-xs text-stone-400 mt-1">Applied to invoices at check-out (set to 0 to disable).</p>
        </div>
        <div>
            <label for="extra_guest_fee" class="block text-sm font-medium mb-1">Extra guest fee per night</label>
            <input type="number" id="extra_guest_fee" name="extra_guest_fee" min="0" step="0.01" required
                   value="<?= e($settings['extra_guest_fee']) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="currency" class="block text-sm font-medium mb-1">Currency code</label>
            <input type="text" id="currency" name="currency" maxlength="10" required
                   value="<?= e($settings['currency']) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2 uppercase">
        </div>
        <button type="submit" class="w-full bg-safari-600 hover:bg-safari-700 text-white font-semibold py-2.5 rounded-lg">
            Save Settings
        </button>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>