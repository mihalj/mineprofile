<?php
declare(strict_types=1);

require __DIR__ . '/lib.php';
require __DIR__ . '/mojang.php';

function page_home(): void
{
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
    $q = trim((string)($_GET['q'] ?? ''));
    if ($q !== '' && valid_name($q) && find_account($q)) {
        header('Location: ' . u('u', ['name' => $q]));
        exit;
    }
    $results = [];
    if ($q !== '') {
        foreach (accounts() as $key => $a) {
            if (stripos((string)$a['name'], $q) !== false) {
                $results[$key] = $a;
            }
        }
        if (!$results && valid_name($q)) {
            $m = mojang_lookup($q);
            if ($m) {
                header('Location: ' . u('u', ['name' => $m['name']]));
                exit;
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
    $name = account_key($raw);
    $acc = find_account($name);
    $mojang = valid_name($raw) ? mojang_lookup($raw) : null;
    if (!$acc && !$mojang) {
        http_response_code(404);
        page_not_found($raw);
        return;
    }
    if (!$acc) {
        $acc = default_account((string)$mojang['name']);
        $acc['joined'] = '';
        $acc['names'] = [['name' => (string)$mojang['name'], 'at' => '']];
    }
    if ($mojang) {
        $acc['name'] = (string)$mojang['name'];
    }
    $name = account_key((string)$acc['name']);
    $uuid = ($mojang && !empty($mojang['id'])) ? format_uuid((string)$mojang['id']) : uuid_for($name);

    $skin = skin_url($name);
    $skinSource = $skin !== '' ? 'uploaded' : '';
    if ($skin === '' && $mojang) {
        $tex = mojang_textures($uuid);
        if ($tex['skin'] !== '') {
            $skin = $tex['skin'];
            $skinSource = 'mojang';
        }
    }

    $title = $acc['name'] . ' | Minecraft Profile | MineMC';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/profile.php';
    include __DIR__ . '/views/footer.php';
}

function page_not_found(string $missing = ''): void
{
    $title = 'Not found - MineMC';
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/404.php';
    include __DIR__ . '/views/footer.php';
}

function handle_create_account(): void
{
    $name = trim((string)($_POST['name'] ?? ''));
    if (!valid_name($name)) {
        header('Location: ' . u('', ['err' => 'Name must be 3 to 16 letters, numbers or _ .']) . '#create');
        exit;
    }
    $key = account_key($name);
    if (find_account($key)) {
        header('Location: ' . u('', ['err' => 'That name is already taken.']) . '#create');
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

    header('Location: ' . u('u', ['name' => $name]));
    exit;
}

function handle_skin_upload(): void
{
    $name = account_key(trim((string)($_POST['name'] ?? '')));
    if (!valid_name($name)) {
        json_out(['ok' => false, 'error' => 'Bad player name.'], 400);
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

    // Make sure the player has a local record so the skin shows on the profile.
    $all = accounts();
    if (!isset($all[$name])) {
        $all[$name] = default_account($name);
        save_accounts($all);
    }

    json_out(['ok' => true, 'url' => skin_url($name), 'size' => $w . 'x' . $h]);
}

// ---- Routes ----
$route = strtolower(trim((string)($_GET['p'] ?? '')));
$name = (string)($_GET['name'] ?? '');

// Pretty paths like /u/name still work when the web server rewrites to index.php.
if ($route === '') {
    $uri = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if ($script !== '' && strpos($uri, $script) === 0) {
        $uri = substr($uri, strlen($script));
    }
    $path = '/' . trim($uri, '/');
    if (preg_match('#^/u/([A-Za-z0-9_]+)$#', $path, $m)) {
        $route = 'u';
        $name = $m[1];
    } elseif ($path === '/search') {
        $route = 'search';
    } elseif ($path === '/api/skin') {
        $route = 'api-skin';
    }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($route === 'api-skin' && $method === 'POST') {
    handle_skin_upload();
}
if ($route === 'create' && $method === 'POST') {
    handle_create_account();
}
if ($route === '' || $route === 'home') {
    page_home();
    exit;
}
if ($route === 'search') {
    page_search();
    exit;
}
if ($route === 'u' && $name !== '') {
    page_profile($name);
    exit;
}

http_response_code(404);
page_not_found();
