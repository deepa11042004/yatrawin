<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$all = require __DIR__ . '/includes/legal-content.php';
$page = $_GET['page'] ?? '';
if ($page === 'image-credits') { require __DIR__ . '/includes/image-credits-page.php'; exit; }
if (!isset($all[$page])) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
[$title, $intro, $sections] = $all[$page];
$crumbs = [[$title, null]];
$meta = page_meta(['page' => 'legal', 'title' => $title . ' | Yatrawin', 'description' => $intro, 'canonical' => abs_url('legal/' . $page), 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner($title, '', 'assets/images/photos/wide-trekker.webp', $crumbs, 'Legal');
?>
<section class="section"><div class="container prose">
  <p class="lead"><?= e($intro) ?></p>
  <?php foreach ($sections as $i => [$h, $t]): ?><h2><?= ($i + 1) . '. ' . e($h) ?></h2><p><?= e($t) ?></p><?php endforeach; ?>
  <?php if ($page === 'terms-and-conditions'): ?><p>Some photographs on this website are used under open licences. See <a href="<?= e(url('legal/image-credits')) ?>">photo credits</a>.</p><?php endif; ?>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
