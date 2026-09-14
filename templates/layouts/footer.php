</main>

<?php
$role = auth_role();
$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPath = explode('?', $currentPath)[0];
$basePath = base_path();
if ($basePath !== '' && str_starts_with($currentPath, $basePath)) {
    $currentPath = substr($currentPath, strlen($basePath));
}
$isStaffUser = in_array($role, ['System Administrator', 'Front Office Officer', 'Operations Coordinator', 'Finance Officer'], true);
$isPublicGuestPage = ($isHome ?? false) || $currentPath === '/' || $currentPath === '' || $currentPath === '/search' || str_starts_with($currentPath, '/booking/step');
$isStaffArea = $isStaffUser && !$isPublicGuestPage;
$isFrontOfficeArea = (($role === 'Front Office Officer') && !$isPublicGuestPage) || ($role === 'System Administrator' && str_starts_with($currentPath, '/staff/front_office'));
$isCoordinatorArea = (($role === 'Operations Coordinator') && !$isPublicGuestPage) || ($role === 'System Administrator' && str_starts_with($currentPath, '/staff/operations_coordinator'));
$isSafariArea = $isCoordinatorArea;
$isFinanceArea = (($role === 'Finance Officer') && !$isPublicGuestPage) || ($role === 'System Administrator' && str_starts_with($currentPath, '/staff/finance'));
?>

<?php if (!empty($hideAdminFooter) || !empty($hideRoleFooter)): ?>
<!-- Dedicated Dashboard Layout: Standard Footer Suppressed -->
<?php elseif ($role === 'System Administrator' && !$isPublicGuestPage && !str_starts_with($currentPath, '/staff/')): ?>
<!-- Admin Area Workspace Footer & Layout Closing -->
    <footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="max-w-[1650px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping</span>
                <span class="text-slate-300">&bull;</span>
                <span>System Administrator Console</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/profile') ?>" class="hover:text-[#F68A1E] font-medium transition-colors">My Profile</a>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] font-medium transition-colors">Live Website &rarr;</a>
            </div>
        </div>
    </footer>
</div> <!-- Close right workspace .flex-1 -->
</div> <!-- Close outer .flex container -->

<?php include __DIR__ . '/../admin/_mobile_drawer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');
    var openBtn = document.getElementById('mobileMenuOpenBtn');
    var closeBtn = document.getElementById('mobileMenuCloseBtn');
    var drawer = document.getElementById('mobileSidebarDrawer');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed', 'w-20');
            sidebar.classList.remove('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed', 'w-20');
            sidebar.classList.add('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (openBtn && drawer) {
        openBtn.addEventListener('click', function () {
            drawer.classList.remove('hidden');
        });
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', function () {
            drawer.classList.add('hidden');
        });
    }
    if (drawer) {
        drawer.addEventListener('click', function (e) {
            if (e.target === drawer) {
                drawer.classList.add('hidden');
            }
        });
    }
});
</script>

<?php elseif ($isFrontOfficeArea): ?>
<!-- Front Office Area Workspace Footer & Layout Closing -->
    <footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="max-w-[1650px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping</span>
                <span class="text-slate-300">&bull;</span>
                <span>Front Office Reception Desk</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/profile') ?>" class="hover:text-[#F68A1E] font-medium transition-colors">My Profile</a>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] font-medium transition-colors">Live Website &rarr;</a>
            </div>
        </div>
    </footer>
</div> <!-- Close right workspace .flex-1 -->
</div> <!-- Close outer .flex container -->

<?php include __DIR__ . '/../staff/front_office/_mobile_drawer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');
    var openBtn = document.getElementById('mobileMenuOpenBtn');
    var closeBtn = document.getElementById('mobileMenuCloseBtn');
    var drawer = document.getElementById('mobileSidebarDrawer');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed', 'w-20');
            sidebar.classList.remove('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed', 'w-20');
            sidebar.classList.add('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('fo_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem('fo_sidebar_collapsed') === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (openBtn && drawer) {
        openBtn.addEventListener('click', function () {
            drawer.classList.remove('hidden');
        });
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', function () {
            drawer.classList.add('hidden');
        });
    }
    if (drawer) {
        drawer.addEventListener('click', function (e) {
            if (e.target === drawer) {
                drawer.classList.add('hidden');
            }
        });
    }
});
</script>

<?php elseif ($isCoordinatorArea || $isSafariArea): ?>
<!-- Operations Coordinator Area Workspace Footer & Layout Closing -->
    <footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="max-w-[1650px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping</span>
                <span class="text-slate-300">&bull;</span>
                <span>Safari Dispatch &amp; Logistics Hub</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/profile') ?>" class="hover:text-[#F68A1E] font-medium transition-colors">My Profile</a>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] font-medium transition-colors">Live Website &rarr;</a>
            </div>
        </div>
    </footer>
</div> <!-- Close right workspace .flex-1 -->
</div> <!-- Close outer .flex container -->

<?php include __DIR__ . '/../staff/operations_coordinator/_mobile_drawer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');
    var openBtn = document.getElementById('mobileMenuOpenBtn');
    var closeBtn = document.getElementById('mobileMenuCloseBtn');
    var drawer = document.getElementById('mobileSidebarDrawer');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed', 'w-20');
            sidebar.classList.remove('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed', 'w-20');
            sidebar.classList.add('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('coordinator_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem('coordinator_sidebar_collapsed') === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (openBtn && drawer) {
        openBtn.addEventListener('click', function () {
            drawer.classList.remove('hidden');
        });
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', function () {
            drawer.classList.add('hidden');
        });
    }
    if (drawer) {
        drawer.addEventListener('click', function (e) {
            if (e.target === drawer) {
                drawer.classList.add('hidden');
            }
        });
    }
});
</script>

<?php elseif ($isFinanceArea): ?>
<!-- Finance Area Workspace Footer & Layout Closing -->
    <footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="max-w-[1650px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F172A]">Yala Glamping</span>
                <span class="text-slate-300">&bull;</span>
                <span>Finance &amp; Treasury Hub</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <span>&copy; <?= date('Y') ?> All rights reserved</span>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/profile') ?>" class="hover:text-[#F68A1E] font-medium transition-colors">My Profile</a>
                <span class="text-slate-300">&bull;</span>
                <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#F68A1E] font-medium transition-colors">Live Website &rarr;</a>
            </div>
        </div>
    </footer>
</div> <!-- Close right workspace .flex-1 -->
</div> <!-- Close outer .flex container -->

<?php include __DIR__ . '/../staff/finance/_mobile_drawer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('sidebarNav');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var desktopToggleBtn = document.getElementById('desktopSidebarToggleBtn');
    var desktopToggleIcon = document.getElementById('desktopSidebarToggleIcon');
    var openBtn = document.getElementById('mobileMenuOpenBtn');
    var closeBtn = document.getElementById('mobileMenuCloseBtn');
    var drawer = document.getElementById('mobileSidebarDrawer');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        if (isCollapsed) {
            sidebar.classList.add('is-collapsed', 'w-20');
            sidebar.classList.remove('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Expand Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu';
        } else {
            sidebar.classList.remove('is-collapsed', 'w-20');
            sidebar.classList.add('w-64', 'xl:w-72');
            if (collapseBtn) collapseBtn.setAttribute('title', 'Collapse Sidebar');
            if (desktopToggleIcon) desktopToggleIcon.textContent = 'menu_open';
        }
        try {
            localStorage.setItem('finance_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch (e) {}
    }

    try {
        if (localStorage.getItem('finance_sidebar_collapsed') === '1') {
            applySidebarState(true);
        }
    } catch (e) {}

    function toggleDesktopSidebar() {
        if (!sidebar) return;
        var willCollapse = !sidebar.classList.contains('is-collapsed');
        applySidebarState(willCollapse);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (desktopToggleBtn) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            toggleDesktopSidebar();
        });
    }

    if (openBtn && drawer) {
        openBtn.addEventListener('click', function () {
            drawer.classList.remove('hidden');
        });
    }
    if (closeBtn && drawer) {
        closeBtn.addEventListener('click', function () {
            drawer.classList.add('hidden');
        });
    }
    if (drawer) {
        drawer.addEventListener('click', function (e) {
            if (e.target === drawer) {
                drawer.classList.add('hidden');
            }
        });
    }
});
</script>

<?php elseif ($isStaffArea): ?>
<!-- Clean Minimal Staff/Admin Footer -->
<footer class="bg-white/90 backdrop-blur-md border-t border-[#E2E8F0] py-4 text-slate-500 text-xs">
    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="font-bold text-[#0F172A]">Yala Glamping</span>
            <span class="text-slate-300">&bull;</span>
            <span><?= e($role ?? 'Staff') ?> Portal</span>
        </div>
        <div class="flex items-center gap-4 text-[11px] text-slate-400">
            <span>&copy; <?= date('Y') ?> All rights reserved</span>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/profile') ?>" class="hover:text-[#C2410C] transition-colors font-medium">My Profile</a>
            <span class="text-slate-300">&bull;</span>
            <a href="<?= url('/') ?>" target="_blank" rel="noopener" class="hover:text-[#C2410C] transition-colors font-medium">Live Website &rarr;</a>
        </div>
    </div>
</footer>
<?php else: ?>
<!-- Consumer / Guest Footer Component -->
<footer class="bg-[#1C1917] text-stone-300 pt-16 sm:pt-20 pb-12 border-t border-stone-800 relative overflow-hidden">
    <!-- Subtle Background Ambient Light Glow -->
    <div class="absolute -top-40 right-1/4 w-96 h-96 bg-[#F68A1E]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 relative z-10">
        <!-- Top Newsletter Subscription Card -->
        <div class="bg-stone-900/90 backdrop-blur-md rounded-3xl p-8 sm:p-10 border border-stone-800 mb-16 shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-xl">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#F68A1E] block mb-2">Wilderness Dispatch</span>
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Stay Connected to the Wild</h3>
                <p class="text-stone-400 text-xs sm:text-sm mt-2 leading-relaxed">Subscribe for exclusive seasonal glamping rates, leopard tracking updates, and curated wilderness retreat packages.</p>
            </div>
            <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to Yala Glamping Wilderness Dispatch!');" class="w-full lg:w-auto flex flex-col sm:flex-row gap-3 min-w-[320px] sm:min-w-[420px]">
                <input type="email" required placeholder="Enter your email address..." class="w-full bg-stone-800/80 border border-stone-700 rounded-full px-5 py-3 text-white text-xs sm:text-sm placeholder:text-stone-400 focus:outline-none focus:border-[#F68A1E] focus:ring-1 focus:ring-[#F68A1E] transition-all" />
                <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-7 py-3 rounded-full transition-all shadow-lg hover:shadow-orange-500/20 whitespace-nowrap flex items-center justify-center gap-2">
                    <span>Subscribe</span>
                    <span class="material-symbols-outlined text-base">send</span>
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-16">
            
            <!-- Column 1: Brand & Bio -->
            <div class="flex flex-col gap-5">
                <div class="text-xl sm:text-2xl font-extrabold text-white tracking-tight font-display flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-[#F68A1E] flex items-center justify-center text-white text-sm font-bold shadow-md">Y</span>
                    <span>Yala Glamping</span>
                </div>
                <p class="text-xs sm:text-sm text-stone-400 leading-relaxed">
                    Sri Lanka's premier luxury glamping sanctuary and eco-safari management resort in Yala National Park.
                </p>
                <div class="flex gap-2.5 pt-2">
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="Facebook">
                        <span class="material-symbols-outlined text-[18px]">facebook</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="Instagram">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="YouTube">
                        <span class="material-symbols-outlined text-[18px]">play_circle</span>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="WhatsApp">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                    </a>
                </div>
            </div>

            <!-- Column 2: Explore Navigation -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Explore</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/') ?>">Home</a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/#philosophy') ?>">Our Philosophy</a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/#glamping') ?>">Glamping Tents</a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/#packages') ?>">Safari Packages</a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/#safari') ?>">Wildlife Safaris</a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/#about') ?>">About Conservation</a>
                </nav>
            </div>

            <!-- Column 3: Guest & Staff Portals -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Resort Portals</h4>
                <nav class="flex flex-col gap-2.5">
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/search') ?>">
                        <span class="material-symbols-outlined text-sm text-[#F68A1E]">calendar_month</span> Book a Suite
                    </a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/dashboard') ?>">
                        <span class="material-symbols-outlined text-sm text-[#F68A1E]">confirmation_number</span> Guest Bookings
                    </a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/profile') ?>">
                        <span class="material-symbols-outlined text-sm text-[#F68A1E]">account_circle</span> Guest Profile
                    </a>
                    <a class="text-xs sm:text-sm text-stone-300/90 hover:text-[#F68A1E] transition-colors flex items-center gap-1.5" href="<?= url('/auth/login') ?>">
                        <span class="material-symbols-outlined text-sm text-[#F68A1E]">lock</span> Staff &amp; Guest Portal
                    </a>
                </nav>
            </div>

            <!-- Column 4: Concierge & Contact -->
            <div class="flex flex-col gap-4">
                <h4 class="text-xs text-stone-400 uppercase tracking-[0.2em] font-bold">Resort Concierge</h4>
                <div class="flex flex-col gap-3.5">
                    <div class="flex items-start gap-3 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg mt-0.5">location_on</span>
                        <span>Yala National Park Buffer Zone, Palatupana, Sri Lanka</span>
                    </div>
                    <div class="flex items-center gap-3 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">call</span>
                        <a href="tel:+94771234567" class="hover:text-white transition-colors">+94 77 123 4567</a>
                    </div>
                    <div class="flex items-center gap-3 text-stone-300/90 text-xs sm:text-sm">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">mail</span>
                        <a href="mailto:hello@yalaglamping.com" class="hover:text-white transition-colors">hello@yalaglamping.com</a>
                    </div>
                    <div class="flex items-center gap-3 text-stone-400 text-xs pt-1">
                        <span class="material-symbols-outlined text-[#F68A1E] text-lg">schedule</span>
                        <span>Concierge Desk: 8:00 AM – 8:00 PM Daily</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-stone-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-stone-400">
            <p>&copy; <?= date('Y') ?> Yala Glamping. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <span class="inline-flex items-center gap-1.5 text-stone-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Eco-Certified Wilderness Lodge
                </span>
                <span class="text-stone-700">•</span>
                <span>Designed for Adventure</span>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>

<!-- Floating Back to Top Button -->
<button type="button" id="toTop" aria-label="Back to top"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-full bg-[#F68A1E] text-white shadow-xl shadow-orange-500/30 flex items-center justify-center hover:bg-[#E57B10] hover:scale-110 active:scale-95 transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
    <span class="material-symbols-outlined text-[22px]">arrow_upward</span>
</button>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
</body>
</html>