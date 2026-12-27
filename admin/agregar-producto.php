<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Agregar producto';
$categorias = $pdo->query('SELECT * FROM categorias ORDER BY nombre')->fetchAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    $slug = trim($_POST['slug'] ?? '');
    if ($slug === '') $slug = slugify($nombre);

    if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
    if ($categoria_id <= 0) $errores[] = 'Selecciona una categoría.';
    if ($precio <= 0) $errores[] = 'El precio debe ser mayor a 0.';

    $imagen_principal = '';
    if (!empty($_FILES['imagen']['name'])) {
        $up = subir_imagen($_FILES['imagen']);
        if ($up) $imagen_principal = $up;
        else $errores[] = 'La imagen principal no es válida (JPG, PNG, WEBP, GIF · máx 5MB).';
    }

    if (!$errores) {
        $slug = slug_unico($pdo, $slug);
        $stmt = $pdo->prepare('INSERT INTO productos (categoria_id, nombre, slug, descripcion_corta, descripcion, precio, precio_anterior, stock, colores, capacidades, imagen_principal, destacado, nuevo, activo)
                               VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$categoria_id, $nombre, $slug, $descripcion_corta, $descripcion, $precio, $precio_anterior, $stock, $colores, $capacidades, $imagen_principal, $destacado, $nuevo, $activo]);
        $productoId = (int)$pdo->lastInsertId();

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
                    $stmtImg->execute([$productoId, $up, $i + 1]);
                }
            }
        }

        $_SESSION['flash'] = 'Producto creado correctamente.';
        header('Location: ' . url('admin/productos.php'));
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Agregar producto</h1>
<?php if ($errores): ?>
  <div class="alert alert-error"><ul><?php foreach ($errores as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-section admin-form">
  <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
  <div class="form-group form-full"><label>Nombre *</label><input type="text" name="nombre" required value="<?= esc($_POST['nombre'] ?? '') ?>"></div>
  <div class="form-group"><label>Categoría *</label>
    <select name="categoria_id" required>
      <option value="">Selecciona</option>
      <?php foreach ($categorias as $c): ?><option value="<?= (int)$c['id'] ?>"><?= esc($c['nombre']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-group"><label>Slug (opcional)</label><input type="text" name="slug" value="<?= esc($_POST['slug'] ?? '') ?>"></div>
  <div class="form-group form-full"><label>Descripción corta</label><input type="text" name="descripcion_corta" value="<?= esc($_POST['descripcion_corta'] ?? '') ?>"></div>
  <div class="form-group form-full"><label>Descripción completa</label><textarea name="descripcion" rows="5"><?= esc($_POST['descripcion'] ?? '') ?></textarea></div>
  <div class="form-group"><label>Precio (COP) *</label><input type="number" name="precio" step="0.01" min="0" required value="<?= esc($_POST['precio'] ?? '') ?>"></div>
  <div class="form-group"><label>Precio anterior (opcional)</label><input type="number" name="precio_anterior" step="0.01" min="0" value="<?= esc($_POST['precio_anterior'] ?? '') ?>"></div>
  <div class="form-group"><label>Stock *</label><input type="number" name="stock" min="0" required value="<?= esc($_POST['stock'] ?? '0') ?>"></div>
  <div class="form-group"><label>Colores (separados por coma)</label><input type="text" name="colores" placeholder="Negro,Plata,Azul" value="<?= esc($_POST['colores'] ?? '') ?>"></div>
  <div class="form-group"><label>Capacidades (separadas por coma)</label><input type="text" name="capacidades" placeholder="128GB,256GB" value="<?= esc($_POST['capacidades'] ?? '') ?>"></div>
  <div class="form-group"><label>Imagen principal</label><input type="file" name="imagen" accept="image/*"></div>
  <div class="form-group"><label>Imágenes adicionales (galería)</label><input type="file" name="imagenes[]" accept="image/*" multiple></div>
  <div class="form-group form-full" style="flex-direction:row;gap:20px;flex-wrap:wrap">
    <label><input type="checkbox" name="destacado" value="1"> Destacado</label>
    <label><input type="checkbox" name="nuevo" value="1"> Nuevo</label>
    <label><input type="checkbox" name="activo" value="1" checked> Activo</label>
  </div>
  <div class="form-full"><button type="submit" class="btn btn-primary">Guardar producto</button></div>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>