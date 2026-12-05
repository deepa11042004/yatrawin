<?php
declare(strict_types=1);

$config = require dirname(__DIR__) . '/config/app.php';
foreach (['Db', 'Response', 'Request', 'Router', 'Auth', 'RateLimit', 'Validator', 'Upload', 'Helpers'] as $f) require __DIR__ . '/core/' . $f . '.php';
foreach (['TourModel', 'DestinationModel', 'SettingsModel'] as $f) require __DIR__ . '/models/' . $f . '.php';
foreach (['PublicController', 'BookingController', 'EnquiryController', 'AuthController', 'AdminCrud', 'AdminResources', 'AdminController'] as $f) require __DIR__ . '/controllers/' . $f . '.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

set_exception_handler(function (Throwable $e) use ($config) {
    error_log('[Yatrawin API] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    Response::error($config['debug'] ? $e->getMessage() : 'Something went wrong. Please try again later.', 500);
});
set_error_handler(function ($no, $str, $file, $line) { throw new ErrorException($str, 0, $no, $file, $line); });

$req = new Request();
Auth::start();

// Same-origin check for state-changing requests (defence in depth on top of CSRF tokens).
if ($req->method !== 'GET' && $req->method !== 'OPTIONS') {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    if ($origin && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) Response::error('Cross-origin requests are not allowed', 403);
}

$router = new Router();
$csrf = fn(Request $r) => Auth::verifyCsrf($r);
require __DIR__ . '/routes/public.php';
require __DIR__ . '/routes/admin.php';
$router->dispatch($req);
