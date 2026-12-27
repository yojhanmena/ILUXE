<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();

$pdo = getPDO();
$tituloPagina = 'Inicio';
$descripcionPagina = 'Apple Store: tienda online premium de iPhone, Mac, iPad, Apple Watch, AirPods y accesorios originales en Colombia.';

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY orden, nombre')->fetchAll();
$destacados = $pdo->query('SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON c.id=p.categoria_id WHERE p.activo=1 AND p.destacado=1 ORDER BY p.created_at DESC LIMIT 8')->fetchAll();
$novedades = $pdo->query('SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON c.id=p.categoria_id WHERE p.activo=1 AND p.nuevo=1 ORDER BY p.created_at DESC LIMIT 4')->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="hero">
  <div class="hero-content container">
    <p class="hero-eyebrow">Nuevo · iPhone 15 Pro Max</p>
    <h1>Titanio. Tan fuerte. Tan ligero. Tan Pro.</h1>
    <p class="hero-desc">El iPhone más avanzado jamás creado. Chip A17 Pro, cámara de 48 MP y diseño en titanio de grado aeroespacial.</p>
    <div class="hero-actions">
      <a href="<?= url('producto.php?slug=iphone-15-pro-max') ?>" class="btn btn-primary btn-lg">Comprar ahora</a>
      <a href="<?= url('productos.php?categoria=iphone') ?>" class="btn btn-outline btn-lg">Descubrir más</a>
    </div>
  </div>
  <div class="hero-image container">
    <img src="<?= url('assets/img/hero.jpg') ?>" alt="iPhone 15 Pro Max" loading="eager">
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">Explora por categoría</h2>
    <div class="categories-grid">
      <?php foreach ($categorias as $cat): ?>
        <a class="category-card reveal" href="<?= url('productos.php?categoria=' . urlencode($cat['slug'])) ?>">
          <div class="category-img"><img src="<?= url($cat['imagen']) ?>" alt="<?= esc($cat['nombre']) ?>" loading="lazy"></div>
          <h3><?= esc($cat['nombre']) ?></h3>
          <p><?= esc($cat['descripcion']) ?></p>
          <span class="link-arrow">Ver productos →</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Productos destacados</h2>
      <a href="<?= url('productos.php') ?>" class="link-arrow">Ver todo →</a>
    </div>
    <div class="products-grid">
      <?php foreach ($destacados as $prod) include __DIR__ . '/includes/producto-card.php'; ?>
    </div>
  </div>
</section>

<?php if ($novedades): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">Novedades</h2>
      <a href="<?= url('productos.php?nuevo=1') ?>" class="link-arrow">Ver todo →</a>
    </div>
    <div class="products-grid">
      <?php foreach ($novedades as $prod) include __DIR__ . '/includes/producto-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section-soft">
  <div class="container">
    <h2 class="section-title">Por qué elegir Apple Store</h2>
    <div class="benefits-grid">
      <div class="benefit reveal"><div class="benefit-icon">✓</div><h3>Productos originales</h3><p>100% originales Apple con garantía oficial.</p></div>
      <div class="benefit reveal"><div class="benefit-icon">🔒</div><h3>Compra segura</h3><p>Proceso de pago protegido y datos cifrados.</p></div>
      <div class="benefit reveal"><div class="benefit-icon">💬</div><h3>Atención personalizada</h3><p>Asesoría experta por WhatsApp y teléfono.</p></div>
      <div class="benefit reveal"><div class="benefit-icon">🛡️</div><h3>Garantía</h3><p>Respaldo y soporte técnico especializado.</p></div>
      <div class="benefit reveal"><div class="benefit-icon">🚚</div><h3>Envíos nacionales</h3><p>Entregas rápidas a todo Colombia.</p></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>