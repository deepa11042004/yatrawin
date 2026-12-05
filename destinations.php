<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Destinations', null]];
$meta = page_meta(['page' => 'destinations', 'title' => 'Explore Travel Destinations in India & Abroad | Yatrawin',
    'description' => 'Discover beautiful Indian and international destinations with Yatrawin. Explore mountain escapes, beaches, cultural cities and adventure holidays.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner('Discover Destinations. Create Memories.', 'From the peaceful beauty of mountain destinations to tropical beaches and vibrant international cities, Yatrawin helps you discover destinations for every kind of traveller.', 'assets/images/photos/snow-valley.webp', $crumbs, 'Destinations');
?>
<section class="section"><div class="container">
  <div class="chips" id="regionChips" style="margin-bottom:34px" role="group" aria-label="Filter destinations"><button class="chip is-active" data-region="">All</button><button class="chip" data-region="india">Explore India</button><button class="chip" data-region="international">International</button></div>
  <div class="grid grid--3" id="destGrid" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr))"><div class="loader"></div></div>
</div></section>
<section class="section section--navy"><div class="container center" style="max-width:760px"><h2>Find Your Next Destination</h2><p class="lead">Every destination offers something different. Choose your favourite place and explore the travel experiences available with Yatrawin.</p>
  <p><a class="btn btn--primary" href="<?= e(url('tours')) ?>">Explore Tour Packages</a> <a class="btn btn--outline-light" href="<?= e(url('contact?custom=1')) ?>">Plan a Customized Trip</a></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
