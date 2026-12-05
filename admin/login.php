<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
header('Cache-Control: no-store'); header('X-Robots-Tag: noindex, nofollow');
if (Auth::user()) { header('Location: ' . url('admin/dashboard.php')); exit; }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Admin Login – Yatrawin</title>
<link rel="icon" href="<?= e(img(setting('favicon'))) ?>"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap">
<link rel="stylesheet" href="<?= e(asset('assets/css/tokens.css')) ?>"><link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>"></head>
<body class="login"><main class="login-card"><img src="<?= e(img(setting('logo'))) ?>" alt="Yatrawin" width="150" height="54"><h1>Admin sign in</h1><p class="muted">Sign in to manage tours, bookings and website content.</p>
<form id="loginForm" novalidate><div class="alert" id="loginErr" role="alert"></div>
<label>Email<input type="email" name="email" required autocomplete="username" autofocus></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn btn--primary btn--block" type="submit">Sign in</button></form><a class="muted" href="<?= e(url()) ?>">← Back to website</a></main>
<div class="toasts" id="toasts"></div>
<script>window.YW = <?= json_encode(['base' => app('base'), 'apiBase' => app('base') . '/api/v1', 'csrf' => Auth::csrfToken()], JSON_HEX_TAG) ?>;</script>
<script src="<?= e(asset('assets/js/core.js')) ?>"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault(); const f = e.target, err = document.getElementById('loginErr'), b = f.querySelector('button'); err.className = 'alert'; b.classList.add('is-loading');
  try { await YW.api('admin/login', { method: 'POST', body: { email: f.email.value, password: f.password.value } }); location.href = YW.url('admin/dashboard.php'); }
  catch (x) { err.textContent = x.message; err.className = 'alert alert--err is-shown'; b.classList.remove('is-loading'); }
});
</script></body></html>
