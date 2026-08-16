<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-md p-8 border border-stone-200">
        <h1 class="text-2xl font-bold text-safari-800 mb-1">Welcome back</h1>
        <p class="text-sm text-stone-500 mb-6">Sign in to manage your bookings.</p>

        <form method="post" action="<?= url('/auth/login') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input type="email" id="email" name="email" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none"
                       value="<?= e(old('email')) ?>">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-safari-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-safari-600 hover:bg-safari-700 text-white font-semibold py-2.5 rounded-lg">
                Sign In
            </button>
        </form>

        <p class="text-sm text-stone-500 mt-6 text-center">
            New here?
            <a href="<?= url('/auth/register') ?>" class="text-safari-600 font-semibold hover:underline">Create an account</a>
        </p>
    </div>

    <div class="mt-6 bg-stone-100 border border-stone-200 rounded-lg p-4 text-xs text-stone-600">
        <p class="font-semibold mb-1">Demo accounts (from seed data):</p>
        <p>Admin: admin@srilankayalasafari.lk / Admin@123</p>
        <p>Front Office: frontoffice@demo.lk / Demo@123</p>
        <p>Safari Manager: safarimanager@demo.lk / Demo@123</p>
        <p>Finance: finance@demo.lk / Demo@123</p>
        <p>Customer: customer@demo.lk / Customer@123</p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>