<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14">

    <!-- Flash Messages (success / error / warning / info) -->
    <?php include __DIR__ . '/_flash.php'; ?>

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 7;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <div class="bg-white rounded-[36px] shadow-[0_15px_50px_rgba(15,23,42,0.08)] border border-slate-200/90 p-8 sm:p-12 text-center max-w-2xl mx-auto relative overflow-hidden">
        <!-- Top celebratory glow -->
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-[#F68A1E] via-emerald-500 to-[#EA580C]"></div>

        <div class="w-20 h-20 rounded-3xl bg-emerald-50 border-2 border-emerald-200 text-emerald-600 flex items-center justify-center mx-auto mb-5 shadow-lg shadow-emerald-500/10">
            <span class="material-symbols-outlined text-[44px]">verified</span>
        </div>

        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold tracking-wide uppercase mb-3">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Reservation Received
        </span>

        <h1 class="text-2xl sm:text-4xl font-black text-[#0F172A] font-display tracking-tight leading-tight mb-2">
            Your Safari Booking is Submitted!
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed mb-8">
            Thank you for choosing Yala Glamping Sanctuary. Your reservation is registered and our Finance team is verifying your payment slip.
        </p>

        <!-- Booking Reference Voucher Box -->
        <div class="bg-[#F8FAFC] border border-slate-200/80 rounded-3xl p-6 sm:p-7 mb-8 text-left space-y-4">
            <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-200">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-0.5">Booking Reference Code</span>
                    <span class="font-mono text-xl sm:text-2xl font-black text-[#0F172A] tracking-wider"><?= e($booking['booking_reference']) ?></span>
                </div>
                <button type="button" onclick="copyText('<?= e($booking['booking_reference']) ?>', this)" class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-900 hover:text-white text-slate-800 text-xs font-bold px-4 py-2 rounded-xl border border-slate-200 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">content_copy</span>
                    <span>Copy</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                <div>
                    <span class="text-slate-400 font-bold block mb-0.5">Stay Dates:</span>
                    <span class="font-bold text-slate-900"><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block mb-0.5">Party Size:</span>
                    <span class="font-bold text-slate-900"><?= (int) $booking['number_of_guests'] ?> Guest(s)</span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block mb-0.5">Deposit Amount:</span>
                    <span class="font-black text-emerald-700"><?= lkr($booking['deposit_amount']) ?></span>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block mb-0.5">Balance Due at Camp:</span>
                    <span class="font-bold text-slate-700"><?= lkr($booking['balance_amount']) ?></span>
                </div>
            </div>
        </div>

        <!-- Action CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <a href="<?= url('/booking/' . (int) $booking['id']) ?>"
               class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all text-xs sm:text-sm flex items-center justify-center gap-2">
                <span>View Full Details &amp; Slip</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>

            <a href="<?= url('/dashboard') ?>"
               class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold px-7 py-3.5 rounded-full transition-colors text-xs sm:text-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                <span>My Bookings</span>
            </a>
        </div>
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
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
