<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$pageBuffer = ob_get_level();
ob_start();
try {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $base = coffee_base();
    $route = is_string($path) && ($path === $base || str_starts_with($path, $base . '/'))
        ? substr($path, strlen($base)) : null;

    $routes = require COFFEE_PRIVATE . '/config/routes.php';
    $page = $route === null ? null : ($routes[rtrim($route, '/') ?: '/'] ?? null);

    if ($page === null) {
        http_response_code(404);
        coffee_render('layout/page', ['title' => 'Страница не найдена', 'view' => 'pages/not-found']);
        ob_end_flush();
        return;
    }

    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        ob_end_clean();
        return;
    }

    coffee_render('layout/page', $page);
    ob_end_flush();
} catch (Throwable) {
    while (ob_get_level() > $pageBuffer) {
        ob_end_clean();
    }
    error_log('[coffee] page rendering failed');
    http_response_code(500);
}
