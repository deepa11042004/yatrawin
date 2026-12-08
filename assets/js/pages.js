/* Page controllers. Each page sets <body data-page="..."> and the matching init runs. */
(function () {
  'use strict';
  const { $, $$, esc, api, url, img, money, date, icon } = window.YW;
  const C = window.YWC;
  const qs = () => new URLSearchParams(location.search);
  const fillSelect = (sel, items, first, valueKey = 'slug', labelKey = 'name', current) => {
    if (!sel) return;
    sel.innerHTML = C.option('', first) + items.map((i) => C.option(i[valueKey], i[labelKey], current && current === String(i[valueKey]))).join('');
  };
  const render = (el, html) => { if (!el) return; el.innerHTML = html; window.YW.reveal(el); };
  const failBox = (el, e) => render(el, C.empty('Unable to load content', e.message || 'Please refresh the page.'));

  /* Numbered index beside the stacked destination cards (highlights the card in view). */
  function destIndex(list) {
    const ol = $('#destIndex'), cards = $$('#destTrack .dest-card'); if (!ol || !cards.length) return;
    ol.innerHTML = list.map((d, i) => `<li data-i="${i}"><span>${String(i + 1).padStart(2, '0')}</span><a href="${url('destinations/' + d.slug)}">${esc(d.name)}</a></li>`).join('');
    const items = $$('li', ol); items[0].classList.add('is-active');
    if (!('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { items.forEach((li) => li.classList.remove('is-active')); items[cards.indexOf(e.target)]?.classList.add('is-active'); } }), { rootMargin: '-40% 0px -40% 0px' });
    cards.forEach((c) => io.observe(c));
  }

  /* Featured packages under one heading per destination. Unlisted destinations follow in the order received. */
  const DEST_ORDER = ['manali', 'kashmir', 'jim-corbett', 'dubai', 'bali', 'shimla', 'kasol'];
  function byDestination(tours) {
    const groups = new Map();
    tours.forEach((t) => { if (!groups.has(t.destination_slug)) groups.set(t.destination_slug, []); groups.get(t.destination_slug).push(t); });
    const rank = (slug) => { const i = DEST_ORDER.indexOf(slug); return i < 0 ? DEST_ORDER.length : i; };
    return [...groups].sort((a, b) => rank(a[0]) - rank(b[0])).map(([slug, list]) => `<div class="tour-group"><div class="tour-group__head"><h3 class="tour-group__title"><a href="${url('destinations/' + slug)}">${esc(list[0].destination)}</a></h3><div class="tour-group__nav"><button type="button" data-dir="-1" aria-label="Previous ${esc(list[0].destination)} packages">&larr;</button><button type="button" data-dir="1" aria-label="Next ${esc(list[0].destination)} packages">&rarr;</button></div></div><div class="tours-dark tour-slider" tabindex="0" role="region" aria-label="${esc(list[0].destination)} tour packages">${list.map(C.tourCard).join('')}</div></div>`).join('');
  }

  /* Arrow buttons for each slider: disabled at the ends, hidden when every card already fits. */
  function initSliders(root) {
    $$('.tour-group', root).forEach((group) => {
      const track = $('.tour-slider', group), nav = $('.tour-group__nav', group), [prev, next] = $$('button', nav);
      const update = () => {
        const max = track.scrollWidth - track.clientWidth;
        nav.hidden = max <= 4; prev.disabled = track.scrollLeft <= 4; next.disabled = track.scrollLeft >= max - 4;
      };
      nav.addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) track.scrollBy({ left: +b.dataset.dir * track.clientWidth, behavior: 'smooth' }); });
      track.addEventListener('scroll', update, { passive: true });
      window.addEventListener('resize', update);
      update();
    });
  }

  const pages = {};

  /* ===== HOME ===== */
  pages.home = async () => {
    const [dests, cats] = await Promise.allSettled([api('destinations', { cacheable: true }), api('tour-categories', { cacheable: true })]);
    if (dests.status === 'fulfilled') {
      const list = dests.value.data;
      fillSelect($('#hsDestination'), list, 'Anywhere');
      const featured = list.filter((d) => +d.is_featured);
      const show = (featured.length ? featured : list).slice(0, 6);
      render($('#destTrack'), show.map(C.destCard).join('') || C.empty('Destinations coming soon', 'Please check back shortly.'));
      destIndex(show);
    } else failBox($('#destTrack'), dests.reason);
    if (cats.status === 'fulfilled') fillSelect($('#hsType'), cats.value.data, 'Any tour type');

    api('featured-tours', { query: { limit: 48 } }).then((r) => { render($('#featuredTours'), r.data.length ? byDestination(r.data) : C.empty('Tour packages coming soon', 'Our team is preparing new packages. Please check back shortly or send us an enquiry.', `<a class="btn btn--primary" href="${url('contact')}">Plan a Customized Trip</a>`)); initSliders($('#featuredTours')); })
      .catch((e) => failBox($('#featuredTours'), e));

    api('testimonials').then((r) => {
      const sec = $('#testimonials'); if (!r.data.length) { sec && sec.remove(); return; }
      render($('#testiGrid'), r.data.slice(0, 6).map(C.testimonial).join(''));
    }).catch(() => $('#testimonials')?.remove());

    api('gallery').then((r) => {
      const sec = $('#gallery'); if (!r.data.length) { sec && sec.remove(); return; }
      render($('#galleryGrid'), r.data.map((g) => `<figure class="reveal" data-lb="${esc(img(g.image))}"><img src="${esc(img(g.image))}" alt="${esc(g.alt_text || g.title || 'Yatrawin travel gallery')}" loading="lazy" width="600" height="${[420, 520, 380, 480][g.image.length % 4]}">${g.title ? `<figcaption>${esc(g.title)}</figcaption>` : ''}</figure>`).join(''));
    }).catch(() => $('#gallery')?.remove());

    api('faqs').then((r) => render($('#homeFaqs'), r.data.slice(0, 6).map(C.faq).join(''))).catch(() => $('#faq')?.remove());

    $('#heroSearch')?.addEventListener('submit', (e) => {
      e.preventDefault(); const f = new FormData(e.target); const p = new URLSearchParams();
      [['destination', 'destination'], ['category', 'type'], ['date', 'date'], ['travellers', 'travellers']].forEach(([k, n]) => { const v = f.get(n); if (v) p.set(k, v); });
      location.href = url('tours') + (p.toString() ? '?' + p : '');
    });
    const d = $('#hsDate'); if (d) d.min = new Date().toISOString().slice(0, 10);
  };

  /* ===== TOURS LISTING ===== */
  pages.tours = async () => {
    const form = $('#tourFilters'), grid = $('#tourGrid'), pager = $('#tourPager'), count = $('#tourCount');
    const q = qs();
    const [dests, cats] = await Promise.all([api('destinations', { cacheable: true }), api('tour-categories', { cacheable: true })]);
    fillSelect(form.destination, dests.data, 'All destinations', 'slug', 'name', q.get('destination') || '');
    fillSelect(form.category, cats.data, 'All categories', 'slug', 'name', q.get('category') || '');
    ['q', 'min_price', 'max_price', 'duration', 'date', 'sort'].forEach((k) => { if (q.get(k) && form[k]) form[k].value = q.get(k); });
    const catWrap = $('#catCards');
    if (catWrap) catWrap.innerHTML = cats.data.map((c) => `<a class="cat-card reveal" href="${url('tours?category=' + c.slug)}" data-cat="${esc(c.slug)}"><h3>${esc(c.name)}</h3><p>${esc(c.description || '')}</p></a>`).join('');
    window.YW.reveal(catWrap);
    catWrap?.addEventListener('click', (e) => { const a = e.target.closest('[data-cat]'); if (!a) return; e.preventDefault(); form.category.value = a.dataset.cat; load(1); $('#tourGrid').scrollIntoView({ behavior: 'smooth', block: 'start' }); });

    let seq = 0;
    async function load(page = 1) {
      const my = ++seq; grid.innerHTML = C.loader();
      const params = { page, per_page: 9 };
      new FormData(form).forEach((v, k) => { if (v) params[k] = v; });
      history.replaceState(null, '', location.pathname + '?' + new URLSearchParams(params));
      try {
        const r = await api('tours/search', { query: params });
        if (my !== seq) return;
        count.textContent = r.meta.total + ' tour' + (r.meta.total === 1 ? '' : 's') + ' found';
        render(grid, r.data.length ? r.data.map(C.tourCard).join('') : C.empty('No tours match your filters', 'Try adjusting or clearing the filters, or tell us what you have in mind and we will help.', `<a class="btn btn--primary" href="${url('contact')}">Request a Customized Tour</a>`));
        pager.innerHTML = C.pagination(r.meta);
      } catch (e) { if (my === seq) failBox(grid, e); }
    }
    const debounced = window.YW.debounce(() => load(1), 400);
    form.addEventListener('input', (e) => { if (['q', 'min_price', 'max_price'].includes(e.target.name)) debounced(); });
    form.addEventListener('change', (e) => { if (!['q', 'min_price', 'max_price'].includes(e.target.name)) load(1); });
    form.addEventListener('submit', (e) => { e.preventDefault(); load(1); });
    $('#sortSel').addEventListener('change', (e) => { form.sort.value = e.target.value; load(1); });
    $('#clearFilters').addEventListener('click', () => { form.reset(); $('#sortSel').value = 'newest'; load(1); });
    $('#filtersToggle')?.addEventListener('click', () => form.classList.toggle('is-open'));
    pager.addEventListener('click', (e) => { const b = e.target.closest('[data-p]'); if (!b || b.disabled) return; load(+b.dataset.p); grid.scrollIntoView({ behavior: 'smooth', block: 'start' }); });
    if (q.get('sort')) $('#sortSel').value = q.get('sort');
    load(+q.get('page') || 1);
    if (q.get('travellers')) { const l = $('#customLink'); if (l) l.href += (l.href.includes('?') ? '&' : '?') + 'travellers=' + encodeURIComponent(q.get('travellers')); }
  };

  /* ===== TOUR DETAIL (server-rendered; this wires behaviours) ===== */
  pages['tour-details'] = () => {
    const f = $('#tourEnquiry');
    window.YW.bindForm(f, { endpoint: 'enquiries', extra: { source: 'tour', tour_id: f?.dataset.tour } });
    const book = $('#bookLink'), dep = $('#depSelect'), ad = $('#panelAdults');
    const sync = () => {
      const p = new URLSearchParams({ tour: book.dataset.slug }); if (dep && dep.value) p.set('departure', dep.value); if (ad && ad.value) p.set('adults', ad.value);
      book.href = url('booking') + '?' + p;
    };
    [dep, ad].forEach((el) => el && el.addEventListener('change', sync)); sync();
  };

  /* ===== GROUP TOURS ===== */
  pages.group = () => {
    api('group-tours').then((r) => render($('#depList'), r.data.length ? r.data.map(C.depCard).join('')
      : C.empty('New group departures are being planned', 'No departures have been announced yet. Send us a group enquiry and we will let you know as soon as dates are confirmed.', `<a class="btn btn--primary" href="#groupEnquiry">Send a Group Enquiry</a>`)))
      .catch((e) => failBox($('#depList'), e));
    window.YW.bindForm($('#groupForm'), { endpoint: 'enquiries', extra: { source: 'group', tour_type: 'Group Tours' } });
  };

  /* ===== DESTINATIONS ===== */
  pages.destinations = () => {
    const grid = $('#destGrid'); let all = [];
    const draw = (region) => {
      const list = region ? all.filter((d) => d.region_type === region) : all;
      render(grid, list.length ? list.map(C.destCard).join('') : C.empty('No destinations yet', 'Please check back soon.'));
      $$('#regionChips .chip').forEach((c) => c.classList.toggle('is-active', c.dataset.region === (region || '')));
    };
    api('destinations').then((r) => { all = r.data; draw(qs().get('region') || ''); }).catch((e) => failBox(grid, e));
    $('#regionChips')?.addEventListener('click', (e) => { const c = e.target.closest('.chip'); if (c) draw(c.dataset.region); });
  };

  /* ===== DESTINATION DETAIL ===== */
  pages['destination-details'] = () => {};

  /* ===== CONTACT ===== */
  pages.contact = async () => {
    const form = $('#contactForm'); const q = qs();
    const [d, c] = await Promise.allSettled([api('destinations', { cacheable: true }), api('tour-categories', { cacheable: true })]);
    if (d.status === 'fulfilled') { fillSelect(form.destination, d.value.data, 'Select destination', 'name', 'name', q.get('destination') || ''); }
    if (c.status === 'fulfilled') { fillSelect(form.tour_type, c.value.data, 'Select tour type', 'name', 'name', q.get('type') || ''); }
    ['travellers', 'message'].forEach((k) => { if (q.get(k) && form[k]) form[k].value = q.get(k); });
    if (q.get('type') && form.tour_type && !form.tour_type.value) { form.tour_type.insertAdjacentHTML('beforeend', C.option(q.get('type'), q.get('type'), true)); }
    const dt = form.travel_date; if (dt) dt.min = new Date().toISOString().slice(0, 10);
    window.YW.bindForm(form, { endpoint: 'enquiries', extra: { source: q.get('custom') ? 'customized' : 'contact' } });
  };

  /* ===== FAQ page (server-rendered) ===== */
  pages.faqs = () => {};

  /* ===== BLOG ===== */
  pages.blog = () => {
    const grid = $('#blogGrid'), pager = $('#blogPager'); let page = +qs().get('page') || 1;
    const load = (p) => api('blogs', { query: { page: p } }).then((r) => {
      render(grid, r.data.length ? r.data.map(C.blogCard).join('') : C.empty('Travel stories are on the way', 'We are working on our first articles. Please check back soon.'));
      pager.innerHTML = C.pagination(r.meta);
    }).catch((e) => failBox(grid, e));
    pager.addEventListener('click', (e) => { const b = e.target.closest('[data-p]'); if (b && !b.disabled) { load(+b.dataset.p); window.scrollTo({ top: 0, behavior: 'smooth' }); } });
    load(page);
  };

  /* ===== BOOKING ===== */
  pages.booking = async () => {
    const root = $('#bookingApp'); const q = qs();
    const st = { step: 1, tour: null, departureId: q.get('departure') || '', preferred: '', adults: +q.get('adults') || 2, children: 0 };
    const stepEls = $$('[data-step]', root), dots = $$('.step-dot', root), sumEl = $('#bkSummary');
    const tourSel = $('#bkTour'), depBox = $('#bkDepartures'), form = $('#bkForm');

    const tours = await api('tours', { query: { per_page: 24, sort: 'newest' }, cacheable: true }).catch(() => ({ data: [] }));
    tourSel.innerHTML = C.option('', 'Select a tour…') + tours.data.map((t) => C.option(t.slug, t.title + ' – ' + t.destination, q.get('tour') === t.slug)).join('');

    const dep = () => st.tour && st.tour.departures.find((d) => String(d.id) === String(st.departureId));
    const price = () => { const d = dep(); return d ? +d.price : (st.tour && st.tour.starting_price !== null ? +st.tour.starting_price : null); };
    const seats = () => st.adults + st.children;

    function drawSummary() {
      const t = st.tour; const d = dep(); const p = price();
      if (!t) { sumEl.innerHTML = '<p class="form-note">Select a tour to see your booking summary.</p>'; return; }
      sumEl.innerHTML = `<img src="${esc(img(t.cover_image))}" alt="${esc(t.title)}" style="border-radius:12px;aspect-ratio:16/10;object-fit:cover;width:100%;margin-bottom:16px"><dl>
        <div><dt>Tour</dt><dd>${esc(t.title)}</dd></div><div><dt>Destination</dt><dd>${esc(t.destination)}</dd></div>
        <div><dt>Travel date</dt><dd>${d ? esc(date(d.departure_date) + ' → ' + date(d.return_date)) : (st.preferred ? esc(date(st.preferred)) + ' (preferred)' : 'To be confirmed')}</dd></div>
        <div><dt>Travellers</dt><dd>${st.adults} adult${st.adults > 1 ? 's' : ''}${st.children ? ', ' + st.children + ' child' + (st.children > 1 ? 'ren' : '') : ''}</dd></div>
        <div><dt>Price per person</dt><dd>${p !== null ? esc(money(p)) : 'Price on request'}</dd></div></dl>
        <div class="total"><span>Estimated total</span><strong>${p !== null ? esc(money(p * seats())) : 'To be confirmed'}</strong></div>
        <p class="form-note" style="margin-top:10px">${p !== null ? 'Estimate based on the listed price for all travellers. The final amount is confirmed by our team.' : 'Our team will share the final quote after reviewing your request.'}</p>`;
    }
    function drawDepartures() {
      const t = st.tour; if (!t) { depBox.innerHTML = ''; return; }
      const open = t.departures.filter((d) => d.status === 'open');
      depBox.innerHTML = (open.length ? `<fieldset class="field full" style="border:0;padding:0;margin:0"><legend style="font-weight:600;color:var(--navy);margin-bottom:10px">Select a departure date</legend><div style="display:grid;gap:10px">${open.map((d) => `
        <label style="display:flex;gap:14px;align-items:center;border:1.5px solid ${String(d.id) === String(st.departureId) ? 'var(--blue)' : 'var(--line)'};border-radius:12px;padding:14px 16px;cursor:pointer">
        <input type="radio" name="departure_id" value="${d.id}" ${String(d.id) === String(st.departureId) ? 'checked' : ''}><span style="flex:1"><strong>${esc(date(d.departure_date))} → ${esc(date(d.return_date))}</strong><br><small style="color:var(--muted)">${d.available_seats} seat(s) left</small></span><strong>${esc(money(d.price))}</strong></label>`).join('')}
        <label style="display:flex;gap:14px;align-items:center;border:1.5px solid ${!st.departureId ? 'var(--blue)' : 'var(--line)'};border-radius:12px;padding:14px 16px;cursor:pointer"><input type="radio" name="departure_id" value="" ${!st.departureId ? 'checked' : ''}><span>My dates are different – I will suggest a preferred date</span></label></div></fieldset>`
        : '<p class="form-note">No fixed departures are listed for this tour yet. Tell us your preferred travel date and our team will confirm what is possible.</p>')
        + (!open.length || !st.departureId ? `<div class="field"><label for="bkPref">Preferred travel date</label><input type="date" id="bkPref" name="preferred_date" min="${new Date().toISOString().slice(0, 10)}" value="${esc(st.preferred)}"><span class="err"></span></div>` : '');
    }
    async function loadTour(slug) {
      if (!slug) { st.tour = null; drawDepartures(); drawSummary(); return; }
      depBox.innerHTML = C.loader();
      try { st.tour = (await api('tours/' + slug)).data; } catch (e) { st.tour = null; depBox.innerHTML = ''; window.YW.toast(e.message, 'err'); }
      if (st.tour && st.departureId && !dep()) st.departureId = '';
      drawDepartures(); drawSummary();
    }
    function drawTravellers() {
      const extra = Math.max(0, seats() - 1); const box = $('#bkTravellers');
      const cur = $$('.trav-row', box).map((r) => $$('input,select', r).map((i) => i.value));
      box.innerHTML = Array.from({ length: extra }, (_, i) => `<div class="trav-row"><div class="field"><label>Traveller ${i + 2} name</label><input name="t_name_${i}" maxlength="120" value="${esc(cur[i]?.[0] || '')}"></div>
        <div class="field"><label>Age</label><input name="t_age_${i}" type="number" min="0" max="120" value="${esc(cur[i]?.[1] || '')}"></div>
        <div class="field"><label>Gender</label><select name="t_gender_${i}">${['', 'male', 'female', 'other'].map((g) => `<option value="${g}" ${cur[i]?.[2] === g ? 'selected' : ''}>${g ? g[0].toUpperCase() + g.slice(1) : 'Select'}</option>`).join('')}</select></div></div>`).join('');
    }
    function go(n) {
      st.step = n; stepEls.forEach((s) => (s.hidden = +s.dataset.step !== n));
      dots.forEach((d, i) => { d.classList.toggle('is-active', i + 1 === n); d.classList.toggle('is-done', i + 1 < n); });
      if (n === 3) drawReview();
      root.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    function collect() {
      const fd = new FormData(form);
      const travellers = []; for (let i = 0; i < Math.max(0, seats() - 1); i++) { const n = (fd.get('t_name_' + i) || '').trim(); if (n) travellers.push({ full_name: n, age: fd.get('t_age_' + i) || null, gender: fd.get('t_gender_' + i) || null }); }
      return { tour_id: st.tour.id, departure_id: st.departureId || null, preferred_date: st.departureId ? null : (st.preferred || null), customer_name: (fd.get('customer_name') || '').trim(), email: (fd.get('email') || '').trim(),
        mobile: (fd.get('mobile') || '').trim(), adults: st.adults, children: st.children, special_requirements: (fd.get('special_requirements') || '').trim(), travellers, website: fd.get('website') || '' };
    }
    function drawReview() {
      const b = collect(), d = dep(), p = price();
      $('#bkReview').innerHTML = `<dl class="review-list"><div><dt>Tour</dt><dd>${esc(st.tour.title)}</dd></div><div><dt>Travel date</dt><dd>${d ? esc(date(d.departure_date) + ' → ' + date(d.return_date)) : (st.preferred ? esc(date(st.preferred)) + ' (preferred)' : 'To be confirmed')}</dd></div>
        <div><dt>Lead traveller</dt><dd>${esc(b.customer_name)}</dd></div><div><dt>Email</dt><dd>${esc(b.email)}</dd></div><div><dt>Mobile</dt><dd>${esc(b.mobile)}</dd></div>
        <div><dt>Travellers</dt><dd>${b.adults} adult(s), ${b.children} child(ren)</dd></div>${b.travellers.length ? `<div><dt>Other travellers</dt><dd>${b.travellers.map((t) => esc(t.full_name)).join(', ')}</dd></div>` : ''}
        ${b.special_requirements ? `<div><dt>Special requirements</dt><dd>${esc(b.special_requirements)}</dd></div>` : ''}<div><dt>Estimated total</dt><dd>${p !== null ? esc(money(p * seats())) : 'To be confirmed'}</dd></div></dl>`;
    }

    // events
    tourSel.addEventListener('change', () => { st.departureId = ''; loadTour(tourSel.value); });
    depBox.addEventListener('change', (e) => {
      if (e.target.name === 'departure_id') { st.departureId = e.target.value; drawDepartures(); drawSummary(); }
      if (e.target.name === 'preferred_date') { st.preferred = e.target.value; drawSummary(); }
    });
    form.addEventListener('input', (e) => {
      if (e.target.name === 'adults') { st.adults = Math.max(1, Math.min(30, +e.target.value || 1)); drawTravellers(); drawSummary(); }
      if (e.target.name === 'children') { st.children = Math.max(0, Math.min(30, +e.target.value || 0)); drawTravellers(); drawSummary(); }
    });
    $('[data-next="1"]').addEventListener('click', () => {
      if (!st.tour) { window.YW.toast('Please select a tour to continue.', 'err'); tourSel.focus(); return; }
      const open = st.tour.departures.filter((d) => d.status === 'open');
      if (open.length && !st.departureId && !st.preferred) { window.YW.toast('Select a departure or choose a preferred date.', 'err'); return; }
      go(2);
    });
    $('[data-back="2"]').addEventListener('click', () => go(1));
    $('[data-next="2"]').addEventListener('click', () => {
      window.YW.clearErrors(form); const errs = window.YW.validate(form);
      if (Object.keys(errs).length) { window.YW.showErrors(form, errs, 'Please correct the highlighted fields.'); return; }
      go(3);
    });
    $('[data-back="3"]').addEventListener('click', () => go(2));
    $('#bkSubmit').addEventListener('click', async (e) => {
      const btn = e.currentTarget; btn.classList.add('is-loading'); const alert = $('#bkAlert'); alert.className = 'alert';
      try {
        const res = await api('bookings', { method: 'POST', body: collect() });
        sessionStorage.setItem('yw_booking', JSON.stringify(Object.assign({}, res.data, { tour_slug: st.tour.slug, email: collect().email })));
        location.href = url('booking-confirmation?ref=' + encodeURIComponent(res.data.reference));
      } catch (err) {
        alert.textContent = err.message + (err.errors && Object.keys(err.errors).length ? ' ' + Object.values(err.errors).join(' ') : ''); alert.className = 'alert alert--err is-shown';
        window.YW.toast(err.message, 'err'); btn.classList.remove('is-loading');
        if (err.status === 409) { go(1); loadTour(st.tour.slug); }
      }
    });
    form.addEventListener('submit', (e) => e.preventDefault());
    form.noValidate = true;
    form.adults.value = st.adults; drawTravellers(); drawSummary();
    if (q.get('tour')) await loadTour(q.get('tour')); else go(1);
  };

  /* ===== BOOKING CONFIRMATION ===== */
  pages['booking-confirmation'] = () => {
    const ref = (qs().get('ref') || '').toUpperCase(); const box = $('#confirmBox'), lookup = $('#lookupForm');
    let saved = null; try { saved = JSON.parse(sessionStorage.getItem('yw_booking') || 'null'); } catch (e) { /* ignore */ }
    const showResult = (b) => {
      lookup.hidden = true;
      const paid = b.payment_status;
      box.innerHTML = `<div class="confirm"><div class="confirm__icon">${icon('check')}</div><h2>Booking request received</h2>
        <p class="lead">Thank you! Your request is saved with status <strong>${esc(b.booking_status)}</strong>. It is not a confirmed booking until our team confirms availability${b.total_amount ? ' and payment' : ''}.</p>
        <div class="ref-box"><small>Your booking reference</small><strong>${esc(b.reference)}</strong></div>
        <p class="form-note">Payment status: <strong>${esc(paid)}</strong>. We have not collected any payment online. Our team will contact you with payment details.</p>
        <p>Keep this reference. You can check your request status any time with the email or mobile number used for the booking.</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap"><a class="btn btn--primary" href="${url('tours')}">Explore more tours</a><a class="btn btn--ghost" href="${url('contact')}">Contact us</a></div></div>`;
    };
    if (saved && saved.reference === ref) { showResult(saved); return; }
    $('#confirmIntro').hidden = false;
    if (ref && lookup.reference) lookup.reference.value = ref;
    lookup.addEventListener('submit', async (e) => {
      e.preventDefault(); window.YW.clearErrors(lookup);
      const f = window.YW.formData(lookup); const btn = lookup.querySelector('[type=submit]'); btn.classList.add('is-loading');
      try {
        const contact = f.contact || ''; const isEmail = contact.includes('@');
        const r = await api('bookings/' + encodeURIComponent((f.reference || '').toUpperCase()), { query: isEmail ? { email: contact } : { mobile: contact } });
        const b = r.data; lookup.hidden = true;
        box.innerHTML = `<div class="card confirm"><h2>Booking ${esc(b.reference)}</h2><dl class="review-list" style="text-align:left"><div><dt>Tour</dt><dd>${esc(b.tour)}</dd></div>
          <div><dt>Travel date</dt><dd>${esc(b.departure_date ? date(b.departure_date) + ' → ' + date(b.return_date) : (b.preferred_date ? date(b.preferred_date) + ' (preferred)' : 'To be confirmed'))}</dd></div>
          <div><dt>Travellers</dt><dd>${b.adults} adult(s), ${b.children} child(ren)</dd></div><div><dt>Booking status</dt><dd>${esc(b.booking_status)}</dd></div><div><dt>Payment status</dt><dd>${esc(b.payment_status)}</dd></div>
          <div><dt>Total</dt><dd>${b.total_amount ? esc(money(b.total_amount)) : 'To be confirmed'}</dd></div></dl></div>`;
      } catch (err) { window.YW.showErrors(lookup, {}, err.message); } finally { btn.classList.remove('is-loading'); }
    });
  };

  document.addEventListener('yw:ready', () => {
    const p = document.body.dataset.page; if (pages[p]) pages[p]();
  });
})();
