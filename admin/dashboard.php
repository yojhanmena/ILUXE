<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Dashboard';

$ventas = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado <> 'Cancelado'")->fetchColumn();
$pedidosCount = (int)$pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
$pendientes = (int)$pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'Pendiente'")->fetchColumn();
$prodCount = (int)$pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$pocoStock = $pdo->query("SELECT nombre, stock FROM productos WHERE activo = 1 AND stock <= 5 ORDER BY stock ASC LIMIT 6")->fetchAll();
$ultimos = $pdo->query("SELECT * FROM pedidos ORDER BY created_at DESC LIMIT 8")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Dashboard</h1>

<div class="admin-cards">
  <div class="admin-card">
    <div class="stat-icon" style="background:#e6f4ea;color:#1a7f37">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
    <div>
      <div class="label">Ventas totales</div>
      <div class="value"><?= formatear_precio($ventas) ?></div>
    </div>
  </div>
  <div class="admin-card">
    <div class="stat-icon" style="background:#e6f0fd;color:#0b57d0">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2h12l2 4v16H4V6z"/><path d="M8 10h8M8 14h8"/></svg>
    </div>
    <div>
      <div class="label">Pedidos</div>
      <div class="value"><?= $pedidosCount ?></div>
    </div>
  </div>
  <div class="admin-card">
    <div class="stat-icon" style="background:#fff3cd;color:#b8860b">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    </div>
    <div>
      <div class="label">Pendientes</div>
      <div class="value"><?= $pendientes ?></div>
    </div>
  </div>
  <div class="admin-card">
    <div class="stat-icon" style="background:#f0e9fb;color:#6b3fa8">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8L12 3 3 8v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5"/></svg>
    </div>
    <div>
      <div class="label">Productos</div>
      <div class="value"><?= $prodCount ?></div>
    </div>
  </div>
</div>

<div class="admin-section">
  <h2>Productos con poco inventario</h2>
  <?php if (!$pocoStock): ?>
    <p class="admin-muted">Todo el inventario está en niveles saludables.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Producto</th><th>Stock</th></tr></thead>
      <tbody>
        <?php foreach ($pocoStock as $p): ?>
          <tr>
            <td><?= esc($p['nombre']) ?></td>
            <td><span class="stock-pill stock-low"><?= (int)$p['stock'] ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<div class="admin-section">
  <div class="section-head-admin">
    <h2>Últimos pedidos</h2>
    <a href="<?= url('admin/pedidos.php') ?>" class="admin-link-more">Ver todos →</a>
  </div>
  <?php if (!$ultimos): ?>
    <p class="admin-muted">Aún no hay pedidos registrados.</p>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($ultimos as $p): ?>
          <tr>
            <td><strong>#<?= (int)$p['id'] ?></strong></td>
            <td><?= esc($p['nombre']) ?></td>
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