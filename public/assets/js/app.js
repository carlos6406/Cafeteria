document.addEventListener('DOMContentLoaded', () => {
  const CART_KEY = 'aroma_cart_v1';
  const drawer = document.getElementById('cart-drawer');
  const currency = drawer?.getAttribute('data-currency') || window.__AROMA_CURRENCY__ || 'Bs';

  const formatMoney = (value) => {
    const num = Number(value);
    const safe = Number.isFinite(num) && num >= 0 ? num : 0;
    const fixed = safe.toFixed(2);
    const [intPart, decPart] = fixed.split('.');
    const grouped = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return `${currency} ${grouped},${decPart}`;
  };

  const escapeHtml = (str) =>
    String(str)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;');

  const loadCart = () => {
    try {
      const raw = localStorage.getItem(CART_KEY);
      const parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
      return [];
    }
  };

  const saveCart = (items) => {
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(items));
    } catch (e) {}
  };

  // Si venimos de crear un pedido exitosamente, vaciamos el carrito.
  if (document.querySelector('[data-clear-cart-now="1"]')) {
    saveCart([]);
  }

  // Toast sutil para feedback.
  const showToast = (message, tone = 'dark') => {
    let wrap = document.getElementById('aroma-toast-wrap');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.id = 'aroma-toast-wrap';
      wrap.className = 'fixed bottom-5 left-1/2 z-[70] -translate-x-1/2 flex flex-col gap-2 pointer-events-none px-4 w-full max-w-sm items-center';
      document.body.appendChild(wrap);
    }
    const toast = document.createElement('div');
    toast.className = tone === 'error'
      ? 'rounded-full bg-red-700 px-5 py-2.5 text-xs font-semibold text-white shadow-lg transition-all duration-300'
      : 'rounded-full bg-espresso-900 px-5 py-2.5 text-xs font-semibold text-cream shadow-lg transition-all duration-300';
    toast.textContent = message;
    wrap.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(8px)';
      setTimeout(() => toast.remove(), 300);
    }, 2200);
  };

  // Sincronización con el servidor para detectar agotados/cambios de precio.
  let validationMap = new Map();
  let lastWarnings = [];
  const syncCartWithServer = async () => {
    const cart = loadCart();
    if (!cart.length) {
      validationMap.clear();
      lastWarnings = [];
      return;
    }
    try {
      const res = await fetch('/api/cart/validate', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ items: cart.map((i) => ({ id: i.id, qty: i.qty })) }),
      });
      if (!res.ok) return;
      const data = await res.json();
      if (!data.ok || !Array.isArray(data.items)) return;

      validationMap = new Map();
      const updated = [];
      data.items.forEach((srv) => {
        validationMap.set(Number(srv.id), srv);
        updated.push({
          id: Number(srv.id),
          name: String(srv.name || ''),
          price: Number(srv.price || 0),
          image: String(srv.image || ''),
          url: String(srv.url || `/menu/${srv.id}`),
          qty: Number(srv.qty || 1),
          available: Boolean(srv.available),
          stock_qty: srv.stock_qty,
        });
      });
      lastWarnings = Array.isArray(data.warnings) ? data.warnings : [];
      saveCart(updated);
      renderCart();
      renderCheckoutSummary();
    } catch (e) {}
  };

  // Carrito Drawer.
  const countBadges = document.querySelectorAll('[data-cart-count]');
  const itemsWrap = drawer?.querySelector('[data-cart-items]');
  const emptyState = drawer?.querySelector('[data-cart-empty]');
  const footerWrap = drawer?.querySelector('[data-cart-footer]');
  const subtotalEl = drawer?.querySelector('[data-cart-subtotal]');
  const totalEl = drawer?.querySelector('[data-cart-total]');
  const warningEl = drawer?.querySelector('[data-cart-warnings]');
  const checkoutBtn = drawer?.querySelector('[data-cart-checkout-link]');

  const renderCart = () => {
    const cart = loadCart();
    const totalCount = cart.reduce((acc, item) => acc + Math.max(1, Number(item.qty) || 1), 0);

    countBadges.forEach((badge) => {
      badge.textContent = String(totalCount);
      badge.classList.toggle('hidden', totalCount === 0);
    });

    if (!drawer || !itemsWrap || !emptyState || !footerWrap || !totalEl) return;

    if (cart.length === 0) {
      emptyState.classList.remove('hidden');
      itemsWrap.classList.add('hidden');
      itemsWrap.innerHTML = '';
      footerWrap.classList.add('hidden');
      if (warningEl) {
        warningEl.classList.add('hidden');
        warningEl.innerHTML = '';
      }
      return;
    }

    emptyState.classList.add('hidden');
    itemsWrap.classList.remove('hidden');
    footerWrap.classList.remove('hidden');

    let subtotal = 0;
    let availableCount = 0;

    itemsWrap.innerHTML = cart
      .map((item) => {
        const qty = Math.max(1, Number(item.qty) || 1);
        const price = Number(item.price || 0);
        const available = item.available !== false;
        if (available) {
          subtotal += price * qty;
          availableCount += qty;
        }
        const imgHtml = item.image
          ? `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" class="h-full w-full object-cover ${available ? '' : 'opacity-50 grayscale'}">`
          : `<div class="flex h-full w-full items-center justify-center bg-latte text-espresso-500 text-xs font-bold">Café</div>`;

        return `
          <div class="flex gap-3.5 rounded-2xl border ${available ? 'border-sand bg-white' : 'border-red-200 bg-red-50/70'} p-3">
            <a href="${escapeHtml(item.url || '/menu')}" class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-latte">${imgHtml}</a>
            <div class="flex min-w-0 flex-1 flex-col">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <a href="${escapeHtml(item.url || '/menu')}" class="line-clamp-1 text-sm font-semibold text-espresso-900 hover:text-caramel-600">${escapeHtml(item.name)}</a>
                  ${available
                    ? `<p class="text-[11px] text-espresso-500">${formatMoney(price)} c/u</p>`
                    : `<p class="text-[11px] font-semibold text-red-700">Agotado / No disponible</p>`}
                </div>
                <button type="button" data-cart-remove="${Number(item.id)}" aria-label="Quitar" class="shrink-0 rounded-full p-1 text-espresso-400 hover:bg-latte hover:text-red-700">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/></svg>
                </button>
              </div>
              <div class="mt-auto flex items-center justify-between pt-2">
                <div class="inline-flex items-center rounded-full border border-sand bg-cream px-1">
                  <button type="button" data-cart-dec="${Number(item.id)}" ${qty <= 1 ? 'disabled' : ''} class="h-6 w-6 rounded-full text-sm font-bold text-espresso-800 hover:bg-sand/50 disabled:opacity-35">−</button>
                  <span class="min-w-[1.5rem] text-center text-xs font-bold">${qty}</span>
                  <button type="button" data-cart-inc="${Number(item.id)}" ${!available ? 'disabled' : ''} class="h-6 w-6 rounded-full text-sm font-bold text-espresso-800 hover:bg-sand/50 disabled:opacity-35">+</button>
                </div>
                <span class="text-sm font-bold ${available ? 'text-espresso-900' : 'text-red-600 line-through'}">${formatMoney(price * qty)}</span>
              </div>
            </div>
          </div>
        `;
      })
      .join('');

    if (subtotalEl) subtotalEl.textContent = formatMoney(subtotal);
    totalEl.textContent = formatMoney(subtotal);

    if (warningEl) {
      if (lastWarnings.length > 0) {
        warningEl.classList.remove('hidden');
        warningEl.innerHTML = lastWarnings.map((w) => `<p>• ${escapeHtml(w)}</p>`).join('');
      } else {
        warningEl.classList.add('hidden');
        warningEl.innerHTML = '';
      }
    }

    if (checkoutBtn) {
      const disabled = availableCount === 0;
      checkoutBtn.classList.toggle('pointer-events-none', disabled);
      checkoutBtn.classList.toggle('opacity-50', disabled);
    }
  };

  const addToCart = (product, qty = 1) => {
    if (!product || !product.id) return;
    const cart = loadCart();
    const id = Number(product.id);
    const amount = Math.max(1, Number(qty) || 1);
    const maxStock = product.stock_qty !== null && product.stock_qty !== undefined ? Number(product.stock_qty) : null;
    const existing = cart.find((item) => Number(item.id) === id);

    if (existing) {
      const next = Math.max(1, Number(existing.qty) || 1) + amount;
      existing.qty = maxStock !== null ? Math.min(next, maxStock) : next;
      existing.available = true;
    } else {
      cart.push({
        id,
        name: String(product.name || product.title || ''),
        price: Number(product.price || 0),
        image: String(product.image || ''),
        url: String(product.url || `/menu/${id}`),
        qty: maxStock !== null ? Math.min(amount, maxStock) : amount,
        available: true,
        stock_qty: maxStock,
      });
    }
    saveCart(cart);
    renderCart();
    renderCheckoutSummary();
    showToast(`Agregado: ${product.name || product.title}`);
  };

  const openDrawer = () => {
    if (!drawer) return;
    drawer.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    syncCartWithServer();
  };

  const closeDrawer = () => {
    if (!drawer) return;
    drawer.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  };

  document.querySelectorAll('[data-cart-open]').forEach((btn) => btn.addEventListener('click', openDrawer));
  drawer?.querySelectorAll('[data-cart-close]').forEach((btn) => btn.addEventListener('click', closeDrawer));
  drawer?.querySelector('[data-cart-backdrop]')?.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && drawer && !drawer.classList.contains('hidden')) closeDrawer();
  });

  itemsWrap?.addEventListener('click', (e) => {
    const btn = e.target.closest('button');
    if (!btn) return;
    const cart = loadCart();

    if (btn.hasAttribute('data-cart-remove')) {
      const id = Number(btn.getAttribute('data-cart-remove'));
      saveCart(cart.filter((i) => Number(i.id) !== id));
      lastWarnings = [];
      renderCart();
      renderCheckoutSummary();
    } else if (btn.hasAttribute('data-cart-inc')) {
      const id = Number(btn.getAttribute('data-cart-inc'));
      const item = cart.find((i) => Number(i.id) === id);
      if (item) {
        const max = item.stock_qty !== null && item.stock_qty !== undefined ? Number(item.stock_qty) : 99;
        if (Number(item.qty) < max) {
          item.qty = Number(item.qty) + 1;
        } else {
          showToast('Llegaste al stock máximo disponible.', 'error');
        }
      }
      saveCart(cart);
      renderCart();
      renderCheckoutSummary();
    } else if (btn.hasAttribute('data-cart-dec')) {
      const id = Number(btn.getAttribute('data-cart-dec'));
      const item = cart.find((i) => Number(i.id) === id);
      if (item && Number(item.qty) > 1) item.qty = Number(item.qty) - 1;
      saveCart(cart);
      renderCart();
      renderCheckoutSummary();
    }
  });

  drawer?.querySelector('[data-cart-clear]')?.addEventListener('click', () => {
    saveCart([]);
    lastWarnings = [];
    renderCart();
    renderCheckoutSummary();
  });

  // Botón agregar rápido en tarjetas.
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn || btn.disabled) return;
    try {
      const product = JSON.parse(btn.getAttribute('data-product') || '{}');
      addToCart(product, 1);
    } catch (err) {
      return;
    }
    const addIcon = btn.querySelector('[data-add-icon]');
    const addedIcon = btn.querySelector('[data-added-icon]');
    if (addIcon && addedIcon) {
      addIcon.classList.add('hidden');
      addedIcon.classList.remove('hidden');
      btn.classList.add('btn-added-pop');
      setTimeout(() => {
        addIcon.classList.remove('hidden');
        addedIcon.classList.add('hidden');
        btn.classList.remove('btn-added-pop');
      }, 1250);
    }
  });

  // Detalle de producto: selector de cantidad + agregar.
  const detailWrap = document.querySelector('[data-detail-cart]');
  if (detailWrap) {
    const qtyEl = detailWrap.querySelector('[data-qty-value]');
    const decBtn = detailWrap.querySelector('[data-qty-dec]');
    const incBtn = detailWrap.querySelector('[data-qty-inc]');
    const addBtn = detailWrap.querySelector('[data-detail-add]');
    const maxAttr = detailWrap.getAttribute('data-max-stock');
    const maxStock = maxAttr !== null && maxAttr !== '' ? Number(maxAttr) : 99;
    let qty = 1;

    const syncQty = () => {
      if (qtyEl) qtyEl.textContent = String(qty);
      if (decBtn) decBtn.disabled = qty <= 1;
      if (incBtn) incBtn.disabled = qty >= maxStock;
    };
    decBtn?.addEventListener('click', () => { if (qty > 1) { qty--; syncQty(); } });
    incBtn?.addEventListener('click', () => { if (qty < maxStock) { qty++; syncQty(); } });
    addBtn?.addEventListener('click', () => {
      if (addBtn.disabled) return;
      try {
        const product = JSON.parse(addBtn.getAttribute('data-product') || '{}');
        addToCart(product, qty);
        qty = 1;
        syncQty();
      } catch (err) {}
    });
    syncQty();
  }

  // Checkout page summary & promo code check.
  const checkoutForm = document.getElementById('checkout-form');
  let appliedDiscount = 0;
  let appliedPromoMessage = '';

  const renderCheckoutSummary = () => {
    if (!checkoutForm) return;
    const listEl = document.getElementById('checkout-items');
    const hiddenJson = document.getElementById('checkout-cart-json');
    const emptyBox = document.getElementById('checkout-empty');
    const mainGrid = document.getElementById('checkout-grid');
    const subtotalEl2 = document.getElementById('checkout-subtotal');
    const discountRow = document.getElementById('checkout-discount-row');
    const discountEl = document.getElementById('checkout-discount');
    const totalEl2 = document.getElementById('checkout-total');
    const submitBtn = document.getElementById('checkout-submit');
    const warnBox = document.getElementById('checkout-warnings');

    const cart = loadCart();
    if (cart.length === 0) {
      emptyBox?.classList.remove('hidden');
      mainGrid?.classList.add('hidden');
      return;
    }
    emptyBox?.classList.add('hidden');
    mainGrid?.classList.remove('hidden');

    let subtotal = 0;
    let availableCount = 0;
    const payload = [];

    if (listEl) {
      listEl.innerHTML = cart.map((item) => {
        const qty = Math.max(1, Number(item.qty) || 1);
        const price = Number(item.price || 0);
        const available = item.available !== false;
        if (available) {
          subtotal += price * qty;
          availableCount += qty;
          payload.push({ id: item.id, qty });
        }
        return `
          <div class="flex items-center justify-between gap-3 py-3 text-sm ${available ? '' : 'opacity-60'}">
            <div class="min-w-0">
              <p class="font-semibold text-espresso-900 truncate">${escapeHtml(item.name)}</p>
              <p class="text-xs text-espresso-500">${available ? `${qty} × ${formatMoney(price)}` : 'Agotado — se omitirá del pedido'}</p>
            </div>
            <span class="font-semibold text-espresso-900 shrink-0">${formatMoney(price * qty)}</span>
          </div>
        `;
      }).join('');
    }

    if (hiddenJson) hiddenJson.value = JSON.stringify(payload);
    if (subtotalEl2) subtotalEl2.textContent = formatMoney(subtotal);

    const disc = Math.min(subtotal, Math.max(0, appliedDiscount));
    if (discountRow && discountEl) {
      discountRow.classList.toggle('hidden', disc <= 0);
      discountEl.textContent = `− ${formatMoney(disc)}`;
    }
    if (totalEl2) totalEl2.textContent = formatMoney(Math.max(0, subtotal - disc));
    if (submitBtn) submitBtn.disabled = availableCount === 0;

    if (warnBox) {
      if (lastWarnings.length > 0) {
        warnBox.classList.remove('hidden');
        warnBox.innerHTML = lastWarnings.map((w) => `<p>• ${escapeHtml(w)}</p>`).join('');
      } else {
        warnBox.classList.add('hidden');
      }
    }
  };

  if (checkoutForm) {
    renderCheckoutSummary();
    syncCartWithServer();

    // Mostrar/ocultar campo de dirección según método de entrega.
    const deliveryRadios = checkoutForm.querySelectorAll('input[name="delivery_method"]');
    const addressWrap = document.getElementById('checkout-address-wrap');
    const addressInput = document.getElementById('checkout-address');
    const syncDelivery = () => {
      const checked = checkoutForm.querySelector('input[name="delivery_method"]:checked');
      const isDelivery = checked && checked.value === 'delivery';
      addressWrap?.classList.toggle('hidden', !isDelivery);
      if (addressInput) addressInput.required = Boolean(isDelivery);
    };
    deliveryRadios.forEach((r) => r.addEventListener('change', syncDelivery));
    syncDelivery();

    // Validar código promocional.
    const promoBtn = document.getElementById('checkout-apply-promo');
    const promoInput = document.getElementById('checkout-promo-code');
    const promoMsg = document.getElementById('checkout-promo-msg');
    promoBtn?.addEventListener('click', async () => {
      const code = (promoInput?.value || '').trim();
      const cart = loadCart();
      if (!promoMsg) return;
      if (!code) {
        appliedDiscount = 0;
        promoMsg.className = 'mt-1.5 text-xs text-espresso-500';
        promoMsg.textContent = 'Ingresa un código promocional.';
        renderCheckoutSummary();
        return;
      }
      promoBtn.disabled = true;
      try {
        const res = await fetch('/api/promotions/check', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({ code, items: cart.map((i) => ({ id: i.id, qty: i.qty })) }),
        });
        const data = await res.json();
        if (data.ok) {
          appliedDiscount = Number(data.discount || 0);
          appliedPromoMessage = data.message || 'Promoción aplicada.';
          promoMsg.className = 'mt-1.5 text-xs font-semibold text-emerald-700';
          promoMsg.textContent = appliedPromoMessage;
        } else {
          appliedDiscount = 0;
          promoMsg.className = 'mt-1.5 text-xs font-medium text-red-700';
          promoMsg.textContent = data.message || 'Código no válido.';
        }
      } catch (e) {
        promoMsg.className = 'mt-1.5 text-xs text-red-700';
        promoMsg.textContent = 'No se pudo validar el código.';
      } finally {
        promoBtn.disabled = false;
        renderCheckoutSummary();
      }
    });
  }

  // Galería de producto.
  const mainImage = document.getElementById('product-main-image');
  document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const src = thumb.getAttribute('data-src');
      if (!src || !mainImage) return;
      mainImage.setAttribute('src', src);
      document.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
        t.classList.remove('border-caramel-500');
        t.classList.add('border-transparent');
      });
      thumb.classList.remove('border-transparent');
      thumb.classList.add('border-caramel-500');
    });
  });

  // Menú móvil público.
  const menuToggle = document.querySelector('[data-menu-toggle]');
  const menuPanel = document.querySelector('[data-menu-panel]');
  if (menuToggle && menuPanel) {
    const openIcon = menuToggle.querySelector('[data-menu-open]');
    const closeIcon = menuToggle.querySelector('[data-menu-close]');
    menuToggle.addEventListener('click', () => {
      const isOpen = !menuPanel.classList.contains('hidden');
      menuPanel.classList.toggle('hidden', isOpen);
      openIcon?.classList.toggle('hidden', !isOpen);
      closeIcon?.classList.toggle('hidden', isOpen);
      menuToggle.setAttribute('aria-expanded', String(!isOpen));
    });
  }

  // Confirmación en formularios/botones destructivos.
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    const msg = el.getAttribute('data-confirm') || '¿Confirmas esta acción?';
    if (el.tagName === 'FORM') {
      el.addEventListener('submit', (e) => {
        if (!window.confirm(msg)) e.preventDefault();
      });
    } else {
      el.addEventListener('click', (e) => {
        if (!window.confirm(msg)) e.preventDefault();
      });
    }
  });

  // Vista previa de imágenes en admin.
  document.querySelectorAll('[data-preview-input]').forEach((input) => {
    input.addEventListener('change', () => {
      const target = document.querySelector(input.getAttribute('data-preview-input'));
      if (!target || !input.files || !input.files[0]) return;
      target.src = URL.createObjectURL(input.files[0]);
      target.classList.remove('hidden');
    });
  });

  // Animación sutil al hacer scroll.
  const reveals = document.querySelectorAll('[data-reveal]');
  if (reveals.length) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
      reveals.forEach((el) => el.classList.add('is-visible'));
    } else {
      const obs = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.1 });
      reveals.forEach((el) => obs.observe(el));
    }
  }

  // Carruseles horizontales infinitos con movimiento automático continuo (loop sin saltos).
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('[data-infinite-carousel]').forEach((root) => {
    const viewport = root.querySelector('[data-carousel-viewport]');
    const track = root.querySelector('[data-carousel-track]');
    if (!viewport || !track) return;

    const originals = Array.from(track.children);
    if (originals.length === 0) return;

    const prevBtns = root.querySelectorAll('[data-carousel-prev]');
    const nextBtns = root.querySelectorAll('[data-carousel-next]');
    const speed = Math.max(12, Math.min(80, Number(root.getAttribute('data-speed') || 28)));
    const direction = root.getAttribute('data-direction') === 'right' ? -1 : 1;

    const GAP = 20; // Debe coincidir con gap: 1.25rem en CSS
    let slideWidth = 270;
    let singleSetWidth = 0;
    let offset = 0;
    let tweenRemaining = 0;

    let isHoverPaused = false;
    let isFocusPaused = false;
    let isDragging = false;
    let isTouching = false;
    let touchResumeTimer = null;
    let dragStartX = 0;
    let dragStartOffset = 0;
    let dragMoved = false;
    let touchStartX = 0;
    let touchStartY = 0;
    let touchStartOffset = 0;
    let touchAxis = null; // 'x' | 'y' | null

    const computeSlideWidth = (vw) => {
      if (vw < 640) return Math.max(220, Math.floor((vw - GAP * 0.25) / 1.25));
      if (vw < 1024) return Math.max(240, Math.floor((vw - GAP * 1.25) / 2.25));
      if (vw < 1280) return Math.max(260, Math.floor((vw - GAP * 2.25) / 3.25));
      return Math.max(270, Math.floor((vw - GAP * 3.2) / 4.2));
    };

    const normalizeOffset = () => {
      if (singleSetWidth <= 0) return;
      while (offset >= singleSetWidth) offset -= singleSetWidth;
      while (offset < 0) offset += singleSetWidth;
    };

    const applyTransform = () => {
      track.style.transform = `translate3d(${(-offset).toFixed(2)}px, 0, 0)`;
    };

    const buildLoop = () => {
      const vw = viewport.clientWidth || window.innerWidth || 1000;
      slideWidth = computeSlideWidth(vw);
      root.style.setProperty('--slide-w', `${slideWidth}px`);

      // Limpia clones previos antes de reconstruir.
      track.querySelectorAll('[data-carousel-clone="1"]').forEach((n) => n.remove());

      const step = slideWidth + GAP;
      singleSetWidth = originals.length * step;
      if (singleSetWidth <= 0) return;

      // Clonamos suficientes copias para cubrir viewport + 1 ciclo completo extra (cero espacios vacíos).
      const neededCopies = Math.max(2, Math.ceil((vw + singleSetWidth) / singleSetWidth));
      for (let c = 0; c < neededCopies; c++) {
        originals.forEach((orig) => {
          const clone = orig.cloneNode(true);
          clone.setAttribute('aria-hidden', 'true');
          clone.setAttribute('data-carousel-clone', '1');
          clone.querySelectorAll('a, button').forEach((el) => el.setAttribute('tabindex', '-1'));
          track.appendChild(clone);
        });
      }

      normalizeOffset();
      applyTransform();
    };

    buildLoop();

    // Si corre hacia la derecha, arrancamos en el medio para nunca ver borde izquierdo.
    if (direction < 0 && singleSetWidth > 0) {
      offset = singleSetWidth / 2;
      normalizeOffset();
      applyTransform();
    }

    const nudge = (dir) => {
      const step = slideWidth + GAP;
      tweenRemaining += dir * step;
    };

    prevBtns.forEach((btn) => btn.addEventListener('click', () => nudge(-1)));
    nextBtns.forEach((btn) => btn.addEventListener('click', () => nudge(1)));

    // Pausa elegante al pasar el mouse o enfocar con teclado.
    viewport.addEventListener('mouseenter', () => { isHoverPaused = true; });
    viewport.addEventListener('mouseleave', () => { isHoverPaused = false; });
    viewport.addEventListener('focusin', () => { isFocusPaused = true; });
    viewport.addEventListener('focusout', () => { isFocusPaused = false; });

    // Navegación por teclado.
    viewport.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        nudge(1);
      } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        nudge(-1);
      }
    });

    // Arrastre con mouse en escritorio (sin disparar clics accidentales).
    viewport.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      if (e.target.closest('button')) return;
      isDragging = true;
      dragMoved = false;
      tweenRemaining = 0;
      dragStartX = e.clientX;
      dragStartOffset = offset;
    });

    window.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      const dx = e.clientX - dragStartX;
      if (Math.abs(dx) > 6) {
        dragMoved = true;
        viewport.classList.add('is-dragging');
      }
      if (dragMoved) {
        offset = dragStartOffset - dx;
        normalizeOffset();
        applyTransform();
      }
    });

    const endMouseDrag = () => {
      if (!isDragging) return;
      isDragging = false;
      viewport.classList.remove('is-dragging');
      if (dragMoved) {
        const suppress = (ev) => {
          ev.preventDefault();
          ev.stopPropagation();
        };
        viewport.addEventListener('click', suppress, { capture: true, once: true });
        setTimeout(() => {
          viewport.removeEventListener('click', suppress, { capture: true });
        }, 60);
      }
    };
    window.addEventListener('pointerup', endMouseDrag);
    window.addEventListener('pointercancel', endMouseDrag);

    // Desplazamiento táctil fluido en móviles (sin bloquear el scroll vertical de la página).
    viewport.addEventListener('touchstart', (e) => {
      if (e.touches.length !== 1) return;
      if (touchResumeTimer) clearTimeout(touchResumeTimer);
      isTouching = true;
      touchAxis = null;
      tweenRemaining = 0;
      touchStartX = e.touches[0].clientX;
      touchStartY = e.touches[0].clientY;
      touchStartOffset = offset;
    }, { passive: true });

    viewport.addEventListener('touchmove', (e) => {
      if (!isTouching || e.touches.length !== 1) return;
      const dx = e.touches[0].clientX - touchStartX;
      const dy = e.touches[0].clientY - touchStartY;
      if (touchAxis === null && (Math.abs(dx) > 6 || Math.abs(dy) > 6)) {
        touchAxis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
      }
      if (touchAxis === 'x') {
        offset = touchStartOffset - dx;
        normalizeOffset();
        applyTransform();
      }
    }, { passive: true });

    const endTouch = () => {
      if (!isTouching) return;
      touchAxis = null;
      if (touchResumeTimer) clearTimeout(touchResumeTimer);
      touchResumeTimer = setTimeout(() => {
        isTouching = false;
      }, 1400);
    };
    viewport.addEventListener('touchend', endTouch, { passive: true });
    viewport.addEventListener('touchcancel', endTouch, { passive: true });

    // Recálculo limpio en resize.
    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(buildLoop, 150);
    }, { passive: true });

    // Loop continuo suave con requestAnimationFrame.
    let lastTime = performance.now();
    const tick = (now) => {
      const dt = Math.min(0.05, Math.max(0, (now - lastTime) / 1000));
      lastTime = now;

      let changed = false;
      if (Math.abs(tweenRemaining) > 0.4) {
        const move = tweenRemaining * Math.min(1, dt * 8.5);
        offset += move;
        tweenRemaining -= move;
        if (Math.abs(tweenRemaining) <= 0.4) {
          offset += tweenRemaining;
          tweenRemaining = 0;
        }
        changed = true;
      } else if (!reducedMotion && !isHoverPaused && !isFocusPaused && !isDragging && !isTouching && singleSetWidth > 0) {
        offset += direction * speed * dt;
        changed = true;
      }

      if (changed) {
        normalizeOffset();
        applyTransform();
      }

      window.requestAnimationFrame(tick);
    };
    window.requestAnimationFrame(tick);
  });

  // Copiar código promocional.
  document.querySelectorAll('[data-copy-code]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const code = btn.getAttribute('data-copy-code') || '';
      if (!code) return;
      try {
        await navigator.clipboard.writeText(code);
        showToast(`Código ${code} copiado`);
      } catch (e) {
        showToast(`Código: ${code}`);
      }
    });
  });

  renderCart();
});
