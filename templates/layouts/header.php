<?php
/**
 * Shared layout header.
 * Expects: $pageTitle (optional)
 */
$pageTitle = $pageTitle ?? 'Sri Lanka Yala Safari';
$user = auth_user();
$role = auth_role();
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$isStaff = in_array($role, ['Front Office Officer', 'Safari Manager', 'Finance Officer'], true);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Sri Lanka Yala Safari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        safari: {
                            50: '#f2f7f1',
                            100: '#e0eee0',
                            500: '#4a7c59',
                            600: '#3a6b49',
                            700: '#2f573c',
                            800: '#27472f',
                            900: '#1e3a27'
                        }
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">

<nav class="bg-safari-900 text-white shadow-lg sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="<?= url('/') ?>" class="flex items-center gap-2 font-bold text-lg">
                    <span class="text-2xl">🐆</span>
                    <span>Yala Glamping &amp; Safari</span>
                </a>
                <div class="hidden md:flex items-center gap-1">
                    <a href="<?= url('/') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Home</a>
                    <a href="<?= url('/search') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Search</a>
                    <?php if ($user): ?>
                        <a href="<?= url('/dashboard') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">My Bookings</a>
                        <?php if ($role === 'Front Office Officer'): ?>
                            <a href="<?= url('/staff/front_office') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Front Office</a>
                        <?php elseif ($role === 'Safari Manager'): ?>
                            <a href="<?= url('/staff/safari_manager') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Safari Manager</a>
                        <?php elseif ($role === 'Finance Officer'): ?>
                            <a href="<?= url('/staff/finance') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Finance</a>
                        <?php elseif ($role === 'System Administrator'): ?>
                            <a href="<?= url('/admin') ?>" class="px-3 py-2 rounded hover:bg-safari-800 text-sm">Admin</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <?php if ($user): ?>
                    <span class="hidden md:inline text-sm text-safari-100"><?= e($user['full_name']) ?>
                        <span class="text-safari-500 font-medium">(<?= e($role) ?>)</span>
                    </span>
                    <form method="post" action="<?= url('/auth/logout') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="bg-red-700 hover:bg-red-600 px-3 py-1.5 rounded text-sm">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?= url('/auth/login') ?>" class="px-3 py-1.5 rounded text-sm hover:bg-safari-800">Login</a>
                    <a href="<?= url('/auth/register') ?>" class="bg-amber-500 hover:bg-amber-400 text-safari-900 px-3 py-1.5 rounded text-sm font-semibold">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if (has_flash('success') || has_flash('error') || has_flash('info')): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4 space-y-2">
        <?php foreach (flash('success') as $m): ?>
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
        <?php foreach (flash('error') as $m): ?>
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
        <?php foreach (flash('info') as $m): ?>
            <div class="bg-sky-50 border border-sky-300 text-sky-800 px-4 py-3 rounded-lg text-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main class="flex-1">