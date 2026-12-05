</main>
<?php
$logo = setting('logo', 'assets/logo/logo-trimmed.png');
$footDest = DestinationModel::list(['featured' => 1, 'limit' => 6]);
$wa = whatsapp_link('Hello Yatrawin, I would like to plan a trip.');
$services = ['Group Tours', 'Customized Itineraries', 'Adventure Tours', 'Luxury Holidays', 'Hotel Booking', 'Local Sightseeing'];
?>
<footer class="site-footer">
  <div class="container foot-hero">
    <p class="foot-hero__pill">Comfort | Luxury | Peace</p>
    <a class="foot-hero__big" href="<?= e(url('contact?custom=1')) ?>">Let's plan your next journey <span class="foot-hero__go"><?= icon('arrow') ?></span></a>
    <ul class="foot-hero__menu"><li><a href="<?= e(url()) ?>">Home</a></li><li><a href="<?= e(url('about')) ?>">About</a></li><li><a href="<?= e(url('destinations')) ?>">Destinations</a></li><li><a href="<?= e(url('tours')) ?>">Packages</a></li><li><a href="<?= e(url('contact')) ?>">Contact</a></li></ul>
  </div>
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="footer-logo" href="<?= e(url()) ?>"><img src="<?= e(img($logo)) ?>" alt="<?= e(setting('site_name', 'Yatrawin')) ?>" width="122" height="44" loading="lazy"></a>
      <p class="footer-tag"><?= e(setting('tagline')) ?></p>
      <p><?= e(setting('footer_description')) ?></p>
      <div class="social">
        <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Yatrawin on Instagram"><?= icon('instagram') ?></a><?php endif; ?>
        <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><?php endif; ?>
        <?php if (setting('youtube')): ?><a href="<?= e(setting('youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube"><?= icon('youtube') ?></a><?php endif; ?>
        <?php if ($wa): ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a><?php endif; ?>
      </div>
    </div>
    <div><h3>Quick Links</h3><ul>
      <li><a href="<?= e(url()) ?>">Home</a></li><li><a href="<?= e(url('about')) ?>">About Us</a></li><li><a href="<?= e(url('tours')) ?>">Tours &amp; Packages</a></li>
      <li><a href="<?= e(url('group-tours')) ?>">Group Tours</a></li><li><a href="<?= e(url('destinations')) ?>">Destinations</a></li><li><a href="<?= e(url('blog')) ?>">Travel Journal</a></li>
      <li><a href="<?= e(url('contact')) ?>">Contact Us</a></li><li><a href="<?= e(url('faqs')) ?>">FAQs</a></li></ul></div>
    <div><h3>Our Services</h3><ul>
      <?php foreach ($services as $s): ?><li><a href="<?= e(url('contact?type=' . rawurlencode($s))) ?>"><?= e($s) ?></a></li><?php endforeach; ?></ul>
      <h3 class="mt">Popular Destinations</h3><ul>
      <?php foreach ($footDest as $d): ?><li><a href="<?= e(url('destinations/' . $d['slug'])) ?>"><?= e($d['name']) ?></a></li><?php endforeach; ?></ul></div>
    <div><h3>Get in Touch</h3><ul class="contact-list">
      <?php if (setting('phone')): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li><?php endif; ?>
      <?php if (setting('contact_email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
      <?php if (setting('address')): ?><li><?= icon('pin') ?><span><?= e(setting('address')) ?></span></li><?php endif; ?>
      <li><?= icon('globe') ?><a href="https://www.yatrawin.com" rel="noopener">www.yatrawin.com</a></li>
      <?php if (setting('instagram')): ?><li><?= icon('instagram') ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">@yatrawin</a></li><?php endif; ?></ul>
      <a class="btn btn--primary btn--sm mt" href="<?= e(url('contact')) ?>">Send an Enquiry</a></div>
  </div>
  <div class="container footer-bottom">
    <p><?= e(setting('copyright', '© ' . date('Y') . ' Yatrawin. All Rights Reserved.')) ?></p>
    <ul><li><a href="<?= e(url('legal/privacy-policy')) ?>">Privacy Policy</a></li><li><a href="<?= e(url('legal/terms-and-conditions')) ?>">Terms &amp; Conditions</a></li><li><a href="<?= e(url('legal/cancellation-refund-policy')) ?>">Cancellation &amp; Refund Policy</a></li><li><a href="<?= e(url('legal/image-credits')) ?>">Image Credits</a></li></ul>
  </div>
</footer>
<?php if ($wa): ?><a class="wa-float" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= icon('whatsapp') ?></a><?php endif; ?>
<button class="to-top" id="toTop" aria-label="Back to top"><?= icon('arrow-up') ?></button>
<div class="toasts" id="toasts" role="status" aria-live="polite"></div>
<script>window.YW = <?= json_encode(['base' => app('base'), 'apiBase' => app('base') . '/api/v1', 'csrf' => Auth::csrfToken(), 'whatsapp' => preg_replace('/\D/', '', setting('whatsapp'))], JSON_HEX_TAG) ?>;</script>
<script src="<?= e(asset('assets/js/core.js')) ?>"></script>
<script src="<?= e(asset('assets/js/components.js')) ?>"></script>
<script src="<?= e(asset('assets/js/pages.js')) ?>"></script>
</body>
</html>
