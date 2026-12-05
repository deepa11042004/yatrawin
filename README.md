# Yatrawin – Travel & Tourism Website

Core PHP 8 · MySQL 8 / MariaDB 10.4+ · vanilla HTML/CSS/JS. No frameworks, no build step.

Public site, REST API (`/api/v1`), booking-request workflow and admin dashboard (`/admin`) in one project.
API reference: [docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md).

## What is and isn't included

| Included | Not included yet |
|---|---|
| All public pages, dynamic tours/destinations/groups/blog/FAQ/gallery/testimonials | **Online payments.** Bookings are *requests* with `payment_status = pending`; admins record payments after verifying them. Add a gateway behind a new `PaymentGateway` class once you choose one and supply credentials |
| Booking workflow with seat holding, unique reference, status lookup | **Photography.** Photos in `assets/images/photos/` come from the purchased Avenora template and are used under that template's licence (keep the licence with your project records). Jaipur, Dubai, Singapore and family imagery had no matching photo, so they still use placeholder illustrations from `assets/images/placeholders/`. Upload your own photos in the admin to replace any image |
| Admin: tours, group departures, destinations, bookings, enquiries, testimonials, gallery, FAQs, blog, settings, users + roles, CSV exports | Company contact details (phone, email, WhatsApp, address). Enter them in **Admin → Settings**; the related buttons/map stay hidden until then |
| SEO: titles, meta, canonical, Open Graph, Twitter, JSON-LD, sitemap, robots | Prices and departure dates. None are invented; tours show "Price on request" until you add them |
| Security controls (see checklist) | Email notifications (no mail server configured) |

Seed content (tours, itineraries, policies) comes from the supplied content document and is **sample copy to be verified**. The legal pages are starter drafts that need legal review.

## Requirements
- PHP 8.1+ with `pdo_mysql`, `gd`, `fileinfo`, `mbstring`
- MySQL 8+ or MariaDB 10.4+
- Apache with `mod_rewrite` (an `.htaccess` is included), or PHP's built-in server for development

## Local development

```bash
cp .env.example .env            # then edit DB_* values
php database/install.php        # creates DB, imports schema + seed, creates the first Super Admin
php -S localhost:8000 router.php
```
Open http://localhost:8000 and http://localhost:8000/admin.

`install.php` prints the generated admin password **once**. Options: `--admin-email=you@example.com`, `--admin-password=…`, `--no-seed`. **It drops and recreates all tables**, so never run it against a live database.

### XAMPP notes
XAMPP's MySQL/MariaDB may listen on a non-default port (e.g. 3307 if another MySQL owns 3306). Set `DB_PORT` in `.env` accordingly. To serve from `htdocs/yatrawin`, set `APP_BASE=/yatrawin` and `APP_URL=http://localhost` and uncomment `RewriteBase /yatrawin/` in `.htaccess`.

### Manual database import
```bash
mysql -u root -p -e "CREATE DATABASE yatrawin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p yatrawin < database/schema.sql
mysql -u root -p yatrawin < database/seed.sql
```
Then create an admin with `php database/install.php --no-seed` (recreates tables) or insert into `admins` with a hash from `php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"` (`role_id` 1 = Super Admin).

## Configuration (`.env`)
| Key | Purpose |
|---|---|
| `APP_ENV` | `local` shows error details in API responses; use `production` live |
| `APP_URL` | Public origin, no trailing slash (used for canonical URLs, sitemap, Open Graph) |
| `APP_BASE` | Sub-folder, if any (blank at domain root) |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | Database connection |

Everything editable by staff (name, logo, contact details, social links, SEO defaults) lives in **Admin → Settings**.

## Admin roles
| Role | Access |
|---|---|
| Super Admin | Everything, including users and settings |
| Manager | Everything except users and settings |
| Editor | Content only: tours, destinations, testimonials, gallery, FAQs, blog |

## Project layout
```
index.php, about.php, tours.php, tour-details.php, …   public pages (clean URLs via .htaccess / router.php)
includes/     header, footer, icon sprite, SEO helpers, card partials, legal text
assets/       css/ js/ images/ logo/
api/          index.php (front controller) · core/ routes/ controllers/ models/
admin/        login + one folder per module (UI is assets/js/admin.js)
config/       app.php, database.php (read .env)
database/     schema.sql, seed.sql, install.php
uploads/      user uploads (script execution disabled)
tools/        placeholder generator, API test, dev helpers
docs/         API documentation
```
Detail pages (tours, destinations, FAQs, blog posts, legal) are rendered server-side from the same models the API uses, so SEO metadata and structured data are in the initial HTML. Listings, filters, forms and the booking flow call the REST API with `fetch`.

## Testing
```bash
python tools/api-test.py http://localhost:8000 admin@example.com 'your-password'
mysql … yatrawin < tools/cleanup-test-data.sql    # removes the records the test created
```
The script exercises login, CRUD, validation, CSRF, seat accounting, booking privacy, RBAC, uploads and settings. Only run it against a development database.

## Production deployment
1. Upload the project; point the document root at the project folder.
2. Create the database and user (privileges limited to that database).
3. Create `.env` with production values (`APP_ENV=production`, `APP_URL=https://www.yatrawin.com`).
4. Run `php database/install.php --admin-email=…` once (CLI) on a **new** database, **or** import SQL as above. Save the printed password and change it in the admin.
5. Enable HTTPS and uncomment the HTTPS redirect in `.htaccess`. Session cookies automatically get the `Secure` flag over HTTPS.
6. Ensure `uploads/` is writable by PHP and not executable (the included `.htaccess` blocks scripts there; with Nginx add an equivalent `location ~* ^/uploads/.*\.php$ { deny all; }`).
7. In **Admin → Settings** fill in phone, email, WhatsApp, address and social links; replace placeholder imagery; review sample tours, prices and policy pages.
8. Submit `https://www.yatrawin.com/sitemap.xml` to Google Search Console.

## Deploy on Railway (Docker + managed MySQL)

The repo contains a `Dockerfile`, `railway.json` and `docker/` config. The container runs Apache + PHP 8.3, listens on Railway's `$PORT`, and on first start creates the schema, demo content and the first admin (only if the database is empty, so redeploys never touch live data).

1. **New Project → Deploy from GitHub repo** → pick `yatrawin`. Railway builds the Dockerfile.
2. In the same project **+ New → Database → MySQL**.
3. Open the web service → **Variables** and add:
   | Variable | Value |
   |---|---|
   | `MYSQLHOST` | `${{MySQL.MYSQLHOST}}` |
   | `MYSQLPORT` | `${{MySQL.MYSQLPORT}}` |
   | `MYSQLUSER` | `${{MySQL.MYSQLUSER}}` |
   | `MYSQLPASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
   | `MYSQLDATABASE` | `${{MySQL.MYSQLDATABASE}}` |
   | `APP_ENV` | `production` |
   | `APP_URL` | your public URL, e.g. `https://yatrawin-production.up.railway.app` (no trailing slash) |
   | `ADMIN_EMAIL` | the first Super Admin's email |
   | `ADMIN_PASSWORD` | a strong password, at least 10 characters (used once, on first start) |
   | `SEED_DEMO_DATA` | optional: `0` to skip the sample tours/destinations |
   (`${{MySQL.…}}` is Railway's reference syntax; the service name must match your database service.)
4. **Settings → Networking → Generate Domain** (or attach your own domain, then update `APP_URL`).
5. **Uploads:** Railway's disk is wiped on every deploy, so add a **Volume** to the web service mounted at `/var/www/html/uploads`, otherwise admin-uploaded images are lost.
6. Open `/admin`, sign in, change the password, then fill in **Settings**.
7. After the first successful start, delete `ADMIN_PASSWORD` from the variables.

Pushing to `main` redeploys automatically. Render has no managed MySQL, so Railway (or any host with MySQL) is the simpler fit for this project.

## Security checklist
- [x] PDO prepared statements everywhere; output escaped
- [x] `password_hash` / `password_verify`; rehash on login when needed
- [x] Session cookies `HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS; session ID regenerated on login
- [x] CSRF token on every state-changing request (public forms and admin) + same-origin check
- [x] Login rate limiting (per email and IP); booking/enquiry/lookup rate limits; honeypot on public forms
- [x] Role-based access enforced per endpoint on the server
- [x] Uploads: MIME sniffed, size capped, re-encoded with GD, random names, no script execution in `uploads/`
- [x] Public booking lookup requires reference **and** the email/mobile; no customer data in public endpoints
- [x] `.env`, `config/`, `database/`, `includes/`, `api/` internals, `tools/`, `docs/` blocked from the web
- [x] Errors logged, never shown in production; CSV exports guard against formula injection
- [ ] Before launch: enable HTTPS redirect, change the admin password, keep PHP/MySQL patched, back up the database and `uploads/`, and delete `database/install.php` if you prefer (it only runs from the CLI)
- [ ] Add a payment gateway only with verified server-side confirmation (webhook/signature check) before setting `payment_status = successful`
