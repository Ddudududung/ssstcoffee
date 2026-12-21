/**
 * Hero: intro timeline, interactive line-art café map hotspots,
 * and a subtle pointer tilt on desktop.
 */
import { gsap, isReduced, scrollToHash } from './core';

export function initHeroIntro() {
    const hero = document.getElementById('hero');
    if (!hero) return;

    const room = hero.querySelector('.hero-room--land');
    const eyebrow = hero.querySelector('.hero-eyebrow');
    const lines = hero.querySelectorAll('.hero-title .line__in');
    const scribblePath = hero.querySelector('.hero-head .scribble path');
    const zones = hero.querySelectorAll('.scene-zone');

    const tl = gsap.timeline({ defaults: { ease: 'ssst' }, delay: 0.06 });

    /* Timed positions keep the whole intro crisp and under ~1.6s. */
    if (eyebrow) {
        tl.fromTo(eyebrow, { y: 10, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.4 }, 0);
    }
    if (lines.length) {
        tl.fromTo(lines, { yPercent: 112 }, { yPercent: 0, duration: 0.72, stagger: 0.07 }, 0.12);
    }
    if (scribblePath) {
        tl.fromTo(scribblePath, { drawSVG: '0%' }, { drawSVG: '100%', duration: 0.55 }, 0.46);
    }

    if (room) {
        tl.fromTo(room, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.35 }, 0.52);
        const strokes = room.querySelectorAll('.js-draw');
        if (strokes.length) {
            tl.fromTo(strokes, { drawSVG: '0%' }, { drawSVG: '100%', duration: 0.65, stagger: 0.045 }, 0.6);
        }
    }

    if (zones.length) {
        tl.fromTo(zones, { autoAlpha: 0, y: 10, scale: 0.94 }, {
            autoAlpha: 1, y: 0, scale: 1, duration: 0.42, stagger: 0.045, clearProps: 'transform,opacity,visibility',
        }, 0.94);
    }
}

/** Desktop-only, fine-pointer tilt. Called from a gsap.matchMedia context. */
export function initHeroTilt() {
    const hero = document.getElementById('hero');
    const scene = hero?.querySelector('.hero-scene');
    const stage = hero?.querySelector('[data-hero-stage]');
    if (!scene || !stage) return;

    gsap.set(stage, { transformPerspective: 1000 });
    const rotX = gsap.quickTo(stage, 'rotationX', { duration: 0.7, ease: 'ssst' });
    const rotY = gsap.quickTo(stage, 'rotationY', { duration: 0.7, ease: 'ssst' });

    const onMove = (event) => {
        const rect = scene.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        const px = (event.clientX - rect.left) / rect.width - 0.5;
        const py = (event.clientY - rect.top) / rect.height - 0.5;
        rotY(px * 4);
        rotX(-py * 3);
    };
    const onLeave = () => {
        rotY(0);
        rotX(0);
    };

    scene.addEventListener('pointermove', onMove);
    scene.addEventListener('pointerleave', onLeave);

    return () => {
        scene.removeEventListener('pointermove', onMove);
        scene.removeEventListener('pointerleave', onLeave);
        gsap.killTweensOf(stage);
        gsap.set(stage, { clearProps: 'transform,perspective' });
    };
}

/** Hotspots: hover/focus feedback + jump to the matching section. */
export function initHotspots() {
    const zones = Array.from(document.querySelectorAll('.scene-zone'));
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    zones.forEach((zone) => {
        const img = zone.querySelector('img');
        const hash = zone.dataset.scrollTo;

        const grow = () => {
            if (!img || isReduced()) return;
            gsap.to(img, { scale: 1.07, duration: 0.35, ease: 'ssst', overwrite: 'auto' });
        };
        const settle = () => {
            if (!img || isReduced()) return;
            gsap.to(img, {
                scale: 1, duration: 0.45, ease: 'ssst', overwrite: 'auto', clearProps: 'transform',
            });
        };

        if (finePointer) {
            zone.addEventListener('pointerenter', grow);
            zone.addEventListener('pointerleave', settle);
        }
        zone.addEventListener('focus', grow);
        zone.addEventListener('blur', settle);

        zone.addEventListener('click', (event) => {
            if (!hash) return;
            event.preventDefault();

            if (img && !isReduced()) {
                gsap.fromTo(img, { scale: 1 }, {
                    scale: 0.92, duration: 0.14, yoyo: true, repeat: 1, ease: 'power2.out', overwrite: 'auto',
                    onComplete: () => gsap.set(img, { clearProps: 'transform' }),
                });
            }
            scrollToHash(hash);
        });
    });
}
