<?php
$tituloAdmin = $tituloAdmin ?? 'Panel';
$loggedIn = !empty($_SESSION['admin_id']);
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
function navActive(string $file, string $current): string {
    return $file === $current ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($tituloAdmin) ?> · Admin iLUXE</title>
  <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head>
<body class="admin-body<?= $loggedIn ? '' : ' admin-body-login' ?>">

<?php if ($loggedIn): ?>
<div class="admin-shell">

  <aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= url('admin/dashboard.php') ?>" class="admin-logo">
      <span class="admin-logo-mark">iLUXE</span>
    </a>

    <nav class="admin-nav">
      <a href="<?= url('admin/dashboard.php') ?>" class="<?= navActive('dashboard.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
        Dashboard
      </a>
      <a href="<?= url('admin/productos.php') ?>" class="<?= navActive('productos.php', $currentPage) || navActive('agregar-producto.php', $currentPage) || navActive('editar-producto.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8L12 3 3 8v8l9 5 9-5V8z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/></svg>
        Productos
      </a>
      <a href="<?= url('admin/categorias.php') ?>" class="<?= navActive('categorias.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h5l2 2h11v11H3z"/><path d="M3 4h6l2 2h10"/></svg>
        Categorías
      </a>
      <a href="<?= url('admin/pedidos.php') ?>" class="<?= navActive('pedidos.php', $currentPage) || navActive('pedido.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2h12l2 4v16H4V6z"/><path d="M8 10h8M8 14h8M8 18h5"/></svg>
        Pedidos
      </a>
      <a href="<?= url('admin/clientes.php') ?>" class="<?= navActive('clientes.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3.5"/><path d="M2 21c0-3.5 3.5-6 7-6s7 2.5 7 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 15c2.5 0 5 1.5 5 4"/></svg>
        Clientes
      </a>
      <a href="<?= url('admin/mensajes.php') ?>" class="<?= navActive('mensajes.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v12H7l-3 3z"/><path d="M8 9h8M8 13h5"/></svg>
        Mensajes
      </a>
      <a href="<?= url('admin/cambiar-password.php') ?>" class="<?= navActive('cambiar-password.php', $currentPage) ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
        Contraseña
      </a>
    </nav>

    <div class="admin-sidebar-footer">
      <a href="<?= url('index.php') ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3h7v7"/><path d="M10 14L21 3"/><path d="M21 14v7H3V3h7"/></svg>
        Ver tienda
      </a>
    </div>
  </aside>

  <div class="admin-content">
    <header class="admin-topbar">
      <button class="admin-menu-btn" id="adminMenuBtn" aria-label="Abrir menú">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="admin-topbar-title"><?= esc($tituloAdmin) ?></div>
      <div class="admin-user">
        <span class="admin-user-name"><?= esc($_SESSION['admin_nombre'] ?? 'Administrador') ?></span>
        <a href="<?= url('admin/index.php?logout=1') ?>" class="admin-logout">Salir</a>
      </div>
    </header>

    <main class="admin-main">
<?php endif; ?>