import './bootstrap';

// Import our custom CSS
import '../css/app.css'

// Import only the Bootstrap Modal component needed for footer dialogs
import 'bootstrap/js/dist/modal';

import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

import gsap from 'gsap'
import { ScrollTrigger } from "gsap/ScrollTrigger";

const mainEl = document.querySelector('main');
const page = mainEl ? mainEl.dataset.page : '';
const hamburger = document.querySelector('#nav-icon');
const navEl = document.querySelector('nav');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let open = false;

gsap.registerPlugin(ScrollTrigger)

const setMenuOpen = (nextOpen) => {
    open = nextOpen;
    if (!hamburger || !navEl) return;

    hamburger.classList.toggle('open', open);
    hamburger.setAttribute('aria-expanded', open ? 'true' : 'false');
    hamburger.setAttribute('aria-label', open ? 'Chiudi il menu di navigazione' : 'Apri il menu di navigazione');
    navEl.setAttribute('aria-hidden', open ? 'false' : 'true');
    navEl.inert = !open;

    const animDur = prefersReducedMotion ? 0 : 0.55;
    if (open) {
        gsap.to('nav', { x: '-100vw', duration: animDur, ease: 'power3.out' });
        if (!prefersReducedMotion) {
            gsap.fromTo(
                'nav .navbar-link',
                { opacity: 0, y: 22 },
                { opacity: 1, y: 0, duration: 0.4, stagger: 0.06, delay: 0.15, ease: 'power2.out' }
            );
        } else {
            gsap.set('nav .navbar-link', { opacity: 1, y: 0 });
        }
        const firstLink = navEl.querySelector('.navbar-link');
        if (firstLink) {
            setTimeout(() => firstLink.focus({ preventScroll: true }), prefersReducedMotion ? 0 : 120);
        }
    } else {
        gsap.to('nav', { x: '0vw', duration: animDur, ease: 'power3.inOut' });
    }
};

if (hamburger) {
    hamburger.addEventListener('click', () => setMenuOpen(!open));
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && open) {
        setMenuOpen(false);
        if (hamburger) hamburger.focus();
    }
});

/**
 * Gestisce snap nativo (via CSS scroll-snap), indicatori laterali
 * e animazioni fluide di ingresso con IntersectionObserver + GSAP (senza scrub/pin).
 */
function setupSnapSections({ pageName }) {
    document.documentElement.classList.add('snap-page');

    const sections = Array.from(document.querySelectorAll('main > section'));
    const footer = document.querySelector('footer');
    const isHome = pageName === 'home';

    // Indicatori laterali
    const dotsContainer = document.createElement('div');
    dotsContainer.className = 'section-dots d-none d-md-flex';
    dotsContainer.setAttribute('role', 'navigation');
    dotsContainer.setAttribute('aria-label', 'Navigazione sezioni');
    const dots = sections.map((sec, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'section-dot' + (idx === 0 ? ' active' : '');
        btn.setAttribute('aria-label', `Vai alla sezione ${idx + 1}`);
        if (idx === 0) btn.setAttribute('aria-current', 'true');
        btn.addEventListener('click', () => {
            sec.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
        });
        dotsContainer.appendChild(btn);
        return btn;
    });
    document.body.appendChild(dotsContainer);

    // Prepara stato iniziale delle card (tranne la sezione 1 che è subito visibile)
    sections.forEach((sec, idx) => {
        if (idx === 0) return;
        const card = sec.querySelector('.section-card, .timeline-card');
        if (card) {
            gsap.set(card, { opacity: 0, y: 28, scale: 0.98 });
        }
    });

    if (isHome) {
        gsap.set('.nav-logo', { opacity: 0 });
    }

    const animateIn = (sec) => {
        if (isHome && sec === sections[0]) {
            gsap.to(sec.querySelectorAll('.logo, .logo-text, .doc-image'), {
                opacity: 1,
                y: 0,
                duration: 0.45,
                ease: 'power2.out',
                overwrite: 'auto',
            });
            return;
        }
        const card = sec.querySelector('.section-card, .timeline-card');
        if (card) {
            gsap.to(card, {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 0.55,
                ease: 'power3.out',
                overwrite: 'auto',
            });
        }
    };

    const animateOut = (sec) => {
        if (isHome && sec === sections[0]) {
            gsap.to(sec.querySelectorAll('.logo, .logo-text, .doc-image'), {
                opacity: 0,
                y: -16,
                duration: 0.3,
                ease: 'power2.in',
                overwrite: 'auto',
            });
            return;
        }
        const card = sec.querySelector('.section-card, .timeline-card');
        if (card) {
            gsap.to(card, {
                opacity: 0,
                y: 20,
                scale: 0.98,
                duration: 0.3,
                ease: 'power2.in',
                overwrite: 'auto',
            });
        }
    };

    const setActiveIndex = (activeIdx) => {
        dots.forEach((d, idx) => {
            const isActive = idx === activeIdx;
            d.classList.toggle('active', isActive);
            if (isActive) {
                d.setAttribute('aria-current', 'true');
            } else {
                d.removeAttribute('aria-current');
            }
        });

        if (isHome) {
            const btnFooter = document.querySelector('.btn-footer');
            if (btnFooter) {
                btnFooter.classList.toggle('is-visible', activeIdx >= 1 && activeIdx < sections.length);
            }
            const homeFoot = document.getElementById('home-foot-3d');
            if (homeFoot) {
                homeFoot.classList.toggle('is-visible', activeIdx >= 1 && activeIdx < sections.length);
            }
            gsap.to('.nav-logo', {
                opacity: activeIdx === 0 ? 0 : 1,
                duration: 0.3,
                overwrite: 'auto',
            });
        } else {
            const mouseEl = document.querySelector('.mouse-container');
            if (mouseEl) {
                gsap.to(mouseEl, {
                    opacity: activeIdx >= sections.length - 1 ? 0 : 1,
                    duration: 0.3,
                    overwrite: 'auto',
                });
            }
        }
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.target === footer) {
                    if (entry.isIntersecting) {
                        const btnFooter = document.querySelector('.btn-footer');
                        if (btnFooter) btnFooter.classList.remove('is-visible');
                        const homeFoot = document.getElementById('home-foot-3d');
                        if (homeFoot) homeFoot.classList.remove('is-visible');
                        const mouseEl = document.querySelector('.mouse-container');
                        if (mouseEl) gsap.to(mouseEl, { opacity: 0, duration: 0.25, overwrite: 'auto' });
                    }
                    return;
                }

                const idx = sections.indexOf(entry.target);
                if (idx === -1) return;

                if (entry.isIntersecting) {
                    setActiveIndex(idx);
                    if (idx > 0 || isHome) animateIn(entry.target);
                } else if (idx > 0 || isHome) {
                    animateOut(entry.target);
                }
            });
        },
        { threshold: 0.45 }
    );

    sections.forEach((sec) => observer.observe(sec));
    if (footer) observer.observe(footer);
}


const initApp = () => {
    const loaderEl = document.querySelector('.loader');
    if (loaderEl) loaderEl.classList.add('d-none');

    if (page == 'patologie') {
        import('./foot3d')
            .then(({ initFoot3D }) => initFoot3D())
            .catch(() => {
                const loadingEl = document.getElementById('foot-3d-loading');
                if (loadingEl) loadingEl.classList.add('d-none');
            });
    }

    if (page == 'home' || page == 'chi-sono') {
        setupSnapSections({ pageName: page });
    }

    if (page == 'home') {
        let home3DStarted = false;
        const startHome3D = () => {
            if (home3DStarted) return;
            home3DStarted = true;
            window.removeEventListener('scroll', onFirstInteract);
            window.removeEventListener('wheel', onFirstInteract);
            window.removeEventListener('touchmove', onFirstInteract);
            import('./foot3d')
                .then(({ initHomeFoot3D }) => initHomeFoot3D())
                .catch(() => {});
        };

        const onFirstInteract = () => startHome3D();

        if (window.scrollY > 20) {
            startHome3D();
        } else {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) startHome3D();
            }, { passive: true });
            window.addEventListener('wheel', onFirstInteract, { passive: true, once: true });
            window.addEventListener('touchmove', onFirstInteract, { passive: true, once: true });
            document.addEventListener('click', (e) => {
                if (e.target.closest('.section-dot')) startHome3D();
            });
        }
    }

    if (page == 'lo-studio') {
        const images = Array.from(document.querySelectorAll('.img-studio'));
        if (images.length > 0) {
            gsap.set(images, { opacity: 0, zIndex: 0 });
            gsap.set(images[0], { opacity: 1, zIndex: 1 });
        }
        if (images.length > 1 && !prefersReducedMotion) {
            let current = 0;

            const nextSlide = () => {
                const next = (current + 1) % images.length;
                const prevEl = images[current];
                const nextEl = images[next];

                gsap.set(nextEl, { zIndex: 2, opacity: 0 });
                gsap.to(nextEl, {
                    opacity: 1,
                    duration: 1.1,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        gsap.set(prevEl, { opacity: 0, zIndex: 0 });
                        gsap.set(nextEl, { zIndex: 1 });
                        current = next;
                        gsap.delayedCall(3.0, nextSlide);
                    },
                });
            };

            gsap.delayedCall(3.0, nextSlide);
        }
    }

    if (page == 'patologie-show') {
        const items = Array.from(document.querySelectorAll('.accordion1 button'));

        function toggleAccordion() {
            const itemToggle = this.getAttribute('aria-expanded');
            items.forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
            if (itemToggle == 'false') {
                this.setAttribute('aria-expanded', 'true');
            }
        }

        items.forEach((item) => item.addEventListener('click', toggleAccordion));

        const activePill = document.querySelector('.pathology-pill.active');
        if (activePill) {
            activePill.scrollIntoView({ inline: 'center', block: 'nearest' });
        }

        import('./foot3d')
            .then(({ initFoot3D }) => initFoot3D({ mode: 'detail' }))
            .catch(() => {
                const loadingEl = document.getElementById('foot-3d-loading');
                if (loadingEl) loadingEl.classList.add('d-none');
            });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
