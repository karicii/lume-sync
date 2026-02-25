<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\PublicController;

// ── Public routes ──────────────────────────────────────────────────────────
$router->get('/',         [HomeController::class, 'index'],    'home');

// Auth
$router->get('/register', [AuthController::class, 'showRegister'], 'register');
$router->post('/register',[AuthController::class, 'register']);
$router->get('/login',    [AuthController::class, 'showLogin'],    'login');
$router->post('/login',   [AuthController::class, 'login']);
$router->post('/logout',  [AuthController::class, 'logout'],       'logout');

// Dashboard (protected — controller enforces auth)
$router->get('/dashboard',                [DashboardController::class, 'index'],       'dashboard');
$router->get('/dashboard/links',          [DashboardController::class, 'links'],       'dashboard.links');
$router->post('/dashboard/links/add',     [DashboardController::class, 'addLink']);
$router->post('/dashboard/links/toggle',  [DashboardController::class, 'toggleLink']);
$router->post('/dashboard/links/delete',  [DashboardController::class, 'deleteLink']);
$router->post('/dashboard/links/reorder', [DashboardController::class, 'reorderLinks']);
$router->get('/dashboard/profile',        [DashboardController::class, 'showProfile'], 'dashboard.profile');
$router->post('/dashboard/profile',       [DashboardController::class, 'updateProfile']);

// Click tracking
$router->get('/go/:id', [PublicController::class, 'go'], 'link.go');

// ── @username public page — MUST be last to avoid catching reserved routes ─
$router->get('/@:username', [PublicController::class, 'show'], 'public.page');
