<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once ROOT_PATH . '/api/core/RateLimit.php';
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

function admin_user_or_redirect(): array {
    $u = Auth::user();
    if (!$u) { header('Location: ' . url('admin/login.php')); exit; }
    return $u;
}

/** Renders a full admin page. $module = permission key & JS module config key. */
function admin_page(string $module, string $title): void {
    $u = admin_user_or_redirect();
    if (!Auth::can($u, $module)) { http_response_code(403); $denied = true; }
    $nav = [
        ['dashboard', 'Dashboard', 'admin/dashboard.php', 'grid'], ['tours', 'Tours', 'admin/tours/', 'map'], ['departures', 'Group Departures', 'admin/departures/', 'cal'],
        ['destinations', 'Destinations', 'admin/destinations/', 'pin'], ['bookings', 'Bookings', 'admin/bookings/', 'ticket'], ['enquiries', 'Enquiries', 'admin/enquiries/', 'mail'],
        ['testimonials', 'Testimonials', 'admin/testimonials/', 'star'], ['gallery', 'Gallery', 'admin/gallery/', 'img'], ['faqs', 'FAQs', 'admin/faqs/', 'help'],
        ['blogs', 'Blog', 'admin/blogs/', 'doc'], ['users', 'Admin Users', 'admin/users/', 'users'], ['settings', 'Settings', 'admin/settings/', 'cog'],
    ];
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> – Yatrawin Admin</title><link rel="icon" href="<?= e(img(setting('favicon'))) ?>">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="<?= e(asset('assets/css/tokens.css')) ?>"><link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>"></head>
<body data-module="<?= e($module) ?>"><?php include dirname(__DIR__) . '/includes/icons.php'; ?>
<div class="adm">
  <aside class="adm-side" id="admSide"><a class="adm-brand" href="<?= e(url('admin/dashboard.php')) ?>"><img src="<?= e(img(setting('logo'))) ?>" alt="Yatrawin" width="110" height="40"></a>
    <nav><?php foreach ($nav as [$key, $label, $href]): if (!Auth::can($u, $key)) continue; ?><a href="<?= e(url($href)) ?>" class="<?= $key === $module ? 'is-active' : '' ?>"><?= e($label) ?></a><?php endforeach; ?></nav>
    <a class="adm-view" href="<?= e(url()) ?>" target="_blank" rel="noopener">View website ↗</a></aside>
  <div class="adm-main">
    <header class="adm-top"><button class="adm-burger" id="admBurger" aria-label="Menu">☰</button><h1><?= e($title) ?></h1>
      <div class="adm-user"><span><?= e($u['name']) ?> <small><?= e(str_replace('_', ' ', $u['role'])) ?></small></span><button class="btn btn--ghost btn--sm" id="pwBtn">Password</button><button class="btn btn--navy btn--sm" id="logoutBtn">Log out</button></div></header>
    <div class="adm-content" id="app"><?php if (!empty($denied)): ?><div class="adm-card"><h2>Access denied</h2><p>Your role does not have permission to view this section.</p></div><?php endif; ?></div>
  </div></div>
<div class="toasts" id="toasts" aria-live="polite"></div>
<script>window.YW = <?= json_encode(['base' => app('base'), 'apiBase' => app('base') . '/api/v1', 'csrf' => Auth::csrfToken(), 'user' => ['name' => $u['name'], 'role' => $u['role']]], JSON_HEX_TAG) ?>;</script>
<script src="<?= e(asset('assets/js/core.js')) ?>"></script><?php if (empty($denied)): ?><script src="<?= e(asset('assets/js/admin.js')) ?>"></script><?php endif; ?>
</body></html><?php
}
