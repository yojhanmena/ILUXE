<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Cambiar contraseña';
$mensaje = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $error = 'Token inválido.';
    } else {
        $actual = $_POST['actual'] ?? '';
        $nueva = $_POST['nueva'] ?? '';
        $conf = $_POST['confirmar'] ?? '';
        $stmt = $pdo->prepare('SELECT * FROM administradores WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $adm = $stmt->fetch();
        if (!$adm || !password_verify($actual, $adm['password'])) {
            $error = 'La contraseña actual es incorrecta.';
        } elseif (strlen($nueva) < 6) {
            $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
        } elseif ($nueva !== $conf) {
            $error = 'Las contraseñas no coinciden.';
        } else {
            $stmt = $pdo->prepare('UPDATE administradores SET password = ? WHERE id = ?');
            $stmt->execute([password_hash($nueva, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            $mensaje = 'Contraseña actualizada correctamente.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Cambiar contraseña</h1>
<div class="admin-section" style="max-width:480px">
  <?php if ($mensaje): ?><div class="alert alert-ok"><?= esc($mensaje) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error"><?= esc($error) ?></div><?php endif; ?>
  <form method="post" class="admin-form" style="grid-template-columns:1fr">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <div class="form-group"><label>Contraseña actual</label><input type="password" name="actual" required></div>
    <div class="form-group"><label>Nueva contraseña</label><input type="password" name="nueva" required></div>
    <div class="form-group"><label>Confirmar nueva contraseña</label><input type="password" name="confirmar" required></div>
    <div><button type="submit" class="btn btn-primary">Actualizar</button></div>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>