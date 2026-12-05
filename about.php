<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['About Us', null]];
$meta = page_meta(['page' => 'about', 'title' => 'About Yatrawin | Your Travel & Holiday Partner',
    'description' => 'Learn about Yatrawin, a travel company offering group tours, customized itineraries, adventure holidays and memorable travel experiences.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner("More Than Travel. It's About the Experience.", 'Discovering new places, meeting new people and creating memories that stay with you long after the journey ends.', 'assets/images/photos/alpine-trekker.webp', $crumbs, 'About Us');
$diff = [['sparkle', 'Experience-Focused Travel', 'We believe every trip should offer something memorable beyond just visiting a destination.'], ['users', 'Group Travel Experiences', 'We bring people together through exciting group journeys and shared adventures.'],
    ['heart', 'Comfort & Convenience', 'We aim to make your travel experience convenient through thoughtful planning and accommodation assistance.'], ['route', 'Personalized Journeys', 'We recognize that every traveller is different and value travel plans that match individual preferences.'],
    ['compass', 'Discover More', 'From popular destinations to exciting experiences, we encourage travellers to explore beyond the ordinary.']];
?>
<section class="section"><div class="container split">
  <div class="reveal"><p class="eyebrow">Who We Are</p><h2>Your Travel &amp; Holiday Partner</h2>
    <p class="lead">At Yatrawin, we believe that travelling is one of the most beautiful ways to experience life.</p>
    <p>We are a travel and tourism company focused on providing exciting group tours, customized travel itineraries, holiday packages, and memorable travel experiences. From peaceful mountain escapes to exciting adventure trips and luxurious holidays, we aim to make every journey comfortable, enjoyable, and meaningful.</p></div>
  <div class="split__media reveal"><img src="<?= e(asset('assets/images/photos/snow-trail.webp')) ?>" alt="Hiker walking a snowy mountain trail" loading="lazy" width="900" height="720"></div>
</div></section>
<section class="section section--tint"><div class="container split split--rev">
  <div class="reveal"><p class="eyebrow">Our Story</p><h2>Every great journey begins with a dream.</h2>
    <p>Yatrawin was created with a simple vision: to make travelling more enjoyable by bringing together destinations, experiences, and people.</p>
    <p>We understand that every traveller has different expectations. Some look for adventure, some seek relaxation, while others want to explore the world with friends and family. That's why we focus on travel experiences that bring together comfort, exploration, and memorable moments.</p></div>
  <div class="split__media reveal"><img src="<?= e(asset('assets/images/photos/family-beach-sunset.webp')) ?>" alt="Family walking on a beach at sunset" loading="lazy" width="900" height="720"></div>
</div></section>
<section class="section"><div class="container"><div class="grid grid--2">
  <article class="info-card reveal"><h3><?= icon('compass') ?> Our Mission</h3><p class="lead" style="margin:0">To make travel more enjoyable and accessible by offering thoughtfully planned tours, personalized itineraries, and memorable holiday experiences.</p></article>
  <article class="info-card reveal"><h3><?= icon('sun') ?> Our Vision</h3><p class="lead" style="margin:0">To become a trusted travel companion for explorers everywhere, connecting people with incredible destinations and unforgettable experiences.</p></article>
</div></div></section>
<section class="section section--tint"><div class="container">
  <div class="section-head section-head--center"><p class="eyebrow">What Makes Us Different?</p><h2>Travel designed around you</h2></div>
  <div class="features"><?php foreach ($diff as [$ic, $t, $d]): ?><article class="feature reveal"><?= icon($ic) ?><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article><?php endforeach; ?></div>
</div></section>
<section class="section section--navy"><div class="container">
  <div class="section-head section-head--center"><p class="eyebrow eyebrow--light">Our Philosophy</p><h2>Comfort | Luxury | Peace</h2></div>
  <div class="why__list" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr))">
    <div class="why__item reveal"><?= icon('heart') ?><div><h3>COMFORT</h3><p>Enjoy journeys planned with your convenience in mind.</p></div></div>
    <div class="why__item reveal"><?= icon('crown') ?><div><h3>LUXURY</h3><p>Discover beautiful stays and special holiday experiences.</p></div></div>
    <div class="why__item reveal"><?= icon('sun') ?><div><h3>PEACE</h3><p>Take a break from everyday routines and enjoy meaningful moments.</p></div></div>
  </div></div></section>
<section class="cta"><div class="container reveal"><h2>Let's Make Your Next Journey Special.</h2><p>The world is full of beautiful destinations waiting to be explored. Travel with Yatrawin and make every journey a story worth telling.</p>
  <a class="btn btn--primary" href="<?= e(url('tours')) ?>">Explore Our Tours <?= icon('arrow') ?></a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
