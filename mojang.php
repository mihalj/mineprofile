<?php
declare(strict_types=1);

// Cached lookups against the Mojang API and image URLs from mc-heads.net.

const CACHE_DIR = DATA_DIR . '/cache';
const CACHE_TTL = 1800; // 30 minutes

/** GET a JSON URL. Returns null on any error. */
function http_get_json(string $url): ?array
{
    $body = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT => 'MineMC/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($code !== 200) {
            $body = false;
        }
    } elseif (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 5,
                'header' => "Accept: application/json\r\nUser-Agent: MineMC/1.0\r\n",
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
    }
    if (!is_string($body) || $body === '') {
        return null;
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : null;
}

function cache_file(string $key): string
{
    return CACHE_DIR . '/' . preg_replace('/[^a-z0-9_]/', '_', strtolower($key)) . '.json';
}

function cache_get(string $key): ?array
{
    $file = cache_file($key);
    if (!is_file($file) || filemtime($file) + CACHE_TTL < time()) {
        return null;
    }
    $data = json_decode((string)file_get_contents($file), true);
    return is_array($data) ? $data : null;
}

function cache_put(string $key, array $value): void
{
    if (!is_dir(CACHE_DIR)) {
        @mkdir(CACHE_DIR, 0775, true);
    }
    @file_put_contents(cache_file($key), json_encode($value), LOCK_EX);
}

/** Name to account: ['id' => dashless uuid, 'name' => real casing], or null. */
function mojang_lookup(string $name): ?array
{
    $key = 'name_' . account_key($name);
    $hit = cache_get($key);
    if ($hit !== null) {
        return isset($hit['id'], $hit['name']) ? $hit : null;
    }
    $urls = [
        'https://api.minecraftservices.com/minecraft/profile/lookup/name/' . rawurlencode($name),
        'https://api.mojang.com/users/profiles/minecraft/' . rawurlencode($name),
    ];
    foreach ($urls as $url) {
        $res = http_get_json($url);
        if ($res && !empty($res['id']) && !empty($res['name'])) {
            $out = ['id' => (string)$res['id'], 'name' => (string)$res['name']];
            cache_put($key, $out);
            return $out;
        }
    }
    // Remember the miss for a while so we do not call Mojang on every view.
    cache_put($key, ['miss' => true]);
    return null;
}

/** Skin and cape texture URLs for a UUID: ['skin' => '', 'cape' => '', 'slim' => false]. */
function mojang_textures(string $uuid): array
{
    $id = strtolower(str_replace('-', '', $uuid));
    $key = 'tex_' . $id;
    $hit = cache_get($key);
    if ($hit !== null) {
        return $hit + ['skin' => '', 'cape' => '', 'slim' => false];
    }
    $out = ['skin' => '', 'cape' => '', 'slim' => false];
    $res = http_get_json('https://sessionserver.mojang.com/session/minecraft/profile/' . rawurlencode($id));
    if ($res && !empty($res['properties']) && is_array($res['properties'])) {
        foreach ($res['properties'] as $prop) {
            if (($prop['name'] ?? '') !== 'textures' || empty($prop['value'])) {
                continue;
            }
            $raw = base64_decode(strtr((string)$prop['value'], '-_', '+/'), true);
            $data = $raw ? json_decode($raw, true) : null;
            $tex = (is_array($data) && isset($data['textures']) && is_array($data['textures'])) ? $data['textures'] : [];
            if (!empty($tex['SKIN']['url'])) {
                $out['skin'] = (string)preg_replace('#^http://#i', 'https://', (string)$tex['SKIN']['url']);
                $out['slim'] = (($tex['SKIN']['metadata']['model'] ?? '') === 'slim');
            }
            if (!empty($tex['CAPE']['url'])) {
                $out['cape'] = (string)preg_replace('#^http://#i', 'https://', (string)$tex['CAPE']['url']);
            }
        }
    }
    cache_put($key, $out);
    return $out;
}

/** Add dashes to a dashless UUID. */
function format_uuid(string $id): string
{
    $id = strtolower(str_replace('-', '', $id));
    if (strlen($id) !== 32 || !ctype_xdigit($id)) {
        return $id;
    }
    return substr($id, 0, 8) . '-' . substr($id, 8, 4) . '-' . substr($id, 12, 4) . '-' . substr($id, 16, 4) . '-' . substr($id, 20, 12);
}

// ---- mc-heads.net image URLs ----
function mc_avatar_url(string $ident, int $size = 64): string
{
    return 'https://mc-heads.net/avatar/' . rawurlencode($ident) . '/' . $size;
}

function mc_body_url(string $ident, int $size = 160): string
{
    return 'https://mc-heads.net/body/' . rawurlencode($ident) . '/' . $size;
}

/** Square head image with a letter fallback when the player is unknown. */
function head_badge(string $ident, string $label, int $size = 24): string
{
    $class = $size >= 64 ? 'head head-big' : 'head';
    $letter = e(strtoupper(substr($label, 0, 1)));
    return '<span class="' . $class . '" style="width:' . $size . 'px;height:' . $size . 'px">'
        . '<span>' . $letter . '</span>'
        . '<img src="' . e(mc_avatar_url($ident, $size * 2)) . '" alt="" width="' . $size . '" height="' . $size . '" loading="lazy" onerror="this.style.display=\'none\'">'
        . '</span>';
}
