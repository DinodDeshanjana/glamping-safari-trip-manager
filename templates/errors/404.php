<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-20 text-center">
    <div class="text-7xl mb-6">🦁</div>
    <h1 class="text-4xl font-bold text-safari-800 mb-3">404 - Page Not Found</h1>
    <p class="text-stone-500 mb-8">The page you are looking for has wandered off into the wilderness.</p>
    <a href="<?= url('/') ?>" class="inline-block bg-safari-600 hover:bg-safari-700 text-white px-6 py-3 rounded-lg font-semibold">
        Back to Home
    </a>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>