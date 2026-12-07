<?php
/** @var array $meta page_meta() result */
$logo = setting('logo', 'assets/logo/logo-trimmed.png');
$favicon = setting('favicon', 'assets/logo/favicon.png');
$wa = whatsapp_link('Hello Yatrawin, I would like to plan a trip.');
$nav = [['Home', '', 'home'], ['About Us', 'about', 'about'], ['Tours & Packages', 'tours', 'tours'], ['Group Tours', 'group-tours', 'group'], ['Destinations', 'destinations', 'destinations'], ['Contact Us', 'contact', 'contact']];
$ld = [[
    '@context' => 'https://schema.org', '@type' => 'TravelAgency', 'name' => setting('site_name', 'Yatrawin'), 'url' => abs_url(), 'logo' => abs_url($logo),
    'description' => setting('seo_description'), 'slogan' => setting('tagline'),
    'sameAs' => array_values(array_filter([setting('instagram'), setting('facebook'), setting('youtube')])),
] + (setting('phone') ? ['telephone' => setting('phone')] : []) + (setting('contact_email') ? ['email' => setting('contact_email')] : [])];
if ($meta['breadcrumbs']) $ld[] = breadcrumb_ld($meta['breadcrumbs']);
$ld = array_merge($ld, $meta['jsonld']);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<meta name="robots" content="<?= e($meta['robots']) ?>">
<link rel="canonical" href="<?= e($meta['canonical']) ?>">
<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:site_name" content="<?= e(setting('site_name', 'Yatrawin')) ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($meta['canonical']) ?>">
<meta property="og:image" content="<?= e($meta['image']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['title']) ?>">
<meta name="twitter:description" content="<?= e($meta['description']) ?>">
<meta name="twitter:image" content="<?= e($meta['image']) ?>">
<meta name="theme-color" content="#123D75">
<link rel="icon" href="<?= e(img($favicon)) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="<?= e(asset('assets/css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/components.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/pages.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/theme.css')) ?>">
<?php foreach ($ld as $block): ?><script type="application/ld+json"><?= json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body data-page="<?= e($meta['page']) ?>">
<?php include __DIR__ . '/icons.php'; ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="siteHeader">
  <div class="container site-header__bar">
    <a class="brand" href="<?= e(url()) ?>" aria-label="<?= e(setting('site_name', 'Yatrawin')) ?> home"><img src="<?= e(asset('assets/logo/logo-white.png')) ?>" alt="<?= e(setting('site_name', 'Yatrawin')) ?>" width="520" height="127"></a>
    <nav class="nav" id="primaryNav" aria-label="Primary">
      <ul>
        <?php foreach ($nav as [$label, $path, $key]): ?>
        <li><a href="<?= e(url($path)) ?>" <?= ($meta['nav'] ?? $meta['page']) === $key ? 'class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn--light btn--arrow nav__cta" href="<?= e(url('booking')) ?>">Book Now</a>
    </nav>
    <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="primaryNav"><span></span><span></span><span></span></button>
  </div>
</header>
<main id="main">
