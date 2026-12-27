(function () {
  // Galería
  document.querySelectorAll('.gallery-thumb').forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const main = document.getElementById('gallery-main');
      if (main) main.src = thumb.dataset.img;
      document.querySelectorAll('.gallery-thumb').forEach((t) => t.classList.remove('active'));
      thumb.classList.add('active');
    });
  });

  // Controles de cantidad SOLO en la página de producto (.qty-control)
  // El carrito (.cart-item-qty) lo maneja carrito.js
  document.addEventListener('click', (e) => {
    const minus = e.target.closest('.qty-minus');
    const plus = e.target.closest('.qty-plus');
    if (!minus && !plus) return;
    const control = e.target.closest('.qty-control');
    if (!control) return;
    const input = control.querySelector('.qty-input');
    let val = parseInt(input.value, 10) || 1;
    const max = parseInt(input.max, 10) || 999;
    val = minus ? Math.max(1, val - 1) : Math.min(max, val + 1);
    input.value = val;
  });
})();