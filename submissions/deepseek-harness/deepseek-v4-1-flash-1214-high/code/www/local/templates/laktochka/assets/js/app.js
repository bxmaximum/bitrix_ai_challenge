(function () {
    'use strict';

    document.documentElement.classList.add('js');

    var header = document.getElementById('site-header');
    var toggle = document.getElementById('nav-toggle');
    var nav = document.getElementById('site-nav');
    var body = document.body;

    function closeNav() {
        if (!header || !toggle) {
            return;
        }
        header.classList.remove('is-nav-open');
        body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Открыть меню');
    }

    function openNav() {
        if (!header || !toggle) {
            return;
        }
        header.classList.add('is-nav-open');
        body.classList.add('nav-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Закрыть меню');
        var firstLink = nav && nav.querySelector('a');
        if (firstLink) {
            firstLink.focus();
        }
    }

    if (header) {
        var ticking = false;
        function updateHeader() {
            ticking = false;
            header.classList.toggle('is-scrolled', window.scrollY > 40);
        }
        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateHeader);
            }
        }, { passive: true });
        updateHeader();
    }

    if (toggle && header) {
        toggle.addEventListener('click', function () {
            if (header.classList.contains('is-nav-open')) {
                closeNav();
            } else {
                openNav();
            }
        });
    }

    if (nav) {
        nav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                closeNav();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (header && header.classList.contains('is-nav-open')) {
                closeNav();
                if (toggle) {
                    toggle.focus();
                }
            }
        }
    });

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var revealItems = document.querySelectorAll('.reveal');
    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    }

    function scrollRail(targetId, direction) {
        var rail = document.getElementById(targetId);
        if (!rail) {
            return;
        }
        var firstCard = rail.querySelector('article');
        var distance = firstCard ? firstCard.getBoundingClientRect().width + 24 : rail.clientWidth * 0.8;
        rail.scrollBy({ left: direction * distance, behavior: reducedMotion ? 'auto' : 'smooth' });
    }

    document.querySelectorAll('[data-carousel-prev], [data-carousel-next]').forEach(function (button) {
        button.addEventListener('click', function () {
            var isPrev = button.hasAttribute('data-carousel-prev');
            var targetId = button.getAttribute(isPrev ? 'data-carousel-prev' : 'data-carousel-next');
            scrollRail(targetId, isPrev ? -1 : 1);
        });
    });
})();
