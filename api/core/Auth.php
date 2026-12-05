<?php
declare(strict_types=1);

final class Auth {
    // module => roles allowed. super_admin always passes.
    private const ACCESS = [
        'dashboard' => ['manager', 'editor'],
        'tours' => ['manager', 'editor'],
        'destinations' => ['manager', 'editor'],
        'departures' => ['manager'],
        'bookings' => ['manager'],
        'enquiries' => ['manager'],
        'testimonials' => ['manager', 'editor'],
        'gallery' => ['manager', 'editor'],
        'faqs' => ['manager', 'editor'],
        'blogs' => ['manager', 'editor'],
        'uploads' => ['manager', 'editor'],
        'settings' => [],
        'users' => [],
    ];

    public static function start(): void {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        // Behind a TLS-terminating proxy (Railway, Render, load balancers) HTTPS is signalled by this header.
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        session_name('YWSESSID');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
    public static function csrfToken(): string {
        self::start();
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }
    public static function verifyCsrf(Request $r): void {
        self::start();
        $sent = $r->header('X-CSRF-Token') ?? ($r->body['_csrf'] ?? '');
        if (empty($_SESSION['csrf']) || !is_string($sent) || !hash_equals($_SESSION['csrf'], $sent)) {
            Response::error('Invalid or expired security token. Please refresh the page and try again.', 419);
        }
    }
    public static function user(): ?array {
        self::start();
        if (empty($_SESSION['admin_id'])) return null;
        static $cache = null;
        if ($cache === null || $cache['id'] !== $_SESSION['admin_id']) {
            $cache = Db::one('SELECT a.id,a.name,a.email,a.is_active,r.slug AS role FROM admins a JOIN admin_roles r ON r.id=a.role_id WHERE a.id=?', [$_SESSION['admin_id']]);
        }
        if (!$cache || !$cache['is_active']) { unset($_SESSION['admin_id']); return null; }
        return $cache;
    }
    public static function can(array $user, string $module): bool {
        if ($user['role'] === 'super_admin') return true;
        return in_array($user['role'], self::ACCESS[$module] ?? [], true);
    }
    public static function modules(array $user): array {
        return array_values(array_filter(array_keys(self::ACCESS), fn($m) => self::can($user, $m)));
    }
    /** Middleware factory */
    public static function guard(string $module): callable {
        return function (Request $r) use ($module) {
            $u = self::user();
            if (!$u) Response::error('Authentication required', 401);
            if (!self::can($u, $module)) Response::error('You do not have permission to access this resource', 403);
            if ($r->method !== 'GET') self::verifyCsrf($r);
        };
    }
    public static function login(int $id): void {
        self::start();
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $id;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    public static function logout(): void {
        self::start();
        $_SESSION = [];
        session_destroy();
    }
}
