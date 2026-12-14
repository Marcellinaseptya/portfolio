(() => {
    const root = document.documentElement;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('.scroll-progress span');
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.querySelector('.nav-links');

    root.classList.add('js-motion');

    // Scroll reveal with a graceful fallback for older browsers.
    const revealItems = document.querySelectorAll('.reveal');
    if (!reducedMotion && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

        revealItems.forEach((item) => revealObserver.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    // Compact glass navigation and a page reading progress line.
    let scrollQueued = false;
    const updateScrollState = () => {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const amount = scrollable > 0 ? window.scrollY / scrollable : 0;

        header?.classList.toggle('is-scrolled', window.scrollY > 24);
        progress?.style.setProperty('transform', `scaleX(${Math.min(1, Math.max(0, amount))})`);
        scrollQueued = false;
    };

    window.addEventListener('scroll', () => {
        if (!scrollQueued) {
            window.requestAnimationFrame(updateScrollState);
            scrollQueued = true;
        }
    }, { passive: true });
    updateScrollState();

    // Accessible mobile menu.
    const closeMenu = () => {
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'Buka navigasi');
        navigation?.classList.remove('is-open');
    };

    toggle?.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Buka navigasi' : 'Tutup navigasi');
        navigation?.classList.toggle('is-open', !isOpen);
    });

    navigation?.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;

            event.preventDefault();
            target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
            closeMenu();
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    document.addEventListener('click', (event) => {
        if (navigation?.classList.contains('is-open') && !event.target.closest('.nav-shell')) closeMenu();
    });

    // Highlight the section currently in view.
    const sectionLinks = [...document.querySelectorAll('.nav-links a[href^="#"]')];
    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                sectionLinks.forEach((link) => {
                    link.classList.toggle('active', link.getAttribute('href') === `#${entry.target.id}`);
                });
            });
        }, { rootMargin: '-35% 0px -55% 0px' });

        document.querySelectorAll('main section[id]').forEach((section) => sectionObserver.observe(section));
    }

    // A subtle cursor glow and restrained card tilt on pointer devices.
    if (!reducedMotion && window.matchMedia('(pointer: fine)').matches) {
        let pointerQueued = false;
        let pointerX = 0;
        let pointerY = 0;

        window.addEventListener('pointermove', (event) => {
            pointerX = event.clientX;
            pointerY = event.clientY;
            if (pointerQueued) return;

            window.requestAnimationFrame(() => {
                root.style.setProperty('--pointer-x', `${pointerX}px`);
                root.style.setProperty('--pointer-y', `${pointerY}px`);
                pointerQueued = false;
            });
            pointerQueued = true;
        }, { passive: true });

        document.querySelectorAll('[data-tilt]').forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const bounds = card.getBoundingClientRect();
                const x = (event.clientX - bounds.left) / bounds.width - 0.5;
                const y = (event.clientY - bounds.top) / bounds.height - 0.5;
                card.style.setProperty('--tilt-x', `${-y * 2.2}deg`);
                card.style.setProperty('--tilt-y', `${x * 2.2}deg`);
            });

            card.addEventListener('pointerleave', () => {
                card.style.setProperty('--tilt-x', '0deg');
                card.style.setProperty('--tilt-y', '0deg');
            });
        });
    }
})();
