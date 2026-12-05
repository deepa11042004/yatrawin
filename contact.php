<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Contact Us', null]];
$meta = page_meta(['page' => 'contact', 'title' => 'Contact Yatrawin | Plan Your Next Holiday',
    'description' => 'Get in touch with Yatrawin for group tours, customized travel itineraries, holiday packages and travel assistance.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner("Let's Plan Your Next Adventure!", "Have a destination in mind? Looking for an exciting group tour or a customized holiday package? We'd love to help you plan your next journey.", 'assets/images/photos/lake-hiker.webp', $crumbs, 'Contact Us');
$wa = whatsapp_link('Hello Yatrawin, I would like to plan a trip.');
$map = setting('address');
?>
<section class="section"><div class="container contact-layout">
  <div class="contact-cards">
    <div class="contact-card reveal"><?= icon('compass') ?><h3>Travel Enquiries</h3><p>Have questions about our tour packages, destinations, or group departures? Contact us for assistance.</p></div>
    <div class="contact-card reveal"><?= icon('route') ?><h3>Customized Travel Planning</h3><p>Tell us about your dream holiday, preferred destination, travel dates, and budget.</p></div>
    <div class="contact-card reveal"><?= icon('users') ?><h3>Group Tour Enquiries</h3><p>Interested in joining an upcoming group tour? Contact us for departure details and availability.</p></div>
    <div class="contact-card reveal"><?= icon('globe') ?><h3>Let's Stay Connected</h3>
      <p>Follow Yatrawin for travel inspiration, destination highlights and tour updates.</p>
      <ul class="contact-list" style="margin-top:12px">
        <?php if (setting('phone')): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li><?php endif; ?>
        <?php if (setting('contact_email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
        <?php if ($map): ?><li><?= icon('pin') ?><span><?= e($map) ?></span></li><?php endif; ?>
        <?php if ($wa): ?><li><?= icon('whatsapp') ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></li><?php endif; ?>
        <li><?= icon('instagram') ?><a href="<?= e(setting('instagram', 'https://www.instagram.com/yatrawin/')) ?>" target="_blank" rel="noopener">@yatrawin</a></li>
        <li><?= icon('globe') ?><a href="https://www.yatrawin.com" rel="noopener">www.yatrawin.com</a></li></ul></div>
  </div>
  <div class="card reveal"><h2 style="font-size:1.9rem">Send Us an Enquiry</h2><p class="form-note">Fill out the form below, and our team will get in touch with you.</p>
    <form id="contactForm" novalidate><div class="alert" role="alert"></div>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="form-grid">
        <div class="field"><label for="c-name">Full name <span class="req">*</span></label><input id="c-name" name="name" required maxlength="120" autocomplete="name"><span class="err"></span></div>
        <div class="field"><label for="c-email">Email address <span class="req">*</span></label><input id="c-email" name="email" type="email" required maxlength="190" autocomplete="email"><span class="err"></span></div>
        <div class="field"><label for="c-mobile">Mobile number <span class="req">*</span></label><input id="c-mobile" name="mobile" data-type="mobile" required inputmode="tel" autocomplete="tel"><span class="err"></span></div>
        <div class="field"><label for="c-dest">Destination</label><select id="c-dest" name="destination"><option value="">Select destination</option></select><span class="err"></span></div>
        <div class="field"><label for="c-date">Preferred travel date</label><input id="c-date" name="travel_date" type="date"><span class="err"></span></div>
        <div class="field"><label for="c-trav">Number of travellers</label><input id="c-trav" name="travellers" type="number" min="1" max="500"><span class="err"></span></div>
        <div class="field"><label for="c-type">Tour type</label><select id="c-type" name="tour_type"><option value="">Select tour type</option></select><span class="err"></span></div>
        <div class="field"><label for="c-budget">Estimated budget</label><input id="c-budget" name="budget" maxlength="100" placeholder="e.g. ₹25,000 per person"><span class="err"></span></div>
        <div class="field full"><label for="c-msg">Message</label><textarea id="c-msg" name="message" maxlength="3000" placeholder="Tell us about your plans…"></textarea><span class="err"></span></div>
      </div>
      <p class="form-note">By submitting you agree to be contacted about your enquiry. See our <a href="<?= e(url('legal/privacy-policy')) ?>">Privacy Policy</a>.</p>
      <p><button class="btn btn--primary" type="submit">Submit Enquiry <?= icon('arrow') ?></button></p></form></div>
</div></section>
<?php if ($map): ?><section class="section" style="padding-top:0"><div class="container"><div class="card"><h2 style="font-size:1.6rem">Find us</h2><p><?= e($map) ?></p>
  <iframe title="Map" loading="lazy" style="border:0;width:100%;height:380px;border-radius:14px" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= rawurlencode($map) ?>&output=embed"></iframe></div></div></section><?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
