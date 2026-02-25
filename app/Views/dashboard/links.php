<?php ob_start(); ?>
<div class="p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Links</h1>
            <p class="text-sm" style="color:#7A8494;">Drag to reorder. Click the toggle to show/hide a link.</p>
        </div>
    </div>

    <!-- Add link form -->
    <div class="glass rounded-2xl p-6 mb-6">
        <h2 class="font-semibold text-white mb-4">Add new link</h2>
        <form method="POST" action="/dashboard/links/add" id="add-link-form">
            <?= $csrfField ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" name="title" class="form-input" placeholder="Title (e.g. My Instagram)" required maxlength="100">
                <input type="url"  name="url"   class="form-input" placeholder="https://..." required>
                <div class="flex gap-2">
                    <select name="icon" class="form-input">
                        <option value="link">🔗 Link</option>
                        <option value="instagram">📸 Instagram</option>
                        <option value="twitter">🐦 Twitter / X</option>
                        <option value="youtube">🎬 YouTube</option>
                        <option value="tiktok">🎵 TikTok</option>
                        <option value="spotify">🎶 Spotify</option>
                        <option value="github">💻 GitHub</option>
                        <option value="website">🌐 Website</option>
                        <option value="email">✉️ Email</option>
                        <option value="shop">🛍️ Shop</option>
                    </select>
                    <button type="submit" class="btn-primary text-white px-5 py-2 rounded-xl font-semibold text-sm shrink-0 whitespace-nowrap">
                        + Add
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Links list -->
    <?php if (empty($links)): ?>
        <div class="glass rounded-2xl p-12 text-center">
            <div class="text-5xl mb-4">🔗</div>
            <p class="text-white font-semibold mb-2">No links yet</p>
            <p class="text-sm" style="color:#7A8494;">Add your first link above to get started.</p>
        </div>
    <?php else: ?>
        <div class="glass rounded-2xl p-4">
            <div id="link-list" class="space-y-2">
                <?php foreach ($links as $link): ?>
                    <div class="link-card flex items-center gap-3 p-4 rounded-xl group" data-id="<?= h($link['id']) ?>">
                        <!-- Drag handle -->
                        <div class="drag-handle text-lg shrink-0 select-none" style="color:#4E5A6A;" title="Drag to reorder">⠇</div>

                        <!-- Icon -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0" style="background:rgba(0,229,255,0.1);">
                            <?php $icons = ['instagram'=>'📸','twitter'=>'🐦','youtube'=>'🎬','tiktok'=>'🎵','spotify'=>'🎶','github'=>'💻','website'=>'🌐','email'=>'✉️','shop'=>'🛍️','link'=>'🔗']; ?>
                            <?= $icons[$link['icon']] ?? '🔗' ?>
                        </div>

                        <!-- Info -->
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-white text-sm truncate"><?= h($link['title']) ?></p>
                            <p class="text-xs truncate" style="color:#6A7585;"><?= h($link['url']) ?></p>
                        </div>

                        <!-- Stats -->
                        <span class="text-xs font-medium shrink-0 hidden sm:block" style="color:#6A7585;"><?= number_format($link['click_count']) ?> clicks</span>

                        <!-- Toggle active -->
                        <button
                            type="button"
                            class="toggle-btn shrink-0 w-11 h-6 rounded-full transition-all relative"
                            style="background:<?= $link['is_active'] ? 'rgba(0,229,255,0.7)' : 'rgba(42,52,71,0.6)' ?>;"
                            data-id="<?= h($link['id']) ?>"
                            data-csrf="<?= h($csrfToken) ?>"
                            title="<?= $link['is_active'] ? 'Active — click to hide' : 'Inactive — click to show' ?>"
                        >
                            <span class="absolute top-0.5 transition-all w-5 h-5 rounded-full bg-white shadow" style="left:<?= $link['is_active'] ? '1.375rem' : '0.125rem' ?>;"></span>
                        </button>

                        <!-- Delete -->
                        <form method="POST" action="/dashboard/links/delete" class="shrink-0 delete-form">
                            <?= $csrfField ?>
                            <input type="hidden" name="link_id" value="<?= h($link['id']) ?>">
                            <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 hover:bg-red-500/10" style="color:rgba(239,68,68,0.7);" title="Delete link">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$extraScripts = '';
require __DIR__ . '/../layouts/dashboard.php';
