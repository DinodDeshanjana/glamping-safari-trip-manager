<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-8">Admin Dashboard</h1>

    <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Total bookings</p>
            <p class="text-2xl font-bold text-safari-700"><?= (int) ($stats['total_bookings'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Confirmed</p>
            <p class="text-2xl font-bold text-emerald-700"><?= (int) ($stats['confirmed'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Awaiting slip</p>
            <p class="text-2xl font-bold text-sky-700"><?= (int) ($stats['slips_uploaded'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Pending payments</p>
            <p class="text-2xl font-bold text-amber-700"><?= (int) $pendingPayments ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Users</p>
            <p class="text-2xl font-bold text-stone-700"><?= (int) $userCount ?></p>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-5">
            <p class="text-xs text-stone-500 uppercase">Revenue</p>
            <p class="text-2xl font-bold text-safari-700"><?= lkr($stats['revenue'] ?? 0) ?></p>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-3">Master Data</h2>
            <ul class="text-sm space-y-2">
                <li><a href="<?= url('/admin/tent-types') ?>" class="text-safari-600 hover:underline">Tent Types</a></li>
                <li><a href="<?= url('/admin/tents') ?>" class="text-safari-600 hover:underline">Tents</a></li>
                <li><a href="<?= url('/admin/safari-packages') ?>" class="text-safari-600 hover:underline">Safari Packages</a></li>
                <li><a href="<?= url('/admin/meal-plans') ?>" class="text-safari-600 hover:underline">Meal Plans</a></li>
            </ul>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-3">Pricing &amp; Access</h2>
            <ul class="text-sm space-y-2">
                <li><a href="<?= url('/admin/seasonal-pricing') ?>" class="text-safari-600 hover:underline">Seasonal Pricing</a></li>
                <li><a href="<?= url('/admin/promotions') ?>" class="text-safari-600 hover:underline">Promotions</a></li>
                <li><a href="<?= url('/admin/users') ?>" class="text-safari-600 hover:underline">Users &amp; Roles</a></li>
                <li><a href="<?= url('/admin/settings') ?>" class="text-safari-600 hover:underline">System Settings</a></li>
            </ul>
        </div>
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-3">Operations</h2>
            <ul class="text-sm space-y-2">
                <li><a href="<?= url('/admin/bookings') ?>" class="text-safari-600 hover:underline">All Bookings (cancel any)</a></li>
                <li><a href="<?= url('/admin/payments') ?>" class="text-safari-600 hover:underline">Payment Override (&gt;24h pending)</a></li>
            </ul>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>