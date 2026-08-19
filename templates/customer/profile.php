<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-lg mx-auto px-4 py-12">
    <a href="<?= url('/dashboard') ?>" class="text-safari-600 text-sm hover:underline">&larr; Back to my bookings</a>

    <div class="bg-white rounded-xl shadow-md p-8 border border-stone-200 mt-4">
        <h1 class="text-2xl font-bold text-safari-800 mb-1">My Profile</h1>
        <p class="text-sm text-stone-500 mb-6">Update your personal details and password.</p>

        <form method="post" action="<?= url('/profile') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="full_name" class="block text-sm font-medium mb-1">Full name</label>
                <input type="text" id="full_name" name="full_name" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                       value="<?= e(old('full_name', (string) ($user['full_name'] ?? ''))) ?>">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('email', (string) ($user['email'] ?? ''))) ?>">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium mb-1">Phone (optional)</label>
                    <input type="text" id="phone" name="phone"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('phone', (string) ($user['phone'] ?? ''))) ?>">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="nationality" class="block text-sm font-medium mb-1">Nationality (optional)</label>
                    <input type="text" id="nationality" name="nationality"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('nationality', (string) ($customer['nationality'] ?? ''))) ?>">
                </div>
                <div>
                    <label for="passport_number" class="block text-sm font-medium mb-1">Passport no. (optional)</label>
                    <input type="text" id="passport_number" name="passport_number"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('passport_number', (string) ($customer['passport_number'] ?? ''))) ?>">
                </div>
            </div>
            <div>
                <label for="address" class="block text-sm font-medium mb-1">Address (optional)</label>
                <input type="text" id="address" name="address"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                       value="<?= e(old('address', (string) ($customer['address'] ?? ''))) ?>">
            </div>

            <hr class="border-stone-200">

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="current_password" class="block text-sm font-medium mb-1">Current password</label>
                    <input type="password" id="current_password" name="current_password"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           autocomplete="current-password">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="new_password" class="block text-sm font-medium mb-1">New password</label>
                        <input type="password" id="new_password" name="new_password" minlength="8"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                               autocomplete="new-password">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium mb-1">Confirm new password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" minlength="8"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                               autocomplete="new-password">
                    </div>
                </div>
                <p class="text-xs text-stone-500">Leave the password fields empty to keep your current password.</p>
            </div>

            <button type="submit" class="w-full bg-safari-600 hover:bg-safari-700 text-white font-semibold py-2.5 rounded-lg">
                Save Changes
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>