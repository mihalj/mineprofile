<?php
declare(strict_types=1);

const DATA_DIR = __DIR__ . '/data';
const SKIN_DIR = DATA_DIR . '/skins';
const ACCOUNTS_FILE = DATA_DIR . '/accounts.json';

/** Escape text for HTML output. */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Minecraft names: 3 to 16 letters, numbers or underscore. */
function valid_name(string $name): bool
{
    return (bool)preg_match('/^[A-Za-z0-9_]{3,16}$/', $name);
}

/** @return array<string, array> */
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
    $key = strtolower($name);
    return isset($all[$key]) && is_array($all[$key]) ? $all[$key] : null;
}

function account_key(string $name): string
{
    return strtolower($name);
}

/** URL of the uploaded skin, or '' when the player has no skin yet. */
function skin_url(string $name): string
{
    $file = SKIN_DIR . '/' . account_key($name) . '.png';
    if (!is_file($file)) {
        return '';
    }
    $base = $GLOBALS['base'] ?? '';
    return $base . '/data/skins/' . rawurlencode(account_key($name)) . '.png?v=' . filemtime($file);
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
        'socials' => [],
        'badges' => [],
        'friends' => [],
        'saw' => [],
        'performed' => [],
    ];
}
