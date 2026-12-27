<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();
$tituloPagina = 'Iniciar sesión';
$paginaAuth = true;
$error = '';

if (!empty($_SESSION['usuario_id'])) redirigir('cuenta.php');
if (!empty($_SESSION['admin_id'])) redirigir('admin/dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $error = 'Token inválido.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass  = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Ingresa un correo electrónico válido.';
        } else {
        // 1) Buscar primero en clientes
            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
            $stmt->execute([$email]);
            $u = $stmt->fetch();

            if ($u && password_verify($pass, $u['password'])) {
                $_SESSION['usuario_id'] = $u['id'];
                $_SESSION['usuario_nombre'] = $u['nombre'];
                redirigir('cuenta.php');
            }

        // 2) Si no es cliente, buscar en administradores
            $stmt = $pdo->prepare('SELECT * FROM administradores WHERE usuario = ?');
            $stmt->execute([$email]);
            $adm = $stmt->fetch();

            if ($adm && password_verify($pass, $adm['password'])) {
                $_SESSION['admin_id'] = (int)$adm['id'];
                $_SESSION['admin_nombre'] = $adm['nombre'];
                redirigir('admin/dashboard.php');
            }

            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<main class="login-page">
  <section class="login-card" aria-labelledby="loginTitle">
  <div class="login-brand" aria-label="iLUXE">
    <span class="login-brand-mark">iLUXE</span>
  </div>
  <h1 id="loginTitle">Iniciar Sesión</h1>
  <form method="post" class="login-form">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <?php if ($error): ?><div class="login-alert" role="alert"><?= esc($error) ?></div><?php endif; ?>
    <div class="login-field">
      <label for="email">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
        <span>Correo Electrónico</span>
      </label>
      <input type="email" id="email" name="email" required autocomplete="email" value="<?= esc($_POST['email'] ?? '') ?>">
    </div>
    <div class="login-field">
      <label for="password">
        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
        <span>Contraseña</span>
      </label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="login-submit">
      <svg viewBox="0 0 24 24" width="21" height="21" fill="currentColor" aria-hidden="true"><path d="M10 17l5-5-5-5v3H3v4h7v3zm9-14H11v2h8v14h-8v2h8a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2z"/></svg>
      <span>INICIAR SESIÓN</span>
    </button>
    <p class="login-register">¿No tienes cuenta? <a href="<?= url('registro.php') ?>">Regístrate aquí</a></p>
    <a class="login-back" href="<?= url('index.php') ?>">
      <span aria-hidden="true">←</span>
      <span>Volver al inicio</span>
    </a>
  </form>
  </section>
</main>
</body>
</html>