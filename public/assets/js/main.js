/* Yala Green Trails - Front-End Interactions */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var nav = document.getElementById('main-nav') || document.getElementById('siteNav');
        var toTop = document.getElementById('toTop');

        /* ---- Sticky nav shadow state ---- */
        function onScroll() {
            var y = window.scrollY || 0;
            if (nav) {
                if (y > 30) {
                    nav.classList.add('shadow-md');
                } else {
                    nav.classList.remove('shadow-md');
                }
            }
            if (toTop) {
                toTop.classList.toggle('opacity-100', y > 500);
                toTop.classList.toggle('pointer-events-auto', y > 500);
                toTop.classList.toggle('opacity-0', y <= 500);
                toTop.classList.toggle('pointer-events-none', y <= 500);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* ---- Header Mobile menu ---- */
        var burger = document.getElementById('navToggle');
        var menu = document.getElementById('mobileMenu');
        if (burger && menu) {
            burger.addEventListener('click', function () {
                var hidden = menu.classList.toggle('hidden');
                burger.setAttribute('aria-expanded', String(!hidden));
            });
            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    menu.classList.add('hidden');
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
            }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });
            revealEls.forEach(function (el) { revealIO.observe(el); });
        } else {
            revealEls.forEach(function (el) { el.classList.add('revealed'); });
        }

        /* ---- Hero background fade in ---- */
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
