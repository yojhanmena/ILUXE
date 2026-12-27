<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$tituloPagina = 'Finalizar compra';
$pdo = getPDO();

if (!carrito_obtener()) { redirigir('carrito.php'); }

$carrito = carrito_recalcular();
if (!$carrito) { redirigir('carrito.php'); }
$subtotal = carrito_total();
$envio = envio_costo($subtotal);
$total = $subtotal + $envio;

$errores = [];
$usuario = null;
if (!empty($_SESSION['usuario_id'])) {
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificar_csrf($_POST['csrf'] ?? null)) {
        $errores[] = 'Token de seguridad inválido.';
    }
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $departamento = trim($_POST['departamento'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $info = trim($_POST['info_adicional'] ?? '');

    if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
    if ($email === '') $errores[] = 'El correo es obligatorio.';
    if ($telefono === '') $errores[] = 'El teléfono es obligatorio.';
    if ($departamento === '') $errores[] = 'El departamento es obligatorio.';
    if ($ciudad === '') $errores[] = 'La ciudad es obligatoria.';
    if ($direccion === '') $errores[] = 'La dirección es obligatoria.';

    if (!$errores) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO pedidos (usuario_id, nombre, email, telefono, departamento, ciudad, direccion, info_adicional, subtotal, envio, total, estado)
                                   VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $_SESSION['usuario_id'] ?? null, $nombre, $email, $telefono, $departamento, $ciudad, $direccion, $info,
                $subtotal, $envio, $total, 'Pendiente'
            ]);
            $pedidoId = (int)$pdo->lastInsertId();

            $stmtDet = $pdo->prepare('INSERT INTO detalle_pedidos (pedido_id, producto_id, nombre_producto, color, capacidad, precio, cantidad)
                                      VALUES (?,?,?,?,?,?,?)');
            $stmtStock = $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($carrito as $item) {
                $stmtDet->execute([$pedidoId, $item['producto_id'], $item['nombre'], $item['color'], $item['capacidad'], $item['precio'], $item['cantidad']]);
                $stmtStock->execute([$item['cantidad'], $item['producto_id'], $item['cantidad']]);
            }
            $pdo->commit();
            $_SESSION['carrito'] = [];
            redirigir('gracias.php?pedido=' . $pedidoId);
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errores[] = 'No se pudo procesar el pedido. Intenta nuevamente.';
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="container page-head"><h1>Finalizar compra</h1></section>

<section class="container checkout-layout">
  <form method="post" class="checkout-form" novalidate>
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <?php if ($errores): ?>
      <div class="alert alert-error">
        <ul><?php foreach ($errores as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <h3>Datos de envío</h3>
    <div class="form-grid">
      <div class="form-group">
        <label for="nombre">Nombre completo *</label>
        <input type="text" id="nombre" name="nombre" required value="<?= esc($_POST['nombre'] ?? $usuario['nombre'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="email">Correo electrónico *</label>
        <input type="email" id="email" name="email" required value="<?= esc($_POST['email'] ?? $usuario['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="telefono">Teléfono *</label>
        <input type="tel" id="telefono" name="telefono" required value="<?= esc($_POST['telefono'] ?? $usuario['telefono'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="departamento">Departamento *</label>
        <select id="departamento" name="departamento" required>
          <option value="">Selecciona</option>
          <?php foreach (['Amazonas','Antioquia','Arauca','Atlántico','Bolívar','Boyacá','Caldas','Caquetá','Casanare','Cauca','Cesar','Chocó','Córdoba','Cundinamarca','Guainía','Guaviare','Huila','La Guajira','Magdalena','Meta','Nariño','Norte de Santander','Putumayo','Quindío','Risaralda','San Andrés','Santander','Sucre','Tolima','Valle del Cauca','Vaupés','Vichada','Bogotá D.C.'] as $dep): ?>
            <option value="<?= esc($dep) ?>" <?= ($_POST['departamento'] ?? '') === $dep ? 'selected' : '' ?>><?= esc($dep) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="ciudad">Ciudad *</label>
        <input type="text" id="ciudad" name="ciudad" required value="<?= esc($_POST['ciudad'] ?? $usuario['ciudad'] ?? '') ?>">
      </div>
      <div class="form-group form-full">
        <label for="direccion">Dirección *</label>
        <input type="text" id="direccion" name="direccion" required value="<?= esc($_POST['direccion'] ?? $usuario['direccion'] ?? '') ?>">
      </div>
      <div class="form-group form-full">
        <label for="info_adicional">Información adicional</label>
        <textarea id="info_adicional" name="info_adicional" rows="3" placeholder="Torre, apartamento, indicaciones de entrega..."><?= esc($_POST['info_adicional'] ?? '') ?></textarea>
      </div>
    </div>
    <p class="checkout-note">Al finalizar, el pedido quedará registrado en estado <strong>Pendiente</strong>. Nuestro equipo te contactará para coordinar el pago y la entrega.</p>
    <button type="submit" class="btn btn-primary btn-lg btn-block">Confirmar pedido</button>
  </form>

  <aside class="checkout-summary">
    <h3>Resumen del pedido</h3>
    <?php foreach ($carrito as $item): ?>
      <div class="summary-item">
        <img src="<?= esc($item['imagen']) ?>" alt="<?= esc($item['nombre']) ?>">
        <div>
          <p class="summary-item-name"><?= esc($item['nombre']) ?></p>
          <p class="summary-item-meta">Cant: <?= (int)$item['cantidad'] ?><?= $item['color'] ? ' · ' . esc($item['color']) : '' ?><?= $item['capacidad'] ? ' · ' . esc($item['capacidad']) : '' ?></p>
        </div>
        <span><?= formatear_precio((float)$item['precio'] * (int)$item['cantidad']) ?></span>
      </div>
    <?php endforeach; ?>
    <div class="summary-row"><span>Subtotal</span><span><?= formatear_precio($subtotal) ?></span></div>
    <div class="summary-row"><span>Envío</span><span><?= $envio > 0 ? formatear_precio($envio) : 'Gratis' ?></span></div>
    <div class="summary-row summary-total"><span>Total</span><span><?= formatear_precio($total) ?></span></div>
  </aside>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>