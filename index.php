<?php
declare(strict_types=1);

require __DIR__ . '/lib.php';

// URL path of the project folder: '' at the web root, '/sub' in a subfolder.
$docRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
$here = realpath(__DIR__);
$base = '';
if ($docRoot && $here && strpos($here, $docRoot) === 0) {
    $base = rtrim(str_replace('\\', '/', substr($here, strlen($docRoot))), '/');
}
$GLOBALS['base'] = $base;

function page_home(): void
{
    $base = $GLOBALS['base'];
    $all = accounts();
    uasort($all, static fn(array $a, array $b): int => strcasecmp((string)$a['name'], (string)$b['name']));
    $error = trim((string)($_GET['err'] ?? ''));
    $title = 'MineMC - Minecraft names and skins';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/home.php';
    include __DIR__ . '/views/footer.php';
}

function page_search(): void
{
    $base = $GLOBALS['base'];
    $q = trim((string)($_GET['q'] ?? ''));
    if ($q !== '' && valid_name($q) && find_account($q)) {
        header('Location: ' . $base . '/u/' . rawurlencode($q));
        exit;
    }
    $results = [];
    if ($q !== '') {
        foreach (accounts() as $key => $a) {
            if (stripos((string)$a['name'], $q) !== false) {
                $results[$key] = $a;
            }
        }
    }
    $title = ($q !== '' ? $q . ' - ' : '') . 'Search - MineMC';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/search.php';
    include __DIR__ . '/views/footer.php';
}

function page_profile(string $raw): void
{
    $base = $GLOBALS['base'];
    $name = account_key($raw);
    $acc = find_account($name);
    if (!$acc) {
        http_response_code(404);
        page_not_found($raw);
        return;
    }
    $skin = skin_url($name);
    $title = $acc['name'] . ' | Minecraft Profile | MineMC';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/profile.php';
    include __DIR__ . '/views/footer.php';
}

function page_not_found(string $missing = ''): void
{
    $base = $GLOBALS['base'];
    $title = 'Not found - MineMC';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/404.php';
    include __DIR__ . '/views/footer.php';
}

function handle_create_account(): void
{
    $base = $GLOBALS['base'];
    $name = trim((string)($_POST['name'] ?? ''));
    if (!valid_name($name)) {
        header('Location: ' . $base . '/?err=' . rawurlencode('Name must be 3 to 16 letters, numbers or _ .'));
        exit;
    }
    $key = account_key($name);
    if (find_account($key)) {
        header('Location: ' . $base . '/?err=' . rawurlencode('That name is already taken.'));
        exit;
    }
    $roles = ['PLAYER', 'PERFORMER', 'BUILDER', 'CREATOR'];
    $role = (string)($_POST['role'] ?? 'PLAYER');
    if (!in_array($role, $roles, true)) {
        $role = 'PLAYER';
    }

    $account = default_account($name);
    $account['role'] = $role;
    $account['country'] = mb_substr(trim((string)($_POST['country'] ?? '')), 0, 60);

    $links = ['soundcloud' => 'SoundCloud', 'instagram' => 'Instagram'];
    foreach ($links as $field => $label) {
        $url = trim((string)($_POST[$field] ?? ''));
        if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $url)) {
            $account['socials'][$label] = mb_substr($url, 0, 300);
        }
    }

    $all = accounts();
    $all[$key] = $account;
    save_accounts($all);

    header('Location: ' . $base . '/u/' . rawurlencode($name));
    exit;
}

function handle_skin_upload(): void
{
    $name = account_key(trim((string)($_POST['name'] ?? '')));
    if (!find_account($name)) {
        json_out(['ok' => false, 'error' => 'Account not found.'], 404);
    }
    $file = $_FILES['skin'] ?? null;
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        json_out(['ok' => false, 'error' => 'No file was received.'], 400);
    }
    if ($file['size'] > 128 * 1024) {
        json_out(['ok' => false, 'error' => 'File is too big. Max 128 KB.'], 400);
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || ($info['mime'] ?? '') !== 'image/png') {
        json_out(['ok' => false, 'error' => 'File must be a PNG image.'], 400);
    }
    $w = (int)$info[0];
    $h = (int)$info[1];
    if ($w !== 64 || ($h !== 64 && $h !== 32)) {
        json_out(['ok' => false, 'error' => 'Skin must be 64x64 or 64x32 pixels.'], 400);
    }
    if (!is_dir(SKIN_DIR)) {
        mkdir(SKIN_DIR, 0775, true);
    }
    $dest = SKIN_DIR . '/' . $name . '.png';
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        json_out(['ok' => false, 'error' => 'Could not save the file. Check folder permissions.'], 500);
    }
    json_out(['ok' => true, 'url' => skin_url($name), 'size' => $w . 'x' . $h]);
}

// ---- Routes ----
$uri = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
if ($base !== '' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
$path = '/' . trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/api/skin' && $method === 'POST') {
    handle_skin_upload();
}
if ($path === '/create' && $method === 'POST') {
    handle_create_account();
}
if ($path === '/') {
    page_home();
    exit;
}
if ($path === '/search') {
    page_search();
    exit;
}
if (preg_match('#^/u/([A-Za-z0-9_]+)$#', $path, $m)) {
    page_profile($m[1]);
    exit;
}

http_response_code(404);
page_not_found();
