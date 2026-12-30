/**
 * Gallery: horizontal GSAP carousel with seamless looping.
 * Cards sit side by side in a row; arrows, dots, keyboard and drag/swipe share one track.
 * The track holds [pre clones][originals][post clones] so wrapping forward keeps sliding
 * in the same direction instead of jumping back to the start.
 */
import { gsap, Draggable, isReduced } from './core';

export function initGallery() {
    const carousel = document.querySelector('[data-carousel]');
    if (!carousel) return;

    const track = carousel.querySelector('[data-car-track]');
    const originals = track ? Array.from(track.querySelectorAll('[data-car-slide]')) : [];
    if (!track || !originals.length) return;

    const prevBtn = carousel.querySelector('[data-car-prev]');
    const nextBtn = carousel.querySelector('[data-car-next]');
    const dotsEl = document.querySelector('[data-car-dots]');

    const count = originals.length;

    const createClone = (slide) => {
        const clone = slide.cloneNode(true);
        clone.setAttribute('data-car-clone', '');
        clone.setAttribute('aria-hidden', 'true');
        clone.removeAttribute('data-car-slide');
        if (clone.tagName === 'A') clone.setAttribute('tabindex', '-1');
        clone.querySelectorAll('img').forEach((img) => {
            img.setAttribute('loading', 'eager');
            img.setAttribute('draggable', 'false');
        });
        return clone;
    };

    const preFragment = document.createDocumentFragment();
    originals.forEach((slide) => preFragment.appendChild(createClone(slide)));
    track.insertBefore(preFragment, track.firstChild);

    const postFragment = document.createDocumentFragment();
    originals.forEach((slide) => postFragment.appendChild(createClone(slide)));
    track.appendChild(postFragment);

    const clones = Array.from(track.querySelectorAll('[data-car-clone]'));
    const allSlides = Array.from(track.children).filter((el) => el.matches('.gallery-slide'));

    let perView = 1;
    let gap = 0;
    let slideW = 0;
    let step = 0;
    let index = 0;

    let drag = null;
    let dots = [];
    let suppressClick = false;
    let pressX = 0;
    let isWrapping = false;

    const getPerView = () => {
        const w = window.innerWidth;
        if (w >= 1100) return 3;
        if (w >= 700) return 2;
        return 1;
    };

    const canonicalPos = (i) => count + i;
    const canonicalX = (i) => -canonicalPos(i) * step;

    const buildDots = () => {
        if (!dotsEl) {
            dots = [];
            return;
        }
        dotsEl.innerHTML = '';
        dots = [];
        for (let i = 0; i < count; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'gallery-dot';
            dot.setAttribute('aria-label', `Ke slide ${i + 1} dari ${count}`);
            dot.addEventListener('click', () => goTo(i));
            dotsEl.appendChild(dot);
            dots.push(dot);
        }
    };

    const updateUI = () => {
        if (prevBtn) prevBtn.disabled = false;
        if (nextBtn) nextBtn.disabled = false;
        dots.forEach((dot, i) => {
            const on = i === index;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    const syncDepth = (pos, { immediate = false } = {}) => {
        if (isReduced()) {
            gsap.set(allSlides, { clearProps: 'scale,opacity' });
            return;
        }
        allSlides.forEach((slide, i) => {
            const dist = i < pos
                ? pos - i
                : i >= pos + perView
                    ? i - (pos + perView - 1)
                    : 0;
            const clamped = Math.min(1, dist);
            const scale = 1 - clamped * 0.06;
            const opacity = 1 - clamped * 0.35;
            if (immediate) {
                gsap.set(slide, { scale, opacity });
            } else {
                gsap.to(slide, {
                    scale,
                    opacity,
                    duration: 0.45,
                    ease: 'ssst',
                    overwrite: 'auto',
                });
            }
        });
    };

    const animateX = (targetX, { duration = 0.65, onComplete } = {}) => {
        gsap.killTweensOf(track);
        if (isReduced() || duration === 0) {
            gsap.set(track, { x: targetX });
            syncDepth(-targetX / step, { immediate: true });
            onComplete?.();
            drag?.update();
            return;
        }
        gsap.to(track, {
            x: targetX,
            duration,
            ease: 'ssst',
            overwrite: 'auto',
            onUpdate: () => syncDepth(-gsap.getProperty(track, 'x') / step, { immediate: true }),
            onComplete: () => {
                onComplete?.();
                drag?.update();
            },
        });
    };

    const settleCanonical = (targetIndex) => {
        index = targetIndex;
        const pos = canonicalPos(index);
        gsap.set(track, { x: -pos * step });
        syncDepth(pos, { immediate: true });
        updateUI();
        drag?.update();
        isWrapping = false;
    };

    const goTo = (targetIndex, { duration = 0.65 } = {}) => {
        if (isWrapping) return;
        const target = Math.max(0, Math.min(count - 1, Math.round(targetIndex)));
        if (target === index) return;
        index = target;
        updateUI();
        const pos = canonicalPos(index);
        animateX(-pos * step, {
            duration,
            onComplete: () => syncDepth(pos, { immediate: true }),
        });
    };

    const goNext = () => {
        if (isWrapping || count <= 1) return;
        if (index < count - 1) {
            goTo(index + 1);
            return;
        }
        /* Last slide -> first slide: keep moving left into the post clones, then snap silently. */
        isWrapping = true;
        index = 0;
        updateUI();
        animateX(-(2 * count) * step, {
            duration: 0.65,
            onComplete: () => settleCanonical(0),
        });
    };

    const goPrev = () => {
        if (isWrapping || count <= 1) return;
        if (index > 0) {
            goTo(index - 1);
            return;
        }
        /* First slide -> last slide: step into the pre clones, then snap silently. */
        isWrapping = true;
        index = count - 1;
        updateUI();
        animateX(-(count - 1) * step, {
            duration: 0.65,
            onComplete: () => settleCanonical(count - 1),
        });
    };

    const buildDraggable = () => {
        if (drag) {
            drag.kill();
            drag = null;
        }
        gsap.killTweensOf(track);
        isWrapping = false;
        gsap.set(track, { x: canonicalX(index) });
        syncDepth(canonicalPos(index), { immediate: true });

        try {
            const [instance] = Draggable.create(track, {
                type: 'x',
                bounds: {
                    minX: -(3 * count - perView) * step,
                    maxX: 0,
                },
                edgeResistance: 0.85,
                allowNativeTouchScrolling: true,
                dragClickables: true,
                cursor: 'grab',
                activeCursor: 'grabbing',
                onPress() {
                    if (isWrapping) {
                        gsap.killTweensOf(track);
                        const pos = canonicalPos(index);
                        gsap.set(track, { x: -pos * step });
                        syncDepth(pos, { immediate: true });
                        isWrapping = false;
                    }
                    gsap.killTweensOf(track);
                    this.update();
                    pressX = this.x;
                    suppressClick = false;
                },
                onDragStart() {
                    track.classList.add('is-dragging');
                },
                onDrag() {
                    if (Math.abs(this.x - pressX) > 6) suppressClick = true;
                    syncDepth(-this.x / step, { immediate: true });
                },
                onDragEnd() {
                    track.classList.remove('is-dragging');
                    const maxExt = 3 * count - perView;
                    const ext = Math.max(0, Math.min(maxExt, Math.round(-this.x / step)));
                    const targetIndex = ((ext % count) + count) % count;
                    const wraps = ext < count || ext >= 2 * count;
                    index = targetIndex;
                    updateUI();
                    if (wraps) isWrapping = true;

                    if (isReduced()) {
                        settleCanonical(targetIndex);
                        return;
                    }
                    animateX(-ext * step, {
                        duration: 0.55,
                        onComplete: () => {
                            if (wraps) {
                                settleCanonical(targetIndex);
                            } else {
                                syncDepth(ext, { immediate: true });
                                drag?.update();
                            }
                        },
                    });
                },
            });
            drag = instance;
        } catch {
            drag = null;
        }
    };

    const layout = () => {
        const cw = carousel.clientWidth;
        if (!cw) return;

        gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0;
        perView = Math.max(1, Math.min(getPerView(), count));
        slideW = Math.max(0, (cw - gap * (perView - 1)) / perView);
        step = slideW + gap;

        track.style.setProperty('--slide-w', `${slideW}px`);
        index = Math.max(0, Math.min(index, count - 1));

        buildDots();
        updateUI();
        buildDraggable();
    };

    const onPrevClick = () => goPrev();
    const onNextClick = () => goNext();
    const onKeyDown = (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goPrev();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            goNext();
        } else if (event.key === 'Home') {
            event.preventDefault();
            goTo(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            goTo(count - 1);
        }
    };
    const onTrackDragStart = (event) => event.preventDefault();
    const onTrackClick = (event) => {
        if (!suppressClick) return;
        event.preventDefault();
        event.stopPropagation();
        suppressClick = false;
    };

    prevBtn?.addEventListener('click', onPrevClick);
    nextBtn?.addEventListener('click', onNextClick);
    carousel.addEventListener('keydown', onKeyDown);
    track.addEventListener('dragstart', onTrackDragStart);
    track.addEventListener('click', onTrackClick, true);

    layout();

    let raf = 0;
    let lastWidth = carousel.clientWidth;
    let lastPerView = getPerView();
    const schedule = () => {
        if (raf) return;
        raf = requestAnimationFrame(() => {
            raf = 0;
            const w = carousel.clientWidth;
            const pv = getPerView();
            if (!w || (w === lastWidth && pv === lastPerView)) return;
            lastWidth = w;
            lastPerView = pv;
            layout();
        });
    };

    const cleanup = () => {
        window.removeEventListener('resize', schedule);
        drag?.kill();
        drag = null;
        gsap.killTweensOf(track);
        gsap.killTweensOf(allSlides);
        track.style.removeProperty('--slide-w');
        gsap.set(track, { clearProps: 'transform' });
        gsap.set(allSlides, { clearProps: 'transform,opacity' });
        clones.forEach((clone) => clone.remove());
        if (dotsEl) dotsEl.innerHTML = '';
        prevBtn?.removeEventListener('click', onPrevClick);
        nextBtn?.removeEventListener('click', onNextClick);
        carousel.removeEventListener('keydown', onKeyDown);
        track.removeEventListener('dragstart', onTrackDragStart);
        track.removeEventListener('click', onTrackClick, true);
    };

    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(schedule);
        ro.observe(carousel);
        return () => {
            ro.disconnect();
            cleanup();
        };
    }
    window.addEventListener('resize', schedule, { passive: true });
    return cleanup;
}
