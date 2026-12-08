<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$meta = page_meta([
    'page' => 'home', 'title' => 'Yatrawin – Explore Group Tours, Holiday Packages & Travel Experiences',
    'description' => 'Explore exciting group tours, customized holiday packages, adventure trips and luxury holidays with Yatrawin. Discover beautiful destinations and make unforgettable memories.',
    'canonical' => abs_url(),
    'jsonld' => [['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Yatrawin', 'url' => abs_url(), 'logo' => abs_url(setting('logo'))]],
]);
include __DIR__ . '/includes/header.php';
$services = [
    ['Group Tours', 'Explore incredible destinations with fellow travellers, share experiences, and create memories together.', url('group-tours')],
    ['Customized Itineraries', 'Travel your way with personalized itineraries designed around your interests, preferences, and budget.', url('contact?custom=1')],
    ['Adventure Tours', 'Add excitement to your holidays with thrilling activities, outdoor adventures, and beautiful natural landscapes.', url('tours?category=adventure-tours')],
    ['Luxury Holidays', 'Enjoy relaxing getaways, beautiful accommodations, and premium travel experiences.', url('tours?category=luxury-holidays')],
    ['Hotel Booking', 'Find comfortable accommodation for your next journey with convenient hotel booking assistance.', url('contact?type=' . rawurlencode('Hotel Booking'))],
    ['Local Sightseeing', 'Discover the attractions, culture, and hidden beauty of every destination.', url('contact?type=' . rawurlencode('Local Sightseeing'))],
];
$why = [
    ['route', 'Thoughtfully Planned Itineraries', 'Explore destinations through carefully organized travel plans and experiences.'],
    ['users', 'Memorable Group Adventures', 'Meet new people, discover new destinations, and share unforgettable travel experiences.'],
    ['heart', 'Comfortable Travel Experiences', 'We focus on making your journey comfortable and enjoyable from planning to exploration.'],
    ['sparkle', 'Personalized Travel Planning', 'Find travel experiences that suit your preferences, interests, and budget.'],
    ['bed', 'Beautiful Accommodation Options', 'Enjoy accommodation options that make your holidays more relaxing.'],
    ['shield', 'Travel Assistance', 'Get support with your holiday planning and travel arrangements.'],
];
$exp = [
    ['assets/images/photos/karst-traveler.webp', 'Adventure Travel', 'Thrilling activities, trails and open skies for travellers who want more.', url('tours?category=adventure-tours')],
    ['assets/images/photos/alpine-trekker.webp', 'Mountain Escapes', 'Himalayan valleys, snow peaks and peaceful hill-station mornings.', url('destinations?region=india')],
    ['assets/images/photos/villa-pool.webp', 'Luxury Holidays', 'Beautiful stays and special holiday experiences, planned with care.', url('tours?category=luxury-holidays')],
    ['assets/images/photos/island-beach.webp', 'Beach Holidays', 'Tropical shores and island calm for a proper break from routine.', url('destinations?region=international')],
    ['assets/images/photos/family-beach-sunset.webp', 'Family Vacations', 'Comfortable, memorable trips designed for every age.', url('tours?category=family-holidays')],
    ['assets/images/photos/mosque-tower.webp', 'International Trips', 'Cities, cultures and new horizons beyond borders.', url('destinations?region=international')],
];
?>
<section class="hero" aria-label="Welcome">
  <div class="hero__mark" aria-hidden="true">Yatrawin</div>
  <div class="container hero__grid">
    <div class="hero__inner">
      <h1 class="reveal">Discover the World, One Journey at a Time.</h1>
      <p class="lead reveal">Explore incredible destinations, experience unforgettable group tours, and create memories that last a lifetime with Yatrawin.</p>
      <div class="hero__cta reveal">
        <a class="btn btn--light btn--arrow" href="<?= e(url('tours')) ?>">Explore Tours</a>
        <a class="btn btn--glass" href="<?= e(url('contact?custom=1')) ?>">Plan Your Trip</a>
      </div>
    </div>
    <aside class="hero__card reveal" aria-label="Plan your trip">
      <p class="hero__card-title"><i></i>Plan your next vacation</p>
      <p>Our next tour is going to Manali on 8th, 9th and 10th January.</p>
      <a class="hero__card-img" href="<?= e(url('booking?tour=manali-group-tour')) ?>"><img src="<?= e(asset('assets/images/photos/couple-hiking.webp')) ?>" alt="Two hikers enjoying a mountain view" width="600" height="420" loading="eager"><span class="hero__card-alert">Seats are filling fast, hurry up!</span><span class="hero__card-tag">Book Now <?= icon('arrow') ?></span></a>
    </aside>
  </div>
</section>

<section class="search-panel" aria-label="Find your trip">
  <div class="container">
    <form class="search-panel__box" id="heroSearch" novalidate>
      <p class="search-panel__title">Find your perfect trip <span>Search our tours by destination, date and type</span></p>
      <div class="field"><label for="hsDestination">Destination</label><select id="hsDestination" name="destination"><option value="">Anywhere</option></select></div>
      <div class="field"><label for="hsDate">Travel date</label><input type="date" id="hsDate" name="date"></div>
      <div class="field"><label for="hsTravellers">Travellers</label><input type="number" id="hsTravellers" name="travellers" min="1" max="50" placeholder="e.g. 2"></div>
      <div class="field"><label for="hsType">Tour type</label><select id="hsType" name="type"><option value="">Any tour type</option></select></div>
      <button class="btn btn--navy btn--arrow" type="submit">Search Tours</button>
    </form>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="intro">
      <figure class="intro__img intro__img--a reveal"><img src="<?= e(asset('assets/images/photos/hiker-poles.webp')) ?>" alt="Hiker with trekking poles on a mountain path" loading="lazy" width="520" height="620"></figure>
      <div class="intro__text reveal">
        <p class="eyebrow">Explore. Experience. Enjoy.</p>
        <h2>Travel Beyond Ordinary.</h2>
        <p class="lead">At Yatrawin, we believe that travelling is more than visiting places. It's about discovering new experiences, connecting with people, and creating memories that last forever.</p>
        <p>From breathtaking mountain escapes to luxurious beach holidays, we bring you thoughtfully planned journeys designed around comfort, adventure, and unforgettable experiences.</p>
        <a class="btn btn--white btn--arrow" href="<?= e(url('about')) ?>">About Yatrawin</a>
      </div>
      <figure class="intro__img intro__img--b reveal"><img src="<?= e(asset('assets/images/photos/hiker-cap.webp')) ?>" alt="Backpacker looking out over the mountains" loading="lazy" width="420" height="520"></figure>
    </div>
    <div class="pillar-row">
      <article class="pillar-card reveal"><span class="pillar-card__ic"><?= icon('heart') ?></span><strong>Comfort</strong><p>Enjoy journeys planned with your convenience in mind.</p></article>
      <article class="pillar-card pillar-card--accent reveal"><span class="pillar-card__ic"><?= icon('crown') ?></span><strong>Luxury</strong><p>Discover beautiful stays and special holiday experiences.</p></article>
      <article class="pillar-card reveal"><span class="pillar-card__ic"><?= icon('sun') ?></span><strong>Peace</strong><p>Take a break from everyday routines and enjoy meaningful moments.</p></article>
    </div>
  </div>
</section>

<section class="section" id="destinations">
  <div class="container dest-stack">
    <div class="dest-stack__intro">
      <p class="eyebrow">Popular Destinations</p>
      <h2>Explore Our Popular Destinations</h2>
      <p class="lead">Mountains, valleys, beaches and cities – find the place that calls to you.</p>
      <a class="btn btn--white btn--arrow" href="<?= e(url('destinations')) ?>">Explore All Destinations</a>
      <div class="slider__nav dest-stack__nav"><button class="slider__btn" data-slide="-1" data-target="#destTrack" aria-label="Previous destinations"><?= icon('chev-l') ?></button><button class="slider__btn" data-slide="1" data-target="#destTrack" aria-label="Next destinations"><?= icon('chev-r') ?></button></div>
    </div>
    <div class="dest-stack__cards" id="destTrack"><div class="loader"></div></div>
    <ol class="dest-stack__index" id="destIndex" aria-hidden="true"></ol>
  </div>
</section>

<section class="section section--dark" id="packages">
  <div class="container">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--light">Featured Tour Packages</p>
      <h2>Find Your Next Holiday, With Room for Personal Details.</h2>
      <p class="lead">Explore destinations, compare tour details, and choose the journey that matches your travel plans.</p>
    </div>
    <div class="grid grid--2 tours-dark" id="featuredTours"><div class="loader"></div></div>
    <p class="center mt"><a class="btn btn--light btn--arrow" href="<?= e(url('tours')) ?>">View All Tour Packages</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head section-head--center"><p class="eyebrow">Our Services</p><h2>Find Your Perfect Travel Experience</h2></div>
    <div class="svc-list">
      <?php foreach ($services as $i => [$t, $d, $href]): ?>
      <a class="svc reveal" href="<?= e($href) ?>"><span class="svc__n"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p><span class="svc__go" aria-hidden="true"><?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--sky">
  <div class="container why">
    <div class="why__intro reveal"><p class="eyebrow">Why Choose Yatrawin?</p><h2>Travel with Comfort. Explore with Confidence.</h2><p class="lead">Your perfect holiday is waiting. Whether you want to explore the mountains, relax by the beach, or discover a new country, let Yatrawin help you plan your next adventure.</p>
      <a class="btn btn--white btn--arrow" href="<?= e(url('contact?custom=1')) ?>">Start Planning Your Trip</a></div>
    <div class="why__list">
      <?php foreach ($why as [$ic, $t, $d]): ?>
      <article class="why__item reveal"><span class="why__ic"><?= icon($ic) ?></span><span class="why__go" aria-hidden="true"><?= icon('arrow') ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head section-head--row"><div><p class="eyebrow">Travel Experiences</p><h2>Choose the kind of journey you want to remember.</h2></div>
      <p class="lead" style="max-width:380px">Every traveller has a different reason for leaving. Select the experience that feels closest to your dream, and we will shape the journey around it.</p></div>
    <div class="exp-grid">
      <?php foreach ($exp as $i => [$im, $t, $d, $href]): ?>
      <a class="exp-card reveal" href="<?= e($href) ?>"><span class="exp-card__img"><img src="<?= e(asset($im)) ?>" alt="<?= e($t) ?>" loading="lazy" width="800" height="560"><span class="exp-card__pill">Experience <?= sprintf('%02d', $i + 1) ?></span></span>
        <h3><?= e($t) ?></h3><p><?= e($d) ?></p><span class="exp-card__go" aria-hidden="true"><?= icon('arrow') ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tint">
  <div class="container split">
    <div class="split__media reveal"><img src="<?= e(asset('assets/images/photos/lake-hiker.webp')) ?>" alt="Hiker above a mountain lake" loading="lazy" width="900" height="720"></div>
    <div class="reveal"><p class="eyebrow">About Yatrawin</p><h2>More Than Travel. It's About the Experience.</h2>
      <p>At Yatrawin, we believe that travelling is one of the most beautiful ways to experience life. We are a travel and tourism company focused on exciting group tours, customized travel itineraries, holiday packages, and memorable travel experiences.</p>
      <p>From peaceful mountain escapes to exciting adventure trips and luxurious holidays, we aim to make every journey comfortable, enjoyable, and meaningful.</p>
      <a class="btn btn--navy btn--arrow" href="<?= e(url('about')) ?>">Discover Our Story</a></div>
  </div>
</section>

<section class="section" id="gallery">
  <div class="container"><div class="section-head section-head--center"><p class="eyebrow">Our Gallery</p><h2>Moments that make the journey feel personal.</h2></div>
    <div class="masonry" id="galleryGrid" data-lightbox><div class="loader"></div></div></div>
</section>

<section class="section section--tint" id="testimonials">
  <div class="container"><div class="section-head section-head--center"><p class="eyebrow">What Travellers Say</p><h2>Stories from Our Travellers</h2><p class="lead">Every journey creates memories worth sharing.</p></div>
    <div class="testis" id="testiGrid"><div class="loader"></div></div></div>
</section>

<section class="section" id="faq">
  <div class="container" style="max-width:900px"><div class="section-head section-head--center"><p class="eyebrow">FAQs</p><h2>Frequently Asked Questions</h2></div>
    <div class="accordion" id="homeFaqs"><div class="loader"></div></div>
    <p class="center mt"><a class="btn btn--white btn--arrow" href="<?= e(url('faqs')) ?>">View All FAQs</a></p></div>
</section>

<section class="section" style="padding-top:0"><div class="container">
  <div class="insta reveal"><div><h2>Follow Our Travel Stories</h2><p>Get inspired by beautiful destinations, exciting adventures, and memorable holiday moments. Follow us on Instagram: @yatrawin.</p></div>
    <a class="btn btn--light btn--arrow" href="<?= e(setting('instagram', 'https://www.instagram.com/yatrawin/')) ?>" target="_blank" rel="noopener">Follow Us on Instagram</a></div>
</div></section>

<section class="cta">
  <div class="container reveal"><p class="eyebrow eyebrow--light">Travel More. Worry Less.</p><h2>Your Next Adventure Starts Here.</h2>
    <p>Beautiful destinations, unforgettable experiences, and incredible memories are waiting for you. Let Yatrawin help you plan your next journey.</p>
    <a class="btn btn--light btn--arrow" href="<?= e(url('contact?custom=1')) ?>">Plan Your Trip</a></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
