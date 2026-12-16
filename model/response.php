<?php
declare(strict_types=1);

set_exception_handler(function (Throwable $exception): void {
    error_log($exception->getMessage());
    json_response([
        'success' => false,
        'message' => 'Terjadi kesalahan server. Periksa konfigurasi database.',
    ], 500);
});

function json_response(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function request_data(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $raw = file_get_contents('php://input');

    if (
        $raw !== false &&
        $raw !== '' &&
        (stripos($contentType, 'application/json') !== false || str_starts_with(ltrim($raw), '{'))
    ) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }

    return $_POST;
}

function require_method(string $method): void
{
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== strtoupper($method)) {
        json_response([
            'success' => false,
            'message' => 'Metode request tidak diizinkan.',
        ], 405);
    }
}

function clean_string(mixed $value): string
{
    return trim((string)($value ?? ''));
}
