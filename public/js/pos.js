// Kasir WarungKu — katalog, keranjang, dan penyimpanan transaksi.
(() => {
  const root = document.getElementById('pos');
  if (!root) return;

  const products = JSON.parse(document.getElementById('pos-data').textContent);
  const byId = new Map(products.map((p) => [p.id, p]));
  const cart = new Map(); // product id -> quantity
  const priceTypes = new Map(); // product id -> 'satuan' | 'grosir'
  const state = { category: 'all', query: '', method: 'tunai', saving: false };

  const $ = (id) => document.getElementById(id);
  const el = {
    grid: $('pos-grid'), empty: $('pos-empty'), search: $('pos-search'), chips: $('pos-chips'),
    cart: $('pos-cart'), items: $('cart-items'), total: $('cart-total'), save: $('cart-save'),
    clear: $('cart-clear'), msg: $('cart-msg'), customer: $('customer-name'), customerWrap: $('customer-wrap'),
    bar: $('cart-bar'), barCount: $('cart-bar-count'), barTotal: $('cart-bar-total'),
    backdrop: $('cart-backdrop'), close: $('cart-close'), toast: $('toast'),
  };

  const rp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const initial = (name) => esc(name.trim().charAt(0).toUpperCase());
  const hasWholesale = (p) => p && p.wholesale_price !== null && p.wholesale_price !== undefined;
  const activeType = (p) => (hasWholesale(p) && priceTypes.get(p.id) === 'grosir') ? 'grosir' : 'satuan';
  const activePrice = (p) => activeType(p) === 'grosir' ? Number(p.wholesale_price) : Number(p.price);

  /* ---------- Katalog ---------- */
  function renderCatalog() {
    const q = state.query.trim().toLowerCase();
    const list = products.filter((p) =>
      (state.category === 'all' || String(p.category_id) === state.category) &&
      (!q || p.name.toLowerCase().includes(q))
    );

    el.empty.hidden = list.length > 0;
    el.grid.innerHTML = list.map((p) => {
      const inCart = cart.get(p.id) || 0;
      const left = p.stock - inCart;
      const out = p.stock <= 0;
      const stockText = out ? 'Habis' : `Stok ${left}`;
      const stockClass = out ? 'out' : (p.low ? 'low' : '');
      const thumb = p.photo ? `<img src="${esc(p.photo)}" alt="" loading="lazy">` : initial(p.name);
      const wholesaleHtml = hasWholesale(p)
        ? `<div class="wholesale-tag num">Grosir: ${rp(p.wholesale_price)}</div>`
        : '';
      return `<button type="button" class="product" data-id="${p.id}" ${out || left <= 0 ? 'disabled' : ''}>
        <div class="thumb">${thumb}</div>
        <div class="name">${esc(p.name)}</div>
        <div class="price-group">
          <div class="price num">${rp(p.price)}</div>
          ${wholesaleHtml}
        </div>
        <div class="stock ${stockClass}">${stockText}${inCart ? ` · di keranjang ${inCart}` : ''}</div>
      </button>`;
    }).join('');
  }

  /* ---------- Keranjang ---------- */
  function totals() {
    let sum = 0, count = 0;
    cart.forEach((qty, id) => {
      const p = byId.get(id);
      if (p) {
        sum += activePrice(p) * qty;
        count += qty;
      }
    });
    return { sum, count };
  }

  function renderCart() {
    if (cart.size === 0) {
      el.items.innerHTML = '<div class="empty"><strong>Keranjang masih kosong.</strong>Pilih produk di katalog untuk memulai transaksi.</div>';
    } else {
      el.items.innerHTML = [...cart].map(([id, qty]) => {
        const p = byId.get(id);
        const type = activeType(p);
        const unitPrice = activePrice(p);
        const typeSwitch = hasWholesale(p)
          ? `<div class="cart-price-switch" role="group" aria-label="Pilih tipe harga ${esc(p.name)}">
               <button type="button" data-act="type" data-type="satuan" class="${type === 'satuan' ? 'active' : ''}">Satuan</button>
               <button type="button" data-act="type" data-type="grosir" class="${type === 'grosir' ? 'active' : ''}">Grosir</button>
             </div>`
          : '';
        return `<div class="cart-line" data-id="${id}">
          <div>
            <div class="n">${esc(p.name)}</div>
            <div class="u num">${rp(unitPrice)} / ${type === 'grosir' ? 'grosir' : 'satuan'}</div>
            ${typeSwitch}
          </div>
          <div class="sub num">${rp(unitPrice * qty)}</div>
          <div class="ctrl">
            <div class="qty">
              <button type="button" data-act="dec" aria-label="Kurangi ${esc(p.name)}">−</button>
              <output aria-live="polite">${qty}</output>
              <button type="button" data-act="inc" aria-label="Tambah ${esc(p.name)}" ${qty >= p.stock ? 'disabled' : ''}>+</button>
            </div>
            <button type="button" class="icon-btn danger" data-act="remove" aria-label="Hapus ${esc(p.name)}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg></button>
          </div>
        </div>`;
      }).join('');
    }

    const { sum, count } = totals();
    el.total.textContent = rp(sum);
    el.barTotal.textContent = rp(sum);
    el.barCount.textContent = count > 0 ? `${count} item dipilih` : 'Keranjang kosong';
    const barAction = document.getElementById('cart-bar-action');
    if (barAction) {
      barAction.textContent = count > 0 ? 'Lihat & bayar →' : 'Buka keranjang';
    }
    el.bar.hidden = false;
    el.bar.classList.toggle('is-empty', count === 0);
    el.save.disabled = count === 0 || state.saving;
    el.clear.disabled = count === 0;
    renderCatalog();
  }

  function add(id) {
    const p = byId.get(id);
    const qty = cart.get(id) || 0;
    if (!p || qty >= p.stock) return;
    cart.set(id, qty + 1);
    showMsg('');
    renderCart();
  }

  function change(id, delta) {
    const p = byId.get(id);
    const qty = (cart.get(id) || 0) + delta;
    if (qty <= 0) {
      cart.delete(id);
      priceTypes.delete(id);
    } else {
      cart.set(id, Math.min(qty, p.stock));
    }
    renderCart();
  }

  const showMsg = (text) => { el.msg.textContent = text; el.msg.hidden = !text; };

  /* ---------- Panel mobile ---------- */
  const openCart = () => { el.cart.classList.add('open'); el.backdrop.classList.add('open'); };
  const closeCart = () => { el.cart.classList.remove('open'); el.backdrop.classList.remove('open'); };

  /* ---------- Simpan transaksi ---------- */
  function applySnapshotToCart(snapshot) {
    if (!snapshot) return;
    cart.clear();
    priceTypes.clear();
    (snapshot.priceTypes || []).forEach(([id, type]) => {
      priceTypes.set(Number(id), type);
    });
    (snapshot.items || []).forEach(([id, qty]) => {
      const p = byId.get(Number(id));
      if (p) {
        cart.set(Number(id), Math.min(Number(qty), Math.max(1, p.stock)));
      }
    });
    (snapshot.prevStocks || []).forEach(([id, prev]) => {
      const p = byId.get(Number(id));
      if (p && prev) {
        p.stock = prev.stock;
        p.low = prev.low;
      }
    });
    if (snapshot.method) {
      state.method = snapshot.method;
      el.cart.querySelectorAll('.segment button').forEach((b) => {
        b.setAttribute('aria-pressed', String(b.dataset.method === state.method));
      });
      el.customerWrap.hidden = state.method !== 'utang';
    }
    if (typeof snapshot.customer === 'string') {
      el.customer.value = snapshot.customer;
    }
    renderCart();
  }

  async function handleCancelTransaction(toastState) {
    if (window.WarungKuToast) {
      window.WarungKuToast.consumeRestoredCart();
    }
    if (toastState && toastState.snapshot) {
      applySnapshotToCart(toastState.snapshot);
    }
    if (toastState && toastState.cancelUrl) {
      try {
        const cancelRes = await fetch(toastState.cancelUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
        });
        const cancelData = await cancelRes.json().catch(() => ({}));
        if (cancelRes.ok && cancelData.stocks) {
          Object.entries(cancelData.stocks).forEach(([id, stock]) => {
            const p = byId.get(Number(id));
            if (p) {
              p.stock = stock;
              p.low = stock <= 5;
            }
          });
          if (toastState.snapshot && toastState.snapshot.items) {
            cart.clear();
            toastState.snapshot.items.forEach(([id, qty]) => {
              const p = byId.get(Number(id));
              if (p && p.stock > 0) {
                cart.set(Number(id), Math.min(Number(qty), p.stock));
              }
            });
          }
          renderCart();
        }
      } catch (_) {
        // Keranjang di layar tetap terjaga
      }
    }
  }

  if (window.WarungKuToast) {
    window.WarungKuToast.setInPageCancelHandler(handleCancelTransaction);
  }

  async function save() {
    if (cart.size === 0 || state.saving) return;
    state.saving = true;
    el.save.disabled = true;
    el.save.textContent = 'Menyimpan…';
    showMsg('');

    // Simpan salinan keranjang & stok (serializable) untuk fitur pembatalan lintas halaman
    const snapshot = {
      items: [...cart.entries()],
      priceTypes: [...priceTypes.entries()],
      method: state.method,
      customer: el.customer.value,
      prevStocks: [...cart.keys()].map((id) => {
        const p = byId.get(id);
        return [id, p ? { stock: p.stock, low: p.low } : null];
      }),
    };

    const payload = {
      items: [...cart].map(([product_id, quantity]) => ({
        product_id,
        quantity,
        price_type: activeType(byId.get(product_id)),
      })),
      payment_method: state.method,
      customer_name: state.method === 'utang' ? el.customer.value.trim() || null : null,
    };

    try {
      const res = await fetch(root.dataset.checkoutUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(payload),
      });
      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        const first = data.errors ? Object.values(data.errors)[0][0] : null;
        throw new Error(first || data.message || 'Transaksi gagal disimpan. Coba lagi.');
      }

      Object.entries(data.stocks || {}).forEach(([id, stock]) => {
        const p = byId.get(Number(id));
        if (p) { p.stock = stock; p.low = p.low || stock <= 5; }
      });
      cart.clear();
      priceTypes.clear();
      el.customer.value = '';
      closeCart();

      if (window.WarungKuToast) {
        window.WarungKuToast.trigger({
          title: `Transaksi ${data.code} tersimpan`,
          sub: `${data.method} · ${rp(data.total)}`,
          cancelUrl: data.cancel_url,
          snapshot,
          duration: 3000,
          onCancel: handleCancelTransaction,
        });
      }
    } catch (err) {
      showMsg(err.message);
    } finally {
      state.saving = false;
      el.save.textContent = 'Simpan transaksi';
      renderCart();
    }
  }

  /* ---------- Event ---------- */
  el.grid.addEventListener('click', (e) => {
    const card = e.target.closest('.product');
    if (card) add(Number(card.dataset.id));
  });

  el.items.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-act]');
    if (!btn) return;
    const id = Number(btn.closest('.cart-line').dataset.id);
    if (btn.dataset.act === 'inc') change(id, 1);
    if (btn.dataset.act === 'dec') change(id, -1);
    if (btn.dataset.act === 'remove') {
      cart.delete(id);
      priceTypes.delete(id);
      renderCart();
    }
    if (btn.dataset.act === 'type') {
      priceTypes.set(id, btn.dataset.type === 'grosir' ? 'grosir' : 'satuan');
      renderCart();
    }
  });

  el.chips.addEventListener('click', (e) => {
    const chip = e.target.closest('.chip');
    if (!chip) return;
    state.category = chip.dataset.category;
    el.chips.querySelectorAll('.chip').forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
    renderCatalog();
  });

  el.search.addEventListener('input', () => { state.query = el.search.value; renderCatalog(); });

  el.cart.querySelectorAll('.segment button').forEach((btn) => {
    btn.addEventListener('click', () => {
      state.method = btn.dataset.method;
      el.cart.querySelectorAll('.segment button').forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
      el.customerWrap.hidden = state.method !== 'utang';
    });
  });

  el.clear.addEventListener('click', () => {
    cart.clear();
    priceTypes.clear();
    showMsg('');
    renderCart();
  });
  el.save.addEventListener('click', save);
  el.bar.addEventListener('click', openCart);
  el.close.addEventListener('click', closeCart);
  el.backdrop.addEventListener('click', closeCart);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeCart(); });

  // Pulihkan isi keranjang jika transaksi baru saja dibatalkan dari halaman lain
  const restored = window.WarungKuToast ? window.WarungKuToast.consumeRestoredCart() : null;
  if (restored) {
    applySnapshotToCart(restored);
  } else {
    renderCart();
  }
})();
