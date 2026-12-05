<?php
require __DIR__ . '/config/app.php';
header('Content-Type: text/plain; charset=utf-8');
$base = rtrim((string) env('APP_URL', ''), '/') . rtrim((string) env('APP_BASE', ''), '/');
echo "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\nDisallow: /booking\nDisallow: /booking-confirmation\n\nSitemap: $base/sitemap.xml\n";
