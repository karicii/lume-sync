<?php ob_start();
$themeLabels = ['dark'=>'Dark','light'=>'Light','purple'=>'Purple','cyan'=>'Cyan','rose'=>'Rose'];
$themeAccents = ['dark'=>'#00E5FF','light'=>'#00E5FF','purple'=>'#B026FF','cyan'=>'#00E5FF','rose'=>'#fb7185'];
$currentTheme = $profile['theme'] ?? 'dark';
?>
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white mb-1">Edit Profile</h1>
        <p class="text-sm" style="color:#7A8494;">Changes appear on your public page immediately.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Form -->
        <div>
            <form method="POST" action="/dashboard/profile" enctype="multipart/form-data" class="glass rounded-2xl p-6 space-y-6">
                <?= $csrfField ?>

                <!-- Avatar -->
                <div>
                    <label class="block text-sm font-medium mb-3" style="color:#9BA4B0;">Profile Photo</label>
                    <div class="flex items-center gap-4">
                        <div id="avatar-preview" class="w-16 h-16 rounded-full overflow-hidden shrink-0" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">
                            <?php if (!empty($profile['avatar_url'])): ?>
                                <img src="<?= h($profile['avatar_url']) ?>" alt="Avatar" class="w-full h-full object-cover" id="avatar-img">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-white font-bold text-xl" id="avatar-placeholder"><?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?></div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label for="avatar" class="btn-ghost text-sm cursor-pointer px-4 py-2 inline-block">
                                Change photo
                            </label>
                            <input type="file" id="avatar" name="avatar" class="sr-only" accept="image/jpeg,image/png,image/gif,image/webp">
                            <p class="text-xs mt-1" style="color:#5E6B7A;">JPG, PNG, GIF or WebP. Max 2MB.</p>
                        </div>
                    </div>
                </div>

                <!-- Display name -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Display Name</label>
                    <input type="text" name="display_name" class="form-input" placeholder="Your full name..."
                           value="<?= h($profile['display_name'] ?? '') ?>" maxlength="100" id="input-name">
                </div>

                <!-- Bio -->
                <div>
                    <label class="block text-sm font-medium mb-2" style="color:#9BA4B0;">Bio</label>
                    <textarea name="bio" class="form-input resize-none" rows="3" placeholder="A short bio about yourself..." maxlength="500" id="input-bio"><?= h($profile['bio'] ?? '') ?></textarea>
                    <p class="text-xs mt-1 text-right" style="color:#5E6B7A;" id="bio-count"><?= strlen($profile['bio'] ?? '') ?>/500</p>
                </div>

                <!-- Theme -->
                <div>
                    <label class="block text-sm font-medium mb-3" style="color:#9BA4B0;">Page Theme</label>
                    <div class="grid grid-cols-5 gap-2" id="theme-picker">
                        <?php foreach ($themes as $t): ?>
                            <?php $accent = $themeAccents[$t] ?? '#00E5FF'; ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="theme" value="<?= h($t) ?>" <?= $currentTheme === $t ? 'checked' : '' ?> class="sr-only theme-radio">
                                <div class="theme-swatch rounded-xl p-3 text-center transition-all border-2 <?= $currentTheme === $t ? '' : 'border-transparent' ?>" style="background:rgba(22,27,39,0.6);<?= $currentTheme === $t ? 'border-color:#00E5FF;' : '' ?>" data-theme="<?= h($t) ?>">
                                    <div class="w-6 h-6 rounded-full mx-auto mb-1.5" style="background:<?= $accent ?>;"></div>
                                    <p class="text-xs font-medium" style="color:#8A96A6;"><?= h($themeLabels[$t] ?? $t) ?></p>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full text-white py-3 rounded-xl font-semibold text-base justify-center">
                    Save changes
                </button>
            </form>
        </div>

        <!-- Live preview -->
        <div>
            <p class="text-sm font-medium mb-3" style="color:#7A8494;">Live preview</p>
            <div class="glass rounded-2xl p-2 sticky top-8">
                <div class="rounded-xl overflow-hidden" style="background:#0A0E17;">
                    <div id="preview-card" class="flex flex-col items-center py-10 px-6">
                        <div class="w-20 h-20 rounded-full overflow-hidden mb-4" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);" id="preview-avatar">
                            <?php if (!empty($profile['avatar_url'])): ?>
                                <img src="<?= h($profile['avatar_url']) ?>" alt="" class="w-full h-full object-cover" id="preview-avatar-img">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-white font-bold text-2xl" id="preview-avatar-initial"><?= strtoupper(substr($user['username'] ?? 'U', 0, 1)) ?></div>
                            <?php endif; ?>
                        </div>
                        <p class="font-bold text-white text-xl mb-1" id="preview-name"><?= h($profile['display_name'] ?: $user['username']) ?></p>
                        <p class="text-sm mb-3 font-medium" id="preview-handle" style="color:#7A8494;">@<?= h($user['username']) ?></p>
                        <p class="text-sm text-center max-w-[240px] mb-6" id="preview-bio" style="color:#8A96A6;"><?= h($profile['bio'] ?? '') ?></p>
                        <!-- Sample link buttons -->
                        <div class="w-full max-w-[300px] space-y-2.5" id="preview-links">
                            <div class="w-full py-3 px-4 rounded-xl text-sm text-center font-medium text-white" style="background:rgba(22,27,39,0.6);border:1px solid #2A3447;">🔗 Example Link 1</div>
                            <div class="w-full py-3 px-4 rounded-xl text-sm text-center font-medium text-white" style="background:rgba(22,27,39,0.6);border:1px solid #2A3447;">📸 Example Link 2</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$extraScripts = '<script>
document.addEventListener("DOMContentLoaded", () => {
    // Live preview: name
    const nameInput = document.getElementById("input-name");
    const previewName = document.getElementById("preview-name");
    if (nameInput && previewName) {
        nameInput.addEventListener("input", () => {
            previewName.textContent = nameInput.value.trim() || "@' . h($user['username']) . '";
        });
    }

    // Live preview: bio → sync with dashboard.js counter
    const bioInput   = document.getElementById("input-bio");
    const previewBio = document.getElementById("preview-bio");
    if (bioInput && previewBio) {
        bioInput.addEventListener("input", () => {
            previewBio.textContent = bioInput.value;
        });
    }
});
</script>';
require __DIR__ . '/../layouts/dashboard.php';
