<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Productos';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    if (verificar_csrf($_POST['csrf'] ?? null)) {
        $stmt = $pdo->prepare('DELETE FROM productos WHERE id = ?');
        $stmt->execute([(int)$_POST['eliminar']]);
        $_SESSION['flash'] = 'Producto eliminado.';
    }
    header('Location: ' . url('admin/productos.php'));
    exit;
}

$productos = $pdo->query('SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id DESC')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px">
  <h1 class="admin-title" style="margin:0">Productos</h1>
  <a href="<?= url('admin/agregar-producto.php') ?>" class="btn btn-primary">+ Agregar producto</a>
</div>

<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-ok"><?= esc($_SESSION['flash']) ?></div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="admin-section">
  <table class="admin-table">
    <thead>
      <tr><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><img src="<?= esc(url($p['imagen_principal'])) ?>" alt="<?= esc($p['nombre']) ?>"></td>
          <td><?= esc($p['nombre']) ?></td>
          <td><?= esc($p['categoria_nombre']) ?></td>
          <td><?= formatear_precio((float)$p['precio']) ?></td>
          <td><?= (int)$p['stock'] ?></td>
          <td>
            <?php if ((int)$p['activo'] === 1): ?><span class="estado estado-Entregado">Activo</span>
            <?php else: ?><span class="estado estado-Cancelado">Inactivo</span><?php endif; ?>
          </td>
          <td>
            <div class="admin-actions">
              <a class="btn btn-outline btn-sm" href="<?= url('admin/editar-producto.php?id=' . (int)$p['id']) ?>">Editar</a>
              <form method="post" style="display:inline" onsubmit="return confirm('¿Eliminar este producto?')">
                <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
                <input type="hidden" name="eliminar" value="<?= (int)$p['id'] ?>">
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