<?php
/**
 * Shared layout header.
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
use App\Services\NotificationService;

$pageTitle = $pageTitle ?? 'Yala Glamping';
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
$isCoordinator = $role === 'Operations Coordinator';
$isFinance = $role === 'Finance Officer';
$isStaff = in_array($role, ['Front Office Officer', 'Operations Coordinator', 'Finance Officer'], true);

$isPublicGuestPage = $isHome || $currentPath === '/' || $currentPath === '' || $currentPath === '/search' || str_starts_with($currentPath, '/booking/step');

$isFrontOfficeArea = ($isFrontOffice && !$isPublicGuestPage) || ($isAdmin && str_starts_with($currentPath, '/staff/front_office'));
$isCoordinatorArea = ($isCoordinator && !$isPublicGuestPage) || ($isAdmin && str_starts_with($currentPath, '/staff/operations_coordinator'));
$isSafariArea = $isCoordinatorArea;
$isFinanceArea = ($isFinance && !$isPublicGuestPage) || ($isAdmin && str_starts_with($currentPath, '/staff/finance'));
$isAdminArea = ($isAdmin && !$isPublicGuestPage && !str_starts_with($currentPath, '/staff/'));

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
    <meta name="description" content="Yala Glamping - Luxury Glamping & Wildlife Safari Trip Management in Yala National Park, Sri Lanka.">
    <title><?= e($pageTitle) ?> | Yala Glamping</title>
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
    <!-- Flatpickr Custom Luxury Datepicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 72px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23F68A1E' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
        }
        select::-ms-expand { display: none; }
        option {
            background-color: #ffffff;
            color: #0F172A;
            padding: 8px 12px;
            font-weight: 600;
        }

        /* ==========================================================================
           Yala Green Trails - Custom Luxury Flatpickr Datepicker Theme (Compact & Sleek)
           ========================================================================== */
        .flatpickr-calendar {
            background: #ffffff !important;
            border: 1px solid rgba(226, 232, 240, 0.95) !important;
            border-radius: 18px !important;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.16), 0 4px 12px rgba(0, 0, 0, 0.04) !important;
            padding: 10px 10px 8px 10px !important;
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif !important;
            width: 256px !important;
            z-index: 99999 !important;
        }
        .flatpickr-calendar.arrowTop:before,
        .flatpickr-calendar.arrowTop:after,
        .flatpickr-calendar.arrowBottom:before,
        .flatpickr-calendar.arrowBottom:after {
            display: none !important;
        }
        .flatpickr-months {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 30px !important;
            margin-bottom: 6px !important;
            padding: 0 !important;
        }
        .flatpickr-months .flatpickr-month {
            position: relative !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex: 1 1 auto !important;
            height: 30px !important;
            color: #0F172A !important;
        }
        .flatpickr-current-month {
            position: static !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            width: auto !important;
            padding: 0 !important;
            height: auto !important;
            line-height: normal !important;
            font-size: 13.5px !important;
            font-weight: 800 !important;
        }
        .flatpickr-current-month .cur-month {
            font-weight: 800 !important;
            color: #0F172A !important;
            font-size: 13.5px !important;
            margin-right: 4px !important;
        }
        /* Standard dropdown month selector - enables month/year quick jump */
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-color: #ffffff !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #0F172A !important;
            padding: 3px 22px 3px 8px !important;
            margin: 0 !important;
            outline: none !important;
            cursor: pointer !important;
            line-height: normal !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%23F68A1E' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 6px center !important;
            transition: all 0.15s ease !important;
            width: auto !important;
            text-align: left !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
            height: 28px !important;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months:hover,
        .flatpickr-current-month .flatpickr-monthDropdown-months:focus {
            border-color: #F68A1E !important;
            background-color: #FFF7ED !important;
            color: #C2410C !important;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months option {
            background-color: #ffffff !important;
            color: #334155 !important;
            font-weight: 600 !important;
            font-size: 13px !important;
        }
        .flatpickr-current-month .numInputWrapper {
            width: 56px !important;
            height: 28px !important;
            display: inline-flex !important;
            align-items: center !important;
            position: relative !important;
            background: #ffffff !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 8px !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
            transition: all 0.15s ease !important;
            box-sizing: border-box !important;
        }
        .flatpickr-current-month .numInputWrapper:hover,
        .flatpickr-current-month .numInputWrapper:focus-within {
            border-color: #F68A1E !important;
            background: #FFF7ED !important;
        }
        .flatpickr-current-month input.cur-year {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #0F172A !important;
            padding: 0 16px 0 6px !important;
            margin: 0 !important;
            outline: none !important;
            width: 100% !important;
            height: 100% !important;
            text-align: left !important;
            cursor: text !important;
            -moz-appearance: textfield !important;
            box-sizing: border-box !important;
        }
        .flatpickr-current-month .numInputWrapper:hover input.cur-year,
        .flatpickr-current-month .numInputWrapper:focus-within input.cur-year {
            color: #C2410C !important;
        }
        .flatpickr-current-month input.cur-year::-webkit-outer-spin-button,
        .flatpickr-current-month input.cur-year::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowUp,
        .flatpickr-current-month .numInputWrapper span.arrowDown {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: absolute !important;
            right: 0px !important;
            width: 14px !important;
            height: 50% !important;
            padding: 0 !important;
            cursor: pointer !important;
            border: none !important;
            opacity: 0.6 !important;
            z-index: 2 !important;
            background: transparent !important;
            transition: opacity 0.15s ease !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowUp {
            top: 0 !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowDown {
            bottom: 0 !important;
        }
        .flatpickr-current-month .numInputWrapper:hover span.arrowUp,
        .flatpickr-current-month .numInputWrapper:hover span.arrowDown {
            opacity: 1 !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowUp:after {
            border-left: 3px solid transparent !important;
            border-right: 3px solid transparent !important;
            border-bottom: 4px solid #F68A1E !important;
            content: "" !important;
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }
        .flatpickr-current-month .numInputWrapper span.arrowDown:after {
            border-left: 3px solid transparent !important;
            border-right: 3px solid transparent !important;
            border-top: 4px solid #F68A1E !important;
            content: "" !important;
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
        }
        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            position: static !important;
            width: 26px !important;
            height: 26px !important;
            min-width: 26px !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            background: #F8FAFC !important;
            border: 1px solid #E2E8F0 !important;
            color: #475569 !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            z-index: 10 !important;
        }
        .flatpickr-months .flatpickr-prev-month:hover,
        .flatpickr-months .flatpickr-next-month:hover {
            color: #F68A1E !important;
            background: #FFF7ED !important;
            border-color: #FED7AA !important;
        }
        .flatpickr-months .flatpickr-prev-month svg,
        .flatpickr-months .flatpickr-next-month svg {
            width: 10px !important;
            height: 10px !important;
            fill: currentColor !important;
            display: block !important;
        }
        .flatpickr-weekdays {
            margin-bottom: 2px !important;
            height: 20px !important;
        }
        span.flatpickr-weekday {
            color: #94A3B8 !important;
            font-size: 9.5px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
        }
        .flatpickr-days {
            width: 234px !important;
        }
        .dayContainer {
            width: 234px !important;
            min-width: 234px !important;
            max-width: 234px !important;
        }
        .flatpickr-day {
            border-radius: 9px !important;
            font-weight: 600 !important;
            color: #334155 !important;
            height: 31px !important;
            line-height: 31px !important;
            max-width: 31px !important;
            margin: 1px !important;
            transition: all 0.15s ease !important;
            border: none !important;
            font-size: 12px !important;
        }
        .flatpickr-day:hover {
            background: #FFF7ED !important;
            color: #C2410C !important;
        }
        .flatpickr-day.today {
            border: 1.5px solid #F68A1E !important;
            color: #F68A1E !important;
            background: transparent !important;
            font-weight: 800 !important;
        }
        .flatpickr-day.today:hover {
            background: #FFF7ED !important;
            color: #C2410C !important;
        }
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #F68A1E !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            box-shadow: 0 3px 10px rgba(246, 138, 30, 0.35) !important;
            border-color: #F68A1E !important;
            border-radius: 9px !important;
        }
        .flatpickr-day.inRange {
            background: #FFF7ED !important;
            color: #C2410C !important;
            box-shadow: -4px 0 0 #FFF7ED, 4px 0 0 #FFF7ED !important;
            border-radius: 0 !important;
        }
        .flatpickr-day.disabled,
        .flatpickr-day.disabled:hover,
        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: #CBD5E1 !important;
            background: transparent !important;
            cursor: not-allowed !important;
            opacity: 0.45 !important;
        }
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

        /* Hero Image Smooth Zoom & Entrance - with anti-black flash & subtle continuous motion */
        .hero-bg-img {
            transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1), filter 1.3s ease-out, opacity 1.2s ease-out;
            transform: scale(1.07);
            opacity: 0;
            filter: blur(4px);
            will-change: transform, opacity, filter;
        }
        .hero-bg-img.loaded {
            transform: scale(1);
            opacity: 1;
            filter: blur(0);
        }
        /* Step 12: Hero Image Continuous Ambient Living Motion */
        @keyframes heroAmbientMotion {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        .hero-bg-img.loaded.ambient-ready {
            animation: heroAmbientMotion 14s ease-in-out infinite;
        }
        /* Hero shell placeholder - warm stone instead of pure black to avoid flash */
        .hero-shell {
            background-color: #44403c; /* warm stone-700 - matches safari dusk, not black */
        }
        /* Hero overlay transition */
        .hero-overlay {
            opacity: 0;
            transition: opacity 1.1s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity;
        }
        .hero-overlay.overlay-revealed {
            opacity: 1;
        }
        /* Generic image wrap - warm neutral placeholder prevents black border flash on scroll */
        .media-wrap {
            background-color: #E7E5E4; /* stone-200 warm */
            position: relative;
            overflow: hidden;
        }
        .media-wrap::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 0%, rgba(255,255,255,0.35) 45%, transparent 90%);
            transform: translateX(-100%);
            animation: mediaShimmer 1.6s ease-in-out infinite;
            opacity: 0;
            pointer-events: none;
        }
        .media-wrap.is-loading::after { opacity: 1; }
        @keyframes mediaShimmer {
            100% { transform: translateX(100%); }
        }
        .media-img {
            opacity: 0;
            transition: opacity 0.65s cubic-bezier(0.22,1,0.36,1), transform 0.65s cubic-bezier(0.22,1,0.36,1);
            will-change: opacity, transform;
        }
        .media-img.img-loaded {
            opacity: 1;
        }
        /* Prevent layout shift - keep aspect ratio containers stable */
        .media-wrap .media-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        @media (prefers-reduced-motion: reduce) {
            .media-wrap::after { animation: none !important; display: none !important; }
            .media-img { transition: none !important; }
        }

        /* ===== Modern Landing Page - Smooth Premium Animations (Home only) ===== */
        @keyframes headerLandingSlide {
            0% { transform: translateY(-20px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        @keyframes heroShellEnter {
            0% { opacity: 0; transform: scale(0.98) translateY(12px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes heroBadgeEnter {
            0% { opacity: 0; transform: translateY(15px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes heroTitleLineEnter {
            0% { opacity: 0; transform: translateY(38px); filter: blur(4px); }
            100% { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        @keyframes heroSubEnter {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes heroPillPop {
            0% { opacity: 0; transform: translateY(15px) scale(0.97); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes heroBarFloatUp {
            0% { opacity: 0; transform: translateY(35px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes heroTrustEnter {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* Header entrance on landing */
        .is-landing #main-nav {
            animation: headerLandingSlide 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: 0.1s;
        }
        /* Navbar item stagger entrance */
        .is-landing #main-nav nav > a,
        .is-landing #main-nav .nav-action-item {
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1), transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), color 0.25s ease;
            transition-delay: var(--nav-delay, 0ms);
        }
        .is-landing #main-nav.nav-items-revealed nav > a,
        .is-landing #main-nav.nav-items-revealed .nav-action-item {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hero shell initial state */
        .is-landing .hero-shell {
            opacity: 0;
            transform: scale(0.98) translateY(12px);
        }
        .is-landing .hero-shell.hero-ready {
            animation: heroShellEnter 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Hero Badge */
        .is-landing .hero-badge {
            opacity: 0;
            transform: translateY(15px) scale(0.97);
            will-change: opacity, transform;
        }
        .is-landing .hero-badge.hero-revealed {
            animation: heroBadgeEnter 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Hero Heading - Staggered Lines */
        .is-landing .hero-title-line {
            opacity: 0;
            transform: translateY(38px);
            filter: blur(4px);
            will-change: opacity, transform, filter;
        }
        .is-landing .hero-title-line.hero-revealed {
            animation: heroTitleLineEnter 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Hero Subtitle / Description */
        .is-landing .hero-sub {
            opacity: 0;
            transform: translateY(20px);
            will-change: opacity, transform;
        }
        .is-landing .hero-sub.hero-revealed {
            animation: heroSubEnter 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Hero Feature Pills */
        .is-landing .hero-pill {
            opacity: 0;
            transform: translateY(15px) scale(0.97);
            will-change: opacity, transform;
        }
        .is-landing .hero-pill.hero-revealed {
            animation: heroPillPop 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Hero Booking / Search Bar */
        .is-landing .hero-bar {
            opacity: 0;
            transform: translateY(35px) scale(0.98);
            will-change: opacity, transform;
        }
        .is-landing .hero-bar.hero-revealed {
            animation: heroBarFloatUp 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Booking Bar Internal Elements Stagger */
        .is-landing .hero-bar-item {
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--bar-delay, 0ms);
        }
        .is-landing .hero-bar.hero-items-revealed .hero-bar-item {
            opacity: 1;
            transform: translateY(0);
        }

        /* Trust text below booking bar */
        .is-landing .hero-trust {
            opacity: 0;
            transform: translateY(10px);
            will-change: opacity, transform;
        }
        .is-landing .hero-trust.hero-revealed {
            animation: heroTrustEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Landing sections - softer, blur-aware reveal overrides */
        .is-landing [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 28px, 0);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .is-landing [data-reveal="left"] { transform: translate3d(-28px, 0, 0); }
        .is-landing [data-reveal="right"] { transform: translate3d(28px, 0, 0); }
        .is-landing [data-reveal="zoom"] { transform: scale3d(0.96, 0.96, 1); }
        .is-landing [data-reveal].revealed {
            opacity: 1 !important;
            transform: translate3d(0,0,0) scale3d(1,1,1) !important;
        }

        /* Section divider subtle line grow */
        .landing-divider {
            transform-origin: center;
            transform: scaleX(0.92);
            opacity: 0;
            transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.7s ease;
        }
        .landing-divider.revealed {
            transform: scaleX(1);
            opacity: 1;
        }

        /* Premium Micro-Interactions: Navigation Links */
        #main-nav nav a {
            position: relative;
            transition: color 0.25s ease;
        }
        #main-nav nav a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #F68A1E;
            border-radius: 2px;
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
            transform: translateX(-50%);
        }
        #main-nav nav a:hover::after {
            width: 70%;
        }
        #main-nav nav a.text-\[\#F68A1E\]::after {
            width: 70%;
        }

        /* Premium Micro-Interactions: CTA Buttons */
        .btn-premium-cta,
        #availability button[type="submit"],
        #main-nav a[href*="/search"],
        a.bg-\[\#F68A1E\] {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, filter 0.25s ease, background-color 0.25s ease;
        }
        .btn-premium-cta:hover,
        #availability button[type="submit"]:hover,
        #main-nav a[href*="/search"]:hover,
        a.bg-\[\#F68A1E\]:hover {
            transform: translateY(-1.5px);
            filter: brightness(1.03);
            box-shadow: 0 8px 24px rgba(246, 138, 30, 0.32);
        }
        .btn-premium-cta:active,
        #availability button[type="submit"]:active,
        #main-nav a[href*="/search"]:active,
        a.bg-\[\#F68A1E\]:active {
            transform: translateY(0) scale(0.98);
        }

        /* Premium Landing Extras */
        .text-glow { text-shadow: 0 2px 18px rgba(0,0,0,0.28), 0 1px 6px rgba(0,0,0,0.22); }
        .premium-card {
            transition: transform 0.55s cubic-bezier(0.22,1,0.36,1), box-shadow 0.55s cubic-bezier(0.22,1,0.36,1), border-color 0.4s ease;
            will-change: transform;
        }
        .premium-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 50px rgba(15,23,42,0.10), 0 4px 18px rgba(246,138,30,0.10);
        }
        .premium-card:hover .premium-card-img { transform: scale(1.06); }
        .premium-card-img { transition: transform 0.75s cubic-bezier(0.22,1,0.36,1); will-change: transform; }
        .premium-eyebrow {
            letter-spacing: 0.22em;
            font-weight: 800;
        }
        .premium-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #E7E5E4 12%, #E7E5E4 88%, transparent);
        }
        .is-landing .hero-shell::before {
            content:"";
            position:absolute;
            inset: -20%;
            background: radial-gradient(600px 400px at 20% 15%, rgba(246,138,30,0.10), transparent 60%),
                        radial-gradient(700px 500px at 85% 85%, rgba(254,215,170,0.18), transparent 60%);
            pointer-events:none;
            z-index: 1;
            opacity: 0.9;
        }
        /* Header premium shrink state */
        #main-nav.header-scrolled {
            box-shadow: 0 10px 36px rgba(15,23,42,0.06), 0 1px 0 rgba(226,232,240,0.95);
        }

        /* Mobile adjustments for entrance distances */
        @media (max-width: 640px) {
            .is-landing .hero-title-line { transform: translateY(22px); }
            .is-landing .hero-bar { transform: translateY(20px) scale(0.99); }
        }

        /* Respect reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .hero-bg-img,
            .hero-bg-img.ambient-ready,
            .hero-overlay,
            .is-landing #main-nav,
            .is-landing #main-nav nav > a,
            .is-landing #main-nav .nav-action-item,
            .is-landing .hero-badge,
            .is-landing .hero-title-line,
            .is-landing .hero-sub,
            .is-landing .hero-pill,
            .is-landing .hero-bar,
            .is-landing .hero-bar-item,
            .is-landing .hero-trust,
            .btn-premium-cta,
            #availability button[type="submit"] {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }
        }

        /* Global Mobile Responsive Fixes - clip preserves sticky header while preventing horizontal scroll */
        html { overflow-x: clip; }
        body { overflow-x: clip; max-width: 100vw; }
        /* Ensure sticky header always stays visible on scroll */
        #main-nav {
            position: sticky;
            top: 0;
            z-index: 50;
        }
        img { max-width: 100%; height: auto; }
        /* Ensure tables scroll smoothly on touch devices */
        .overflow-x-auto { -webkit-overflow-scrolling: touch; }

        /* Mobile Navigation Drawer */
        [data-mobile-panel] {
            transition: opacity 0.3s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }
        [data-mobile-panel].hidden {
            display: none;
        }
        .mobile-drawer {
            max-height: calc(100vh - 72px);
            max-height: calc(100dvh - 72px);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        /* Custom slim luxury scrollbar for notifications */
        .notif-panel ul {
            scrollbar-width: thin;
            scrollbar-color: #CBD5E1 transparent;
        }
        .notif-panel ul::-webkit-scrollbar {
            width: 4px;
        }
        .notif-panel ul::-webkit-scrollbar-track {
            background: transparent;
        }
        .notif-panel ul::-webkit-scrollbar-thumb {
            background-color: #CBD5E1;
            border-radius: 9999px;
        }
        .notif-panel ul::-webkit-scrollbar-thumb:hover {
            background-color: #F68A1E;
        }
        /* Ensure page doesn't scroll when mobile menu open */
        body.mobile-menu-open {
            overflow: hidden;
        }

        /* Collapsible Left Navigation Bar for Admin Area */
        #sidebarNav {
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: width;
        }
        #sidebarNav.is-collapsed {
            width: 5rem !important; /* 80px */
        }
        #sidebarNav.is-collapsed .sidebar-label,
        #sidebarNav.is-collapsed .sidebar-brand-text,
        #sidebarNav.is-collapsed .sidebar-badge,
        #sidebarNav.is-collapsed .sidebar-section-header,
        #sidebarNav.is-collapsed .sidebar-desk-arrow {
            display: none !important;
        }
        #sidebarNav.is-collapsed .sidebar-collapsed-divider {
            display: block !important;
            margin: 0.5rem auto !important;
            width: 2rem !important;
            border-color: #E2E8F0 !important;
        }
        #sidebarNav.is-collapsed #sidebarHeaderRow {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.625rem !important;
            padding: 1rem 0.5rem !important;
        }
        #sidebarNav.is-collapsed #sidebarCollapseBtn {
            transform: rotate(180deg);
        }
        #sidebarNav.is-collapsed .sidebar-scroll-area {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        #sidebarNav.is-collapsed .sidebar-nav-link {
            width: 2.75rem !important; /* 44px */
            height: 2.75rem !important; /* 44px */
            padding: 0 !important;
            margin-left: auto !important;
            margin-right: auto !important;
            margin-top: 0.25rem !important;
            margin-bottom: 0.25rem !important;
            justify-content: center !important;
            align-items: center !important;
            display: flex !important;
            border-radius: 1rem !important;
        }
        #sidebarNav.is-collapsed .sidebar-nav-link > div {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100% !important;
            height: 100% !important;
            gap: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #sidebarNav.is-collapsed .sidebar-nav-link .material-symbols-outlined {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
            text-align: center !important;
            margin: 0 auto !important;
            font-size: 20px !important;
        }
        #sidebarNav.is-collapsed .sidebar-desk-link {
            width: 2.5rem !important;
            height: 2.5rem !important;
            padding: 0 !important;
            margin-left: auto !important;
            margin-right: auto !important;
            margin-top: 0.25rem !important;
            margin-bottom: 0.25rem !important;
            justify-content: center !important;
            align-items: center !important;
            display: flex !important;
            border-radius: 0.75rem !important;
        }
        #sidebarNav.is-collapsed .sidebar-desk-link > span:first-child {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: 100% !important;
            margin: 0 auto !important;
        }
        #sidebarNav.is-collapsed .sidebar-footer-container {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        #sidebarNav.is-collapsed .sidebar-user-row {
            justify-content: center !important;
            padding: 0 !important;
        }
        #sidebarNav.is-collapsed .sidebar-logout-btn {
            width: 2.25rem !important;
            height: 2.25rem !important;
            padding: 0 !important;
            margin-left: auto !important;
            margin-right: auto !important;
            border-radius: 0.75rem !important;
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
                class="relative flex items-center justify-center w-9 h-9 rounded-full text-slate-600 hover:text-[#F68A1E] hover:bg-[#FFF7ED] transition-colors border border-slate-200/80 shadow-2xs cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
            <?php if ($unreadCount > 0): ?>
                <span class="notif-badge absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#F68A1E] text-white text-[10px] font-black flex items-center justify-center shadow-xs ring-2 ring-white">
                    <?= min($unreadCount, 99) ?>
                </span>
            <?php endif; ?>
        </button>
        <div class="notif-panel hidden absolute -right-12 sm:-right-16 md:right-0 mt-2 w-88 sm:w-[420px] max-w-[calc(100vw-1.5rem)] bg-white rounded-2xl shadow-2xl border border-[#E2E8F0] z-50 overflow-hidden text-[#0F172A]">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-[#F8FAFC]">
                <div class="flex items-center gap-2">
                    <span class="font-black text-xs uppercase tracking-wider text-[#0F172A]">Notifications</span>
                    <?php if ($unreadCount > 0): ?>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA]">
                            <?= $unreadCount ?> new
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ($unreadCount > 0): ?>
                    <form method="post" action="<?= url('/notifications/read-all') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-xs text-[#C2410C] hover:text-[#EA580C] hover:underline font-bold cursor-pointer">Mark all as read</button>
                    </form>
                <?php endif; ?>
            </div>
            <ul class="max-h-84 overflow-y-auto divide-y divide-slate-100 text-sm">
                <?php if ($latestNotifications === []): ?>
                    <li class="px-4 py-8 text-slate-400 text-center text-xs">
                        <span class="material-symbols-outlined text-3xl text-slate-300 block mb-1">notifications_off</span>
                        No notifications yet.
                    </li>
                <?php else: ?>
                    <?php foreach ($latestNotifications as $n): ?>
                        <?php $isUnread = !(int) $n['is_read']; ?>
                        <li class="<?= $isUnread ? 'bg-[#FFFBF5]/90 hover:bg-[#FFF7ED]' : 'hover:bg-slate-50' ?> transition-colors" data-notif-item="<?= (int) $n['id'] ?>">
                            <a href="<?= e(notification_url($n)) ?>"
                               <?= $isUnread ? 'onclick="markNotificationRead(' . (int) $n['id'] . '); return true;"' : '' ?>
                               class="flex items-start gap-3 px-4 py-3.5">
                                <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 <?= $isUnread ? 'bg-[#F68A1E] ring-2 ring-orange-200' : 'bg-transparent' ?>"></div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[13px] leading-snug <?= $isUnread ? 'text-[#0F172A] font-bold' : 'text-slate-600 font-medium' ?>">
                                        <?= e($n['message']) ?>
                                    </p>
                                    <p class="text-[11px] text-slate-400 font-medium mt-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[12px]">schedule</span>
                                        <span><?= e(format_datetime($n['created_at'])) ?></span>
                                    </p>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
            <div class="px-4 py-2.5 border-t border-slate-100 text-center bg-[#F8FAFC]">
                <a href="<?= url('/notifications') ?>" class="text-xs sm:text-sm text-[#C2410C] hover:text-[#EA580C] hover:underline font-bold">View all notifications &rarr;</a>
            </div>
        </div>
    </div>
    <?php return ob_get_clean();
};

// User Avatar Menu Helper
$renderUserMenu = function ($roleLabel = null) use ($user, $role) {
    if ($roleLabel === null) {
        $roleLabel = $role ?: 'Member';
    }
    ob_start(); ?>
    <div class="relative user-menu-container shrink-0">
        <button type="button" data-user-toggle class="flex items-center gap-2 p-1 pl-1.5 pr-2.5 rounded-full hover:bg-slate-100 transition-colors border border-slate-200/80 shadow-xs cursor-pointer" title="<?= e($user['full_name'] ?? 'User') ?>">
            <div class="w-8 h-8 rounded-full bg-[#F68A1E] text-white font-black text-xs flex items-center justify-center shadow-xs ring-2 ring-[#FED7AA]">
                <?= strtoupper(substr($user['full_name'] ?? 'U', 0, 2)) ?>
            </div>
            <span class="text-[13px] font-bold text-slate-700 max-w-[180px] truncate hidden xl:inline"><?= e($user['full_name'] ?? 'Account') ?></span>
            <span class="material-symbols-outlined text-[16px] text-slate-400">expand_more</span>
        </button>
        <div class="user-dropdown hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 text-sm">
            <div class="px-4 py-2.5 border-b border-slate-100">
                <div class="font-bold text-sm text-[#0F172A] truncate"><?= e($user['full_name'] ?? 'User') ?></div>
                <div class="text-xs text-slate-500 font-medium"><?= e($roleLabel) ?></div>
            </div>
            <?php if ($role === 'Customer'): ?>
                <a href="<?= url('/dashboard') ?>" class="flex items-center gap-2.5 px-4 py-2.5 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-semibold text-sm transition-colors">
                    <span class="material-symbols-outlined text-[18px]">camping</span> My Bookings
                </a>
            <?php endif; ?>
            <a href="<?= url('/profile') ?>" class="flex items-center gap-2.5 px-4 py-2.5 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-semibold text-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">account_circle</span> My Profile
            </a>
            <hr class="border-slate-100 my-1">
            <form method="post" action="<?= url('/auth/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 hover:bg-rose-50 text-rose-600 font-bold text-sm transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">logout</span> Logout
                </button>
            </form>
        </div>
    </div>
    <?php return ob_get_clean();
};
?>

<?php if (!empty($hideAdminHeader) || !empty($hideRoleHeader)): ?>
<!-- Dedicated Dashboard Layout: Standard Header Suppressed -->
<?php elseif ($isAdminArea): ?>
<!-- 1. System Administrator Left Sidebar Layout -->
<div class="min-h-screen bg-[#F8FAFC] flex antialiased flex-1 w-full selection:bg-[#F68A1E] selection:text-white">
    <?php include __DIR__ . '/../admin/_sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Admin Top Navigation Bar -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5" id="main-nav">
            <div class="flex items-center justify-between gap-4 max-w-[1650px] mx-auto w-full">
                <!-- Left: Mobile Drawer Toggle & Desktop Sidebar Toggle -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative">
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Search Input -->
                    <form action="<?= url('/admin/bookings') ?>" method="get" class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" name="q" placeholder="Search bookings, guests, tents... (Press Enter)"
                               class="w-full pl-10 pr-4 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                    </form>
                </div>

                <!-- Right: Notifications & User Profile -->
                <div class="flex items-center gap-3 shrink-0">
                    <?= $renderNotificationBell() ?>
                    <?= $renderUserMenu('System Administrator') ?>
                </div>
            </div>
        </header>

<?php elseif ($isFrontOfficeArea): ?>
<!-- 2. Front Office Staff Left Sidebar Layout -->
<div class="min-h-screen bg-[#F8FAFC] flex antialiased flex-1 w-full selection:bg-[#F68A1E] selection:text-white">
    <?php include __DIR__ . '/../staff/front_office/_sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Front Office Top Navigation Bar -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5" id="main-nav">
            <div class="flex items-center justify-between gap-4 max-w-[1650px] mx-auto w-full">
                <!-- Left: Mobile Drawer Toggle & Desktop Sidebar Toggle -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative">
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 flex items-center justify-center transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Search Input -->
                    <form action="<?= url('/staff/front_office/search') ?>" method="get" class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" name="q" placeholder="Front Desk: Search guest name, booking ref, passport #..."
                               class="w-full pl-10 pr-4 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                    </form>
                </div>

                <!-- Right: Quick Walk-In, Notifications & User Profile -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <a href="<?= url('/staff/front_office/walkin') ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] hover:bg-[#F68A1E] hover:text-white transition-all text-xs font-bold shadow-2xs">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span>Walk-In</span>
                    </a>
                    <?= $renderNotificationBell() ?>
                    <?= $renderUserMenu('Front Office') ?>
                </div>
            </div>
        </header>

<?php elseif ($isCoordinatorArea || $isSafariArea): ?>
<!-- 3. Operations Coordinator / Safari Dispatch Left Sidebar Layout -->
<div class="min-h-screen bg-[#F8FAFC] flex antialiased flex-1 w-full selection:bg-[#F68A1E] selection:text-white">
    <?php include __DIR__ . '/../staff/operations_coordinator/_sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Operations Coordinator Top Navigation Bar -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5" id="main-nav">
            <div class="flex items-center justify-between gap-4 max-w-[1650px] mx-auto w-full">
                <!-- Left: Mobile Drawer Toggle & Desktop Sidebar Toggle -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative">
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-amber-50 hover:bg-amber-100 text-amber-800 flex items-center justify-center transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Search Input -->
                    <div class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" id="liveSearchInput" oninput="if(typeof handleLiveSearch === 'function') handleLiveSearch(this.value)" placeholder="Search game drives, jeeps, drivers, bookings..."
                               class="w-full pl-10 pr-9 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                    </div>
                </div>

                <!-- Right: Quick Manifest Action, Notifications & User Profile -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <a href="<?= url('/staff/operations_coordinator/daily-report') ?>" target="_blank" rel="noopener"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] hover:bg-[#F68A1E] hover:text-white transition-all text-xs font-bold shadow-2xs">
                        <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                        <span>Daily Manifest</span>
                    </a>
                    <?= $renderNotificationBell() ?>
                    <?= $renderUserMenu('Operations Coordinator') ?>
                </div>
            </div>
        </header>


<?php elseif ($isFinanceArea): ?>
<!-- 4. Finance Desk Left Sidebar Layout -->
<div class="min-h-screen bg-[#F8FAFC] flex antialiased flex-1 w-full selection:bg-[#F68A1E] selection:text-white">
    <?php include __DIR__ . '/../staff/finance/_sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Finance Desk Top Navigation Bar -->
        <header class="bg-white/90 backdrop-blur-xl border-b border-[#E2E8F0] sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5" id="main-nav">
            <div class="flex items-center justify-between gap-4 max-w-[1650px] mx-auto w-full">
                <!-- Left: Mobile Drawer Toggle & Desktop Sidebar Toggle -->
                <div class="flex items-center gap-3 flex-1 max-w-lg relative">
                    <button type="button" id="mobileMenuOpenBtn" class="lg:hidden w-10 h-10 rounded-2xl bg-purple-50 hover:bg-purple-100 text-purple-700 flex items-center justify-center transition-colors shrink-0 cursor-pointer" title="Open Menu">
                        <span class="material-symbols-outlined text-[22px]">menu</span>
                    </button>

                    <button type="button" id="desktopSidebarToggleBtn" class="hidden lg:flex w-9 h-9 rounded-xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-slate-200/90 hover:border-[#FED7AA] text-slate-600 hover:text-[#C2410C] items-center justify-center transition-all shadow-2xs shrink-0 cursor-pointer" title="Toggle Sidebar">
                        <span class="material-symbols-outlined text-[20px]" id="desktopSidebarToggleIcon">menu_open</span>
                    </button>

                    <!-- Search Input -->
                    <form action="<?= url('/staff/finance/payments') ?>" method="get" class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input type="text" name="q" placeholder="Finance: Search payment ref, guest name, slip #..."
                               class="w-full pl-10 pr-4 py-2 rounded-full bg-[#F4F6FA] hover:bg-white focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 text-xs font-semibold text-[#0F172A] placeholder-slate-400 transition-all outline-none shadow-2xs">
                    </form>
                </div>

                <!-- Right: Quick Verify, Notifications & User Profile -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <a href="<?= url('/staff/finance/pending') ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FFF7ED] text-[#C2410C] border border-[#FED7AA] hover:bg-[#F68A1E] hover:text-white transition-all text-xs font-bold shadow-2xs">
                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                        <span>Verify Slips</span>
                    </a>
                    <?= $renderNotificationBell() ?>
                    <?= $renderUserMenu('Finance Officer') ?>
                </div>
            </div>
        </header>

<?php else: ?>
<!-- 5. Customer & Public Visitor Header -->
<header class="bg-white/95 backdrop-blur-2xl shadow-[0_2px_20px_rgba(0,0,0,0.03)] border-b border-slate-200/70 top-0 z-50 sticky transition-all duration-300" id="main-nav">
    <div class="flex items-center justify-between w-full px-4 sm:px-6 lg:px-8 max-w-[1680px] mx-auto min-h-[72px] py-2 gap-4">
        
        <!-- Left: Brand -->
        <div class="flex items-center gap-2.5 shrink-0">
            <a class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight font-display hover:opacity-90 flex items-center gap-2" href="<?= url('/') ?>">
                <span>Yala Glamping</span>
            </a>
        </div>

        <!-- Center: Navigation -->
        <nav class="hidden lg:flex items-center gap-6 xl:gap-8 text-[14px] xl:text-[15px] font-bold text-slate-700 tracking-wide">
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2 <?= $currentPath === '/' ? 'text-[#F68A1E]' : '' ?>" style="--nav-delay: 50ms;" href="<?= url('/') ?>">Home</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" style="--nav-delay: 110ms;" href="<?= url('/#safari') ?>">Safari Tours</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" style="--nav-delay: 170ms;" href="<?= url('/#glamping') ?>">Glamping Tents</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" style="--nav-delay: 230ms;" href="<?= url('/#packages') ?>">Packages</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" style="--nav-delay: 290ms;" href="<?= url('/#about') ?>">About Us</a>
            <a class="hover:text-[#F68A1E] transition-colors leading-none py-2" style="--nav-delay: 350ms;" href="<?= url('/#contact') ?>">Contact</a>
        </nav>

        <!-- Right: Actions -->
        <div class="flex items-center gap-3 sm:gap-4 shrink-0">
            <?php if ($user): ?>
                <a href="<?= url('/dashboard') ?>" style="--nav-delay: 410ms;" class="nav-action-item hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition-all whitespace-nowrap <?= $currentPath === '/dashboard' ? 'bg-[#F68A1E] text-white shadow-md shadow-orange-500/20' : 'bg-[#FFF7ED] text-[#C2410C] hover:bg-[#F68A1E] hover:text-white border border-[#FED7AA]' ?>">
                    <span class="material-symbols-outlined text-[18px]">camping</span>
                    <span>My Bookings</span>
                </a>
                <?= $renderNotificationBell() ?>
                <?= $renderUserMenu($role === 'Customer' ? 'Customer' : ($role ?: 'Member')) ?>
            <?php else: ?>
                <a class="nav-action-item hidden sm:inline-flex items-center text-[14px] lg:text-[15px] font-bold text-slate-700 hover:text-[#C2410C] transition-colors leading-none py-2" style="--nav-delay: 410ms;" href="<?= url('/auth/login') ?>">Login</a>
                <a class="nav-action-item hidden sm:inline-flex items-center text-[14px] lg:text-[15px] font-bold text-slate-700 hover:text-[#C2410C] transition-colors leading-none py-2" style="--nav-delay: 470ms;" href="<?= url('/auth/register') ?>">Register</a>
                <a href="<?= url('/search') ?>" class="nav-action-item hidden md:inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span>Book Now</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            <?php endif; ?>

            <!-- Mobile Hamburger - Public -->
            <button type="button" data-mobile-toggle="public" aria-label="Open menu" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-colors shrink-0">
                <span class="material-symbols-outlined text-[22px] menu-icon">menu</span>
                <span class="material-symbols-outlined text-[22px] close-icon hidden">close</span>
            </button>
        </div>
    </div>
    <!-- Mobile Drawer - Public -->
    <div data-mobile-panel="public" class="hidden lg:hidden border-t border-slate-200 bg-white absolute left-0 right-0 top-full shadow-xl z-40">
        <div class="mobile-drawer px-4 py-4 space-y-4">
            <nav class="flex flex-col gap-1">
                <a href="<?= url('/') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold <?= $currentPath === '/' ? 'bg-[#F68A1E] text-white' : 'bg-[#F8FAFC] border border-slate-200 text-slate-700' ?>">Home</a>
                <a href="<?= url('/#safari') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold bg-[#F8FAFC] border border-slate-200 text-slate-700">Safari Tours</a>
                <a href="<?= url('/#glamping') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold bg-[#F8FAFC] border border-slate-200 text-slate-700">Glamping Tents</a>
                <a href="<?= url('/#packages') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold bg-[#F8FAFC] border border-slate-200 text-slate-700">Packages</a>
                <a href="<?= url('/#about') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold bg-[#F8FAFC] border border-slate-200 text-slate-700">About Us</a>
                <a href="<?= url('/#contact') ?>" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[15px] font-bold bg-[#F8FAFC] border border-slate-200 text-slate-700">Contact</a>
            </nav>
            <div class="pt-3 border-t border-slate-100 space-y-2.5">
                <?php if ($user): ?>
                    <a href="<?= url('/dashboard') ?>" class="flex items-center justify-center gap-2 w-full py-3 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] font-bold text-sm">
                        <span class="material-symbols-outlined text-[18px]">camping</span>
                        <span>My Bookings</span>
                    </a>
                    <a href="<?= url('/profile') ?>" class="flex items-center justify-center gap-2 w-full py-3 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-700 font-bold text-sm">
                        <span class="material-symbols-outlined text-[18px]">account_circle</span>
                        <span>My Profile</span>
                    </a>
                    <form method="post" action="<?= url('/auth/logout') ?>" class="block">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 font-bold text-sm">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            <span>Logout</span>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="<?= url('/auth/login') ?>" class="flex items-center justify-center py-3 rounded-2xl bg-white border-2 border-slate-200 text-slate-700 font-bold text-sm">Login</a>
                        <a href="<?= url('/auth/register') ?>" class="flex items-center justify-center py-3 rounded-2xl bg-[#0F172A] text-white font-bold text-sm">Register</a>
                    </div>
                <?php endif; ?>
                <a href="<?= url('/search') ?>" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl bg-[#F68A1E] text-white font-bold text-sm shadow-md">Book Your Adventure &rarr;</a>
            </div>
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

    // Mobile Menu Toggle Handler (all headers)
    document.querySelectorAll('[data-mobile-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var key = btn.getAttribute('data-mobile-toggle');
            var panel = document.querySelector('[data-mobile-panel="' + key + '"]');
            if (!panel) return;
            var isHidden = panel.classList.contains('hidden');
            // Close all other mobile panels first
            document.querySelectorAll('[data-mobile-panel]').forEach(function(p) {
                if (p !== panel) {
                    p.classList.add('hidden');
                    var otherBtn = document.querySelector('[data-mobile-toggle="' + p.getAttribute('data-mobile-panel') + '"]');
                    if (otherBtn) {
                        otherBtn.setAttribute('aria-expanded', 'false');
                        var mi = otherBtn.querySelector('.menu-icon');
                        var ci = otherBtn.querySelector('.close-icon');
                        if (mi) mi.classList.remove('hidden');
                        if (ci) ci.classList.add('hidden');
                    }
                }
            });
            // Also close notif/user dropdowns when opening mobile
            document.querySelectorAll('.notif-panel, .user-dropdown').forEach(function(p){ p.classList.add('hidden'); });
            if (isHidden) {
                panel.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                var mIcon = btn.querySelector('.menu-icon');
                var cIcon = btn.querySelector('.close-icon');
                if (mIcon) mIcon.classList.add('hidden');
                if (cIcon) cIcon.classList.remove('hidden');
                document.body.classList.add('mobile-menu-open');
            } else {
                panel.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
                var mI = btn.querySelector('.menu-icon');
                var cI = btn.querySelector('.close-icon');
                if (mI) mI.classList.remove('hidden');
                if (cI) cI.classList.add('hidden');
                document.body.classList.remove('mobile-menu-open');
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
        // Close mobile panels when clicking outside header
        if (!e.target.closest('header') && !e.target.closest('[data-mobile-toggle]')) {
            document.querySelectorAll('[data-mobile-panel]').forEach(function(panel){
                panel.classList.add('hidden');
            });
            document.querySelectorAll('[data-mobile-toggle]').forEach(function(b){
                b.setAttribute('aria-expanded','false');
                var mi = b.querySelector('.menu-icon');
                var ci = b.querySelector('.close-icon');
                if (mi) mi.classList.remove('hidden');
                if (ci) ci.classList.add('hidden');
            });
            document.body.classList.remove('mobile-menu-open');
        }
    });
    // Close mobile on resize to desktop
    window.addEventListener('resize', function(){
        if (window.innerWidth >= 768) {
            // keep lg hidden for front office at 1024, but simple close all on large resize
            if (window.innerWidth >= 1024) {
                document.querySelectorAll('[data-mobile-panel]').forEach(function(p){ p.classList.add('hidden'); });
                document.querySelectorAll('[data-mobile-toggle]').forEach(function(b){
                    b.setAttribute('aria-expanded','false');
                    var mi = b.querySelector('.menu-icon');
                    var ci = b.querySelector('.close-icon');
                    if (mi) mi.classList.remove('hidden');
                    if (ci) ci.classList.add('hidden');
                });
                document.body.classList.remove('mobile-menu-open');
            }
        }
    });
    // Close mobile when clicking a link inside drawer
    document.querySelectorAll('[data-mobile-panel] a').forEach(function(link){
        link.addEventListener('click', function(){
            // slight delay to allow navigation
            setTimeout(function(){
                document.querySelectorAll('[data-mobile-panel]').forEach(function(p){ p.classList.add('hidden'); });
                document.body.classList.remove('mobile-menu-open');
            }, 150);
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