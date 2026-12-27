<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Pedidos';
$pedidos = $pdo->query('SELECT * FROM pedidos ORDER BY created_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Pedidos</h1>
<div class="admin-section">
  <?php if (!$pedidos): ?><p style="color:#6e6e73">No hay pedidos aún.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>#</th><th>Cliente</th><th>Correo</th><th>Total</th><th>Estado</th><th>Fecha</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($pedidos as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= esc($p['nombre']) ?></td>
          <td><?= esc($p['email']) ?></td>
          <td><?= formatear_precio((float)$p['total']) ?></td>
          <td><span class="estado estado-<?= str_replace(' ', '-', $p['estado']) ?>"><?= esc($p['estado']) ?></span></td>
          <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
          <td><a class="btn btn-outline btn-sm" href="<?= url('admin/pedido.php?id=' . (int)$p['id']) ?>">Ver</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>