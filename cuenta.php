<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();

if (!empty($_SESSION['admin_id'])) redirigir('admin/dashboard.php');
if (empty($_SESSION['usuario_id'])) redirigir('login.php');

$pdo = getPDO();
$tituloPagina = 'Mi cuenta';

$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['usuario_id']]);
$pedidos = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

$nombreCompleto = trim((string)($usuario['nombre'] ?? ''));
$partesNombre = preg_split('/\s+/', $nombreCompleto) ?: [];
$iniciales = '';
foreach (array_slice($partesNombre, 0, 2) as $parte) {
  $iniciales .= mb_substr($parte, 0, 1, 'UTF-8');
}
$iniciales = mb_strtoupper($iniciales, 'UTF-8');

$totalPedidos = count($pedidos);
$totalGastado = 0;
$pedidosPendientes = 0;
foreach ($pedidos as $pedido) {
  $totalGastado += (float)$pedido['total'];
  if (strtolower($pedido['estado']) !== 'entregado' && strtolower($pedido['estado']) !== 'cancelado') {
    $pedidosPendientes++;
  }
}
?>
<main class="account-page">
  <div class="container">
    <section class="account-heading">
      <div>
        <p class="account-eyebrow">Mi cuenta</p>
        <h1>Hola, <?= esc($nombreCompleto ?: 'bienvenido') ?></h1>
        <p>Gestiona tu información y revisa tus compras recientes.</p>
      </div>
      <a href="<?= url('logout.php') ?>" class="account-logout">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/></svg>
        Cerrar sesión
      </a>
    </section>

    <section class="account-stats" aria-label="Resumen de cuenta">
      <article class="account-stat">
        <div class="account-stat-icon">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2l1 3h10l1-3"/><path d="M3 7h18l-2 13H5L3 7z"/><path d="M9 11a3 3 0 006 0"/></svg>
        </div>
        <div>
          <span>Pedidos totales</span>
          <strong><?= $totalPedidos ?></strong>
        </div>
      </article>
      <article class="account-stat">
        <div class="account-stat-icon account-stat-icon-warm">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </div>
        <div>
          <span>En proceso</span>
          <strong><?= $pedidosPendientes ?></strong>
        </div>
      </article>
      <article class="account-stat">
        <div class="account-stat-icon account-stat-icon-green">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/></svg>
        </div>
        <div>
          <span>Compras realizadas</span>
          <strong><?= formatear_precio($totalGastado) ?></strong>
        </div>
      </article>
    </section>

    <section class="account-layout">
      <aside class="account-profile-card">
        <div class="account-profile-head">
          <div class="account-avatar"><?= esc($iniciales ?: 'I') ?></div>
          <div>
            <h2><?= esc($nombreCompleto ?: 'Cliente iLUXE') ?></h2>
            <p>Cliente registrado</p>
          </div>
        </div>

        <div class="account-details">
          <div class="account-detail">
            <span class="account-detail-icon">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
            </span>
            <div>
              <small>Correo electrónico</small>
              <strong><?= esc($usuario['email']) ?></strong>
            </div>
          </div>
          <div class="account-detail">
            <span class="account-detail-icon">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.12.9.32 1.78.6 2.63a2 2 0 01-.45 2.11L8 9.73a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.85.28 1.73.48 2.63.6A2 2 0 0122 16.92z"/></svg>
            </span>
            <div>
              <small>Teléfono</small>
              <strong><?= esc($usuario['telefono'] ?: 'No registrado') ?></strong>
            </div>
          </div>
          <div class="account-detail">
            <span class="account-detail-icon">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <div>
              <small>Dirección</small>
              <strong><?= esc($usuario['direccion'] ?: 'No registrada') ?></strong>
            </div>
          </div>
        </div>

        <a href="<?= url('productos.php') ?>" class="account-shop-link">
          Explorar tienda
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </aside>

      <div class="account-orders-card">
        <div class="account-orders-head">
          <div>
            <p class="account-eyebrow">Actividad</p>
            <h2>Mis pedidos</h2>
          </div>
          <?php if ($pedidos): ?>
            <span class="account-order-count"><?= $totalPedidos ?> <?= $totalPedidos === 1 ? 'pedido' : 'pedidos' ?></span>
          <?php endif; ?>
        </div>

        <?php if (!$pedidos): ?>
          <div class="account-empty">
            <div class="account-empty-icon">
              <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 2l1 3h10l1-3"/><path d="M3 7h18l-2 13H5L3 7z"/><path d="M9 11a3 3 0 006 0"/></svg>
            </div>
            <h3>Aún no tienes pedidos</h3>
            <p>Cuando realices tu primera compra, aparecerá aquí con su estado y detalles.</p>
            <a href="<?= url('productos.php') ?>" class="btn btn-primary">Ver productos</a>
          </div>
        <?php else: ?>
          <div class="account-table-wrap">
            <table class="tabla account-table">
              <thead>
                <tr>
                  <th>Pedido</th>
                  <th>Fecha</th>
                  <th>Total</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pedidos as $p): ?>
                  <tr>
                    <td data-label="Pedido"><span class="account-order-id">#<?= (int)$p['id'] ?></span></td>
                    <td data-label="Fecha"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                    <td data-label="Total"><strong><?= formatear_precio((float)$p['total']) ?></strong></td>
                    <td data-label="Estado"><span class="estado estado-<?= strtolower(str_replace(' ', '-', $p['estado'])) ?>"><?= esc($p['estado']) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>