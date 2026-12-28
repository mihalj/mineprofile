<?php
// Router for the PHP built-in server:
//   php -S 127.0.0.1:8000 router.php

$path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

// Never serve the account data file directly.
if ($path === '/data/accounts.json') {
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
