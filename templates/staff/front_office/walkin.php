<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">
    <a href="<?= url('/staff/front_office') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to dashboard</a>

    <h1 class="text-2xl font-bold text-safari-800 mt-4 mb-6">Walk-in Booking</h1>

    <form method="post" action="<?= url('/staff/front_office/walkin') ?>" class="space-y-6">
        <?= csrf_field() ?>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Guest Details</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-sm font-medium mb-1">Full name *</label>
                    <input type="text" id="customer_name" name="customer_name" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_email" class="block text-sm font-medium mb-1">Email *</label>
                    <input type="email" id="customer_email" name="customer_email" required class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_phone" class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" id="customer_phone" name="customer_phone" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="customer_nationality" class="block text-sm font-medium mb-1">Nationality</label>
                    <input type="text" id="customer_nationality" name="customer_nationality" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Stay</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label for="check_in" class="block text-sm font-medium mb-1">Check-in *</label>
                    <input type="date" id="check_in" name="check_in" required min="<?= e(date('Y-m-d')) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="check_out" class="block text-sm font-medium mb-1">Check-out *</label>
                    <input type="date" id="check_out" name="check_out" required min="<?= e(date('Y-m-d')) ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="number_of_guests" class="block text-sm font-medium mb-1">Guests *</label>
                    <input type="number" id="number_of_guests" name="number_of_guests" min="1" max="10" value="1" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Extras (optional)</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="safari_package_id" class="block text-sm font-medium mb-1">Safari package</label>
                    <select id="safari_package_id" name="safari_package_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="">- None -</option>
                        <?php foreach (\App\Models\SafariPackage::allWithSlot('name ASC') as $p): ?>
                            <option value="<?= (int) $p['id'] ?>"><?= e($p['name']) ?> (<?= lkr($p['base_price_per_person']) ?>/person<?= !empty($p['slot_name']) ? ' - ' . e($p['slot_name']) : '' ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="time_slot_id" class="block text-sm font-medium mb-1">Time slot</label>
                    <select id="time_slot_id" name="time_slot_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="">- None -</option>
                        <?php foreach (\App\Models\SafariTimeSlot::allWithRange() as $slot): ?>
                            <option value="<?= (int) $slot['id'] ?>"><?= e($slot['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="safari_date" class="block text-sm font-medium mb-1">Safari date</label>
                    <input type="date" id="safari_date" name="safari_date" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label for="meal_plan_id" class="block text-sm font-medium mb-1">Meal plan</label>
                    <select id="meal_plan_id" name="meal_plan_id" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="">- None -</option>
                        <?php foreach (\App\Models\MealPlan::allWithMealTime('name ASC') as $mp): ?>
                            <?php if ((float) $mp['base_price_per_person'] <= 0) continue; ?>
                            <option value="<?= (int) $mp['id'] ?>"><?= e($mp['name']) ?><?= !empty($mp['meal_name']) ? ' (' . e($mp['meal_name']) . ')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Payment</h2>
            <div class="flex gap-4 items-center">
                <div class="flex-1">
                    <label for="payment_method" class="block text-sm font-medium mb-1">Deposit payment method *</label>
                    <select id="payment_method" name="payment_method" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                    </select>
                </div>
                <p class="text-xs text-stone-500 pt-5">Deposit of <?= (float) settings('deposit_percentage', 30) ?>% is collected now, balance at check-out.</p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
                Create Walk-in Booking
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>