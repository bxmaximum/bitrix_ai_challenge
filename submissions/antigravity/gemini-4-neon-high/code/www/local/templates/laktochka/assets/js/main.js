(() => {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Header light/dark state inversion on scroll past hero
    const header = document.getElementById('header');
    const hero = document.getElementById('intro');
    if (header && hero) {
        const updateHeader = () => {
            const heroBottom = hero.getBoundingClientRect().bottom;
            header.classList.toggle('is--white', heroBottom > 80);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
        window.addEventListener('resize', updateHeader, { passive: true });
    }

    // 2. Full-viewport mobile drawer
    const drawer = document.getElementById('mobile-drawer');
    const openBtn = document.querySelector('[data-menu-toggle]');
    const closeBtn = document.querySelector('[data-menu-close]');
    const drawerLinks = document.querySelectorAll('[data-menu-link]');

    const setDrawerOpen = (open) => {
        if (!drawer || !openBtn) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
        if (open) {
            closeBtn?.focus();
        } else {
            openBtn.focus();
        }
    };

    openBtn?.addEventListener('click', () => setDrawerOpen(true));
    closeBtn?.addEventListener('click', () => setDrawerOpen(false));
    drawerLinks.forEach((link) => {
        link.addEventListener('click', () => setDrawerOpen(false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer?.classList.contains('is-open')) {
            setDrawerOpen(false);
        }
    });

    // 3. Scroll reveal animations (mask line slide-up + soft fade)
    const revealTargets = document.querySelectorAll('[data-reveal]');
    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealTargets.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.14, rootMargin: '0px 0px -40px 0px' }
        );
        revealTargets.forEach((el) => observer.observe(el));
    }

    // 4. Subtle vertical scroll parallax (disabled under prefers-reduced-motion)
    const parallaxEls = document.querySelectorAll('[data-parallax]');
    if (!reducedMotion && parallaxEls.length > 0) {
        let ticking = false;
        const applyParallax = () => {
            ticking = false;
            const vh = window.innerHeight || 900;
            parallaxEls.forEach((el) => {
                const factor = parseFloat(el.getAttribute('data-parallax') || '0.1');
                const rect = el.parentElement ? el.parentElement.getBoundingClientRect() : el.getBoundingClientRect();
                if (rect.bottom < -120 || rect.top > vh + 120) return;
                const progress = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                const shift = Math.max(-48, Math.min(48, progress * factor * -180));
                el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0)`;
            });
        };
        const onScroll = () => {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(applyParallax);
            }
        };
        applyParallax();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // 5. Quick-select service or master from landing cards -> scroll to #booking
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-pick-service], [data-pick-master]');
        if (!trigger) return;

        const serviceId = trigger.getAttribute('data-pick-service');
        const masterId = trigger.getAttribute('data-pick-master');

        window.dispatchEvent(
            new CustomEvent('bxmax:booking:preselect', {
                detail: {
                    serviceId: serviceId ? parseInt(serviceId, 10) : null,
                    masterId: masterId ? parseInt(masterId, 10) : null,
                },
            })
        );
    });
})();
