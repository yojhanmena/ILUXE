<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Editar producto';
$categorias = $pdo->query('SELECT * FROM categorias ORDER BY nombre')->fetchAll();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$prod = $stmt->fetch();
if (!$prod) { header('Location: ' . url('admin/productos.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_imagen'])) {
    if (verificar_csrf($_POST['csrf'] ?? null)) {
        $stmt = $pdo->prepare('DELETE FROM imagenes_productos WHERE id = ? AND producto_id = ?');
        $stmt->execute([(int)$_POST['eliminar_imagen'], $id]);
    }
    header('Location: ' . url('admin/editar-producto.php?id=' . $id));
    exit;
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['eliminar_imagen'])) {
    if (!verificar_csrf($_POST['csrf'] ?? null)) $errores[] = 'Token inválido.';
    $nombre = trim($_POST['nombre'] ?? '');
    $categoria_id = (int)($_POST['categoria_id'] ?? 0);
    $descripcion_corta = trim($_POST['descripcion_corta'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $precio_anterior = ($_POST['precio_anterior'] ?? '') !== '' ? (float)$_POST['precio_anterior'] : null;
    $stock = (int)($_POST['stock'] ?? 0);
    $colores = trim($_POST['colores'] ?? '');
    $capacidades = trim($_POST['capacidades'] ?? '');
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    $nuevo = isset($_POST['nuevo']) ? 1 : 0;
    $activo = isset($_POST['activo']) ? 1 : 0;
    $slug = trim($_POST['slug'] ?? '') ?: slugify($nombre);
    $slug = slug_unico($pdo, $slug, $id);
    $imagen_principal = $prod['imagen_principal'];

    if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
    if ($categoria_id <= 0) $errores[] = 'Selecciona una categoría.';
    if ($precio <= 0) $errores[] = 'El precio debe ser mayor a 0.';

    if (!empty($_FILES['imagen']['name'])) {
        $up = subir_imagen($_FILES['imagen']);
        if ($up) $imagen_principal = $up;
        else $errores[] = 'Imagen principal inválida.';
    }

    if (!$errores) {
        $stmt = $pdo->prepare('UPDATE productos SET categoria_id=?, nombre=?, slug=?, descripcion_corta=?, descripcion=?, precio=?, precio_anterior=?, stock=?, colores=?, capacidades=?, imagen_principal=?, destacado=?, nuevo=?, activo=? WHERE id=?');
        $stmt->execute([$categoria_id, $nombre, $slug, $descripcion_corta, $descripcion, $precio, $precio_anterior, $stock, $colores, $capacidades, $imagen_principal, $destacado, $nuevo, $activo, $id]);

        if (!empty($_FILES['imagenes']['name'][0])) {
            $total = count($_FILES['imagenes']['name']);
            for ($i = 0; $i < $total; $i++) {
                $file = [
                    'name' => $_FILES['imagenes']['name'][$i],
                    'type' => $_FILES['imagenes']['type'][$i],
                    'tmp_name' => $_FILES['imagenes']['tmp_name'][$i],
                    'error' => $_FILES['imagenes']['error'][$i],
                    'size' => $_FILES['imagenes']['size'][$i],
                ];
                $up = subir_imagen($file);
                if ($up) {
                    $stmtImg = $pdo->prepare('INSERT INTO imagenes_productos (producto_id, imagen, orden) VALUES (?,?,?)');
                    $stmtImg->execute([$id, $up, $i + 1]);
                }
            }
        }

        $_SESSION['flash'] = 'Producto actualizado.';
        header('Location: ' . url('admin/editar-producto.php?id=' . $id));
        exit;
    }
    $prod = array_merge($prod, $_POST);
}

$stmtImg = $pdo->prepare('SELECT * FROM imagenes_productos WHERE producto_id = ? ORDER BY orden, id');
$stmtImg->execute([$id]);
$galeria = $stmtImg->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Editar producto</h1>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-ok"><?= esc($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
<?php if ($errores): ?><div class="alert alert-error"><ul><?php foreach ($errores as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-section admin-form">
  <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
  <div class="form-group form-full"><label>Nombre *</label><input type="text" name="nombre" required value="<?= esc($prod['nombre']) ?>"></div>
  <div class="form-group"><label>Categoría *</label>
    <select name="categoria_id" required>
      <?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === (int)$prod['categoria_id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Slug</label><input type="text" name="slug" value="<?= esc($prod['slug']) ?>"></div>
  <div class="form-group form-full"><label>Descripción corta</label><input type="text" name="descripcion_corta" value="<?= esc($prod['descripcion_corta']) ?>"></div>
  <div class="form-group form-full"><label>Descripción completa</label><textarea name="descripcion" rows="5"><?= esc($prod['descripcion']) ?></textarea></div>
  <div class="form-group"><label>Precio (COP) *</label><input type="number" name="precio" step="0.01" min="0" required value="<?= esc($prod['precio']) ?>"></div>
  <div class="form-group"><label>Precio anterior</label><input type="number" name="precio_anterior" step="0.01" min="0" value="<?= esc($prod['precio_anterior'] ?? '') ?>"></div>
  <div class="form-group"><label>Stock *</label><input type="number" name="stock" min="0" required value="<?= esc($prod['stock']) ?>"></div>
  <div class="form-group"><label>Colores (coma)</label><input type="text" name="colores" value="<?= esc($prod['colores']) ?>"></div>
  <div class="form-group"><label>Capacidades (coma)</label><input type="text" name="capacidades" value="<?= esc($prod['capacidades']) ?>"></div>
  <div class="form-group"><label>Imagen principal actual</label><img src="<?= esc($prod['imagen_principal']) ?>" style="width:90px;height:90px;object-fit:cover;border-radius:10px;border:1px solid #d2d2d7"></div>
  <div class="form-group"><label>Reemplazar imagen principal</label><input type="file" name="imagen" accept="image/*"></div>
  <div class="form-group"><label>Añadir imágenes a la galería</label><input type="file" name="imagenes[]" accept="image/*" multiple></div>
  <div class="form-group form-full" style="flex-direction:row;gap:20px;flex-wrap:wrap">
    <label><input type="checkbox" name="destacado" value="1" <?= (int)$prod['destacado'] === 1 ? 'checked' : '' ?>> Destacado</label>
    <label><input type="checkbox" name="nuevo" value="1" <?= (int)$prod['nuevo'] === 1 ? 'checked' : '' ?>> Nuevo</label>
    <label><input type="checkbox" name="activo" value="1" <?= (int)$prod['activo'] === 1 ? 'checked' : '' ?>> Activo</label>
  </div>
  <div class="form-full"><button type="submit" class="btn btn-primary">Actualizar producto</button></div>
</form>

<div class="admin-section">
  <h2>Galería actual</h2>
  <?php if (!$galeria): ?>
    <p style="color:#6e6e73">Sin imágenes adicionales.</p>
  <?php else: ?>
    <div class="gallery-admin">
      <?php foreach ($galeria as $img): ?>
        <div class="gallery-admin-item">
          <img src="<?= esc($img['imagen']) ?>" alt="">
          <form method="post" onsubmit="return confirm('¿Eliminar imagen?')">
            <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
            <input type="hidden" name="eliminar_imagen" value="<?= (int)$img['id'] ?>">
            <button type="submit">×</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>