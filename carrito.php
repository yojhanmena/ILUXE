<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$tituloPagina = 'Carrito';
$carrito = carrito_obtener();
$subtotal = carrito_total();
$envio = envio_costo($subtotal);
$total = $subtotal + $envio;

include __DIR__ . '/includes/header.php';
?>

<main class="cart-page">
  <div class="cart-page-topbar">
    <a class="cart-brand" href="<?= url('index.php') ?>" aria-label="iLUXE, inicio">
      <span>iLUXE</span><span class="cart-brand-store"></span>
    </a>
    <div class="cart-safe-note">
      <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
      <span>Compra segura</span>
    </div>
  </div>

  <section class="container cart-intro">
    <div>
      <p class="cart-eyebrow">TU SELECCIÓN</p>
      <h1>Tu carrito</h1>
      <p class="cart-intro-copy"><?= count($carrito) ?> <?= count($carrito) === 1 ? 'producto' : 'productos' ?> listos para ti</p>
    </div>
    <a href="<?= url('productos.php') ?>" class="cart-continue-link">
      <span aria-hidden="true">←</span> Seguir comprando
    </a>
  </section>

  <section class="container cart-layout cart-layout-premium">
    <?php if (!$carrito): ?>
      <div class="cart-empty-state">
        <div class="cart-empty-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
        </div>
        <h2>Tu carrito está vacío</h2>
        <p>Descubre productos que combinan diseño, innovación y rendimiento.</p>
        <a href="<?= url('productos.php') ?>" class="btn btn-primary">Explorar productos</a>
      </div>
    <?php else: ?>
      <div class="cart-items-panel">
        <div class="cart-items-heading">
          <h2>Productos seleccionados</h2>
          <span><?= count($carrito) ?> <?= count($carrito) === 1 ? 'artículo' : 'artículos' ?></span>
        </div>
        <div class="cart-items">
          <?php foreach ($carrito as $key => $item): ?>
            <div class="cart-item" data-key="<?= esc($key) ?>">
              <img src="<?= esc($item['imagen']) ?>" alt="<?= esc($item['nombre']) ?>" class="cart-item-img">
              <div class="cart-item-info">
                <h3><?= esc($item['nombre']) ?></h3>
                <p class="cart-item-meta">
                  <?php if ($item['color']): ?>Color: <?= esc($item['color']) ?><?php endif; ?>
                  <?php if ($item['capacidad']): ?> · Capacidad: <?= esc($item['capacidad']) ?><?php endif; ?>
                </p>
                <p class="cart-item-price"><?= formatear_precio((float)$item['precio']) ?></p>
              </div>
              <div class="cart-item-qty" aria-label="Cantidad">
                <button type="button" class="qty-minus" aria-label="Restar una unidad">−</button>
                <input type="number" class="qty-input" value="<?= (int)$item['cantidad'] ?>" min="1" aria-label="Cantidad de <?= esc($item['nombre']) ?>">
                <button type="button" class="qty-plus" aria-label="Agregar una unidad">+</button>
              </div>
              <div class="cart-item-subtotal"><?= formatear_precio((float)$item['precio'] * (int)$item['cantidad']) ?></div>
              <button type="button" class="cart-item-remove btn-remove" data-key="<?= esc($key) ?>" aria-label="Eliminar <?= esc($item['nombre']) ?>">✕</button>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <aside class="cart-summary cart-summary-premium">
      <p class="cart-summary-eyebrow">RESUMEN DE COMPRA</p>
      <h2>Tu pedido</h2>
      <div class="summary-row"><span>Subtotal</span><span id="summary-subtotal"><?= formatear_precio($subtotal) ?></span></div>
      <div class="summary-row"><span>Envío</span><span><?= $envio > 0 ? formatear_precio($envio) : 'Gratis' ?></span></div>
      <div class="summary-row summary-total"><span>Total</span><span id="summary-total"><?= formatear_precio($total) ?></span></div>
      <p class="cart-summary-note">Los impuestos y detalles de envío se confirman al finalizar tu compra.</p>
      <a href="<?= url('checkout.php') ?>" class="btn btn-primary btn-block btn-lg">Continuar al pago</a>
      <div class="cart-payment-note">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>
        Pago protegido y seguro
      </div>
      </aside>
    <?php endif; ?>
  </section>
</main>
<script src="<?= url('assets/js/carrito.js') ?>"></script>
</body>
</html>