/* Yatrawin admin: config-driven CRUD UI on top of /api/v1/admin/*. */
(function () {
  'use strict';
  const { esc, api, $, $$, toast } = window.YW;
  const MODULE = document.body.dataset.module, app = $('#app');
  let OPTIONS = {};

  const money = (v) => (v === null || v === undefined || v === '') ? '—' : '₹' + Number(v).toLocaleString('en-IN');
  const dt = (v) => v ? new Date(v.replace(' ', 'T')).toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—';
  const dOnly = (v) => v ? new Date(v.replace(' ', 'T')).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
  const COLORS = { published: 'green', open: 'green', confirmed: 'green', successful: 'green', converted: 'green', completed: 'blue', contacted: 'blue', new: 'orange', pending: 'orange', draft: 'orange', full: 'orange', cancelled: 'red', failed: 'red', closed: 'red', refunded: 'red' };
  const badge = (v) => v ? `<span class="badge b-${COLORS[v] || 'blue'}">${esc(String(v).replace(/-/g, ' '))}</span>` : '—';
  const yn = (v) => (+v ? '<span class="badge b-green">Yes</span>' : '<span class="badge">No</span>');
  const thumb = (p) => p ? `<img class="thumb" src="${esc(window.YW.img(p))}" alt="">` : '—';
  const opts = (arr) => arr.map((v) => ({ value: v, label: String(v).replace(/-/g, ' ').replace(/^./, (c) => c.toUpperCase()) }));
  const CATS = ['general', 'tour-packages', 'group-tours', 'booking', 'payments', 'cancellation-refunds', 'travel-information'];

  /* ================= module configs ================= */
  const MODULES = {
    tours: {
      title: 'Tours', api: 'admin/tours', singular: 'tour', search: true,
      columns: [{ label: 'Tour', render: (r) => `<strong>${esc(r.title)}</strong><br><small class="muted">/${esc(r.slug)}</small>` }, { label: 'Destination', key: 'destination' }, { label: 'Category', key: 'category' },
        { label: 'Duration', render: (r) => `${r.duration_days}D/${r.duration_nights}N` }, { label: 'From', render: (r) => money(r.starting_price) }, { label: 'Status', render: (r) => badge(r.status) }, { label: 'Featured', render: (r) => yn(r.is_featured) }],
      filters: [{ name: 'status', label: 'All statuses', options: opts(['published', 'draft']) }, { name: 'destination_id', label: 'All destinations', from: 'destinations' }, { name: 'category_id', label: 'All categories', from: 'categories' }],
      actions: [{ label: 'View', href: (r) => window.YW.url('tours/' + r.slug), only: (r) => r.status === 'published' }],
      fields: [
        { name: 'title', label: 'Tour title', required: true, full: true }, { name: 'destination_id', label: 'Destination', type: 'select', from: 'destinations', required: true }, { name: 'category_id', label: 'Tour category', type: 'select', from: 'categories', required: true },
        { name: 'short_description', label: 'Short description', type: 'textarea', required: true, full: true, rows: 2 }, { name: 'overview', label: 'Tour overview', type: 'textarea', full: true, rows: 5 },
        { name: 'duration_days', label: 'Days', type: 'number', required: true, min: 1, value: 5 }, { name: 'duration_nights', label: 'Nights', type: 'number', min: 0, value: 4 },
        { name: 'starting_price', label: 'Starting price (₹ per person)', type: 'number', hint: 'Leave blank to show “Price on request”. Departures can carry their own price.' }, { name: 'status', label: 'Status', type: 'select', options: opts(['draft', 'published']), value: 'draft', required: true },
        { name: 'is_group_tour', label: 'This is a group tour', type: 'checkbox' }, { name: 'is_featured', label: 'Feature on homepage', type: 'checkbox' },
        { name: 'accommodation', label: 'Accommodation details', type: 'textarea', full: true, rows: 2 }, { name: 'cover_image', label: 'Cover image', type: 'image' }, { name: 'images', label: 'Gallery images', type: 'images', full: true },
        { type: 'section', label: 'Content lists' }, { name: 'highlights', label: 'Highlights', type: 'lines', hint: 'One per line', full: true }, { name: 'itinerary', label: 'Day-wise itinerary', type: 'itinerary', full: true },
        { name: 'inclusions', label: 'Inclusions', type: 'lines', hint: 'One per line' }, { name: 'exclusions', label: 'Exclusions', type: 'lines', hint: 'One per line' }, { name: 'important_info', label: 'Important information', type: 'textarea', full: true },
        { type: 'section', label: 'SEO' }, { name: 'slug', label: 'URL slug', hint: 'Leave blank to generate from the title' }, { name: 'seo_title', label: 'SEO title' }, { name: 'meta_description', label: 'Meta description', type: 'textarea', full: true, rows: 2 }],
    },
    departures: {
      title: 'Group departures', api: 'admin/departures', singular: 'departure', search: true,
      columns: [{ label: 'Tour', key: 'tour' }, { label: 'Departure', render: (r) => dOnly(r.departure_date) }, { label: 'Return', render: (r) => dOnly(r.return_date) }, { label: 'Price', render: (r) => money(r.price) },
        { label: 'Seats left', render: (r) => `${r.available_seats} / ${r.total_seats}` }, { label: 'Status', render: (r) => badge(r.status) }],
      filters: [{ name: 'status', label: 'All statuses', options: opts(['open', 'full', 'cancelled', 'completed']) }, { name: 'tour_id', label: 'All tours', from: 'tours' }],
      fields: [{ name: 'tour_id', label: 'Tour', type: 'select', from: 'tours', required: true, full: true }, { name: 'departure_date', label: 'Departure date', type: 'date', required: true }, { name: 'return_date', label: 'Return date', type: 'date', required: true },
        { name: 'price', label: 'Price per person (₹)', type: 'number', required: true, min: 0 }, { name: 'group_size', label: 'Group size (optional)', hint: 'e.g. 12–20' },
        { name: 'total_seats', label: 'Total seats', type: 'number', required: true, min: 0 }, { name: 'available_seats', label: 'Available seats', type: 'number', required: true, min: 0, hint: 'Reduced automatically when bookings are made.' },
        { name: 'status', label: 'Departure status', type: 'select', options: opts(['open', 'full', 'cancelled', 'completed']), value: 'open', required: true }],
    },
    destinations: {
      title: 'Destinations', api: 'admin/destinations', singular: 'destination', search: true,
      columns: [{ label: 'Destination', render: (r) => `<strong>${esc(r.name)}</strong><br><small class="muted">/${esc(r.slug)}</small>` }, { label: 'Location', render: (r) => esc(r.state ? r.state + ', ' + r.country : r.country) },
        { label: 'Region', render: (r) => badge(r.region_type) }, { label: 'Tours', key: 'tours' }, { label: 'Featured', render: (r) => yn(r.is_featured) }, { label: 'Published', render: (r) => yn(r.is_published) }],
      filters: [{ name: 'region_type', label: 'All regions', options: opts(['india', 'international']) }, { name: 'is_published', label: 'Any visibility', options: [{ value: '1', label: 'Published' }, { value: '0', label: 'Hidden' }] }],
      actions: [{ label: 'View', href: (r) => window.YW.url('destinations/' + r.slug), only: (r) => +r.is_published }],
      fields: [{ name: 'name', label: 'Destination name', required: true }, { name: 'country', label: 'Country', required: true, value: 'India' }, { name: 'state', label: 'State / region' }, { name: 'region_type', label: 'Region type', type: 'select', options: [{ value: 'india', label: 'India' }, { value: 'international', label: 'International' }], required: true },
        { name: 'short_description', label: 'Short description', type: 'textarea', required: true, full: true, rows: 2 }, { name: 'introduction', label: 'Introduction', type: 'textarea', full: true }, { name: 'about', label: 'About the destination', type: 'textarea', full: true, rows: 5 },
        { name: 'best_time_to_visit', label: 'Best time to visit', full: true }, { name: 'travel_information', label: 'Travel information', type: 'textarea', full: true },
        { name: 'card_image', label: 'Card image', type: 'image' }, { name: 'hero_image', label: 'Hero image', type: 'image' }, { name: 'images', label: 'Gallery images', type: 'images', full: true },
        { name: 'attractions', label: 'Popular attractions', type: 'lines', hint: 'One per line. Optional description after “ | ”' }, { name: 'things_to_do', label: 'Things to do', type: 'lines', hint: 'One per line. Optional description after “ | ”' },
        { name: 'sort_order', label: 'Sort order', type: 'number', value: 0 }, { name: 'is_featured', label: 'Featured on homepage', type: 'checkbox' }, { name: 'is_published', label: 'Published', type: 'checkbox', value: true },
        { type: 'section', label: 'SEO' }, { name: 'slug', label: 'URL slug', hint: 'Leave blank to generate' }, { name: 'seo_title', label: 'SEO title' }, { name: 'meta_description', label: 'Meta description', type: 'textarea', full: true, rows: 2 }],
    },
    bookings: {
      title: 'Bookings', api: 'admin/bookings', singular: 'booking', search: true, noCreate: true, noDelete: true, dates: true, exportable: true, editLabel: 'Manage',
      columns: [{ label: 'Reference', render: (r) => `<strong>${esc(r.reference)}</strong>` }, { label: 'Customer', render: (r) => `${esc(r.customer_name)}<br><small class="muted">${esc(r.email)} · ${esc(r.mobile)}</small>` }, { label: 'Tour', key: 'tour' },
        { label: 'Departure', render: (r) => dOnly(r.departure_date) }, { label: 'Pax', render: (r) => `${r.adults}A ${r.children}C` }, { label: 'Total', render: (r) => money(r.total_amount) },
        { label: 'Booking', render: (r) => badge(r.booking_status) }, { label: 'Payment', render: (r) => badge(r.payment_status) }, { label: 'Created', render: (r) => dOnly(r.created_at) }],
      filters: [{ name: 'booking_status', label: 'All booking statuses', options: opts(['pending', 'confirmed', 'cancelled', 'completed']) }, { name: 'payment_status', label: 'All payment statuses', options: opts(['pending', 'successful', 'failed', 'refunded']) }],
      fields: [{ type: 'info', render: (b) => `<dl class="kv"><dt>Reference</dt><dd><strong>${esc(b.reference)}</strong></dd><dt>Tour</dt><dd>${esc(b.tour)}</dd><dt>Departure</dt><dd>${b.departure_date ? dOnly(b.departure_date) + ' → ' + dOnly(b.return_date) : 'No fixed departure' + (b.preferred_date ? ' · preferred ' + dOnly(b.preferred_date) : '')}</dd>
        <dt>Customer</dt><dd>${esc(b.customer_name)}</dd><dt>Email</dt><dd><a href="mailto:${esc(b.email)}">${esc(b.email)}</a></dd><dt>Mobile</dt><dd><a href="tel:${esc(b.mobile)}">${esc(b.mobile)}</a></dd><dt>Travellers</dt><dd>${b.adults} adult(s), ${b.children} child(ren)</dd>
        <dt>Traveller list</dt><dd>${b.travellers.map((t) => esc(t.full_name) + (t.age ? ' (' + t.age + ')' : '') + (+t.is_lead ? ' – lead' : '')).join('<br>') || '—'}</dd><dt>Price / person</dt><dd>${money(b.price_per_person)}</dd><dt>Total amount</dt><dd><strong>${money(b.total_amount)}</strong></dd>
        <dt>Special requirements</dt><dd>${esc(b.special_requirements || '—')}</dd><dt>Seats held</dt><dd>${b.seats_held}</dd><dt>Created</dt><dd>${dt(b.created_at)}</dd><dt>Payment records</dt><dd>${b.payments.map((p) => `${badge(p.status)} ${esc(p.gateway)} ${esc(p.transaction_ref || '')} · ${dt(p.created_at)}`).join('<br>') || '—'}</dd></dl>` },
        { type: 'section', label: 'Update booking' }, { name: 'booking_status', label: 'Booking status', type: 'select', options: opts(['pending', 'confirmed', 'cancelled', 'completed']), required: true }, { name: 'payment_status', label: 'Payment status', type: 'select', options: opts(['pending', 'successful', 'failed', 'refunded']), required: true, hint: 'Only mark “successful” after you have verified the payment yourself.' },
        { name: 'transaction_ref', label: 'Transaction reference (optional)', hint: 'Recorded with the payment status change.' }, { name: 'internal_notes', label: 'Internal notes', type: 'textarea', full: true }],
    },
    enquiries: {
      title: 'Enquiries', api: 'admin/enquiries', singular: 'enquiry', search: true, noCreate: true, dates: true, exportable: true, editLabel: 'View',
      columns: [{ label: 'Name', render: (r) => `<strong>${esc(r.name)}</strong><br><small class="muted">${esc(r.email || '')} ${esc(r.mobile)}</small>` }, { label: 'Destination', render: (r) => esc(r.destination || '—') }, { label: 'Travel date', render: (r) => dOnly(r.travel_date) },
        { label: 'Pax', render: (r) => r.travellers || '—' }, { label: 'Source', render: (r) => badge(r.source) }, { label: 'Status', render: (r) => badge(r.status) }, { label: 'Received', render: (r) => dt(r.created_at) }],
      filters: [{ name: 'status', label: 'All statuses', options: opts(['new', 'contacted', 'converted', 'closed']) }, { name: 'source', label: 'All sources', options: opts(['contact', 'hero', 'group', 'customized', 'tour']) }],
      quick: [{ label: 'Contacted', status: 'contacted' }, { label: 'Converted', status: 'converted' }],
      fields: [{ type: 'info', render: (e) => `<dl class="kv"><dt>Name</dt><dd>${esc(e.name)}</dd><dt>Email</dt><dd>${e.email ? `<a href="mailto:${esc(e.email)}">${esc(e.email)}</a>` : '—'}</dd><dt>Mobile</dt><dd><a href="tel:${esc(e.mobile)}">${esc(e.mobile)}</a></dd>
        <dt>Destination</dt><dd>${esc(e.destination || '—')}</dd><dt>Travel date</dt><dd>${dOnly(e.travel_date)}</dd><dt>Travellers</dt><dd>${e.travellers || '—'}</dd><dt>Tour type</dt><dd>${esc(e.tour_type || '—')}</dd><dt>Budget</dt><dd>${esc(e.budget || '—')}</dd>
        <dt>Related tour</dt><dd>${esc(e.tour || '—')}</dd><dt>Message</dt><dd>${esc(e.message || '—')}</dd><dt>Source</dt><dd>${esc(e.source)}</dd><dt>Received</dt><dd>${dt(e.created_at)}</dd></dl>` },
        { type: 'section', label: 'Follow-up' }, { name: 'status', label: 'Status', type: 'select', options: opts(['new', 'contacted', 'converted', 'closed']), required: true }, { name: 'followup_notes', label: 'Follow-up notes', type: 'textarea', full: true }],
    },
    testimonials: {
      title: 'Testimonials', api: 'admin/testimonials', singular: 'testimonial', search: true,
      columns: [{ label: 'Customer', key: 'customer_name' }, { label: 'Rating', render: (r) => '★'.repeat(r.rating) }, { label: 'Tour', render: (r) => esc(r.tour_name || '—') }, { label: 'Displayed', render: (r) => yn(r.is_active) }],
      fields: [{ name: 'customer_name', label: 'Customer name', required: true }, { name: 'tour_name', label: 'Tour / destination' }, { name: 'rating', label: 'Rating', type: 'select', options: [5, 4, 3, 2, 1].map((n) => ({ value: n, label: n + ' stars' })), required: true, value: 5 },
        { name: 'sort_order', label: 'Sort order', type: 'number', value: 0 }, { name: 'review', label: 'Review (genuine, verified reviews only)', type: 'textarea', required: true, full: true }, { name: 'image', label: 'Customer image (optional)', type: 'image' }, { name: 'is_active', label: 'Display on website', type: 'checkbox', value: true }],
    },
    gallery: {
      title: 'Gallery images', api: 'admin/gallery', singular: 'image', search: true,
      columns: [{ label: 'Image', render: (r) => thumb(r.image) }, { label: 'Title', render: (r) => esc(r.title || '—') }, { label: 'Category', render: (r) => esc(r.category || '—') }, { label: 'Order', key: 'sort_order' }, { label: 'Displayed', render: (r) => yn(r.is_active) }],
      fields: [{ name: 'image', label: 'Image', type: 'image', required: true, full: true }, { name: 'title', label: 'Title / caption' }, { name: 'category', label: 'Category' }, { name: 'alt_text', label: 'Alt text (describe the image)', full: true },
        { name: 'sort_order', label: 'Sort order', type: 'number', value: 0 }, { name: 'is_active', label: 'Display on website', type: 'checkbox', value: true }],
    },
    faqs: {
      title: 'FAQs', api: 'admin/faqs', singular: 'FAQ', search: true,
      columns: [{ label: 'Category', render: (r) => badge(r.category) }, { label: 'Question', key: 'question' }, { label: 'Order', key: 'sort_order' }, { label: 'Active', render: (r) => yn(r.is_active) }],
      filters: [{ name: 'category', label: 'All categories', options: opts(CATS) }],
      fields: [{ name: 'category', label: 'Category', type: 'select', required: true, options: opts(CATS) }, { name: 'sort_order', label: 'Sort order', type: 'number', value: 0 },
        { name: 'question', label: 'Question', required: true, full: true }, { name: 'answer', label: 'Answer', type: 'textarea', required: true, full: true, rows: 5 },
        { name: 'tour_id', label: 'Attach to a tour (optional)', type: 'select', from: 'tours', hint: 'Shown only on that tour page' }, { name: 'destination_id', label: 'Attach to a destination (optional)', type: 'select', from: 'destinations' }, { name: 'is_active', label: 'Active', type: 'checkbox', value: true }],
    },
    blogs: {
      title: 'Blog posts', api: 'admin/blogs', singular: 'post', search: true, extra: 'blogCategories',
      columns: [{ label: 'Title', render: (r) => `<strong>${esc(r.title)}</strong><br><small class="muted">/blog/${esc(r.slug)}</small>` }, { label: 'Category', render: (r) => esc(r.category || '—') }, { label: 'Status', render: (r) => badge(r.status) }, { label: 'Published', render: (r) => dt(r.published_at) }],
      filters: [{ name: 'status', label: 'All statuses', options: opts(['published', 'draft']) }],
      actions: [{ label: 'View', href: (r) => window.YW.url('blog/' + r.slug), only: (r) => r.status === 'published' }],
      fields: [{ name: 'title', label: 'Title', required: true, full: true }, { name: 'category_id', label: 'Category', type: 'select', from: 'blog_categories' }, { name: 'tags', label: 'Tags', hint: 'Comma separated' },
        { name: 'excerpt', label: 'Excerpt', type: 'textarea', full: true, rows: 2 }, { name: 'content', label: 'Content', type: 'textarea', required: true, full: true, rows: 12, hint: 'Basic HTML allowed: p, h2, h3, ul, ol, li, strong, em, a, img, blockquote.' },
        { name: 'featured_image', label: 'Featured image', type: 'image' }, { name: 'status', label: 'Status', type: 'select', options: opts(['draft', 'published']), value: 'draft', required: true }, { name: 'published_at', label: 'Publish date', type: 'datetime-local', hint: 'Blank = now when published' },
        { type: 'section', label: 'SEO' }, { name: 'slug', label: 'URL slug' }, { name: 'seo_title', label: 'SEO title' }, { name: 'meta_description', label: 'Meta description', type: 'textarea', full: true, rows: 2 }],
      prepare: (r) => { if (r.published_at) r.published_at = r.published_at.replace(' ', 'T').slice(0, 16); return r; },
    },
    users: {
      title: 'Admin users', api: 'admin/users', singular: 'user', noSearch: true,
      columns: [{ label: 'Name', key: 'name' }, { label: 'Email', key: 'email' }, { label: 'Role', render: (r) => `<span class="badge">${esc(r.role)}</span>` }, { label: 'Active', render: (r) => yn(r.is_active) }, { label: 'Last login', render: (r) => dt(r.last_login_at) }],
      fields: [{ name: 'name', label: 'Full name', required: true }, { name: 'email', label: 'Email', type: 'email', required: true }, { name: 'role_id', label: 'Role', type: 'select', from: 'roles', required: true, hint: 'Super Admin: everything · Manager: everything except users & settings · Editor: content only' },
        { name: 'password', label: 'Password', type: 'password', hint: 'Minimum 10 characters. On edit, leave blank to keep the current password.', createRequired: true }, { name: 'is_active', label: 'Active', type: 'checkbox', value: true }],
    },
  };

  /* ================= helpers ================= */
  const optionsFor = (f) => f.options || (OPTIONS[f.from] || []).map((o) => ({ value: o.id, label: o.name }));
  async function upload(file) {
    const fd = new FormData(); fd.append('file', file);
    const res = await fetch(window.YW.apiBase + '/admin/uploads', { method: 'POST', body: fd, headers: { 'X-CSRF-Token': window.YW.csrf }, credentials: 'same-origin' });
    const j = await res.json().catch(() => null);
    if (!res.ok || !j || !j.success) throw { message: (j && j.message) || 'Upload failed' };
    return j.data.path;
  }

  /** Build a form control for a field. Returns { el, get }. */
  function control(f, value, isNew) {
    const id = 'f_' + f.name; const wrap = document.createElement('div');
    wrap.className = 'fld' + (f.full ? ' full' : '') + (f.type === 'checkbox' ? ' chk' : '');
    const req = (f.required || (f.createRequired && isNew)) ? ' <span class="req">*</span>' : '';
    const hint = f.hint ? `<div class="hint">${esc(f.hint)}</div>` : ''; const err = '<div class="err"></div>';
    let get;
    const t = f.type || 'text';
    if (t === 'checkbox') {
      wrap.innerHTML = `<label><input type="checkbox" id="${id}" ${(value === undefined ? f.value : +value) ? 'checked' : ''}> ${esc(f.label)}</label>${hint}`;
      get = () => wrap.querySelector('input').checked;
    } else if (t === 'textarea' || t === 'lines') {
      const v = Array.isArray(value) ? value.join('\n') : (value ?? f.value ?? '');
      wrap.innerHTML = `<label for="${id}">${esc(f.label)}${req}</label><textarea id="${id}" rows="${f.rows || 4}">${esc(v)}</textarea>${hint}${err}`;
      get = t === 'lines' ? () => wrap.querySelector('textarea').value.split('\n').map((s) => s.trim()).filter(Boolean) : () => wrap.querySelector('textarea').value;
    } else if (t === 'select') {
      const cur = String(value ?? f.value ?? '');
      wrap.innerHTML = `<label for="${id}">${esc(f.label)}${req}</label><select id="${id}">${f.required ? '' : '<option value="">— None —</option>'}${optionsFor(f).map((o) => `<option value="${esc(o.value)}" ${String(o.value) === cur ? 'selected' : ''}>${esc(o.label)}</option>`).join('')}</select>${hint}${err}`;
      get = () => wrap.querySelector('select').value;
    } else if (t === 'image') {
      let path = value || '';
      const draw = () => {
        wrap.innerHTML = `<label>${esc(f.label)}${req}</label><div class="imgs">${path ? `<div class="it"><img src="${esc(window.YW.img(path))}" alt=""><button type="button" title="Remove">×</button></div>` : ''}<label class="add">+ ${path ? 'Replace' : 'Upload'}<input type="file" accept="image/jpeg,image/png,image/webp"></label></div>${hint}<input type="hidden" id="${id}">${err}`;
        wrap.querySelector('button')?.addEventListener('click', () => { path = ''; draw(); });
        wrap.querySelector('input[type=file]').addEventListener('change', async (e) => { const file = e.target.files[0]; if (!file) return; try { path = await upload(file); draw(); } catch (x) { toast(x.message, 'err'); } });
      };
      draw(); get = () => path;
    } else if (t === 'images') {
      const list = (value || []).map((v) => (typeof v === 'string' ? { image: v } : v));
      const draw = () => {
        wrap.innerHTML = `<label>${esc(f.label)}</label><div class="imgs">${list.map((im, i) => `<div class="it"><img src="${esc(window.YW.img(im.image))}" alt=""><button type="button" data-i="${i}" title="Remove">×</button></div>`).join('')}<label class="add">+ Add<input type="file" multiple accept="image/jpeg,image/png,image/webp"></label></div><div class="hint">First image is the main gallery photo. JPG, PNG or WebP, up to 5 MB each.</div>`;
        wrap.querySelectorAll('button[data-i]').forEach((b) => b.addEventListener('click', () => { list.splice(+b.dataset.i, 1); draw(); }));
        wrap.querySelector('input[type=file]').addEventListener('change', async (e) => { for (const file of e.target.files) { try { list.push({ image: await upload(file) }); } catch (x) { toast(x.message, 'err'); } } draw(); });
      };
      draw(); get = () => list;
    } else if (t === 'itinerary') {
      const rows = (value || []).map((r) => ({ title: r.title, description: r.description || '' }));
      const draw = () => {
        wrap.innerHTML = `<label>${esc(f.label)}</label><div class="rep">${rows.map((r, i) => `<div class="row"><b>${i + 1}</b><div class="col"><input data-k="title" data-i="${i}" placeholder="Day title" value="${esc(r.title)}"><textarea data-k="description" data-i="${i}" rows="2" placeholder="Description">${esc(r.description)}</textarea></div><button type="button" class="btn btn--danger btn--sm" data-del="${i}">×</button></div>`).join('')}</div><p><button type="button" class="btn btn--ghost btn--sm" data-add>+ Add day</button></p>`;
        wrap.querySelectorAll('[data-k]').forEach((inp) => inp.addEventListener('input', () => { rows[+inp.dataset.i][inp.dataset.k] = inp.value; }));
        wrap.querySelectorAll('[data-del]').forEach((b) => b.addEventListener('click', () => { rows.splice(+b.dataset.del, 1); draw(); }));
        wrap.querySelector('[data-add]').addEventListener('click', () => { rows.push({ title: '', description: '' }); draw(); });
      };
      draw(); get = () => rows;
    } else {
      wrap.innerHTML = `<label for="${id}">${esc(f.label)}${req}</label><input id="${id}" type="${t}" ${f.min !== undefined ? `min="${f.min}"` : ''} ${t === 'number' ? 'step="any"' : ''} autocomplete="${t === 'password' ? 'new-password' : 'off'}" value="${esc(value ?? f.value ?? '')}">${hint}${err}`;
      get = () => wrap.querySelector('input').value;
    }
    return { el: wrap, get };
  }

  /** Modal form. onSave(payload) returns a promise; throwing {errors,message} shows server errors. */
  function openForm({ title, fields, data = {}, isNew = false, onSave, saveLabel = 'Save' }) {
    const dlg = document.createElement('dialog');
    dlg.innerHTML = `<div class="dlg-head"><h2>${esc(title)}</h2><button class="dlg-x" type="button" aria-label="Close">✕</button></div><form><div class="dlg-body"><div class="alert" role="alert"></div><div class="fgrid"></div></div><div class="dlg-foot"><button class="btn btn--ghost" type="button" data-cancel>Cancel</button><button class="btn btn--primary" type="submit">${esc(saveLabel)}</button></div></form>`;
    const grid = dlg.querySelector('.fgrid'); const ctrls = {};
    fields.forEach((f) => {
      if (f.type === 'section') { grid.insertAdjacentHTML('beforeend', `<div class="fsec">${esc(f.label)}</div>`); return; }
      if (f.type === 'info') { const d = document.createElement('div'); d.className = 'full'; d.innerHTML = f.render(data); grid.appendChild(d); return; }
      const c = control(f, data[f.name], isNew); ctrls[f.name] = c; grid.appendChild(c.el);
    });
    document.body.appendChild(dlg); dlg.showModal();
    const close = () => { dlg.close(); dlg.remove(); };
    dlg.querySelector('.dlg-x').onclick = close; dlg.querySelector('[data-cancel]').onclick = close;
    dlg.addEventListener('cancel', (e) => { e.preventDefault(); close(); });
    dlg.querySelector('form').addEventListener('submit', async (e) => {
      e.preventDefault(); const btn = e.submitter; const al = dlg.querySelector('.alert'); al.className = 'alert'; $$('.fld.has-error', dlg).forEach((x) => x.classList.remove('has-error'));
      const payload = {}; const local = {};
      fields.forEach((f) => {
        if (!ctrls[f.name]) return; const v = ctrls[f.name].get(); payload[f.name] = v;
        if ((f.required || (f.createRequired && isNew)) && (v === '' || v === null || v === undefined)) local[f.name] = f.label + ' is required.';
      });
      if (Object.keys(local).length) return showErr(dlg, local, 'Please fill the required fields.');
      btn.classList.add('is-loading');
      try { await onSave(payload); close(); } catch (x) { showErr(dlg, x.errors || {}, x.message); } finally { btn.classList.remove('is-loading'); }
    });
    return dlg;
  }
  function showErr(dlg, errors, message) {
    Object.entries(errors).forEach(([k, m]) => { const el = dlg.querySelector('#f_' + k); const f = el && el.closest('.fld'); if (f) { f.classList.add('has-error'); f.querySelector('.err').textContent = m; } });
    const al = dlg.querySelector('.alert'); al.textContent = message || 'Something went wrong.'; al.className = 'alert alert--err is-shown';
    dlg.querySelector('.dlg-body').scrollTop = 0;
  }

  /* ================= generic list view ================= */
  async function listView(cfg) {
    const state = { page: 1, q: '', filters: {} };
    app.innerHTML = `<div class="adm-card"><div class="toolbar"><div class="grow" ${cfg.noSearch ? 'hidden' : ''}><input type="search" placeholder="Search…" id="q" aria-label="Search"></div>
      ${(cfg.filters || []).map((f) => `<select data-f="${f.name}" aria-label="${esc(f.label)}"><option value="">${esc(f.label)}</option>${optionsFor(f).map((o) => `<option value="${esc(o.value)}">${esc(o.label)}</option>`).join('')}</select>`).join('')}
      ${cfg.dates ? '<input type="date" data-f="date_from" aria-label="From date" title="From date"><input type="date" data-f="date_to" aria-label="To date" title="To date">' : ''}
      ${cfg.exportable ? '<button class="btn btn--ghost" id="exp">⬇ Export CSV</button>' : ''}${cfg.extra === 'blogCategories' ? '<button class="btn btn--ghost" id="addCat">+ Category</button>' : ''}
      ${cfg.noCreate ? '' : `<button class="btn btn--primary" id="add">+ Add ${esc(cfg.singular)}</button>`}</div><div id="tbl"><div class="loader">Loading…</div></div></div>`;
    const tbl = $('#tbl');
    async function load() {
      tbl.innerHTML = '<div class="loader">Loading…</div>';
      const query = Object.assign({ page: state.page, q: state.q }, state.filters);
      try {
        const r = await api(cfg.api, { query });
        const head = cfg.columns.map((c) => `<th>${esc(c.label)}</th>`).join('') + '<th></th>';
        const rows = r.data.map((row) => `<tr>${cfg.columns.map((c) => `<td>${c.render ? c.render(row) : esc(row[c.key] ?? '—')}</td>`).join('')}<td class="act">
          ${(cfg.actions || []).filter((a) => !a.only || a.only(row)).map((a) => `<a class="btn btn--ghost btn--sm" target="_blank" rel="noopener" href="${esc(a.href(row))}">${a.label}</a>`).join('')}
          ${(cfg.quick || []).filter((q) => q.status !== row.status).map((q) => `<button class="btn btn--ghost btn--sm" data-q="${q.status}" data-id="${row.id}">${q.label}</button>`).join('')}
          <button class="btn btn--navy btn--sm" data-edit="${row.id}">${cfg.editLabel || 'Edit'}</button>${cfg.noDelete ? '' : `<button class="btn btn--danger btn--sm" data-del="${row.id}">Delete</button>`}</td></tr>`).join('');
        const m = r.meta || { page: 1, pages: 1, total: r.data.length };
        tbl.innerHTML = r.data.length ? `<div class="tbl-wrap"><table class="tbl"><thead><tr>${head}</tr></thead><tbody>${rows}</tbody></table></div><div class="pager"><span class="muted">${m.total} record${m.total === 1 ? '' : 's'}</span><div>
          <button class="btn btn--ghost btn--sm" data-pg="${m.page - 1}" ${m.page <= 1 ? 'disabled' : ''}>← Prev</button><span class="muted" style="align-self:center">Page ${m.page} of ${m.pages}</span><button class="btn btn--ghost btn--sm" data-pg="${m.page + 1}" ${m.page >= m.pages ? 'disabled' : ''}>Next →</button></div></div>`
          : '<div class="loader">No records found.</div>';
      } catch (e) { tbl.innerHTML = `<div class="loader">${esc(e.message)}</div>`; }
    }
    $('#q')?.addEventListener('input', window.YW.debounce((e) => { state.q = e.target.value; state.page = 1; load(); }));
    $$('[data-f]', app).forEach((s) => s.addEventListener('change', () => { state.filters[s.dataset.f] = s.value; state.page = 1; load(); }));
    $('#exp')?.addEventListener('click', () => { const p = new URLSearchParams(Object.assign({ q: state.q }, state.filters)); [...p.keys()].forEach((k) => !p.get(k) && p.delete(k)); window.open(window.YW.apiBase + '/' + cfg.api + '/export?' + p, '_blank'); });
    $('#addCat')?.addEventListener('click', async () => { const name = prompt('New blog category name'); if (!name) return; try { await api('admin/blog-categories', { method: 'POST', body: { name } }); OPTIONS = (await api('admin/options')).data; toast('Category added'); } catch (e) { toast(e.message, 'err'); } });

    const openEdit = async (id) => {
      try {
        let rec = id ? (await api(cfg.api + '/' + id)).data : {};
        if (cfg.prepare) rec = cfg.prepare(rec);
        openForm({ title: id ? `${cfg.editLabel || 'Edit'} ${cfg.singular}` : `Add ${cfg.singular}`, fields: cfg.fields, data: rec, isNew: !id,
          onSave: async (p) => { const res = await api(id ? cfg.api + '/' + id : cfg.api, { method: id ? 'PUT' : 'POST', body: p }); toast(res.message); load(); } });
      } catch (e) { toast(e.message, 'err'); }
    };
    $('#add')?.addEventListener('click', () => openEdit(null));
    app.addEventListener('click', async (e) => {
      const b = e.target.closest('button'); if (!b) return;
      if (b.dataset.edit) openEdit(b.dataset.edit);
      else if (b.dataset.pg) { state.page = +b.dataset.pg; load(); }
      else if (b.dataset.del) { if (!confirm('Delete this ' + cfg.singular + '? This cannot be undone.')) return; try { const r = await api(cfg.api + '/' + b.dataset.del, { method: 'DELETE' }); toast(r.message); load(); } catch (x) { toast(x.message, 'err'); } }
      else if (b.dataset.q) { try { const rec = (await api(cfg.api + '/' + b.dataset.id)).data; await api(cfg.api + '/' + b.dataset.id, { method: 'PUT', body: { status: b.dataset.q, followup_notes: rec.followup_notes } }); toast('Marked as ' + b.dataset.q); load(); } catch (x) { toast(x.message, 'err'); } }
    });
    load();
  }

  /* ================= dashboard ================= */
  async function dashboard() {
    app.innerHTML = '<div class="loader">Loading…</div>';
    const d = (await api('admin/dashboard')).data; const s = d.stats; const max = Math.max(1, ...d.monthly_bookings.map((m) => m.total));
    const card = (label, v, cls = '') => `<div class="stat ${cls}"><small>${label}</small><strong>${v}</strong></div>`;
    app.innerHTML = `<div class="stats">${card('Total tours', s.tours)}${card('Destinations', s.destinations)}${card('Total bookings', s.bookings)}${card('Pending bookings', s.pending_bookings, 'warn')}${card('Confirmed bookings', s.confirmed_bookings, 'ok')}${card('Total enquiries', s.enquiries)}${card('New enquiries', s.new_enquiries, 'warn')}</div>
      <div class="two"><div class="adm-card"><h2>Monthly bookings</h2><div class="bars">${d.monthly_bookings.map((m) => `<div class="bar"><b>${m.total}</b><i style="height:${Math.max(2, m.total / max * 150)}px"></i>${esc(m.label)}</div>`).join('')}</div></div>
      <div class="adm-card"><h2>Quick links</h2><p><a class="btn btn--primary" href="${window.YW.url('admin/tours/')}">Manage tours</a> <a class="btn btn--ghost" href="${window.YW.url('admin/bookings/')}">Bookings</a> <a class="btn btn--ghost" href="${window.YW.url('admin/enquiries/')}">Enquiries</a></p><p class="muted">Monthly figures count booking requests created in each of the last six months.</p></div></div>
      <div class="two"><div class="adm-card"><h2>Recent bookings</h2>${d.recent_bookings.length ? `<table class="tbl"><tbody>${d.recent_bookings.map((b) => `<tr><td><strong>${esc(b.reference)}</strong><br><small class="muted">${esc(b.customer_name)} · ${esc(b.tour)}</small></td><td>${badge(b.booking_status)}</td><td>${dOnly(b.created_at)}</td></tr>`).join('')}</tbody></table>` : '<p class="muted">No bookings yet.</p>'}</div>
      <div class="adm-card"><h2>Recent enquiries</h2>${d.recent_enquiries.length ? `<table class="tbl"><tbody>${d.recent_enquiries.map((e) => `<tr><td><strong>${esc(e.name)}</strong><br><small class="muted">${esc(e.destination || 'General')} · ${esc(e.source)}</small></td><td>${badge(e.status)}</td><td>${dOnly(e.created_at)}</td></tr>`).join('')}</tbody></table>` : '<p class="muted">No enquiries yet.</p>'}</div></div>`;
  }

  /* ================= settings ================= */
  async function settings() {
    const data = (await api('admin/settings')).data;
    const F = [{ name: 'site_name', label: 'Website name' }, { name: 'tagline', label: 'Tagline' }, { name: 'logo', label: 'Logo', type: 'image' }, { name: 'favicon', label: 'Favicon', type: 'image' },
      { name: 'contact_email', label: 'Contact email', type: 'email' }, { name: 'phone', label: 'Phone number' }, { name: 'whatsapp', label: 'WhatsApp number', hint: 'Digits with country code, e.g. 919876543210. WhatsApp buttons appear only when set.' }, { name: 'address', label: 'Business address', hint: 'Shows the map section on the contact page when set.', full: true },
      { name: 'instagram', label: 'Instagram URL' }, { name: 'facebook', label: 'Facebook URL' }, { name: 'youtube', label: 'YouTube URL' }, { name: 'footer_description', label: 'Footer description', type: 'textarea', full: true, rows: 2 }, { name: 'copyright', label: 'Copyright text', full: true },
      { type: 'section', label: 'Default SEO' }, { name: 'seo_title', label: 'Default SEO title', full: true }, { name: 'seo_description', label: 'Default meta description', type: 'textarea', full: true, rows: 2 }];
    app.innerHTML = '<div class="adm-card"><form id="sf"><div class="alert" role="alert"></div><div class="fgrid"></div><p style="margin-top:20px"><button class="btn btn--primary" type="submit">Save settings</button></p></form></div>';
    const grid = $('.fgrid', app); const ctrls = {};
    F.forEach((f) => { if (f.type === 'section') { grid.insertAdjacentHTML('beforeend', `<div class="fsec">${f.label}</div>`); return; } const c = control(f, data[f.name]); ctrls[f.name] = c; grid.appendChild(c.el); });
    $('#sf').addEventListener('submit', async (e) => {
      e.preventDefault(); const b = e.submitter; b.classList.add('is-loading'); const p = {}; Object.keys(ctrls).forEach((k) => { p[k] = ctrls[k].get(); });
      try { const r = await api('admin/settings', { method: 'PUT', body: p }); toast(r.message); }
      catch (x) { Object.entries(x.errors || {}).forEach(([k, m]) => { const el = $('#f_' + k); const f = el && el.closest('.fld'); if (f) { f.classList.add('has-error'); f.querySelector('.err').textContent = m; } }); toast(x.message, 'err'); }
      finally { b.classList.remove('is-loading'); }
    });
  }

  /* ================= boot ================= */
  $('#admBurger')?.addEventListener('click', () => $('#admSide').classList.toggle('open'));
  $('#logoutBtn')?.addEventListener('click', async () => { try { await api('admin/logout', { method: 'POST', body: {} }); } finally { location.href = window.YW.url('admin/login.php'); } });
  $('#pwBtn')?.addEventListener('click', () => openForm({ title: 'Change password', saveLabel: 'Update password', isNew: true,
    fields: [{ name: 'current_password', label: 'Current password', type: 'password', required: true, full: true }, { name: 'new_password', label: 'New password', type: 'password', required: true, full: true, hint: 'Minimum 10 characters.' }],
    onSave: async (p) => { const r = await api('admin/change-password', { method: 'POST', body: p }); toast(r.message); } }));

  (async () => {
    try {
      OPTIONS = (await api('admin/options')).data;
      if (MODULE === 'dashboard') await dashboard();
      else if (MODULE === 'settings') await settings();
      else if (MODULES[MODULE]) await listView(MODULES[MODULE]);
    } catch (e) {
      if (e.status === 401) { location.href = window.YW.url('admin/login.php'); return; }
      app.innerHTML = `<div class="adm-card"><h2>Something went wrong</h2><p>${esc(e.message)}</p></div>`;
    }
  })();
})();
