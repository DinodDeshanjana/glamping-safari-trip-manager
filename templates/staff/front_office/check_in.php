<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/front_office') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>

    <div class="bg-white rounded-xl shadow border border-stone-200 mt-4 overflow-hidden">
        <div class="bg-emerald-600 text-white px-6 py-4">
            <h1 class="font-bold text-xl">Check In - <?= e($booking['booking_reference']) ?></h1>
        </div>
        <div class="p-6 text-sm space-y-2">
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Guest</span><span class="font-semibold"><?= e($booking['full_name']) ?> (<?= e($booking['email']) ?>)</span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Tent</span><span class="font-semibold"><?= e($booking['tent_number']) ?> - <?= e($booking['tent_type_name']) ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Stay</span><span><?= e(format_date($booking['check_in'])) ?> to <?= e(format_date($booking['check_out'])) ?> (<?= nights_between($booking['check_in'], $booking['check_out']) ?> nights)</span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Guests</span><span><?= (int) $booking['number_of_guests'] ?></span></div>
            <div class="flex justify-between border-b border-stone-100 pb-2"><span class="text-stone-500">Deposit paid</span><span class="font-semibold text-emerald-700"><?= lkr($booking['deposit_amount']) ?></span></div>
            <div class="flex justify-between"><span class="text-stone-500">Balance due at check-out</span><span class="font-semibold"><?= lkr($booking['balance_amount']) ?></span></div>
        </div>
        <div class="px-6 pb-6">
            <form method="post" action="<?= url('/staff/front_office/check_in/' . (int) $booking['id']) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-lg">
                    Confirm Check In
                </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>