<?php ob_start(); ?>
<div class="min-h-screen flex items-center justify-center px-4 py-16">
    <!-- Back link -->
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
            <h1 class="text-2xl font-bold text-white mt-6 mb-1">Create your account</h1>
            <p class="text-sm" style="color:#7A8494;">Start sharing your links in under a minute</p>
        </div>

        <!-- Global error -->
        <?php if (!empty($errors['global'])): ?>
            <div class="mb-4 p-4 rounded-xl text-sm" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#f87171;"><?= h($errors['global']) ?></div>
        <?php endif; ?>

        <form method="POST" action="/register" class="glass rounded-2xl p-8 space-y-5">
            <?= $csrfField ?>

            <!-- Username -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Username</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-medium" style="color:#6A7585;">@</span>
                    <input
                        type="text" name="username"
                        class="form-input pl-8 <?= isset($errors['username']) ? 'border-red-500/50' : '' ?>"
                        placeholder="yourname"
                        value="<?= \App\Core\Session::old('username') ?>"
                        required autocomplete="username" autocapitalize="off" spellcheck="false"
                        pattern="[a-z0-9_]{3,30}" title="3–30 chars: lowercase letters, numbers, underscores"
                    >
                </div>
                <?php if (!empty($errors['username'])): ?>
                    <p class="mt-1.5 text-xs" style="color:#f87171;"><?= h($errors['username']) ?></p>
                <?php endif; ?>
                <p class="mt-1.5 text-xs" style="color:#5E6B7A;">sync.lume.co/@yourname</p>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Email</label>
                <input
                    type="email" name="email"
                    class="form-input <?= isset($errors['email']) ? 'border-red-500/50' : '' ?>"
                    placeholder="you@example.com"
                    value="<?= \App\Core\Session::old('email') ?>"
                    required autocomplete="email"
                >
                <?php if (!empty($errors['email'])): ?>
                    <p class="mt-1.5 text-xs" style="color:#f87171;"><?= h($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Password</label>
                <input
                    type="password" name="password"
                    class="form-input <?= isset($errors['password']) ? 'border-red-500/50' : '' ?>"
                    placeholder="Min. 8 characters"
                    required autocomplete="new-password" minlength="8"
                >
                <?php if (!empty($errors['password'])): ?>
                    <p class="mt-1.5 text-xs" style="color:#f87171;"><?= h($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Confirm Password</label>
                <input
                    type="password" name="password_confirm"
                    class="form-input <?= isset($errors['password_confirm']) ? 'border-red-500/50' : '' ?>"
                    placeholder="Repeat password"
                    required autocomplete="new-password"
                >
                <?php if (!empty($errors['password_confirm'])): ?>
                    <p class="mt-1.5 text-xs" style="color:#f87171;"><?= h($errors['password_confirm']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary w-full text-white py-3 rounded-xl font-semibold text-base justify-center">
                Create account
            </button>

            <p class="text-center text-sm" style="color:#7A8494;">
                Already have an account? <a href="/login" style="color:#00E5FF;" class="hover:opacity-80 font-medium">Login</a>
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
