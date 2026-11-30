<?php
declare(strict_types=1);

$root = dirname(__DIR__) . '/dist';
require $root . '/bootstrap.php';

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH);
$base = coffee_base();

if (!is_string($path) || ($path !== $base && !str_starts_with($path, $base . '/'))) {
    http_response_code(404);
    return;
}

$route = substr($path, strlen($base));
if (preg_match('~(?:^|/)\.~', $route) || preg_match('~^/(?:app|bootstrap\.php)(?:/|$)~i', $route)) {
    http_response_code(403);
    return;
}

if ($route === '/api/send.php') {
    require $root . '/api/send.php';
    return;
}

$asset = preg_match('~^/(?:css/[\w/-]+\.(?:css|css\.map)|js/[\w/-]+\.(?:js|js\.map)|img/[\w./-]+\.(?:svg|webp|avif|png|jpe?g|gif|ico)|fonts/[\w./-]+\.woff2|favicon\.ico|site\.webmanifest)$~iD', $route);
if ($asset) {
    $file = $root . $route;
    if (!is_file($file)) {
        http_response_code(404);
        return;
    }
    if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        return;
    }

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'map' => 'application/json',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'jpg', 'jpeg' => 'image/jpeg',
        'woff2' => 'font/woff2',
        'webmanifest' => 'application/manifest+json',
        default => 'image/' . $ext,
    };
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . filesize($file));
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        readfile($file);
    }
    return;
}

require $root . '/index.php';
