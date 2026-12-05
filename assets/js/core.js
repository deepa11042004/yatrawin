/* Yatrawin core: API client, UI helpers, global behaviours. Vanilla JS, no dependencies. */
(function () {
  'use strict';
  const YW = window.YW || {};
  window.YW = YW;

  /* ---------- utils ---------- */
  YW.esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  YW.url = (p = '') => YW.base + '/' + String(p).replace(/^\//, '');
  YW.img = (p, fb = 'assets/images/photos/wide-trekker.webp') => { p = p || fb; return /^https?:\/\//.test(p) ? p : YW.url(p); };
  YW.money = (v) => (v === null || v === undefined || v === '') ? 'Price on request' : '₹' + Number(v).toLocaleString('en-IN', { maximumFractionDigits: 0 });
  YW.date = (d, opts = { day: '2-digit', month: 'short', year: 'numeric' }) => d ? new Date(d.replace(' ', 'T')).toLocaleDateString('en-GB', opts) : '';
  YW.debounce = (fn, ms = 350) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };
  YW.$ = (s, r = document) => r.querySelector(s);
  YW.$$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  YW.icon = (n, c = '') => `<svg class="i ${c}" aria-hidden="true"><use href="#i-${n}"/></svg>`;

  /* ---------- API ---------- */
  const cache = new Map();
  YW.api = async function (path, { method = 'GET', body, query, cacheable = false } = {}) {
    let url = YW.api_base(path);
    if (query) {
      const q = new URLSearchParams();
      Object.entries(query).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') q.set(k, v); });
      const s = q.toString(); if (s) url += '?' + s;
    }
    if (method === 'GET' && cacheable && cache.has(url)) return cache.get(url);
    const p = (async () => {
      const opts = { method, headers: { 'Accept': 'application/json', 'X-CSRF-Token': YW.csrf }, credentials: 'same-origin' };
      if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
      let res;
      try { res = await fetch(url, opts); } catch (e) { throw { message: 'Network error. Please check your connection and try again.', status: 0, errors: {} }; }
      let json = null;
      try { json = await res.json(); } catch (e) { /* non-JSON */ }
      if (!res.ok || !json || json.success === false) {
        throw { message: (json && json.message) || 'Something went wrong. Please try again.', status: res.status, errors: (json && json.errors) || {} };
      }
      return json;
    })();
    if (method === 'GET' && cacheable) { cache.set(url, p); p.catch(() => cache.delete(url)); }
    return p;
  };
  YW.api_base = (path) => YW.apiBase + '/' + String(path).replace(/^\//, '');

  /* ---------- toast ---------- */
  YW.toast = function (msg, type = 'ok') {
    const box = document.getElementById('toasts'); if (!box) return;
    const el = document.createElement('div');
    el.className = 'toast toast--' + type;
    el.innerHTML = YW.icon(type === 'ok' ? 'check' : 'x') + '<span>' + YW.esc(msg) + '</span>';
    box.appendChild(el);
    setTimeout(() => { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 5000);
  };

  /* ---------- reveal on scroll ---------- */
  const io = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
    entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }) : null;
  YW.reveal = (root = document) => {
    YW.$$('.reveal:not(.is-visible)', root).forEach((el, i) => {
      if (!io) { el.classList.add('is-visible'); return; }
      el.style.transitionDelay = Math.min(i % 6, 5) * 70 + 'ms';
      io.observe(el);
    });
  };

  /* ---------- forms ---------- */
  YW.clearErrors = (form) => {
    YW.$$('.field.has-error', form).forEach((f) => f.classList.remove('has-error'));
    const a = YW.$('.alert', form); if (a) a.classList.remove('is-shown', 'alert--err', 'alert--ok');
  };
  YW.showErrors = (form, errors = {}, message) => {
    let first = null;
    Object.entries(errors).forEach(([name, msg]) => {
      const input = form.elements[name]; if (!input) return;
      const f = input.closest('.field'); if (!f) return;
      f.classList.add('has-error'); const err = f.querySelector('.err'); if (err) err.textContent = msg; first = first || input;
    });
    const a = YW.$('.alert', form);
    if (a && message) { a.textContent = message; a.className = 'alert alert--err is-shown'; }
    if (first) first.focus();
  };
  /** Client-side validation mirroring the server rules. Returns errors map. */
  YW.validate = (form) => {
    const errors = {};
    Array.from(form.elements).forEach((el) => {
      if (!el.name || el.type === 'submit' || el.disabled) return;
      const v = (el.value || '').trim(); const label = (el.closest('.field')?.querySelector('label')?.textContent || el.name).replace('*', '').trim();
      if (el.required && !v) errors[el.name] = label + ' is required.';
      else if (v && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) errors[el.name] = 'Enter a valid email address.';
      else if (v && el.dataset.type === 'mobile' && !/^\+?[0-9][0-9\s-]{7,17}$/.test(v)) errors[el.name] = 'Enter a valid mobile number.';
      else if (v && el.type === 'number') { const n = Number(v); if (el.min !== '' && n < Number(el.min)) errors[el.name] = 'Must be at least ' + el.min + '.'; if (el.max !== '' && n > Number(el.max)) errors[el.name] = 'Must be at most ' + el.max + '.'; }
    });
    return errors;
  };
  YW.formData = (form) => {
    const o = {}; new FormData(form).forEach((v, k) => { o[k] = typeof v === 'string' ? v.trim() : v; }); return o;
  };
  /** Wire a form to an API endpoint. */
  YW.bindForm = (form, { endpoint, extra = {}, onSuccess, resetOnSuccess = true }) => {
    if (!form) return;
    form.noValidate = true;
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault(); YW.clearErrors(form);
      const errs = YW.validate(form);
      if (Object.keys(errs).length) { YW.showErrors(form, errs, 'Please correct the highlighted fields.'); return; }
      const btn = form.querySelector('[type=submit]'); btn && btn.classList.add('is-loading');
      try {
        const payload = Object.assign(YW.formData(form), typeof extra === 'function' ? extra(form) : extra);
        const res = await YW.api(endpoint, { method: 'POST', body: payload });
        const a = YW.$('.alert', form);
        if (a) { a.textContent = res.message; a.className = 'alert alert--ok is-shown'; }
        YW.toast(res.message, 'ok');
        if (resetOnSuccess) form.reset();
        onSuccess && onSuccess(res, form);
      } catch (e) {
        YW.showErrors(form, e.errors, e.message); YW.toast(e.message, 'err');
      } finally { btn && btn.classList.remove('is-loading'); }
    });
  };

  /* ---------- global behaviours ---------- */
  document.addEventListener('DOMContentLoaded', () => {
    // header
    const header = document.getElementById('siteHeader'), toggle = document.getElementById('navToggle'), nav = document.getElementById('primaryNav');
    const onScroll = () => {
      header && header.classList.toggle('is-stuck', window.scrollY > 24);
      const t = document.getElementById('toTop'); t && t.classList.toggle('is-shown', window.scrollY > 700);
    };
    onScroll(); window.addEventListener('scroll', onScroll, { passive: true });
    const closeNav = () => { if (!toggle) return; toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Open menu'); nav.classList.remove('is-open'); document.body.classList.remove('nav-open'); };
    toggle && toggle.addEventListener('click', () => {
      const open = toggle.getAttribute('aria-expanded') !== 'true';
      toggle.setAttribute('aria-expanded', String(open)); toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      nav.classList.toggle('is-open', open); document.body.classList.toggle('nav-open', open);
    });
    nav && nav.addEventListener('click', (e) => { if (e.target.closest('a')) closeNav(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeNav(); closeLb(); } });
    document.getElementById('toTop')?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // accordion (delegated)
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.acc-btn'); if (!btn) return;
      const item = btn.closest('.acc-item'), panel = item.querySelector('.acc-panel'), open = !item.classList.contains('is-open');
      const group = item.parentElement;
      if (open) YW.$$('.acc-item.is-open', group).forEach((o) => { o.classList.remove('is-open'); o.querySelector('.acc-panel').style.maxHeight = null; o.querySelector('.acc-btn').setAttribute('aria-expanded', 'false'); });
      item.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', String(open));
      panel.style.maxHeight = open ? panel.scrollHeight + 'px' : null;
    });

    // slider arrows
    document.addEventListener('click', (e) => {
      const b = e.target.closest('[data-slide]'); if (!b) return;
      const track = document.querySelector(b.dataset.target); if (!track) return;
      track.scrollBy({ left: Number(b.dataset.slide) * Math.max(300, track.clientWidth * 0.8), behavior: 'smooth' });
    });

    // lightbox (delegated; images inside [data-lightbox] containers)
    const lb = document.createElement('div');
    lb.className = 'lightbox'; lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'Image viewer');
    lb.innerHTML = '<button class="lb-close" aria-label="Close">' + YW.icon('x') + '</button><button class="lb-prev" aria-label="Previous">' + YW.icon('chev-l') + '</button><img alt=""><button class="lb-next" aria-label="Next">' + YW.icon('chev-r') + '</button>';
    document.body.appendChild(lb);
    let lbItems = [], lbIdx = 0;
    const lbShow = () => { const im = lb.querySelector('img'); im.src = lbItems[lbIdx].src; im.alt = lbItems[lbIdx].alt; };
    function closeLb() { lb.classList.remove('is-open'); }
    document.addEventListener('click', (e) => {
      const fig = e.target.closest('[data-lightbox] [data-lb]'); if (fig) {
        const group = fig.closest('[data-lightbox]');
        lbItems = YW.$$('[data-lb]', group).map((f) => { const im = f.querySelector('img'); return { src: f.dataset.lb || im.src, alt: im.alt }; });
        lbIdx = YW.$$('[data-lb]', group).indexOf(fig); lbShow(); lb.classList.add('is-open'); return;
      }
      if (e.target === lb || e.target.closest('.lb-close')) closeLb();
      else if (e.target.closest('.lb-prev')) { lbIdx = (lbIdx - 1 + lbItems.length) % lbItems.length; lbShow(); }
      else if (e.target.closest('.lb-next')) { lbIdx = (lbIdx + 1) % lbItems.length; lbShow(); }
    });
    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'ArrowLeft') { lbIdx = (lbIdx - 1 + lbItems.length) % lbItems.length; lbShow(); }
      if (e.key === 'ArrowRight') { lbIdx = (lbIdx + 1) % lbItems.length; lbShow(); }
    });

    YW.reveal();
    document.dispatchEvent(new Event('yw:ready'));
  });
})();
