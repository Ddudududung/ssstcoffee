/**
 * Merch cart & in-website checkout drawer (no Tokopedia redirect).
 * Stores cart in localStorage and posts checkout to `POST /pesanan` (OrderController@store).
 */
import { gsap, isReduced, setScrollPaused } from './core';

const STORAGE_KEY = 'ssst_merch_cart_v1';

const formatIDR = (amount) => `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
}[ch]));

function loadCart() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed)
            ? parsed.filter((item) => item && item.id && Number(item.qty) > 0)
            : [];
    } catch {
        return [];
    }
}

function saveCart(items) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    } catch {
        /* ignore storage quota / privacy mode */
    }
}

async function submitOrder(payload) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let response;
    try {
        response = await fetch('/pesanan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify(payload),
        });
    } catch {
        throw new Error('Tidak bisa terhubung ke server. Coba lagi.');
    }

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        throw new Error(firstError || data.message || 'Pesanan gagal dibuat. Coba lagi.');
    }

    return data;
}

export function initCart() {
    const drawer = document.querySelector('[data-cart-drawer]');
    if (!drawer) return;

    const listEl = drawer.querySelector('[data-cart-list]');
    const emptyEl = drawer.querySelector('[data-cart-empty]');
    const titleEl = drawer.querySelector('[data-cart-title]');
    const subtotalEl = drawer.querySelector('[data-cart-subtotal]');
    const footEl = drawer.querySelector('[data-cart-foot]');
    const fabEl = document.querySelector('[data-cart-fab]');
    const countEls = Array.from(document.querySelectorAll('[data-cart-count]'));
    const toastEl = document.querySelector('[data-cart-toast]');

    const viewCart = drawer.querySelector('[data-cart-view="cart"]');
    const viewCheckout = drawer.querySelector('[data-cart-view="checkout"]');
    const viewDone = drawer.querySelector('[data-cart-view="done"]');
    const actionsCart = drawer.querySelector('[data-cart-actions="cart"]');
    const actionsCheckout = drawer.querySelector('[data-cart-actions="checkout"]');

    const toCheckoutBtn = drawer.querySelector('[data-cart-to-checkout]');
    const backBtn = drawer.querySelector('[data-cart-back]');
    const submitBtn = drawer.querySelector('[data-checkout-submit]');
    const doneResetBtn = drawer.querySelector('[data-cart-done-reset]');

    const form = drawer.querySelector('[data-checkout-form]');
    const summaryMini = drawer.querySelector('[data-checkout-summary]');
    const fieldOutlet = drawer.querySelector('[data-field-outlet]');
    const fieldAddress = drawer.querySelector('[data-field-address]');
    const errorEl = drawer.querySelector('[data-checkout-error]');
    const orderCodeEl = drawer.querySelector('[data-order-code]');
    const orderSummaryEl = drawer.querySelector('[data-order-summary]');

    let cart = loadCart();
    let step = 'cart';
    let lastFocus = null;
    let toastTimer = 0;

    const totalItems = () => cart.reduce((sum, item) => sum + Number(item.qty || 0), 0);
    const totalPrice = () => cart.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.qty || 0), 0);

    const showToast = (message) => {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.hidden = false;
        window.clearTimeout(toastTimer);
        if (!isReduced()) {
            gsap.fromTo(toastEl, { y: 12, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.25, ease: 'ssst', overwrite: 'auto' });
        }
        toastTimer = window.setTimeout(() => {
            if (isReduced()) {
                toastEl.hidden = true;
                return;
            }
            gsap.to(toastEl, {
                y: 8,
                autoAlpha: 0,
                duration: 0.22,
                ease: 'power2.in',
                onComplete: () => { toastEl.hidden = true; },
            });
        }, 2000);
    };

    const setStep = (next) => {
        step = next;
        if (viewCart) viewCart.hidden = step !== 'cart';
        if (viewCheckout) viewCheckout.hidden = step !== 'checkout';
        if (viewDone) viewDone.hidden = step !== 'done';
        if (actionsCart) actionsCart.hidden = step !== 'cart';
        if (actionsCheckout) actionsCheckout.hidden = step !== 'checkout';
        if (footEl) footEl.hidden = step === 'done' || (step === 'cart' && cart.length === 0);

        if (titleEl) {
            if (step === 'cart') titleEl.textContent = 'Keranjang';
            else if (step === 'checkout') titleEl.textContent = 'Checkout';
            else titleEl.textContent = 'Konfirmasi';
        }

        if (step === 'checkout' && summaryMini) {
            const count = totalItems();
            const names = cart.map((item) => `${escapeHtml(item.name)} × ${item.qty}`).join(', ');
            summaryMini.innerHTML = `<strong>${count} item</strong> — ${names}`;
        }
        if (errorEl) errorEl.hidden = true;
    };

    const render = () => {
        const count = totalItems();
        const subtotal = totalPrice();

        countEls.forEach((el) => { el.textContent = String(count); });
        if (fabEl) fabEl.hidden = count === 0;
        if (subtotalEl) subtotalEl.textContent = formatIDR(subtotal);

        if (!listEl || !emptyEl) return;

        if (!cart.length) {
            listEl.hidden = true;
            listEl.innerHTML = '';
            emptyEl.hidden = false;
            if (step === 'cart' && footEl) footEl.hidden = true;
            return;
        }

        emptyEl.hidden = true;
        listEl.hidden = false;
        if (step !== 'done' && footEl) footEl.hidden = false;

        listEl.innerHTML = cart.map((item) => `
            <li class="cart-item" data-cart-id="${escapeHtml(item.id)}">
                <div class="cart-item__img">
                    ${item.img
                        ? `<img src="${escapeHtml(item.img)}" alt="${escapeHtml(item.name)}" width="64" height="64">`
                        : `<span aria-hidden="true">SSST</span>`}
                </div>
                <div class="cart-item__info">
                    <div class="cart-item__top">
                        <p class="cart-item__name">${escapeHtml(item.name)}</p>
                        <button type="button" class="cart-item__remove" data-cart-remove="${escapeHtml(item.id)}" aria-label="Hapus ${escapeHtml(item.name)}">
                            <svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 4.5h9M6.2 4.5V3.2h3.6v1.3M5 4.5l.5 8.3h5l.5-8.3"/></svg>
                        </button>
                    </div>
                    <div class="cart-item__bottom">
                        <span class="cart-item__price">${formatIDR(item.price * item.qty)}</span>
                        <div class="qty-ctrl" role="group" aria-label="Jumlah ${escapeHtml(item.name)}">
                            <button type="button" data-cart-dec="${escapeHtml(item.id)}" aria-label="Kurangi jumlah">
                                <svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M3.2 8h9.6"/></svg>
                            </button>
                            <span>${item.qty}</span>
                            <button type="button" data-cart-inc="${escapeHtml(item.id)}" aria-label="Tambah jumlah">
                                <svg class="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M8 3.2v9.6M3.2 8h9.6"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </li>
        `).join('');
    };

    const openDrawer = () => {
        if (drawer.classList.contains('is-open')) return;
        lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
        drawer.inert = false;
        drawer.removeAttribute('inert');
        drawer.setAttribute('aria-hidden', 'false');
        drawer.classList.add('is-open');
        document.documentElement.classList.add('is-locked');
        setScrollPaused(true);
        if (step === 'done') setStep('cart');
        else setStep(step);
        render();
        window.setTimeout(() => {
            drawer.querySelector('.cart-drawer__close')?.focus({ preventScroll: true });
        }, 60);
    };

    const closeDrawer = () => {
        if (!drawer.classList.contains('is-open')) return;
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        drawer.inert = true;
        drawer.setAttribute('inert', '');
        document.documentElement.classList.remove('is-locked');
        setScrollPaused(false);
        if (lastFocus && document.contains(lastFocus)) lastFocus.focus({ preventScroll: true });
    };

    const addItem = (btn) => {
        const id = String(btn.dataset.productId || '').trim();
        const name = String(btn.dataset.productName || 'Merch SSST').trim();
        const price = Number(btn.dataset.productPrice || 0);
        const img = String(btn.dataset.productImg || '').trim();
        if (!id) return;

        const existing = cart.find((item) => item.id === id);
        if (existing) existing.qty += 1;
        else cart.push({ id, name, price, img, qty: 1 });

        saveCart(cart);
        render();

        const orig = btn.textContent;
        btn.textContent = 'Ditambahkan';
        btn.disabled = true;
        window.setTimeout(() => {
            btn.textContent = orig;
            btn.disabled = false;
        }, 900);

        showToast(`${name} masuk ke keranjang`);
    };

    /* Event delegation for add/open/close/qty */
    document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
        btn.addEventListener('click', () => addItem(btn));
    });

    document.querySelectorAll('[data-cart-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            setStep('cart');
            openDrawer();
        });
    });

    drawer.querySelectorAll('[data-cart-close]').forEach((btn) => {
        btn.addEventListener('click', closeDrawer);
    });

    listEl?.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) return;

        const decBtn = target.closest('[data-cart-dec]');
        const incBtn = target.closest('[data-cart-inc]');
        const remBtn = target.closest('[data-cart-remove]');

        if (decBtn) {
            const id = decBtn.getAttribute('data-cart-dec');
            const item = cart.find((x) => x.id === id);
            if (!item) return;
            item.qty -= 1;
            if (item.qty <= 0) cart = cart.filter((x) => x.id !== id);
            saveCart(cart);
            render();
        } else if (incBtn) {
            const id = incBtn.getAttribute('data-cart-inc');
            const item = cart.find((x) => x.id === id);
            if (!item) return;
            item.qty += 1;
            saveCart(cart);
            render();
        } else if (remBtn) {
            const id = remBtn.getAttribute('data-cart-remove');
            cart = cart.filter((x) => x.id !== id);
            saveCart(cart);
            render();
        }
    });

    toCheckoutBtn?.addEventListener('click', () => {
        if (!cart.length) return;
        setStep('checkout');
        drawer.querySelector('#co-name')?.focus({ preventScroll: true });
    });

    backBtn?.addEventListener('click', () => setStep('cart'));

    form?.querySelectorAll('input[name="method"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            const isDelivery = form.querySelector('input[name="method"]:checked')?.value === 'delivery';
            if (fieldOutlet) fieldOutlet.hidden = isDelivery;
            if (fieldAddress) fieldAddress.hidden = !isDelivery;
        });
    });

    const showError = (msg) => {
        if (!errorEl) return;
        errorEl.textContent = msg;
        errorEl.hidden = false;
    };

    const handleSubmit = async () => {
        if (!form) return;
        const name = String(form.elements.namedItem('name')?.value || '').trim();
        const phone = String(form.elements.namedItem('phone')?.value || '').trim();
        const method = form.querySelector('input[name="method"]:checked')?.value || 'pickup';
        const outlet = String(form.elements.namedItem('outlet')?.value || '').trim();
        const address = String(form.elements.namedItem('address')?.value || '').trim();
        const note = String(form.elements.namedItem('note')?.value || '').trim();

        if (name.length < 2) {
            showError('Isi nama lengkap terlebih dahulu.');
            form.elements.namedItem('name')?.focus();
            return;
        }
        if (phone.replace(/\D/g, '').length < 9) {
            showError('Isi nomor WhatsApp yang valid.');
            form.elements.namedItem('phone')?.focus();
            return;
        }
        if (method === 'delivery' && address.length < 10) {
            showError('Isi alamat pengiriman secara lengkap.');
            form.elements.namedItem('address')?.focus();
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        let result;
        try {
            result = await submitOrder({
                customer: { name, phone, method, outlet, address, note },
                items: cart,
            });
        } catch (err) {
            showError(err.message || 'Pesanan gagal dibuat. Coba lagi.');
            if (submitBtn) submitBtn.disabled = false;
            return;
        }
        if (submitBtn) submitBtn.disabled = false;

        if (errorEl) errorEl.hidden = true;
        if (orderCodeEl) orderCodeEl.textContent = result.code;
        if (orderSummaryEl) {
            const lines = cart.map((item) => `<div>${escapeHtml(item.name)} × ${item.qty} — <strong>${formatIDR(item.price * item.qty)}</strong></div>`).join('');
            const destination = method === 'delivery'
                ? `Kirim ke: ${escapeHtml(address)}`
                : `Ambil di: ${escapeHtml(outlet)}`;
            orderSummaryEl.innerHTML = `
                <div><strong>${escapeHtml(name)}</strong> · ${escapeHtml(phone)}</div>
                <div>${destination}</div>
                ${note ? `<div>Catatan: ${escapeHtml(note)}</div>` : ''}
                <hr style="border:0;border-top:1px solid rgba(244,241,234,0.12);margin:10px 0;">
                ${lines}
                <div style="margin-top:8px;">Total: <strong>${formatIDR(totalPrice())}</strong></div>
            `;
        }

        cart = [];
        saveCart(cart);
        form.reset();
        if (fieldOutlet) fieldOutlet.hidden = false;
        if (fieldAddress) fieldAddress.hidden = true;
        render();
        setStep('done');
    };

    submitBtn?.addEventListener('click', handleSubmit);
    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        handleSubmit();
    });

    doneResetBtn?.addEventListener('click', () => {
        closeDrawer();
        window.setTimeout(() => setStep('cart'), 300);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
            event.preventDefault();
            closeDrawer();
        }
    });

    render();
    setStep('cart');
}
