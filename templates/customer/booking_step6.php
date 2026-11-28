<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Flash Messages (success / error / warning / info) -->
    <?php include __DIR__ . '/_flash.php'; ?>

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 6;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Header & Trip Context -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 4 of 4 &bull; Deposit Payment
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                        <span class="material-symbols-outlined text-[14px]">lock</span> Direct Bank Transfer
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Deposit Payment &amp; Transfer Verification
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Please transfer the required confirmation deposit and upload your payment slip receipt.
                </p>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-800 text-xs font-semibold shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[#F68A1E] text-[18px]">payments</span>
                <span>Ref: <strong class="font-mono text-slate-900"><?= e($booking['booking_reference']) ?></strong></span>
            </div>
        </div>
    </div>

    <?php if (!empty($booking['expires_at']) && $booking['status'] === 'payment_pending'): ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-6 flex items-start gap-3 text-amber-900">
            <span class="material-symbols-outlined text-amber-700 text-[20px] shrink-0">timer</span>
            <p class="text-xs sm:text-sm font-semibold leading-relaxed">
                Your reservation is held until <strong><?= e(format_datetime($booking['expires_at'])) ?></strong>.
                Please upload your deposit slip before then — the hold is released automatically after the deadline.
            </p>
        </div>
    <?php endif; ?>

    <!-- Luxury Bank Details Card -->
    <div class="bg-white rounded-[32px] shadow-[0_10px_40px_rgba(15,23,42,0.06)] border border-stone-200/80 overflow-hidden mb-8">
        <div class="bg-[#0F172A] text-white p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center text-[#F68A1E] shrink-0 border border-white/15">
                    <span class="material-symbols-outlined text-[22px]">account_balance</span>
                </span>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#F6DE95]">Direct Bank Transfer</span>
                    <h2 class="text-lg sm:text-xl font-bold font-display text-white">Bank Account Details</h2>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-stone-400 block">Deposit Amount</span>
                <span class="text-2xl sm:text-3xl font-black font-display text-emerald-400"><?= lkr($booking['deposit_amount']) ?></span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-4 text-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-4 border-b border-stone-100">
                <div class="bg-[#F8FAFC] rounded-2xl p-4 border border-slate-200/70">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Beneficiary Bank</span>
                    <span class="font-bold text-slate-900 text-sm sm:text-base">Bank of Ceylon</span>
                    <span class="text-xs text-slate-500 block mt-0.5">Tissamaharama Branch &bull; Sri Lanka</span>
                </div>
                <div class="bg-[#F8FAFC] rounded-2xl p-4 border border-slate-200/70">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Beneficiary Account Name</span>
                    <span class="font-bold text-slate-900 text-sm sm:text-base">Sri Lanka Yala Safari (Pvt) Ltd</span>
                    <span class="text-xs text-slate-500 block mt-0.5">Corporate Current Account</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-[#FFF7ED]/50 rounded-2xl p-4 border border-[#FED7AA]/80 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#C2410C] block mb-0.5">Account Number</span>
                        <span class="font-mono font-black text-lg text-slate-900" id="bankAccNo">8080 1234 5678</span>
                    </div>
                    <button type="button" onclick="copyText('8080 1234 5678', this)" class="inline-flex items-center gap-1 bg-white hover:bg-slate-900 hover:text-white text-slate-800 text-xs font-bold px-3 py-2 rounded-xl border border-stone-200 transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[15px]">content_copy</span>
                        <span>Copy</span>
                    </button>
                </div>

                <div class="bg-[#FFF7ED]/50 rounded-2xl p-4 border border-[#FED7AA]/80 flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#C2410C] block mb-0.5">Payment Reference</span>
                        <span class="font-mono font-black text-lg text-slate-900"><?= e($booking['booking_reference']) ?></span>
                    </div>
                    <button type="button" onclick="copyText('<?= e($booking['booking_reference']) ?>', this)" class="inline-flex items-center gap-1 bg-white hover:bg-slate-900 hover:text-white text-slate-800 text-xs font-bold px-3 py-2 rounded-xl border border-stone-200 transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[15px]">content_copy</span>
                        <span>Copy</span>
                    </button>
                </div>
            </div>

            <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 text-xs text-amber-900 flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-700 text-[20px] shrink-0">info</span>
                <span>Please quote your booking reference <strong class="font-mono"><?= e($booking['booking_reference']) ?></strong> in the transfer remarks / description.</span>
            </div>
        </div>
    </div>

    <?php if ($slipAwaitingVerification): ?>
        <!-- Pending Verification State -->
        <div class="bg-sky-50 border border-sky-300 rounded-[28px] p-6 sm:p-8 text-sky-900 shadow-sm mb-8 flex items-start gap-4">
            <span class="w-10 h-10 rounded-2xl bg-sky-100 border border-sky-200 text-sky-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">hourglass_top</span>
            </span>
            <div>
                <h3 class="text-base font-bold">Payment Slip Under Verification</h3>
                <p class="text-xs sm:text-sm text-sky-800/80 mt-1 leading-relaxed">
                    Your payment receipt has been received and is currently being verified by our Finance department. You will receive an automated confirmation email as soon as it is approved.
                </p>
                <div class="mt-4 flex gap-3">
                    <a href="<?= url('/booking/' . (int)$booking['id']) ?>" class="inline-flex items-center gap-1.5 bg-sky-700 hover:bg-sky-800 text-white font-bold text-xs px-5 py-2.5 rounded-full transition-colors">
                        View Reservation Details &rarr;
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($canUploadSlip): ?>
        <!-- Modern Drag & Drop File Upload Box -->
        <form method="post" action="<?= url('/booking/step6') ?>" enctype="multipart/form-data" class="bg-white rounded-[32px] shadow-sm border border-stone-200/80 p-6 sm:p-8 mb-8 space-y-6">
            <?= csrf_field() ?>

            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center font-bold border border-[#FED7AA]">
                    <span class="material-symbols-outlined text-[20px]">upload_file</span>
                </span>
                <div>
                    <h2 class="text-lg font-bold text-[#0F172A] font-display">Upload Bank Transfer Slip</h2>
                    <p class="text-xs text-stone-500">Attach screenshot or PDF receipt of your deposit payment (Max 2MB).</p>
                </div>
            </div>

            <!-- Upload Dropzone -->
            <div class="relative border-2 border-dashed border-slate-300 hover:border-[#F68A1E] bg-[#F8FAFC] hover:bg-[#FFF7ED]/20 rounded-3xl p-8 text-center transition-all cursor-pointer group" id="dropzone">
                <input type="file" id="payment_slip" name="payment_slip" required accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 text-slate-400 group-hover:text-[#F68A1E] group-hover:border-[#FED7AA] flex items-center justify-center mx-auto mb-3 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[28px]">cloud_upload</span>
                </div>

                <p class="text-sm font-bold text-slate-800 group-hover:text-[#F68A1E] transition-colors" id="fileName">
                    Click to select file or drag &amp; drop here
                </p>
                <p class="text-xs text-slate-400 mt-1">Supports PNG, JPG, JPEG or PDF (up to 2MB)</p>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-9 py-4 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[20px]">cloud_done</span>
                    <span>Upload Slip &amp; Confirm Booking</span>
                </button>
            </div>
        </form>
    <?php endif; ?>

    <!-- Navigation Action Bar -->
    <div class="flex items-center justify-between pt-4 border-t border-slate-200/80">
        <a href="<?= url('/booking/step5') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-slate-100 transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Back to Review Summary</span>
        </a>
    </div>

</div>

<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(function(){
        var original = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined text-[15px] text-emerald-600">check</span> <span>Copied!</span>';
        setTimeout(function(){ btn.innerHTML = original; }, 2000);
    });
}

(function(){
    var fileInput = document.getElementById('payment_slip');
    var fileName = document.getElementById('fileName');
    if (fileInput && fileName) {
        fileInput.addEventListener('change', function(){
            if (fileInput.files && fileInput.files[0]) {
                fileName.innerHTML = '<span class="text-emerald-700 font-bold flex items-center justify-center gap-1.5"><span class="material-symbols-outlined text-[18px]">attach_file</span> ' + fileInput.files[0].name + ' (' + Math.round(fileInput.files[0].size / 1024) + ' KB)</span>';
            }
        });
    }
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
