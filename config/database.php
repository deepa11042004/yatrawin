<?php
// Database configuration. Credentials come from .env (never committed, blocked from the web).
return [
    'host' => env('DB_HOST', env('MYSQLHOST', '127.0.0.1')),
    'port' => (int) env('DB_PORT', env('MYSQLPORT', 3306)),
    'name' => env('DB_NAME', env('MYSQLDATABASE', 'yatrawin')),
    'user' => env('DB_USER', env('MYSQLUSER', 'root')),
    'pass' => env('DB_PASS', env('MYSQLPASSWORD', '')),
    'charset' => 'utf8mb4',
];
