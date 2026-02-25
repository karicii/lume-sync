<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected array $appConfig;

    public function __construct()
    {
        $this->appConfig = require __DIR__ . '/../../config/app.php';
    }

    /**
     * Render a view file with extracted data.
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $appConfig = $this->appConfig;
        $csrfField = CSRF::field();
        $csrfToken = CSRF::token();

        $viewPath = __DIR__ . '/../Views/' . ltrim($view, '/') . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            die('View not found: ' . h($view));
        }

        require $viewPath;
    }

    /**
     * Return JSON response and exit.
     */
    protected function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * Redirect to a URL and exit.
     */
    protected function redirect(string $url, int $status = 302): never
    {
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirect back to the previous page.
     */
    protected function back(string $fallback = '/'): never
    {
        $this->redirect(backUrl($fallback));
    }

    /**
     * Return an error page and exit.
     */
    protected function abort(int $code, string $message = ''): never
    {
        http_response_code($code);

        if ($code === 404) {
            $this->render('errors/404', ['title' => '404 — Not Found']);
            exit;
        }

        echo $message ?: "<h1>Error {$code}</h1>";
        exit;
    }

    /**
     * Require authenticated session; redirect to login otherwise.
     */
    protected function requireAuth(): void
    {
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Please login to continue.');
            $this->redirect('/login');
        }
    }

    /**
     * Require guest (not logged in); redirect to dashboard otherwise.
     */
    protected function requireGuest(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/dashboard');
        }
    }

    /**
     * Flash old input and errors, then redirect back.
     */
    protected function backWithErrors(array $errors, array $input = [], string $fallback = '/'): never
    {
        Session::flash('errors', $errors);
        Session::flashOld($input);
        $this->back($fallback);
    }

    /**
     * Flash a success message and redirect.
     */
    protected function redirectWithSuccess(string $url, string $message): never
    {
        Session::flash('success', $message);
        $this->redirect($url);
    }

    /**
     * Flash an error message and redirect.
     */
    protected function redirectWithError(string $url, string $message): never
    {
        Session::flash('error', $message);
        $this->redirect($url);
    }
}
