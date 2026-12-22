/**
 * Gallery:
 * - `initGalleryPinned()`: GSAP ScrollTrigger pinned section with layered photo cards
 *   stacking on top of each other as the user scrolls, then releasing smoothly into #cerita.
 * - `initGallery()`: horizontal Draggable carousel fallback (used for reduced motion).
 */
import { gsap, ScrollTrigger, Draggable, isReduced, pad2, scrollToY } from './core';

export function initGalleryPinned() {
    const section = document.getElementById('gallery');
    const carousel = section?.querySelector('[data-carousel]');
    const track = carousel?.querySelector('[data-car-track]');
    const slides = track ? Array.from(track.querySelectorAll('[data-car-slide]')) : [];
    if (!section || !carousel || !track || slides.length < 2) return () => {};

    const prevBtn = section.querySelector('[data-car-prev]');
    const nextBtn = section.querySelector('[data-car-next]');
    const currentEl = section.querySelector('[data-car-current]');
    const totalEl = section.querySelector('[data-car-total]');
    const progressEl = section.querySelector('[data-car-progress]');
    const dotsEl = section.querySelector('[data-car-dots]');

    section.classList.add('is-pinned-deck');
    if (totalEl) totalEl.textContent = pad2(slides.length);

    let activeIndex = 0;
    const maxIndex = slides.length - 1;
    const holdDuration = 0.3;
    const totalDuration = maxIndex + holdDuration;

    /* Build pagination dots synced to scroll layers. */
    const dots = [];
    if (dotsEl) {
        dotsEl.innerHTML = '';
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'gallery-dot';
            dot.setAttribute('aria-label', `Lihat kartu ${i + 1} dari ${slides.length}`);
            dot.addEventListener('click', () => goToSlide(i));
            dotsEl.appendChild(dot);
            dots.push(dot);
        });
    }

    const syncUI = (index, progress = null) => {
        const clamped = Math.max(0, Math.min(maxIndex, index));
        activeIndex = clamped;
        if (currentEl) currentEl.textContent = pad2(clamped + 1);
        if (prevBtn) prevBtn.disabled = clamped <= 0;
        if (nextBtn) nextBtn.disabled = clamped >= maxIndex;
        if (progressEl) {
            const ratio = progress !== null ? Math.max(0, Math.min(1, progress)) : clamped / maxIndex;
            gsap.set(progressEl, { scaleX: Math.max(1 / slides.length, ratio) });
        }
        dots.forEach((dot, i) => {
            const on = i === clamped;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    /* Initial layered stack state: card 0 visible, remaining cards waiting below. */
    slides.forEach((slide, i) => {
        gsap.set(slide, {
            zIndex: i + 1,
            yPercent: i === 0 ? 0 : 110,
            y: 0,
            scale: i === 0 ? 1 : 1.03,
            rotation: i === 0 ? 0 : (i % 2 === 0 ? -3 : 3),
            autoAlpha: i === 0 ? 1 : 0,
        });
    });

    const tl = gsap.timeline({ defaults: { ease: 'none' } });

    for (let i = 1; i < slides.length; i++) {
        const pos = i - 1;
        const restRotation = i === maxIndex ? 0 : (i % 2 === 0 ? -1.4 : 1.4);

        tl.to(slides[i], {
            yPercent: 0,
            scale: 1,
            rotation: restRotation,
            autoAlpha: 1,
            duration: 1,
            ease: 'power2.out',
        }, pos);

        for (let prev = i - 1; prev >= 0; prev--) {
            const depth = i - prev;
            if (depth <= 3) {
                tl.to(slides[prev], {
                    scale: 1 - depth * 0.045,
                    y: -depth * 14,
                    opacity: Math.max(0.32, 1 - depth * 0.24),
                    duration: 1,
                    ease: 'power2.out',
                }, pos);
            } else if (depth === 4) {
                tl.to(slides[prev], {
                    opacity: 0,
                    duration: 0.6,
                    ease: 'power1.out',
                }, pos);
            }
        }
    }

    /* Short hold on final card before releasing the pin into #cerita. */
    tl.to({}, { duration: holdDuration });

    const st = ScrollTrigger.create({
        trigger: section,
        start: 'top top',
        end: () => `+=${Math.max(1, maxIndex) * Math.round(window.innerHeight * 0.65)}`,
        pin: true,
        pinSpacing: true,
        anticipatePin: 1,
        scrub: 0.7,
        invalidateOnRefresh: true,
        animation: tl,
        onUpdate(self) {
            const timelineTime = self.progress * totalDuration;
            const current = Math.min(maxIndex, Math.round(timelineTime));
            syncUI(current, Math.min(1, timelineTime / maxIndex));
        },
    });

    const goToSlide = (targetIdx) => {
        const clamped = Math.max(0, Math.min(maxIndex, targetIdx));
        const ratio = Math.min(1, clamped / totalDuration);
        const targetY = st.start + (st.end - st.start) * ratio;
        scrollToY(targetY);
    };

    const onPrev = () => goToSlide(activeIndex - 1);
    const onNext = () => goToSlide(activeIndex + 1);
    const onKeyDown = (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            onPrev();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            onNext();
        } else if (event.key === 'Home') {
            event.preventDefault();
            goToSlide(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            goToSlide(maxIndex);
        }
    };

    prevBtn?.addEventListener('click', onPrev);
    nextBtn?.addEventListener('click', onNext);
    carousel.addEventListener('keydown', onKeyDown);

    syncUI(0, 0);

    return () => {
        prevBtn?.removeEventListener('click', onPrev);
        nextBtn?.removeEventListener('click', onNext);
        carousel.removeEventListener('keydown', onKeyDown);
        st.kill();
        tl.kill();
        section.classList.remove('is-pinned-deck');
        gsap.set(slides, { clearProps: 'all' });
        if (progressEl) gsap.set(progressEl, { clearProps: 'transform' });
    };
}

/** Fallback horizontal Draggable carousel (for prefers-reduced-motion). */
export function initGallery() {
    const carousel = document.querySelector('[data-carousel]');
    if (!carousel) return;

    const track = carousel.querySelector('[data-car-track]');
    const slides = track ? Array.from(track.querySelectorAll('[data-car-slide]')) : [];
    if (!track || !slides.length) return;

    const prevBtn = document.querySelector('[data-car-prev]');
    const nextBtn = document.querySelector('[data-car-next]');
    const currentEl = document.querySelector('[data-car-current]');
    const totalEl = document.querySelector('[data-car-total]');
    const progressEl = document.querySelector('[data-car-progress]');
    const dotsEl = document.querySelector('[data-car-dots]');

    let perView = 1;
    let gap = 0;
    let slideW = 0;
    let step = 0;
    let maxIndex = 0;
    let maxOffset = 0;
    let index = 0;

    let drag = null;
    let dots = [];
    let suppressClick = false;
    let pressX = 0;

    const getPerView = () => {
        const w = window.innerWidth;
        if (w >= 1100) return 3;
        if (w >= 700) return 2;
        return 1;
    };

    const offsetFor = (i) => Math.max(0, Math.min(i, maxIndex)) * step;

    const buildDots = () => {
        if (!dotsEl) {
            dots = [];
            return;
        }
        dotsEl.innerHTML = '';
        dots = [];
        for (let i = 0; i <= maxIndex; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'gallery-dot';
            dot.setAttribute('aria-label', `Ke slide ${i + 1} dari ${maxIndex + 1}`);
            dot.addEventListener('click', () => goTo(i));
            dotsEl.appendChild(dot);
            dots.push(dot);
        }
    };

    const updateSlideDepth = (activeIndex, { immediate = false } = {}) => {
        if (isReduced()) {
            gsap.set(slides, { clearProps: 'scale,opacity' });
            return;
        }
        slides.forEach((slide, i) => {
            const inView = i >= activeIndex && i < activeIndex + perView;
            const targetScale = inView ? 1 : 0.94;
            const targetOpacity = inView ? 1 : 0.65;
            if (immediate) {
                gsap.set(slide, { scale: targetScale, opacity: targetOpacity });
            } else {
                gsap.to(slide, {
                    scale: targetScale,
                    opacity: targetOpacity,
                    duration: 0.55,
                    ease: 'ssst',
                    overwrite: 'auto',
                });
            }
        });
    };

    const updateUI = ({ immediate = false } = {}) => {
        if (currentEl) currentEl.textContent = pad2(index + 1);
        if (totalEl) totalEl.textContent = pad2(maxIndex + 1);
        if (prevBtn) prevBtn.disabled = index <= 0;
        if (nextBtn) nextBtn.disabled = index >= maxIndex;
        if (progressEl) {
            const targetScale = (index + 1) / (maxIndex + 1);
            if (isReduced() || immediate) gsap.set(progressEl, { scaleX: targetScale });
            else gsap.to(progressEl, { scaleX: targetScale, duration: 0.55, ease: 'ssst', overwrite: 'auto' });
        }
        dots.forEach((dot, i) => {
            const on = i === index;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    const goTo = (nextIndex, { duration = 0.65 } = {}) => {
        index = Math.max(0, Math.min(maxIndex, Math.round(nextIndex)));
        updateUI();
        updateSlideDepth(index);
        const x = -offsetFor(index);

        if (isReduced() || duration === 0) {
            gsap.set(track, { x });
            drag?.update();
            return;
        }

        gsap.to(track, {
            x,
            duration,
            ease: 'ssst',
            overwrite: 'auto',
            onComplete: () => drag?.update(),
        });
    };

    const buildDraggable = () => {
        if (drag) {
            drag.kill();
            drag = null;
        }
        gsap.killTweensOf(track);
        gsap.set(track, { x: -offsetFor(index) });

        try {
            const [instance] = Draggable.create(track, {
                type: 'x',
                bounds: { minX: -maxOffset, maxX: 0 },
                edgeResistance: 0.85,
                allowNativeTouchScrolling: true,
                dragClickables: true,
                cursor: 'grab',
                activeCursor: 'grabbing',
                onPress() {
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
                    if (!isReduced() && step > 0) {
                        const virtualIndex = Math.max(0, Math.min(maxIndex, -this.x / step));
                        slides.forEach((slide, i) => {
                            const dist = i < virtualIndex
                                ? virtualIndex - i
                                : i >= virtualIndex + perView
                                    ? i - (virtualIndex + perView - 1)
                                    : 0;
                            const clamped = Math.min(1, dist);
                            gsap.set(slide, { scale: 1 - clamped * 0.06, opacity: 1 - clamped * 0.35 });
                        });
                    }
                },
                onDragEnd() {
                    track.classList.remove('is-dragging');
                    const snapped = Math.max(0, Math.min(maxIndex, Math.round(-this.x / step)));
                    goTo(snapped, { duration: 0.55 });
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
        perView = Math.min(getPerView(), slides.length);
        slideW = Math.max(0, (cw - gap * (perView - 1)) / perView);
        step = slideW + gap;
        maxIndex = Math.max(0, slides.length - perView);
        maxOffset = maxIndex * step;

        track.style.setProperty('--slide-w', `${slideW}px`);
        index = Math.max(0, Math.min(index, maxIndex));

        buildDots();
        updateUI({ immediate: true });
        updateSlideDepth(index, { immediate: true });
        buildDraggable();
    };

    const onPrevClick = () => goTo(index - 1);
    const onNextClick = () => goTo(index + 1);
    const onKeyDown = (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            goTo(index - 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            goTo(index + 1);
        } else if (event.key === 'Home') {
            event.preventDefault();
            goTo(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            goTo(maxIndex);
        }
    };

    prevBtn?.addEventListener('click', onPrevClick);
    nextBtn?.addEventListener('click', onNextClick);
    carousel.addEventListener('keydown', onKeyDown);

    track.addEventListener('dragstart', (event) => event.preventDefault());
    track.addEventListener('click', (event) => {
        if (!suppressClick) return;
        event.preventDefault();
        event.stopPropagation();
        suppressClick = false;
    }, true);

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

    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(schedule);
        ro.observe(carousel);
        return () => {
            ro.disconnect();
            window.removeEventListener('resize', schedule);
            drag?.kill();
            gsap.killTweensOf(track);
            gsap.killTweensOf(slides);
            track.style.removeProperty('--slide-w');
            gsap.set(track, { clearProps: 'transform' });
            gsap.set(slides, { clearProps: 'transform,opacity' });
            prevBtn?.removeEventListener('click', onPrevClick);
            nextBtn?.removeEventListener('click', onNextClick);
            carousel.removeEventListener('keydown', onKeyDown);
        };
    }
    window.addEventListener('resize', schedule, { passive: true });
    return () => {
        window.removeEventListener('resize', schedule);
        drag?.kill();
        gsap.killTweensOf(track);
        gsap.killTweensOf(slides);
        track.style.removeProperty('--slide-w');
        gsap.set(track, { clearProps: 'transform' });
        gsap.set(slides, { clearProps: 'transform,opacity' });
        prevBtn?.removeEventListener('click', onPrevClick);
        nextBtn?.removeEventListener('click', onNextClick);
        carousel.removeEventListener('keydown', onKeyDown);
    };
}

/**
 * Interactive stacked-deck gallery without vertical scroll-pinning.
 * Keeps the layered card stack & GSAP animations, controlled via buttons, dots,
 * keyboard arrows, or horizontal swipe.
 */
export function initGalleryDeck() {
    const section = document.getElementById('gallery');
    const carousel = section?.querySelector('[data-carousel]');
    const track = carousel?.querySelector('[data-car-track]');
    const slides = track ? Array.from(track.querySelectorAll('[data-car-slide]')) : [];
    if (!section || !carousel || !track || slides.length < 2) return () => {};

    const prevBtn = section.querySelector('[data-car-prev]');
    const nextBtn = section.querySelector('[data-car-next]');
    const currentEl = section.querySelector('[data-car-current]');
    const totalEl = section.querySelector('[data-car-total]');
    const progressEl = section.querySelector('[data-car-progress]');
    const dotsEl = section.querySelector('[data-car-dots]');

    section.classList.add('is-pinned-deck');
    if (totalEl) totalEl.textContent = pad2(slides.length);

    let activeIndex = 0;
    const maxIndex = slides.length - 1;
    const dots = [];

    if (dotsEl) {
        dotsEl.innerHTML = '';
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'gallery-dot';
            dot.setAttribute('aria-label', `Lihat kartu ${i + 1} dari ${slides.length}`);
            dot.addEventListener('click', () => goToSlide(i));
            dotsEl.appendChild(dot);
            dots.push(dot);
        });
    }

    const syncUI = (index) => {
        if (currentEl) currentEl.textContent = pad2(index + 1);
        if (prevBtn) prevBtn.disabled = index <= 0;
        if (nextBtn) nextBtn.disabled = index >= maxIndex;
        if (progressEl) {
            gsap.to(progressEl, {
                scaleX: Math.max(1 / slides.length, index / maxIndex),
                duration: 0.35,
                ease: 'power2.out',
                overwrite: 'auto',
            });
        }
        dots.forEach((dot, i) => {
            const on = i === index;
            dot.classList.toggle('is-active', on);
            if (on) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };

    const renderDeck = (index, immediate = false) => {
        const dur = immediate ? 0 : 0.45;
        slides.forEach((slide, i) => {
            gsap.set(slide, { zIndex: i + 1 });
            if (i <= index) {
                const depth = index - i;
                const restRotation = i === index ? 0 : (i % 2 === 0 ? -1.4 : 1.4);
                gsap.to(slide, {
                    yPercent: 0,
                    y: -depth * 14,
                    scale: 1 - depth * 0.045,
                    rotation: restRotation,
                    autoAlpha: depth <= 3 ? Math.max(0.32, 1 - depth * 0.24) : 0,
                    duration: dur,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            } else {
                gsap.to(slide, {
                    yPercent: 110,
                    y: 0,
                    scale: 1.03,
                    rotation: i % 2 === 0 ? -3 : 3,
                    autoAlpha: 0,
                    duration: dur,
                    ease: 'power2.out',
                    overwrite: 'auto',
                });
            }
        });
    };

    const goToSlide = (targetIdx) => {
        const clamped = Math.max(0, Math.min(maxIndex, targetIdx));
        if (clamped === activeIndex) return;
        activeIndex = clamped;
        renderDeck(activeIndex);
        syncUI(activeIndex);
    };

    const onPrev = () => goToSlide(activeIndex - 1);
    const onNext = () => goToSlide(activeIndex + 1);
    const onKeyDown = (event) => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            onPrev();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            onNext();
        } else if (event.key === 'Home') {
            event.preventDefault();
            goToSlide(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            goToSlide(maxIndex);
        }
    };

    let touchStartX = 0;
    const onTouchStart = (e) => { touchStartX = e.touches[0].clientX; };
    const onTouchEnd = (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 40) {
            if (dx < 0) onNext();
            else onPrev();
        }
    };

    prevBtn?.addEventListener('click', onPrev);
    nextBtn?.addEventListener('click', onNext);
    carousel.addEventListener('keydown', onKeyDown);
    carousel.addEventListener('touchstart', onTouchStart, { passive: true });
    carousel.addEventListener('touchend', onTouchEnd, { passive: true });

    renderDeck(0, true);
    syncUI(0);

    return () => {
        section.classList.remove('is-pinned-deck');
        gsap.killTweensOf(slides);
        gsap.set(slides, { clearProps: 'all' });
        prevBtn?.removeEventListener('click', onPrev);
        nextBtn?.removeEventListener('click', onNext);
        carousel.removeEventListener('keydown', onKeyDown);
        carousel.removeEventListener('touchstart', onTouchStart);
        carousel.removeEventListener('touchend', onTouchEnd);
    };
}
