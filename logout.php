<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
unset(
    $_SESSION['usuario_id'],
    $_SESSION['usuario_nombre'],
    $_SESSION['admin_id'],
    $_SESSION['admin_nombre']
);
redirigir('index.php');