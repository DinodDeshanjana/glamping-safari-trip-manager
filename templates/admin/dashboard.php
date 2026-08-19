<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-safari-800 mb-8">Admin Dashboard</h1>

    <div class="grid md:grid-cols-3 lg:grid-cols-7 gap-4 mb-8">
        <a href="<?= url('/admin/bookings') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Total bookings</p>
            <p class="text-2xl font-bold text-safari-700"><?= (int) ($stats['total_bookings'] ?? 0) ?></p>
        </a>
        <a href="<?= url('/admin/bookings?status=confirmed') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Confirmed</p>
            <p class="text-2xl font-bold text-emerald-700"><?= (int) ($stats['confirmed'] ?? 0) ?></p>
        </a>
        <a href="<?= url('/admin/bookings?status=payment_slip_uploaded') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Awaiting slip</p>
            <p class="text-2xl font-bold text-sky-700"><?= (int) ($stats['slips_uploaded'] ?? 0) ?></p>
        </a>
        <a href="<?= url('/admin/bookings?status=payment_pending') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Pending payments</p>
            <p class="text-2xl font-bold text-amber-700"><?= (int) $pendingPayments ?></p>
        </a>
        <a href="<?= url('/admin/tents') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Occupancy today</p>
            <p class="text-2xl font-bold text-stone-700"><?= (float) $occupancyPercent ?>%</p>
            <p class="text-[11px] text-stone-400"><?= (int) $tentCount ?> tents</p>
        </a>
        <a href="<?= url('/admin/users') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Users</p>
            <p class="text-2xl font-bold text-stone-700"><?= (int) $userCount ?></p>
        </a>
        <a href="<?= url('/admin/payments') ?>" class="block bg-white rounded-xl shadow border border-stone-200 p-5 hover:border-safari-400 hover:shadow-md hover:bg-safari-50 transition-all">
            <p class="text-xs text-stone-500 uppercase">Revenue</p>
            <p class="text-2xl font-bold text-safari-700"><?= lkr($stats['revenue'] ?? 0) ?></p>
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
            <h2 class="font-bold text-safari-800 mb-4">Pending Actions</h2>
            <ul class="space-y-3 text-sm">
                <li>
                    <a href="<?= url('/admin/payments') ?>" class="flex items-center justify-between gap-3 p-3 rounded-lg border border-stone-200 hover:border-safari-400 hover:bg-safari-50 transition-colors">
                        <span class="flex items-center gap-2.5 text-stone-700">
                            <span class="material-symbols-outlined text-[18px] text-amber-600">payments</span>
                            Stale payments (&gt;24h)
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold <?= count($stalePayments) > 0 ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' ?>"><?= count($stalePayments) ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('/admin/bookings') ?>" class="flex items-center justify-between gap-3 p-3 rounded-lg border border-stone-200 hover:border-safari-400 hover:bg-safari-50 transition-colors">
                        <span class="flex items-center gap-2.5 text-stone-700">
                            <span class="material-symbols-outlined text-[18px] text-sky-600">flight_takeoff</span>
                            Arrivals today
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold <?= count($arrivalsToday) > 0 ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700' ?>"><?= count($arrivalsToday) ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('/admin/bookings') ?>" class="flex items-center justify-between gap-3 p-3 rounded-lg border border-stone-200 hover:border-safari-400 hover:bg-safari-50 transition-colors">
                        <span class="flex items-center gap-2.5 text-stone-700">
                            <span class="material-symbols-outlined text-[18px] text-purple-600">flight_land</span>
                            Departures today
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold <?= count($departuresToday) > 0 ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' ?>"><?= count($departuresToday) ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('/staff/safari_manager') ?>" class="flex items-center justify-between gap-3 p-3 rounded-lg border border-stone-200 hover:border-safari-400 hover:bg-safari-50 transition-colors">
                        <span class="flex items-center gap-2.5 text-stone-700">
                            <span class="material-symbols-outlined text-[18px] text-terracotta-600">pets</span>
                            Unassigned safaris
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold <?= count($unassignedSafaris) > 0 ? 'bg-terracotta-100 text-terracotta-700' : 'bg-emerald-100 text-emerald-700' ?>"><?= count($unassignedSafaris) ?></span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow border border-stone-200 p-6 lg:col-span-2">
            <h2 class="font-bold text-safari-800 mb-4">Verified Revenue - Last 6 Months</h2>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow border border-stone-200 overflow-x-auto mb-8">
        <div class="flex items-center justify-between px-5 py-4 border-b border-stone-200">
            <h2 class="font-bold text-safari-800">Recent Bookings</h2>
            <a href="<?= url('/admin/bookings') ?>" class="text-xs text-safari-600 hover:underline font-semibold">View all</a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-600 text-left">
            <tr>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Tent</th>
                <th class="px-4 py-3">Dates</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3">Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            <?php if ($recentBookings === []): ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-stone-500">No bookings yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($recentBookings as $b): ?>
                <tr>
                    <td class="px-4 py-3 font-mono font-semibold text-safari-700"><?= e($b['booking_reference']) ?></td>
                    <td class="px-4 py-3"><?= e($b['full_name']) ?></td>
                    <td class="px-4 py-3"><?= e($b['tent_number']) ?> - <?= e($b['tent_type_name']) ?></td>
                    <td class="px-4 py-3"><?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?></td>
                    <td class="px-4 py-3 text-right"><?= lkr($b['total_amount']) ?></td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            <?= $b['status'] === 'cancelled' ? 'bg-red-100 text-red-700'
                                : (in_array($b['status'], ['confirmed', 'checked_in'], true) ? 'bg-emerald-100 text-emerald-800'
                                : (in_array($b['status'], ['checked_out', 'completed'], true) ? 'bg-stone-100 text-stone-600'
                                : 'bg-amber-100 text-amber-800')) ?>">
                            <?= e(str_replace('_', ' ', $b['status'])) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    var canvas = document.getElementById('revenueChart');
    if (!canvas || typeof Chart === 'undefined') { return; }
    var revenueData = <?= json_encode($revenueSeries, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: revenueData.map(function (r) { return r.label; }),
            datasets: [{
                label: 'Verified revenue (<?= e(currency()) ?>)',
                data: revenueData.map(function (r) { return r.total; }),
                backgroundColor: 'rgba(184, 88, 50, 0.85)',
                hoverBackgroundColor: 'rgba(153, 68, 38, 0.95)',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            return ' <?= e(currency()) ?> ' + Number(ctx.raw).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: function (value) { return ' <?= e(currency()) ?> ' + value; } } }
            }
        }
    });
})();
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>