<?php
declare(strict_types=1);

function env(string $key, $default = null)
{
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    $value = getenv($key);
    return $value !== false ? $value : $default;
}

function base_path(string $path = ''): string
{
    return dirname(__DIR__) . ($path !== '' ? DIRECTORY_SEPARATOR . $path : '');
}

function public_path(string $path = ''): string
{
    return base_path('public' . ($path !== '' ? DIRECTORY_SEPARATOR . $path : ''));
}

function view(string $name, array $data = []): string
{
    $viewFile = base_path('resources/views/' . $name . '.php');
    if (!file_exists($viewFile)) {
        throw new RuntimeException("View '{$name}' not found.");
    }

    extract($data, EXTR_SKIP);
    ob_start();
    include $viewFile;
    return ob_get_clean();
}

function render(string $name, array $data = []): void
{
    echo view($name, $data);
}

function routePath(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    $path = rtrim($uri, '/');
    return $path === '' ? '/' : $path;
}
