/**
 * Yala Green Trails - Modern Scroll & Page Transition Animation Engine
 * Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Enhanced for Admin Panel: smooth loading + scroll-down reveal
 */
(function () {
    'use strict';

    var progressBar = document.getElementById('appProgressBar');
    var path = window.location.pathname;
    var isAdmin = /\/admin(\/|$)/.test(path);
    var isStaff = /\/staff\/(front_office|safari_manager|finance)(\/|$)/.test(path);
    var isSmoothPanel = isAdmin || isStaff || document.body.classList.contains('admin-panel') || document.body.classList.contains('staff-panel');
    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---- 1. Top Page Loading Progress Bar Controller (smooth admin) ---- */
    var progressTimer = null;
    function startProgress() {
        if (!progressBar) return;
        if (progressTimer) clearInterval(progressTimer);
        progressBar.style.opacity = '1';
        progressBar.style.width = '0%';
        // trigger reflow
        void progressBar.offsetWidth;
        progressBar.style.width = '28%';
        var cur = 28;
        progressTimer = setInterval(function () {
            // gentle auto increment, never reach 100 until finish
            var inc = Math.random() * (isSmoothPanel ? 9 : 7) + 2;
            cur = Math.min(cur + inc, 88);
            progressBar.style.width = cur + '%';
            if (cur >= 88) clearInterval(progressTimer);
        }, 380);
    }

    function finishProgress() {
        if (!progressBar) return;
        if (progressTimer) clearInterval(progressTimer);
        progressBar.style.width = '100%';
        setTimeout(function () {
            progressBar.style.opacity = '0';
            setTimeout(function () {
                progressBar.style.width = '0%';
            }, 400);
        }, 250);
    }

    // Finish progress on initial page load
    if (document.readyState === 'complete') {
        // slight delay for premium panel enter
        setTimeout(finishProgress, isSmoothPanel ? 180 : 80);
    } else {
        window.addEventListener('load', function () {
            setTimeout(finishProgress, isSmoothPanel ? 180 : 80);
        });
    }

    // Attach click listener on all internal links for instant smooth transition feel
    document.addEventListener('click', function (e) {
        var link = e.target.closest('a');
        if (!link) return;
        var href = link.getAttribute('href');
        var target = link.getAttribute('target');
        var isDownload = link.hasAttribute('download');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:') || target === '_blank' || isDownload) {
            return;
        }
        // Only for same-origin internal links - admin gets smoother feel
        var isSameOrigin = link.hostname === window.location.hostname || href.startsWith('/') || href.startsWith(window.location.origin);
        if (isSameOrigin) {
            // Don't trigger for hash-only navigation
            if (href.indexOf('#') !== -1 && href.split('#')[0] === window.location.pathname.split('?')[0]) return;
            startProgress();
        }
    });

    // Show progress on form submissions (admin operations feel responsive)
    document.addEventListener('submit', function () {
        startProgress();
    });

    document.addEventListener('DOMContentLoaded', function () {
        var nav = document.getElementById('main-nav') || document.getElementById('siteNav');
        var toTop = document.getElementById('toTop');

        /* ---- 2. Dynamic Navbar Blur & Elevation on Scroll - rAF throttled ---- */
        var ticking = false;
        function onScroll() {
            var y = window.scrollY || 0;
            if (nav) {
                if (y > 24) {
                    nav.classList.add('shadow-md', 'backdrop-blur-xl', 'bg-white/95');
                    nav.classList.remove('bg-white/80', 'bg-white/90');
                } else {
                    nav.classList.remove('shadow-md');
                    if (!nav.classList.contains('bg-white/90') && !nav.classList.contains('bg-white/95')) {
                        nav.classList.add('bg-white/90');
                    }
                }
            }
            if (toTop) {
                if (y > 420) {
                    toTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                    toTop.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
                } else {
                    toTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                    toTop.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                }
            }
            ticking = false;
        }
        function requestTick() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(onScroll);
            }
        }
        window.addEventListener('scroll', requestTick, { passive: true });
        onScroll();

        /* ---- 3. Back to Top Button Click (smooth) ---- */
        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            });
        }

        /* ---- 4. Smooth Scroll for Internal Anchor Links ---- */
        document.querySelectorAll('a[href^="#"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var id = link.getAttribute('href');
                if (id && id.length > 1) {
                    var target = document.querySelector(id);
                    if (target) {
                        e.preventDefault();
                        var headerOffset = (nav ? nav.offsetHeight : 0) + 16;
                        var elementPosition = target.getBoundingClientRect().top;
                        var offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: prefersReducedMotion ? 'auto' : 'smooth'
                        });
                    }
                }
            });
        });

        /* ---- 5. High-Performance Scroll Reveal Engine (admin smooth) ---- */
        var revealEls = document.querySelectorAll('[data-reveal]');

        // Reduced motion: immediately reveal
        if (prefersReducedMotion) {
            revealEls.forEach(function (el) {
                el.classList.add('revealed');
            });
        } else if ('IntersectionObserver' in window) {
            // Staff/Admin gets earlier trigger + larger margin for buttery scroll
            var ioOptions = isSmoothPanel
                ? { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
                : { threshold: 0.05, rootMargin: '100px 0px 50px 0px' };

            var revealIO = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var el = entry.target;
                        var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                        // If parent stagger group, compute index delay
                        if (!delay && el.parentElement && el.parentElement.hasAttribute('data-reveal-group')) {
                            var siblings = Array.from(el.parentElement.querySelectorAll(':scope > [data-reveal]'));
                            var idx = siblings.indexOf(el);
                            if (idx > 0) delay = idx * (isSmoothPanel ? 90 : 70);
                        }
                        if (delay > 0) {
                            el.style.transitionDelay = delay + 'ms';
                        }
                        requestAnimationFrame(function () {
                            el.classList.add('revealed');
                        });
                        observer.unobserve(el);
                    }
                });
            }, ioOptions);

            revealEls.forEach(function (el) {
                revealIO.observe(el);
            });

            // Auto-stagger: if admin grid has no explicit delays, stagger children sequentially
            document.querySelectorAll('[data-reveal-group]').forEach(function (group) {
                var children = group.querySelectorAll(':scope > [data-reveal]');
                children.forEach(function (child, i) {
                    if (!child.hasAttribute('data-reveal-delay')) {
                        child.style.setProperty('--reveal-delay', (i * (isSmoothPanel ? 90 : 70)) + 'ms');
                        // fallback via inline style if transitionDelay not set
                        if (!child.style.transitionDelay) child.style.transitionDelay = (i * (isSmoothPanel ? 90 : 70)) + 'ms';
                    }
                });
            });
        } else {
            revealEls.forEach(function (el) {
                el.classList.add('revealed');
            });
        }

        // Fallback: ensure elements already in viewport on load are revealed quickly (staff/admin first paint)
        // IntersectionObserver handles this, but force first-screen reveals without waiting for scroll
        if (!prefersReducedMotion && isSmoothPanel) {
            setTimeout(function () {
                document.querySelectorAll('[data-reveal]:not(.revealed)').forEach(function (el) {
                    var rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight * 0.95) {
                        el.classList.add('revealed');
                    }
                });
            }, 120);
        }

        /* ---- 6. Hero Background Load Effect ---- */
        var heroImg = document.getElementById('heroBgImg');
        if (heroImg) {
            function heroBgReady() {
                heroImg.classList.add('loaded');
            }
            if (heroImg.complete && heroImg.naturalWidth > 0) {
                heroBgReady();
            } else {
                heroImg.addEventListener('load', heroBgReady);
                heroImg.addEventListener('error', heroBgReady);
            }
        }
    });
})();
