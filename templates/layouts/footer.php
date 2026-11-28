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
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 320 512" aria-hidden="true">
                            <path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/>
                        </svg>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="YouTube">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                    <a class="w-9 h-9 rounded-full bg-stone-800 border border-stone-700 flex items-center justify-center text-stone-300 hover:bg-[#F68A1E] hover:text-white hover:border-[#F68A1E] transition-all shadow-sm" href="#" aria-label="WhatsApp">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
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