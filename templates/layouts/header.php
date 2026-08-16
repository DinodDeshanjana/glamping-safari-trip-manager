<?php
/**
 * Shared layout header.
 * Expects: $pageTitle (optional), $isHome (optional)
 */
$pageTitle = $pageTitle ?? 'Yala Safari Camp';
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
    <meta name="description" content="Yala Safari Camp - Luxury Glamping & Wildlife Safari Trip Management in Yala National Park, Sri Lanka.">
    <title><?= e($pageTitle) ?> | Yala Safari Camp</title>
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
                        "primary": "#181514",
                        "primary-dark": "#100e0d",
                        "primary-container": "#24201e",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#f0e8e4",
                        "secondary": "#c86d44",
                        "secondary-hover": "#ad552e",
                        "secondary-container": "#fbebe3",
                        "on-secondary-container": "#63270f",
                        "secondary-fixed": "#e8956e",
                        "secondary-fixed-dim": "#d98157",
                        "terracotta": {
                            50: '#fdf6f2',
                            100: '#faeae2',
                            200: '#f5d6c7',
                            300: '#ebb9a1',
                            400: '#de9475',
                            500: '#c86d44',
                            600: '#b85832',
                            700: '#994426',
                            800: '#7d3822',
                            900: '#66301f'
                        },
                        "safari": {
                            50: '#fdf6f2',
                            100: '#faeae2',
                            200: '#f5d6c7',
                            300: '#ebb9a1',
                            400: '#de9475',
                            500: '#c86d44',
                            600: '#b85832',
                            700: '#994426',
                            800: '#7d3822',
                            900: '#66301f'
                        },
                        "surface": "#faf7f2",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f5f0e6",
                        "surface-container": "#ede5d8",
                        "surface-container-high": "#e4dbc9",
                        "surface-container-highest": "#ded3be",
                        "surface-dim": "#d6caa9",
                        "surface-bright": "#faf7f2",
                        "on-surface": "#1c1917",
                        "on-surface-variant": "#57524e",
                        "outline": "#8a837c",
                        "outline-variant": "#e2d9cb",
                        "inverse-surface": "#292524",
                        "inverse-on-surface": "#f5f5f4",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a"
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
                        "display-lg-mobile": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg": ["30px", { "lineHeight": "38px", "fontWeight": "600" }],
                        "body-lg": ["17px", { "lineHeight": "27px", "fontWeight": "400" }],
                        "body-md": ["15px", { "lineHeight": "23px", "fontWeight": "400" }],
                        "headline-md": ["22px", { "lineHeight": "30px", "fontWeight": "600" }],
                        "label-md": ["13px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "button": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
                        "display-lg": ["64px", { "lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "700" }]
                    }
                }
            }
        };
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .text-glow {
            text-shadow: 0 2px 10px rgba(0,0,0,0.6);
        }
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }
        .fade-in-up.visible, .fade-in-up.revealed, [data-reveal].revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* ---- Micro animations & transitions ---- */
        [data-reveal] {
            opacity: 0;
            transform: translateY(28px);
            filter: blur(4px);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                        filter 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform, filter;
        }
        [data-reveal="left"] { transform: translateX(-36px); }
        [data-reveal="right"] { transform: translateX(36px); }
        [data-reveal="zoom"] { transform: scale(0.95); }
        [data-reveal="fade"] { transform: none; }
        [data-reveal].revealed {
            opacity: 1;
            transform: none;
            filter: blur(0);
        }

        /* ---- Hero background fade + settle ---- */
        .hero-bg-img {
            opacity: 0;
            transform: scale(1.05);
            transition: opacity 1s ease-out, transform 3.5s cubic-bezier(0.16, 1, 0.3, 1);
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
<body class="bg-surface text-on-surface font-body-md selection:bg-terracotta-100 selection:text-terracotta-900 min-h-screen flex flex-col<?= $isHome ? ' is-landing' : '' ?>">

<!-- Header component -->
<header class="bg-white/95 backdrop-blur-2xl shadow-[0_2px_20px_rgba(0,0,0,0.04)] border-b border-stone-200/60 docked full-width top-0 z-50 sticky transition-all duration-300 rounded-b-3xl" id="main-nav">
    <div class="flex justify-between items-center w-full px-container-padding-mobile md:px-container-padding py-3 max-w-7xl mx-auto">
        <div class="flex items-center gap-2 scale-95 active:scale-90 transition-transform hover:opacity-90 duration-300">
            <a class="text-headline-md font-headline-md font-bold text-stone-900 tracking-tight flex items-center gap-1.5" href="<?= url('/') ?>">
                <span class="font-bold">Yala</span>
                <span class="text-terracotta-500 font-semibold">Safari Camp</span>
            </a>
        </div>
        <nav class="hidden md:flex items-center gap-8">
            <a class="font-label-md text-label-md text-stone-900 font-semibold relative after:content-[''] after:absolute after:-bottom-2 after:left-1/2 after:-translate-x-1/2 after:w-1.5 after:h-1.5 after:bg-terracotta-500 after:rounded-full hover:text-terracotta-600 transition-colors duration-300" href="<?= url('/') ?>">Home</a>
            <a class="font-label-md text-label-md text-stone-600 hover:text-terracotta-600 font-medium transition-colors duration-300" href="<?= url('/#safari') ?>">Safari</a>
            <a class="font-label-md text-label-md text-stone-600 hover:text-terracotta-600 font-medium transition-colors duration-300" href="<?= url('/#glamping') ?>">Glamping</a>
            <a class="font-label-md text-label-md text-stone-600 hover:text-terracotta-600 font-medium transition-colors duration-300" href="<?= url('/#packages') ?>">Packages</a>
            <a class="font-label-md text-label-md text-stone-600 hover:text-terracotta-600 font-medium transition-colors duration-300" href="<?= url('/#about') ?>">About Us</a>
            <a class="font-label-md text-label-md text-stone-600 hover:text-terracotta-600 font-medium transition-colors duration-300" href="<?= url('/#contact') ?>">Contact</a>
        </nav>
        <div class="flex items-center gap-4">
            <a href="<?= url('/search') ?>" class="hidden md:flex items-center justify-center w-10 h-10 rounded-full text-stone-600 hover:text-terracotta-600 hover:bg-stone-100 transition-colors" title="Search Tents & Safaris">
                <span class="material-symbols-outlined text-[22px]">search</span>
            </a>
            <?php if ($user): ?>
                <a class="hidden md:block font-label-md text-label-md text-stone-700 hover:text-terracotta-600 font-medium transition-colors" href="<?= url('/dashboard') ?>">My Bookings</a>
                <?php if ($isStaff): ?>
                    <a class="hidden md:block font-label-md text-label-md text-terracotta-600 font-bold hover:text-terracotta-700 transition-colors" href="<?= url('/staff/front_office') ?>">Staff Portal</a>
                <?php endif; ?>
                <form method="post" action="<?= url('/auth/logout') ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="hidden md:block font-label-md text-label-md text-red-600 hover:text-red-700 font-medium transition-colors">Logout</button>
                </form>
            <?php else: ?>
                <a class="hidden md:block font-label-md text-label-md text-stone-700 hover:text-terracotta-600 font-medium transition-colors" href="<?= url('/auth/login') ?>">Login</a>
            <?php endif; ?>
            <a class="bg-terracotta-500 hover:bg-terracotta-600 text-white font-button text-button px-6 py-2.5 rounded-full font-semibold shadow-md shadow-terracotta-500/25 hover:shadow-lg hover:shadow-terracotta-500/35 transition-all duration-300 hover:-translate-y-0.5 active:translate-y-0" href="<?= url('/search') ?>">Book Your Adventure</a>
            <button id="navToggle" class="md:hidden text-stone-900 p-2 focus:outline-none" aria-label="Toggle menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
    <div id="mobileMenu" class="hidden md:hidden bg-surface border-t border-stone-200/70 px-6 py-4 space-y-3 shadow-xl rounded-b-2xl">
        <a href="<?= url('/') ?>" class="block font-label-md text-stone-900 font-bold">Home</a>
        <a href="<?= url('/#safari') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">Safari</a>
        <a href="<?= url('/#glamping') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">Glamping</a>
        <a href="<?= url('/#packages') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">Packages</a>
        <a href="<?= url('/#about') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">About Us</a>
        <a href="<?= url('/#contact') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">Contact</a>
        <hr class="border-stone-200">
        <?php if ($user): ?>
            <a href="<?= url('/dashboard') ?>" class="block font-label-md text-stone-800">My Bookings (<?= e($user['full_name']) ?>)</a>
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="block font-label-md text-red-600 font-semibold">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= url('/auth/login') ?>" class="block font-label-md text-stone-700 hover:text-terracotta-600">Login</a>
            <a href="<?= url('/auth/register') ?>" class="block font-label-md text-terracotta-600 font-bold">Register Account</a>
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