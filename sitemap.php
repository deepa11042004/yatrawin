<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = [];
foreach (['', 'about', 'tours', 'group-tours', 'destinations', 'contact', 'faqs', 'blog', 'legal/privacy-policy', 'legal/terms-and-conditions', 'legal/cancellation-refund-policy', 'legal/image-credits'] as $p) $urls[] = [abs_url($p), null];
foreach (Db::all('SELECT slug, updated_at FROM destinations WHERE is_published=1') as $r) $urls[] = [abs_url('destinations/' . $r['slug']), $r['updated_at']];
foreach (Db::all("SELECT slug, updated_at FROM tours WHERE status='published'") as $r) $urls[] = [abs_url('tours/' . $r['slug']), $r['updated_at']];
foreach (Db::all("SELECT slug, updated_at FROM blogs WHERE status='published' AND published_at<=NOW()") as $r) $urls[] = [abs_url('blog/' . $r['slug']), $r['updated_at']];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $mod]) echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>' . ($mod ? '<lastmod>' . date('Y-m-d', strtotime($mod)) . '</lastmod>' : '') . "</url>\n";
echo '</urlset>';
