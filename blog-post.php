<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$b = $slug ? Db::one("SELECT b.*, c.name AS category FROM blogs b LEFT JOIN blog_categories c ON c.id=b.category_id WHERE b.slug=? AND b.status='published' AND b.published_at<=NOW()", [$slug]) : null;
if (!$b) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$crumbs = [['Travel Journal', url('blog')], [$b['title'], null]];
$meta = page_meta(['page' => 'blog', 'title' => $b['seo_title'] ?: $b['title'] . ' | Yatrawin', 'description' => $b['meta_description'] ?: ($b['excerpt'] ?: mb_substr(strip_tags($b['content']), 0, 150)),
    'canonical' => abs_url('blog/' . $b['slug']), 'image' => abs_url($b['featured_image'] ?: 'assets/images/photos/viewpoint.webp'), 'type' => 'article', 'breadcrumbs' => $crumbs,
    'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $b['title'], 'datePublished' => date('c', strtotime($b['published_at'])), 'dateModified' => date('c', strtotime($b['updated_at'])),
        'image' => img($b['featured_image'], 'assets/images/photos/viewpoint.webp'), 'author' => ['@type' => 'Organization', 'name' => 'Yatrawin'], 'publisher' => ['@type' => 'Organization', 'name' => 'Yatrawin', 'logo' => ['@type' => 'ImageObject', 'url' => img(setting('logo'))]]]]]);
include __DIR__ . '/includes/header.php';
page_banner($b['title'], $b['excerpt'] ?? '', $b['featured_image'] ?: 'assets/images/photos/viewpoint.webp', $crumbs, ($b['category'] ?: 'Travel') . ' · ' . fdate($b['published_at']));
?>
<article class="section"><div class="container prose"><?= $b['content'] /* sanitised on save */ ?>
  <?php if ($b['tags']): ?><p class="mt"><?php foreach (explode(',', $b['tags']) as $tg): ?><span class="pill" style="margin-right:6px"><?= e(trim($tg)) ?></span><?php endforeach; ?></p><?php endif; ?></div></article>
<?php include __DIR__ . '/includes/footer.php'; ?>
