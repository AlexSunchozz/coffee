<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

function coffee_env(string $key, string $default = ''): string
{
    static $fileValues = null;
    if ($fileValues === null) {
        $explicit = getenv('COFFEE_ENV_FILE') ?: '';
        $resolved = realpath($explicit ?: dirname(COFFEE_ROOT) . '/.env');
        if ($resolved !== false && !coffee_outside_public($resolved)) {
            throw new RuntimeException('Configuration must be outside the document root');
        }
        if ($resolved === false && $explicit !== '') {
            throw new RuntimeException('Configuration file is unavailable');
        }
        // Parse quietly because the PHP warning can contain the configuration path.
        $loaded = $resolved === false ? [] : @parse_ini_file($resolved, false, INI_SCANNER_RAW);
        if ($loaded === false) {
            throw new RuntimeException('Invalid application configuration');
        }
        $fileValues = $loaded;
    }

    $value = getenv($key);
    return $value !== false ? $value : ($fileValues[$key] ?? $default);
}

function coffee_outside_public(string $absolutePath): bool
{
    $normalize = static function (string $path): string {
        $path = str_replace('\\', '/', $path);
        return DIRECTORY_SEPARATOR === '\\' ? strtolower($path) : $path;
    };
    $path = $normalize($absolutePath);
    $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $roots = $documentRoot === '' ? [COFFEE_ROOT] : [COFFEE_ROOT, $documentRoot];

    foreach ($roots as $directory) {
        $resolved = realpath($directory);
        if ($resolved !== false) {
            $root = rtrim($normalize($resolved), '/');
            if ($path === $root || str_starts_with($path, $root . '/')) {
                return false;
            }
        }
    }
    return true;
}

function coffee_enabled(string $key): bool
{
    return filter_var(coffee_env($key, 'false'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
        ?? throw new RuntimeException('Invalid boolean configuration');
}

function coffee_base(): string
{
    $base = rtrim(coffee_env('APP_BASE_PATH'), '/');
    if ($base !== '' && !preg_match('~^(/[A-Za-z0-9_-]+)+$~D', $base)) {
        throw new RuntimeException('Invalid APP_BASE_PATH');
    }
    return $base;
}
