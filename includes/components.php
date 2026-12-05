<?php
/** Server-rendered card partials (mirrors assets/js/components.js). */
function tour_card(array $t): string {
    $price = $t['starting_price'] !== null ? '<span class="price-from">From</span><strong>' . e(money($t['starting_price'])) . '</strong><span class="price-pp">/ person</span>' : '<strong class="price-req">Price on request</strong>';
    $dep = !empty($t['next_departure']) ? fdate($t['next_departure']) : 'Dates to be announced';
    $href = url('tours/' . $t['slug']);
    return '<article class="tour-card reveal"><a class="tour-card__media" href="' . e($href) . '"><img src="' . e(img($t['cover_image'])) . '" alt="' . e($t['title'] . ' – ' . $t['destination']) . '" loading="lazy" width="800" height="600">'
        . '<span class="badge">' . e($t['category']) . '</span></a><div class="tour-card__body"><p class="tour-card__dest">' . icon('pin') . e($t['destination']) . '</p>'
        . '<h3><a href="' . e($href) . '">' . e($t['title']) . '</a></h3><ul class="tour-card__meta"><li>' . icon('clock') . e(duration($t)) . '</li><li>' . icon('calendar') . e($dep) . '</li></ul>'
        . '<div class="tour-card__foot"><div class="price">' . $price . '</div><div class="tour-card__actions"><a class="btn btn--ghost btn--sm" href="' . e($href) . '">View Details</a>'
        . '<a class="btn btn--primary btn--sm" href="' . e(url('booking?tour=' . $t['slug'])) . '">Book Now</a></div></div></div></article>';
}
function destination_card(array $d): string {
    $href = url('destinations/' . $d['slug']);
    return '<a class="dest-card reveal" href="' . e($href) . '"><div class="dest-card__img"><img src="' . e(img($d['card_image'])) . '" alt="' . e($d['name'] . ', ' . ($d['state'] ?: $d['country'])) . '" loading="lazy" width="800" height="560"></div>'
        . '<div class="dest-card__body"><span class="dest-card__loc">' . icon('pin') . e($d['state'] ?: $d['country']) . '</span><h3>' . e($d['name']) . '</h3><p>' . e($d['short_description']) . '</p></div>'
        . '<span class="dest-card__go" aria-hidden="true">' . icon('arrow') . '</span></a>';
}
function breadcrumb_html(array $items): string {
    if (!$items) return '';
    $h = '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="' . e(url()) . '">Home</a></li>';
    $n = count($items);
    foreach ($items as $i => [$label, $href]) {
        $h .= '<li' . ($i === $n - 1 ? ' aria-current="page"' : '') . '>' . ($href && $i < $n - 1 ? '<a href="' . e($href) . '">' . e($label) . '</a>' : e($label)) . '</li>';
    }
    return $h . '</ol></nav>';
}
function breadcrumb_ld(array $items): array {
    $list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url()]];
    foreach ($items as $i => [$label, $href]) $list[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $label] + ($href ? ['item' => app('url') . $href] : []);
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}
/** Inner-page hero banner. */
function page_banner(string $title, string $lead = '', string $image = 'assets/images/photos/wide-trekker.webp', array $crumbs = [], string $eyebrow = ''): void {
    echo '<section class="page-banner" style="--banner:url(\'' . e(img($image)) . '\')"><div class="container page-banner__inner">'
        . breadcrumb_html($crumbs) . ($eyebrow ? '<p class="eyebrow eyebrow--light">' . e($eyebrow) . '</p>' : '') . '<h1>' . e($title) . '</h1>'
        . ($lead ? '<p class="lead">' . e($lead) . '</p>' : '') . '</div></section>';
}
