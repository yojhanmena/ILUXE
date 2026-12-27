<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare('SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug
                       FROM productos p JOIN categorias c ON c.id = p.categoria_id
                       WHERE p.slug = ? AND p.activo = 1');
$stmt->execute([$slug]);
$prod = $stmt->fetch();
if (!$prod) { http_response_code(404); include __DIR__ . '/404.php'; exit; }

$stmtImg = $pdo->prepare('SELECT * FROM imagenes_productos WHERE producto_id = ? ORDER BY orden, id');
$stmtImg->execute([$prod['id']]);
$galeria = $stmtImg->fetchAll();
if (!$galeria) $galeria = [['imagen' => $prod['imagen_principal']]];

$colores = array_values(array_filter(array_map('trim', explode(',', (string)$prod['colores']))));
$capacidades = array_values(array_filter(array_map('trim', explode(',', (string)$prod['capacidades']))));

$stmtRel = $pdo->prepare('SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON c.id = p.categoria_id
                          WHERE p.categoria_id = ? AND p.id <> ? AND p.activo = 1 ORDER BY RAND() LIMIT 4');
$stmtRel->execute([$prod['categoria_id'], $prod['id']]);
$relacionados = $stmtRel->fetchAll();

$tituloPagina = $prod['nombre'];
$descripcionPagina = $prod['descripcion_corta'];
$tieneOferta = !empty($prod['precio_anterior']) && (float)$prod['precio_anterior'] > (float)$prod['precio'];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="container product-detail" data-producto>
  <nav class="breadcrumb">
    <a href="<?= url('index.php') ?>">Inicio</a> / 
    <a href="<?= url('productos.php?categoria=' . urlencode($prod['categoria_slug'])) ?>"><?= esc($prod['categoria_nombre']) ?></a> / 
    <span><?= esc($prod['nombre']) ?></span>
  </nav>

  <div class="product-detail-grid">
    <div class="gallery">
      <div class="gallery-main">
        <img id="gallery-main" src="<?= esc($galeria[0]['imagen']) ?>" alt="<?= esc($prod['nombre']) ?>">
      </div>
      <?php if (count($galeria) > 1): ?>
      <div class="gallery-thumbs">
        <?php foreach ($galeria as $i => $img): ?>
          <button class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>" data-img="<?= esc($img['imagen']) ?>" type="button">
            <img src="<?= esc($img['imagen']) ?>" alt="Vista <?= $i + 1 ?>">
          </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="product-info">
      <?php if ((int)$prod['nuevo'] === 1): ?><span class="badge badge-new">Nuevo</span><?php endif; ?>
      <?php if ($tieneOferta): ?><span class="badge badge-offer">Oferta</span><?php endif; ?>
      <h1><?= esc($prod['nombre']) ?></h1>
      <p class="product-short"><?= esc($prod['descripcion_corta']) ?></p>

      <div class="product-price-lg">
        <?php if ($tieneOferta): ?><span class="price-old"><?= formatear_precio((float)$prod['precio_anterior']) ?></span><?php endif; ?>
        <span class="price-now"><?= formatear_precio((float)$prod['precio']) ?></span>
      </div>

      <p class="stock-indicator <?= (int)$prod['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
        <?= (int)$prod['stock'] > 0 ? '✓ Disponible (' . (int)$prod['stock'] . ' unidades)' : '✕ Agotado' ?>
      </p>

      <?php if ($colores): ?>
      <div class="variant">
        <label for="variante-color">Color</label>
        <select id="variante-color">
          <?php foreach ($colores as $c): ?><option value="<?= esc($c) ?>"><?= esc($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <?php if ($capacidades): ?>
      <div class="variant">
        <label for="variante-capacidad">Capacidad</label>
        <select id="variante-capacidad">
          <?php foreach ($capacidades as $c): ?><option value="<?= esc($c) ?>"><?= esc($c) ?></option><?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div class="variant">
        <label for="variante-cantidad">Cantidad</label>
        <div class="qty-control">
          <button type="button" class="qty-minus">−</button>
          <input type="number" id="variante-cantidad" class="qty-input" value="1" min="1" max="<?= (int)$prod['stock'] ?>">
          <button type="button" class="qty-plus">+</button>
        </div>
      </div>

      <div class="product-actions-lg">
        <button class="btn btn-primary btn-lg btn-add-cart js-variant-add" data-id="<?= (int)$prod['id'] ?>" <?= (int)$prod['stock'] <= 0 ? 'disabled' : '' ?>>Agregar al carrito</button>
        <a href="<?= url('carrito.php') ?>" class="btn btn-outline btn-lg">Ver carrito</a>
      </div>

      <div class="product-description">
        <h3>Descripción</h3>
        <p><?= nl2br(esc($prod['descripcion'])) ?></p>
      </div>
    </div>
  </div>
</section>

<?php if ($relacionados): ?>
<section class="section section-soft">
  <div class="container">
    <h2 class="section-title">Productos relacionados</h2>
    <div class="products-grid">
      <?php foreach ($relacionados as $prod) include __DIR__ . '/includes/producto-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>