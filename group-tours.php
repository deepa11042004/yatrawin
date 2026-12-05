<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Group Tours', null]];
$meta = page_meta(['page' => 'group', 'title' => 'Group Tour Packages in India & Abroad | Yatrawin',
    'description' => 'Join exciting group tours with Yatrawin. Explore beautiful destinations, meet fellow travellers, and enjoy unforgettable group travel experiences.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner('Travel Together. Explore Together.', 'Great journeys are better when shared. Join fellow travellers on thoughtfully planned group departures.', 'assets/images/photos/couple-hiking.webp', $crumbs, 'Group Tours');
$why = [['users', 'Meet New People', 'Connect with fellow travellers who share your passion for exploration.'], ['mountain', 'Explore Beautiful Destinations', 'Discover mountains, beaches, cities, and incredible holiday destinations.'],
    ['route', 'Enjoy Organized Travel', 'Experience thoughtfully planned itineraries and coordinated travel arrangements.'], ['sparkle', 'Share Memorable Experiences', 'Enjoy sightseeing, adventures, and special moments together.'], ['heart', 'Travel with Comfort', 'Explore accommodation and travel arrangements designed around your selected package.']];
?>
<section class="section"><div class="container">
  <div class="section-head section-head--center"><p class="eyebrow">Great Journeys Are Better When Shared</p><h2>Why Join Our Group Tours?</h2><p class="lead">Whether you're travelling solo, with friends, or with family, discover the joy of exploring new places together.</p></div>
  <div class="features"><?php foreach ($why as [$ic, $t, $d]): ?><article class="feature reveal"><?= icon($ic) ?><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article><?php endforeach; ?></div>
</div></section>
<section class="section section--tint" id="departures"><div class="container">
  <div class="section-head"><p class="eyebrow">Upcoming Group Tours</p><h2>Upcoming Group Departures</h2><p class="lead">Discover our upcoming group departures and find your next travel experience.</p></div>
  <div class="dep-cards" id="depList"><div class="loader"></div></div></div></section>
<section class="section"><div class="container"><div class="split">
  <div class="reveal"><p class="eyebrow">Who Can Join?</p><h2>Everyone is welcome</h2>
    <ul class="tags"><?php foreach (['Solo travellers', 'Friends and travel groups', 'Couples', 'Families', 'Adventure enthusiasts', 'Anyone who loves exploring new places'] as $w): ?><li><?= icon('check') ?><?= e($w) ?></li><?php endforeach; ?></ul>
    <p class="mt lead">Don't just visit a destination. Experience it, share it, and make memories with fellow travellers.</p></div>
  <div class="card reveal" id="groupEnquiry"><h2 style="font-size:1.7rem">Group Enquiry</h2><p class="form-note">Tell us about your group and our team will get back to you.</p>
    <form id="groupForm" novalidate><div class="alert" role="alert"></div><input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="form-grid">
        <div class="field"><label for="g-name">Full name <span class="req">*</span></label><input id="g-name" name="name" required maxlength="120" autocomplete="name"><span class="err"></span></div>
        <div class="field"><label for="g-mobile">Mobile <span class="req">*</span></label><input id="g-mobile" name="mobile" data-type="mobile" required inputmode="tel" autocomplete="tel"><span class="err"></span></div>
        <div class="field"><label for="g-email">Email</label><input id="g-email" name="email" type="email" maxlength="190" autocomplete="email"><span class="err"></span></div>
        <div class="field"><label for="g-trav">Group size</label><input id="g-trav" name="travellers" type="number" min="1" max="500"><span class="err"></span></div>
        <div class="field"><label for="g-dest">Preferred destination</label><input id="g-dest" name="destination" maxlength="120"><span class="err"></span></div>
        <div class="field"><label for="g-date">Preferred date</label><input id="g-date" name="travel_date" type="date"><span class="err"></span></div>
        <div class="field full"><label for="g-msg">Message</label><textarea id="g-msg" name="message" maxlength="3000"></textarea><span class="err"></span></div>
      </div><p><button class="btn btn--primary" type="submit">Send Group Enquiry</button></p></form></div>
</div></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
