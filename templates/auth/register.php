<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-md p-8 border border-stone-200">
        <h1 class="text-2xl font-bold text-safari-800 mb-1">Create your account</h1>
        <p class="text-sm text-stone-500 mb-6">Start booking your glamping and safari experience.</p>

        <form method="post" action="<?= url('/auth/register') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="full_name" class="block text-sm font-medium mb-1">Full name</label>
                <input type="text" id="full_name" name="full_name" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                       value="<?= e(old('full_name')) ?>">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('email')) ?>">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium mb-1">Phone (optional)</label>
                    <input type="text" id="phone" name="phone"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('phone')) ?>">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="nationality" class="block text-sm font-medium mb-1">Nationality (optional)</label>
                    <input type="text" id="nationality" name="nationality"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('nationality')) ?>">
                </div>
                <div>
                    <label for="passport_number" class="block text-sm font-medium mb-1">Passport no. (optional)</label>
                    <input type="text" id="passport_number" name="passport_number"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                           value="<?= e(old('passport_number')) ?>">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" id="password" name="password" required minlength="8"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                           class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-safari-600 hover:bg-safari-700 text-white font-semibold py-2.5 rounded-lg">
                Create Account
            </button>
        </form>

        <p class="text-sm text-stone-500 mt-6 text-center">
            Already registered?
            <a href="<?= url('/auth/login') ?>" class="text-safari-600 font-semibold hover:underline">Sign in</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>