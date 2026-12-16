<?php
declare(strict_types=1);

function load_env_file(?string $path = null): void
{
    static $loaded = false;

    if ($loaded) {
        return;
    }

    $loaded = true;
    $path = $path ?: dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';

    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ($key === '' || getenv($key) !== false) {
            continue;
        }

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

function env_value(string $key, mixed $default = null): mixed
{
    load_env_file();

    $value = getenv($key);
    return $value === false || $value === '' ? $default : $value;
}

function app_url(string $path = ''): string
{
    $base = rtrim((string)env_value('APP_URL', ''), '/');

    if ($base === '') {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $rootPath = preg_replace('#/backend(?:/.*)?$#', '', $scriptDir) ?: '';
        $base = $scheme . '://' . $host . rtrim($rootPath, '/');
    }

    return $base . '/' . ltrim($path, '/');
}

function safe_redirect_path(?string $path, string $fallback = 'index.html'): string
{
    $path = trim((string)$path);

    if ($path === '' || preg_match('#^[a-z][a-z0-9+.-]*://#i', $path) || str_starts_with($path, '//')) {
        return $fallback;
    }

    $path = ltrim($path, '/');
    return $path === '' ? $fallback : $path;
}
