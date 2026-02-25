<?php
declare(strict_types=1);

namespace App\Core;

class CSRF
{
    private const TOKEN_KEY   = '_csrf_token';
    private const TOKEN_BYTES = 32;

    /**
     * Get the current CSRF token (generate one if none exists).
     */
    public static function token(): string
    {
        Session::start();

        if (!Session::has(self::TOKEN_KEY)) {
            Session::set(self::TOKEN_KEY, bin2hex(random_bytes(self::TOKEN_BYTES)));
        }

        return Session::get(self::TOKEN_KEY);
    }

    /**
     * Generate a hidden input field with the CSRF token.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . h(self::token()) . '">';
    }

    /**
     * Verify the submitted CSRF token.
     * Checks: $_POST, JSON body, X-CSRF-Token header.
     */
    public static function verify(): bool
    {
        Session::start();

        $stored = Session::get(self::TOKEN_KEY, '');
        if (empty($stored)) {
            return false;
        }

        $submitted = self::extractToken();
        if (empty($submitted)) {
            return false;
        }

        $valid = hash_equals($stored, $submitted);

        if ($valid) {
            // Rotate token
            Session::set(self::TOKEN_KEY, bin2hex(random_bytes(self::TOKEN_BYTES)));
        }

        return $valid;
    }

    /**
     * Verify or die with 403. For AJAX requests, returns JSON.
     */
    public static function enforceOrFail(): void
    {
        if (self::verify()) {
            return;
        }

        http_response_code(403);

        if (self::isAjax()) {
            header('Content-Type: application/json; charset=utf-8');
            die(json_encode(['error' => 'Invalid or missing CSRF token.']));
        }

        die('<h1>403 Forbidden</h1><p>Invalid or missing CSRF token.</p>');
    }

    /**
     * Extract CSRF token from various sources.
     */
    private static function extractToken(): string
    {
        // 1) POST field (standard forms)
        if (!empty($_POST['csrf_token'])) {
            return $_POST['csrf_token'];
        }

        // 2) X-CSRF-Token header (AJAX)
        $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!empty($header)) {
            return $header;
        }

        // 3) JSON body (application/json POSTs)
        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $raw  = file_get_contents('php://input');
            $data = json_decode($raw, true);
            if (is_array($data) && !empty($data['csrf_token'])) {
                return $data['csrf_token'];
            }
        }

        return '';
    }

    /**
     * Detect AJAX / fetch requests.
     */
    private static function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
    }
}
