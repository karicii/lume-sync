<?php
declare(strict_types=1);

return [
    'name'       => $_ENV['APP_NAME'] ?? 'Sync',
    'env'        => $_ENV['APP_ENV']  ?? 'production',
    'url'        => rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'),
    'key'        => $_ENV['APP_KEY']  ?? '',
    'debug'      => ($_ENV['APP_ENV'] ?? 'production') === 'local',
    'upload_dir' => $_ENV['UPLOAD_DIR'] ?? __DIR__ . '/../public/assets/uploads',
    'max_upload' => (int)($_ENV['MAX_UPLOAD_SIZE'] ?? 2097152),
    'reserved_usernames' => [
        'admin', 'api', 'dashboard', 'login', 'register', 'logout',
        'settings', 'profile', 'help', 'support', 'about', 'contact',
        'sync', 'lume', 'lumeworks', 'go', 'assets', 'static', 'public',
        'www', 'mail', 'ftp', 'root', 'system', 'null', 'undefined',
    ],
];
