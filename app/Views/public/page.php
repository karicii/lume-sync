<?php
// Public @username page — standalone, no dashboard layout
$theme = $profile['theme'] ?? 'dark';

$themeBg = [
    'dark'   => 'background:#0A0E17;',
    'light'  => 'background:#f0f2f8;',
    'purple' => 'background:linear-gradient(135deg,#120528,#0A0E17);',
    'cyan'   => 'background:linear-gradient(135deg,#001a2e,#0A0E17);',
    'rose'   => 'background:linear-gradient(135deg,#1a0511,#0A0E17);',
];

$themeAccent = [
    'dark'   => '#00E5FF',
    'light'  => '#00E5FF',
    'purple' => '#B026FF',
    'cyan'   => '#00E5FF',
    'rose'   => '#fb7185',
];

$themeText     = $theme === 'light' ? '#1a1a2e' : '#E2E8F0';
$themeSubtext  = $theme === 'light' ? 'rgba(30,30,60,0.55)' : '#8A96A6';
$themeLinkBg   = $theme === 'light' ? 'rgba(0,0,0,0.05)' : 'rgba(22,27,39,0.8)';
$themeLinkBorder = $theme === 'light' ? 'rgba(0,0,0,0.1)' : '#2A3447';
$accent        = $themeAccent[$theme] ?? '#00E5FF';
$bg            = $themeBg[$theme] ?? 'background:#0A0E17;';

$icons = ['instagram'=>'📸','twitter'=>'🐦','youtube'=>'🎬','tiktok'=>'🎵','spotify'=>'🎶','github'=>'💻','website'=>'🌐','email'=>'✉️','shop'=>'🛍️','link'=>'🔗'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?></title>

    <!-- OG meta -->
    <meta property="og:title" content="<?= h($profile['display_name'] ?: '@' . $user['username']) ?>">
    <meta property="og:description" content="<?= h(mb_substr($profile['bio'] ?? 'View my links on Sync', 0, 160)) ?>">
    <?php if (!empty($profile['avatar_url'])): ?>
        <meta property="og:image" content="<?= h($_ENV['APP_URL'] ?? '') . h($profile['avatar_url']) ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?= h(($_ENV['APP_URL'] ?? '') . '/@' . $user['username']) ?>">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { <?= $bg ?> color: <?= $themeText ?>; font-family: 'Space Grotesk', 'Inter', system-ui, sans-serif; min-height: 100vh; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        #profile-section {
            animation: fadeUp 0.55s ease both;
        }
        #links-list {
            animation: fadeUp 0.55s 0.35s ease both;
        }

        .link-btn {
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            width: 100%; padding: 0.875rem 1.25rem; border-radius: 0.875rem;
            font-weight: 600; font-size: 0.9375rem; letter-spacing: -0.01em;
            background: <?= $themeLinkBg ?>; border: 1px solid <?= $themeLinkBorder ?>;
            color: <?= $themeText ?>; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s, background 0.2s, border-color 0.2s;
            position: relative; overflow: hidden;
        }
        .link-btn:hover {
            background: <?= $accent ?>22;
            border-color: <?= $accent ?>55;
            transform: translateY(-2px);
            box-shadow: 0 8px 30px <?= $accent ?>22;
        }
        .link-btn:active { transform: translateY(0); }
    </style>
</head>
<body>

<div class="min-h-screen flex flex-col items-center py-12 px-4">
    <!-- Profile -->
    <div id="profile-section" class="flex flex-col items-center mb-8 w-full max-w-sm">
        <!-- Avatar -->
        <div class="w-24 h-24 rounded-full overflow-hidden mb-4" style="box-shadow:0 0 25px <?= $accent ?>33;background:linear-gradient(90deg,<?= $accent ?>,#8A2BE2);">
            <?php if (!empty($profile['avatar_url'])): ?>
                <img src="<?= h($profile['avatar_url']) ?>" alt="<?= h($user['username']) ?>" class="w-full h-full object-cover" loading="eager">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center font-bold text-3xl text-white">
                    <?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Name + handle -->
        <h1 class="text-xl font-bold mb-0.5" style="color:<?= $themeText ?>"><?= h($profile['display_name'] ?: $user['username']) ?></h1>
        <p class="text-sm font-medium mb-3" style="color:<?= $themeSubtext ?>;">@<?= h($user['username']) ?></p>

        <!-- Bio -->
        <?php if (!empty($profile['bio'])): ?>
            <p class="text-sm text-center leading-relaxed max-w-[280px]" style="color:<?= $themeSubtext ?>;"><?= h($profile['bio']) ?></p>
        <?php endif; ?>
    </div>

    <!-- Links -->
    <div class="w-full max-w-sm space-y-3" id="links-list">
        <?php if (empty($links)): ?>
            <p class="text-center text-sm" style="color:<?= $themeSubtext ?>;">No links here yet.</p>
        <?php else: ?>
            <?php foreach ($links as $link): ?>
                <a href="/go/<?= h($link['id']) ?>" class="link-btn" target="_blank" rel="noopener noreferrer">
                    <span class="text-lg"><?= $icons[$link['icon']] ?? '🔗' ?></span>
                    <?= h($link['title']) ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Powered by -->
    <div class="mt-12">
        <a href="/" class="flex items-center gap-1.5 text-xs font-medium" style="color:<?= $themeSubtext ?>;" title="Create your free Sync page">
            Made with
            <span class="font-bold" style="color:<?= $accent ?>;">Sync</span>
            · by <span style="color:<?= $accent ?>;">Lume</span>
        </a>
    </div>
</div>


</body>
</html>
