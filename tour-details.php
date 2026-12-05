<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'] ?? ''));
$t = $slug ? TourModel::find($slug) : null;
if (!$t) { http_response_code(404); require __DIR__ . '/404.php'; exit; }

$crumbs = [['Tours & Packages', url('tours')], [$t['title'], null]];
$cover = $t['images'][0]['image'] ?? $t['cover_image'];
$ld = ['@context' => 'https://schema.org', '@type' => 'TouristTrip', 'name' => $t['title'], 'description' => $t['short_description'],
    'url' => abs_url('tours/' . $t['slug']), 'image' => img($cover), 'touristType' => $t['category'],
    'provider' => ['@type' => 'TravelAgency', 'name' => 'Yatrawin', 'url' => abs_url()],
    'itinerary' => ['@type' => 'ItemList', 'itemListElement' => array_map(fn($d) => ['@type' => 'ListItem', 'position' => (int) $d['day_number'], 'name' => $d['title']], $t['itinerary'])]];
if ($t['starting_price'] !== null) $ld['offers'] = ['@type' => 'Offer', 'price' => (string) $t['starting_price'], 'priceCurrency' => 'INR', 'availability' => 'https://schema.org/InStock', 'url' => abs_url('tours/' . $t['slug'])];
$meta = page_meta(['page' => 'tour-details', 'nav' => 'tours', 'title' => $t['seo_title'] ?: $t['title'] . ' | Yatrawin', 'description' => $t['meta_description'] ?: $t['short_description'],
    'canonical' => abs_url('tours/' . $t['slug']), 'image' => abs_url($cover), 'type' => 'article', 'breadcrumbs' => $crumbs, 'jsonld' => [$ld]]);
include __DIR__ . '/includes/header.php';
page_banner($t['title'], $t['short_description'], $cover ?: 'assets/images/photos/wide-trekker.webp', $crumbs, $t['destination'] . ' · ' . $t['category']);
$imgs = $t['images'] ?: [['image' => $t['cover_image'], 'alt_text' => $t['title']]];
$show = array_slice($imgs, 0, 3); $extra = count($imgs) - 3;
$openDeps = array_values(array_filter($t['departures'], fn($d) => $d['status'] === 'open'));
$wa = whatsapp_link('Hello Yatrawin, I would like to enquire about the tour: ' . $t['title']);
?>
<section class="section" style="padding-top:50px"><div class="container">
  <div class="gallery-hero <?= count($show) < 2 ? 'gallery-hero--one' : '' ?>" data-lightbox>
    <?php foreach ($show as $i => $im): ?>
      <figure data-lb="<?= e(img($im['image'])) ?>"><img src="<?= e(img($im['image'])) ?>" alt="<?= e($im['alt_text'] ?: $t['title'] . ' photo ' . ($i + 1)) ?>" <?= $i ? 'loading="lazy"' : 'fetchpriority="high"' ?> width="1000" height="700">
      <?php if ($i === 2 && $extra > 0): ?><span class="more">+<?= $extra ?> more photos</span><?php endif; ?></figure>
    <?php endforeach; ?>
    <?php foreach (array_slice($imgs, 3) as $im): ?><figure data-lb="<?= e(img($im['image'])) ?>" hidden><img src="<?= e(img($im['image'])) ?>" alt="<?= e($im['alt_text'] ?: $t['title']) ?>" loading="lazy" width="1000" height="700"></figure><?php endforeach; ?>
  </div>

  <div class="detail">
    <div class="detail__main">
      <section id="overview"><h2>Tour Overview</h2>
        <p class="lead"><?= nl2br(e($t['overview'] ?: $t['short_description'])) ?></p>
        <div class="facts">
          <div class="fact"><small>Destination</small><strong><?= e($t['destination']) ?></strong></div>
          <div class="fact"><small>Duration</small><strong><?= e(duration($t)) ?></strong></div>
          <div class="fact"><small>Tour type</small><strong><?= e($t['category']) ?></strong></div>
          <div class="fact"><small>Starting price</small><strong><?= $t['starting_price'] !== null ? e(money($t['starting_price'])) . ' / person' : 'Price on request' ?></strong></div>
          <div class="fact"><small>Next departure</small><strong><?= $t['departures'] ? e(fdate($t['departures'][0]['departure_date'])) : 'To be announced' ?></strong></div>
          <div class="fact"><small>Available seats</small><strong><?= $openDeps ? (int) $t['available_seats'] : 'On request' ?></strong></div>
        </div>
        <?php if ($t['accommodation']): ?><p class="mt"><strong>Accommodation:</strong> <?= e($t['accommodation']) ?></p><?php endif; ?>
      </section>

      <?php if ($t['highlights']): ?><section id="highlights"><h2>Tour Highlights</h2><ul class="checklist checklist--hl"><?php foreach ($t['highlights'] as $h): ?><li><?= icon('check') ?><span><?= e($h) ?></span></li><?php endforeach; ?></ul></section><?php endif; ?>

      <section id="departures"><h2>Departure Dates</h2>
        <?php if ($t['departures']): ?><div class="table-wrap"><table class="dep-table"><thead><tr><th>Departure</th><th>Return</th><th>Price / person</th><th>Seats</th><th></th></tr></thead><tbody>
          <?php foreach ($t['departures'] as $d): $full = $d['status'] === 'full' || $d['available_seats'] < 1; ?>
            <tr><td><strong><?= e(fdate($d['departure_date'])) ?></strong></td><td><?= e(fdate($d['return_date'])) ?></td><td><?= e(money($d['price'])) ?></td>
            <td><?= $full ? '<span class="pill pill--bad">Sold out</span>' : '<span class="pill ' . ($d['available_seats'] <= 5 ? 'pill--warn' : '') . '">' . (int) $d['available_seats'] . ' left</span>' ?></td>
            <td><?= $full ? '' : '<a class="btn btn--primary btn--sm" href="' . e(url('booking?tour=' . $t['slug'] . '&departure=' . $d['id'])) . '">Book</a>' ?></td></tr>
          <?php endforeach; ?></tbody></table></div>
        <?php else: ?><div class="notice">No fixed departure dates are listed for this tour yet. Send us an enquiry with your preferred dates and our team will let you know what is possible.</div><?php endif; ?>
      </section>

      <?php if ($t['itinerary']): ?><section id="itinerary"><h2>Day-wise Itinerary</h2><div class="timeline">
        <?php foreach ($t['itinerary'] as $d): ?><div class="day"><div class="day__no"><span>Day<b><?= (int) $d['day_number'] ?></b></span></div><div class="day__body"><h3><?= e($d['title']) ?></h3><p><?= nl2br(e($d['description'])) ?></p></div></div><?php endforeach; ?></div></section><?php endif; ?>

      <?php if ($t['inclusions'] || $t['exclusions']): ?><section id="inclusions"><div class="two-col">
        <div><h2>What's Included?</h2><ul class="checklist"><?php foreach ($t['inclusions'] as $x): ?><li><?= icon('check') ?><span><?= e($x) ?></span></li><?php endforeach; ?></ul></div>
        <div><h2>What's Excluded?</h2><ul class="checklist checklist--x"><?php foreach ($t['exclusions'] as $x): ?><li><?= icon('x') ?><span><?= e($x) ?></span></li><?php endforeach; ?></ul></div></div></section><?php endif; ?>

      <?php if ($t['important_info']): ?><section id="info"><h2>Important Information</h2><div class="notice"><?= nl2br(e($t['important_info'])) ?></div></section><?php endif; ?>

      <?php if ($t['faqs']): ?><section id="faqs"><h2>Frequently Asked Questions</h2><div class="accordion">
        <?php foreach ($t['faqs'] as $f): ?><div class="acc-item"><button class="acc-btn" aria-expanded="false"><?= e($f['question']) ?><?= icon('plus') ?></button><div class="acc-panel"><div class="acc-panel__in"><?= nl2br(e($f['answer'])) ?></div></div></div><?php endforeach; ?></div></section><?php endif; ?>
    </div>

    <aside class="booking-panel" aria-label="Booking enquiry">
      <div class="price"><?php if ($t['starting_price'] !== null): ?><span class="price-from">From</span><strong><?= e(money($t['starting_price'])) ?></strong><span class="price-pp">/ person</span><?php else: ?><strong class="price-req">Price on request</strong><?php endif; ?></div>
      <h2>Book this tour</h2>
      <?php if ($openDeps): ?><p class="seat-note"><?= icon('users') ?> <?= (int) $t['available_seats'] ?> seats currently available</p>
        <div class="field"><label for="depSelect">Departure date</label><select id="depSelect"><option value="">Choose a departure</option><?php foreach ($openDeps as $d): ?><option value="<?= (int) $d['id'] ?>"><?= e(fdate($d['departure_date'])) ?> – <?= e(money($d['price'])) ?> (<?= (int) $d['available_seats'] ?> left)</option><?php endforeach; ?></select></div>
      <?php endif; ?>
      <div class="field"><label for="panelAdults">Adults</label><input type="number" id="panelAdults" min="1" max="30" value="2"></div>
      <a class="btn btn--primary btn--block" id="bookLink" data-slug="<?= e($t['slug']) ?>" href="<?= e(url('booking?tour=' . $t['slug'])) ?>">Book This Tour</a>
      <?php if ($wa): ?><a class="btn btn--wa btn--block" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Enquire on WhatsApp</a><?php endif; ?>
      <h2 style="font-size:1.1rem">Or send a quick enquiry</h2>
      <form id="tourEnquiry" data-tour="<?= (int) $t['id'] ?>" novalidate>
        <div class="alert" role="alert"></div><input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="field"><label for="qe-name">Name <span class="req">*</span></label><input id="qe-name" name="name" required maxlength="120" autocomplete="name"><span class="err"></span></div>
        <div class="field"><label for="qe-mobile">Mobile <span class="req">*</span></label><input id="qe-mobile" name="mobile" data-type="mobile" required inputmode="tel" autocomplete="tel"><span class="err"></span></div>
        <div class="field"><label for="qe-msg">Message</label><textarea id="qe-msg" name="message" rows="3" maxlength="3000" style="min-height:90px"></textarea><span class="err"></span></div>
        <button class="btn btn--navy btn--block" type="submit">Send Enquiry</button>
      </form>
    </aside>
  </div>
</div></section>

<?php if ($t['related']): ?><section class="section section--tint"><div class="container"><div class="section-head"><p class="eyebrow">You may also like</p><h2>Related Tours</h2></div>
  <div class="grid grid--3"><?php foreach ($t['related'] as $r) echo tour_card($r); ?></div></div></section><?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
