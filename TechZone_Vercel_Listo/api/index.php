<?php
// Front controller for TechZone on Vercel (community PHP runtime).
$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Serve project assets through the same PHP function so routes work consistently.
if (preg_match('#^/assets/(.+)$#', $path, $m)) {
    $relative = $m[1];
    if (!preg_match('#^[A-Za-z0-9_./-]+$#', $relative) || str_contains($relative, '..')) {
        http_response_code(404); exit('Not found');
    }
    $file = $root . '/assets/' . $relative;
    if (!is_file($file)) { http_response_code(404); exit('Asset not found'); }
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $types = ['css'=>'text/css; charset=utf-8','js'=>'application/javascript; charset=utf-8','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','webp'=>'image/webp','svg'=>'image/svg+xml','ico'=>'image/x-icon'];
    header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
    header('Cache-Control: public, max-age=3600');
    readfile($file); exit;
}

$pages = [
    '/' => 'index.php', '/index.php' => 'index.php',
    '/productos' => 'productos.php', '/productos.php' => 'productos.php',
    '/nosotros' => 'nosotros.php', '/nosotros.php' => 'nosotros.php',
    '/galeria' => 'galeria.php', '/galeria.php' => 'galeria.php',
    '/contacto' => 'contacto.php', '/contacto.php' => 'contacto.php',
];
$page = $pages[$path] ?? null;
if (!$page || !is_file($root . '/' . $page)) {
    http_response_code(404);
    echo '<!doctype html><html lang="es"><meta charset="utf-8"><title>404 | TechZone</title><body style="font-family:system-ui;padding:3rem"><h1>404</h1><p>Página no encontrada.</p><a href="/">Volver a TechZone</a></body></html>';
    exit;
}
require $root . '/' . $page;
