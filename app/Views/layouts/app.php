<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <title><?= h($title ?? 'Sync') ?></title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#e0fcff',
                            100: '#b3f5ff',
                            400: '#00E5FF',
                            500: '#00CCE5',
                            600: '#00B4CC',
                            700: '#8A2BE2',
                            900: '#1a0a3e',
                        },
                        surface: '#0A0E17',
                        card:    '#161B27',
                        divider: '#2A3447',
                    },
                    fontFamily: {
                        sans: ['Space Grotesk', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%':   { opacity: 0, transform: 'translateY(20px)' },
                            '100%': { opacity: 1, transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- App CSS -->
    <link rel="stylesheet" href="/assets/css/app.css">

    <!-- Fonts: Space Grotesk + Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <style>
        body { background-color: #0A0E17; color: #B0B8C4; }
        .glass { background: rgba(22,27,39,0.7); backdrop-filter: blur(16px); border: 1px solid #2A3447; }
        .glow { box-shadow: 0 0 40px rgba(0,229,255,0.12), 0 0 80px rgba(138,43,226,0.06); }
        .gradient-text { background: linear-gradient(90deg, #00E5FF, #8A2BE2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .btn-primary { background: linear-gradient(90deg, #00E5FF, #8A2BE2); transition: all 0.25s; display:inline-flex; align-items:center; gap:0.5rem; color:#fff; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 0 20px rgba(0,229,255,0.35), 0 8px 25px rgba(138,43,226,0.3); }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #00E5FF !important; box-shadow: 0 0 0 3px rgba(0,229,255,0.15); }
        .form-input { background: rgba(22,27,39,0.8); border: 1px solid #2A3447; color: #B0B8C4; border-radius: 0.75rem; padding: 0.75rem 1rem; width: 100%; transition: border-color 0.2s, box-shadow 0.2s; }
        .form-input::placeholder { color: rgba(176,184,196,0.4); }
    </style>

    <?= $extraHead ?? '' ?>
</head>
<body class="min-h-screen font-sans antialiased">

<?= $content ?? '' ?>

<!-- Scripts -->
<script src="<?= asset('assets/js/app.js') ?>"></script>
<?= $extraScripts ?? '' ?>
</body>
</html>
