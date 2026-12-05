<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$d = $slug ? DestinationModel::find($slug) : null;
if (!$d) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$crumbs = [['Destinations', url('destinations')], [$d['name'], null]];
$hero = $d['hero_image'] ?: $d['card_image'];
$meta = page_meta(['page' => 'destination-details', 'nav' => 'destinations', 'title' => $d['seo_title'] ?: $d['name'] . ' Tour Packages | Yatrawin', 'description' => $d['meta_description'] ?: $d['short_description'],
    'canonical' => abs_url('destinations/' . $d['slug']), 'image' => abs_url($hero), 'breadcrumbs' => $crumbs,
    'jsonld' => [['@context' => 'https://schema.org', '@type' => 'TouristDestination', 'name' => $d['name'], 'description' => $d['short_description'], 'url' => abs_url('destinations/' . $d['slug']), 'image' => img($hero)]]]);
include __DIR__ . '/includes/header.php';
?>
<section class="dest-hero" style="--hero:url('<?= e(img($hero)) ?>')"><div class="container"><?= breadcrumb_html($crumbs) ?><p class="eyebrow eyebrow--light"><?= e($d['state'] ? $d['state'] . ', ' . $d['country'] : $d['country']) ?></p><h1><?= e($d['name']) ?></h1><p class="lead"><?= e($d['short_description']) ?></p></div></section>

<section class="section"><div class="container split">
  <div class="reveal"><p class="eyebrow">About <?= e($d['name']) ?></p><h2><?= e($d['name']) ?> at a glance</h2>
    <?php if ($d['introduction']): ?><p class="lead"><?= nl2br(e($d['introduction'])) ?></p><?php endif; ?>
    <?php if ($d['about']): ?><p><?= nl2br(e($d['about'])) ?></p><?php endif; ?>
    <a class="btn btn--primary" href="<?= e(url('contact?custom=1&destination=' . rawurlencode($d['name']))) ?>">Plan a Trip to <?= e($d['name']) ?></a></div>
  <div class="reveal"><div class="info-card"><h3><?= icon('sun') ?> Best time to visit</h3><p style="margin:0"><?= e($d['best_time_to_visit'] ?: 'Contact us for the best season to travel.') ?></p></div>
    <?php if ($d['travel_information']): ?><div class="info-card" style="margin-top:18px"><h3><?= icon('compass') ?> Travel information</h3><p style="margin:0"><?= nl2br(e($d['travel_information'])) ?></p></div><?php endif; ?></div>
</div></section>

<?php if ($d['attractions'] || $d['things_to_do']): ?><section class="section section--tint"><div class="container"><div class="info-grid">
  <?php if ($d['attractions']): ?><div class="info-card reveal"><h3><?= icon('pin') ?> Popular attractions</h3><ul><?php foreach ($d['attractions'] as $a): ?><li><strong><?= e($a['title']) ?></strong><?php if ($a['description']): ?><span><?= e($a['description']) ?></span><?php endif; ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?php if ($d['things_to_do']): ?><div class="info-card reveal"><h3><?= icon('sparkle') ?> Things to do</h3><ul><?php foreach ($d['things_to_do'] as $a): ?><li><strong><?= e($a['title']) ?></strong><?php if ($a['description']): ?><span><?= e($a['description']) ?></span><?php endif; ?></li><?php endforeach; ?></ul></div><?php endif; ?>
</div></div></section><?php endif; ?>

<?php if (count($d['images']) > 0): ?><section class="section"><div class="container"><div class="section-head"><p class="eyebrow">Gallery</p><h2><?= e($d['name']) ?> in pictures</h2></div>
  <div class="masonry" data-lightbox><?php foreach ($d['images'] as $im): ?><figure class="reveal" data-lb="<?= e(img($im['image'])) ?>"><img src="<?= e(img($im['image'])) ?>" alt="<?= e($im['alt_text'] ?: $d['name'] . ' photo') ?>" loading="lazy" width="600" height="450"></figure><?php endforeach; ?></div></div></section><?php endif; ?>

<section class="section section--tint"><div class="container"><div class="section-head"><p class="eyebrow">Tour Packages</p><h2>Tours in <?= e($d['name']) ?></h2></div>
  <?php if ($d['tours']): ?><div class="grid grid--3"><?php foreach ($d['tours'] as $t) echo tour_card($t); ?></div>
  <?php else: ?><div class="empty"><h3>No packages listed yet</h3><p>We can still plan a trip to <?= e($d['name']) ?> for you.</p><a class="btn btn--primary" href="<?= e(url('contact?custom=1&destination=' . rawurlencode($d['name']))) ?>">Request a Customized Tour</a></div><?php endif; ?></div></section>

<?php if ($d['faqs']): ?><section class="section"><div class="container" style="max-width:900px"><div class="section-head section-head--center"><p class="eyebrow">FAQs</p><h2>About travelling to <?= e($d['name']) ?></h2></div><div class="accordion">
  <?php foreach ($d['faqs'] as $f): ?><div class="acc-item"><button class="acc-btn" aria-expanded="false"><?= e($f['question']) ?><?= icon('plus') ?></button><div class="acc-panel"><div class="acc-panel__in"><?= nl2br(e($f['answer'])) ?></div></div></div><?php endforeach; ?></div></div></section><?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
