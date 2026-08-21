<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <a href="<?= url('/staff/front_office/arrivals') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-[#C2410C] transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Back to Arrivals
        </a>

        <div data-reveal class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            <div class="bg-linear-to-r from-emerald-600 to-emerald-500 text-white px-6 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">login</span></span>
                    <div>
                        <h1 class="font-black text-lg leading-tight">Check In — <?= e($booking['booking_reference']) ?></h1>
                        <p class="text-xs font-medium text-emerald-50 opacity-90">Confirm guest arrival &amp; activate tent</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-emerald-700 border border-emerald-200"><?= e(ucwords(str_replace('_',' ', $booking['status']))) ?></span>
            </div>

            <div class="p-6 space-y-3 text-sm">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Guest</span>
                    <span class="font-bold text-[#0F172A] text-right"><?= e($booking['full_name']) ?> <span class="text-slate-400 font-normal">(<?= e($booking['email']) ?>)</span></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Tent</span>
                    <span class="font-bold text-[#0F172A]"><span class="font-mono bg-slate-900 text-white px-2 py-0.5 rounded-lg text-xs">Tent <?= e($booking['tent_number']) ?></span> — <?= e($booking['tent_type_name']) ?></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Stay</span>
                    <span class="font-semibold"><?= e(format_date($booking['check_in'])) ?> → <?= e(format_date($booking['check_out'])) ?> <span class="text-slate-400">(<?= nights_between($booking['check_in'], $booking['check_out']) ?> nights)</span></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Guests</span>
                    <span class="font-bold"><?= (int) $booking['number_of_guests'] ?> Guests</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Deposit paid</span>
                    <span class="font-bold text-emerald-700"><?= lkr((float) $booking['deposit_amount']) ?></span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4 py-2.5">
                    <span class="text-slate-500 font-medium">Balance due at check-out</span>
                    <span class="font-black text-[#0F172A]"><?= lkr((float) $booking['balance_amount']) ?></span>
                </div>
            </div>

            <div class="px-6 pb-6 pt-2">
                <?php if ($booking['status'] === 'checked_in'): ?>
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                        <p class="text-sm font-bold text-emerald-700 flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">verified</span> Already Checked In</p>
                        <p class="text-xs text-slate-500 mt-1">This guest is currently in-house.</p>
                        <div class="mt-3 flex justify-center gap-2">
                            <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="px-4 py-2 rounded-xl bg-white border border-emerald-200 text-emerald-700 font-bold text-xs hover:bg-emerald-50 transition-colors">View Stay</a>
                            <a href="<?= url('/staff/front_office/in-house') ?>" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition-colors">In-House List</a>
                        </div>
                    </div>
                <?php elseif (!in_array($booking['status'], ['confirmed','payment_verified'], true)): ?>
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-center">
                        <p class="text-sm font-bold text-amber-800">Not ready for check-in</p>
                        <p class="text-xs text-slate-500 mt-1">Current status: <?= e($booking['status']) ?> — only confirmed or payment-verified bookings can be checked in.</p>
                        <a href="<?= url('/staff/front_office/booking/' . (int) $booking['id']) ?>" class="mt-3 inline-block px-4 py-2 rounded-xl bg-white border border-amber-200 text-amber-800 font-bold text-xs">View Stay</a>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-black py-3.5 rounded-2xl shadow-md shadow-emerald-600/20 hover:scale-[1.01] active:scale-[0.99] transition-all">
                            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            Confirm Check In
                        </button>
                        <p class="text-xs text-center text-slate-400 mt-2">Tent <?= e($booking['tent_number']) ?> will be marked as <span class="font-bold text-[#C2410C]">Occupied</span>.</p>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
