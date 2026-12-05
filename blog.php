<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Travel Journal', null]];
$meta = page_meta(['page' => 'blog', 'title' => 'Travel Journal – Guides & Stories | Yatrawin', 'description' => 'Travel guides, tips and stories from Yatrawin to help you plan your next holiday.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner('Travel Journal', 'Guides, tips and stories to inspire your next journey.', 'assets/images/photos/viewpoint.webp', $crumbs, 'Blog');
?>
<section class="section"><div class="container"><div class="grid grid--3" id="blogGrid"><div class="loader"></div></div><div class="pagination" id="blogPager"></div></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
