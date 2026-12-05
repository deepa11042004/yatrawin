<?php
declare(strict_types=1);

final class AdminController {
    /* ---------- dashboard / options / uploads / settings ---------- */
    public static function dashboard(Request $r): void {
        $c = fn(string $sql) => (int) Db::val($sql);
        $monthly = Db::all("SELECT DATE_FORMAT(created_at,'%Y-%m') AS month, COUNT(*) AS total FROM bookings WHERE created_at >= DATE_SUB(DATE_FORMAT(CURDATE(),'%Y-%m-01'), INTERVAL 5 MONTH) GROUP BY month ORDER BY month");
        $map = array_column($monthly, 'total', 'month'); $series = [];
        for ($i = 5; $i >= 0; $i--) { $m = date('Y-m', strtotime("first day of -$i month")); $series[] = ['month' => $m, 'label' => date('M Y', strtotime($m . '-01')), 'total' => (int) ($map[$m] ?? 0)]; }
        Response::success([
            'stats' => [
                'tours' => $c('SELECT COUNT(*) FROM tours'), 'destinations' => $c('SELECT COUNT(*) FROM destinations'),
                'bookings' => $c('SELECT COUNT(*) FROM bookings'), 'pending_bookings' => $c("SELECT COUNT(*) FROM bookings WHERE booking_status='pending'"),
                'confirmed_bookings' => $c("SELECT COUNT(*) FROM bookings WHERE booking_status='confirmed'"),
                'enquiries' => $c('SELECT COUNT(*) FROM enquiries'), 'new_enquiries' => $c("SELECT COUNT(*) FROM enquiries WHERE status='new'"),
            ],
            'recent_bookings' => Db::all('SELECT b.id,b.reference,b.customer_name,b.booking_status,b.payment_status,b.created_at,t.title AS tour FROM bookings b JOIN tours t ON t.id=b.tour_id ORDER BY b.id DESC LIMIT 6'),
            'recent_enquiries' => Db::all('SELECT id,name,destination,status,source,created_at FROM enquiries ORDER BY id DESC LIMIT 6'),
            'monthly_bookings' => $series,
        ]);
    }
    public static function options(Request $r): void {
        Response::success([
            'destinations' => Db::all('SELECT id,name FROM destinations ORDER BY name'),
            'categories' => Db::all('SELECT id,name FROM tour_categories ORDER BY sort_order'),
            'tours' => Db::all('SELECT id,title AS name FROM tours ORDER BY title'),
            'roles' => Db::all('SELECT id,name FROM admin_roles ORDER BY id'),
            'blog_categories' => Db::all('SELECT id,name FROM blog_categories ORDER BY name'),
        ]);
    }
    public static function upload(Request $r): void {
        if (empty($_FILES['file'])) Response::error('No file uploaded', 422);
        $paths = [];
        $files = $_FILES['file'];
        if (is_array($files['name'])) {
            foreach (array_keys($files['name']) as $i) $paths[] = Upload::image(['name' => $files['name'][$i], 'tmp_name' => $files['tmp_name'][$i], 'size' => $files['size'][$i], 'error' => $files['error'][$i]]);
        } else $paths[] = Upload::image($files);
        Response::success(['paths' => $paths, 'path' => $paths[0]], 'Uploaded', 201);
    }
    private const SETTING_KEYS = ['site_name','tagline','logo','favicon','contact_email','phone','whatsapp','address','instagram','facebook','youtube','footer_description','copyright','seo_title','seo_description'];
    public static function settings(Request $r): void { Response::success(array_intersect_key(SettingsModel::all(), array_flip(self::SETTING_KEYS))); }
    public static function saveSettings(Request $r): void {
        $in = array_intersect_key($r->body, array_flip(self::SETTING_KEYS)); $clean = []; $errors = [];
        foreach ($in as $k => $v) {
            $v = trim(strip_tags((string) $v));
            if (in_array($k, ['instagram', 'facebook', 'youtube'], true) && $v !== '' && !preg_match('#^https?://#i', $v)) $errors[$k] = 'Must start with http:// or https://';
            if ($k === 'contact_email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $errors[$k] = 'Enter a valid email.';
            if ($k === 'whatsapp' && $v !== '' && !preg_match('/^\+?[0-9]{8,15}$/', $v)) $errors[$k] = 'Digits only with country code, e.g. 919876543210';
            if (in_array($k, ['logo', 'favicon'], true) && $v !== '' && !(preg_match('#^(uploads|assets)/[A-Za-z0-9_./-]+$#', $v) && !str_contains($v, '..'))) $errors[$k] = 'Invalid image path.';
            $clean[$k] = mb_substr($v, 0, 1000);
        }
        if ($errors) Response::error('Please correct the highlighted fields.', 422, $errors);
        SettingsModel::save($clean);
        Response::success(null, 'Settings saved');
    }

    /* ---------- bookings ---------- */
    private static function bookingQuery(Request $r, bool $export = false): array {
        $w = ['1=1']; $p = [];
        if (($q = trim((string) $r->input('q', ''))) !== '') { $w[] = '(b.reference LIKE ? OR b.customer_name LIKE ? OR b.email LIKE ? OR b.mobile LIKE ?)'; $l = "%$q%"; array_push($p, $l, $l, $l, $l); }
        foreach (['booking_status' => 'b.booking_status', 'payment_status' => 'b.payment_status', 'tour_id' => 'b.tour_id'] as $k => $col) {
            if (($v = $r->input($k)) !== null && $v !== '') { $w[] = "$col=?"; $p[] = $v; }
        }
        if (($f = $r->input('date_from')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) { $w[] = 'DATE(b.created_at)>=?'; $p[] = $f; }
        if (($t = $r->input('date_to')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $t)) { $w[] = 'DATE(b.created_at)<=?'; $p[] = $t; }
        return [implode(' AND ', $w), $p];
    }
    private const BOOK_FROM = 'FROM bookings b JOIN tours t ON t.id=b.tour_id LEFT JOIN tour_departures dp ON dp.id=b.departure_id';
    public static function bookings(Request $r): void {
        [$w, $p] = self::bookingQuery($r);
        $page = max(1, (int) $r->input('page', 1)); $per = 15; $off = ($page - 1) * $per;
        $total = (int) Db::val('SELECT COUNT(*) ' . self::BOOK_FROM . " WHERE $w", $p);
        $rows = Db::all('SELECT b.id,b.reference,b.customer_name,b.email,b.mobile,b.adults,b.children,b.total_amount,b.booking_status,b.payment_status,b.created_at,t.title AS tour,dp.departure_date ' . self::BOOK_FROM . " WHERE $w ORDER BY b.id DESC LIMIT $per OFFSET $off", $p);
        Response::success($rows, 'Request completed successfully', 200, ['total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $per), 'per_page' => $per]);
    }
    public static function booking(Request $r): void {
        $b = Db::one('SELECT b.*, t.title AS tour, t.slug AS tour_slug, dp.departure_date, dp.return_date ' . self::BOOK_FROM . ' WHERE b.id=?', [(int) $r->params['id']]);
        if (!$b) Response::error('Booking not found', 404);
        $b['travellers'] = Db::all('SELECT full_name,age,gender,is_lead FROM booking_travellers WHERE booking_id=? ORDER BY id', [$b['id']]);
        $b['payments'] = Db::all('SELECT gateway,transaction_ref,amount,status,created_at FROM payments WHERE booking_id=? ORDER BY id DESC', [$b['id']]);
        Response::success($b);
    }
    public static function updateBooking(Request $r): void {
        $id = (int) $r->params['id'];
        $v = Validator::make($r->body, ['booking_status' => 'required|in:pending,confirmed,cancelled,completed', 'payment_status' => 'required|in:pending,successful,failed,refunded',
            'internal_notes' => 'max:5000', 'transaction_ref' => 'max:120']);
        $v->abort(); $d = $v->data;
        $pdo = Db::pdo(); $pdo->beginTransaction();
        try {
            $b = Db::one('SELECT * FROM bookings WHERE id=? FOR UPDATE', [$id]);
            if (!$b) { $pdo->rollBack(); Response::error('Booking not found', 404); }
            $held = (int) $b['seats_held'];
            if ($d['booking_status'] === 'cancelled' && $b['booking_status'] !== 'cancelled' && $held > 0 && $b['departure_id']) {
                Db::run("UPDATE tour_departures SET available_seats=LEAST(total_seats, available_seats+?), status=IF(status='full','open',status) WHERE id=?", [$held, $b['departure_id']]);
                $held = 0; // seats released
            } elseif ($b['booking_status'] === 'cancelled' && $d['booking_status'] !== 'cancelled' && $b['departure_id']) {
                $need = (int) $b['adults'] + (int) $b['children'];
                $dep = Db::one('SELECT * FROM tour_departures WHERE id=? FOR UPDATE', [$b['departure_id']]);
                if (!$dep || $dep['status'] === 'cancelled' || (int) $dep['available_seats'] < $need) { $pdo->rollBack(); Response::error('Cannot reactivate: not enough seats are available on this departure.', 409); }
                $left = (int) $dep['available_seats'] - $need;
                Db::run('UPDATE tour_departures SET available_seats=?, status=? WHERE id=?', [$left, $left === 0 ? 'full' : $dep['status'], $dep['id']]);
                $held = $need;
            }
            Db::update('bookings', $id, ['booking_status' => $d['booking_status'], 'payment_status' => $d['payment_status'], 'internal_notes' => $d['internal_notes'], 'seats_held' => $held]);
            if ($d['payment_status'] !== $b['payment_status'] || $d['transaction_ref']) {
                Db::insert('payments', ['booking_id' => $id, 'gateway' => 'manual', 'transaction_ref' => $d['transaction_ref'], 'amount' => $b['total_amount'] ?? 0,
                    'status' => $d['payment_status'], 'verified_by' => Auth::user()['id']]);
            }
            $pdo->commit();
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        Response::success(null, 'Booking updated');
    }
    public static function exportBookings(Request $r): void {
        [$w, $p] = self::bookingQuery($r);
        $rows = Db::all('SELECT b.reference,b.created_at,t.title AS tour,dp.departure_date,b.preferred_date,b.customer_name,b.email,b.mobile,b.adults,b.children,b.total_amount,b.booking_status,b.payment_status,b.special_requirements,b.internal_notes ' . self::BOOK_FROM . " WHERE $w ORDER BY b.id DESC LIMIT 20000", $p);
        self::csv('bookings-' . date('Ymd') . '.csv', $rows);
    }

    /* ---------- enquiries ---------- */
    public static function enquiries(Request $r): void {
        [$w, $p] = self::enquiryQuery($r);
        $page = max(1, (int) $r->input('page', 1)); $per = 15; $off = ($page - 1) * $per;
        $total = (int) Db::val("SELECT COUNT(*) FROM enquiries e WHERE $w", $p);
        $rows = Db::all("SELECT e.id,e.name,e.email,e.mobile,e.destination,e.travel_date,e.travellers,e.source,e.status,e.created_at FROM enquiries e WHERE $w ORDER BY e.id DESC LIMIT $per OFFSET $off", $p);
        Response::success($rows, 'Request completed successfully', 200, ['total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $per), 'per_page' => $per]);
    }
    private static function enquiryQuery(Request $r): array {
        $w = ['1=1']; $p = [];
        if (($q = trim((string) $r->input('q', ''))) !== '') { $w[] = '(e.name LIKE ? OR e.email LIKE ? OR e.mobile LIKE ? OR e.destination LIKE ?)'; $l = "%$q%"; array_push($p, $l, $l, $l, $l); }
        foreach (['status' => 'e.status', 'source' => 'e.source'] as $k => $col) if (($v = $r->input($k)) !== null && $v !== '') { $w[] = "$col=?"; $p[] = $v; }
        if (($f = $r->input('date_from')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) { $w[] = 'DATE(e.created_at)>=?'; $p[] = $f; }
        if (($t = $r->input('date_to')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $t)) { $w[] = 'DATE(e.created_at)<=?'; $p[] = $t; }
        return [implode(' AND ', $w), $p];
    }
    public static function enquiry(Request $r): void {
        $e = Db::one('SELECT e.*, t.title AS tour FROM enquiries e LEFT JOIN tours t ON t.id=e.tour_id WHERE e.id=?', [(int) $r->params['id']]);
        $e ? Response::success($e) : Response::error('Enquiry not found', 404);
    }
    public static function updateEnquiry(Request $r): void {
        $id = (int) $r->params['id'];
        $v = Validator::make($r->body, ['status' => 'required|in:new,contacted,converted,closed', 'followup_notes' => 'max:5000']); $v->abort();
        if (!Db::val('SELECT id FROM enquiries WHERE id=?', [$id])) Response::error('Enquiry not found', 404);
        Db::update('enquiries', $id, ['status' => $v->data['status'], 'followup_notes' => $v->data['followup_notes']]);
        Response::success(null, 'Enquiry updated');
    }
    public static function deleteEnquiry(Request $r): void {
        Db::run('DELETE FROM enquiries WHERE id=?', [(int) $r->params['id']]); Response::success(null, 'Enquiry deleted');
    }
    public static function exportEnquiries(Request $r): void {
        [$w, $p] = self::enquiryQuery($r);
        self::csv('enquiries-' . date('Ymd') . '.csv', Db::all("SELECT e.created_at,e.source,e.name,e.email,e.mobile,e.destination,e.travel_date,e.travellers,e.tour_type,e.budget,e.message,e.status,e.followup_notes FROM enquiries e WHERE $w ORDER BY e.id DESC LIMIT 20000", $p));
    }
    private static function csv(string $name, array $rows): never {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
        if ($rows) fputcsv($out, array_keys($rows[0]), ',', '"', '');
        foreach ($rows as $row) {
            // neutralise spreadsheet formula injection
            fputcsv($out, array_map(fn($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") ? "'" . $v : $v, $row), ",", "\"", "");
        }
        fclose($out); exit;
    }

    /* ---------- admin users ---------- */
    public static function users(Request $r): void {
        Response::success(Db::all('SELECT a.id,a.name,a.email,a.is_active,a.last_login_at,a.created_at,a.role_id,r.name AS role FROM admins a JOIN admin_roles r ON r.id=a.role_id ORDER BY a.id'),
            'Request completed successfully', 200, ['total' => (int) Db::val('SELECT COUNT(*) FROM admins'), 'page' => 1, 'pages' => 1]);
    }
    public static function user(Request $r): void {
        $u = Db::one('SELECT id,name,email,role_id,is_active FROM admins WHERE id=?', [(int) $r->params['id']]);
        $u ? Response::success($u) : Response::error('User not found', 404);
    }
    private static function userRules(bool $create): array {
        return ['name' => 'required|max:120', 'email' => 'required|email|max:190', 'role_id' => 'required|int'];
    }
    public static function createUser(Request $r): void {
        $v = Validator::make($r->body, self::userRules(true)); $v->abort(); $d = $v->data;
        $pw = (string) ($r->body['password'] ?? '');
        if (strlen($pw) < 10) Response::error('Please correct the highlighted fields.', 422, ['password' => 'Password must be at least 10 characters.']);
        if (!Db::val('SELECT id FROM admin_roles WHERE id=?', [$d['role_id']])) Response::error('Invalid role', 422, ['role_id' => 'Invalid role.']);
        if (Db::val('SELECT id FROM admins WHERE email=?', [strtolower($d['email'])])) Response::error('Please correct the highlighted fields.', 422, ['email' => 'This email is already in use.']);
        $id = Db::insert('admins', ['name' => $d['name'], 'email' => strtolower($d['email']), 'role_id' => $d['role_id'], 'password_hash' => password_hash($pw, PASSWORD_DEFAULT), 'is_active' => !empty($r->body['is_active']) ? 1 : 0]);
        Response::success(['id' => $id], 'User created', 201);
    }
    public static function updateUser(Request $r): void {
        $id = (int) $r->params['id'];
        $v = Validator::make($r->body, self::userRules(false)); $v->abort(); $d = $v->data;
        $cur = Db::one('SELECT a.*, r.slug AS role FROM admins a JOIN admin_roles r ON r.id=a.role_id WHERE a.id=?', [$id]);
        if (!$cur) Response::error('User not found', 404);
        if (Db::val('SELECT id FROM admins WHERE email=? AND id<>?', [strtolower($d['email']), $id])) Response::error('Please correct the highlighted fields.', 422, ['email' => 'This email is already in use.']);
        $active = !empty($r->body['is_active']) ? 1 : 0;
        $newRole = Db::val('SELECT slug FROM admin_roles WHERE id=?', [$d['role_id']]);
        if (!$newRole) Response::error('Invalid role', 422);
        if ($cur['role'] === 'super_admin' && ($newRole !== 'super_admin' || !$active) && self::activeSupers() <= 1) Response::error('There must be at least one active Super Admin.', 409);
        $upd = ['name' => $d['name'], 'email' => strtolower($d['email']), 'role_id' => $d['role_id'], 'is_active' => $active];
        if (($pw = (string) ($r->body['password'] ?? '')) !== '') {
            if (strlen($pw) < 10) Response::error('Please correct the highlighted fields.', 422, ['password' => 'Password must be at least 10 characters.']);
            $upd['password_hash'] = password_hash($pw, PASSWORD_DEFAULT);
        }
        Db::update('admins', $id, $upd);
        Response::success(null, 'User updated');
    }
    public static function deleteUser(Request $r): void {
        $id = (int) $r->params['id']; $me = Auth::user();
        if ($id === (int) $me['id']) Response::error('You cannot delete your own account.', 409);
        $cur = Db::one('SELECT a.id, r.slug AS role FROM admins a JOIN admin_roles r ON r.id=a.role_id WHERE a.id=?', [$id]);
        if (!$cur) Response::error('User not found', 404);
        if ($cur['role'] === 'super_admin' && self::activeSupers() <= 1) Response::error('There must be at least one active Super Admin.', 409);
        Db::run('DELETE FROM admins WHERE id=?', [$id]);
        Response::success(null, 'User deleted');
    }
    private static function activeSupers(): int {
        return (int) Db::val("SELECT COUNT(*) FROM admins a JOIN admin_roles r ON r.id=a.role_id WHERE r.slug='super_admin' AND a.is_active=1");
    }
}
