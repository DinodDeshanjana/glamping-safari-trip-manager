<?php
/**
 * Shared layout header.
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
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
    $latestNotifications = NotificationService::latestForCurrentUser(6);
}
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}

$isAdmin = $role === 'System Administrator';
$isFrontOffice = $role === 'Front Office Officer';
$isSafariManager = $role === 'Safari Manager';
$isFinance = $role === 'Finance Officer';
$isStaff = in_array($role, ['Front Office Officer', 'Safari Manager', 'Finance Officer'], true);

$isPublicGuestPage = $isHome || $currentPath === '/' || $currentPath === '' || $currentPath === '/search' || str_starts_with($currentPath, '/booking/step');

$isAdminArea = $isAdmin && !$isPublicGuestPage;
$isFrontOfficeArea = ($isFrontOffice || $isAdmin) && (str_starts_with($currentPath, '/staff/front_office') || ($isFrontOffice && !$isPublicGuestPage));
$isSafariArea = ($isSafariManager || $isAdmin) && (str_starts_with($currentPath, '/staff/safari_manager') || ($isSafariManager && !$isPublicGuestPage));
$isFinanceArea = ($isFinance || $isAdmin) && (str_starts_with($currentPath, '/staff/finance') || ($isFinance && !$isPublicGuestPage));

$adminActive = static function (string $prefix) use ($currentPath): bool {
    return $currentPath === $prefix || str_starts_with($currentPath, $prefix . '/');
};
$staffActive = static function (string $prefix) use ($currentPath): bool {
    return $currentPath === $prefix || str_starts_with($currentPath, $prefix . '/');
};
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#F68A1E",
                        "primary-dark": "#E57B10",
                        "on-primary": "#ffffff",
                        "secondary": "#0F172A",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "system-ui", "sans-serif"],
                        "body": ["Inter", "system-ui", "sans-serif"],
                        "mono": ["JetBrains Mono", "ui-monospace", "monospace"]
                    }
                }
            }
        };
    </script>
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 72px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        input[type="date"]::-webkit-calendar-picker-indicator { cursor: pointer; opacity: 0.6; }
        body { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

        /* Page Transition & Loading Bar - Admin Smooth */
        #appProgressBar {
            transition: width 0.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.3s ease;
            background: linear-gradient(90deg, #F68A1E 0%, #FB923C 50%, #E57B10 100%);
            background-size: 200% 100%;
            animation: progressShimmer 1.2s linear infinite;
        }
        @keyframes progressShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        @keyframes appPageEnter {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0);
                filter: blur(4px);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
                filter: blur(0);
            }
        }
        .app-page-transition {
            animation: appPageEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
            will-change: opacity, transform, filter;
        }
        /* Admin & Staff panel: slightly longer page enter for premium feel */
        .admin-panel .app-page-transition,
        .staff-panel .app-page-transition {
            animation-duration: 0.65s;
        }

        /* Modern Scroll Reveal Animation Engine - smooth on scroll */
        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 22px, 0);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        [data-reveal="left"] {
            transform: translate3d(-22px, 0, 0);
        }
        [data-reveal="right"] {
            transform: translate3d(22px, 0, 0);
        }
        [data-reveal="zoom"] {
            transform: scale3d(0.96, 0.96, 1);
        }
        /* Staggered group children */
        [data-reveal-group] > [data-reveal] {
            transition-delay: var(--reveal-delay, 0ms);
        }
        [data-reveal].revealed {
            opacity: 1 !important;
            transform: translate3d(0, 0, 0) scale3d(1, 1, 1) !important;
        }
        /* Admin & Staff cards hover lift is soft */
        .admin-panel [data-reveal].revealed,
        .staff-panel [data-reveal].revealed {
            transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .app-page-transition { animation: none !important; }
            [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
            #appProgressBar { animation: none !important; }
        }

        /* Hero Image Smooth Zoom & Entrance */
        .hero-bg-img {
            transition: transform 1.8s cubic-bezier(0.16, 1, 0.3, 1), filter 1.2s ease-out;
            transform: scale(1.06);
        }
        .hero-bg-img.loaded {
            transform: scale(1);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] font-body min-h-screen flex flex-col<?= $isHome ? ' is-landing' : '' ?><?= $isAdminArea ? ' admin-panel' : '' ?><?= ($isFrontOfficeArea || $isSafariArea || $isFinanceArea) ? ' staff-panel' : '' ?>">

<!-- Top Page Loading Progress Bar -->
<div id="appProgressBar" class="fixed top-0 left-0 h-[3px] bg-linear-to-r from-[#F68A1E] via-[#FB923C] to-[#E57B10] z-[99999] pointer-events-none opacity-0 w-0 shadow-[0_0_10px_rgba(246,138,30,0.8)]"></div>

<?php
// Notification Bell Component Helper
$renderNotificationBell = function () use ($unreadCount, $latestNotifications) {
    ob_start(); ?>
    <div class="relative notif-container shrink-0">
        <button type="button" aria-label="Notifications"
                data-notif-toggle
                data-csrf="<?= e(csrf_token()) ?>"
                data-base="<?= e(url('/notifications')) ?>"
                class="relative flex items-center justify-center w-8 h-8 rounded-full text-slate-600 hover:text-[#0F172A] hover:bg-slate-100 transition-colors">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
            <?php if ($unreadCount > 0): ?>
                <span class="notif-badge absolute -top-0.5 -right-0.5 min-w-4 h-4 px-1 rounded-full bg-[#F68A1E] text-white text-[9px] font-extrabold flex items-center justify-center shadow-xs">
                    <?= min($unreadCount, 99) ?>
                </span>
            <?php endif; ?>
        </button>
        <div class="notif-panel hidden absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-[#E2E8F0] z-50 overflow-hidden text-[#0F172A]">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                <span class="font-bold text-xs uppercase tracking-wider text-[#0F172A]">Notifications</span>
                <?php if ($unreadCount > 0): ?>
                    <form method="post" action="<?= url('/notifications/read-all') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-[11px] text-[#C2410C] hover:underline font-bold">Mark all as read</button>
                    </form>
                <?php endif; ?>
            </div>
            <ul class="max-h-80 overflow-y-auto divide-y divide-slate-100 text-xs">
                <?php if ($latestNotifications === []): ?>
                    <li class="px-4 py-6 text-slate-400 text-center">No notifications yet.</li>
                <?php else: ?>
                    <?php foreach ($latestNotifications as $n): ?>
                        <li class="<?= (int) $n['is_read'] ? '' : 'bg-[#FFF7ED]/50' ?>" data-notif-item="<?= (int) $n['id'] ?>">
                            <a href="<?= e(notification_url($n)) ?>"
                               <?= (int) $n['is_read'] ? '' : 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' ?>
                               class="block px-4 py-3 hover:bg-[#FFF7ED] transition-colors">
                                <p class="<?= (int) $n['is_read'] ? 'text-slate-600' : 'text-[#0F172A] font-bold' ?>"><?= e($n['message']) ?></p>
                                <p class="text-[10px] text-slate-400 mt-0.5"><?= e(format_datetime($n['created_at'])) ?></p>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
            <div class="px-4 py-2 border-t border-slate-100 text-center bg-[#F8FAFC]">
                <a href="<?= url('/notifications') ?>" class="text-xs text-[#C2410C] hover:underline font-bold">View all notifications &rarr;</a>
            </div>
        </div>
    </div>
    <?php return ob_get_clean();
};

// User Avatar Menu Helper
$renderUserMenu = function ($roleLabel) use ($user) {
    ob_start(); ?>
    <div class="relative user-menu-container shrink-0">
        <button type="button" data-user-toggle class="flex items-center gap-1.5 p-0.5 rounded-full hover:bg-slate-100 transition-colors" title="<?= e($user['full_name'] ?? 'User') ?>">
            <div class="w-8 h-8 rounded-full bg-[#F68A1E] text-white font-extrabold text-xs flex items-center justify-center shadow-xs ring-2 ring-[#FED7AA]">
                <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 2)) ?>
            </div>
        </button>
        <div class="user-dropdown hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 text-xs">
            <div class="px-3.5 py-2 border-b border-slate-100">
                <div class="font-bold text-[#0F172A]"><?= e($user['full_name'] ?? 'User') ?></div>
                <div class="text-[10px] text-slate-400"><?= e($roleLabel) ?></div>
            </div>
            <a href="<?= url('/profile') ?>" class="flex items-center gap-2 px-3.5 py-2 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-medium"><span class="material-symbols-outlined text-[15px]">account_circle</span> My Profile</a>
            <hr class="border-slate-100 my-1">
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full text-left flex items-center gap-2 px-3.5 py-2 hover:bg-rose-50 text-rose-600 font-bold"><span class="material-symbols-outlined text-[15px]">logout</span> Logout</button>
            </form>
        </div>
    </div>
    <?php return ob_get_clean();
};
?>

<?php if ($isAdminArea): ?>
<!-- 1. Administrator Header -->
<?php
$isOpsActive = $adminActive('/admin/bookings') || $adminActive('/admin/payments');
$isInventoryActive = $adminActive('/admin/tents') || $adminActive('/admin/tent-types') || $adminActive('/admin/meal-plans') || $adminActive('/admin/safari-packages') || str_starts_with($currentPath, '/staff/front_office/safari-schedule');
$isSystemActive = $adminActive('/admin/seasonal-pricing') || $adminActive('/admin/promotions') || $adminActive('/admin/users') || $adminActive('/admin/settings');
?>
<header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] shadow-[0_4px_25px_rgba(246,138,30,0.04)] top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 py-3 max-w-[1680px] mx-auto gap-4">
        
        <!-- Left: Brand & Admin Badge -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-base sm:text-lg font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 transition-opacity flex items-center gap-2" href="<?= url('/admin') ?>">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E] shadow-[0_0_8px_rgba(246,138,30,0.6)]"></span>
                <span>Yala Green Trails</span>
            </a>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                Admin
            </span>
        </div>

        <!-- Center: Grouped Navigation -->
        <nav class="hidden md:flex items-center gap-1 lg:gap-1.5 overflow-visible">
            <a href="<?= url('/admin') ?>"
               class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all
                      <?= ($currentPath === '/admin' || $currentPath === '/admin/') ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/25' : 'text-[#64748B] hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">dashboard</span>
                Dashboard
            </a>

            <!-- Operations Dropdown -->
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

        <!-- Right: Search, Bell & User Profile -->
        <div class="flex items-center gap-2.5 shrink-0">
            <form action="<?= url('/staff/front_office/search') ?>" method="get" class="relative hidden sm:block w-36 lg:w-48">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text" name="q" placeholder="Search..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED]/60 focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] text-xs text-[#0F172A] placeholder-slate-400 transition-all outline-none">
            </form>

            <a href="<?= url('/') ?>" target="_blank" rel="noopener"
               class="hidden sm:inline-flex items-center gap-1 text-xs text-[#C2410C] hover:text-white hover:bg-[#F68A1E] font-bold px-3 py-1.5 rounded-full bg-[#FFF7ED] border border-[#FED7AA] transition-all" title="View live public site">
                <span>Live Site</span>
                <span class="material-symbols-outlined text-[12px]">open_in_new</span>
            </a>

            <?= $renderNotificationBell() ?>
            <?= $renderUserMenu('System Administrator') ?>
        </div>
    </div>
</header>

<?php elseif ($isFrontOfficeArea): ?>
<!-- 2. Front Office Staff Header -->
<header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] shadow-sm top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 py-3 max-w-[1680px] mx-auto gap-3">
        
        <!-- Brand & Role Badge -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-base sm:text-lg font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 flex items-center gap-2 whitespace-nowrap" href="<?= url('/staff/front_office') ?>">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                <span>Yala Green Trails</span>
            </a>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                Front Office
            </span>
        </div>

        <!-- Center Navigation -->
        <nav class="hidden lg:flex items-center gap-1 xl:gap-1.5">
            <a href="<?= url('/staff/front_office') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office') && $currentPath === '/staff/front_office' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">desk</span>
                <span>Dashboard</span>
            </a>
            <a href="<?= url('/staff/front_office/arrivals') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/arrivals') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">flight_land</span>
                <span>Arrivals</span>
            </a>
            <a href="<?= url('/staff/front_office/departures') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/departures') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">flight_takeoff</span>
                <span>Departures</span>
            </a>
            <a href="<?= url('/staff/front_office/in-house') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/in-house') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">bed</span>
                <span>In-House</span>
            </a>
            <a href="<?= url('/staff/front_office/tent-status') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/tent-status') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">cottage</span>
                <span>Tent PMS</span>
            </a>
            <a href="<?= url('/staff/front_office/safari-schedule') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/safari-schedule') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">pets</span>
                <span>Safaris</span>
            </a>
            <a href="<?= url('/staff/front_office/reports') ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/reports') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>">
                <span class="material-symbols-outlined text-[16px]">monitoring</span>
                <span>Reports</span>
            </a>
            <a href="<?= url('/staff/front_office/walkin') ?>" class="flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] hover:bg-[#F68A1E] hover:text-white transition-all whitespace-nowrap shrink-0">
                <span class="material-symbols-outlined text-[15px]">person_add</span>
                <span>+ Walk-in</span>
            </a>
        </nav>

        <!-- Right Actions -->
        <div class="flex items-center gap-2.5 shrink-0">
            <form action="<?= url('/staff/front_office/search') ?>" method="get" class="relative hidden sm:block w-32 md:w-40">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text" name="q" placeholder="Search..." class="w-full pl-8 pr-3 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#0F172A] outline-none">
            </form>
            
            <?= $renderNotificationBell() ?>
            <?= $renderUserMenu('Front Office Officer') ?>
        </div>
    </div>
</header>

<?php elseif ($isSafariArea): ?>
<!-- 3. Safari Operations Header -->
<header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] shadow-sm top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 py-3 max-w-[1680px] mx-auto gap-4">
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-base sm:text-lg font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 flex items-center gap-2 whitespace-nowrap" href="<?= url('/staff/safari_manager') ?>">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                <span>Yala Green Trails</span>
            </a>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                Safari Ops
            </span>
        </div>

        <nav class="hidden md:flex items-center gap-1.5">
            <a href="<?= url('/staff/safari_manager') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/safari_manager') && $currentPath === '/staff/safari_manager' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">explore</span> Dispatch Center</a>
            <a href="<?= url('/staff/safari_manager/guides') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/safari_manager/guides') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">person_search</span> Guides Team</a>
            <a href="<?= url('/staff/safari_manager/vehicles') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/safari_manager/vehicles') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">directions_car</span> 4x4 Fleet</a>
            <a href="<?= url('/staff/front_office/safari-schedule') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/front_office/safari-schedule') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">calendar_month</span> Daily Schedule</a>
        </nav>

        <div class="flex items-center gap-2.5 shrink-0">
            <?= $renderNotificationBell() ?>
            <?= $renderUserMenu('Safari Manager') ?>
        </div>
    </div>
</header>

<?php elseif ($isFinanceArea): ?>
<!-- 4. Finance Desk Header -->
<header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] shadow-sm top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 py-3 max-w-[1680px] mx-auto gap-4">
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-base sm:text-lg font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 flex items-center gap-2 whitespace-nowrap" href="<?= url('/staff/finance') ?>">
                <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                <span>Yala Green Trails</span>
            </a>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200 whitespace-nowrap">
                Finance Desk
            </span>
        </div>

        <nav class="hidden md:flex items-center gap-1.5">
            <a href="<?= url('/staff/finance') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/finance') && $currentPath === '/staff/finance' ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">account_balance_wallet</span> Finance Dashboard</a>
            <a href="<?= url('/staff/finance/pending') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/finance/pending') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">receipt_long</span> Verify Slips</a>
            <a href="<?= url('/staff/finance/payments') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/finance/payments') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">history</span> Payment History</a>
            <a href="<?= url('/staff/finance/reports') ?>" class="flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold whitespace-nowrap <?= $staffActive('/staff/finance/reports') ? 'bg-[#F68A1E] text-white shadow-xs' : 'text-slate-600 hover:text-[#C2410C] hover:bg-[#FFF7ED]' ?>"><span class="material-symbols-outlined text-[16px]">monitoring</span> Revenue Reports</a>
        </nav>

        <div class="flex items-center gap-2.5 shrink-0">
            <?= $renderNotificationBell() ?>
            <?= $renderUserMenu('Finance Officer') ?>
        </div>
    </div>
</header>

<?php else: ?>
<!-- 5. Customer & Public Visitor Header - Increased font size & correctly aligned -->
<header class="bg-white/95 backdrop-blur-2xl shadow-[0_2px_20px_rgba(0,0,0,0.03)] border-b border-slate-200/70 top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center w-full px-4 sm:px-6 md:px-8 max-w-[1600px] mx-auto gap-4 min-h-[72px] py-0">
        
        <!-- Left: Brand - vertically centered -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-[22px] md:text-[26px] font-extrabold text-[#0F172A] tracking-tight font-display hover:opacity-90 flex items-center gap-2.5 leading-none" href="<?= url('/') ?>">
                <span class="w-3 h-3 rounded-full bg-[#F68A1E] shrink-0"></span>
                <span>Yala Green Trails</span>
            </a>
        </div>

        <!-- Center: Navigation - flex-1 + justify-center for true center alignment -->
        <nav class="hidden md:flex flex-1 items-center justify-center gap-5 lg:gap-7 xl:gap-8 text-[14px] lg:text-[15px] font-bold text-slate-700 tracking-wide">
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2 <?= $currentPath === '/' ? 'text-[#F68A1E]' : '' ?>" href="<?= url('/') ?>">Home</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" href="<?= url('/#safari') ?>">Safari Tours</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" href="<?= url('/#glamping') ?>">Glamping Tents</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" href="<?= url('/#packages') ?>">Packages</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" href="<?= url('/#about') ?>">About Us</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" href="<?= url('/#contact') ?>">Contact</a>
            
            <?php if ($user): ?>
                <span class="h-5 w-px bg-slate-200 mx-1 shrink-0"></span>
                <a href="<?= url('/dashboard') ?>" class="px-4 py-2 rounded-full text-[13px] lg:text-[14px] font-bold transition-all leading-none whitespace-nowrap <?= $currentPath === '/dashboard' ? 'bg-[#F68A1E] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">My Bookings</a>
                <a href="<?= url('/profile') ?>" class="px-4 py-2 rounded-full text-[13px] lg:text-[14px] font-bold transition-all leading-none whitespace-nowrap <?= $currentPath === '/profile' ? 'bg-[#F68A1E] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-[#FFF7ED] hover:text-[#C2410C]' ?>">My Profile</a>
            <?php endif; ?>
        </nav>

        <!-- Right: Actions - vertically centered, justify-end -->
        <div class="flex items-center justify-end gap-3 lg:gap-4 shrink-0">
            <?php if ($user): ?>
                <?= $renderNotificationBell() ?>
                <form method="post" action="<?= url('/auth/logout') ?>" class="inline flex items-center">
                    <?= csrf_field() ?>
                    <button type="submit" class="text-[14px] font-bold text-rose-600 hover:text-rose-700 hover:underline leading-none py-2">Logout</button>
                </form>
            <?php else: ?>
                <a class="hidden sm:inline-flex items-center text-[14px] lg:text-[15px] font-bold text-slate-700 hover:text-[#C2410C] transition-colors leading-none py-2" href="<?= url('/auth/login') ?>">Login</a>
                <a class="hidden sm:inline-flex items-center text-[14px] lg:text-[15px] font-bold text-slate-700 hover:text-[#C2410C] transition-colors leading-none py-2" href="<?= url('/auth/register') ?>">Register</a>
            <?php endif; ?>

            <a class="bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-[13px] lg:text-[14px] px-5 lg:px-6 py-2.5 lg:py-3 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-all whitespace-nowrap leading-none inline-flex items-center justify-center" href="<?= url('/search') ?>">
                Book Your Adventure &rarr;
            </a>
        </div>
    </div>
</header>
<?php endif; ?>

<script>
(function () {
    // Universal Notification Dropdown Handler
    document.querySelectorAll('[data-notif-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var container = btn.closest('.notif-container');
            if (!container) return;
            var panel = container.querySelector('.notif-panel');
            if (panel) {
                document.querySelectorAll('.notif-panel').forEach(function(p) {
                    if (p !== panel) p.classList.add('hidden');
                });
                panel.classList.toggle('hidden');
            }
        });
    });

    // Universal User Dropdown Handler
    document.querySelectorAll('[data-user-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var container = btn.closest('.user-menu-container');
            if (!container) return;
            var dropdown = container.querySelector('.user-dropdown');
            if (dropdown) {
                document.querySelectorAll('.user-dropdown').forEach(function(d) {
                    if (d !== dropdown) d.classList.add('hidden');
                });
                dropdown.classList.toggle('hidden');
            }
        });
    });

    // Close on Outside Click
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.notif-panel').forEach(function (panel) {
            if (!panel.contains(e.target) && !e.target.closest('[data-notif-toggle]')) {
                panel.classList.add('hidden');
            }
        });
        document.querySelectorAll('.user-dropdown').forEach(function (dropdown) {
            if (!dropdown.contains(e.target) && !e.target.closest('[data-user-toggle]')) {
                dropdown.classList.add('hidden');
            }
        });
    });

    window.markNotificationRead = function (id) {
        var btn = document.querySelector('[data-notif-toggle]');
        if (!btn || !btn.dataset.csrf) return;
        var form = new FormData();
        form.append('csrf_token', btn.dataset.csrf);
        fetch(btn.dataset.base + '/' + id + '/read', {
            method: 'POST',
            body: form,
            credentials: 'same-origin'
        });
        document.querySelectorAll('.notif-badge').forEach(function(badge) {
            var n = parseInt(badge.textContent, 10);
            n = Math.max(0, n - 1);
            if (n === 0) { badge.remove(); } else { badge.textContent = n; }
        });
    };
})();
</script>

<main class="flex-1 app-page-transition">