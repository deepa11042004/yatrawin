<?php
/** Rendered by legal.php for /legal/image-credits */
$credits = require __DIR__ . '/image-credits.php';
$crumbs = [['Image Credits', null]];
$meta = page_meta(['page' => 'legal', 'title' => 'Image Credits | Yatrawin', 'description' => 'Credits and licences for third-party photographs used on the Yatrawin website.', 'canonical' => abs_url('legal/image-credits'), 'breadcrumbs' => $crumbs]);
include __DIR__ . '/header.php';
page_banner('Image Credits', 'Photographs used on this website that come from third-party sources.', 'assets/images/photos/wide-trekker.webp', $crumbs, 'Legal');
?>
<section class="section"><div class="container prose">
  <p>Some destination photographs on this website are shared by their authors on Wikimedia Commons under Creative Commons licences. We thank the photographers. Other imagery on the site is used under a commercial template licence.</p>
  <ul>
  <?php foreach ($credits as [$file, $desc, $title, $author, $lic, $src]): ?>
    <li><strong><?= e($desc) ?></strong> – “<?= e($title) ?>” by <?= e($author) ?>, licensed
      <?= e($lic) ?> (<a href="<?= e($src) ?>" target="_blank" rel="noopener nofollow">source</a>). Resized and converted to WebP.</li>
  <?php endforeach; ?>
  </ul>
  <p class="form-note">Licence texts: <a href="https://creativecommons.org/licenses/by/2.0/" rel="noopener nofollow" target="_blank">CC BY 2.0</a>, <a href="https://creativecommons.org/licenses/by-sa/4.0/" rel="noopener nofollow" target="_blank">CC BY-SA 4.0</a>, <a href="https://creativecommons.org/publicdomain/zero/1.0/" rel="noopener nofollow" target="_blank">CC0 1.0</a>.</p>
</div></section>
<?php include __DIR__ . '/footer.php'; ?>
