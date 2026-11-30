<?php
declare(strict_types=1);

defined('COFFEE_PRIVATE') || exit;

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function coffee_url(string $path = ''): string
{
    return coffee_base() . '/' . ltrim($path, '/');
}

function coffee_asset(string $path): string
{
    return coffee_url($path);
}

/** Pass data through $props. Template names are authored in PHP. */
function coffee_render(string $template, array $props = []): void
{
    if (!preg_match('~^(pages|layout|ui|sections)(/[a-z0-9_-]+)+$~D', $template)) {
        throw new InvalidArgumentException('Invalid template name');
    }

    (static function (string $file, array $props): void {
        require $file;
    })(COFFEE_PRIVATE . '/' . $template . '.php', $props);
}

function coffee_data(string $name): array
{
    if (!preg_match('~^[a-z0-9_-]+(/[a-z0-9_-]+)*$~D', $name)) {
        throw new InvalidArgumentException('Invalid data file name');
    }
    return json_decode((string) file_get_contents(COFFEE_PRIVATE . '/data/' . $name . '.json'), true, 32, JSON_THROW_ON_ERROR);
}
