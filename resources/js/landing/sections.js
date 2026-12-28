/**
 * Scroll reveals for every section, merch dots, outlet open/closed status.
 */
import { gsap, ScrollTrigger, navHeight } from './core';

/** Called inside a gsap.matchMedia("prefers-reduced-motion: no-preference") context. */
export function initReveals() {
    /* Eyebrows (hero is handled by the intro timeline). */
    gsap.utils.toArray('.section .eyebrow, .footer .eyebrow').forEach((el) => {
        if (el.closest('.hero')) return;
        gsap.fromTo(el, { y: 10, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.5, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        });
    });

    /* Masked heading lines. */
    gsap.utils.toArray('.js-lines').forEach((heading) => {
        const lines = heading.querySelectorAll('.line__in');
        if (!lines.length) return;
        gsap.fromTo(lines, { yPercent: 112 }, {
            yPercent: 0, duration: 0.9, stagger: 0.08, clearProps: 'transform',
            scrollTrigger: { trigger: heading, start: 'top 86%', once: true },
        });
    });

    /* Hand-drawn underlines draw themselves in. */
    gsap.utils.toArray('.scribble').forEach((svg) => {
        if (svg.closest('.hero')) return;
        const path = svg.querySelector('path');
        if (!path) return;
        gsap.fromTo(path, { drawSVG: '0%' }, {
            drawSVG: '100%', duration: 0.7,
            scrollTrigger: { trigger: svg, start: 'top 90%', once: true },
        });
    });

    /* Menu: photo frame, tabs, first panel's items (no visibility trap on mobile). */
    const menuPhoto = document.querySelector('[data-menu-frame]');
    if (menuPhoto) {
        gsap.fromTo(menuPhoto, { y: 18, opacity: 0 }, {
            y: 0, opacity: 1, duration: 0.65, clearProps: 'transform,opacity',
            scrollTrigger: { trigger: menuPhoto, start: 'top 94%', once: true },
        });
    }

    const tabs = gsap.utils.toArray('.menu-tabs .tab');
    if (tabs.length) {
        gsap.fromTo(tabs, { y: 10, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.45, stagger: 0.05, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: tabs[0].parentElement, start: 'top 88%', once: true },
        });
    }

    const initialItems = gsap.utils.toArray('.menu-panel:not([hidden]) .menu-item');
    if (initialItems.length) {
        gsap.fromTo(initialItems, { y: 14, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.45, stagger: 0.045, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: initialItems[0].closest('.menu-panels'), start: 'top 86%', once: true },
        });
    }

    /* Merch cards. */
    const merch = document.querySelector('[data-merch]');
    const merchCards = gsap.utils.toArray('[data-merch-card]');
    if (merch && merchCards.length) {
        gsap.fromTo(merchCards, { autoAlpha: 0 }, {
            autoAlpha: 1, duration: 0.6, stagger: 0.07, clearProps: 'opacity,visibility',
            scrollTrigger: { trigger: merch, start: 'top 85%', once: true },
        });
    }

    /* Gallery footer line (pinned deck controls its own card stack). */
    const galleryFoot = document.querySelector('.gallery-foot');
    if (galleryFoot) {
        gsap.fromTo(galleryFoot, { y: 14, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.5, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: galleryFoot, start: 'top 92%', once: true },
        });
    }

    /* Story paragraphs, pillars, moments. */
    const storyBody = document.querySelector('.story__body');
    if (storyBody) {
        const paragraphs = storyBody.querySelectorAll('p');
        if (paragraphs.length) {
            gsap.fromTo(paragraphs, { y: 16, autoAlpha: 0 }, {
                y: 0, autoAlpha: 1, duration: 0.55, stagger: 0.08, clearProps: 'transform,opacity,visibility',
                scrollTrigger: { trigger: storyBody, start: 'top 86%', once: true },
            });
        }
    }

    const pillars = gsap.utils.toArray('.pillar');
    if (pillars.length) {
        gsap.fromTo(pillars, { y: 14, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.5, stagger: 0.06, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: pillars[0].parentElement, start: 'top 86%', once: true },
        });
    }

    const moments = gsap.utils.toArray('.moment');
    if (moments.length) {
        gsap.fromTo(moments, { autoAlpha: 0 }, {
            autoAlpha: 1, duration: 0.55, stagger: 0.09, clearProps: 'opacity,visibility',
            scrollTrigger: { trigger: moments[0].parentElement, start: 'top 86%', once: true },
        });
    }

    /* Outlets: cards rise, photos settle from a gentle zoom. */
    const outletGrid = document.querySelector('.outlet-grid');
    const outletCards = gsap.utils.toArray('[data-outlet]');
    if (outletGrid && outletCards.length) {
        gsap.fromTo(outletCards, { y: 30, autoAlpha: 0 }, {
            y: 0, autoAlpha: 1, duration: 0.65, stagger: 0.09, clearProps: 'transform,opacity,visibility',
            scrollTrigger: { trigger: outletGrid, start: 'top 82%', once: true },
        });
        outletCards.forEach((card) => {
            const image = card.querySelector('.outlet-card__img');
            if (!image) return;
            gsap.fromTo(image, { opacity: 0.85 }, {
                opacity: 1, duration: 0.8, clearProps: 'opacity',
                scrollTrigger: { trigger: card, start: 'top 86%', once: true },
            });
        });
    }

    /* Footer. */
    const footer = document.getElementById('about');
    if (footer) {
        const columns = footer.querySelectorAll('.footer-grid > *');
        if (columns.length) {
            gsap.fromTo(columns, { y: 20, autoAlpha: 0 }, {
                y: 0, autoAlpha: 1, duration: 0.6, stagger: 0.08, clearProps: 'transform,opacity,visibility',
                scrollTrigger: { trigger: footer, start: 'top 82%', once: true },
            });
        }
        const bottom = footer.querySelector('.footer__bottom');
        if (bottom) {
            gsap.fromTo(bottom, { autoAlpha: 0 }, {
                autoAlpha: 1, duration: 0.6,
                scrollTrigger: { trigger: bottom, start: 'top 96%', once: true },
            });
        }
    }
}

/**
 * Universal scrubbed GSAP ScrollTrigger animations (desktop & mobile, NO pins).
 * Called inside gsap.matchMedia("prefers-reduced-motion: no-preference").
 */
export function initScrollDriven() {
    /* 1. Section background doodle art parallax across every section. */
    gsap.utils.toArray('.section-bg').forEach((section) => {
        const art = section.querySelector('.section-art');
        if (!art) return;
        gsap.fromTo(art, { yPercent: -5 }, {
            yPercent: 5,
            ease: 'none',
            scrollTrigger: {
                trigger: section,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    });

    /* 2. Hero depth parallax on scroll. */
    const hero = document.getElementById('hero');
    if (hero) {
        const heroCopy = hero.querySelector('.hero-copy');
        const heroScene = hero.querySelector('.hero-scene');

        const heroScrollTl = gsap.timeline({
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: 'bottom top',
                scrub: 0.6,
            },
        });

        if (heroCopy) {
            heroScrollTl.to(heroCopy, { y: -42, opacity: 0.25, ease: 'none' }, 0);
        }
        if (heroScene) {
            heroScrollTl.to(heroScene, { y: -26, ease: 'none' }, 0);
        }
    }

    /* 3. Outlet cards: scrubbed vertical parallax on each photo. */
    gsap.utils.toArray('[data-outlet]').forEach((card) => {
        const image = card.querySelector('.outlet-card__img');
        if (!image) return;
        gsap.fromTo(image, { yPercent: -5, scale: 1.08 }, {
            yPercent: 5,
            scale: 1.08,
            ease: 'none',
            scrollTrigger: {
                trigger: card,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    });
}

/**
 * Desktop-only (>= 900px) scroll-driven animations including the pinned menu photo.
 * Called inside gsap.matchMedia("(prefers-reduced-motion: no-preference) and (min-width: 900px)").
 * Returns a cleanup function so resizing to mobile immediately reverts all pins & drifts.
 */
export function initDesktopScrollDriven() {
    const triggers = [];
    const tweens = [];

    /* 1. Hero room parallax on desktop. */
    const hero = document.getElementById('hero');
    const heroRoom = hero?.querySelector('.hero-room--land');
    if (hero && heroRoom) {
        const tween = gsap.to(heroRoom, {
            y: 20,
            ease: 'none',
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: 'bottom top',
                scrub: 0.6,
            },
        });
        tweens.push(tween);
        if (tween.scrollTrigger) triggers.push(tween.scrollTrigger);
    }

    /* 2. Menu section: pin photo column smoothly inside ScrollSmoother (desktop only). */
    const menuPhoto = document.querySelector('.menu-photo');
    const menuGrid = document.querySelector('.menu-grid');
    if (menuPhoto && menuGrid) {
        const pinTrigger = ScrollTrigger.create({
            trigger: menuGrid,
            start: () => `top ${navHeight() + 24}px`,
            end: () => {
                const body = menuGrid.querySelector('.menu-body');
                const head = menuGrid.querySelector('.menu-head');
                const rightH = (head?.offsetHeight || 0) + (body?.offsetHeight || 0) + 24;
                const distance = Math.max(0, rightH - menuPhoto.offsetHeight);
                return `+=${distance}`;
            },
            pin: menuPhoto,
            pinSpacing: false,
            invalidateOnRefresh: true,
        });
        triggers.push(pinTrigger);
    }

    /* 3. Merch section: subtle staggered scrubbed drift on desktop grid cards. */
    const merchSection = document.getElementById('merch');
    const merchCards = gsap.utils.toArray('[data-merch-card]');
    if (merchSection && merchCards.length) {
        merchCards.forEach((card, i) => {
            const shift = (i % 2 === 0 ? 16 : -12);
            const tween = gsap.fromTo(card, { y: shift }, {
                y: -shift * 0.5,
                ease: 'none',
                scrollTrigger: {
                    trigger: merchSection,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 0.8,
                },
            });
            tweens.push(tween);
            if (tween.scrollTrigger) triggers.push(tween.scrollTrigger);
        });
    }

    /* 4. Story moments: subtle depth parallax as the story scrolls through. */
    const momentsWrap = document.querySelector('.moments');
    const moments = gsap.utils.toArray('.moment');
    if (momentsWrap && moments.length) {
        moments.forEach((el, i) => {
            const tween = gsap.fromTo(el, { y: 14 + i * 8 }, {
                y: -(10 + i * 6),
                ease: 'none',
                scrollTrigger: {
                    trigger: momentsWrap,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 0.7,
                },
            });
            tweens.push(tween);
            if (tween.scrollTrigger) triggers.push(tween.scrollTrigger);
        });
    }

    return () => {
        triggers.forEach((st) => st.kill(true));
        tweens.forEach((tw) => tw.kill());
        if (menuPhoto) gsap.set(menuPhoto, { clearProps: 'all' });
        if (heroRoom) gsap.set(heroRoom, { clearProps: 'transform' });
        if (merchCards.length) gsap.set(merchCards, { clearProps: 'transform' });
        if (moments.length) gsap.set(moments, { clearProps: 'transform' });
    };
}

/** Horizontal merch scroller on phones + synced dots. */
export function initMerch() {
    const track = document.querySelector('[data-merch-track]');
    const dotsEl = document.querySelector('[data-merch-dots]');
    if (!track || !dotsEl) return;

    const cards = Array.from(track.querySelectorAll('[data-merch-card]'));
    if (cards.length < 2) return;

    dotsEl.innerHTML = '';
    const dots = cards.map((card) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'merch-dot';
        const name = card.querySelector('.merch-card__name')?.textContent?.trim() || 'produk';
        dot.setAttribute('aria-label', `Lihat ${name}`);
        dot.addEventListener('click', () => {
            const left = track.scrollLeft + card.getBoundingClientRect().left - track.getBoundingClientRect().left;
            track.scrollTo({ left, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        });
        dotsEl.appendChild(dot);
        return dot;
    });

    let raf = 0;
    const sync = () => {
        raf = 0;
        const trackLeft = track.getBoundingClientRect().left;
        let best = 0;
        let min = Infinity;
        cards.forEach((card, i) => {
            const diff = Math.abs(card.getBoundingClientRect().left - trackLeft);
            if (diff < min) {
                min = diff;
                best = i;
            }
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('is-active', i === best);
            if (i === best) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
    };
    const schedule = () => {
        if (raf) return;
        raf = requestAnimationFrame(sync);
    };

    track.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });
    sync();
}

/** Outlet "Buka sekarang / Tutup" status, calculated in Bandung time (Asia/Jakarta). */
export function initOutlets() {
    const cards = Array.from(document.querySelectorAll('[data-outlet]'));
    if (!cards.length) return;

    const timeFmt = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23',
    });

    const parseHours = (raw) => {
        const match = String(raw || '').match(/(\d{1,2})[.:](\d{2})\s*[-–—]\s*(\d{1,2})[.:](\d{2})/);
        if (!match) return null;
        const open = Number(match[1]) * 60 + Number(match[2]);
        let close = Number(match[3]) * 60 + Number(match[4]);
        if (close <= open) close += 24 * 60;
        return { open, close };
    };

    const bandungMinutes = () => {
        const parts = timeFmt.formatToParts(new Date());
        const hour = Number(parts.find((part) => part.type === 'hour')?.value ?? 0);
        const minute = Number(parts.find((part) => part.type === 'minute')?.value ?? 0);
        return hour * 60 + minute;
    };

    const isOpenAt = (card, now) => {
        const range = parseHours(card.dataset.hours);
        if (!range) return false;
        let current = now;
        if (range.close > 24 * 60 && current < range.close - 24 * 60) current += 24 * 60;
        return current >= range.open && current < range.close;
    };

    const update = () => {
        const now = bandungMinutes();
        const states = new Map();

        cards.forEach((card) => {
            const status = card.querySelector('[data-outlet-status]');
            const text = card.querySelector('[data-outlet-status-text]');
            const isOpen = isOpenAt(card, now);
            states.set(card, isOpen);
            if (!status || !text) return;

            status.hidden = false;
            status.classList.toggle('is-open', isOpen);
            status.classList.toggle('is-closed', !isOpen);
            text.textContent = isOpen ? 'Buka sekarang' : 'Tutup';
        });

        return states;
    };

    update();
    window.setInterval(update, 60000);

    /* Nearest OPEN outlet: geolocation on-demand, plus an area picker for browsers
       like Brave that block location by default. */
    const trigger = document.querySelector('[data-nearest-trigger]');
    const areaSelect = document.querySelector('[data-nearest-area]');
    const note = document.querySelector('[data-nearest-note]');
    if (!trigger) return;

    const label = trigger.querySelector('span');
    const defaultLabel = label?.textContent ?? '';
    const showNote = (text) => {
        if (!note) return;
        note.hidden = false;
        note.textContent = text;
    };
    const clearNearest = () => {
        cards.forEach((card) => {
            card.classList.remove('is-nearest');
            const badge = card.querySelector('[data-outlet-nearest]');
            if (badge) {
                badge.hidden = true;
                badge.textContent = '';
            }
        });
    };
    const distanceKm = (lat1, lng1, lat2, lng2) => {
        const rad = Math.PI / 180;
        const dLat = (lat2 - lat1) * rad;
        const dLng = (lng2 - lng1) * rad;
        const a = Math.sin(dLat / 2) ** 2
            + Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.sin(dLng / 2) ** 2;
        return 2 * 6371 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    };
    const formatKm = (km) => km < 1
        ? `${Math.max(1, Math.round(km * 1000))} m`
        : `${km.toFixed(1).replace('.', ',')} km`;
    const finish = () => {
        trigger.disabled = false;
        if (label) label.textContent = defaultLabel;
    };
    const pickNearest = (latitude, longitude, origin) => {
        const states = update();
        let nearest = null;
        let nearestKm = Infinity;

        cards.forEach((card) => {
            const lat = Number(card.dataset.lat);
            const lng = Number(card.dataset.lng);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || !states.get(card)) return;
            const km = distanceKm(latitude, longitude, lat, lng);
            if (km < nearestKm) {
                nearestKm = km;
                nearest = card;
            }
        });

        clearNearest();
        if (!nearest) {
            showNote('Semua outlet sedang tutup. Coba lagi nanti ya.');
            return;
        }

        const distance = formatKm(nearestKm);
        nearest.classList.add('is-nearest');
        const badge = nearest.querySelector('[data-outlet-nearest]');
        if (badge) {
            badge.textContent = `Terdekat · ${distance}`;
            badge.hidden = false;
        }
        nearest.parentElement?.prepend(nearest);
        showNote(`${nearest.dataset.name} adalah outlet buka terdekat dari ${origin} (± ${distance}).`);
    };
    const blockedMessage = 'Lokasi diblokir browser (mis. Brave). Izinkan lewat ikon gembok → Location → Allow, atau pilih area kamu di dropdown.';

    trigger.addEventListener('click', () => {
        if (!navigator.geolocation) {
            showNote(blockedMessage);
            return;
        }

        trigger.disabled = true;
        if (label) label.textContent = 'Mencari…';

        navigator.geolocation.getCurrentPosition((position) => {
            finish();
            const { latitude, longitude } = position.coords;
            pickNearest(latitude, longitude, 'lokasimu');
        }, (error) => {
            finish();
            clearNearest();
            showNote(error.code === 1
                ? blockedMessage
                : 'Lokasi belum terdeteksi. Coba lagi atau pilih area kamu di dropdown.');
        }, { enableHighAccuracy: false, timeout: 8000, maximumAge: 600000 });
    });

    areaSelect?.addEventListener('change', () => {
        const option = areaSelect.selectedOptions[0];
        const lat = Number(option?.dataset.lat);
        const lng = Number(option?.dataset.lng);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
        pickNearest(lat, lng, `area ${option.dataset.label}`);
    });
}
