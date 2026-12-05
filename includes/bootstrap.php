<?php
declare(strict_types=1);

$APP = require dirname(__DIR__) . '/config/app.php';
require_once ROOT_PATH . '/api/core/Db.php';
require_once ROOT_PATH . '/api/core/Auth.php';
require_once ROOT_PATH . '/api/core/Response.php';
require_once ROOT_PATH . '/api/core/Request.php';
require_once ROOT_PATH . '/api/models/TourModel.php';
require_once ROOT_PATH . '/api/models/DestinationModel.php';
require_once ROOT_PATH . '/api/models/SettingsModel.php';

Auth::start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function app(string $key) { global $APP; return $APP[$key] ?? null; }
function url(string $path = ''): string { return app('base') . '/' . ltrim($path, '/'); }
function abs_url(string $path = ''): string { return app('url') . url($path); }
function asset(string $path): string {
    $f = ROOT_PATH . '/' . ltrim($path, '/');
    return url($path) . (is_file($f) ? '?v=' . filemtime($f) : '');
}
/** URL for an image path stored in the DB (relative path or absolute URL). */
function img(?string $path, string $fallback = 'assets/images/photos/wide-trekker.webp'): string {
    $path = $path ?: $fallback;
    return preg_match('#^https?://#', $path) ? $path : url($path);
}
function setting(string $key, string $default = ''): string { return SettingsModel::get($key, $default); }
function money($v): string { return $v === null || $v === '' ? 'Price on request' : '₹' . number_format((float) $v); }
function fdate(?string $d, string $fmt = 'd M Y'): string { return $d ? date($fmt, strtotime($d)) : ''; }
function duration(array $t): string {
    $d = (int) $t['duration_days']; $n = (int) $t['duration_nights'];
    return $d . ' Day' . ($d > 1 ? 's' : '') . ($n ? ' / ' . $n . ' Night' . ($n > 1 ? 's' : '') : '');
}
function icon(string $name, string $class = ''): string { return '<svg class="i ' . e($class) . '" aria-hidden="true"><use href="#i-' . e($name) . '"/></svg>'; }
function whatsapp_link(string $text = ''): ?string {
    $n = preg_replace('/\D/', '', setting('whatsapp'));
    return $n ? 'https://wa.me/' . $n . ($text ? '?text=' . rawurlencode($text) : '') : null;
}

/** Page meta defaults; each page overrides what it needs. */
function page_meta(array $m): array {
    return $m + [
        'title' => setting('seo_title', 'Yatrawin – Group Tours & Holiday Packages'),
        'description' => setting('seo_description'),
        'canonical' => abs_url(ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '', '/')),
        'image' => abs_url('assets/images/photos/alpine-trekker.webp'),
        'type' => 'website', 'robots' => 'index,follow', 'page' => '', 'breadcrumbs' => [], 'jsonld' => [], 'banner' => null,
    ];
}
