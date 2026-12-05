# Yatrawin REST API

Base URL: `/api/v1/` · Format: JSON · Auth: PHP session cookie (admin endpoints) · All state-changing requests need a CSRF token.

## Conventions

**Success**
```json
{ "success": true, "message": "Request completed successfully", "data": {}, "meta": { "total": 12, "page": 1, "pages": 2, "per_page": 9 } }
```
`meta` appears on paginated lists only.

**Error**
```json
{ "success": false, "message": "Please correct the highlighted fields.", "errors": { "email": "Enter a valid email address." } }
```

| Status | Meaning |
|---|---|
| 200 / 201 | OK / created |
| 400 | Malformed JSON |
| 401 | Not logged in (admin) / invalid credentials |
| 403 | Logged in but role lacks permission; cross-origin request blocked |
| 404 | Resource or endpoint not found |
| 405 | Method not allowed |
| 409 | Conflict (no seats left, record in use, last Super Admin…) |
| 419 | Missing or invalid CSRF token |
| 422 | Validation failed (`errors` is a field → message map) |
| 429 | Rate limited |
| 500 | Server error (details are logged, never returned in production) |

### CSRF
1. `GET /csrf` → `{ "data": { "token": "…" } }` (also embedded in every page as `window.YW.csrf`). The token is tied to the session cookie.
2. Send it on every `POST`/`PUT`/`DELETE` as header `X-CSRF-Token: <token>`.
3. After `POST /admin/login` the token is rotated; use the `csrf` value returned by the login response.

Requests with an `Origin` header whose host differs from the site host are rejected with 403.

### Rate limits
| Endpoint | Limit |
|---|---|
| `POST /admin/login` | 5 failed attempts per email / 10 per IP per 15 min |
| `POST /bookings` | 6 per IP per hour |
| `POST /enquiries` | 8 per IP per hour |
| `GET /bookings/{reference}` | 20 per IP per hour |

Public forms also contain a hidden honeypot field `website`. If filled, the request is silently accepted but nothing is stored.

---

# Public endpoints

## Destinations
### `GET /destinations`
Query: `region` (`india`|`international`), `featured` (1), `q`, `limit`.
```json
{ "success": true, "message": "Request completed successfully", "data": [
  { "id": 1, "name": "Manali", "slug": "manali", "country": "India", "state": "Himachal Pradesh", "region_type": "india",
    "short_description": "…", "best_time_to_visit": "…", "card_image": "assets/…", "is_featured": 1, "tour_count": 1 } ] }
```
### `GET /destinations/{slug}`
Full destination: `introduction`, `about`, `travel_information`, `hero_image`, `images[]`, `attractions[]`, `things_to_do[]`, `faqs[]`, `tours[]`. `404` if unknown/unpublished.

## Tours
### `GET /tours` · `GET /tours/search`
Both accept the same filters (published tours only).

| Param | Description |
|---|---|
| `q` | Search title / description / destination |
| `destination` | Destination slug |
| `category` | Category slug |
| `group` | `1` group tours only |
| `featured` | `1` |
| `min_price`, `max_price` | Price per person (uses tour price, or lowest open departure price) |
| `duration` | `1-3`, `4-6`, `7-10`, `11+` (days) |
| `date` | `YYYY-MM-DD` – tours with an open departure on/after this date |
| `sort` | `newest` (default), `price_asc`, `price_desc`, `duration`, `departure` |
| `page`, `per_page` | Pagination (`per_page` max 24) |

Item fields: `id, slug, title, short_description, duration_days, duration_nights, is_group_tour, is_featured, cover_image, starting_price (null = price on request), next_departure, destination, destination_slug, category, category_slug`.

### `GET /tours/{slug}`
Adds: `overview, accommodation, important_info, images[], highlights[], itinerary[{day_number,title,description}], inclusions[], exclusions[], departures[], faqs[], related[], available_seats, seo_title, meta_description`.

### `GET /featured-tours` — `limit` (default 6, max 12)
### `GET /group-tours` — upcoming open/full departures: `departure_id, departure_date, return_date, price, total_seats, available_seats, group_size, status` + tour fields.
### `GET /tour-categories` — `id, name, slug, description, tour_count`

## Bookings
### `POST /bookings`
Creates a booking **request**. No payment is taken or implied; `booking_status` and `payment_status` start as `pending`.

Body:
```json
{ "tour_id": 1, "departure_id": 3, "preferred_date": "2027-03-01",
  "customer_name": "Asha Rao", "email": "asha@example.com", "mobile": "9876543210",
  "adults": 2, "children": 1,
  "travellers": [{ "full_name": "Ravi Rao", "age": 8, "gender": "male" }],
  "special_requirements": "Vegetarian meals" }
```
`departure_id` is optional (`preferred_date` is used when no fixed departure is chosen). When a departure is given, seats (`adults + children`) are held in a transaction; `409` is returned if not enough seats remain. `total_amount` is `price × travellers` (null when the tour is "price on request").

`201`:
```json
{ "success": true, "message": "Your booking request has been received. …",
  "data": { "reference": "YW261204-5CBEB2", "tour": "Manali Group Tour", "total_amount": 15000, "booking_status": "pending", "payment_status": "pending" } }
```
### `GET /bookings/{reference}?email=…` (or `?mobile=…`)
Status lookup. The reference alone is **not** enough: the email or mobile used on the booking must also be supplied, otherwise `404`. Response contains only: `reference, tour, tour_slug, destination, departure_date, return_date, preferred_date, adults, children, total_amount, booking_status, payment_status, created_at` — no names, emails, phones or notes.

## Enquiries
### `POST /enquiries`
| Field | Rules |
|---|---|
| `name` | required, ≤120 |
| `mobile` | required |
| `email` | required when `source=contact`, otherwise optional |
| `source` | `contact` (default), `hero`, `group`, `customized`, `tour` |
| `destination`, `tour_type`, `budget` | optional text |
| `travel_date` | optional `YYYY-MM-DD` |
| `travellers` | optional integer 1–500 |
| `message` | optional, ≤3000 |
| `tour_id` | optional |

## Content
- `GET /testimonials` – active testimonials only (`customer_name, image, rating, review, tour_name`)
- `GET /faqs` – optional `category` (`general`, `tour-packages`, `group-tours`, `booking`, `payments`, `cancellation-refunds`, `travel-information`)
- `GET /gallery` – active gallery images
- `GET /blogs` – `page`; published posts, newest first
- `GET /blogs/{slug}` – single post (`content` is sanitised HTML)
- `GET /settings` – public site settings (name, tagline, logo, contact details, social links)

---

# Admin endpoints

All require a logged-in session **and** `X-CSRF-Token` for non-GET requests. Role access: **Super Admin** everything · **Manager** everything except `users` and `settings` · **Editor** `tours, destinations, testimonials, gallery, faqs, blogs, uploads` only.

## Authentication
| Method | Path | Notes |
|---|---|---|
| POST | `/admin/login` | `{ "email", "password" }` → `{ user, csrf, modules }`. 401 on bad credentials, 429 when locked out |
| GET | `/admin/me` | Current user, fresh CSRF token, permitted modules |
| POST | `/admin/logout` | |
| POST | `/admin/change-password` | `{ "current_password", "new_password" (≥10 chars) }` |

## Dashboard & helpers
| GET | `/admin/dashboard` | Counts (tours, destinations, bookings, pending/confirmed, enquiries, new), recent bookings/enquiries, `monthly_bookings` (last 6 months) |
|---|---|---|
| GET | `/admin/options` | `destinations, categories, tours, roles, blog_categories` for form selects |
| POST | `/admin/uploads` | `multipart/form-data`, field `file` (or `file[]`). JPG/PNG/WebP ≤5 MB, MIME-sniffed and re-encoded, random filename. → `{ "path": "uploads/2026/12/….jpg" }` |

## CRUD resources
Each supports `GET /admin/{r}` (list: `q`, `page`, filters, 15/page), `GET /admin/{r}/{id}`, `POST /admin/{r}`, `PUT /admin/{r}/{id}`, `DELETE /admin/{r}/{id}`.

| Resource | Module | Notes |
|---|---|---|
| `tours` | tours | Fields: `title, slug, destination_id, category_id, short_description, overview, duration_days, duration_nights, starting_price, is_group_tour, is_featured, accommodation, important_info, cover_image, status (draft/published), seo_title, meta_description`; nested: `highlights[]`, `inclusions[]`, `exclusions[]`, `itinerary[{title,description}]`, `images[{image,alt_text}]` (replaced wholesale on update). Filters: `status, destination_id, category_id` |
| `destinations` | destinations | Fields incl. `region_type, short_description, introduction, about, best_time_to_visit, travel_information, card_image, hero_image, is_featured, is_published, sort_order, seo_*`; nested `images[]`, `attractions[]` and `things_to_do[]` (strings, optional `Title | description`) |
| `departures` | departures | `tour_id, departure_date, return_date, price, total_seats, available_seats, group_size, status (open/full/cancelled/completed)`. Return ≥ departure; available ≤ total |
| `testimonials` | testimonials | `customer_name, image, rating 1-5, review, tour_name, is_active, sort_order` |
| `gallery` | gallery | `title, image, alt_text, category, is_active, sort_order` |
| `faqs` | faqs | `category, question, answer, tour_id?, destination_id?, is_active, sort_order` |
| `blogs` | blogs | `title, slug, category_id, excerpt, content (HTML sanitised), featured_image, tags, status, published_at, seo_*` |
| `blog-categories` | blogs | `name` |

Deleting a record that is referenced elsewhere (e.g. a tour with bookings) returns `409` — unpublish instead.

## Bookings (`bookings` module — no delete)
- `GET /admin/bookings` — `q` (reference/name/email/mobile), `booking_status`, `payment_status`, `tour_id`, `date_from`, `date_to`, `page`
- `GET /admin/bookings/{id}` — full detail incl. travellers and payment records
- `PUT /admin/bookings/{id}` — `{ booking_status, payment_status, internal_notes, transaction_ref? }`. Cancelling releases held seats; re-activating a cancelled booking re-holds seats or returns 409. A payment record (`gateway=manual`, `verified_by` = admin) is logged on any payment-status change.
- `GET /admin/bookings/export` — CSV download with the same filters (spreadsheet formula injection neutralised)

## Enquiries (`enquiries` module)
- `GET /admin/enquiries` (`q`, `status`, `source`, `date_from`, `date_to`), `GET /admin/enquiries/{id}`
- `PUT /admin/enquiries/{id}` — `{ status: new|contacted|converted|closed, followup_notes }`
- `DELETE /admin/enquiries/{id}`, `GET /admin/enquiries/export` (CSV)

## Settings (`settings` module)
- `GET /admin/settings`, `PUT /admin/settings` — keys: `site_name, tagline, logo, favicon, contact_email, phone, whatsapp, address, instagram, facebook, youtube, footer_description, copyright, seo_title, seo_description`

## Admin users (`users` module)
- `GET/POST /admin/users`, `GET/PUT/DELETE /admin/users/{id}` — `name, email, role_id (1 super_admin, 2 manager, 3 editor), password (≥10 chars; blank on update keeps current), is_active`. You cannot delete yourself; the last active Super Admin cannot be removed, demoted or deactivated.
