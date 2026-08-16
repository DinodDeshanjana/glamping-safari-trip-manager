/* Sri Lanka Yala Safari - front-end interactions */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var body = document.body;
        var isLanding = body.classList.contains('is-landing');
        var nav = document.getElementById('siteNav');
        var toTop = document.getElementById('toTop');

        /* ---- Sticky nav state ---- */
        function onScroll() {
            var y = window.scrollY || 0;
            if (nav) {
                if (isLanding) {
                    nav.classList.toggle('scrolled', y > 48);
                }
            }
            if (toTop) {
                toTop.classList.toggle('show', y > 640);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* ---- Mobile menu ---- */
        var burger = document.getElementById('navToggle');
        var menu = document.getElementById('mobileMenu');
        if (burger && menu) {
            burger.addEventListener('click', function () {
                var hidden = menu.classList.toggle('hidden');
                burger.setAttribute('aria-expanded', String(!hidden));
                burger.classList.toggle('active');
            });
            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.add('hidden');
                    burger.classList.remove('active');
                });
            });
        }

        /* ---- Back to top ---- */
        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        /* ---- Smooth scroll for in-page anchors ---- */
        document.querySelectorAll('a[href^="#"]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var id = link.getAttribute('href');
                if (id && id.length > 1) {
                    var target = document.querySelector(id);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });

        /* ---- Scroll reveal ---- */
        var revealEls = document.querySelectorAll('[data-reveal]');
        if ('IntersectionObserver' in window) {
            var revealIO = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var el = entry.target;
                        var delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
                        el.style.transitionDelay = delay + 'ms';
                        el.classList.add('revealed');
                        revealIO.unobserve(el);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });
            revealEls.forEach(function (el) { revealIO.observe(el); });
        } else {
            revealEls.forEach(function (el) { el.classList.add('revealed'); });
        }

        /* ---- Animated counters ---- */
        var counters = document.querySelectorAll('[data-count]');
        if ('IntersectionObserver' in window && counters.length) {
            var countIO = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    var el = entry.target;
                    var target = parseFloat(el.getAttribute('data-count')) || 0;
                    var suffix = el.getAttribute('data-suffix') || '';
                    var duration = 1600;
                    var start = null;
                    function tick(now) {
                        if (start === null) { start = now; }
                        var p = Math.min((now - start) / duration, 1);
                        var eased = 1 - Math.pow(1 - p, 3);
                        var value = Math.round(target * eased);
                        el.textContent = value.toLocaleString('en-US') + suffix;
                        if (p < 1) {
                            requestAnimationFrame(tick);
                        }
                    }
                    requestAnimationFrame(tick);
                    countIO.unobserve(el);
                });
            }, { threshold: 0.5 });
            counters.forEach(function (el) { countIO.observe(el); });
        }

        /* ---- Hero background fade + settle ---- */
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

        /* ---- Hero parallax ---- */
        var heroBg = document.getElementById('heroBg');
        if (heroBg) {
            window.addEventListener('scroll', function () {
                heroBg.style.transform = 'translate3d(0,' + (window.scrollY * 0.28).toFixed(1) + 'px,0)';
            }, { passive: true });
        }

        /* ---- Tilt effect on experience cards (subtle) ---- */
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('[data-tilt]').forEach(function (card) {
                card.addEventListener('mousemove', function (e) {
                    var rect = card.getBoundingClientRect();
                    var x = (e.clientX - rect.left) / rect.width - 0.5;
                    var y = (e.clientY - rect.top) / rect.height - 0.5;
                    card.style.transform = 'perspective(900px) rotateY(' + (x * 6).toFixed(2) + 'deg) rotateX(' + (-y * 6).toFixed(2) + 'deg) translateY(-4px)';
                });
                card.addEventListener('mouseleave', function () {
                    card.style.transform = '';
                });
            });
        }
    });
})();
