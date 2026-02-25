<?php ob_start(); ?>
<div class="min-h-screen flex items-center justify-center px-4 py-16">
    <a href="/" class="fixed top-6 left-6 flex items-center gap-2 text-sm transition-colors back-link" style="color:#7A8494;">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Back
    </a>

    <div id="auth-card" class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2.5 justify-center">
                <div class="w-10 h-10 rounded-xl btn-primary flex items-center justify-center text-white font-bold text-lg">S</div>
                <span class="font-bold text-white text-2xl tracking-tight">Sync</span>
            </a>
            <h1 class="text-2xl font-bold text-white mt-6 mb-1">Welcome back</h1>
            <p class="text-sm" style="color:#7A8494;">Login to manage your Sync page</p>
        </div>

        <?php if (!empty($success)): ?>
            <div class="mb-4 p-4 rounded-xl text-sm" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);color:#34d399;"><?= h($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="mb-4 p-4 rounded-xl text-sm" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#f87171;"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/login" class="glass rounded-2xl p-8 space-y-5">
            <?= $csrfField ?>

            <div>
                <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Email</label>
                <input
                    type="email" name="email"
                    class="form-input"
                    placeholder="you@example.com"
                    value="<?= \App\Core\Session::old('email') ?>"
                    required autocomplete="email"
                >
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium" style="color:#9BA4B0;">Password</label>
                </div>
                <input
                    type="password" name="password"
                    class="form-input"
                    placeholder="Your password"
                    required autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn-primary w-full text-white py-3 rounded-xl font-semibold text-base justify-center">
                Login
            </button>

            <p class="text-center text-sm" style="color:#7A8494;">
                Don't have an account? <a href="/register" style="color:#00E5FF;" class="hover:opacity-80 font-medium">Sign up free</a>
            </p>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
$extraScripts = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof gsap !== 'undefined') {
        gsap.from('#auth-card', { y: 30, opacity: 0, duration: 0.6, ease: 'power3.out' });
    }
});
</script>
JS;
require __DIR__ . '/../layouts/app.php';
