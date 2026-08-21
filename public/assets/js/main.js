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
    var isLanding = document.body.classList.contains('is-landing');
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

        /* ---- Landing Hero Premium Staged Entrance (subtle, coordinated & cinematic) ---- */
        if (isLanding) {
            if (prefersReducedMotion) {
                document.querySelectorAll('.hero-shell, .hero-badge, .hero-title-line, .hero-sub, .hero-pill, .hero-bar, .hero-trust, .hero-overlay').forEach(function(el){
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                    el.style.filter = 'none';
                });
                var hsR = document.querySelector('.hero-shell');
                if (hsR) hsR.classList.add('hero-ready');
                var navR = document.getElementById('main-nav');
                if (navR) navR.classList.add('nav-items-revealed');
                var barR = document.querySelector('.hero-bar');
                if (barR) barR.classList.add('hero-items-revealed');
            } else {
                var shell = document.querySelector('.hero-shell');
                var overlays = document.querySelectorAll('.hero-overlay');
                var navEl = document.getElementById('main-nav');
                var badge = document.querySelector('.hero-badge');
                var titleLine1 = document.querySelector('.hero-title-line-1');
                var titleLine2 = document.querySelector('.hero-title-line-2');
                var sub = document.querySelector('.hero-sub');
                var pills = document.querySelectorAll('.hero-pill');
                var bar = document.querySelector('.hero-bar');
                var trust = document.querySelector('.hero-trust');

                // Staged Timeline Execution matching user spec
                requestAnimationFrame(function () {
                    // 0ms: Hero shell & background start
                    if (shell) shell.classList.add('hero-ready');

                    // 120ms: Overlay begins subtle fade
                    setTimeout(function () {
                        overlays.forEach(function (ov) { ov.classList.add('overlay-revealed'); });
                    }, 120);

                    // 160ms: Navbar items begin staggered reveal
                    setTimeout(function () {
                        if (navEl) navEl.classList.add('nav-items-revealed');
                    }, 160);

                    // 350ms: Hero badge appears
                    setTimeout(function () {
                        if (badge) badge.classList.add('hero-revealed');
                    }, 350);

                    // 520ms: Heading Line 1 appears ("Experience Yala's")
                    setTimeout(function () {
                        if (titleLine1) titleLine1.classList.add('hero-revealed');
                    }, 520);

                    // 680ms: Heading Line 2 appears ("Wild Luxury Glamping")
                    setTimeout(function () {
                        if (titleLine2) titleLine2.classList.add('hero-revealed');
                    }, 680);

                    // 800ms: Hero description appears
                    setTimeout(function () {
                        if (sub) sub.classList.add('hero-revealed');
                    }, 800);

                    // 950ms: Feature pills appear (staggered ~110ms)
                    pills.forEach(function (p, i) {
                        setTimeout(function () {
                            p.classList.add('hero-revealed');
                        }, 950 + (i * 110));
                    });

                    // 1150ms: Booking bar rises into view
                    setTimeout(function () {
                        if (bar) bar.classList.add('hero-revealed');
                    }, 1150);

                    // 1350ms: Booking bar internal items appear
                    setTimeout(function () {
                        if (bar) bar.classList.add('hero-items-revealed');
                    }, 1350);

                    // 1550ms: Trust text appears
                    setTimeout(function () {
                        if (trust) trust.classList.add('hero-revealed');
                    }, 1550);
                });
            }
        }

        /* ---- Premium Count-up for stats ---- */
        if (!prefersReducedMotion) {
            var countEls = document.querySelectorAll('[data-count]');
            if (countEls.length && 'IntersectionObserver' in window) {
                var countIO = new IntersectionObserver(function(entries, obs){
                    entries.forEach(function(entry){
                        if (entry.isIntersecting) {
                            var el = entry.target;
                            var target = parseInt(el.getAttribute('data-count'), 10);
                            var suffix = el.textContent.replace(/[0-9]/g,'') || '+';
                            if (isNaN(target)) { obs.unobserve(el); return; }
                            var start = 0;
                            var duration = 900;
                            var startTime = null;
                            function step(ts){
                                if (!startTime) startTime = ts;
                                var p = Math.min((ts - startTime)/duration, 1);
                                var eased = 1 - Math.pow(1 - p, 3);
                                el.textContent = Math.round(eased * target) + suffix;
                                if (p < 1) requestAnimationFrame(step);
                            }
                            requestAnimationFrame(step);
                            obs.unobserve(el);
                        }
                    });
                }, { threshold: 0.6 });
                countEls.forEach(function(c){ countIO.observe(c); });
            }
        }

        /* ---- 2. Dynamic Navbar Blur & Elevation on Scroll - rAF throttled ---- */
        var ticking = false;
        function onScroll() {
            var y = window.scrollY || 0;
            if (nav) {
                if (y > 24) {
                    nav.classList.add('shadow-md', 'backdrop-blur-xl', 'bg-white/95', 'header-scrolled');
                    nav.classList.remove('bg-white/80', 'bg-white/90');
                } else {
                    nav.classList.remove('shadow-md', 'header-scrolled');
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
            // Landing gets premium early trigger with blur-aware timing
            var ioOptions;
            if (isLanding) {
                ioOptions = { threshold: 0.12, rootMargin: '0px 0px -60px 0px' };
            } else if (isSmoothPanel) {
                ioOptions = { threshold: 0.08, rootMargin: '0px 0px -40px 0px' };
            } else {
                ioOptions = { threshold: 0.05, rootMargin: '100px 0px 50px 0px' };
            }

            var revealIO = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var el = entry.target;
                        var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                        // Landing uses longer stagger for premium cascade
                        var staggerStep = isLanding ? 110 : (isSmoothPanel ? 90 : 70);
                        // If parent stagger group, compute index delay
                        if (!delay && el.parentElement && el.parentElement.hasAttribute('data-reveal-group')) {
                            var siblings = Array.from(el.parentElement.querySelectorAll(':scope > [data-reveal]'));
                            var idx = siblings.indexOf(el);
                            if (idx > 0) delay = idx * staggerStep;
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
                var step = isLanding ? 110 : (isSmoothPanel ? 90 : 70);
                children.forEach(function (child, i) {
                    if (!child.hasAttribute('data-reveal-delay')) {
                        child.style.setProperty('--reveal-delay', (i * step) + 'ms');
                        // fallback via inline style if transitionDelay not set
                        if (!child.style.transitionDelay) child.style.transitionDelay = (i * step) + 'ms';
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

        /* ---- 6. Hero Background + Generic Image Loading (fix black border flash on scroll) ---- */
        var heroImg = document.getElementById('heroBgImg');
        if (heroImg) {
            function heroBgReady() {
                heroImg.classList.add('loaded');
                // also ensure parent hero-shell no longer shows placeholder shimmer
                var heroWrap = heroImg.closest('.hero-shell');
                if (heroWrap) heroWrap.classList.remove('is-loading');
                // Seamlessly activate subtle continuous ambient breathing after initial entrance
                if (!prefersReducedMotion) {
                    setTimeout(function () {
                        heroImg.classList.add('ambient-ready');
                    }, 1500);
                }
            }
            if (heroImg.complete && heroImg.naturalWidth > 0) {
                heroBgReady();
            } else {
                heroImg.addEventListener('load', heroBgReady);
                heroImg.addEventListener('error', heroBgReady);
            }
            // If cached but opacity still 0 (scroll up/down reflow), force loaded within 1.2s
            setTimeout(function(){ if (!heroImg.classList.contains('loaded')) heroBgReady(); }, 1200);
        }
        // Generic media images - warm placeholder fade, prevents black flash when scrolling up/down
        var mediaImgs = document.querySelectorAll('.media-img');
        mediaImgs.forEach(function(img){
            function markLoaded(){
                img.classList.add('img-loaded');
                var wrap = img.closest('.media-wrap');
                if (wrap) wrap.classList.remove('is-loading');
            }
            // If already cached/complete, reveal immediately (next frame to allow transition)
            if (img.complete && img.naturalWidth > 0) {
                requestAnimationFrame(markLoaded);
            } else {
                img.addEventListener('load', markLoaded, { once: true });
                img.addEventListener('error', function(){
                    // on error, remove shimmer and show broken placeholder gracefully
                    markLoaded();
                    img.style.opacity = '0.35';
                }, { once: true });
            }
            // Safety timeout - if load event stalls, still fade in to avoid permanent placeholder
            setTimeout(function(){
                if (!img.classList.contains('img-loaded')) markLoaded();
            }, 2500);
        });
        // Handle images without media-wrap class (external unsplash) - add fade on load too
        document.querySelectorAll('img:not(.media-img):not(.hero-bg-img)').forEach(function(img){
            if (img.closest('.media-wrap')) return;
            // Add subtle fade for non-media images that are inside aspect containers
            if (img.parentElement && img.parentElement.classList.contains('aspect-[4/3]')) {
                img.style.transition = 'opacity 0.6s ease';
                if (img.complete && img.naturalWidth > 0) {
                    img.style.opacity = '1';
                } else {
                    img.style.opacity = '0';
                    img.addEventListener('load', function(){ img.style.opacity = '1'; }, { once: true });
                    img.addEventListener('error', function(){ img.style.opacity = '1'; }, { once: true });
                }
            }
        });
    });
})();
