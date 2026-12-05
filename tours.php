<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/components.php';
$crumbs = [['Tours & Packages', null]];
$meta = page_meta(['page' => 'tours', 'title' => 'Tour Packages & Holiday Deals | Yatrawin',
    'description' => 'Browse Yatrawin tour packages, group trips, customized itineraries, adventure tours and luxury holidays. Find your next travel experience.', 'breadcrumbs' => $crumbs]);
include __DIR__ . '/includes/header.php';
page_banner("Find the Journey That's Perfect for You", "Whether you're looking for an adventurous mountain escape, a relaxing family holiday, or an exciting group trip, Yatrawin brings you travel experiences worth exploring.", 'assets/images/photos/wide-trekker.webp', $crumbs, 'Tours & Packages');
?>
<section class="section section--tint" style="padding-block:56px"><div class="container">
  <div class="section-head"><p class="eyebrow">Explore Tours by Category</p><h2 style="font-size:1.9rem">Choose your kind of trip</h2></div>
  <div class="cat-cards" id="catCards"></div></div></section>
<section class="section" style="padding-top:60px"><div class="container">
  <button class="btn btn--ghost filters-toggle" id="filtersToggle" type="button"><?= icon('sliders') ?> Filters</button>
  <div class="listing">
    <form class="filters" id="tourFilters" novalidate aria-label="Filter tours">
      <h2>Filters <button type="button" id="clearFilters">Clear all</button></h2>
      <div class="field"><label for="fq">Search</label><input id="fq" name="q" type="search" placeholder="Tour or destination"></div>
      <div class="field"><label for="fd">Destination</label><select id="fd" name="destination"></select></div>
      <div class="field"><label for="fc">Tour category</label><select id="fc" name="category"></select></div>
      <div class="field"><label>Price range (₹ per person)</label><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px"><input name="min_price" type="number" min="0" placeholder="Min" aria-label="Minimum price"><input name="max_price" type="number" min="0" placeholder="Max" aria-label="Maximum price"></div></div>
      <div class="field"><label for="fdur">Duration</label><select id="fdur" name="duration"><option value="">Any duration</option><option value="1-3">1–3 days</option><option value="4-6">4–6 days</option><option value="7-10">7–10 days</option><option value="11+">11+ days</option></select></div>
      <div class="field"><label for="fdate">Departing on or after</label><input id="fdate" name="date" type="date"></div>
      <input type="hidden" name="sort" value="newest">
    </form>
    <div>
      <div class="listing__bar"><p id="tourCount" aria-live="polite">Loading tours…</p>
        <div class="field"><label class="sr-only" for="sortSel">Sort by</label><select id="sortSel"><option value="newest">Newest first</option><option value="price_asc">Price: low to high</option><option value="price_desc">Price: high to low</option><option value="duration">Duration: shortest</option><option value="departure">Earliest departure</option></select></div></div>
      <div class="grid grid--3" id="tourGrid" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr))"></div>
      <div class="pagination" id="tourPager"></div>
    </div>
  </div></div></section>
<section class="section section--navy"><div class="container center" style="max-width:760px"><h2>Can't Find Your Perfect Tour?</h2>
  <p class="lead">Tell us where you want to go, when you want to travel, and what kind of holiday you have in mind. Our team can help you explore suitable travel options.</p>
  <a class="btn btn--primary" id="customLink" href="<?= e(url('contact?custom=1')) ?>">Request a Customized Tour</a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
