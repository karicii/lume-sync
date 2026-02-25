<?php
// Landing page — uses layouts/app.php via output buffering
ob_start();
?>
<!-- ── NAVBAR ─────────────────────────────────────────────────────────────── -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg btn-primary flex items-center justify-center text-white font-bold text-sm">S</div>
            <span class="font-bold text-white text-xl tracking-tight">Sync</span>
            <span class="text-xs font-medium" style="color:#00E5FF;">by Lume</span>
        </a>
        <div class="hidden md:flex items-center gap-8 text-sm" style="color:#7A8494;">
            <a href="#features" class="hover:text-white transition-colors">Features</a>
            <a href="#how-it-works" class="hover:text-white transition-colors">How It Works</a>
            <a href="#pricing" class="hover:text-white transition-colors">Pricing</a>
            <a href="#faq" class="hover:text-white transition-colors">FAQ</a>
        </div>
        <div class="flex items-center gap-3">
            <?php if ($isLoggedIn): ?>
                <a href="/dashboard" class="btn-primary text-white px-5 py-2 rounded-xl text-sm font-semibold">Dashboard</a>
            <?php else: ?>
                <a href="/login" class="text-sm text-white/60 hover:text-white transition-colors px-4 py-2 hidden sm:inline-block">Login</a>
                <a href="/register" class="btn-primary text-white px-5 py-2 rounded-xl text-sm font-semibold">Get Started Free</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ── 1. HERO ────────────────────────────────────────────────────────────── -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
    <!-- Background effects -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[900px] h-[700px] rounded-full" style="background:radial-gradient(ellipse,rgba(0,229,255,0.08) 0%,transparent 70%);"></div>
        <div class="absolute top-1/4 right-1/4 w-[500px] h-[500px] rounded-full" style="background:radial-gradient(ellipse,rgba(138,43,226,0.06) 0%,transparent 70%);"></div>
        <div class="absolute bottom-1/4 left-1/4 w-[400px] h-[400px] rounded-full" style="background:radial-gradient(ellipse,rgba(0,229,255,0.04) 0%,transparent 70%);"></div>
        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image:linear-gradient(rgba(255,255,255,0.1) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.1) 1px,transparent 1px);background-size:60px 60px;"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-6 text-center">
        <!-- Badge -->
        <div id="hero-badge" class="inline-flex items-center gap-2 mb-8 px-4 py-1.5 rounded-full glass text-sm font-medium" style="color:#00E5FF;">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            The #1 open-source Linktree alternative
        </div>

        <!-- Heading -->
        <h1 id="hero-title" class="text-5xl md:text-7xl lg:text-8xl font-extrabold text-white leading-[1.05] mb-7 tracking-tight">
            All your links.<br>
            <span class="gradient-text">One powerful page.</span>
        </h1>

        <!-- Subtitle -->
        <p id="hero-sub" class="text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed" style="color:#9BA4B0;">
            Stop losing followers between platforms. Sync gives you a stunning, blazing-fast link page at <strong style="color:#00E5FF;">sync.lume.co/@you</strong> — completely free.
        </p>

        <!-- CTA -->
        <div id="hero-cta" class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-6">
            <a href="/register" class="btn-primary text-white px-8 py-4 rounded-2xl text-base font-bold w-full sm:w-auto" style="box-shadow:0 8px 30px rgba(0,229,255,0.2);">
                Create your page — it's free
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="#how-it-works" class="btn-ghost text-white px-8 py-4 rounded-2xl text-base font-semibold w-full sm:w-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                See how it works
            </a>
        </div>

        <!-- Trust text -->
        <p id="hero-trust" class="text-xs mb-14" style="color:#5E6B7A;">No credit card required · Setup in 60 seconds · Free forever</p>

        <!-- Mock phone preview (enhanced) -->
        <div id="hero-phone" class="flex justify-center">
            <div class="relative">
                <!-- Glow behind phone -->
                <div class="absolute -inset-6 rounded-[3rem] opacity-50" style="background:radial-gradient(ellipse,rgba(0,229,255,0.15),transparent 70%);filter:blur(30px);"></div>
                <div class="relative w-72 glass rounded-[2rem] p-6 glow border" style="border-color:#2A3447;">
                    <div class="flex flex-col items-center">
                        <div class="w-18 h-18 w-[72px] h-[72px] rounded-full mb-3 flex items-center justify-center font-bold text-2xl text-white" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">A</div>
                        <p class="text-white font-bold text-base">Alex Johnson</p>
                        <p class="text-xs mb-1" style="color:#7A8494;">@alexjohnson</p>
                        <p class="text-[11px] text-center mb-5 px-4" style="color:#6A7585;">Creator, designer & coffee addict ☕</p>
                        <div class="w-full space-y-2.5">
                            <?php
                            $mockLinks = [
                                ['🎵', 'My Music', '#00E5FF'],
                                ['📸', 'Instagram', '#e1306c'],
                                ['🎙️', 'Podcast', '#06b6d4'],
                                ['☕', 'Buy me a coffee', '#ffdd00'],
                            ];
                            foreach ($mockLinks as $ml): ?>
                                <div class="w-full py-3 px-4 rounded-xl text-sm text-center font-semibold text-white/90 transition-all" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                                    <?= $ml[0] ?> <?= $ml[1] ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <?php foreach (['📸','🐦','🎬','🎵'] as $social): ?>
                                <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm" style="background:rgba(255,255,255,0.06);"><?= $social ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── 2. SOCIAL PROOF (Metrics Strip) ────────────────────────────────────── -->
<section id="social-proof" class="py-16 border-y" style="border-color:#2A3447;">
    <div class="max-w-6xl mx-auto px-6">
        <p class="text-center text-sm font-medium mb-10 uppercase tracking-widest" style="color:#5E6B7A;">Trusted by creators worldwide</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <?php
            $stats = [
                ['value' => '10K+', 'label' => 'Pages Created'],
                ['value' => '2M+',  'label' => 'Link Clicks'],
                ['value' => '99.9%','label' => 'Uptime'],
                ['value' => '4.9★', 'label' => 'User Rating'],
            ];
            foreach ($stats as $s): ?>
                <div class="stat-item">
                    <p class="text-3xl md:text-4xl font-extrabold gradient-text mb-1"><?= $s['value'] ?></p>
                    <p class="text-sm" style="color:#7A8494;"><?= $s['label'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Logo strip -->
        <div class="mt-14 flex flex-wrap items-center justify-center gap-8 md:gap-14 opacity-30">
            <?php foreach (['YouTube', 'Instagram', 'TikTok', 'Spotify', 'Twitch'] as $brand): ?>
                <span class="text-sm md:text-base font-bold text-white tracking-wide uppercase"><?= $brand ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── 3. PROBLEM ─────────────────────────────────────────────────────────── -->
<section id="problem" class="py-24 max-w-5xl mx-auto px-6">
    <div class="text-center mb-12">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(239,68,68,0.12);color:#f87171;border:1px solid rgba(239,68,68,0.2);">The Problem</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Your audience is <span style="color:#f87171;">scattered</span></h2>
        <p class="text-lg max-w-2xl mx-auto" style="color:#8A96A6;">You're everywhere — Instagram, YouTube, TikTok, your website, your shop. But your followers? They can't find you.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $problems = [
            ['icon' => '🔗', 'title' => 'Too many links', 'desc' => 'You have 10+ platforms but only one link in your bio. Followers get lost trying to find what they need.'],
            ['icon' => '📉', 'title' => 'Lost conversions', 'desc' => 'Every extra click is a drop-off. Without a hub, you\'re losing 60% of potential subscribers and customers.'],
            ['icon' => '😤', 'title' => 'Ugly alternatives', 'desc' => 'Free link tools look generic and unprofessional. They hurt your brand more than they help.'],
        ];
        foreach ($problems as $p): ?>
            <div class="problem-card glass rounded-2xl p-7 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 opacity-60" style="background:linear-gradient(90deg,#f87171,transparent);"></div>
                <div class="text-3xl mb-4"><?= $p['icon'] ?></div>
                <h3 class="text-white font-bold text-lg mb-3"><?= h($p['title']) ?></h3>
                <p class="text-sm leading-relaxed" style="color:#8A96A6;"><?= h($p['desc']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ── 4. FIX / SOLUTION ──────────────────────────────────────────────────── -->
<section id="solution" class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(ellipse at center,rgba(0,229,255,0.04) 0%,transparent 60%);"></div>
    <div class="relative max-w-5xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(16,185,129,0.12);color:#34d399;border:1px solid rgba(16,185,129,0.2);">The Solution</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Meet <span class="gradient-text">Sync</span></h2>
            <p class="text-lg max-w-2xl mx-auto" style="color:#8A96A6;">One beautiful, fast, customizable page that brings all your links together. No code. No cost. No compromises.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <!-- Before/After -->
            <div class="space-y-6">
                <div class="glass rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full" style="background:#f87171;"></div>
                    <p class="text-sm font-semibold mb-3" style="color:#f87171;">❌ Before Sync</p>
                    <ul class="space-y-2.5 text-sm" style="color:#8A96A6;">
                        <li class="flex items-start gap-2"><span style="color:#f87171;">✗</span> Followers can't find your other content</li>
                        <li class="flex items-start gap-2"><span style="color:#f87171;">✗</span> Generic pages that don't match your brand</li>
                        <li class="flex items-start gap-2"><span style="color:#f87171;">✗</span> No idea which links actually get clicked</li>
                    </ul>
                </div>
                <div class="glass rounded-2xl p-6 relative overflow-hidden glow">
                    <div class="absolute top-0 left-0 w-1 h-full" style="background:#34d399;"></div>
                    <p class="text-sm font-semibold mb-3" style="color:#34d399;">✅ After Sync</p>
                    <ul class="space-y-2.5 text-sm" style="color:#8A96A6;">
                        <li class="flex items-start gap-2"><span style="color:#34d399;">✓</span> Beautiful page that matches your aesthetic</li>
                        <li class="flex items-start gap-2"><span style="color:#34d399;">✓</span> Drag & drop editor — live in 60 seconds</li>
                        <li class="flex items-start gap-2"><span style="color:#34d399;">✓</span> Built-in analytics show what's working</li>
                    </ul>
                </div>
            </div>
            <!-- Visual: mini page preview -->
            <div class="flex justify-center">
                <div class="glass rounded-3xl p-8 w-64 glow">
                    <div class="flex flex-col items-center">
                        <div class="w-14 h-14 rounded-full mb-3 flex items-center justify-center font-bold text-lg text-white" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">S</div>
                        <div class="w-20 h-2 rounded-full mb-1" style="background:rgba(255,255,255,0.15);"></div>
                        <div class="w-14 h-1.5 rounded-full mb-5" style="background:rgba(255,255,255,0.08);"></div>
                        <div class="w-full space-y-2">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <div class="w-full h-10 rounded-xl" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.08);"></div>
                            <?php endfor; ?>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <?php for ($i = 0; $i < 4; $i++): ?>
                                <div class="w-7 h-7 rounded-full" style="background:rgba(255,255,255,0.06);"></div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── 5. HOW IT WORKS ────────────────────────────────────────────────────── -->
<section id="how-it-works" class="py-24 border-y" style="border-color:#2A3447;">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;border:1px solid rgba(0,229,255,0.2);">3 Simple Steps</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Live in under a minute</h2>
            <p class="text-lg" style="color:#8A96A6;">No technical skills needed. Seriously.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $steps = [
                ['num' => '01', 'title' => 'Create your account', 'desc' => 'Sign up with just a username, email, and password. Pick your unique @handle — it\'s yours forever.', 'icon' => '👤'],
                ['num' => '02', 'title' => 'Add your links', 'desc' => 'Drop in your links, reorder with drag & drop, choose icons, and customize your theme. Done in seconds.', 'icon' => '🔗'],
                ['num' => '03', 'title' => 'Share everywhere', 'desc' => 'Put your Sync URL in every bio. One link that sends followers to all your content, everywhere.', 'icon' => '🚀'],
            ];
            foreach ($steps as $step): ?>
                <div class="hiw-card text-center group">
                    <div class="relative inline-flex items-center justify-center w-20 h-20 rounded-2xl glass mb-6 group-hover:glow transition-all duration-300">
                        <span class="text-4xl"><?= $step['icon'] ?></span>
                        <span class="absolute -top-2 -right-2 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);"><?= $step['num'] ?></span>
                    </div>
                    <h3 class="text-white font-bold text-lg mb-3"><?= h($step['title']) ?></h3>
                    <p class="text-sm leading-relaxed" style="color:#8A96A6;"><?= h($step['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── 6. DETAILED FEATURES ───────────────────────────────────────────────── -->
<section id="features" class="py-24 max-w-6xl mx-auto px-6">
    <div class="text-center mb-12">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;border:1px solid rgba(0,229,255,0.2);">Features</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Everything you need, nothing you don't</h2>
        <p class="text-lg max-w-2xl mx-auto" style="color:#8A96A6;">Powerful features with zero complexity. Built for creators who value their time.</p>
    </div>

    <!-- Feature highlight: full-width -->
    <div class="glass rounded-3xl p-8 md:p-12 mb-8 relative overflow-hidden glow">
        <div class="absolute top-0 right-0 w-80 h-80 rounded-full opacity-20" style="background:radial-gradient(ellipse,rgba(0,229,255,0.2),transparent 70%);transform:translate(30%,-30%);"></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;">⚡ Core Feature</div>
                <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-4">Drag & Drop Dashboard</h3>
                <p class="text-base leading-relaxed mb-6" style="color:#8A96A6;">Manage everything from one beautiful dashboard. Add links, reorder them with drag & drop, toggle visibility, and see real-time analytics — all without touching a line of code.</p>
                <ul class="space-y-2">
                    <?php foreach (['Real-time link reordering','One-click enable/disable','Instant save — no publish button'] as $point): ?>
                        <li class="flex items-center gap-2 text-sm" style="color:#9BA4B0;"><span class="text-emerald-400">✓</span> <?= $point ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-xs glass rounded-2xl p-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">📊</div>
                        <span class="text-white font-semibold text-sm">Dashboard</span>
                    </div>
                    <div class="space-y-2">
                        <?php foreach (['My Website','Instagram','YouTube Channel','Latest Podcast'] as $i => $label): ?>
                            <div class="flex items-center gap-3 p-2.5 rounded-lg" style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);">
                                <span style="color:rgba(255,255,255,0.2);">⠿</span>
                                <span class="text-sm text-white/70 flex-1"><?= $label ?></span>
                                <span class="w-8 h-4 rounded-full" style="background:<?= $i < 3 ? '#34d399' : 'rgba(255,255,255,0.1)' ?>;"></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $features = [
            ['icon'=>'🎨','title'=>'5 Beautiful Themes','desc'=>'Dark, light, purple, cyan, rose — choose a theme that matches your brand aesthetic perfectly.'],
            ['icon'=>'📊','title'=>'Click Analytics','desc'=>'Track which links get the most love. See total clicks at a glance and optimize your content strategy.'],
            ['icon'=>'🔒','title'=>'Security Built-In','desc'=>'CSRF protection, XSS prevention, bcrypt passwords, and secure sessions. Your data is always safe.'],
            ['icon'=>'📱','title'=>'Mobile Perfect','desc'=>'Responsive from the ground up. Your page looks stunning on phones, tablets, and desktops alike.'],
            ['icon'=>'🖼️','title'=>'Custom Avatars','desc'=>'Upload a profile photo, add a bio, and set a display name. Make your page truly yours.'],
            ['icon'=>'⚡','title'=>'Lightning Fast','desc'=>'No bloated JavaScript frameworks. Pure performance. Your public page loads in under 500ms.'],
            ['icon'=>'🔗','title'=>'Smart Link Icons','desc'=>'Auto-detected icons for Instagram, YouTube, TikTok, Spotify, and 10+ platforms. Looks pro instantly.'],
            ['icon'=>'🌐','title'=>'SEO & Open Graph','desc'=>'Auto-generated OG tags so your page looks great when shared on social media and search results.'],
            ['icon'=>'♾️','title'=>'Unlimited Links','desc'=>'No artificial limits. Add as many links as you need — free, forever. We don\'t gate-keep features.'],
        ];
        foreach ($features as $f): ?>
            <div class="feature-card glass rounded-2xl p-6 hover:glow transition-all duration-300">
                <div class="text-3xl mb-4"><?= $f['icon'] ?></div>
                <h3 class="text-white font-bold text-lg mb-2"><?= h($f['title']) ?></h3>
                <p class="text-sm leading-relaxed" style="color:#8A96A6;"><?= h($f['desc']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ── 7. TESTIMONIALS ────────────────────────────────────────────────────── -->
<section id="testimonials" class="py-24 border-y" style="border-color:#2A3447;">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;border:1px solid rgba(0,229,255,0.2);">Testimonials</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Loved by creators</h2>
            <p class="text-lg" style="color:#8A96A6;">Don’t take our word for it — hear from real users.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $testimonials = [
                ['name' => 'Sarah K.',   'role' => 'Content Creator',      'avatar' => 'S', 'color' => '#00E5FF', 'text' => 'Switched from Linktree to Sync and my click-through rate jumped 40%. The themes are gorgeous and it loads way faster.'],
                ['name' => 'Marcus T.',  'role' => 'Musician & Producer',   'avatar' => 'M', 'color' => '#8A2BE2', 'text' => 'Finally a link-in-bio tool that doesn\'t look like everyone else\'s. My fans love the dark theme and the drag & drop makes updates painless.'],
                ['name' => 'Priya D.',   'role' => 'Freelance Designer',    'avatar' => 'P', 'color' => '#f472b6', 'text' => 'The setup was literally 45 seconds. I timed it. Clean UI, fast page, great analytics. And it\'s FREE? No brainer.'],
                ['name' => 'Jake W.',    'role' => 'Fitness Coach',         'avatar' => 'J', 'color' => '#34d399', 'text' => 'My clients can now find my booking page, YouTube, and meal plans all in one place. Inquiries went up 3x the first week.'],
                ['name' => 'Luna M.',    'role' => 'Photographer',          'avatar' => 'L', 'color' => '#f59e0b', 'text' => 'The OG tags are chef\'s kiss. When people share my Sync page, it looks professional with my photo and bio. Game changer.'],
                ['name' => 'Omar B.',    'role' => 'Podcast Host',          'avatar' => 'O', 'color' => '#ef4444', 'text' => 'I needed something simple and fast for my podcast links. Sync nailed it. Setup was so quick I did it between episodes.'],
            ];
            foreach ($testimonials as $t): ?>
                <div class="testimonial-card glass rounded-2xl p-6 hover:glow transition-all duration-300">
                    <!-- Stars -->
                    <div class="flex gap-0.5 mb-4">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <svg class="w-4 h-4" style="color:#f59e0b;" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <?php endfor; ?>
                    </div>
                    <p class="text-sm leading-relaxed mb-5" style="color:#9BA4B0;">"<?= h($t['text']) ?>"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white" style="background:<?= $t['color'] ?>;"><?= $t['avatar'] ?></div>
                        <div>
                            <p class="text-white font-semibold text-sm"><?= h($t['name']) ?></p>
                            <p class="text-xs" style="color:#6A7585;"><?= h($t['role']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── 8. PRICING ─────────────────────────────────────────────────────────── -->
<section id="pricing" class="py-24">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;border:1px solid rgba(0,229,255,0.2);">Pricing</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Simple, transparent pricing</h2>
            <p class="text-lg" style="color:#8A96A6;">Start free. Upgrade when you're ready.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            <!-- Free Plan -->
            <div class="glass rounded-3xl p-8 relative">
                <h3 class="text-white font-bold text-xl mb-2">Free</h3>
                <div class="flex items-baseline gap-1 mb-1">
                    <span class="text-4xl font-extrabold text-white">$0</span>
                    <span class="text-sm" style="color:#7A8494;">/forever</span>
                </div>
                <p class="text-sm mb-8" style="color:#7A8494;">Everything you need to get started.</p>
                <ul class="space-y-3 mb-8">
                    <?php
                    $freeFeatures = ['Unlimited links','Custom @handle','5 themes','Click analytics','Drag & drop editor','Custom avatar & bio','OG meta tags','HTTPS & security'];
                    foreach ($freeFeatures as $f): ?>
                        <li class="flex items-center gap-2 text-sm" style="color:#9BA4B0;">
                            <svg class="w-4 h-4 flex-shrink-0" style="color:#34d399;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            <?= $f ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="/register" class="btn-ghost text-white w-full py-3 rounded-xl font-semibold text-center block">Get Started Free</a>
            </div>

            <!-- Pro Plan -->
            <div class="glass rounded-3xl p-8 relative glow" style="border-color:rgba(0,229,255,0.25);">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full text-xs font-bold text-white" style="background:linear-gradient(90deg,#00E5FF,#8A2BE2);">Most Popular</div>
                <h3 class="text-white font-bold text-xl mb-2">Pro</h3>
                <div class="flex items-baseline gap-1 mb-1">
                    <span class="text-4xl font-extrabold gradient-text">$5</span>
                    <span class="text-sm" style="color:#7A8494;">/month</span>
                </div>
                <p class="text-sm mb-8" style="color:#7A8494;">For creators who want more control.</p>
                <ul class="space-y-3 mb-8">
                    <?php
                    $proFeatures = ['Everything in Free','Custom domain','Advanced analytics','Priority support','Remove Sync branding','Custom CSS','Scheduled links','Email collection'];
                    foreach ($proFeatures as $f): ?>
                        <li class="flex items-center gap-2 text-sm" style="color:#9BA4B0;">
                            <svg class="w-4 h-4 flex-shrink-0" style="color:#00E5FF;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            <?= $f ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="/register" class="btn-primary text-white w-full py-3 rounded-xl font-semibold text-center block">Start 14-Day Free Trial</a>
            </div>
        </div>
    </div>
</section>

<!-- ── 9. FAQ ──────────────────────────────────────────────────────────────── -->
<section id="faq" class="py-24 border-y" style="border-color:#2A3447;">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-4" style="background:rgba(0,229,255,0.1);color:#00E5FF;border:1px solid rgba(0,229,255,0.2);">FAQ</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Got questions?</h2>
            <p class="text-lg" style="color:#8A96A6;">Everything you need to know about Sync.</p>
        </div>

        <div class="space-y-3">
            <?php
            $faqs = [
                ['q' => 'Is Sync really free?', 'a' => 'Yes! The free plan includes unlimited links, all 5 themes, click analytics, drag & drop, and everything you need. No credit card required, no trial period, free forever.'],
                ['q' => 'How is Sync different from Linktree?', 'a' => 'Sync is faster, more beautiful, and built with privacy in mind. We don\'t inject ads into free pages, we offer better themes out of the box, and our pages load in under 500ms. Plus, it\'s open-source.'],
                ['q' => 'Can I use my own custom domain?', 'a' => 'Custom domains are available on the Pro plan. You\'ll be able to use your own domain (e.g., links.yourbrand.com) instead of sync.lume.co/@you.'],
                ['q' => 'How do I change my username?', 'a' => 'You can change your @handle anytime from your dashboard profile settings. Your old URL will stop working and the new one will be active immediately.'],
                ['q' => 'Is there a limit on links?', 'a' => 'No! Both free and Pro plans have unlimited links. We believe in giving creators the tools they need without artificial restrictions.'],
                ['q' => 'How does click tracking work?', 'a' => 'Every outbound click is tracked securely via our redirect system. You can see total clicks per link and overall page views right from your dashboard.'],
                ['q' => 'Can I remove the "Made with Sync" branding?', 'a' => 'The free plan includes a subtle "Made with Sync" badge on your public page. Pro users can remove it completely for a fully white-label experience.'],
                ['q' => 'Is my data safe?', 'a' => 'Absolutely. We use bcrypt password hashing, CSRF protection, XSS prevention, and secure sessions. We never sell your data or show ads on your pages.'],
            ];
            foreach ($faqs as $i => $faq): ?>
                <div class="faq-item glass rounded-2xl overflow-hidden">
                    <button class="faq-toggle w-full flex items-center justify-between p-5 text-left" onclick="toggleFaq(this)">
                        <span class="text-white font-semibold text-sm pr-4"><?= h($faq['q']) ?></span>
                        <svg class="faq-chevron w-5 h-5 flex-shrink-0 transition-transform duration-300" style="color:#5E6B7A;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-5 pb-5">
                        <p class="text-sm leading-relaxed" style="color:#8A96A6;"><?= h($faq['a']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── 10. FINAL CTA ──────────────────────────────────────────────────────── -->
<section id="final-cta" class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(ellipse at center,rgba(0,229,255,0.06) 0%,transparent 60%);"></div>
    <div class="absolute inset-0 pointer-events-none opacity-[0.02]" style="background-image:linear-gradient(rgba(255,255,255,0.1) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.1) 1px,transparent 1px);background-size:60px 60px;"></div>
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <div class="glass rounded-[2rem] p-12 md:p-16 glow" style="border-color:rgba(0,229,255,0.15);">
            <div class="inline-flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full text-xs font-semibold" style="background:rgba(16,185,129,0.12);color:#34d399;border:1px solid rgba(16,185,129,0.2);">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Join 10,000+ creators
            </div>
            <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-5 leading-tight">
                Ready to own your<br><span class="gradient-text">online presence?</span>
            </h2>
            <p class="text-lg mb-10 max-w-xl mx-auto" style="color:#8A96A6;">Stop letting platforms control your reach. Create your Sync page today and start connecting with your audience — your way.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="/register" class="btn-primary text-white px-10 py-4 rounded-2xl text-base font-bold w-full sm:w-auto" style="box-shadow:0 8px 30px rgba(0,229,255,0.2);">
                    Create your free page
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <p class="text-xs mt-5" style="color:#4E5A6A;">Free forever · No credit card · Setup in 60s</p>
        </div>
    </div>
</section>

<!-- ── FOOTER ─────────────────────────────────────────────────────────────── -->
<footer class="pt-14 pb-8 border-t" style="border-color:#2A3447;">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Footer grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-10 mb-12">
            <!-- Brand -->
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-8 h-8 rounded-lg btn-primary flex items-center justify-center text-white font-bold text-sm">S</div>
                    <span class="font-bold text-white text-lg">Sync</span>
                </div>
                <p class="text-sm leading-relaxed mb-5" style="color:#7A8494;">Your link-in-bio, reimagined. Beautiful, fast, and free.</p>
                <div class="flex items-center gap-3">
                    <?php
                    $socialLinks = [
                        ['label' => '𝕏', 'url' => '#'],
                        ['label' => 'in', 'url' => '#'],
                        ['label' => 'gh', 'url' => '#'],
                    ];
                    foreach ($socialLinks as $sl): ?>
                        <a href="<?= $sl['url'] ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-colors" style="background:rgba(0,229,255,0.08);color:#7A8494;" target="_blank" rel="noopener"><?= $sl['label'] ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Product -->
            <div>
                <p class="text-sm font-semibold text-white mb-4">Product</p>
                <ul class="space-y-2.5">
                    <?php foreach ([['Features','#features'],['Pricing','#pricing'],['Themes','#features'],['Analytics','#features']] as $link): ?>
                        <li><a href="<?= $link[1] ?>" class="text-sm transition-colors hover:text-white" style="color:#7A8494;"><?= $link[0] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <p class="text-sm font-semibold text-white mb-4">Resources</p>
                <ul class="space-y-2.5">
                    <?php foreach ([['FAQ','#faq'],['Blog','#'],['Changelog','#'],['Status','#']] as $link): ?>
                        <li><a href="<?= $link[1] ?>" class="text-sm transition-colors hover:text-white" style="color:#7A8494;"><?= $link[0] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <p class="text-sm font-semibold text-white mb-4">Legal</p>
                <ul class="space-y-2.5">
                    <?php foreach ([['Privacy Policy','#'],['Terms of Service','#'],['Cookie Policy','#'],['GDPR','#']] as $link): ?>
                        <li><a href="<?= $link[1] ?>" class="text-sm transition-colors hover:text-white" style="color:#7A8494;"><?= $link[0] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4" style="border-top:1px solid #2A3447;">
            <p class="text-sm" style="color:#4E5A6A;">© 2026 <strong style="color:#7A8494;">Lume</strong>. All rights reserved.</p>
            <p class="text-sm" style="color:#4E5A6A;">Crafted with precision by <a href="https://lumeworks.co" class="hover:text-white transition-colors" style="color:rgba(0,229,255,0.6);">Lumeworks</a></p>
        </div>
    </div>
</footer>

<?php
$content = ob_get_clean();
$extraScripts = <<<'JS'
<script>
/* ── FAQ Accordion ─────────────────────────────────────────────────────── */
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const content = item.querySelector('.faq-content');
    const chevron = item.querySelector('.faq-chevron');
    const isOpen = !content.classList.contains('hidden');

    // Close all
    document.querySelectorAll('.faq-item').forEach(el => {
        el.querySelector('.faq-content').classList.add('hidden');
        el.querySelector('.faq-chevron').style.transform = 'rotate(0deg)';
    });

    // Toggle current
    if (!isOpen) {
        content.classList.remove('hidden');
        chevron.style.transform = 'rotate(180deg)';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    /* ── Navbar scroll effect ──────────────────────────────────────────── */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            navbar.style.background = 'rgba(10,14,23,0.92)';
            navbar.style.backdropFilter = 'blur(20px)';
            navbar.style.borderBottom = '1px solid #2A3447';
        } else {
            navbar.style.background = 'transparent';
            navbar.style.backdropFilter = 'none';
            navbar.style.borderBottom = 'none';
        }
    });

    /* ── GSAP Animations ──────────────────────────────────────────────── */
    if (typeof gsap !== 'undefined') {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('#hero-badge',  { y: 20, opacity: 0, duration: 0.6 })
          .from('#hero-title',  { y: 30, opacity: 0, duration: 0.7 }, '-=0.3')
          .from('#hero-sub',    { y: 20, opacity: 0, duration: 0.6 }, '-=0.4')
          .from('#hero-cta',    { y: 20, opacity: 0, duration: 0.5 }, '-=0.3')
          .from('#hero-trust',  { opacity: 0, duration: 0.4 }, '-=0.2')
          .from('#hero-phone',  { y: 50, opacity: 0, duration: 0.9, scale: 0.92 }, '-=0.4');

        if (typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);

            // Social proof stats
            gsap.from('.stat-item', {
                scrollTrigger: { trigger: '#social-proof', start: 'top 80%' },
                y: 30, opacity: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out'
            });

            // Problem cards
            gsap.from('.problem-card', {
                scrollTrigger: { trigger: '#problem', start: 'top 80%' },
                y: 40, opacity: 0, duration: 0.6, stagger: 0.12, ease: 'power2.out'
            });

            // Solution section
            gsap.from('#solution .glass', {
                scrollTrigger: { trigger: '#solution', start: 'top 80%' },
                y: 30, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out'
            });

            // How it works cards
            gsap.from('.hiw-card', {
                scrollTrigger: { trigger: '#how-it-works', start: 'top 80%' },
                y: 40, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out'
            });

            // Feature cards
            gsap.from('.feature-card', {
                scrollTrigger: { trigger: '#features', start: 'top 80%' },
                y: 40, opacity: 0, duration: 0.5, stagger: 0.08, ease: 'power2.out'
            });

            // Testimonial cards
            gsap.from('.testimonial-card', {
                scrollTrigger: { trigger: '#testimonials', start: 'top 80%' },
                y: 30, opacity: 0, duration: 0.5, stagger: 0.1, ease: 'power2.out'
            });

            // Pricing cards
            gsap.from('#pricing .glass', {
                scrollTrigger: { trigger: '#pricing', start: 'top 80%' },
                y: 40, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out'
            });

            // FAQ items
            gsap.from('.faq-item', {
                scrollTrigger: { trigger: '#faq', start: 'top 80%' },
                y: 20, opacity: 0, duration: 0.4, stagger: 0.06, ease: 'power2.out'
            });

            // Final CTA
            gsap.from('#final-cta .glass', {
                scrollTrigger: { trigger: '#final-cta', start: 'top 85%' },
                y: 50, opacity: 0, duration: 0.8, scale: 0.96, ease: 'power2.out'
            });
        }
    }

    /* ── Counter animation for stats ──────────────────────────────────── */
    const counters = document.querySelectorAll('.stat-item .gradient-text');
    const observed = new Set();
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !observed.has(entry.target)) {
                observed.add(entry.target);
                const el = entry.target;
                const final = el.textContent;
                const num = parseInt(final.replace(/[^0-9]/g, ''));
                if (!num) return;
                const suffix = final.replace(/[0-9,]/g, '');
                const duration = 1500;
                const start = Date.now();
                const tick = () => {
                    const elapsed = Date.now() - start;
                    const progress = Math.min(elapsed / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.floor(eased * num);
                    el.textContent = current.toLocaleString() + suffix;
                    if (progress < 1) requestAnimationFrame(tick);
                    else el.textContent = final;
                };
                tick();
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
});
</script>
JS;
require __DIR__ . '/../layouts/app.php';
