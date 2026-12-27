<?php
require_once dirname(__DIR__, 2) . '/includes/funciones.php';
iniciarSesion();
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/index.php'));
    exit;
}