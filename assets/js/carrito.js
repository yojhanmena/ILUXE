(function () {
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

  async function apiCarrito(action, data = {}) {
    const fd = new FormData();
    fd.append('action', action);
    fd.append('csrf', CSRF);
    Object.entries(data).forEach(([k, v]) => fd.append(k, v));
    const res = await fetch('api/carrito.php', {
      method: 'POST',
      body: fd,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });
    return res.json();
  }

  function actualizarBadge(count) {
    document.querySelectorAll('.cart-count').forEach((el) => {
      el.textContent = count;
      el.classList.toggle('show', count > 0);
    });
  }

  function toast(msg, ok = true) {
    let t = document.getElementById('toast');
    if (!t) { t = document.createElement('div'); t.id = 'toast'; document.body.appendChild(t); }
    t.className = 'toast ' + (ok ? 'toast-ok' : 'toast-err') + ' show';
    t.textContent = msg;
    clearTimeout(t._t);
    t._t = setTimeout(() => t.classList.remove('show'), 2600);
  }

  function formatoCOP(n) {
    return '$' + Number(n).toLocaleString('es-CO', { maximumFractionDigits: 0 });
  }

  // Agregar al carrito (tarjetas y página de producto)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-add-cart');
    if (!btn) return;
    e.preventDefault();
    if (btn.disabled) return;

    let color = btn.dataset.color || '';
    let capacidad = btn.dataset.capacidad || '';
    let cantidad = 1;

    if (btn.classList.contains('js-variant-add')) {
      const cEl = document.getElementById('variante-color');
      const capEl = document.getElementById('variante-capacidad');
      const cantEl = document.getElementById('variante-cantidad');
      if (cEl) color = cEl.value;
      if (capEl) capacidad = capEl.value;
      if (cantEl) cantidad = parseInt(cantEl.value, 10) || 1;
    }

    btn.disabled = true;
    const original = btn.textContent;
    btn.textContent = 'Agregando...';
    try {
      const res = await apiCarrito('add', {
        producto_id: btn.dataset.id,
        cantidad,
        color,
        capacidad,
      });
      if (res.ok) {
        actualizarBadge(res.count);
        toast('✓ Producto agregado al carrito');
      } else {
        toast(res.msg || 'No se pudo agregar', false);
      }
    } catch {
      toast('Error de conexión', false);
    } finally {
      btn.disabled = false;
      btn.textContent = original;
    }
  });

  // Cambios en carrito.php
  const cartLayout = document.querySelector('.cart-layout');
  if (cartLayout) {
    cartLayout.addEventListener('click', async (e) => {
      const minus = e.target.closest('.qty-minus');
      const plus = e.target.closest('.qty-plus');
      const remove = e.target.closest('.btn-remove');

      if (minus || plus) {
        const wrapper = e.target.closest('.cart-item');
        if (!wrapper) return;
        const input = wrapper.querySelector('.qty-input');
        let val = parseInt(input.value, 10) || 1;
        val = minus ? Math.max(1, val - 1) : val + 1;
        input.value = val;
        const key = wrapper.dataset.key;
        const res = await apiCarrito('update', { key, cantidad: val });
        if (res.ok) {
          actualizarBadge(res.count);
          wrapper.querySelector('.cart-item-subtotal').textContent = formatoCOP(
            (parseFloat(wrapper.querySelector('.cart-item-price').textContent.replace(/[^0-9]/g, '')) || 0) * val
          );
          await refreshSummary();
        }
      }

      if (remove) {
        const wrapper = e.target.closest('.cart-item');
        const key = wrapper.dataset.key;
        const res = await apiCarrito('remove', { key });
        if (res.ok) {
          actualizarBadge(res.count);
          wrapper.remove();
          await refreshSummary();
          toast('Producto eliminado');
          if (!document.querySelector('.cart-item')) location.reload();
        }
      }
    });

    cartLayout.addEventListener('change', async (e) => {
      if (!e.target.classList.contains('qty-input')) return;
      const wrapper = e.target.closest('.cart-item');
      const val = Math.max(1, parseInt(e.target.value, 10) || 1);
      e.target.value = val;
      const res = await apiCarrito('update', { key: wrapper.dataset.key, cantidad: val });
      if (res.ok) {
        actualizarBadge(res.count);
        await refreshSummary();
      }
    });

    async function refreshSummary() {
      const res = await apiCarrito('get');
      if (!res.ok) return;
      const subtotal = res.items.reduce((s, i) => s + i.precio * i.cantidad, 0);
      const envio = subtotal >= 1500000 ? 0 : 25000;
      const subEl = document.getElementById('summary-subtotal');
      const totEl = document.getElementById('summary-total');
      if (subEl) subEl.textContent = formatoCOP(subtotal);
      if (totEl) totEl.textContent = formatoCOP(subtotal + envio);
    }
  }
})();