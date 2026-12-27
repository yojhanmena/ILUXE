<?php
if (!defined('BASE_URL')) { require_once __DIR__ . '/includes/funciones.php'; }
if (session_status() === PHP_SESSION_NONE) iniciarSesion();
http_response_code(404);
$tituloPagina = 'Página no encontrada';
$ocultarHeader = $ocultarHeader ?? false;
if (!$ocultarHeader) { include __DIR__ . '/includes/header.php'; include __DIR__ . '/includes/navbar.php'; }
?>
<section class="container page-head thanks">
  <div class="thanks-icon">404</div>
  <h1>Página no encontrada</h1>
  <p>Lo sentimos, no pudimos encontrar lo que buscabas.</p>
  <a href="<?= url('index.php') ?>" class="btn btn-primary">Volver al inicio</a>
</section>
<?php if (!$ocultarHeader) include __DIR__ . '/includes/footer.php'; ?>