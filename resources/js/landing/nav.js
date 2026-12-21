/**
 * Navigation: scrolled state, reading progress, active section,
 * mobile sheet (focus-trapped, inert when closed) and smooth anchor scrolling.
 */
import { gsap, ScrollTrigger, isReduced, dur, navHeight, scrollToHash, scrollToY, setScrollPaused } from './core';

export function initNav() {
    const nav = document.querySelector('[data-nav]');
    const progress = document.querySelector('[data-nav-progress]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const sheet = document.querySelector('[data-nav-sheet]');
    const root = document.documentElement;

    /* Reading progress + solid nav after the hero starts scrolling. */
    ScrollTrigger.create({
        start: 0,
        end: 'max',
        onUpdate: (self) => {
            nav?.classList.toggle('is-scrolled', self.scroll() > 24);
            if (progress) progress.style.transform = `scaleX(${self.progress})`;
        },
    });

    /* Active link. The probe line sits at 55% of the viewport. */
    const links = Array.from(document.querySelectorAll('[data-nav-link]'));
    const linkByHash = new Map(links.map((link) => [link.getAttribute('href'), link]));

    const setActive = (hash) => {
        links.forEach((link) => {
            const on = link === linkByHash.get(hash);
            link.classList.toggle('is-active', on);
            if (on) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };

    if (links.length) setActive('#hero');

    ['#hero', '#menu', '#merch', '#gallery', '#cerita', '#outlet', '#about'].forEach((hash) => {
        const section = hash === '#hero' ? document.getElementById('hero') : document.querySelector(hash);
        if (!section || !linkByHash.has(hash)) return;
        ScrollTrigger.create({
            trigger: section,
            start: 'top 55%',
            end: 'bottom 55%',
            onToggle: (self) => {
                if (self.isActive) setActive(hash);
            },
        });
    });

    /* ── Mobile sheet ── */
    let sheetOpen = false;
    let sheetTween = null;
    let lastFocus = null;

    const sheetFocusables = () => Array.from(sheet?.querySelectorAll('a[href], button:not([disabled])') ?? []);

    const openSheet = () => {
        if (!sheet || !toggle || sheetOpen) return;
        sheetOpen = true;
        lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : toggle;

        sheet.inert = false;
        sheet.removeAttribute('inert');
        sheet.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu');
        document.body.classList.add('nav-open');
        root.classList.add('is-locked');
        setScrollPaused(true);

        sheetTween?.kill();
        sheetTween = gsap.timeline();
        sheetTween.set(sheet, { autoAlpha: 1 });

        const linksInSheet = sheet.querySelectorAll('.nav-sheet__link');
        const foot = sheet.querySelector('.nav-sheet__foot');
        if (isReduced()) {
            gsap.set([...linksInSheet, foot].filter(Boolean), { clearProps: 'all' });
        } else {
            sheetTween
                .fromTo(linksInSheet, { y: 28, autoAlpha: 0 }, {
                    y: 0, autoAlpha: 1, duration: 0.55, stagger: 0.055, clearProps: 'transform,opacity,visibility',
                }, 0.06)
                .fromTo(foot, { y: 16, autoAlpha: 0 }, {
                    y: 0, autoAlpha: 1, duration: 0.45, clearProps: 'transform,opacity,visibility',
                }, 0.22);
        }

        gsap.delayedCall(dur(0.1), () => {
            const first = linksInSheet[0];
            if (sheetOpen && first) first.focus({ preventScroll: true });
        });
    };

    const closeSheet = (returnFocus = true) => {
        if (!sheet || !toggle || !sheetOpen) return;
        sheetOpen = false;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');
        document.body.classList.remove('nav-open');
        root.classList.remove('is-locked');
        setScrollPaused(false);

        sheetTween?.kill();
        sheetTween = gsap.to(sheet, {
            autoAlpha: 0,
            duration: dur(0.28),
            ease: 'ssst',
            overwrite: true,
            onComplete: () => {
                if (sheetOpen) return;
                sheet.inert = true;
                sheet.setAttribute('inert', '');
                sheet.setAttribute('aria-hidden', 'true');
            },
        });

        if (returnFocus) {
            const focusTarget = lastFocus && document.contains(lastFocus) ? lastFocus : toggle;
            focusTarget.focus({ preventScroll: true });
        }
    };

    toggle?.addEventListener('click', () => (sheetOpen ? closeSheet() : openSheet()));

    sheet?.addEventListener('click', (event) => {
        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link) return;
        closeSheet(false);
    });

    document.addEventListener('keydown', (event) => {
        if (!sheetOpen) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeSheet();
            return;
        }

        if (event.key !== 'Tab') return;

        const focusables = [toggle, ...sheetFocusables()].filter(Boolean);
        if (!focusables.length) return;

        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        const active = document.activeElement;

        /* Focus lives either on the toggle or inside the sheet. */
        if (!sheet.contains(active) && active !== toggle) {
            event.preventDefault();
            first.focus({ preventScroll: true });
            return;
        }
        if (event.shiftKey) {
            if (active === first || active === toggle) {
                event.preventDefault();
                last.focus({ preventScroll: true });
            }
        } else if (active === last) {
            event.preventDefault();
            toggle.focus({ preventScroll: true });
        }
    });

    /* Close the sheet when the viewport grows past the mobile nav. */
    const desktopQuery = window.matchMedia('(min-width: 900px)');
    desktopQuery.addEventListener?.('change', (event) => {
        if (event.matches && sheetOpen) closeSheet(false);
    });

    /* ── Anchor links (nav, sheet, hero buttons, footer) ── */
    document.addEventListener('click', (event) => {
        const anchor = event.target instanceof Element ? event.target.closest('a[href^="#"]') : null;
        if (!anchor) return;

        const hash = anchor.getAttribute('href');
        if (!hash || hash.length < 2 || !document.querySelector(hash)) return;

        event.preventDefault();
        if (sheetOpen) closeSheet(false);
        scrollToHash(hash);
    });

    /* Expose for other modules that move focus to an anchor. */
    window.addEventListener('ssst:close-sheet', () => closeSheet(false));

    return { navHeight, scrollToY };
}
