/**
 * SSST Coffee — shared motion setup (GSAP + ScrollTrigger + ScrollSmoother).
 *
 * One easing curve everywhere: cubic-bezier(0.22, 1, 0.36, 1) -> CustomEase "ssst".
 * Motion is additive: without JS, or with prefers-reduced-motion, every section,
 * photo and control stays visible and usable.
 */
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { ScrollSmoother } from 'gsap/ScrollSmoother';
import { ScrollToPlugin } from 'gsap/ScrollToPlugin';
import { Draggable } from 'gsap/Draggable';
import { DrawSVGPlugin } from 'gsap/DrawSVGPlugin';
import { CustomEase } from 'gsap/CustomEase';

gsap.registerPlugin(ScrollTrigger, ScrollSmoother, ScrollToPlugin, Draggable, DrawSVGPlugin, CustomEase);
ScrollTrigger.config({ ignoreMobileResize: true });
CustomEase.create('ssst', 'M0,0 C0.22,1 0.36,1 1,1');
gsap.defaults({ ease: 'ssst', duration: 0.6 });

export { gsap, ScrollTrigger, ScrollSmoother, ScrollToPlugin, Draggable, DrawSVGPlugin };

export const reducedQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
export const isReduced = () => reducedQuery.matches;
export const dur = (seconds) => (isReduced() ? 0 : seconds);

export const pad2 = (n) => String(n).padStart(2, '0');

const navEl = document.querySelector('[data-nav]');
export const navHeight = () => (navEl ? navEl.offsetHeight : 64);

let smoother = null;

export const getSmoother = () => smoother;

export function setScrollPaused(paused) {
    if (smoother) smoother.paused(Boolean(paused));
}

export function initSmoothScroll() {
    const wrapper = document.getElementById('smooth-wrapper');
    const content = document.getElementById('smooth-content');
    if (!wrapper || !content || isReduced()) return () => {};

    smoother?.kill();
    smoother = ScrollSmoother.create({
        wrapper,
        content,
        smooth: 1.15,
        smoothTouch: 0.6,
        effects: true,
        normalizeScroll: false,
    });

    return () => {
        smoother?.kill();
        smoother = null;
    };
}

export function scrollToY(y) {
    const targetY = Math.max(0, y);
    if (isReduced()) {
        window.scrollTo(0, targetY);
        return;
    }
    if (smoother) {
        smoother.scrollTo(targetY, true);
        return;
    }
    gsap.to(window, {
        scrollTo: { y: targetY, autoKill: true },
        duration: 0.9,
        ease: 'ssst',
        overwrite: 'auto',
    });
}

/** Scroll to an in-page hash, leaving room for the fixed nav. */
export function scrollToHash(hash) {
    const target = hash === '#hero' ? document.getElementById('hero') : document.querySelector(hash);
    if (!target) return false;

    if (hash === '#main') {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
        history.replaceState(null, '', hash);
        scrollToY(0);
        return true;
    }

    const offset = navHeight() - 1;
    const top = hash === '#hero'
        ? 0
        : smoother
            ? Math.max(0, smoother.offset(target, 'top top') - offset)
            : Math.max(0, target.getBoundingClientRect().top + window.scrollY - offset);

    history.replaceState(null, '', hash);

    /* Move keyboard focus to the destination so sheet links don't strand it. */
    if (hash !== '#hero') {
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
    }
    scrollToY(top);
    return true;
}

/** Refresh triggers once late layout settles (fonts, lazy images). */
export function refreshWhenSettled() {
    const refresh = () => ScrollTrigger.refresh();
    window.addEventListener('load', refresh, { once: true });
    if (document.fonts?.ready) document.fonts.ready.then(refresh).catch(() => {});
}
