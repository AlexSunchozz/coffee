<?php
declare(strict_types=1);

$root = dirname(__DIR__) . '/dist';
require $root . '/bootstrap.php';

if (($argv[1] ?? '') === '--routes') {
    echo json_encode(array_keys(require COFFEE_PRIVATE . '/config/routes.php'), JSON_THROW_ON_ERROR);
    exit;
}

// A missing route exercises the real 404 template for the static demo.
$is404 = ($argv[1] ?? '') === '--404';
$route = $argv[1] ?? '';
if ($is404) {
    $routes = require COFFEE_PRIVATE . '/config/routes.php';
    $route = '/__coffee_static_404__';
    while (isset($routes[$route])) $route .= '_';
}
$_SERVER['REQUEST_URI'] = coffee_url($route);
$_SERVER['REQUEST_METHOD'] = 'GET';
require $root . '/index.php';

if ($is404 ? http_response_code() !== 404 : http_response_code() >= 400) {
    exit(1);
}
