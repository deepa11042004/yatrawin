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
<div class="pw-group"><label for="password">Password</label><div class="pw-wrap"><input type="password" id="password" name="password" required autocomplete="current-password"><button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password" aria-pressed="false"><svg class="i-show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg class="i-hide" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="M4 4l16 16"/></svg></button></div></div>
<button class="btn btn--primary btn--block" type="submit">Sign in</button></form><a class="muted" href="<?= e(url()) ?>">← Back to website</a></main>
<div class="toasts" id="toasts"></div>
<script>window.YW = <?= json_encode(['base' => app('base'), 'apiBase' => app('base') . '/api/v1', 'csrf' => Auth::csrfToken()], JSON_HEX_TAG) ?>;</script>
<script src="<?= e(asset('assets/js/core.js')) ?>"></script>
<script>
document.getElementById('pwToggle').addEventListener('click', (e) => {
  const b = e.currentTarget, input = document.getElementById('password'), show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  b.setAttribute('aria-pressed', String(show)); b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
});
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault(); const f = e.target, err = document.getElementById('loginErr'), b = f.querySelector('[type="submit"]'); err.className = 'alert'; b.classList.add('is-loading');
  try { await YW.api('admin/login', { method: 'POST', body: { email: f.email.value, password: f.password.value } }); location.href = YW.url('admin/dashboard.php'); }
  catch (x) { err.textContent = x.message; err.className = 'alert alert--err is-shown'; b.classList.remove('is-loading'); }
});
</script></body></html>
