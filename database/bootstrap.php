<?php
// First-run database setup for container deployments (called by docker/entrypoint.sh).
// SAFE: does nothing if the `admins` table already exists, so it never touches live data.
// Requires ADMIN_EMAIL and ADMIN_PASSWORD (>= 10 chars) environment variables to create the first Super Admin.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/config/app.php';
$c = require dirname(__DIR__) . '/config/database.php';
$log = fn(string $m) => fwrite(STDOUT, "[bootstrap] $m\n");

$pdo = null;
for ($i = 1; $i <= 20 && !$pdo; $i++) {   // wait for the database to accept connections
    try {
        $pdo = new PDO("mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch (Throwable $e) { $log("database not ready (attempt $i): " . $e->getMessage()); sleep(3); }
}
if (!$pdo) { $log('could not connect to the database; skipping setup'); exit(0); }

if ($pdo->query("SHOW TABLES LIKE 'admins'")->fetchColumn()) { $log('database already initialised; nothing to do'); exit(0); }

$email = getenv('ADMIN_EMAIL') ?: ''; $pass = getenv('ADMIN_PASSWORD') ?: '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 10) {
    $log('database is empty but ADMIN_EMAIL / ADMIN_PASSWORD (min 10 chars) are not set; skipping setup. Set them and redeploy.');
    exit(0);
}
function run_sql_file(PDO $pdo, string $file): void {
    $sql = preg_replace('/^--.*$/m', '', file_get_contents($file));
    foreach (preg_split('/;\s*[\r\n]+/', $sql) as $stmt) { $stmt = trim($stmt); if ($stmt !== '') $pdo->exec($stmt); }
}
run_sql_file($pdo, __DIR__ . '/schema.sql'); $log('schema imported');
if (getenv('SEED_DEMO_DATA') !== '0') { run_sql_file($pdo, __DIR__ . '/seed.sql'); $log('seed data imported'); }
$pdo->prepare("INSERT INTO admins (role_id,name,email,password_hash) VALUES (1,'Administrator',?,?)")->execute([strtolower($email), password_hash($pass, PASSWORD_DEFAULT)]);
$log("Super Admin created for $email");
