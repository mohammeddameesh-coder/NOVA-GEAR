(() => {
    const STORAGE_KEY = 'novagear_cart_v2';
    const RECENT_STORAGE_KEY = 'novagear_recent_v2';

    /* =========================================================
       DATA STRUCTURE 1: STACK (LIFO) — Undo Remove from Cart
       Time Complexity: push O(1), pop O(1), peek O(1), isEmpty O(1), size O(1)
       ========================================================= */
    class UndoStack {
        constructor() {
            this.items = [];
        }

        /** Push a removed cart item onto the top of the stack (LIFO). */
        push(item) {
            if (!item) return this.items.length;
            this.items.push(item);
            return this.items.length;
        }

        /** Remove and return the most recently removed item, or null if empty. */
        pop() {
            if (this.isEmpty()) return null;
            return this.items.pop();
        }

        /** Return the top item without removing it, or null if empty. */
        peek() {
            if (this.isEmpty()) return null;
            return this.items[this.items.length - 1];
        }

        /** Check whether the stack has no items. */
        isEmpty() {
            return this.items.length === 0;
        }

        /** Return the current number of stored undo items. */
        size() {
            return this.items.length;
        }
    }

    /* =========================================================
       DATA STRUCTURE 2: SINGLY LINKED LIST — Recently Viewed Products
       Maintains up to 5 most recently viewed products (MRU at head).
       Time Complexity: addToFront O(n) due to deduplication/trim, n <= 5 => O(1) bounded.
       ========================================================= */
    class ListNode {
        constructor(data, next = null) {
            this.data = data;
            this.next = next;
        }
    }

    class RecentlyViewedLinkedList {
        constructor(maxSize = 5) {
            this.head = null;
            this.length = 0;
            this.maxSize = maxSize;
        }

        /**
         * Insert a product at the head of the list.
         * Removes any existing duplicate first, then trims to maxSize.
         */
        addToFront(product) {
            if (!product || !product.id) return;
            this.removeById(product.id);
            const newNode = new ListNode(product, this.head);
            this.head = newNode;
            this.length += 1;
            this.trimToLimit(this.maxSize);
        }

        /** Remove the first node matching the given product id. */
        removeById(id) {
            const targetId = Number(id);
            let prev = null;
            let curr = this.head;

            while (curr !== null) {
                if (Number(curr.data.id) === targetId) {
                    if (prev === null) {
                        this.head = curr.next;
                    } else {
                        prev.next = curr.next;
                    }
                    this.length = Math.max(0, this.length - 1);
                    return true;
                }
                prev = curr;
                curr = curr.next;
            }
            return false;
        }

        /** Keep only the first maxSize nodes and unlink any trailing nodes. */
        trimToLimit(maxSize = 5) {
            if (maxSize <= 0) {
                this.head = null;
                this.length = 0;
                return;
            }
            let curr = this.head;
            let count = 1;

            while (curr !== null && count < maxSize) {
                curr = curr.next;
                count += 1;
            }

            if (curr !== null && curr.next !== null) {
                curr.next = null;
            }

            // Recompute exact length after trimming
            let finalLen = 0;
            let ptr = this.head;
            while (ptr !== null) {
                finalLen += 1;
                ptr = ptr.next;
            }
            this.length = finalLen;
        }

        /** Traverse from head to tail and return product data as an array. */
        toArray() {
            const result = [];
            let curr = this.head;
            while (curr !== null) {
                result.push(curr.data);
                curr = curr.next;
            }
            return result;
        }

        /** Serialize the linked list to a JSON string. */
        serialize() {
            return JSON.stringify(this.toArray());
        }

        /** Save the serialized linked list to localStorage. */
        saveToStorage(storageKey = RECENT_STORAGE_KEY) {
            try {
                localStorage.setItem(storageKey, this.serialize());
            } catch {
                // ignore storage errors
            }
        }

        /** Rebuild a RecentlyViewedLinkedList from a JSON string. */
        static deserialize(rawJson, maxSize = 5) {
            const list = new RecentlyViewedLinkedList(maxSize);
            if (!rawJson) return list;
            try {
                const parsed = JSON.parse(rawJson);
                if (!Array.isArray(parsed)) return list;
                // Insert from tail to head so the original MRU order is preserved
                for (let i = Math.min(parsed.length, maxSize) - 1; i >= 0; i -= 1) {
                    const entry = parsed[i];
                    if (entry && Number(entry.id) > 0) {
                        list.addToFront({
                            id: Number(entry.id),
                            name: String(entry.name || 'منتج'),
                            price: Number(entry.price) || 0,
                            image: String(entry.image || ''),
                            style: String(entry.style || 'media-dark'),
                        });
                    }
                }
            } catch {
                // ignore malformed JSON
            }
            return list;
        }

        /** Load and deserialize the linked list from localStorage. */
        static loadFromStorage(storageKey = RECENT_STORAGE_KEY, maxSize = 5) {
            try {
                const raw = localStorage.getItem(storageKey);
                return RecentlyViewedLinkedList.deserialize(raw, maxSize);
            } catch {
                return new RecentlyViewedLinkedList(maxSize);
            }
        }
    }

    const undoStack = new UndoStack();
    const recentList = RecentlyViewedLinkedList.loadFromStorage(RECENT_STORAGE_KEY, 5);

    const formatEGP = (num) =>
        Math.round(Number(num) || 0).toLocaleString('en-US') + ' ج.م';

    const loadCart = () => {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    };

    const saveCart = (items) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
        } catch {
            // ignore storage errors
        }
    };

    const escapeHtml = (str) =>
        String(str).replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[ch]));

    // Clear cart automatically after successful checkout receipt
    if (document.querySelector('[data-clear-cart="1"]')) {
        saveCart([]);
    }

    const headerCountEl = document.getElementById('headerCartCount');
    const drawerEl = document.getElementById('cartDrawer');
    const backdropEl = document.getElementById('cartBackdrop');
    const drawerItemsEl = document.getElementById('cartDrawerItems');
    const drawerCountEl = document.getElementById('drawerCountLabel');
    const drawerSubtotalEl = document.getElementById('cartDrawerSubtotal');
    const drawerCheckoutLink = document.getElementById('drawerCheckoutLink');
    const toastHost = document.getElementById('toastHost');

    const showToast = (text, options = {}) => {
        if (!toastHost) return;
        const { actionLabel = '', onAction = null, duration = 2600 } = options;

        const el = document.createElement('div');
        el.className = 'toast-item';
        el.innerHTML =
            '<span class="toast-dot"></span>' +
            '<span class="toast-text">' + escapeHtml(text) + '</span>';

        const dismiss = () => {
            el.classList.remove('visible');
            setTimeout(() => el.remove(), 260);
        };

        let hideTimer = null;

        if (actionLabel && typeof onAction === 'function') {
            const actionBtn = document.createElement('button');
            actionBtn.type = 'button';
            actionBtn.className = 'toast-undo-btn';
            actionBtn.textContent = actionLabel;

            let handled = false;
            actionBtn.addEventListener('click', () => {
                if (handled) return;
                handled = true;
                if (hideTimer) clearTimeout(hideTimer);
                dismiss();
                onAction();
            });
            el.appendChild(actionBtn);
        }

        toastHost.appendChild(el);
        requestAnimationFrame(() => el.classList.add('visible'));
        hideTimer = setTimeout(dismiss, duration);
    };

    const openDrawer = () => {
        if (!drawerEl || !backdropEl) return;
        backdropEl.hidden = false;
        requestAnimationFrame(() => {
            drawerEl.classList.add('open');
            backdropEl.classList.add('open');
            drawerEl.setAttribute('aria-hidden', 'false');
        });
        document.body.style.overflow = 'hidden';
    };

    const closeDrawer = () => {
        if (!drawerEl || !backdropEl) return;
        drawerEl.classList.remove('open');
        backdropEl.classList.remove('open');
        drawerEl.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        setTimeout(() => {
            if (!drawerEl.classList.contains('open')) backdropEl.hidden = true;
        }, 250);
    };

    const renderCartPage = (items) => {
        const pageItemsEl = document.getElementById('cartPageItems');
        const payloadInput = document.getElementById('cartPayloadInput');
        const checkoutCount = document.getElementById('checkoutCount');
        const checkoutGrandTotal = document.getElementById('checkoutGrandTotal');
        const checkoutSubmitBtn = document.getElementById('checkoutSubmitBtn');

        if (!pageItemsEl) return;

        const totalQty = items.reduce((sum, i) => sum + i.qty, 0);
        const subtotal = items.reduce((sum, i) => sum + i.price * i.qty, 0);

        if (checkoutCount) checkoutCount.textContent = String(totalQty);
        if (checkoutGrandTotal) checkoutGrandTotal.textContent = formatEGP(subtotal);
        if (payloadInput) {
            payloadInput.value = JSON.stringify(items.map((i) => ({ id: i.id, qty: i.qty })));
        }
        if (checkoutSubmitBtn) {
            checkoutSubmitBtn.disabled = items.length === 0;
        }

        if (items.length === 0) {
            pageItemsEl.innerHTML = `
                <div class="cart-empty-box">
                    <p>سلة المشتريات فارغة حاليًا.</p>
                    <a class="btn btn-primary" href="shop.php">تصفح المنتجات ←</a>
                </div>
            `;
            return;
        }

        pageItemsEl.innerHTML = items.map((item) => `
            <div class="cart-row-item">
                <a href="product.php?id=${item.id}" class="cart-thumb ${escapeHtml(item.style || 'media-dark')}">
                    <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
                </a>
                <div class="cart-row-info">
                    <a href="product.php?id=${item.id}" class="cart-row-title">${escapeHtml(item.name)}</a>
                    <span class="cart-row-unit">${formatEGP(item.price)} للقطعة</span>
                </div>
                <div class="qty-stepper">
                    <button type="button" data-cart-dec="${item.id}" aria-label="تقليل">−</button>
                    <span>${item.qty}</span>
                    <button type="button" data-cart-inc="${item.id}" aria-label="زيادة">+</button>
                </div>
                <strong class="cart-row-total">${formatEGP(item.price * item.qty)}</strong>
                <button type="button" class="cart-remove-btn" data-cart-remove="${item.id}" aria-label="حذف">✕</button>
            </div>
        `).join('');
    };

    const renderCart = () => {
        const items = loadCart();
        const totalQty = items.reduce((sum, i) => sum + i.qty, 0);
        const subtotal = items.reduce((sum, i) => sum + i.price * i.qty, 0);

        if (headerCountEl) {
            headerCountEl.textContent = String(totalQty);
            headerCountEl.classList.toggle('has-items', totalQty > 0);
        }
        if (drawerCountEl) drawerCountEl.textContent = `(${totalQty})`;
        if (drawerSubtotalEl) drawerSubtotalEl.textContent = formatEGP(subtotal);
        if (drawerCheckoutLink) {
            drawerCheckoutLink.classList.toggle('disabled-link', items.length === 0);
        }

        if (drawerItemsEl) {
            if (items.length === 0) {
                drawerItemsEl.innerHTML = `
                    <div class="drawer-empty">
                        <div class="empty-bag">🛒</div>
                        <p>سلتك فارغة الآن</p>
                        <small>أضف معداتك المفضلة من المتجر للطلب بسهولة.</small>
                    </div>
                `;
            } else {
                drawerItemsEl.innerHTML = items.map((item) => `
                    <div class="drawer-item">
                        <a href="product.php?id=${item.id}" class="drawer-thumb ${escapeHtml(item.style || 'media-dark')}">
                            <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
                        </a>
                        <div class="drawer-item-body">
                            <a href="product.php?id=${item.id}" class="drawer-item-title">${escapeHtml(item.name)}</a>
                            <div class="drawer-item-price">${formatEGP(item.price * item.qty)}</div>
                            <div class="drawer-item-controls">
                                <div class="qty-stepper qty-sm">
                                    <button type="button" data-cart-dec="${item.id}">−</button>
                                    <span>${item.qty}</span>
                                    <button type="button" data-cart-inc="${item.id}">+</button>
                                </div>
                                <button type="button" class="drawer-del" data-cart-remove="${item.id}">حذف</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        }

        renderCartPage(items);
    };

    const addToCart = (product) => {
        const items = loadCart();
        const existing = items.find((i) => i.id === product.id);
        if (existing) {
            existing.qty = Math.min(99, existing.qty + 1);
        } else {
            items.push({ ...product, qty: 1 });
        }
        saveCart(items);
        renderCart();
        showToast('تمت إضافة "' + product.name + '" إلى السلة');
    };

    const undoLastRemove = () => {
        if (undoStack.isEmpty()) return;
        const restoredItem = undoStack.pop();
        if (!restoredItem) return;

        const items = loadCart();
        const existing = items.find((i) => i.id === restoredItem.id);
        if (existing) {
            existing.qty = Math.min(99, existing.qty + (Number(restoredItem.qty) || 1));
        } else {
            items.push({
                ...restoredItem,
                qty: Math.max(1, Math.min(99, Number(restoredItem.qty) || 1)),
            });
        }
        saveCart(items);
        renderCart();
        showToast('تمت استعادة "' + restoredItem.name + '" إلى السلة');
    };

    const removeItem = (id) => {
        const items = loadCart();
        const idx = items.findIndex((i) => i.id === id);
        if (idx === -1) return;

        const removedItem = { ...items[idx] };
        undoStack.push(removedItem);

        items.splice(idx, 1);
        saveCart(items);
        renderCart();
        showToast('تم حذف "' + removedItem.name + '" من السلة', {
            actionLabel: 'تراجع',
            onAction: undoLastRemove,
            duration: 5000,
        });
    };

    const updateQty = (id, delta) => {
        const items = loadCart();
        const idx = items.findIndex((i) => i.id === id);
        if (idx === -1) return;

        const nextQty = items[idx].qty + delta;
        if (nextQty <= 0) {
            removeItem(id);
            return;
        }
        items[idx].qty = Math.min(99, nextQty);
        saveCart(items);
        renderCart();
    };

    /* =========================================================
       RECENTLY VIEWED TRACKER & RENDERER (Singly Linked List)
       ========================================================= */
    const trackCurrentProduct = () => {
        const trackerEl = document.querySelector('[data-recent-product="1"]');
        if (!trackerEl) return;

        const productId = Number(trackerEl.dataset.id);
        if (!productId) return;

        recentList.addToFront({
            id: productId,
            name: trackerEl.dataset.name || 'منتج',
            price: Number(trackerEl.dataset.price) || 0,
            image: trackerEl.dataset.image || '',
            style: trackerEl.dataset.style || 'media-dark',
        });
        recentList.saveToStorage(RECENT_STORAGE_KEY);
    };

    const renderRecentlyViewed = () => {
        const sectionEl = document.getElementById('recentlyViewedSection');
        const gridEl = document.getElementById('recentlyViewedGrid');
        if (!sectionEl || !gridEl) return;

        const recentItems = recentList.toArray();
        if (recentItems.length === 0) {
            sectionEl.hidden = true;
            gridEl.innerHTML = '';
            return;
        }

        sectionEl.hidden = false;
        gridEl.innerHTML = recentItems.map((item) => {
            const safeId = Number(item.id);
            const safeName = escapeHtml(item.name);
            const safeImage = escapeHtml(item.image);
            const safeStyle = escapeHtml(item.style || 'media-dark');
            const safePrice = Number(item.price) || 0;
            return `
                <article class="product-card recent-card">
                    <a class="product-media ${safeStyle}" href="product.php?id=${safeId}" aria-label="${safeName}">
                        <img src="${safeImage}" alt="${safeName}" loading="lazy">
                    </a>
                    <div class="product-body recent-card-body">
                        <h3 class="product-title recent-card-title">
                            <a href="product.php?id=${safeId}">${safeName}</a>
                        </h3>
                        <div class="product-footer recent-card-footer">
                            <strong class="price-current recent-price">${Math.round(safePrice).toLocaleString('en-US')} <small>ج.م</small></strong>
                            <button
                                type="button"
                                class="btn-cart-icon recent-add-btn js-add-to-cart"
                                data-id="${safeId}"
                                data-name="${safeName}"
                                data-price="${safePrice}"
                                data-image="${safeImage}"
                                data-style="${safeStyle}"
                                title="أضف إلى السلة"
                                aria-label="أضف ${safeName} إلى السلة"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    };

    // Global click delegation
    document.addEventListener('click', (ev) => {
        const addBtn = ev.target.closest('.js-add-to-cart');
        if (addBtn) {
            ev.preventDefault();
            addToCart({
                id: Number(addBtn.dataset.id),
                name: addBtn.dataset.name || 'منتج',
                price: Number(addBtn.dataset.price) || 0,
                image: addBtn.dataset.image || '',
                style: addBtn.dataset.style || 'media-dark',
            });
            return;
        }

        const incBtn = ev.target.closest('[data-cart-inc]');
        if (incBtn) {
            updateQty(Number(incBtn.dataset.cartInc), 1);
            return;
        }

        const decBtn = ev.target.closest('[data-cart-dec]');
        if (decBtn) {
            updateQty(Number(decBtn.dataset.cartDec), -1);
            return;
        }

        const remBtn = ev.target.closest('[data-cart-remove]');
        if (remBtn) {
            removeItem(Number(remBtn.dataset.cartRemove));
        }
    });

    const openCartBtn = document.getElementById('openCartBtn');
    const closeCartBtn = document.getElementById('closeCartBtn');
    if (openCartBtn) openCartBtn.addEventListener('click', openDrawer);
    if (closeCartBtn) closeCartBtn.addEventListener('click', closeDrawer);
    if (backdropEl) backdropEl.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') closeDrawer();
    });

    const clearCartPageBtn = document.getElementById('clearCartPageBtn');
    if (clearCartPageBtn) {
        clearCartPageBtn.addEventListener('click', () => {
            saveCart([]);
            renderCart();
            showToast('تم إفراغ السلة');
        });
    }

    // Mobile nav toggle
    const menuBtn = document.getElementById('menuToggleBtn');
    const mainNav = document.getElementById('mainNav');
    if (menuBtn && mainNav) {
        menuBtn.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Live order total calculation on product.php
    const detailQty = document.getElementById('detailQty');
    const detailLiveTotal = document.getElementById('detailLiveTotal');
    const detailForm = document.querySelector('.order-form[data-unit-price]');
    if (detailQty && detailLiveTotal && detailForm) {
        const unitPrice = Number(detailForm.dataset.unitPrice) || 0;
        const updateTotal = () => {
            const q = Math.max(1, Math.min(99, parseInt(detailQty.value, 10) || 1));
            detailLiveTotal.textContent = formatEGP(unitPrice * q);
        };
        detailQty.addEventListener('input', updateTotal);
        detailQty.addEventListener('change', updateTotal);
    }

    trackCurrentProduct();
    renderRecentlyViewed();
    renderCart();
})();
