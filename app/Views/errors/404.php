<?php ob_start(); ?>
<div class="min-h-screen flex items-center justify-center px-6">
    <div class="text-center">
        <p class="text-8xl font-extrabold mb-4 gradient-text">404</p>
        <h1 class="text-2xl font-bold text-white mb-3">Page not found</h1>
        <p class="text-base mb-8" style="color:#8A96A6;">The page you're looking for doesn't exist or has moved.</p>
        <a href="/" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center gap-2 mx-2">
            ← Go home
        </a>
        <a href="/dashboard" class="btn-ghost text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center gap-2 mx-2">
            Dashboard
        </a>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
