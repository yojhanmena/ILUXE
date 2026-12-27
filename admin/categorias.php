<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Categorías';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verificar_csrf($_POST['csrf'] ?? null)) {
        if (isset($_POST['eliminar'])) {
            $stmt = $pdo->prepare('DELETE FROM categorias WHERE id = ?');
            $stmt->execute([(int)$_POST['eliminar']]);
            $_SESSION['flash'] = 'Categoría eliminada.';
        } elseif (isset($_POST['guardar'])) {
            $id = (int)($_POST['id'] ?? 0);
            $nombre = trim($_POST['nombre'] ?? '');
            $slug = trim($_POST['slug'] ?? '') ?: slugify($nombre);
            $descripcion = trim($_POST['descripcion'] ?? '');
            $imagen = trim($_POST['imagen'] ?? '');
            $orden = (int)($_POST['orden'] ?? 0);
            if ($nombre !== '') {
                if ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE categorias SET nombre=?, slug=?, descripcion=?, imagen=?, orden=? WHERE id=?');
                    $stmt->execute([$nombre, $slug, $descripcion, $imagen, $orden, $id]);
                    $_SESSION['flash'] = 'Categoría actualizada.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO categorias (nombre, slug, descripcion, imagen, orden) VALUES (?,?,?,?,?)');
                    $stmt->execute([$nombre, $slug, $descripcion, $imagen, $orden]);
                    $_SESSION['flash'] = 'Categoría creada.';
                }
            }
        }
    }
    header('Location: ' . url('admin/categorias.php'));
    exit;
}

$categorias = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS total FROM categorias c ORDER BY c.orden, c.nombre')->fetchAll();
$editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM categorias WHERE id = ?');
    $stmt->execute([(int)$_GET['editar']]);
    $editar = $stmt->fetch();
}

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Categorías</h1>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-ok"><?= esc($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>

<form method="post" class="admin-section admin-form">
  <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= $editar ? (int)$editar['id'] : 0 ?>">
  <h2 class="form-full" style="font-size:17px"><?= $editar ? 'Editar categoría' : 'Nueva categoría' ?></h2>
  <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" required value="<?= esc($editar['nombre'] ?? '') ?>"></div>
  <div class="form-group"><label>Slug (opcional)</label><input type="text" name="slug" value="<?= esc($editar['slug'] ?? '') ?>"></div>
  <div class="form-group form-full"><label>Descripción</label><input type="text" name="descripcion" value="<?= esc($editar['descripcion'] ?? '') ?>"></div>
  <div class="form-group"><label>URL de imagen</label><input type="text" name="imagen" value="<?= esc($editar['imagen'] ?? '') ?>"></div>
  <div class="form-group"><label>Orden</label><input type="number" name="orden" value="<?= (int)($editar['orden'] ?? 0) ?>"></div>
  <div class="form-full"><button type="submit" name="guardar" class="btn btn-primary"><?= $editar ? 'Actualizar' : 'Crear categoría' ?></button>
  <?php if ($editar): ?><a href="<?= url('admin/categorias.php') ?>" class="btn btn-outline">Cancelar</a><?php endif; ?></div>
</form>

<div class="admin-section">
  <table class="admin-table">
    <thead><tr><th>Imagen</th><th>Nombre</th><th>Slug</th><th>Productos</th><th>Orden</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($categorias as $c): ?>
        <tr>
          <td><img src="<?= esc($c['imagen']) ?>" alt=""></td>
          <td><?= esc($c['nombre']) ?></td>
          <td><?= esc($c['slug']) ?></td>
          <td><?= (int)$c['total'] ?></td>
          <td><?= (int)$c['orden'] ?></td>
          <td>
            <div class="admin-actions">
              <a class="btn btn-outline btn-sm" href="<?= url('admin/categorias.php?editar=' . (int)$c['id']) ?>">Editar</a>
              <form method="post" onsubmit="return confirm('¿Eliminar categoría y sus productos?')">
                <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
                <input type="hidden" name="eliminar" value="<?= (int)$c['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>