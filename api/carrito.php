<?php
require_once dirname(__DIR__) . '/includes/funciones.php';
iniciarSesion();
header('Content-Type: application/json; charset=utf-8');

function json_out($data) { echo json_encode($data); exit; }

$action = $_POST['action'] ?? $_GET['action'] ?? '';
try {
    switch ($action) {
        case 'add':
            if (!verificar_csrf($_POST['csrf'] ?? null)) json_out(['ok' => false, 'msg' => 'Token inválido']);
            $pid = (int)($_POST['producto_id'] ?? 0);
            $cant = max(1, (int)($_POST['cantidad'] ?? 1));
            $color = trim($_POST['color'] ?? '');
            $cap = trim($_POST['capacidad'] ?? '');
            $res = carrito_agregar($pid, $cant, $color, $cap);
            $res['total'] = formatear_precio(carrito_total());
            json_out($res);
        case 'update':
            if (!verificar_csrf($_POST['csrf'] ?? null)) json_out(['ok' => false, 'msg' => 'Token inválido']);
            $key = $_POST['key'] ?? '';
            $cant = max(1, (int)($_POST['cantidad'] ?? 1));
            json_out(carrito_actualizar($key, $cant));
        case 'remove':
            if (!verificar_csrf($_POST['csrf'] ?? null)) json_out(['ok' => false, 'msg' => 'Token inválido']);
            json_out(carrito_eliminar($_POST['key'] ?? ''));
        case 'get':
            json_out(['ok' => true, 'items' => array_values(carrito_obtener()), 'count' => carrito_count(), 'total' => formatear_precio(carrito_total())]);
        default:
            json_out(['ok' => false, 'msg' => 'Acción inválida']);
    }
} catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'Error interno']);
}