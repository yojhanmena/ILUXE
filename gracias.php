<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();
$pedidoId = (int)($_GET['pedido'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ?');
$stmt->execute([$pedidoId]);
$pedido = $stmt->fetch();
if (!$pedido) { redirigir('index.php'); }
$stmt = $pdo->prepare('SELECT * FROM detalle_pedidos WHERE pedido_id = ?');
$stmt->execute([$pedidoId]);
$detalles = $stmt->fetchAll();
$tituloPagina = 'Pedido confirmado';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="container page-head thanks">
  <div class="thanks-icon">✓</div>
  <h1>¡Gracias por tu compra!</h1>
  <p>Tu pedido <strong>#<?= (int)$pedido['id'] ?></strong> fue registrado correctamente. Estado: <strong><?= esc($pedido['estado']) ?></strong>.</p>
  <p>Te contactaremos al correo <strong><?= esc($pedido['email']) ?></strong> o al teléfono <strong><?= esc($pedido['telefono']) ?></strong> para coordinar el pago y la entrega.</p>

  <div class="thanks-summary">
    <h3>Detalle del pedido</h3>
    <?php foreach ($detalles as $d): ?>
      <div class="summary-item">
        <div>
          <p class="summary-item-name"><?= esc($d['nombre_producto']) ?></p>
          <p class="summary-item-meta">Cant: <?= (int)$d['cantidad'] ?><?= $d['color'] ? ' · ' . esc($d['color']) : '' ?><?= $d['capacidad'] ? ' · ' . esc($d['capacidad']) : '' ?></p>
        </div>
        <span><?= formatear_precio((float)$d['precio'] * (int)$d['cantidad']) ?></span>
      </div>
    <?php endforeach; ?>
    <div class="summary-row"><span>Subtotal</span><span><?= formatear_precio((float)$pedido['subtotal']) ?></span></div>
    <div class="summary-row"><span>Envío</span><span><?= (float)$pedido['envio'] > 0 ? formatear_precio((float)$pedido['envio']) : 'Gratis' ?></span></div>
    <div class="summary-row summary-total"><span>Total</span><span><?= formatear_precio((float)$pedido['total']) ?></span></div>
  </div>

  <a href="<?= url('productos.php') ?>" class="btn btn-primary">Seguir comprando</a>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>