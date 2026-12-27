<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Pedido';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['estado'])) {
    if (verificar_csrf($_POST['csrf'] ?? null)) {
        $estado = $_POST['estado'];
        $validos = ['Pendiente','Confirmado','En preparación','Enviado','Entregado','Cancelado'];
        if (in_array($estado, $validos, true)) {
            $stmt = $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?');
            $stmt->execute([$estado, $id]);
            $_SESSION['flash'] = 'Estado actualizado.';
        }
    }
    header('Location: ' . url('admin/pedido.php?id=' . $id));
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
$stmt->execute([$id]);
$pedido = $stmt->fetch();
if (!$pedido) { header('Location: ' . url('admin/pedidos.php')); exit; }
$stmt = $pdo->prepare('SELECT * FROM detalle_pedidos WHERE pedido_id = ?');
$stmt->execute([$id]);
$detalles = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Pedido #<?= (int)$pedido['id'] ?></h1>
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-ok"><?= esc($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>

<div class="admin-section">
  <h2>Datos del cliente</h2>
  <p><strong>Nombre:</strong> <?= esc($pedido['nombre']) ?></p>
  <p><strong>Correo:</strong> <?= esc($pedido['email']) ?></p>
  <p><strong>Teléfono:</strong> <?= esc($pedido['telefono']) ?></p>
  <p><strong>Departamento:</strong> <?= esc($pedido['departamento']) ?></p>
  <p><strong>Ciudad:</strong> <?= esc($pedido['ciudad']) ?></p>
  <p><strong>Dirección:</strong> <?= esc($pedido['direccion']) ?></p>
  <p><strong>Info adicional:</strong> <?= esc($pedido['info_adicional'] ?: '—') ?></p>
  <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido['created_at'])) ?></p>
</div>

<div class="admin-section">
  <h2>Productos</h2>
  <table class="admin-table">
    <thead><tr><th>Producto</th><th>Variante</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($detalles as $d): ?>
        <tr>
          <td><?= esc($d['nombre_producto']) ?></td>
          <td><?= esc(trim($d['color'] . ($d['color'] && $d['capacidad'] ? ' · ' : '') . $d['capacidad'])) ?: '—' ?></td>
          <td><?= formatear_precio((float)$d['precio']) ?></td>
          <td><?= (int)$d['cantidad'] ?></td>
          <td><?= formatear_precio((float)$d['precio'] * (int)$d['cantidad']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p style="margin-top:14px"><strong>Subtotal:</strong> <?= formatear_precio((float)$pedido['subtotal']) ?></p>
  <p><strong>Envío:</strong> <?= (float)$pedido['envio'] > 0 ? formatear_precio((float)$pedido['envio']) : 'Gratis' ?></p>
  <p style="font-size:18px"><strong>Total:</strong> <?= formatear_precio((float)$pedido['total']) ?></p>
</div>

<div class="admin-section">
  <h2>Cambiar estado</h2>
  <form method="post" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <select name="estado" style="padding:10px 14px;border:1px solid #d2d2d7;border-radius:10px;font-size:14px">
      <?php foreach (['Pendiente','Confirmado','En preparación','Enviado','Entregado','Cancelado'] as $e): ?>
        <option value="<?= $e ?>" <?= $pedido['estado'] === $e ? 'selected' : '' ?>><?= $e ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Actualizar estado</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>