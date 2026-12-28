<?php
declare(strict_types=1);

const DATA_DIR = __DIR__ . '/data';
const SKIN_DIR = DATA_DIR . '/skins';
const ACCOUNTS_FILE = DATA_DIR . '/accounts.json';

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Relative URL for a route, e.g. u('u', ['name' => 'serpuline']). */
function u(string $route = '', array $params = []): string
{
    $query = $params;
    if ($route !== '') {
        $query = ['p' => $route] + $params;
    }
    return 'index.php' . ($query ? '?' . http_build_query($query) : '');
}

function valid_name(string $name): bool
{
    return (bool)preg_match('/^[A-Za-z0-9_]{3,16}$/', $name);
}

function account_key(string $name): string
{
    return strtolower($name);
}

function accounts(): array
{
    if (!is_file(ACCOUNTS_FILE)) {
        return [];
    }
    $raw = file_get_contents(ACCOUNTS_FILE);
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

function save_accounts(array $data): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    file_put_contents(ACCOUNTS_FILE, $json, LOCK_EX);
}

function find_account(string $name): ?array
{
    $all = accounts();
    $key = account_key($name);
    return isset($all[$key]) && is_array($all[$key]) ? $all[$key] : null;
}

/** Relative URL of the uploaded skin, or '' when there is none. */
function skin_url(string $name): string
{
    $file = SKIN_DIR . '/' . account_key($name) . '.png';
    if (!is_file($file)) {
        return '';
    }
    return 'data/skins/' . rawurlencode(account_key($name)) . '.png?v=' . filemtime($file);
}

function json_out(array $payload, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function default_account(string $name): array
{
    return [
        'name' => $name,
        'role' => 'PLAYER',
        'joined' => date('Y-m-d'),
        'country' => '',
        'views' => 0,
        'socials' => [],
        'badges' => [],
        'friends' => [],
        'names' => [['name' => $name, 'at' => date('Y-m-d')]],
        'saw' => [],
        'performed' => [],
    ];
}

/** Stable fake UUID for a name, shaped like a real one. */
function uuid_for(string $name): string
{
    $h = md5('minemc:' . account_key($name));
    return substr($h, 0, 8) . '-' . substr($h, 8, 4) . '-' . substr($h, 12, 4) . '-' . substr($h, 16, 4) . '-' . substr($h, 20, 12);
}

/** Body parts in CSS pixels (6 px per skin pixel) plus face source rects. */
function skin_model_parts(): array
{
    return [
        'head' => ['w' => 48, 'h' => 48, 'd' => 48, 'left' => 24, 'top' => 0, 'faces' => [
            'front' => [8, 8], 'back' => [24, 8], 'right' => [0, 8], 'left' => [16, 8], 'top' => [8, 0], 'bottom' => [16, 0],
        ]],
        'body' => ['w' => 48, 'h' => 72, 'd' => 24, 'left' => 24, 'top' => 48, 'faces' => [
            'front' => [20, 20], 'back' => [32, 20], 'right' => [16, 20], 'left' => [28, 20], 'top' => [20, 16], 'bottom' => [28, 16],
        ]],
        'armR' => ['w' => 24, 'h' => 72, 'd' => 24, 'left' => 0, 'top' => 48, 'faces' => [
            'front' => [44, 20], 'back' => [52, 20], 'right' => [40, 20], 'left' => [48, 20], 'top' => [44, 16], 'bottom' => [48, 16],
        ]],
        'armL' => ['w' => 24, 'h' => 72, 'd' => 24, 'left' => 72, 'top' => 48, 'faces' => [
            'front' => [36, 52], 'back' => [44, 52], 'right' => [32, 52], 'left' => [40, 52], 'top' => [36, 48], 'bottom' => [40, 48],
        ]],
        'legR' => ['w' => 24, 'h' => 72, 'd' => 24, 'left' => 24, 'top' => 120, 'faces' => [
            'front' => [4, 20], 'back' => [12, 20], 'right' => [0, 20], 'left' => [8, 20], 'top' => [4, 16], 'bottom' => [8, 16],
        ]],
        'legL' => ['w' => 24, 'h' => 72, 'd' => 24, 'left' => 48, 'top' => 120, 'faces' => [
            'front' => [20, 52], 'back' => [28, 52], 'right' => [16, 52], 'left' => [24, 52], 'top' => [20, 48], 'bottom' => [24, 48],
        ]],
    ];
}

/** Size, offset and CSS transform for one face of a body part. */
function face_box(array $p, string $face): array
{
    $w = $p['w'];
    $h = $p['h'];
    $d = $p['d'];
    if ($face === 'front') {
        return [$w, $h, 0, 0, 'translateZ(' . ($d / 2) . 'px)'];
    }
    if ($face === 'back') {
        return [$w, $h, 0, 0, 'rotateY(180deg) translateZ(' . ($d / 2) . 'px)'];
    }
    if ($face === 'right') {
        return [$d, $h, ($w - $d) / 2, 0, 'rotateY(90deg) translateZ(' . ($w / 2) . 'px)'];
    }
    if ($face === 'left') {
        return [$d, $h, ($w - $d) / 2, 0, 'rotateY(-90deg) translateZ(' . ($w / 2) . 'px)'];
    }
    if ($face === 'top') {
        return [$w, $d, 0, ($h - $d) / 2, 'rotateX(90deg) translateZ(' . ($h / 2) . 'px)'];
    }
    return [$w, $d, 0, ($h - $d) / 2, 'rotateX(-90deg) translateZ(' . ($h / 2) . 'px)'];
}

/** Build the CSS 3D player box from a skin PNG URL. */
function render_skin_model(string $skin): string
{
    $out = '';
    foreach (skin_model_parts() as $part => $p) {
        foreach ($p['faces'] as $face => [$sx, $sy]) {
            [$w, $h, $left, $top, $transform] = face_box($p, $face);
            $style = 'left:' . ($p['left'] + $left) . 'px;'
                . 'top:' . ($p['top'] + $top) . 'px;'
                . 'width:' . $w . 'px;height:' . $h . 'px;'
                . 'transform:' . $transform . ';'
                . 'background-size:384px 384px;'
                . 'background-position:' . (-$sx * 6) . 'px ' . (-$sy * 6) . 'px;';
            if ($skin !== '') {
                $style .= "background-image:url('" . $skin . "');";
            }
            $out .= '<div class="face part-' . $part . '" style="' . e($style) . '"></div>';
        }
    }
    return $out;
}
