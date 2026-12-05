<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/components.php';
http_response_code(404);
$meta = page_meta(['page' => '404', 'title' => 'Page not found | Yatrawin', 'robots' => 'noindex,nofollow', 'description' => 'The page you are looking for could not be found.']);
include __DIR__ . '/includes/header.php';
?>
<section class="err-page"><div class="container"><h1>404</h1><h2>This trail seems to have gone cold.</h2><p class="lead">The page you are looking for doesn't exist or may have moved.</p>
  <p><a class="btn btn--primary" href="<?= e(url()) ?>">Back to Home</a> <a class="btn btn--ghost" href="<?= e(url('tours')) ?>">Browse Tours</a></p></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
