<?php
declare(strict_types=1);

final class AuthController {
    public static function login(Request $r): void {
        $email = strtolower(trim((string) $r->input('email', ''))); $pass = (string) $r->input('password', '');
        $ipKey = $r->ip(); $emKey = $email;
        if (RateLimit::count('login_fail', $ipKey, 900) >= 10 || ($emKey !== '' && RateLimit::count('login_fail', $emKey, 900) >= 5)) {
            Response::error('Too many failed login attempts. Please wait 15 minutes and try again.', 429);
        }
        $a = $email !== '' ? Db::one('SELECT id,password_hash,is_active FROM admins WHERE email=?', [$email]) : null;
        // Always run a hash comparison to keep timing similar for unknown emails.
        $hash = $a['password_hash'] ?? '$2y$10$usesomesillystringforsaltandfakehashxxxxxxxxxxxxxxxxxxxxxx';
        if (!password_verify($pass, $hash) || !$a || !$a['is_active']) {
            RateLimit::hit('login_fail', $ipKey); if ($emKey !== '') RateLimit::hit('login_fail', $emKey);
            Response::error('Invalid email or password.', 401);
        }
        RateLimit::clear('login_fail', $emKey);
        if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) Db::update('admins', (int) $a['id'], ['password_hash' => password_hash($pass, PASSWORD_DEFAULT)]);
        Auth::login((int) $a['id']);
        Db::run('UPDATE admins SET last_login_at=NOW() WHERE id=?', [$a['id']]);
        $u = Auth::user();
        Response::success(['user' => $u, 'csrf' => Auth::csrfToken(), 'modules' => Auth::modules($u)], 'Login successful');
    }
    public static function me(Request $r): void {
        $u = Auth::user();
        if (!$u) Response::error('Authentication required', 401);
        Response::success(['user' => $u, 'csrf' => Auth::csrfToken(), 'modules' => Auth::modules($u)]);
    }
    public static function logout(Request $r): void { Auth::logout(); Response::success(null, 'Logged out'); }
    public static function changePassword(Request $r): void {
        $u = Auth::user();
        $cur = (string) $r->input('current_password', ''); $new = (string) $r->input('new_password', '');
        $hash = Db::val('SELECT password_hash FROM admins WHERE id=?', [$u['id']]);
        if (!password_verify($cur, $hash)) Response::error('Current password is incorrect.', 422, ['current_password' => 'Incorrect password.']);
        if (strlen($new) < 10) Response::error('New password must be at least 10 characters.', 422, ['new_password' => 'Minimum 10 characters.']);
        Db::update('admins', (int) $u['id'], ['password_hash' => password_hash($new, PASSWORD_DEFAULT)]);
        Response::success(null, 'Password updated');
    }
}
