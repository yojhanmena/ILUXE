<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();
$tituloPagina = 'Crear cuenta';
$error = '';

if (!empty($_SESSION['usuario_id'])) redirigir('cuenta.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $error = 'Token inválido.';
    } else {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';
        if ($nombre === '' || $email === '') {
            $error = 'Nombre y correo electrónico son obligatorios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Ingresa un correo electrónico válido.';
        } elseif (strlen($pass) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($pass !== $pass2) {
            $error = 'Las contraseñas no coinciden.';
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = ?');
            $stmt->execute([$email]);
            if ((int)$stmt->fetchColumn() > 0) {
                $error = 'Ese usuario/correo ya está registrado.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (?,?,?)');
                $stmt->execute([$nombre, $email, password_hash($pass, PASSWORD_DEFAULT)]);
                $_SESSION['usuario_id'] = (int)$pdo->lastInsertId();
                $_SESSION['usuario_nombre'] = $nombre;
                redirigir('cuenta.php');
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap container">
  <form method="post" class="auth-card" novalidate>
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <h1>Crear cuenta</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= esc($error) ?></div><?php endif; ?>
    <div class="form-group"><label for="nombre">Nombre completo</label><input type="text" id="nombre" name="nombre" required></div>
    <div class="form-group"><label for="email">Correo electrónico</label><input type="email" id="email" name="email" required autocomplete="email" value="<?= esc($_POST['email'] ?? '') ?>"></div>
    <div class="form-group"><label for="password">Contraseña</label><input type="password" id="password" name="password" required></div>
    <div class="form-group"><label for="password2">Confirmar contraseña</label><input type="password" id="password2" name="password2" required></div>
    <button type="submit" class="btn btn-primary btn-block">Registrarme</button>
    <p class="auth-alt">¿Ya tienes cuenta? <a href="<?= url('login.php') ?>">Inicia sesión</a></p>
  </form>
</section>
