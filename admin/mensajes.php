<?php
require_once __DIR__ . '/includes/auth.php';
$pdo = getPDO();
$tituloAdmin = 'Mensajes';
$mensajes = $pdo->query('SELECT * FROM mensajes ORDER BY created_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<h1 class="admin-title">Mensajes de contacto</h1>
<div class="admin-section">
  <?php if (!$mensajes): ?><p style="color:#6e6e73">No hay mensajes.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Asunto</th><th>Mensaje</th><th>Fecha</th></tr></thead>
    <tbody>
      <?php foreach ($mensajes as $m): ?>
        <tr>
          <td><?= esc($m['nombre']) ?></td>
          <td><?= esc($m['email']) ?></td>
          <td><?= esc($m['asunto'] ?: '—') ?></td>
          <td style="max-width:340px"><?= nl2br(esc($m['mensaje'])) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>