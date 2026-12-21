/**
 * Menu explorer: category tabs, item → photo swap, keyboard support.
 * Preloads/decodes images and handles load errors gracefully so mobile taps
 * never leave a blank frame or broken image stuck mid-animation.
 */
import { gsap, ScrollTrigger, isReduced, scrollToHash } from './core';

export function initMenu() {
    const tabs = Array.from(document.querySelectorAll('[data-menu-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-menu-panel]'));
    const frame = document.querySelector('[data-menu-frame]');
    const img = document.querySelector('[data-menu-img]');
    const empty = document.querySelector('[data-menu-empty]');
    const emptyText = document.querySelector('[data-menu-empty-text]');
    const caption = document.querySelector('[data-menu-caption]');
    if (!tabs.length && !panels.length) return;

    const allItems = () => Array.from(document.querySelectorAll('.menu-item'));
    let photoToken = 0;

    function resetMediaVisibility() {
        if (frame) {
            gsap.killTweensOf(frame);
            gsap.set(frame, { clearProps: 'opacity,visibility,transform' });
        }
    }

    function selectItem(item, { animate = true } = {}) {
        if (!item) return;

        allItems().forEach((el) => el.classList.toggle('is-active', el === item));

        const name = item.dataset.name || 'Menu SSST';
        const src = (item.dataset.img || '').trim();

        resetMediaVisibility();

        if (caption) {
            caption.textContent = `${name}.`;
            gsap.killTweensOf(caption);
            if (animate && !isReduced()) {
                gsap.fromTo(caption, { y: 6, opacity: 0, rotation: -2 }, {
                    y: 0, opacity: 1, rotation: -2, duration: 0.35, ease: 'ssst', overwrite: 'auto',
                    clearProps: 'transform,opacity',
                });
            } else {
                gsap.set(caption, { clearProps: 'transform,opacity,visibility' });
            }
        }

        const token = ++photoToken;

        const showFallback = (label = `Foto: ${name}`) => {
            if (token !== photoToken) return;
            if (img) {
                gsap.killTweensOf(img);
                img.hidden = true;
                img.removeAttribute('src');
                gsap.set(img, { clearProps: 'transform,opacity,visibility' });
            }
            if (empty) {
                gsap.killTweensOf(empty);
                empty.hidden = false;
                if (emptyText) emptyText.textContent = label;
                if (animate && !isReduced()) {
                    gsap.fromTo(empty, { opacity: 0 }, {
                        opacity: 1, duration: 0.3, ease: 'ssst', overwrite: 'auto', clearProps: 'opacity',
                    });
                } else {
                    gsap.set(empty, { clearProps: 'opacity,visibility' });
                }
            }
        };

        if (!src || !img) {
            showFallback();
            return;
        }

        const revealLoadedImage = () => {
            if (token !== photoToken) return;
            if (empty) {
                gsap.killTweensOf(empty);
                empty.hidden = true;
                gsap.set(empty, { clearProps: 'opacity,visibility' });
            }
            gsap.killTweensOf(img);
            img.hidden = false;
            img.alt = `${name} — SSST Coffee`;

            if (animate && !isReduced()) {
                gsap.fromTo(img, { opacity: 0, scale: 1.03 }, {
                    opacity: 1, scale: 1, duration: 0.42, ease: 'ssst', overwrite: 'auto',
                    clearProps: 'transform,opacity',
                });
            } else {
                gsap.set(img, { clearProps: 'transform,opacity,visibility' });
            }
        };

        /* If the image is already showing this exact URL, keep it crisp. */
        if (!img.hidden && img.getAttribute('src') === src && img.complete && img.naturalWidth > 0) {
            revealLoadedImage();
            return;
        }

        const startLoadAndSwap = () => {
            if (token !== photoToken) return;

            const preloader = new Image();
            preloader.onload = () => {
                if (token !== photoToken) return;
                img.src = src;
                if (typeof img.decode === 'function') {
                    img.decode().catch(() => {}).finally(revealLoadedImage);
                } else {
                    revealLoadedImage();
                }
            };
            preloader.onerror = () => {
                if (token !== photoToken) return;
                showFallback(`Foto tidak tersedia: ${name}`);
            };
            preloader.src = src;
        };

        if (animate && !isReduced() && !img.hidden) {
            gsap.killTweensOf(img);
            gsap.to(img, {
                opacity: 0,
                duration: 0.16,
                ease: 'power2.in',
                overwrite: 'auto',
                onComplete: startLoadAndSwap,
            });
        } else {
            startLoadAndSwap();
        }
    }

    function activateTab(slug, { focus = false } = {}) {
        const tab = tabs.find((t) => t.dataset.menuTab === slug);
        if (!tab) return;

        tabs.forEach((t) => {
            const on = t === tab;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
        });

        panels.forEach((panel) => {
            panel.hidden = panel.dataset.menuPanel !== slug;
        });

        if (focus) tab.focus({ preventScroll: true });

        /* Keep the active tab centred in the horizontal scroller without moving the page. */
        const scroller = tab.parentElement;
        if (scroller && scroller.scrollWidth > scroller.clientWidth + 2) {
            const tabRect = tab.getBoundingClientRect();
            const scrollerRect = scroller.getBoundingClientRect();
            const left = scroller.scrollLeft + (tabRect.left - scrollerRect.left)
                - (scroller.clientWidth - tabRect.width) / 2;
            scroller.scrollTo({ left: Math.max(0, left), behavior: isReduced() ? 'auto' : 'smooth' });
        }

        const panel = panels.find((p) => p.dataset.menuPanel === slug);
        if (!panel) return;

        const panelItems = Array.from(panel.querySelectorAll('.menu-item'));
        const chosen = panel.querySelector('.menu-item.is-active') || panelItems[0];

        if (chosen) {
            selectItem(chosen);
        } else {
            /* Category exists but has no items yet: show an honest placeholder. */
            photoToken++;
            resetMediaVisibility();
            if (img) {
                gsap.killTweensOf(img);
                img.hidden = true;
                img.removeAttribute('src');
                gsap.set(img, { clearProps: 'transform,opacity,visibility' });
            }
            if (empty) {
                gsap.killTweensOf(empty);
                empty.hidden = false;
                if (emptyText) emptyText.textContent = 'Belum ada item di kategori ini.';
                if (!isReduced()) {
                    gsap.fromTo(empty, { opacity: 0 }, {
                        opacity: 1, duration: 0.3, ease: 'ssst', overwrite: 'auto', clearProps: 'opacity',
                    });
                } else {
                    gsap.set(empty, { clearProps: 'opacity,visibility' });
                }
            }
            if (caption) {
                caption.textContent = `${tab.textContent.trim()}.`;
                if (!isReduced()) {
                    gsap.fromTo(caption, { y: 6, opacity: 0, rotation: -2 }, {
                        y: 0, opacity: 1, rotation: -2, duration: 0.35, ease: 'ssst', overwrite: 'auto',
                        clearProps: 'transform,opacity',
                    });
                } else {
                    gsap.set(caption, { clearProps: 'transform,opacity,visibility' });
                }
            }
        }

        if (panelItems.length && !isReduced()) {
            gsap.fromTo(panelItems, { y: 12, opacity: 0 }, {
                y: 0, opacity: 1, duration: 0.38, stagger: 0.04, overwrite: 'auto',
                clearProps: 'transform,opacity',
            });
        }

        if (window.matchMedia('(min-width: 900px)').matches) {
            window.setTimeout(() => ScrollTrigger.refresh(), 60);
        }
    }

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            if (!tab.classList.contains('is-active')) activateTab(tab.dataset.menuTab);
        });

        tab.addEventListener('keydown', (event) => {
            const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
            if (!keys.includes(event.key)) return;
            event.preventDefault();

            let next = i;
            if (event.key === 'ArrowRight') next = (i + 1) % tabs.length;
            else if (event.key === 'ArrowLeft') next = (i - 1 + tabs.length) % tabs.length;
            else if (event.key === 'Home') next = 0;
            else if (event.key === 'End') next = tabs.length - 1;

            activateTab(tabs[next].dataset.menuTab, { focus: true });
        });
    });

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    allItems().forEach((item) => {
        item.addEventListener('click', () => selectItem(item));
        item.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'mouse' || !finePointer.matches) return;
            if (!item.classList.contains('is-active')) selectItem(item);
        });
    });

    /* Delivery shortcuts send people to the outlet cards, where the real links live. */
    document.querySelectorAll('[data-delivery]').forEach((button) => {
        button.addEventListener('click', () => scrollToHash('#outlet'));
    });

    /* Ensure initial image errors also fall back cleanly. */
    img?.addEventListener('error', () => {
        if (img.hidden) return;
        const active = document.querySelector('.menu-item.is-active');
        const label = active?.dataset.name ? `Foto tidak tersedia: ${active.dataset.name}` : 'Foto tidak tersedia.';
        img.hidden = true;
        img.removeAttribute('src');
        if (empty) {
            empty.hidden = false;
            if (emptyText) emptyText.textContent = label;
        }
    });

    /* Initial state: first server-rendered tab/panel wins, photo stays instant. */
    const initialTab = tabs.find((t) => t.classList.contains('is-active')) || tabs[0];
    if (initialTab) {
        const slug = initialTab.dataset.menuTab;
        tabs.forEach((t) => {
            const on = t === initialTab;
            t.tabIndex = on ? 0 : -1;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.menuPanel !== slug;
        });
        const initialPanel = panels.find((p) => !p.hidden);
        const chosen = initialPanel?.querySelector('.menu-item.is-active') || initialPanel?.querySelector('.menu-item');
        if (chosen) selectItem(chosen, { animate: false });
    }
}
