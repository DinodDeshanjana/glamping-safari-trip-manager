<?php
/**
 * Shared layout header.
 * Expects: $pageTitle (optional), $isHome (optional)
 */
$pageTitle = $pageTitle ?? 'Yala Green Trails';
$isHome = $isHome ?? false;
$user = auth_user();
$role = auth_role();
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$isStaff = in_array($role, ['Front Office Officer', 'Safari Manager', 'Finance Officer'], true);
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Yala Green Trails - Luxury Glamping & Wildlife Safari Trip Management in Yala National Park, Sri Lanka.">
    <title><?= e($pageTitle) ?> | Yala Green Trails</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🐆</text></svg>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "inverse-surface": "#303030",
                        "surface-tint": "#4d6453",
                        "on-secondary": "#ffffff",
                        "inverse-on-surface": "#f3f0f0",
                        "on-secondary-fixed": "#211c00",
                        "tertiary-container": "#2c2c28",
                        "on-tertiary-container": "#95938e",
                        "surface-container": "#f0eded",
                        "secondary-container": "#f1e18c",
                        "tertiary-fixed-dim": "#c9c6c1",
                        "on-surface": "#1b1c1c",
                        "surface-container-high": "#eae7e7",
                        "surface-container-highest": "#e4e2e1",
                        "secondary-fixed-dim": "#d7c775",
                        "secondary": "#6a5f17",
                        "on-secondary-container": "#6e631c",
                        "on-primary-container": "#819986",
                        "surface-dim": "#dcd9d9",
                        "surface": "#fcf9f8",
                        "on-surface-variant": "#434843",
                        "primary-container": "#1b3022",
                        "on-background": "#1b1c1c",
                        "on-tertiary-fixed-variant": "#474743",
                        "outline-variant": "#c3c8c1",
                        "on-tertiary-fixed": "#1c1c18",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "surface-variant": "#e4e2e1",
                        "primary-fixed": "#d0e9d4",
                        "tertiary-fixed": "#e5e2dc",
                        "surface-container-low": "#f6f3f2",
                        "on-secondary-fixed-variant": "#514700",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#b4cdb8",
                        "surface-bright": "#fcf9f8",
                        "primary-fixed-dim": "#b4cdb8",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#364c3c",
                        "secondary-fixed": "#f4e38e",
                        "tertiary": "#171814",
                        "primary": "#061b0e",
                        "on-primary-fixed": "#0b2013",
                        "background": "#fcf9f8",
                        "on-primary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "outline": "#737973",
                        safari: {
                            50: '#f2f7f1',
                            100: '#e0eee0',
                            500: '#4a7c59',
                            600: '#3a6b49',
                            700: '#2f573c',
                            800: '#27472f',
                            900: '#1e3a27'
                        }
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1.5rem",
                        "3xl": "2rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "panel-inner-padding": "32px",
                        "gutter": "24px",
                        "container-padding-mobile": "24px",
                        "container-padding": "64px",
                        "section-gap": "120px",
                        "base": "8px"
                    },
                    fontFamily: {
                        "display-lg-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "button": ["Inter", "sans-serif"],
                        "display-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    fontSize: {
                        "display-lg-mobile": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "button": ["15px", { "lineHeight": "20px", "fontWeight": "600" }],
                        "display-lg": ["72px", { "lineHeight": "80px", "letterSpacing": "-0.02em", "fontWeight": "700" }]
                    }
                }
            }
        };
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .text-glow {
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.visible, .fade-in-up.revealed {
            opacity: 1;
            transform: translateY(0);
        }
        [data-reveal] {
            opacity: 0;
            transform: translateY(42px);
            filter: blur(10px);
            transition: opacity 0.95s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.95s cubic-bezier(0.16, 1, 0.3, 1),
                        filter 0.95s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform, filter;
        }
        [data-reveal="left"] { transform: translateX(-56px); }
        [data-reveal="right"] { transform: translateX(56px); }
        [data-reveal="zoom"] { transform: scale(0.9); }
        [data-reveal="fade"] { transform: none; }
        [data-reveal].revealed {
            opacity: 1;
            transform: none;
            filter: blur(0);
        }
        .hero-border {
            border: 12px solid rgba(255,255,255,0.9);
            border-radius: 40px;
        }

        /* ---- Hero background fade + settle ---- */
        .hero-bg-img {
            opacity: 0;
            transform: scale(1.08);
            transition: opacity 1.1s ease-out, transform 4.6s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .hero-bg-img.loaded {
            opacity: 1;
            transform: scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal], .hero-bg-img { transition: none; opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-secondary-container selection:text-on-secondary-container min-h-screen flex flex-col<?= $isHome ? ' is-landing' : '' ?>">

<!-- Header component -->
<header class="bg-surface/90 dark:bg-primary/90 backdrop-blur-2xl shadow-sm docked full-width top-0 z-50 sticky transition-all duration-300 rounded-b-3xl" id="main-nav">
    <div class="flex justify-between items-center w-full px-container-padding-mobile md:px-container-padding py-2 md:py-2.5 max-w-7xl mx-auto">
        <div class="flex items-center gap-2 scale-95 active:scale-90 transition-transform hover:opacity-80 duration-300">
            <a class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed" href="<?= url('/') ?>">Yala Green Trails</a>
        </div>
        <nav class="hidden md:flex items-center gap-8">
            <a class="font-label-md text-label-md text-tertiary-container dark:text-tertiary-fixed relative after:content-[''] after:absolute after:-bottom-2 after:left-1/2 after:-translate-x-1/2 after:w-1.5 after:h-1.5 after:bg-secondary after:rounded-full hover:opacity-80 transition-opacity duration-300" href="<?= url('/') ?>">Home</a>
            <a class="font-label-md text-label-md text-on-surface hover:text-primary dark:hover:text-primary-fixed-dim transition-colors hover:opacity-80 duration-300" href="<?= url('/#safari') ?>">Safari</a>
            <a class="font-label-md text-label-md text-on-surface hover:text-primary dark:hover:text-primary-fixed-dim transition-colors hover:opacity-80 duration-300" href="<?= url('/#glamping') ?>">Glamping</a>
            <a class="font-label-md text-label-md text-on-surface hover:text-primary dark:hover:text-primary-fixed-dim transition-colors hover:opacity-80 duration-300" href="<?= url('/#packages') ?>">Packages</a>
            <a class="font-label-md text-label-md text-on-surface hover:text-primary dark:hover:text-primary-fixed-dim transition-colors hover:opacity-80 duration-300" href="<?= url('/#about') ?>">About Us</a>
            <a class="font-label-md text-label-md text-on-surface hover:text-primary dark:hover:text-primary-fixed-dim transition-colors hover:opacity-80 duration-300" href="<?= url('/#contact') ?>">Contact</a>
        </nav>
        <div class="flex items-center gap-4">
            <a href="<?= url('/search') ?>" class="hidden md:flex items-center justify-center w-10 h-10 rounded-full text-on-surface hover:bg-surface-variant transition-colors" title="Search Tents & Safaris">
                <span class="material-symbols-outlined">search</span>
            </a>
            <?php if ($user): ?>
                <a class="hidden md:block font-label-md text-label-md text-on-surface hover:text-primary transition-colors" href="<?= url('/dashboard') ?>">My Bookings</a>
                <?php if ($isStaff): ?>
                    <a class="hidden md:block font-label-md text-label-md text-secondary font-bold hover:text-primary transition-colors" href="<?= url('/staff/front_office') ?>">Staff Portal</a>
                <?php endif; ?>
                <form method="post" action="<?= url('/auth/logout') ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="hidden md:block font-label-md text-label-md text-red-600 hover:text-red-700 transition-colors">Logout</button>
                </form>
            <?php else: ?>
                <a class="hidden md:block font-label-md text-label-md text-on-surface hover:text-primary transition-colors" href="<?= url('/auth/login') ?>">Login</a>
            <?php endif; ?>
            <a class="bg-secondary-container text-on-secondary-container font-button text-button px-6 py-3 rounded-full hover:bg-secondary hover:text-on-secondary transition-colors duration-300 shadow-sm" href="<?= url('/search') ?>">Book Your Adventure</a>
            <button id="navToggle" class="md:hidden text-primary p-2 focus:outline-none" aria-label="Toggle menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
    <div id="mobileMenu" class="hidden md:hidden bg-surface border-t border-outline-variant/30 px-6 py-4 space-y-3 shadow-lg">
        <a href="<?= url('/') ?>" class="block font-label-md text-on-surface hover:text-primary">Home</a>
        <a href="<?= url('/#safari') ?>" class="block font-label-md text-on-surface hover:text-primary">Safari</a>
        <a href="<?= url('/#glamping') ?>" class="block font-label-md text-on-surface hover:text-primary">Glamping</a>
        <a href="<?= url('/#packages') ?>" class="block font-label-md text-on-surface hover:text-primary">Packages</a>
        <a href="<?= url('/#about') ?>" class="block font-label-md text-on-surface hover:text-primary">About Us</a>
        <a href="<?= url('/#contact') ?>" class="block font-label-md text-on-surface hover:text-primary">Contact</a>
        <hr class="border-outline-variant/30">
        <?php if ($user): ?>
            <a href="<?= url('/dashboard') ?>" class="block font-label-md text-on-surface">My Bookings (<?= e($user['full_name']) ?>)</a>
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="block font-label-md text-red-600">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= url('/auth/login') ?>" class="block font-label-md text-on-surface">Login</a>
            <a href="<?= url('/auth/register') ?>" class="block font-label-md text-primary font-bold">Register Account</a>
        <?php endif; ?>
    </div>
</header>

<?php if (has_flash('success') || has_flash('error') || has_flash('info')): ?>
    <div class="relative z-40 max-w-7xl mx-auto px-4 mt-4 space-y-2">
        <?php foreach (flash('success') as $m): ?>
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg text-sm shadow-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
        <?php foreach (flash('error') as $m): ?>
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm shadow-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
        <?php foreach (flash('info') as $m): ?>
            <div class="bg-sky-50 border border-sky-300 text-sky-800 px-4 py-3 rounded-lg text-sm shadow-sm"><?= e($m) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main class="flex-1">