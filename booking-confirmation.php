<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Booking Confirmation', null]];
$meta = page_meta(['page' => 'booking-confirmation', 'title' => 'Booking Request | Yatrawin', 'robots' => 'noindex,nofollow', 'description' => 'Your Yatrawin booking request status.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner('Your Booking Request', 'Thank you for choosing Yatrawin.', 'assets/images/photos/wide-trekker.webp', $crumbs, 'Booking');
?>
<section class="section section--tint"><div class="container" style="max-width:760px">
  <div id="confirmBox"></div>
  <form id="lookupForm" class="card" novalidate><div id="confirmIntro" hidden><h2 style="font-size:1.6rem">Check your booking status</h2><p class="form-note">Enter your booking reference and the email address or mobile number used for the booking.</p></div>
    <div class="alert" role="alert"></div>
    <div class="form-grid"><div class="field"><label for="l-ref">Booking reference</label><input id="l-ref" name="reference" required placeholder="YW261204-ABC123"><span class="err"></span></div>
      <div class="field"><label for="l-contact">Email or mobile</label><input id="l-contact" name="contact" required><span class="err"></span></div></div>
    <p><button class="btn btn--navy" type="submit">Check status</button></p></form>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
