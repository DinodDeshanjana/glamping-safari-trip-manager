<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-xl shadow border border-stone-200 p-10">
        <div class="text-6xl mb-4">🎉</div>
        <h1 class="text-3xl font-bold text-safari-800 mb-2">Booking Submitted!</h1>
        <p class="text-stone-500 mb-6">
            Thank you! Your booking is now pending payment verification.
            Our team will confirm it once the deposit is verified.
        </p>

        <div class="bg-safari-50 border border-safari-200 rounded-lg p-6 mb-8">
            <p class="text-sm text-stone-500 mb-1">Your booking reference</p>
            <p class="font-mono text-2xl font-bold text-safari-800"><?= e($booking['booking_reference']) ?></p>
            <p class="text-sm text-stone-500 mt-2">
                Stay: <?= e(format_date($booking['check_in'])) ?> to <?= e(format_date($booking['check_out'])) ?>
                &middot; <?= (int) $booking['number_of_guests'] ?> guest(s)
            </p>
            <p class="text-sm mt-1">
                <span class="text-stone-500">Deposit paid: </span>
                <span class="font-semibold"><?= lkr($booking['deposit_amount']) ?></span>
                <span class="text-stone-500"> &middot; Balance: </span>
                <span class="font-semibold"><?= lkr($booking['balance_amount']) ?></span>
            </p>
        </div>

        <div class="flex justify-center gap-4">
            <a href="<?= url('/booking/' . (int) $booking['id']) ?>"
               class="bg-safari-600 hover:bg-safari-700 text-white font-semibold px-6 py-2.5 rounded-lg">
                View Booking Details
            </a>
            <a href="<?= url('/dashboard') ?>"
               class="bg-stone-200 hover:bg-stone-300 font-semibold px-6 py-2.5 rounded-lg">
                Go to Dashboard
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>