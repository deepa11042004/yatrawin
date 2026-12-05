<?php
// Router for PHP's built-in dev server: php -S localhost:8000 router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;
$blocked = '#^/(\.env|config/|database/|api/(core|models|controllers|routes|middleware|validators|responses)/|includes/|tools/|docs/|\.git)#';
if (preg_match($blocked, $path)) { http_response_code(403); exit('Forbidden'); }
if (preg_match('#^/uploads/.*\.(php|phtml|phar)$#i', $path)) { http_response_code(403); exit; }
if (is_file($file) && !preg_match('/\.php$/', $file)) return false;
if (str_starts_with($path, '/api/v1')) { require __DIR__ . '/api/index.php'; return true; }
if ($path !== '/' && is_file($file)) { require $file; return true; }
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) { require rtrim($file, '/') . '/index.php'; return true; }
$routes = [
    '#^/tours/([a-z0-9-]+)/?$#' => ['tour-details.php', 'slug'],
    '#^/destinations/([a-z0-9-]+)/?$#' => ['destination-details.php', 'slug'],
    '#^/blog/([a-z0-9-]+)/?$#' => ['blog-post.php', 'slug'],
    '#^/legal/([a-z0-9-]+)/?$#' => ['legal.php', 'page'],
];
foreach ($routes as $re => [$target, $param]) {
    if (preg_match($re, $path, $m)) { $_GET[$param] = $m[1]; require __DIR__ . "/$target"; return true; }
}
$clean = ['/' => 'index.php', '/about' => 'about.php', '/tours' => 'tours.php', '/group-tours' => 'group-tours.php', '/destinations' => 'destinations.php',
    '/contact' => 'contact.php', '/booking' => 'booking.php', '/faqs' => 'faqs.php', '/blog' => 'blog.php', '/booking-confirmation' => 'booking-confirmation.php',
    '/sitemap.xml' => 'sitemap.php', '/robots.txt' => 'robots.php'];
$p = rtrim($path, '/') ?: '/';
if (isset($clean[$p])) { require __DIR__ . '/' . $clean[$p]; return true; }
http_response_code(404); require __DIR__ . '/404.php'; return true;
