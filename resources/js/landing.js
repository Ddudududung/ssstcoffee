/**
 * SSST Coffee landing — motion & interaction entry.
 * Loaded from resources/js/app.js (Vite).
 */
import { gsap, initSmoothScroll, refreshWhenSettled } from './landing/core';
import { initNav } from './landing/nav';
import { initHeroIntro, initHeroTilt, initHotspots } from './landing/hero';
import { initMenu } from './landing/menu';
import { initGallery } from './landing/gallery';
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
    const cleanupGallery = initGallery();
    initHeroIntro();
    initReveals();
    initScrollDriven();

    return () => {
        cleanupGallery?.();
        cleanupSmooth?.();
    };
});

/* Desktop only: pinned menu photo & drifts. */
motion.add('(prefers-reduced-motion: no-preference) and (min-width: 900px)', () => {
    return initDesktopScrollDriven();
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
