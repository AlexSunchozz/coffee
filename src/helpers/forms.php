<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

function coffee_form_token(bool $create = false): ?string
{
    session_name('coffee_form');
    if (!$create && !is_string($_COOKIE[session_name()] ?? null)) {
        return null;
    }
    $started = session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || str_starts_with(coffee_env('APP_URL'), 'https://'),
        'cookie_path' => coffee_url(),
    ]);
    if (!$started) {
        throw new RuntimeException('Cannot start the form session');
    }
    if ($create && !isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $token = $_SESSION['csrf'] ?? null;
    session_write_close();

    return $token;
}
