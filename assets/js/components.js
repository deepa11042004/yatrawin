/* HTML templates for API-driven content (mirrors includes/components.php). */
(function () {
  'use strict';
  const { esc, img, url, money, date, icon } = window.YW;
  const dur = (t) => `${t.duration_days} Day${t.duration_days > 1 ? 's' : ''}${+t.duration_nights ? ` / ${t.duration_nights} Night${t.duration_nights > 1 ? 's' : ''}` : ''}`;

  window.YWC = {
    loader: () => '<div class="loader" role="status" aria-label="Loading"></div>',
    empty: (title, text, cta = '') => `<div class="empty"><h3>${esc(title)}</h3><p>${esc(text)}</p>${cta}</div>`,
    stars: (n) => `<span class="rating" aria-label="${n} out of 5">${[1, 2, 3, 4, 5].map((i) => icon('star', i <= n ? '' : 'off')).join('')}</span>`,

    tourCard(t) {
      const price = t.starting_price !== null ? `<span class="price-from">From</span><strong>${esc(money(t.starting_price))}</strong><span class="price-pp">/ person</span>` : '<strong class="price-req">Price on request</strong>';
      const href = url('tours/' + t.slug);
      return `<article class="tour-card reveal"><a class="tour-card__media" href="${esc(href)}"><img src="${esc(img(t.cover_image))}" alt="${esc(t.title + ' – ' + t.destination)}" loading="lazy" width="800" height="600"><span class="badge">${esc(t.category)}</span></a>
        <div class="tour-card__body"><p class="tour-card__dest">${icon('pin')}${esc(t.destination)}</p><h3><a href="${esc(href)}">${esc(t.title)}</a></h3>
        <ul class="tour-card__meta"><li>${icon('clock')}${esc(dur(t))}</li><li>${icon('calendar')}${esc(t.next_departure ? date(t.next_departure) : 'Dates to be announced')}</li></ul>
        <div class="tour-card__foot"><div class="price">${price}</div><div class="tour-card__actions"><a class="btn btn--ghost btn--sm" href="${esc(href)}">View Details</a><a class="btn btn--primary btn--sm" href="${esc(url('booking?tour=' + t.slug))}">Book Now</a></div></div></div></article>`;
    },
    destCard(d) {
      return `<a class="dest-card reveal" href="${esc(url('destinations/' + d.slug))}"><div class="dest-card__img"><img src="${esc(img(d.card_image))}" alt="${esc(d.name + ', ' + (d.state || d.country))}" loading="lazy" width="800" height="560"></div>
        <div class="dest-card__body"><span class="dest-card__loc">${icon('pin')}${esc(d.state || d.country)}</span><h3>${esc(d.name)}</h3><p>${esc(d.short_description)}</p></div><span class="dest-card__go" aria-hidden="true">${icon('arrow')}</span></a>`;
    },
    depCard(d) {
      const full = d.status === 'full' || +d.available_seats <= 0;
      const href = url('tours/' + d.slug);
      return `<article class="dep-card reveal"><img src="${esc(img(d.cover_image))}" alt="${esc(d.title)}" loading="lazy" width="480" height="340">
        <div><p class="tour-card__dest">${icon('pin')}${esc(d.destination)}</p><h3><a href="${esc(href)}">${esc(d.title)}</a></h3>
        <div class="dep-card__meta"><span>${icon('calendar')}${esc(date(d.departure_date))} → ${esc(date(d.return_date))}</span><span>${icon('clock')}${d.duration_days}D / ${d.duration_nights}N</span>
        <span>${icon('users')}${full ? '<span class="pill pill--bad">Sold out</span>' : `<span class="pill ${+d.available_seats <= 5 ? 'pill--warn' : ''}">${d.available_seats} of ${d.total_seats} seats left</span>`}</span>${d.group_size ? `<span>${icon('users')}Group size: ${esc(d.group_size)}</span>` : ''}</div></div>
        <div class="dep-card__act"><div class="price"><span class="price-from">From</span><strong>${esc(money(d.price))}</strong><span class="price-pp">/ person</span></div>
        <a class="btn btn--ghost btn--sm" href="${esc(href)}">View Tour</a>${full ? '' : `<a class="btn btn--primary btn--sm" href="${esc(url('booking?tour=' + d.slug + '&departure=' + d.departure_id))}">Reserve Your Seat</a>`}</div></article>`;
    },
    testimonial(t) {
      const initials = t.customer_name.split(/\s+/).map((w) => w[0]).slice(0, 2).join('').toUpperCase();
      return `<figure class="testi reveal">${YWC.stars(+t.rating)}<p>“${esc(t.review)}”</p><figcaption class="testi__who">${t.image ? `<img src="${esc(img(t.image))}" alt="${esc(t.customer_name)}" loading="lazy" width="52" height="52">` : `<span class="testi__avatar" aria-hidden="true">${esc(initials)}</span>`}
        <div><strong>${esc(t.customer_name)}</strong>${t.tour_name ? `<span>${esc(t.tour_name)}</span>` : ''}</div></figcaption></figure>`;
    },
    faq(f) {
      return `<div class="acc-item"><button class="acc-btn" aria-expanded="false">${esc(f.question)}${icon('plus')}</button><div class="acc-panel"><div class="acc-panel__in">${esc(f.answer)}</div></div></div>`;
    },
    blogCard(b) {
      return `<article class="blog-card reveal"><a href="${esc(url('blog/' + b.slug))}"><img src="${esc(img(b.featured_image, 'assets/images/photos/viewpoint.webp'))}" alt="${esc(b.title)}" loading="lazy" width="640" height="400"></a>
        <div class="blog-card__body"><small>${esc(b.category || 'Travel')} · ${esc(date(b.published_at))}</small><h3><a href="${esc(url('blog/' + b.slug))}">${esc(b.title)}</a></h3><p>${esc(b.excerpt || '')}</p></div></article>`;
    },
    pagination(meta, onPage) {
      const pages = meta.pages; if (pages <= 1) return '';
      let html = `<button data-p="${meta.page - 1}" ${meta.page <= 1 ? 'disabled' : ''} aria-label="Previous page">${icon('chev-l')}</button>`;
      for (let i = 1; i <= pages; i++) {
        if (i === 1 || i === pages || Math.abs(i - meta.page) <= 1) html += `<button data-p="${i}" class="${i === meta.page ? 'is-current' : ''}" ${i === meta.page ? 'aria-current="page"' : ''}>${i}</button>`;
        else if (Math.abs(i - meta.page) === 2) html += '<button disabled>…</button>';
      }
      return html + `<button data-p="${meta.page + 1}" ${meta.page >= pages ? 'disabled' : ''} aria-label="Next page">${icon('chev-r')}</button>`;
    },
    option: (v, l, sel) => `<option value="${esc(v)}"${sel ? ' selected' : ''}>${esc(l)}</option>`,
  };
})();
