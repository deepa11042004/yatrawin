<?php
declare(strict_types=1);

if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__));

if (!function_exists('load_env')) { function load_env(string $file): void {
    if (!is_file($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v, " \t\"'");
    }
}
function env(string $key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?: $default;
} }
load_env(ROOT_PATH . '/.env');

date_default_timezone_set('Asia/Kolkata');
mb_internal_encoding('UTF-8');

return [
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_ENV', 'production') === 'local',
    'url' => rtrim((string) env('APP_URL', ''), '/'),
    'base' => rtrim((string) env('APP_BASE', ''), '/'),
    'upload_dir' => ROOT_PATH . '/uploads',
    'upload_max_bytes' => 5 * 1024 * 1024,
    'per_page' => 9,
];
