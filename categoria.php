<?php
$slug = $_GET['slug'] ?? $_GET['categoria'] ?? '';
header('Location: productos.php?categoria=' . urlencode($slug));
exit;