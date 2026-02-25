<?php
declare(strict_types=1);

namespace App\Core;

class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        session_name('sync_session');
        session_start();
        self::$started = true;
    }

    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    // ── Flash messages ─────────────────────────────────────────────────────

    public static function flash(string $key, mixed $value): void
    {
        self::start();
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash(string $key, mixed $default = null): mixed
    {
        self::start();
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public static function hasFlash(string $key): bool
    {
        self::start();
        return isset($_SESSION['_flash'][$key]);
    }

    // ── Old input (form repopulation) ──────────────────────────────────────

    /**
     * Store form input for repopulation on redirect back.
     */
    public static function flashOld(array $data, array $except = ['password', 'password_confirm']): void
    {
        $filtered = array_diff_key($data, array_flip($except));
        self::flash('_old_input', $filtered);
    }

    /**
     * Get old input value (returns escaped string).
     */
    public static function old(string $key, string $default = ''): string
    {
        $old = $_SESSION['_flash']['_old_input'] ?? [];
        return htmlspecialchars((string)($old[$key] ?? $default), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    // ── Session lifecycle ──────────────────────────────────────────────────

    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly'  => $p['httponly'],
                'samesite'  => $p['samesite'] ?? 'Strict',
            ]);
        }

        session_destroy();
        self::$started = false;
    }

    // ── Auth shortcuts ─────────────────────────────────────────────────────

    public static function isLoggedIn(): bool
    {
        return self::has('user_id');
    }

    public static function userId(): ?int
    {
        return self::has('user_id') ? (int)self::get('user_id') : null;
    }

    public static function user(): ?array
    {
        return self::get('user');
    }
}
