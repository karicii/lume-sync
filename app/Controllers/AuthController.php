<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\CSRF;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        parent::__construct();
        $this->users = new User();
    }

    // ── GET /register ──────────────────────────────────────────────────────
    public function showRegister(): void
    {
        $this->requireGuest();

        $this->render('auth/register', [
            'title'  => 'Create your account — Sync',
            'errors' => Session::getFlash('errors', []),
        ]);
    }

    // ── POST /register ─────────────────────────────────────────────────────
    public function register(): void
    {
        $this->requireGuest();
        CSRF::enforceOrFail();

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        $input  = compact('username', 'email');
        $errors = $this->validateRegister($username, $email, $password, $confirm);

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flashOld($input);
            $this->redirect('/register');
        }

        $userId = $this->users->create($username, $email, $password);
        $user   = $this->users->findById($userId);

        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user', $user);

        $this->redirectWithSuccess('/dashboard', 'Welcome to Sync! Set up your profile below.');
    }

    // ── GET /login ─────────────────────────────────────────────────────────
    public function showLogin(): void
    {
        $this->requireGuest();

        $this->render('auth/login', [
            'title'   => 'Login — Sync',
            'error'   => Session::getFlash('error'),
            'success' => Session::getFlash('success'),
        ]);
    }

    // ── POST /login ────────────────────────────────────────────────────────
    public function login(): void
    {
        $this->requireGuest();
        CSRF::enforceOrFail();

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password']   ?? '';

        if ($this->users->isRateLimited($email)) {
            Session::flashOld(['email' => $email]);
            $this->redirectWithError('/login', 'Too many login attempts. Please wait 15 minutes.');
        }

        $user = $this->users->findByEmail($email);

        if (!$user || !$this->users->verifyPassword($password, $user['password'])) {
            $this->users->recordLoginAttempt($email);
            Session::flashOld(['email' => $email]);
            $this->redirectWithError('/login', 'Invalid email or password.');
        }

        Session::regenerate();
        Session::set('user_id', $user['id']);
        Session::set('user', $user);
        $this->redirect('/dashboard');
    }

    // ── POST /logout ───────────────────────────────────────────────────────
    public function logout(): void
    {
        CSRF::enforceOrFail();
        Session::destroy();
        $this->redirect('/');
    }

    // ── Validation ─────────────────────────────────────────────────────────
    private function validateRegister(string $username, string $email, string $password, string $confirm): array
    {
        $errors   = [];
        $reserved = $this->appConfig['reserved_usernames'] ?? [];

        // Username
        if (!preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
            $errors['username'] = 'Username must be 3–30 chars: lowercase letters, numbers, underscores only.';
        } elseif (in_array($username, $reserved, true)) {
            $errors['username'] = 'That username is reserved.';
        } elseif ($this->users->usernameExists($username)) {
            $errors['username'] = 'That username is already taken.';
        }

        // Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->users->emailExists($email)) {
            $errors['email'] = 'An account with that email already exists.';
        }

        // Password
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        return $errors;
    }
}
