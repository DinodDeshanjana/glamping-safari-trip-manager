<?php
/**
 * Shared layout header.
 * Expects: $pageTitle (optional), $isHome (optional)
 */
use App\Services\NotificationService;

$pageTitle = $pageTitle ?? 'Yala Green Trails';
$isHome = $isHome ?? false;
$user = auth_user();
$role = auth_role();
$unreadCount = 0;
$latestNotifications = [];
if ($user) {
    $unreadCount = NotificationService::unreadCountForCurrentUser();
    $latestNotifications = NotificationService::latestForCurrentUser(5);
}
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}
$isStaff = in_array($role, ['Front Office Officer', 'Safari Manager', 'Finance Officer'], true);
$isFrontOffice = $role === 'Front Office Officer';
$isSafariManager = $role === 'Safari Manager';
$isAdmin = $role === 'System Administrator';
$isPublicGuestPage = $isHome || $currentPath === '/' || $currentPath === '' || $currentPath === '/search' || str_starts_with($currentPath, '/booking/step');
$isAdminArea = $isAdmin && !$isPublicGuestPage;
$isSafariArea = ($isSafariManager || $isAdmin) && (str_starts_with($currentPath, '/staff/safari_manager') || str_starts_with($currentPath, '/staff/front_office/safari-schedule'));
$isFrontOfficeArea = ($isFrontOffice || $isAdmin) && str_starts_with($currentPath, '/staff/front_office');
$adminActive = static function (string $prefix) use ($currentPath): bool {
    return $currentPath === $prefix || str_starts_with($currentPath, $prefix . '/');
};
$staffActive = static function (string $prefix) use ($currentPath): bool {
    return $currentPath === $prefix || str_starts_with($currentPath, $prefix . '/');
};
$frontOfficeLinks = [
    ['Dashboard', '/staff/front_office', 'dashboard'],
    ['Arrivals', '/staff/front_office/arrivals', 'flight_takeoff'],
    ['Departures', '/staff/front_office/departures', 'flight_land'],
    ['In-House', '/staff/front_office/in-house', 'bed'],
    ['Tent Status', '/staff/front_office/tent-status', 'cottage'],
    ['Safari Schedule', '/staff/front_office/safari-schedule', 'pets'],
    ['Reports', '/staff/front_office/reports', 'monitoring'],
    ['Search', '/staff/front_office/search', 'search'],
    ['Walk-in', '/staff/front_office/walkin', 'person_add'],
];
$adminGroups = [
    'Overview' => [
        ['Dashboard', '/admin', 'dashboard', '/admin'],
    ],
    'Operations' => [
        ['All Bookings', '/admin/bookings', 'event_note', '/admin/bookings'],
        ['Payments', '/admin/payments', 'payments', '/admin/payments'],
    ],
    'Accommodation' => [
        ['Tent Types', '/admin/tent-types', 'tent', '/admin/tent-types'],
        ['Tents', '/admin/tents', 'cottage', '/admin/tents'],
    ],
    'Tours & Dining' => [
        ['Safari Packages', '/admin/safari-packages', 'pets', '/admin/safari-packages'],
        ['Meal Plans', '/admin/meal-plans', 'restaurant', '/admin/meal-plans'],
    ],
    'Pricing' => [
        ['Seasonal Pricing', '/admin/seasonal-pricing', 'event_available', '/admin/seasonal-pricing'],
        ['Promotions', '/admin/promotions', 'percent', '/admin/promotions'],
    ],
    'Access' => [
        ['Users & Roles', '/admin/users', 'group', '/admin/users'],
        ['System Settings', '/admin/settings', 'settings', '/admin/settings'],
    ],
];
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
                        "accent-gold": "#F6DE95",
                        "accent-gold-hover": "#EBD074",
                        "accent-gold-dark": "#D4B34B",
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

        /* ---- Date input styling ---- */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.2s;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }
        input[type="date"] {
            font-family: inherit;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal], .hero-bg-img { transition: none; opacity: 1; transform: none; }
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md selection:bg-terracotta-100 selection:text-terracotta-900 min-h-screen flex flex-col<?= $isHome ? ' is-landing' : '' ?>"><!-- Header component -->
<?php if ($isAdminArea): ?>
<?php
$isOpsActive = $adminActive('/admin/bookings') || $adminActive('/admin/payments');
$isInventoryActive = $adminActive('/admin/tents') || $adminActive('/admin/tent-types') || $adminActive('/admin/meal-plans') || $adminActive('/admin/safari-packages') || str_starts_with($currentPath, '/staff/front_office/safari-schedule');
$isSystemActive = $adminActive('/admin/seasonal-pricing') || $adminActive('/admin/promotions') || $adminActive('/admin/users') || $adminActive('/admin/settings');
?>

<!-- Streamlined Modern #F68A1E Admin Header -->
<header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] shadow-[0_4px_25px_rgba(246,138,30,0.04)] top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 py-3 max-w-[1680px] mx-auto gap-4">
        
        <!-- 1. Left: Brand & Admin Badge -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-base sm:text-lg font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 transition-opacity flex items-center gap-2" href="<?= url('/admin') ?>">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shadow-[0_0_8px_rgba(246,138,30,0.6)]"></span>
                <span>Yala Green Trails</span>
            </a>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                Admin
            </span>
        </div>

        <!-- 2. Center: Compact Grouped Navigation with #F68A1E Active Pill -->
        <nav class="hidden md:flex items-center gap-1 lg:gap-1.5 overflow-visible">
            
            <!-- Dashboard -->
            <a href="<?= url('/admin') ?>"
               class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all
                      <?= ($currentPath === '/admin' || $currentPath === '/admin/') ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-[#64748B] hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">dashboard</span>
                Dashboard
            </a>

            <!-- Operations Dropdown (Bookings, Payments) -->
            <div class="relative group">
                <button type="button"
                        class="flex items-center gap-1 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all
                               <?= $isOpsActive ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-[#64748B] hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    Operations
                    <span class="material-symbols-outlined text-[14px] opacity-70 group-hover:rotate-180 transition-transform">expand_more</span>
                </button>
                <div class="hidden group-hover:block group-focus-within:block absolute left-0 mt-1.5 w-48 bg-white border border-[#E2E8F0] rounded-2xl shadow-xl py-1.5 z-50 text-xs">
                    <a href="<?= url('/admin/bookings') ?>" class="flex items-center gap-2 px-3.5 py-2.5 <?= $adminActive('/admin/bookings') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">event_note</span> All Bookings
                    </a>
                    <a href="<?= url('/admin/payments') ?>" class="flex items-center gap-2 px-3.5 py-2.5 <?= $adminActive('/admin/payments') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">payments</span> Payments Overrides
                    </a>
                </div>
            </div>

            <!-- Inventory & Safaris Dropdown -->
            <div class="relative group">
                <button type="button"
                        class="flex items-center gap-1 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all
                               <?= $isInventoryActive ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-[#64748B] hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                    <span class="material-symbols-outlined text-[16px]">cottage</span>
                    Inventory &amp; Tours
                    <span class="material-symbols-outlined text-[14px] opacity-70 group-hover:rotate-180 transition-transform">expand_more</span>
                </button>
                <div class="hidden group-hover:block group-focus-within:block absolute left-0 mt-1.5 w-52 bg-white border border-[#E2E8F0] rounded-2xl shadow-xl py-1.5 z-50 text-xs">
                    <a href="<?= url('/admin/tents') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/tents') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">cottage</span> Tents Inventory
                    </a>
                    <a href="<?= url('/admin/tent-types') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/tent-types') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">tent</span> Tent Types
                    </a>
                    <a href="<?= url('/admin/safari-packages') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/safari-packages') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">pets</span> Safari Packages
                    </a>
                    <a href="<?= url('/admin/meal-plans') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/meal-plans') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">restaurant</span> Meal Plans
                    </a>
                </div>
            </div>

            <!-- Settings & Pricing Dropdown -->
            <div class="relative group">
                <button type="button"
                        class="flex items-center gap-1 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all
                               <?= $isSystemActive ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-[#64748B] hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                    <span class="material-symbols-outlined text-[16px]">tune</span>
                    Pricing &amp; Settings
                    <span class="material-symbols-outlined text-[14px] opacity-70 group-hover:rotate-180 transition-transform">expand_more</span>
                </button>
                <div class="hidden group-hover:block group-focus-within:block absolute right-0 mt-1.5 w-52 bg-white border border-[#E2E8F0] rounded-2xl shadow-xl py-1.5 z-50 text-xs">
                    <a href="<?= url('/admin/seasonal-pricing') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/seasonal-pricing') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">event_available</span> Seasonal Pricing
                    </a>
                    <a href="<?= url('/admin/promotions') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/promotions') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">percent</span> Promotions
                    </a>
                    <hr class="border-slate-100 my-1">
                    <a href="<?= url('/admin/users') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/users') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">group</span> Users &amp; Roles
                    </a>
                    <a href="<?= url('/admin/settings') ?>" class="flex items-center gap-2 px-3.5 py-2 <?= $adminActive('/admin/settings') ? 'text-[#C2410C] font-bold bg-[#FFF7ED]' : 'text-slate-700 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                        <span class="material-symbols-outlined text-[16px]">settings</span> System Settings
                    </a>
                </div>
            </div>

        </nav>

        <!-- 3. Right: Compact Search, Live Site, Bell & User Profile -->
        <div class="flex items-center gap-2.5 shrink-0">
            
            <!-- Compact Search -->
            <form action="<?= url('/staff/front_office/search') ?>" method="get" class="relative hidden sm:block w-36 lg:w-48">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text" name="q" placeholder="Search..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] text-xs text-[#0F172A] placeholder-slate-400 transition-all outline-none">
            </form>

            <!-- Live Site Link -->
            <a href="<?= url('/') ?>" target="_blank" rel="noopener"
               class="hidden sm:inline-flex items-center gap-1 text-xs text-[#C2410C] hover:text-white hover:bg-[#F68A1E] font-bold px-3 py-1.5 rounded-full bg-[#FFF7ED] border border-[#FED7AA] transition-all" title="View live public site">
                <span>Live Site</span>
                <span class="material-symbols-outlined text-[12px]">open_in_new</span>
            </a>

            <!-- Notification Bell -->
            <div class="relative" id="notifWrap">
                <button id="notification-bell" type="button" aria-label="Notifications"
                        data-csrf="<?= e(csrf_token()) ?>"
                        data-base="<?= e(url('/notifications')) ?>"
                        class="relative flex items-center justify-center w-8 h-8 rounded-full text-slate-600 hover:text-[#111827] hover:bg-[#F3F6FD] transition-colors">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    <?php if ($unreadCount > 0): ?>
                        <span id="notif-badge"
                              class="absolute top-1 right-1 min-w-3.5 h-3.5 px-1 rounded-full bg-[#F68A1E] text-white text-[9px] font-bold flex items-center justify-center"><?= min($unreadCount, 99) ?></span>
                    <?php endif; ?>
                </button>
                <div id="notif-panel" class="hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-[#E4EBF8] z-50 overflow-hidden text-[#111827]">
                    <div class="px-4 py-3 border-b border-[#E4EBF8] flex items-center justify-between bg-[#F8FAFC]">
                        <span class="font-bold text-sm text-[#111827]">Notifications</span>
                        <?php if ($unreadCount > 0): ?>
                            <form method="post" action="<?= url('/notifications/read-all') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-xs text-[#C2410C] hover:underline font-semibold">Mark all as read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <ul class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                        <?php if ($latestNotifications === []): ?>
                            <li class="px-4 py-6 text-sm text-slate-400 text-center">No notifications yet.</li>
                        <?php else: ?>
                            <?php foreach ($latestNotifications as $n): ?>
                                <li class="<?= (int) $n['is_read'] ? '' : 'bg-[#FFF7ED]/50' ?>">
                                    <a href="<?= e(notification_url($n)) ?>"
                                       <?= (int) $n['is_read'] ? '' : 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' ?>
                                       class="block px-4 py-3 hover:bg-[#FFF7ED] transition-colors">
                                        <p class="text-sm <?= (int) $n['is_read'] ? 'text-slate-600' : 'text-[#0F172A] font-bold' ?>"><?= e($n['message']) ?></p>
                                        <p class="text-xs text-slate-400 mt-0.5"><?= e(format_datetime($n['created_at'])) ?></p>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                    <div class="px-4 py-2.5 border-t border-[#E2E8F0] text-center bg-[#F8FAFC]">
                        <a href="<?= url('/notifications') ?>" class="text-xs text-[#C2410C] hover:underline font-bold">View all</a>
                    </div>
                </div>
            </div>

            <!-- User Profile Avatar & Dropdown -->
            <div class="relative" id="userMenuWrap">
                <button id="userMenuBtn" type="button" class="flex items-center gap-1.5 p-0.5 rounded-full hover:bg-slate-100 transition-colors text-left" title="<?= e($user['full_name'] ?? 'Administrator') ?>">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#F68A1E] text-white font-extrabold text-xs flex items-center justify-center shadow-sm ring-2 ring-[#FED7AA]">
                        <?= strtoupper(substr($user['full_name'] ?? 'A', 0, 2)) ?>
                    </div>
                    <span class="material-symbols-outlined text-slate-400 text-[16px]">expand_more</span>
                </button>
                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 text-xs">
                    <div class="px-3.5 py-2 border-b border-slate-100">
                        <div class="font-bold text-[#0F172A]"><?= e($user['full_name'] ?? 'Administrator') ?></div>
                        <div class="text-[10px] text-slate-400">Lodge Administrator</div>
                    </div>
                    <a href="<?= url('/profile') ?>" class="flex items-center gap-2 px-3.5 py-2 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-medium"><span class="material-symbols-outlined text-[15px]">account_circle</span> My Profile</a>
                    <a href="<?= url('/admin/settings') ?>" class="flex items-center gap-2 px-3.5 py-2 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-medium"><span class="material-symbols-outlined text-[15px]">settings</span> Settings</a>
                    <hr class="border-slate-100 my-1">
                    <form method="post" action="<?= url('/auth/logout') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full text-left flex items-center gap-2 px-3.5 py-2 hover:bg-rose-50 text-rose-600 font-bold"><span class="material-symbols-outlined text-[15px]">logout</span> Logout</button>
                    </form>
                </div>
            </div>

            <!-- Mobile Menu Toggle -->
            <button id="navToggle" class="md:hidden text-slate-700 hover:text-slate-950 p-1 focus:outline-none" aria-label="Toggle menu">
                <span class="material-symbols-outlined text-[22px]">menu</span>
            </button>
        </div>
    </div>

    <!-- Admin Mobile Menu Drawer -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-[#E4EBF8] px-5 py-3 space-y-2.5 shadow-xl">
        <form action="<?= url('/staff/front_office/search') ?>" method="get" class="relative w-full mb-2">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
            <input type="text" name="q" placeholder="Search bookings, guests..."
                   class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs text-[#111827] placeholder-slate-400">
        </form>

        <?php foreach ($adminGroups as $groupName => $links): ?>
            <div class="text-[10px] font-bold uppercase tracking-wider text-[#2D5DF6] pt-1"><?= $groupName ?></div>
            <div class="grid grid-cols-2 gap-1.5">
                <?php foreach ($links as $link): ?>
                    <a href="<?= url($link[1]) ?>"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors
                              <?= $adminActive($link[3]) ? 'bg-[#2D5DF6] text-white font-bold' : 'text-slate-700 hover:bg-[#F3F6FD]' ?>">
                        <span class="material-symbols-outlined text-[15px]"><?= $link[2] ?></span>
                        <?= $link[0] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <hr class="border-slate-100 my-1">
        <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="block px-3 py-1.5 text-xs text-[#2563EB] hover:underline font-bold">View Live Site &nearr;</a>
        <form method="post" action="<?= url('/auth/logout') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="block w-full text-left px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 font-bold rounded-xl">Logout (<?= e($user['full_name'] ?? 'Admin') ?>)</button>
        </form>
    </div>
</header>
<?php else: ?>
<!-- Consumer Header component -->
<header class="bg-white/95 backdrop-blur-2xl shadow-[0_2px_20px_rgba(0,0,0,0.03)] border-b border-stone-200/60 top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex justify-between items-center w-full px-4 sm:px-6 md:px-8 py-3.5 max-w-[1600px] mx-auto">
        <!-- Brand -->
        <div class="flex items-center gap-2">
            <a class="text-xl md:text-2xl font-extrabold text-stone-900 tracking-tight font-display hover:opacity-90 transition-opacity" href="<?= url('/') ?>">
                Yala Green Trails
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="hidden md:flex items-center gap-7 lg:gap-8">
            <a class="text-sm text-stone-900 font-bold relative after:content-[''] after:absolute after:-bottom-1.5 after:left-1/2 after:-translate-x-1/2 after:w-1 after:h-1 after:bg-[#F6DE95] after:rounded-full hover:text-stone-950 transition-colors" href="<?= url('/') ?>">Home</a>
            <a class="text-sm text-stone-600 hover:text-stone-950 font-medium transition-colors" href="<?= url('/#safari') ?>">Safari</a>
            <a class="text-sm text-stone-600 hover:text-stone-950 font-medium transition-colors" href="<?= url('/#glamping') ?>">Glamping</a>
            <a class="text-sm text-stone-600 hover:text-stone-950 font-medium transition-colors" href="<?= url('/#packages') ?>">Packages</a>
            <a class="text-sm text-stone-600 hover:text-stone-950 font-medium transition-colors" href="<?= url('/#about') ?>">About Us</a>
            <a class="text-sm text-stone-600 hover:text-stone-950 font-medium transition-colors" href="<?= url('/#contact') ?>">Contact</a>
        </nav>

        <!-- Right Action Items -->
        <div class="flex items-center gap-4">
            <a href="<?= url('/search') ?>" class="hidden md:flex items-center justify-center w-9 h-9 rounded-full text-stone-700 hover:text-stone-950 hover:bg-stone-100 transition-colors" title="Search Tents & Safaris">
                <span class="material-symbols-outlined text-[20px]">search</span>
            </a>
            <?php if ($user): ?>
                <a class="hidden md:block text-sm text-stone-700 hover:text-stone-950 font-medium transition-colors" href="<?= url('/dashboard') ?>">My Bookings</a>
                <a class="hidden md:block text-sm text-stone-700 hover:text-stone-950 font-medium transition-colors" href="<?= url('/profile') ?>">My Profile</a>
                <div class="relative" id="notifWrap">
                    <button id="notification-bell" type="button" aria-label="Notifications"
                            data-csrf="<?= e(csrf_token()) ?>"
                            data-base="<?= e(url('/notifications')) ?>"
                            class="relative flex items-center justify-center w-9 h-9 rounded-full text-stone-700 hover:text-stone-950 hover:bg-stone-100 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <?php if ($unreadCount > 0): ?>
                            <span id="notif-badge"
                                  class="absolute -top-0.5 -right-0.5 min-w-4 h-4 px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center"><?= min($unreadCount, 99) ?></span>
                        <?php endif; ?>
                    </button>
                    <div id="notif-panel" class="hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-lg border border-stone-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-stone-200 flex items-center justify-between">
                            <span class="font-bold text-sm text-stone-800">Notifications</span>
                            <?php if ($unreadCount > 0): ?>
                                <form method="post" action="<?= url('/notifications/read-all') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-xs text-safari-600 hover:underline font-semibold">Mark all as read</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <ul class="max-h-80 overflow-y-auto divide-y divide-stone-100">
                            <?php if ($latestNotifications === []): ?>
                                <li class="px-4 py-6 text-sm text-stone-500 text-center">No notifications yet.</li>
                            <?php else: ?>
                                <?php foreach ($latestNotifications as $n): ?>
                                    <li class="<?= (int) $n['is_read'] ? '' : 'bg-safari-50' ?>">
                                        <a href="<?= e(notification_url($n)) ?>"
                                           <?= (int) $n['is_read'] ? '' : 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' ?>
                                           class="block px-4 py-3 hover:bg-stone-50">
                                            <p class="text-sm <?= (int) $n['is_read'] ? 'text-stone-600' : 'text-stone-900 font-semibold' ?>"><?= e($n['message']) ?></p>
                                            <p class="text-xs text-stone-400 mt-0.5"><?= e(format_datetime($n['created_at'])) ?></p>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                        <div class="px-4 py-2.5 border-t border-stone-200 text-center">
                            <a href="<?= url('/notifications') ?>" class="text-sm text-safari-600 hover:underline font-semibold">View all</a>
                        </div>
                    </div>
                </div>
                <?php if ($isAdmin): ?>
                    <a class="hidden md:block text-sm text-stone-900 font-bold hover:underline transition-colors" href="<?= url('/admin') ?>">Admin Panel</a>
                <?php elseif ($isStaff): ?>
                    <a class="hidden md:block text-sm text-stone-900 font-bold hover:underline transition-colors" href="<?= url('/staff/front_office') ?>">Staff Portal</a>
                <?php endif; ?>
                <form method="post" action="<?= url('/auth/logout') ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="hidden md:block text-sm text-red-600 hover:text-red-700 font-medium transition-colors">Logout</button>
                </form>
            <?php else: ?>
                <a class="hidden md:block text-sm text-stone-700 hover:text-stone-950 font-medium transition-colors" href="<?= url('/auth/login') ?>">Login</a>
            <?php endif; ?>
            <a class="bg-[#F6DE95] hover:bg-[#EBD074] text-stone-900 font-bold text-xs sm:text-sm px-5 sm:px-6 py-2.5 rounded-full shadow-sm hover:shadow-md hover:scale-105 active:scale-95 transition-all duration-300 whitespace-nowrap" href="<?= url('/search') ?>">Book Your Adventure</a>
            <button id="navToggle" class="md:hidden text-stone-900 p-2 focus:outline-none" aria-label="Toggle menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-stone-200/70 px-6 py-4 space-y-3 shadow-xl">
        <a href="<?= url('/') ?>" class="block text-stone-900 font-bold">Home</a>
        <a href="<?= url('/#safari') ?>" class="block text-stone-700 hover:text-stone-950">Safari</a>
        <a href="<?= url('/#glamping') ?>" class="block text-stone-700 hover:text-stone-950">Glamping</a>
        <a href="<?= url('/#packages') ?>" class="block text-stone-700 hover:text-stone-950">Packages</a>
        <a href="<?= url('/#about') ?>" class="block text-stone-700 hover:text-stone-950">About Us</a>
        <a href="<?= url('/#contact') ?>" class="block text-stone-700 hover:text-stone-950">Contact</a>
        <hr class="border-stone-200">
        <?php if ($user): ?>
            <a href="<?= url('/dashboard') ?>" class="block text-stone-800">My Bookings (<?= e($user['full_name']) ?>)</a>
            <a href="<?= url('/profile') ?>" class="block text-stone-800">My Profile</a>
            <?php if ($isAdmin): ?>
                <a href="<?= url('/admin') ?>" class="block text-stone-800 font-semibold">Admin Panel</a>
            <?php endif; ?>
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="block text-red-600 font-semibold">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= url('/auth/login') ?>" class="block text-stone-700 hover:text-stone-950">Login</a>
            <a href="<?= url('/auth/register') ?>" class="block text-stone-900 font-bold">Register Account</a>
        <?php endif; ?>
    </div>
</header>
<?php endif; ?>

<script>
(function () {
    var bell = document.getElementById('notification-bell');
    var panel = document.getElementById('notif-panel');
    if (bell && panel) {
        bell.addEventListener('click', function (e) {
            e.stopPropagation();
            panel.classList.toggle('hidden');
        });
        document.addEventListener('click', function (e) {
            if (!panel.contains(e.target) && e.target !== bell) {
                panel.classList.add('hidden');
            }
        });
    }

    var userBtn = document.getElementById('userMenuBtn');
    var userDropdown = document.getElementById('userDropdown');
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', function (e) {
            if (!userDropdown.contains(e.target) && !userBtn.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });
    }

    var navToggle = document.getElementById('navToggle');
    var mobileMenu = document.getElementById('mobileMenu');
    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }
})();


window.markNotificationRead = function (id) {
    var bell = document.getElementById('notification-bell');
    if (!bell || !bell.dataset.csrf) { return; }
    var form = new FormData();
    form.append('csrf_token', bell.dataset.csrf);
    fetch(bell.dataset.base + '/' + id + '/read', {
        method: 'POST',
        body: form,
        credentials: 'same-origin'
    });
    var badge = document.getElementById('notif-badge');
    if (badge) {
        var n = parseInt(badge.textContent, 10);
        n = Math.max(0, n - 1);
        if (n === 0) { badge.remove(); } else { badge.textContent = n; }
    }
    var item = document.querySelector('[data-notif-item="' + id + '"]');
    if (item) {
        item.classList.remove('bg-safari-50');
        var formEl = item.querySelector('[data-notif-form]');
        if (formEl) { formEl.remove(); }
        var label = item.querySelector('[data-notif-unread-label]');
        if (label) { label.remove(); }
        var msg = item.querySelector('[data-notif-msg]');
        if (msg) {
            msg.classList.remove('text-stone-900', 'font-semibold');
            msg.classList.add('text-stone-600');
        }
    }
};
</script>

<?php if ($isFrontOfficeArea && !$isAdminArea): ?>
    <nav class="bg-stone-800 border-b border-stone-700 shadow-lg relative z-40">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 py-2.5">
            <div class="flex items-center gap-1 overflow-x-auto no-scrollbar pb-1">
                <span class="hidden md:flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-accent-gold shrink-0 mr-4">
                    <span class="material-symbols-outlined text-[17px]">front_desk</span> Front Office
                </span>
                <?php foreach ($frontOfficeLinks as $link): ?>
                    <a href="<?= url($link[1]) ?>"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors shrink-0
                              <?= $staffActive($link[1]) ? 'bg-accent-gold text-stone-900' : 'text-stone-300 hover:text-white hover:bg-stone-700' ?>">
                        <span class="material-symbols-outlined text-[15px]"><?= $link[2] ?></span>
                        <?= $link[0] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </nav>
<?php endif; ?>

<?php if ($isSafariArea && !$isAdminArea && !str_starts_with($currentPath, '/staff/front_office')): ?>
    <nav class="bg-stone-800 border-b border-stone-700 shadow-lg relative z-40">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 md:px-8 py-2.5">
            <div class="flex items-center gap-1 overflow-x-auto no-scrollbar pb-1">
                <span class="hidden md:flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-accent-gold shrink-0 mr-4">
                    <span class="material-symbols-outlined text-[17px]">pets</span> Safari Manager
                </span>
                <a href="<?= url('/staff/safari_manager') ?>"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors shrink-0
                          <?= $staffActive('/staff/safari_manager') ? 'bg-accent-gold text-stone-900' : 'text-stone-300 hover:text-white hover:bg-stone-700' ?>">
                    <span class="material-symbols-outlined text-[15px]">dashboard</span>
                    Dashboard
                </a>
                <a href="<?= url('/staff/front_office/safari-schedule') ?>"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors shrink-0
                          <?= $staffActive('/staff/front_office/safari-schedule') ? 'bg-accent-gold text-stone-900' : 'text-stone-300 hover:text-white hover:bg-stone-700' ?>">
                    <span class="material-symbols-outlined text-[15px]">event_note</span>
                    Safari Schedule
                </a>
                <a href="<?= url('/staff/safari_manager/guides') ?>"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors shrink-0
                          <?= $staffActive('/staff/safari_manager/guides') ? 'bg-accent-gold text-stone-900' : 'text-stone-300 hover:text-white hover:bg-stone-700' ?>">
                    <span class="material-symbols-outlined text-[15px]">person_search</span>
                    Guides
                </a>
                <a href="<?= url('/staff/safari_manager/vehicles') ?>"
                   class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors shrink-0
                          <?= $staffActive('/staff/safari_manager/vehicles') ? 'bg-accent-gold text-stone-900' : 'text-stone-300 hover:text-white hover:bg-stone-700' ?>">
                    <span class="material-symbols-outlined text-[15px]">directions_car</span>
                    Vehicles
                </a>
            </div>
        </div>
    </nav>
<?php endif; ?>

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