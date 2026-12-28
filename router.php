<?php
// Optional router for the PHP built-in server:
//   php -S 127.0.0.1:8000 router.php
// The site also works without it. Open index.php directly.

$path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

// Never serve account data or cache files directly.
if ($path === '/data/accounts.json' || strpos($path, '/data/cache') === 0) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

// Serve real files (CSS, JS, uploaded skins) as they are.
$file = __DIR__ . $path;
if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
