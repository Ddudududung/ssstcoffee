/**
 * SSST Coffee landing — motion & interaction entry.
 * Loaded from resources/js/app.js (Vite).
 */
import { gsap, initSmoothScroll, refreshWhenSettled } from './landing/core';
import { initNav } from './landing/nav';
import { initHeroIntro, initHeroTilt, initHotspots } from './landing/hero';
import { initMenu } from './landing/menu';
import { initGallery, initGalleryPinned } from './landing/gallery';
import { initCart } from './landing/cart';
import { initReveals, initScrollDriven, initDesktopScrollDriven, initMerch, initOutlets } from './landing/sections';

/* Functional behaviour: works with or without reduced motion. */
initNav();
initHotspots();
initMenu();
initCart();
initMerch();
initOutlets();

/* Motion-only behaviour, reverted automatically when reduced motion is requested. */
const motion = gsap.matchMedia();

/* Smooth scroll + reveal + scrub animations on BOTH desktop & mobile. */
motion.add('(prefers-reduced-motion: no-preference)', () => {
    const cleanupSmooth = initSmoothScroll();
    initHeroIntro();
    initReveals();
    initScrollDriven();

    return () => {
        cleanupSmooth?.();
    };
});

/* Desktop only: scroll-pinned layered gallery deck + pinned menu photo & drifts. */
motion.add('(prefers-reduced-motion: no-preference) and (min-width: 900px)', () => {
    const cleanupGallery = initGalleryPinned();
    const cleanupDesktopScroll = initDesktopScrollDriven();

    return () => {
        cleanupDesktopScroll?.();
        cleanupGallery?.();
    };
});

/* Mobile only: smooth horizontal carousel (NO GSAP pin). */
motion.add('(prefers-reduced-motion: no-preference) and (max-width: 899px)', () => {
    return initGallery();
});

motion.add('(prefers-reduced-motion: reduce)', () => {
    return initGallery();
});

const hoverMotion = gsap.matchMedia();

hoverMotion.add(
    '(prefers-reduced-motion: no-preference) and (min-width: 900px) and (min-height: 521px) and (hover: hover) and (pointer: fine)',
    () => initHeroTilt(),
);

refreshWhenSettled();
