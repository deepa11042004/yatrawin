<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['FAQs', null]];
$labels = ['general' => 'General Questions', 'tour-packages' => 'Tour Packages', 'group-tours' => 'Group Tours', 'booking' => 'Booking', 'payments' => 'Payments', 'cancellation-refunds' => 'Cancellation & Refunds', 'travel-information' => 'Travel Information'];
$rows = Db::all('SELECT category, question, answer FROM faqs WHERE is_active=1 AND tour_id IS NULL AND destination_id IS NULL ORDER BY sort_order, id');
$groups = []; foreach ($rows as $r) $groups[$r['category']][] = $r;
$ld = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($r) => ['@type' => 'Question', 'name' => $r['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $r['answer']]], $rows)];
$meta = page_meta(['page' => 'faqs', 'title' => 'Frequently Asked Questions | Yatrawin Travel', 'description' => 'Answers to common questions about Yatrawin tours, bookings, payments, cancellations and travel information.', 'breadcrumbs' => $crumbs, 'jsonld' => $rows ? [$ld] : []]);
include __DIR__ . '/includes/header.php';
page_banner('Find Answers to Common Questions', 'Booking, payments, cancellations and travel – everything you may want to know before your journey.', 'assets/images/photos/wide-trekker.webp', $crumbs, 'FAQs');
?>
<section class="section"><div class="container faq-layout">
  <nav class="faq-nav" aria-label="FAQ categories"><?php foreach ($labels as $k => $l) if (!empty($groups[$k])): ?><a href="#<?= e($k) ?>"><?= e($l) ?></a><?php endif; ?></nav>
  <div><?php foreach ($labels as $k => $l): if (empty($groups[$k])) continue; ?>
    <div class="faq-group" id="<?= e($k) ?>"><h2><?= e($l) ?></h2><div class="accordion">
      <?php foreach ($groups[$k] as $f): ?><div class="acc-item"><button class="acc-btn" aria-expanded="false"><?= e($f['question']) ?><?= icon('plus') ?></button><div class="acc-panel"><div class="acc-panel__in"><?= nl2br(e($f['answer'])) ?></div></div></div><?php endforeach; ?></div></div>
    <?php endforeach; if (!$rows): ?><div class="empty"><h3>No FAQs yet</h3><p>Please contact us with your question.</p></div><?php endif; ?>
    <div class="card center reveal"><h2 style="font-size:1.6rem">Still Have Questions?</h2><p>We are here to help you plan your next journey. Contact Yatrawin for assistance with tours, bookings, and travel-related enquiries.</p><a class="btn btn--primary" href="<?= e(url('contact')) ?>">Contact Us</a></div></div>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
