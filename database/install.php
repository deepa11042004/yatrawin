<?php
// Usage: php database/install.php [--admin-email=you@example.com] [--no-seed]
// Creates the database, imports schema.sql + seed.sql and creates the first Super Admin.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/config/app.php';
$c = require dirname(__DIR__) . '/config/database.php';

$opts = getopt('', ['admin-email::', 'admin-password::', 'no-seed']);
$email = $opts['admin-email'] ?? 'admin@yatrawin.local';

$pdo = new PDO("mysql:host={$c['host']};port={$c['port']};charset=utf8mb4", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$c['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$c['name']}`");

function run_sql_file(PDO $pdo, string $file): void {
    $sql = file_get_contents($file);
    $sql = preg_replace('/^--.*$/m', '', $sql);
    // Split on semicolons that end a line (statements contain no semicolons inside string literals).
    foreach (preg_split('/;\s*[\r\n]+/', $sql) as $stmt) {
        $stmt = trim($stmt);
        if ($stmt !== '') $pdo->exec($stmt);
    }
}
run_sql_file($pdo, __DIR__ . '/schema.sql');
echo "Schema imported.\n";
if (!isset($opts['no-seed'])) { run_sql_file($pdo, __DIR__ . '/seed.sql'); echo "Seed data imported.\n"; }

$password = $opts['admin-password'] ?? bin2hex(random_bytes(6)) . 'A!';
$pdo->prepare("INSERT INTO admins (role_id,name,email,password_hash) VALUES (1,'Administrator',?,?)")
    ->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
echo "\nSuper Admin created.\n  Email:    $email\n  Password: $password\nChange this password after first login.\n";
