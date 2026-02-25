<?php ob_start(); ?>
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white mb-1">Overview</h1>
        <p class="text-sm" style="color:#7A8494;">Here’s how your Sync page is performing.</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="stat-card glass rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider mb-3" style="color:#6A7585;">Total Links</p>
            <p class="text-4xl font-bold text-white"><?= count($links) ?></p>
            <p class="text-xs mt-1" style="color:#6A7585;"><?= count(array_filter($links, fn($l) => $l['is_active'])) ?> active</p>
        </div>
        <div class="stat-card glass rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider mb-3" style="color:#6A7585;">Total Clicks</p>
            <p class="text-4xl font-bold text-white"><?= number_format($totalClicks) ?></p>
            <p class="text-xs mt-1" style="color:#6A7585;">all time</p>
        </div>
        <div class="stat-card glass rounded-2xl p-5">
            <p class="text-xs font-medium uppercase tracking-wider mb-3" style="color:#6A7585;">Profile</p>
            <p class="text-base font-bold text-white truncate">@<?= h($user['username'] ?? '') ?></p>
            <a href="/<?= h('@' . ($user['username'] ?? '')) ?>" target="_blank" class="text-xs mt-1 inline-flex items-center gap-1" style="color:#00E5FF;">
                View page
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Recent links -->
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-white">Recent Links</h2>
                <a href="/dashboard/links" class="text-xs font-medium" style="color:#00E5FF;">Manage all →</a>
            </div>
            <?php if (empty($links)): ?>
                <div class="text-center py-8">
                    <p class="text-sm mb-4" style="color:#5E6B7A;">No links yet. Add your first one!</p>
                    <a href="/dashboard/links" class="btn-primary text-white px-4 py-2 rounded-xl text-sm font-semibold">Add a link</a>
                </div>
            <?php else: ?>
                <div class="space-y-2.5">
                    <?php foreach (array_slice($links, 0, 5) as $link): ?>
                        <div class="flex items-center gap-3 py-2.5 px-3 rounded-xl" style="background:rgba(22,27,39,0.6);">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm shrink-0" style="background:rgba(0,229,255,0.1);color:#00E5FF;">🔗</div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-white truncate"><?= h($link['title']) ?></p>
                                <p class="text-xs truncate" style="color:#6A7585;"><?= h($link['url']) ?></p>
                            </div>
                            <span class="text-xs font-semibold shrink-0" style="color:#7A8494;"><?= number_format($link['click_count']) ?> clicks</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Profile card -->
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-white">Your Profile</h2>
                <a href="/dashboard/profile" class="text-xs font-medium" style="color:#00E5FF;">Edit →</a>
            </div>
            <div class="flex flex-col items-center text-center py-4">
                <div class="w-20 h-20 rounded-full overflow-hidden mb-4" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">
                    <?php if (!empty($profile['avatar_url'])): ?>
                        <img src="<?= h($profile['avatar_url']) ?>" alt="Avatar" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-white font-bold text-2xl"><?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?></div>
                    <?php endif; ?>
                </div>
                <p class="font-semibold text-white text-lg"><?= h($profile['display_name'] ?: $user['username']) ?></p>
                <p class="text-sm mb-3" style="color:#7A8494;">@<?= h($user['username']) ?></p>
                <?php if (!empty($profile['bio'])): ?>
                    <p class="text-sm text-center max-w-[200px]" style="color:#8A96A6;"><?= h($profile['bio']) ?></p>
                <?php endif; ?>
                <div class="mt-3 px-3 py-1 rounded-full text-xs font-medium" style="background:rgba(0,229,255,0.1);color:#00E5FF;">
                    Theme: <?= h($profile['theme'] ?? 'dark') ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$extraScripts = '';
require __DIR__ . '/../layouts/dashboard.php';
