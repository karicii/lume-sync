<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title ?? 'Dashboard — Sync') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 400: '#00E5FF', 500: '#00CCE5', 600: '#00B4CC', 700: '#8A2BE2' },
                        surface: '#0A0E17',
                        card:    '#161B27',
                        border:  '#2A3447',
                    },
                    fontFamily: { sans: ['Space Grotesk', 'Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>

    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- SortableJS for drag-and-drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js" defer></script>
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>

    <style>
        body { background-color: #0A0E17; color: #B0B8C4; }
        .glass  { background: rgba(22,27,39,0.7); backdrop-filter: blur(16px); border: 1px solid #2A3447; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.6rem 1rem; border-radius: 0.75rem; color: #7A8494; font-size: 0.9rem; font-weight: 500; transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(0,229,255,0.08); color: #00E5FF; }
        .form-input { background: rgba(22,27,39,0.8); border: 1px solid #2A3447; color: #B0B8C4; border-radius: 0.75rem; padding: 0.75rem 1rem; width: 100%; transition: border-color 0.2s, box-shadow 0.2s; }
        .form-input:focus { outline: none; border-color: #00E5FF; box-shadow: 0 0 0 3px rgba(0,229,255,0.15); }
        .form-input::placeholder { color: rgba(176,184,196,0.4); }
        .btn-primary { background: linear-gradient(90deg, #00E5FF, #8A2BE2); border-radius: 0.75rem; padding: 0.65rem 1.5rem; font-weight: 600; font-size: 0.9rem; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 0 20px rgba(0,229,255,0.3), 0 8px 25px rgba(138,43,226,0.2); }
        .btn-ghost { background: rgba(22,27,39,0.6); border: 1px solid #2A3447; border-radius: 0.75rem; padding: 0.65rem 1.2rem; font-weight: 500; font-size: 0.875rem; transition: all 0.2s; }
        .btn-ghost:hover { background: rgba(0,229,255,0.06); border-color: rgba(0,229,255,0.3); }
        .link-card { background: rgba(22,27,39,0.5); border: 1px solid #2A3447; border-radius: 1rem; transition: all 0.2s; }
        .link-card:hover { border-color: rgba(0,229,255,0.3); background: rgba(0,229,255,0.04); }
        .drag-handle { cursor: grab; } .drag-handle:active { cursor: grabbing; }
        .toast { position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999; padding: 0.875rem 1.25rem; border-radius: 0.875rem; font-size: 0.875rem; font-weight: 500; animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    </style>
</head>
<body class="min-h-screen font-sans antialiased">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 shrink-0 flex flex-col" style="background:#0D1120; border-right:1px solid #2A3447;">
        <!-- Logo -->
        <div class="px-6 py-5 border-b" style="border-color:#2A3447;">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg btn-primary flex items-center justify-center text-white font-bold text-sm">S</div>
                <span class="font-bold text-white text-lg tracking-tight">Sync</span>
                <span class="text-xs text-brand-400 font-medium ml-auto">by Lume</span>
            </a>
        </div>

        <!-- User info -->
        <div class="px-4 py-4 border-b" style="border-color:#2A3447;">
            <div class="flex items-center gap-3 p-2 rounded-xl" style="background:rgba(22,27,39,0.6);">
                <?php $av = ($profile ?? null)['avatar_url'] ?? null; ?>
                <div class="w-9 h-9 rounded-full overflow-hidden shrink-0" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">
                    <?php if ($av): ?>
                        <img src="<?= h($av) ?>" alt="Avatar" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-white font-bold text-sm"><?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?></div>
                    <?php endif; ?>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?= h($user['username'] ?? '') ?></p>
                    <p class="text-xs truncate" style="color:#7A8494;">@<?= h($user['username'] ?? '') ?></p>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="/dashboard" class="sidebar-link <?= isActive('/dashboard') && !isActive('/dashboard/') ? 'active' : '' ?>">
                <svg class="w-4.5 h-4.5 shrink-0" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Overview
            </a>
            <a href="/dashboard/links" class="sidebar-link <?= isActive('/dashboard/links') ? 'active' : '' ?>">
                <svg class="w-4.5 h-4.5 shrink-0" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                Links
            </a>
            <a href="/dashboard/profile" class="sidebar-link <?= isActive('/dashboard/profile') ? 'active' : '' ?>">
                <svg class="w-4.5 h-4.5 shrink-0" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Profile
            </a>
            <a href="/@<?= h($user['username'] ?? '') ?>" target="_blank" class="sidebar-link">
                <svg class="w-4.5 h-4.5 shrink-0" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                My Page
            </a>
        </nav>

        <!-- Logout -->
        <div class="px-3 py-4 border-t" style="border-color:#2A3447;">
            <form method="POST" action="/logout">
                <?= $csrfField ?>
                <button type="submit" class="sidebar-link w-full text-left hover:text-red-400 hover:bg-red-500/10">
                    <svg class="w-4.5 h-4.5 shrink-0" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 overflow-auto">
        <?= $content ?? '' ?>
    </main>
</div>

<!-- Toast -->
<?php require __DIR__ . '/../partials/toast.php'; ?>

<script src="<?= asset('assets/js/app.js') ?>"></script>
<script src="<?= asset('assets/js/dashboard.js') ?>"></script>
<?= $extraScripts ?? '' ?>
</body>
</html>
