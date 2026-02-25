<?php
declare(strict_types=1);

/**
 * Global helper functions — loaded by the front controller.
 */

/**
 * XSS-safe output: always use h() inside views instead of echo directly.
 */
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Load .env file (minimal — no external dependency).
 * Supports quoted values: KEY="value with spaces"
 */
function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }

        $key   = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));

        // Strip surrounding quotes
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
        putenv("{$key}={$value}");
    }
}

/**
 * Asset URL helper (busts cache with mtime).
 */
function asset(string $path): string
{
    $full = defined('BASE_PATH') ? BASE_PATH . '/public/' . ltrim($path, '/') : '';
    $ver  = ($full && file_exists($full)) ? filemtime($full) : time();
    return '/' . ltrim($path, '/') . '?v=' . $ver;
}

/**
 * Generate a full app URL.
 */
function appUrl(string $path = ''): string
{
    $base = rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/');
    return $base . '/' . ltrim($path, '/');
}

/**
 * Retrieve old form input (flash data).
 */
function old(string $key, string $default = ''): string
{
    $old = \App\Core\Session::getFlash('_old_input', null);
    if ($old === null) {
        // Don't consume the flash — just peek
        $old = $_SESSION['_flash']['_old_input'] ?? [];
    }
    return h($old[$key] ?? $default);
}

/**
 * Get the "Referer" header for redirect back.
 */
function backUrl(string $fallback = '/'): string
{
    return $_SERVER['HTTP_REFERER'] ?? $fallback;
}

/**
 * Check if the current URI matches a given path prefix.
 */
function isActive(string $path): bool
{
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    return $path === '/'
        ? $uri === '/'
        : str_starts_with($uri, $path);
}
