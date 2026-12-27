<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$pdo = getPDO();
$tituloPagina = 'Contacto';
$enviado = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $error = 'Token inválido.';
    } else {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $asunto = trim($_POST['asunto'] ?? '');
        $mensaje = trim($_POST['mensaje'] ?? '');
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mensaje === '') {
            $error = 'Completa todos los campos obligatorios correctamente.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO mensajes (nombre, email, asunto, mensaje) VALUES (?,?,?,?)');
            $stmt->execute([$nombre, $email, $asunto, $mensaje]);
            $enviado = true;
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="container page-head"><h1>Contacto</h1><p>Estamos aquí para ayudarte.</p></section>

<section class="container contacto-layout">
  <div class="contacto-info">
    <h3>iLUXE Colombia</h3>
    <p><strong>WhatsApp:</strong> <a href="https://wa.me/573001234567" target="_blank" rel="noopener">+57 300 123 4567</a></p>
    <p><strong>Correo:</strong> <a href="mailto:ventas@applestore.co">ventas@applestore.co</a></p>
    <p><strong>Horario:</strong> Lunes a sábado, 9:00 a.m. – 7:00 p.m.</p>
    <p><strong>Ubicación:</strong> Bogotá, Colombia</p>
  </div>

  <form method="post" class="contacto-form">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <?php if ($enviado): ?><div class="alert alert-ok">¡Mensaje enviado! Te responderemos pronto.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?= esc($error) ?></div><?php endif; ?>
    <div class="form-group">
      <label for="nombre">Nombre *</label>
      <input type="text" id="nombre" name="nombre" required>
    </div>
    <div class="form-group">
      <label for="email">Correo *</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="asunto">Asunto</label>
      <input type="text" id="asunto" name="asunto">
    </div>
    <div class="form-group">
      <label for="mensaje">Mensaje *</label>
      <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Enviar mensaje</button>
  </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>