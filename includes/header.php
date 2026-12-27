<?php
require_once __DIR__ . '/funciones.php';
iniciarSesion();
$tituloPagina = $tituloPagina ?? 'iLUXE';
$descripcionPagina = $descripcionPagina ?? 'Tienda online premium de productos Apple en Colombia. iPhone, Mac, iPad, Apple Watch, AirPods y accesorios originales.';
$csrf = csrf_token();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= esc($csrf) ?>">
  <meta name="description" content="<?= esc($descripcionPagina) ?>">
  <title><?= esc($tituloPagina) ?> · iLUXE</title>
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/responsive.css') ?>">
</head>
<body<?= !empty($paginaAuth) ? ' class="auth-page"' : '' ?>>