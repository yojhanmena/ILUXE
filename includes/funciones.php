<?php
require_once dirname(__DIR__) . '/config/database.php';

function iniciarSesion(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function csrf_token(): string {
    iniciarSesion();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function verificar_csrf(?string $token): bool {
    iniciarSesion();
    return $token !== null && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function esc($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function formatear_precio(float $p): string { return '$' . number_format($p, 0, ',', '.'); }

function url(string $path = ''): string { return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'); }

function redirigir(string $path): void { header('Location: ' . url($path)); exit; }

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = @iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'producto';
}

function slug_unico(PDO $pdo, string $slug, ?int $excludeId = null): string {
    $base = $slug; $i = 2;
    while (true) {
        $sql = 'SELECT COUNT(*) FROM productos WHERE slug = ?' . ($excludeId ? ' AND id <> ?' : '');
        $stmt = $pdo->prepare($sql);
        $params = [$slug];
        if ($excludeId) $params[] = $excludeId;
        $stmt->execute($params);
        if ((int)$stmt->fetchColumn() === 0) return $slug;
        $slug = $base . '-' . $i++;
    }
}

/* ---------- CARRITO ---------- */
function carrito_obtener(): array { iniciarSesion(); return $_SESSION['carrito'] ?? []; }
function carrito_guardar(array $c): void { iniciarSesion(); $_SESSION['carrito'] = $c; }
function carrito_key(int $id, string $color, string $cap): string { return $id . '|' . $color . '|' . $cap; }

function carrito_agregar(int $pid, int $cant, string $color = '', string $cap = ''): array {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id = ? AND activo = 1');
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    if (!$p) return ['ok' => false, 'msg' => 'Producto no encontrado'];
    if ((int)$p['stock'] < $cant) return ['ok' => false, 'msg' => 'Stock insuficiente'];
    $carrito = carrito_obtener();
    $key = carrito_key($pid, $color, $cap);
    if (isset($carrito[$key])) $carrito[$key]['cantidad'] += $cant;
    else $carrito[$key] = [
        'producto_id' => $pid, 'nombre' => $p['nombre'], 'precio' => (float)$p['precio'],
        'imagen' => $p['imagen_principal'], 'color' => $color, 'capacidad' => $cap, 'cantidad' => $cant,
    ];
    $carrito[$key]['cantidad'] = min($carrito[$key]['cantidad'], (int)$p['stock']);
    carrito_guardar($carrito);
    return ['ok' => true, 'msg' => 'Producto agregado', 'count' => carrito_count()];
}

function carrito_actualizar(string $key, int $cant): array {
    $carrito = carrito_obtener();
    if (!isset($carrito[$key])) return ['ok' => false, 'msg' => 'Item no encontrado'];
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT stock FROM productos WHERE id = ?');
    $stmt->execute([$carrito[$key]['producto_id']]);
    $p = $stmt->fetch();
    $stock = $p ? (int)$p['stock'] : 0;
    if ($stock < 1) {
        unset($carrito[$key]);
        carrito_guardar($carrito);
        return ['ok' => true, 'count' => carrito_count(), 'total' => formatear_precio(carrito_total())];
    }
    $cant = min(max(1, $cant), $stock);
    $carrito[$key]['cantidad'] = $cant;
    carrito_guardar($carrito);
    return ['ok' => true, 'count' => carrito_count(), 'total' => formatear_precio(carrito_total())];
}

function carrito_eliminar(string $key): array {
    $carrito = carrito_obtener();
    unset($carrito[$key]);
    carrito_guardar($carrito);
    return ['ok' => true, 'count' => carrito_count(), 'total' => formatear_precio(carrito_total())];
}

function carrito_total(): float {
    $t = 0; foreach (carrito_obtener() as $i) $t += $i['precio'] * $i['cantidad']; return $t;
}

function carrito_count(): int {
    $c = 0; foreach (carrito_obtener() as $i) $c += $i['cantidad']; return $c;
}

function carrito_recalcular(): array {
    $pdo = getPDO();
    $carrito = carrito_obtener();
    foreach ($carrito as $key => &$item) {
        $stmt = $pdo->prepare('SELECT precio, stock, activo FROM productos WHERE id = ?');
        $stmt->execute([$item['producto_id']]);
        $p = $stmt->fetch();
        if (!$p || !$p['activo'] || (int)$p['stock'] < 1) { unset($carrito[$key]); continue; }
        $item['precio'] = (float)$p['precio'];
        $item['cantidad'] = min($item['cantidad'], (int)$p['stock']);
    }
    unset($item);
    carrito_guardar($carrito);
    return $carrito;
}

/* ---------- SUBIDA DE IMÁGENES ---------- */
function subir_imagen(array $file): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!isset($allowed[$mime])) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null;
    $dir = dirname(__DIR__) . '/uploads/productos/';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $nombre = uniqid('prod_') . '.' . $allowed[$mime];
    if (move_uploaded_file($file['tmp_name'], $dir . $nombre)) return 'uploads/productos/' . $nombre;
    return null;
}

function envio_costo(float $subtotal): float {
    return $subtotal >= 1500000 ? 0.0 : 25000.0;
}