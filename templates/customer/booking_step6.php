<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 6 - Pay Your Deposit</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">2 &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">3 &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">4 &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">5 &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">6 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">7 Done</span>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-hidden">
        <div class="bg-safari-700 text-white px-6 py-4">
            <h2 class="font-bold">Bank Transfer Details</h2>
            <p class="text-xs text-safari-100">Deposit for booking <?= e($booking['booking_reference']) ?></p>
        </div>
        <div class="p-6 text-sm space-y-2">
            <div class="flex justify-between border-b border-stone-100 pb-2">
                <span class="text-stone-500">Bank</span><span class="font-semibold">Bank of Ceylon - Tissamaharama Branch</span>
            </div>
            <div class="flex justify-between border-b border-stone-100 pb-2">
                <span class="text-stone-500">Account name</span><span class="font-semibold">Sri Lanka Yala Safari (Pvt) Ltd</span>
            </div>
            <div class="flex justify-between border-b border-stone-100 pb-2">
                <span class="text-stone-500">Account number</span><span class="font-mono font-semibold">8080 1234 5678</span>
            </div>
            <div class="flex justify-between border-b border-stone-100 pb-2">
                <span class="text-stone-500">Amount to pay</span><span class="font-bold text-safari-700 text-lg"><?= lkr($booking['deposit_amount']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Reference</span><span class="font-mono font-semibold"><?= e($booking['booking_reference']) ?></span>
            </div>
        </div>
    </div>

    <?php if ($slipAwaitingVerification): ?>
        <div class="mt-6 bg-sky-50 border border-sky-300 text-sky-800 px-4 py-3 rounded-lg text-sm">
            Your slip has been uploaded and is awaiting verification by our Finance team.
            If it is rejected you will be able to upload a new slip here.
        </div>
    <?php endif; ?>

    <?php if ($canUploadSlip): ?>
        <form method="post" action="<?= url('/booking/step6') ?>" enctype="multipart/form-data"
              class="bg-white rounded-xl shadow border border-stone-200 p-6 mt-6">
            <?= csrf_field() ?>
            <h2 class="font-bold text-safari-800 mb-2">Upload payment slip</h2>
            <p class="text-xs text-stone-500 mb-4">JPG, PNG or PDF only. Maximum 2MB.</p>
            <input type="file" name="payment_slip" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required
                   class="block w-full text-sm text-stone-600 border border-stone-300 rounded-lg p-3 mb-4 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-safari-600 file:text-white hover:file:bg-safari-700">
            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold py-3 rounded-lg">
                Upload Slip
            </button>
        </form>
    <?php endif; ?>

    <div class="mt-4 text-center">
        <a href="<?= url('/booking/step5') ?>" class="text-safari-600 text-sm font-semibold hover:underline">&larr; Back to Review</a>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>