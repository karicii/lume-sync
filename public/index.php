<?php
declare(strict_types=1);

// ── Bootstrap ──────────────────────────────────────────────────────────────
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/helpers.php';
loadEnv(BASE_PATH . '/.env');

// ── Autoloader (PSR-4 minimal) ─────────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $base   = BASE_PATH . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file     = $base . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// ── Error display based on environment ────────────────────────────────────
if (($_ENV['APP_ENV'] ?? 'production') === 'local') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ── Session start ──────────────────────────────────────────────────────────
\App\Core\Session::start();

// ── Router ─────────────────────────────────────────────────────────────────
$router = new \App\Core\Router();

require BASE_PATH . '/routes/web.php';

// ── Dispatch ───────────────────────────────────────────────────────────────
$uri    = $_SERVER['REQUEST_URI']  ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Support _method override for forms (PUT/DELETE via POST)
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

$router->dispatch($uri, $method);
