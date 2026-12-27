<?php
require_once dirname(__DIR__) . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();

if (isset($_GET['logout'])) {
    unset($_SESSION['admin_id'], $_SESSION['admin_nombre']);
    header('Location: ' . url('index.php'));
    exit;
}

$count = (int)$pdo->query('SELECT COUNT(*) FROM administradores')->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO administradores (usuario, password, nombre) VALUES (?,?,?)');
    $stmt->execute(['admin@iluxe.com', password_hash('admin12345', PASSWORD_DEFAULT), 'Administrador']);
}

if (!empty($_SESSION['usuario_id'])) {
    redirigir('cuenta.php');
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $error = 'Token inválido.';
    } else {
        $usuario = strtolower(trim($_POST['usuario'] ?? ''));
        $pass = $_POST['password'] ?? '';
        if (!filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
            $error = 'Ingresa un correo electrónico válido.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM administradores WHERE usuario = ?');
            $stmt->execute([$usuario]);
            $adm = $stmt->fetch();
            if ($adm && password_verify($pass, $adm['password'])) {
                $_SESSION['admin_id'] = (int)$adm['id'];
                $_SESSION['admin_nombre'] = $adm['nombre'];
                header('Location: ' . url('admin/dashboard.php'));
                exit;
            } else {
                $error = 'Credenciales incorrectas.';
            }
        }
    }
}

$tituloAdmin = 'Iniciar sesión';
include __DIR__ . '/includes/header.php';
?>
<form method="post" class="admin-login">
  <h1>Administración</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= esc($error) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
  <div class="form-group">
    <label for="usuario">Correo electrónico</label>
    <input type="email" id="usuario" name="usuario" required autocomplete="email" value="<?= esc($_POST['usuario'] ?? '') ?>" autofocus>
  </div>
  <div class="form-group">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>
  </div>
  <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
  <p style="text-align:center;font-size:12px;color:#6e6e73;margin-top:14px">Acceso inicial: admin@iluxe.com / admin12345</p>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>