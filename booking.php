<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Book Your Tour', null]];
$meta = page_meta(['page' => 'booking', 'title' => 'Book Your Tour Online | Yatrawin', 'description' => 'Choose your tour, enter traveller details and submit your booking request with Yatrawin.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner('Book Your Next Journey', 'Your dream holiday is just a few steps away. Choose your preferred tour, enter your traveller details and review your booking before you submit.', 'assets/images/photos/island-pier.webp', $crumbs, 'Booking');
?>
<section class="section section--tint"><div class="container" id="bookingApp">
  <ol class="steps" aria-label="Booking steps"><li class="step-dot is-active"><b>1</b>Tour &amp; Date</li><li class="step-dot"><b>2</b>Travellers</li><li class="step-dot"><b>3</b>Review &amp; Submit</li></ol>
  <div class="booking-layout">
    <form id="bkForm" class="card" novalidate>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div data-step="1"><h2 style="font-size:1.7rem">Step 1 – Tour Selection</h2><p class="form-note">Review your selected tour package, travel dates, duration, and price.</p>
        <div class="field"><label for="bkTour">Tour <span class="req">*</span></label><select id="bkTour"></select></div><div id="bkDepartures" style="margin-top:18px"></div>
        <div class="step-actions"><span></span><button class="btn btn--primary" type="button" data-next="1">Continue <?= icon('arrow') ?></button></div></div>
      <div data-step="2" hidden><h2 style="font-size:1.7rem">Step 2 – Traveller Information</h2><p class="form-note">Provide the details of all travellers included in the booking.</p>
        <div class="alert" role="alert"></div>
        <div class="form-grid">
          <div class="field"><label for="b-name">Lead traveller's full name <span class="req">*</span></label><input id="b-name" name="customer_name" required maxlength="120" autocomplete="name"><span class="err"></span></div>
          <div class="field"><label for="b-email">Email address <span class="req">*</span></label><input id="b-email" name="email" type="email" required maxlength="190" autocomplete="email"><span class="err"></span></div>
          <div class="field"><label for="b-mobile">Mobile number <span class="req">*</span></label><input id="b-mobile" name="mobile" data-type="mobile" required inputmode="tel" autocomplete="tel"><span class="err"></span></div>
          <div class="field"></div>
          <div class="field"><label for="b-adults">Number of adults <span class="req">*</span></label><input id="b-adults" name="adults" type="number" min="1" max="30" value="2" required><span class="err"></span></div>
          <div class="field"><label for="b-children">Number of children</label><input id="b-children" name="children" type="number" min="0" max="30" value="0"><span class="err"></span></div>
        </div>
        <h3 style="margin-top:26px">Other travellers <small class="form-note">(optional)</small></h3><div id="bkTravellers"></div>
        <div class="field"><label for="b-req">Special requirements</label><textarea id="b-req" name="special_requirements" maxlength="2000" placeholder="Dietary needs, accessibility, celebrations…"></textarea></div>
        <div class="step-actions"><button class="btn btn--ghost" type="button" data-back="2">Back</button><button class="btn btn--primary" type="button" data-next="2">Review booking <?= icon('arrow') ?></button></div></div>
      <div data-step="3" hidden><h2 style="font-size:1.7rem">Step 3 – Review &amp; Submit</h2><p class="form-note">Review your booking before you submit.</p><div id="bkReview"></div>
        <div class="notice" style="margin:20px 0">Submitting creates a booking <strong>request</strong>. No payment is taken on this website. Your booking is confirmed only after our team verifies availability and payment with you.</div>
        <div class="alert" id="bkAlert" role="alert"></div>
        <div class="step-actions"><button class="btn btn--ghost" type="button" data-back="3">Back</button><button class="btn btn--primary" type="button" id="bkSubmit">Submit Booking Request</button></div></div>
    </form>
    <aside class="card summary" aria-label="Booking summary"><h2 style="font-size:1.4rem">Booking Summary</h2><div id="bkSummary"></div></aside>
  </div></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
