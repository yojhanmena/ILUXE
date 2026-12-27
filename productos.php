<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();
$tituloPagina = 'Productos';

$categorias = $pdo->query('SELECT * FROM categorias ORDER BY orden, nombre')->fetchAll();

$catSlug = $_GET['categoria'] ?? '';
$q = trim($_GET['q'] ?? '');
$precioMin = (isset($_GET['precio_min']) && $_GET['precio_min'] !== '') ? (float)$_GET['precio_min'] : null;
$precioMax = (isset($_GET['precio_max']) && $_GET['precio_max'] !== '') ? (float)$_GET['precio_max'] : null;
$disponible = ($_GET['disponible'] ?? '') === '1';
$nuevo = ($_GET['nuevo'] ?? '') === '1';
$ofertas = ($_GET['ofertas'] ?? '') === '1';
$orden = $_GET['orden'] ?? 'recientes';

$where = ['p.activo = 1'];
$params = [];

if ($catSlug !== '') { $where[] = 'c.slug = ?'; $params[] = $catSlug; }
if ($q !== '') {
    $where[] = '(p.nombre LIKE ? OR p.descripcion_corta LIKE ? OR c.nombre LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($precioMin !== null) { $where[] = 'p.precio >= ?'; $params[] = $precioMin; }
if ($precioMax !== null) { $where[] = 'p.precio <= ?'; $params[] = $precioMax; }
if ($disponible) { $where[] = 'p.stock > 0'; }
if ($nuevo) { $where[] = 'p.nuevo = 1'; }
if ($ofertas) { $where[] = 'p.precio_anterior IS NOT NULL AND p.precio_anterior > p.precio'; }

$orderSql = match ($orden) {
    'precio_asc' => 'p.precio ASC',
    'precio_desc' => 'p.precio DESC',
    'nombre' => 'p.nombre ASC',
    default => 'p.created_at DESC',
};

$sql = "SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug
        FROM productos p JOIN categorias c ON c.id = p.categoria_id
        WHERE " . implode(' AND ', $where) . " ORDER BY $orderSql";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$catActual = null;
foreach ($categorias as $c) if ($c['slug'] === $catSlug) $catActual = $c;
if ($catActual) $tituloPagina = $catActual['nombre'];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-head container">
  <h1><?= esc($catActual['nombre'] ?? ($q !== '' ? 'Resultados para "' . $q . '"' : 'Todos los productos')) ?></h1>
  <p><?= count($productos) ?> producto(s) encontrados</p>
</section>

<section class="container catalog-layout">
  <aside class="filters">
    <form method="get" action="<?= url('productos.php') ?>" class="filter-form">
      <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= esc($q) ?>"><?php endif; ?>
      <h3>Filtros</h3>

      <label class="filter-label">Categoría</label>
      <select name="categoria">
        <option value="">Todas</option>
        <?php foreach ($categorias as $c): ?>
          <option value="<?= esc($c['slug']) ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>

      <label class="filter-label">Precio mínimo (COP)</label>
      <input type="number" name="precio_min" min="0" step="10000" value="<?= $precioMin !== null ? (int)$precioMin : '' ?>" placeholder="0">

      <label class="filter-label">Precio máximo (COP)</label>
      <input type="number" name="precio_max" min="0" step="10000" value="<?= $precioMax !== null ? (int)$precioMax : '' ?>" placeholder="15000000">

      <label class="filter-check"><input type="checkbox" name="disponible" value="1" <?= $disponible ? 'checked' : '' ?>> Solo disponibles</label>
      <label class="filter-check"><input type="checkbox" name="nuevo" value="1" <?= $nuevo ? 'checked' : '' ?>> Novedades</label>
      <label class="filter-check"><input type="checkbox" name="ofertas" value="1" <?= $ofertas ? 'checked' : '' ?>> En oferta</label>

      <label class="filter-label">Ordenar por</label>
      <select name="orden">
        <option value="recientes" <?= $orden === 'recientes' ? 'selected' : '' ?>>Más recientes</option>
        <option value="precio_asc" <?= $orden === 'precio_asc' ? 'selected' : '' ?>>Precio: menor a mayor</option>
        <option value="precio_desc" <?= $orden === 'precio_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option>
        <option value="nombre" <?= $orden === 'nombre' ? 'selected' : '' ?>>Nombre A-Z</option>
      </select>

      <button type="submit" class="btn btn-primary btn-block">Aplicar filtros</button>
      <a href="<?= url('productos.php') ?>" class="btn btn-outline btn-block">Limpiar</a>
    </form>
  </aside>

  <div class="catalog-results">
    <?php if (!$productos): ?>
      <div class="empty-state">
        <h3>No encontramos productos</h3>
        <p>Intenta con otros filtros o revisa nuestro catálogo completo.</p>
        <a href="<?= url('productos.php') ?>" class="btn btn-primary">Ver todos</a>
      </div>
    <?php else: ?>
      <div class="products-grid">
        <?php foreach ($productos as $prod) include __DIR__ . '/includes/producto-card.php'; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>