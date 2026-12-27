<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Clientes';
$clientes = $pdo->query('SELECT u.*, (SELECT COUNT(*) FROM pedidos p WHERE p.usuario_id = u.id) AS pedidos,
                         (SELECT COALESCE(SUM(p.total),0) FROM pedidos p WHERE p.usuario_id = u.id AND p.estado <> "Cancelado") AS total
                         FROM usuarios u ORDER BY u.created_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Clientes</h1>
<div class="admin-section">
  <?php if (!$clientes): ?><p style="color:#6e6e73">Aún no hay clientes registrados.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Pedidos</th><th>Total comprado</th><th>Registro</th></tr></thead>
    <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= esc($c['nombre']) ?></td>
          <td><?= esc($c['email']) ?></td>
          <td><?= esc($c['telefono'] ?: '—') ?></td>
          <td><?= (int)$c['pedidos'] ?></td>
          <td><?= formatear_precio((float)$c['total']) ?></td>
          <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>