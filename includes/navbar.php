<?php
$pdoNav = getPDO();
$categoriasNav = $pdoNav->query('SELECT * FROM categorias ORDER BY orden, nombre')->fetchAll();
$carritoCount = carrito_count();
$usuarioLogueado = !empty($_SESSION['usuario_id']);
?>
<header class="site-header" id="siteHeader">
  <div class="header-top container">
    <a href="<?= url('index.php') ?>" class="brand">
      <span>iLUXE</span>
    </a>
    <nav class="main-nav" id="mainNav">
      <a href="<?= url('index.php') ?>">Inicio</a>
      <?php foreach ($categoriasNav as $cat): ?>
        <a href="<?= url('productos.php?categoria=' . urlencode($cat['slug'])) ?>"><?= esc($cat['nombre']) ?></a>
      <?php endforeach; ?>
      <a href="<?= url('productos.php?ofertas=1') ?>">Ofertas</a>
    </nav>
    <div class="header-actions">
      <form class="search-form" action="<?= url('productos.php') ?>" method="get">
        <input type="search" name="q" placeholder="Buscar" aria-label="Buscar productos">
        <button type="submit" aria-label="Buscar">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
      </form>
      <a href="<?= $usuarioLogueado ? url('cuenta.php') : url('login.php') ?>" class="icon-btn" title="Cuenta">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      </a>
      <a href="<?= url('carrito.php') ?>" class="icon-btn cart-link" title="Carrito">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.4 12.2a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L22 7H6"/></svg>
        <span class="cart-count <?= $carritoCount > 0 ? 'show' : '' ?>"><?= $carritoCount ?></span>
      </a>
      <button class="hamburger" id="hamburger" aria-label="Menú"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>