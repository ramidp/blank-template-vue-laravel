# Landing Template (Laravel + Inertia + Vue + Filament)

Empty, grayscale, one-page landing template with a client admin (backoffice). Start every new landing by copying this folder, then follow the ten steps of the `laravel-vue-site-builder` skill (the Site Plan replaces the sample content).

## Working rules

- Never take action, assume next steps or complete tasks the user has not asked for. When something is unclear, ask "¿Qué vamos a hacer?" and wait.
- All code, comments and site content in **English**, even when the conversation is in Spanish.
- Show the **full file** when showing code; reproduce any string the user gives exactly as written.
- **Grayscale only.** Brand colors only when the user asks, and only by overriding the color tokens in `public/css/style.css`.
- No Tailwind in the public site, no preprocessor: plain CSS in `public/css/`, CSS variables, BEM class names. Tailwind exists only in the Filament theme (`resources/css/filament/admin/theme.css`), required by Curator.
- Breakpoints, mobile first, only `min-width`: 768px (Tablet), 980px (Small Desktop), 1280px (Desktop).
- Version control is handled by the user.

## Stack and versions

| Piece | Version |
|---|---|
| PHP | 8.2+ (Laravel 12) |
| Laravel | 12 (`laravel/framework` ^12.0) |
| Inertia | v3 (`inertiajs/inertia-laravel` ^3.8, `@inertiajs/vue3` ^3.11, `@inertiajs/vite` ^3.11) |
| Vue | 3.5 |
| Vite | 8 (Node 20.19+ or 22.12+) |
| Filament | 5 (`filament/filament` ^5.12) |
| Site settings | `filament/spatie-laravel-settings-plugin` ^5.12 (spatie/laravel-settings 3) |
| Media library | `awcodes/filament-curator` ^5.6 |
| Sitemap | `spatie/laravel-sitemap` ^7.4 or 8.0.0 (8.0.1+ needs PHP 8.4) |
| Database | SQLite locally, MySQL or PostgreSQL in production |

PHP extensions: `fileinfo`, `zip`, `pdo_sqlite`, `intl`, and **`gd`** (or `imagick`): required by the image pipeline (WebP variants) and Curator thumbnails. Without it images are served unoptimized and the admin shows a warning.

## Folder structure

```
app/
  Filament/
    Pages/ManageSite.php            Site settings page (Settings > Site), tabs: Brand, Business, SEO, Tracking, Forms
    Resources/                      One folder per admin screen
      Services/ Testimonials/ Faqs/ TeamMembers/   Ordered content (drag to reorder, visible toggle)
      Posts/                        Blog posts (rich editor, slug, SEO, canonical, noindex, cover from media library)
      ContactMessages/ Subscribers/ Leads with lead source columns, filters and CSV export; messages have status + notes
      PageSeos/                     SEO per page (path, title, description, share image, canonical, noindex)
      Redirects/                    301/302 redirects with hit counter (admins only)
      Users/                        Panel accounts (panel access + role admin/editor)
    Support/LeadSourceColumns.php   Shared UTM columns, filters and infolist section
    Widgets/LeadsOverview.php       Dashboard counts
    SiteImage.php                   Upload field + thumbnail column on the "site" disk
  Http/
    Controllers/                    Home, Contact, Newsletter, Blog, Sitemap, Account, Auth/Login, Auth/Register
    Middleware/HandleInertiaRequests.php   Shared props: auth.user, flash, site, url
    Middleware/CaptureLeadSource.php       First-touch UTM / click IDs / referrer / landing path
    Middleware/HandleRedirects.php         Redirects from the admin (global middleware, before routing)
    Middleware/ShowComingSoon.php          "Coming soon" page while maintenance is on (panel users still see the site)
  Mail/NewLeadReceived.php, ContactAutoReply.php   Lead emails (Markdown views in resources/views/mail)
  Models/                           Service, Testimonial, Faq, TeamMember, Post, ContactMessage, Subscriber, User, PageSeo, Redirect
  Settings/SiteSettings.php         Brand, colors, coming soon, business, SEO, contact, social, tracking, captcha, lead delivery
  Support/SpamGuard.php, LeadSource.php
  Support/Captcha.php               Turnstile / reCAPTCHA v3 verification (off by default)
  Support/LeadNotifier.php          Email to the team + webhook + auto-reply after each lead
  Support/CsvExport.php             CSV download (UTF-8 BOM) for lead tables
  Support/ImageVariants.php         Image pipeline: WebP variants, srcset payload, og.jpg
  Observers/MediaVariantsObserver.php   Generates/deletes variants when media library files change
  Console/Commands/GenerateImageVariants.php   php artisan images:variants
database/
  migrations/                       Tables (see below)
  settings/                         Site settings defaults (spatie/laravel-settings migration)
  seeders/                          Sample rows + first admin from .env
public/
  css/style.css                     Tokens, base, shared components (header, footer, forms, cards, banner)
  css/home.css blog.css auth.css legal.css   One file per page group
  images/                           Design assets (icons, illustrations)
  uploads/                          Client uploads (git-ignored), including uploads/variants/
  .htaccess                         Cache headers for /build, /css, /fonts (1 year) and /images, /uploads (30 days)
resources/
  css/filament/admin/theme.css      Filament theme (Tailwind, admin only)
  js/
    app.js                          Inertia app + page_view on every navigation
    layouts/AppLayout.vue           Skip link, header, flash, <main id="content">, footer, cookie banner
    components/                     SiteHeader, SiteFooter, CookieConsent, HoneypotFields, CaptchaField, WhatsAppButton, SeoHead, MediaImage, cards
    components/sections/            Hero, Services, About (team), Testimonials, FAQ, LatestPosts, Contact, Newsletter
    composables/useSeo.js           SEO values with Site settings defaults
    data/home.js                    Fixed design copy (nav, hero, section headings, stats)
    data/imageSizes.js              `sizes` values per image slot (update when a layout changes)
    lib/tracking.js                 dataLayer helpers + Consent Mode
    pages/                          Home, Account, Error, ComingSoon, blog/Index, blog/Show, auth/Login, auth/Register, legal/Privacy, legal/Terms
  views/app.blade.php               Page Blade view: CSS links, brand colors, verification metas, GTM + Consent Mode default, custom scripts, @vite, @inertia
  views/mail/                       Markdown emails: new-lead, contact-auto-reply
routes/web.php, routes/redirects.php
tests/Feature/SiteTest.php, BackofficeTest.php
```

## Database tables

| Table | Columns (besides id, timestamps) | Admin |
|---|---|---|
| `services` | title, description, image_id (media), sort_order, is_active | Content > Services |
| `testimonials` | quote, author_name, author_role, rating, avatar_id (media), sort_order, is_active | Content > Testimonials |
| `faqs` | question, answer, sort_order, is_active | Content > FAQs |
| `team_members` | name, role, bio, photo_id (media), linkedin_url, sort_order, is_active | Content > Team |
| `posts` | title, slug, excerpt, body, cover_id (media), is_published, published_at, meta_title, meta_description, canonical_url, noindex | Blog > Posts |
| `contact_messages` | name, email, phone, message, status (new/contacted/closed), notes + lead source | Leads > Messages (no create; status and notes editable) |
| `subscribers` | email (unique, lowercase) + lead source | Leads > Subscribers (read-only) |
| `page_seos` | path (unique), title, description, og_image, canonical_url, noindex | SEO > Pages |
| `redirects` | from_path (unique), to_url, status_code (301/302), is_active, hits, last_hit_at | SEO > Redirects (admins only) |
| `users` | name, email, password, is_admin (panel access), role (admin/editor), messages_seen_at, subscribers_seen_at (lead badges) | Settings > Users (admins only) |
| `settings` | Site settings (group `site`) | Settings > Site |
| `curator` | Media library files | Content > Media |

Lead source columns: `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `gclid`, `fbclid`, `referrer`, `landing_path`.

A new content type always follows: migration + model + seeder → Filament resource → (when a page shows it) controller prop + Vue component. Changing a table later means a new migration.

## How data reaches a page

1. Route → controller (`HomeController` queries each model with `visible()` / `published()` and maps rows with `toCard()`).
2. `Inertia::render('Home', [...])` sends plain arrays as props.
3. Shared props from `HandleInertiaRequests`: `auth.user`, `flash.*`, `site` (Site settings with full image URLs), `url`.
4. Vue pages receive props; sections read `usePage().props.site` for brand, contact and SEO defaults.
5. Images: every client image (media library, hero, share image) arrives as `{ src, srcset, width, height, alt, og }` built by `App\Support\ImageVariants`, with absolute URLs. `MediaImage.vue` renders `<img srcset sizes>` and shows a grayscale placeholder when empty. Logo and favicon arrive as plain URLs.

## Admin panel

- URL `/admin`, only users with `is_admin = true` (`User::canAccessPanel()`).
- Roles for panel users (`users.role`, `User::isAdmin()`):

| Role | Sees |
|---|---|
| `admin` (default) | Everything: Content, Blog, Leads, SEO (Pages + Redirects), Settings (Site + Users) |
| `editor` | Content, Blog, Leads, SEO > Pages. No Settings, Users or Redirects (`canAccess()` / `canViewAny()` return false) |

- Every environment (local, staging, production) has the admin `admin@admin.com`.
- First admin from `.env` (`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`) when seeding.
- Grayscale (`Color::Neutral`), brand name from `APP_NAME`. Do not restyle it with the site's CSS.
- Uploads: `site` disk rooted at `public/`. Settings images → `public/uploads/brand`; media library → `public/uploads/media`. Paths are stored relative to `public/`.
- Limits: images 4 MB. Videos (100 MB) need the Livewire temporary upload rule and `php.ini` limits raised (see the skill, Step 8, "Uploads").

## Site settings (Filament > Settings > Site)

| Tab | Fields |
|---|---|
| Brand | Site name, tagline, logo, favicon, hero image, footer text · Colors (6 optional overrides of the grayscale tokens, injected as `:root` CSS variables; only valid hex values) · Coming soon switch + message |
| Business | Email, phone, address · WhatsApp number, default message, floating button switch · Legal name, tax ID, business type for JSON-LD (Organization, LocalBusiness, ProfessionalService, Store, Restaurant) · Opening hours (repeater) · Google Maps embed URL, latitude, longitude · Social (Instagram, Facebook, LinkedIn, X, YouTube, TikTok) |
| SEO | Default meta description, title separator, default share image · Allow indexing switch, extra robots.txt lines · Google, Bing and Meta verification codes |
| Tracking | GTM container ID · Custom scripts before `</head>` and `</body>` (load without consent: only for what cannot go through GTM) |
| Forms | Captcha (none / Turnstile / reCAPTCHA v3, site key, secret key stored encrypted, minimum score) · Lead notification emails, webhook URL · Auto-reply switch, subject, message |

Header buttons: **Send test email** (to the signed-in admin) and **Clear cache** (`cache:clear` + `view:clear`).

SEO priority, field by field: SEO > Pages for the current path → values the page sets in code → Site settings defaults (`useSeo.js`).

## Features

- **Forms**: contact (`/contact`) and newsletter (`/newsletter`), `throttle:5,1`, honeypot (`website`) + time trap (`form_started_at`, 3 s) via `SpamGuard`; spam gets the normal success response and is not saved.
- **Captcha** (optional, Settings > Site > Forms): Cloudflare Turnstile (recommended, visible widget) or reCAPTCHA v3 (invisible, by score) on contact, newsletter and register. `CaptchaField.vue` sends `captcha_token`; `Captcha::validate()` checks it server-side and returns a `captcha_token` form error on failure. If the provider cannot be reached, the request passes (SpamGuard still applies). Off, or without both keys, nothing loads.
- **Lead delivery**: after saving, `LeadNotifier` emails the team (Settings > Site > Forms emails + `MAIL_ADMIN_ADDRESS`), POSTs JSON to the webhook (`form`, `site`, `created_at`, `data`) and sends the optional auto-reply. Failures are reported, never shown to the visitor.
- **Leads in the admin**: messages have a status (New / Contacted / Closed, editable from the list) and internal notes ("Follow-up" button); the menu badges of Messages and Subscribers count the leads received since the logged-in user last opened that list (`LeadBadge`, `users.messages_seen_at` / `users.subscribers_seen_at`); opening the list resets it. Both lead lists export the filtered rows to CSV (Excel-ready).
- **Redirects**: `routes/redirects.php` for the ones fixed in code; SEO > Redirects for the ones the client adds (cached, query string kept, hit counter). Global middleware, so old URLs without a route still redirect.
- **Coming soon**: Settings > Site > Brand. Visitors get `ComingSoon.vue` with status 503; panel users, `/admin`, `/login`, `/robots.txt` and `/sitemap.xml` keep working.
- **WhatsApp**: link in the contact section and footer when the number is set; floating button when switched on.
- **Auth**: `/register`, `/login`, `/logout` (POST), `/account`. Public sign-ups are never admins.
- **Blog**: `/blog` (9 per page), `/blog/{slug}` (published and date reached, else 404). Body is admin HTML rendered with `v-html` in `.prose`.
- **SEO**: SSR, `<SeoHead>` on every page builds the full title with the site name and separator from Site settings, description, canonical, Open Graph (absolute image URL, width, height, alt, locale) and Twitter. JSON-LD `Organization` + `FAQPage` on home and `Article` on posts (absolute image URLs). Canonical = URL without query string, except `?page=N` (N > 1) on paginated lists. `/sitemap.xml` (skips noindex pages and posts, and posts with their own canonical URL) and a dynamic `/robots.txt` (absolute sitemap URL and extra lines in production; everything blocked outside production or with "Allow indexing" off). Auth and account pages are `noindex`. The JSON-LD business node uses the type, legal name, tax ID, address and coordinates from Settings > Site > Business.
- **Tracking**: Google Tag Manager only when `gtm_id` is set in Site settings. Consent Mode default denied; the cookie banner (Accept / Reject, equal weight) updates it. "Cookie settings" in the footer reopens the banner.
- **Error pages**: `pages/Error.vue` for 403, 404, 500, 503 outside local; 419 redirects back with a message.
- **Legal**: `/privacy`, `/terms` with placeholder text marked for legal review.

## Images and LCP (standard)

| Rule | How |
|---|---|
| Every client image gets WebP versions | `ImageVariants::generate()` writes `uploads/variants/<name>-<hash>/{480,768,1024,1440,1920}.webp` (never wider than the original) + `og.jpg` (1200 × 630) + `manifest.json`. Runs on media library save (observer) and on Site settings save (`ManageSite::afterSave`). `php artisan images:variants` regenerates everything |
| Static files, not PHP | Variants are plain files under `public/`, served and cached by the web server |
| `srcset` + `sizes` on every content image | `MediaImage.vue` with a value from `data/imageSizes.js` matching the layout |
| LCP image (hero, post cover) | `eager` (no lazy loading, `fetchpriority="high"`) + `<link rel="preload" as="image" imagesrcset imagesizes fetchpriority="high">` with the **same** srcset/sizes as the `<img>` |
| Everything else | `loading="lazy"` + `decoding="async"` (post body images too, added by `BlogController`) |
| No layout shift | Real `width`/`height` from the manifest + `aspect-ratio` box |
| Share images | `og:image` = absolute `og.jpg` URL with `og:image:width`/`height` |
| Fallback | Missing/stale variants (no GD, SVG, failed conversion) → absolute URL of the original with its real dimensions |
| Upload guidance | Hero: JPG/WebP at least 1440 px wide. Max 4 MB per image |
| CSS | All page files linked with `?v=<file time>` (cached a year, refreshed on change); keep them small |
| Fonts | System stack by default; brand fonts self-hosted as WOFF2 with `font-display: swap`, one or two preloaded (template in `style.css`) |

Nginx equivalent of the `.htaccess` cache rules:

```
location ~* ^/(build|css|fonts)/ { add_header Cache-Control "public, max-age=31536000, immutable"; try_files $uri =404; }
location ~* ^/(images|uploads)/ { add_header Cache-Control "public, max-age=2592000"; try_files $uri =404; }
gzip on; gzip_types text/css application/javascript application/json image/svg+xml text/plain text/xml;
```

## Tracking events (dataLayer)

| Event | When | Params |
|---|---|---|
| `page_view` | Every Inertia navigation | `page_path`, `page_title`, `page_location` |
| `generate_lead` | Contact form success | `form: 'contact'` |
| `sign_up` | Newsletter success | `form: 'newsletter'` |
| `contact_click` | Email, phone or WhatsApp link click | `method: 'email' \| 'phone' \| 'whatsapp'` |
| `consent_update` | Cookie banner choice | `consent: 'granted' \| 'denied'` |

Configure GA4 in GTM to fire on the `page_view` event (not its automatic page view).

## Redirects

Old-site URLs go in `routes/redirects.php` as `Route::permanentRedirect('/old', '/new');` (empty in the template), or in Filament > SEO > Redirects when the client manages them.

## Commands

First time (Windows, inside the project folder):

```
composer install
copy .env.example .env
php artisan key:generate
php artisan curator:token
type nul > database\database.sqlite
php artisan migrate --seed
npm install
```

`gd` must be enabled in `php.ini` (`extension=gd`) for the image pipeline. After enabling it, or after importing images, run `php artisan images:variants`.

Fill `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` in `.env` before `migrate --seed`. `MAIL_ADMIN_ADDRESS` (optional) receives every lead besides the emails set in the admin.

Every day (two terminals): `php artisan serve` and `npm run dev`, then open http://127.0.0.1:8000 and http://127.0.0.1:8000/admin.

Projects copied from an older version of this template: `php artisan migrate` adds the new tables, columns and settings (role, lead status, page SEO, redirects, post SEO fields, settings migration `2026_12_14_000001`); existing panel users become `admin`.

Database: `php artisan migrate` (new migrations only) · `php artisan db:seed --class=<Name>Seeder` (one table) · `php artisan migrate:fresh --seed` (rebuild, deletes all data).

Production mode locally: stop `npm run dev`, delete `public/hot`, `npm run build`, then `php artisan serve` + `php artisan inertia:start-ssr`.

Tests: `php artisan test`. Stale caches: `php artisan optimize:clear`.

## .env modes

| Mode | APP_URL | APP_DEBUG | Processes |
|---|---|---|---|
| Development | http://127.0.0.1:8000 | true | `php artisan serve` + `npm run dev` |
| Demo link | `https://<words>.trycloudflare.com` | false | build + serve + `inertia:start-ssr` + `cloudflared tunnel --url http://127.0.0.1:8000` |
| Production | `https://<domain>` | false | host with PHP + Node, SSR under a process monitor |

## Pending (per project)

- Site Plan from the source (design or existing brand/page), then replace `data/home.js` copy and the seeders.
- Fonts: self-host WOFF2 in `public/fonts/` and swap the font tokens.
- Brand images in Settings > Site; real content in the admin.
- GTM container and tags; list the tools in the privacy page.
- Legal review of `/privacy` and `/terms`.
- Redirect map if the landing replaces an old site.
- Lighthouse 90+ on mobile on the built site (LCP < 2.5 s, CLS < 0.1, INP < 200 ms).
- `APP_ENV=production` on the live server (robots.txt allows crawling only there).
- Settings > Site > Business and Forms: legal data, hours, map, WhatsApp, lead emails, webhook; captcha keys (Turnstile recommended) once the domain exists.
- Privacy page: mention Turnstile/reCAPTCHA and the webhook destination when they are on.
- Editors: create the client's users with role `editor` unless they must touch settings.
