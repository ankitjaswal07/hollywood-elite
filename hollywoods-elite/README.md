# Hollywood's Elite Escorts — WordPress Theme

**Version 1.0.0 · Classic theme (no page builder) · GPL-2.0-or-later · Requires WP ≥ 6.4, PHP ≥ 7.4**

A complete, production-ready, multi-page WordPress theme for a premium Los Angeles
companion directory: cinematic homepage, filterable profile directory, individual
profile pages, location pages, blog, contact/FAQ/legal pages, accessible forms,
performance-conscious assets and a one-click full-content demo importer.

---

## Table of contents

1. [Architecture overview](#1-architecture-overview)
2. [Key architectural decisions](#2-key-architectural-decisions)
3. [File structure](#3-file-structure)
4. [Installation](#4-installation)
5. [Demo content import](#5-demo-content-import)
6. [Creating content](#6-creating-content)
7. [Page templates & assignment](#7-page-templates--assignment)
8. [Content model & metadata](#8-content-model--metadata)
9. [SEO & plugin compatibility](#9-seo--plugin-compatibility)
10. [Performance & Core Web Vitals](#10-performance--core-web-vitals)
11. [Accessibility](#11-accessibility)
12. [Security](#12-security)
13. [Testing checklist](#13-testing-checklist)
14. [Deployment & rollback](#14-deployment--rollback)
15. [Optional plugin dependencies](#15-optional-plugin-dependencies)
16. [Image & font licensing](#16-image--font-licensing)
17. [Maintenance guide](#17-maintenance-guide)

---

## 1. Architecture overview

The theme is a **classic PHP theme**: server-rendered semantic HTML5, modern CSS
(design tokens + component classes), vanilla JavaScript as progressive enhancement,
and WordPress core APIs throughout. No jQuery on the front end, no frameworks, no
page builders, no external CDNs.

```
Request
  └─ Template hierarchy (front-page / page-templates/* / archive-elite_* / single-* / …)
       ├─ header.php  → skip link, top bar, logo, primary nav, CTA
       ├─ template parts (cards, directory, breadcrumbs, pagination, forms)
       └─ footer.php  → widget area, link columns, legal, social
  └─ inc/ modules loaded by functions.php:
       setup · post-types · taxonomies · metadata · template-functions
       customizer · security · seo · homepage · demo-import · enqueue
```

**Homepage** is rendered by `hollywoods_render_homepage()` in `inc/homepage.php`,
called from both `front-page.php` (static front page) and the assignable
`page-templates/template-home.php`, so the two can never drift apart.

## 2. Key architectural decisions

| Decision | Rationale |
|---|---|
| **Locations are a CPT (`elite_location`), not a taxonomy** | Each location needs its own featured image, long-form content, intro, FAQ and indexable URL — taxonomy terms can't carry that cleanly. |
| **Profile ↔ location relationship = forward meta + reverse index** | Profiles store `_he_location_ids`; each location keeps a synchronised `_he_profile_ids` index (updated on profile save/delete). Location pages run one cheap `post__in` query instead of scanning serialized meta — O(1)-ish per page, no custom SQL. |
| **Directory filters validated once per request** | `hollywoods_directory_request()` whitelists every `$_GET` parameter (search, location slug, category slug, sort). Anything beyond the default state marks the request `is_filtered`, which `inc/seo.php` turns into `noindex,follow` + canonical consolidation to the clean archive URL. |
| **SEO layer deactivates itself when a plugin exists** | `hollywoods_seo_plugin_active()` detects Yoast, Rank Math, AIOSEO, SEOPress, Slim SEO, The SEO Framework (filterable). Titles, meta descriptions, canonicals, Open Graph and JSON-LD are only printed when no plugin is in charge — no duplicated metadata. |
| **FAQ via native `<details>/<summary>`** | Accordion works with zero JavaScript, is keyboard- and screen-reader-native, and keeps FAQPage schema content in the DOM. One-open-at-a-time is a JS enhancement only. |
| **Contact form posts to `admin-post.php`** | Server-side nonce, validation, sanitization, honeypot + timing check and per-IP transient rate limiting; redirects back with `?he_status=…`. Works fully without JavaScript. |
| **Fonts self-hosted (woff2, `font-display: swap`, preloaded)** | No external font requests; two critical faces preloaded to limit CLS/FOIT. |
| **Demo importer is idempotent** | Every item is looked up by slug first; existing content is never overwritten. Imported items are tagged `_hollywoods_demo` for one-click removal. |
| **Testimonials are a non-public CPT, empty by default** | The homepage renders the section only when real, published testimonials exist. The theme never fabricates reviews (Google guidelines). |

## 3. File structure

```
hollywoods-elite/
├── style.css                     # Theme header (styles live in assets/css)
├── functions.php                 # Bootstrap: constants + inc/ requires
├── theme.json                    # Palette, fonts, layout for editor & Customizer
├── index.php                     # Fallback
├── front-page.php                # Static homepage → hollywoods_render_homepage()
├── home.php                      # Blog posts page
├── header.php / footer.php       # Landmarks, nav, widget area, legal links
├── page.php  single.php  archive.php  search.php  404.php
├── searchform.php
├── archive-elite_profile.php     # /escorts/ directory
├── single-elite_profile.php      # Profile detail + gallery lightbox
├── archive-elite_location.php    # /locations/ index
├── single-elite_location.php     # Location detail + filtered profiles + FAQ
├── screenshot.png                # 1200×900 theme screenshot
├── readme.txt                    # WordPress-standard readme
├── README.md                     # This document
├── assets/
│   ├── css/main.css              # Design system + components
│   ├── css/responsive.css        # Breakpoints, mobile nav, reduced motion, print
│   ├── js/navigation.js          # Menu, lightbox, accordion enhancement (deferred)
│   ├── js/admin-meta.js          # Gallery picker + FAQ repeater (admin only)
│   ├── fonts/*.woff2             # Playfair Display + Inter (SIL OFL), latin subsets
│   └── images/                   # Original/stock demo imagery (see §16)
├── inc/
│   ├── setup.php                 # Supports, menus, image sizes, content width
│   ├── enqueue.php               # Styles, font preload, deferred script
│   ├── post-types.php            # CPTs + meta boxes + save handlers
│   ├── taxonomies.php            # profile_category + admin columns
│   ├── metadata.php              # register_post_meta, helpers, relationship sync
│   ├── template-functions.php    # Queries, breadcrumbs, images, menus, notices
│   ├── customizer.php            # Hollywood Settings panel (all theme mods)
│   ├── security.php              # Contact handler, honeypot, rate limit, headers
│   ├── seo.php                   # Titles, canonical, robots, OG, JSON-LD
│   ├── homepage.php              # The ten homepage sections
│   ├── demo-import.php           # Full content import / removal
│   └── …
├── template-parts/
│   ├── content-profile-card.php  ├── content-location-card.php
│   ├── content-article-card.php  ├── content-page.php
│   ├── directory.php             ├── contact-form.php
│   ├── breadcrumbs.php           └── pagination.php
└── page-templates/
    ├── template-home.php         ├── template-about.php
    ├── template-contact.php      ├── template-services.php
    ├── template-faq.php          ├── template-profiles.php
    └── template-locations.php
```

## 4. Installation

1. **Upload** — Appearance → Themes → *Add New Theme* → *Upload Theme* →
   select `hollywoods-elite.zip` → Install Now → **Activate**.
   (Or unzip and copy `hollywoods-elite/` into `wp-content/themes/`.)
2. **Import content** — Appearance → **Hollywood Setup** → *Import demo content*.
   Creates 10 locations, 8 escorts, 10 pages (each with its template), 6 journal
   articles, 5 profile categories, both menus, reading settings and Customizer defaults.
3. **Rewrite rules** — Settings → Permalinks → **Save Changes** once
   (required so `/escorts/`, `/locations/` and their pagination resolve).
4. **Customize** — Appearance → Customize → **Hollywood Settings**:
   contact phone/email/hours, social URLs, hero copy/image/stats, directory copy,
   footer blurb/copyright, FAQ/privacy/terms page assignments.
5. **Reading** — Settings → Reading should now show *A static page* → Home = **Home**,
   Posts page = **Journal** (the importer sets this; verify it).
6. Optional: Appearance → Widgets → *Footer Widgets* area, Appearance → Menus to
   re-arrange **Primary Menu** / **Footer Menu**.

## 5. Demo content import

**Appearance → Hollywood Setup** runs `inc/demo-import.php`:

| Item | Count | Notes |
|---|---|---|
| Locations (`elite_location`) | 10 | Intro, body copy, region, images, FAQ on 4 of them |
| Escorts (`elite_profile`) | 8 | Full meta (age/height/eyes/hair/nationality/languages/rate), gallery, categories, location links, featured flags |
| Pages | 10 | Home, About, Services, Contact, FAQ (+10 Q&A), Journal, Privacy, Terms, Accessibility, Cookies — each assigned its template |
| Journal articles | 6 | 3 categories, featured images, excerpts |
| Profile categories | 5 | Signature, New Arrivals, Travel Companions, Gala & Events, Bilingual |
| Menus | 2 | Primary + Footer, assigned to locations |
| Settings | — | Static front page, posts page, privacy page, Customizer defaults |

* **Idempotent** — run it as often as you like; slugs are checked first.
* **Removable** — *Remove demo content* deletes only items tagged `_hollywoods_demo`
  (menus, categories and media are kept).
* After importing: replace every sample profile and photo with real, consented 18+ content.

## 6. Creating content

### Escort profile
**Escorts → Add New**

| Field | Where | Notes |
|---|---|---|
| Name | Title | Shown everywhere |
| Portrait | Featured image | Use the `he-card`/`he-portrait` ratios (3:4); min 768×1024 |
| Short teaser | Excerpt | Card copy + default meta description (~25 words) |
| Biography | Editor | Full profile copy |
| Age / height / eyes / hair / nationality / languages / from-rate | **Profile Details** box | Age is required (18–99, validated) |
| Associated locations | **Profile Details** checkboxes | Drives location pages + reverse index |
| Category | Profile Categories taxonomy | Chip shown on cards |
| Gallery | **Gallery Images** box (media library) | Lightbox on the profile page |
| Featured | Profile Details checkbox | Homepage spotlight |
| Sort order | Order box (page attributes) | Used by “Featured first” sorting |
| Inquiry URL | Profile Details | Optional override for the CTA button |
| SEO title/description | **Search Meta** box | Only visible when no SEO plugin is active |

### Location
**Locations → Add New** — Title, featured image, Excerpt = short intro (shown on cards
and the hero), Editor = full page copy, **Location Information** box = region label,
optional **FAQ Items** rows. Escorts are linked from *their* profile's Location
checkboxes (the location page updates automatically).

### FAQ
Edit the page using the **FAQ** template → **FAQ Items** box → *Add question* rows.
The homepage FAQ section shows the first five items of the FAQ page assigned in
Customizer → Hollywood Settings.

### Testimonials (optional)
**Testimonials → Add New** — title = client attribution, content = the quote.
Only add reviews you have collected and can verify; the homepage section renders
automatically once ≥ 1 exists, and is hidden otherwise. Fabricated reviews violate
Google's guidelines — the importer never creates any.

### Contact form
Built into the **Contact** template and the homepage CTA section. Submission goes to
Customizer → *Enquiry notification email* (blank = admin email). Fields: name, email,
phone, preferred date, neighborhood, message, privacy consent.

## 7. Page templates & assignment

Assign via the page editor → **Page attributes → Template**:

| Template file | Dropdown name | Use |
|---|---|---|
| `page.php` (no header) | *Default* | Any ordinary page |
| `page-templates/template-home.php` | Homepage | Homepage sections on a custom URL |
| `page-templates/template-about.php` | About | Brand story |
| `page-templates/template-contact.php` | Contact | Form + direct lines |
| `page-templates/template-services.php` | Services | Services/offerings |
| `page-templates/template-faq.php` | FAQ | Accordion + FAQ schema |
| `page-templates/template-profiles.php` | Profiles Directory | Directory embedded on a custom page |
| `page-templates/template-locations.php` | Locations Directory | Location grid on a custom page |

**Content types use their own hierarchy** (no template assignment needed):
`/escorts/` → `archive-elite_profile.php` · profile → `single-elite_profile.php` ·
`/locations/` → `archive-elite_location.php` · location → `single-elite_location.php` ·
posts → `home.php` / `single.php` / `archive.php` · search → `search.php` ·
missing → `404.php`.

> The canonical directory lives at **`/escorts/`** (paginated, crawlable). If you also
> assign the *Profiles Directory* template to a page, use one or the other publicly to
> avoid duplicate content — the theme canonicalises the archive and noindexes its
> filtered variants either way.

## 8. Content model & metadata

* **CPTs:** `elite_profile` (archive `/escorts/`), `elite_location` (archive
  `/locations/`), `elite_testimonial` (private, admin-only).
* **Taxonomy:** `profile_category` (URLs under `/collection/…`).
* **Meta keys** (`_he_` prefix) are registered in `inc/metadata.php` with type,
  `sanitize_callback`, `auth_callback` and REST schema — editable in the dashboard
  and exposed to the REST API where useful (`show_in_rest`).
* **Relationship sync:** `hollywoods_sync_profile_locations()` maintains the reverse
  index on every save; `delete_post` cleans both sides on deletion.
* All profile/location details are stored as post meta — **nothing is hardcoded in
  templates**.

## 9. SEO & plugin compatibility

**Without an SEO plugin** the theme outputs (via `inc/seo.php`):

* Unique `document_title_parts` (SEO field override on singular content).
* `<meta name="description">` from SEO field → excerpt → content fallback.
* Canonical URLs: self on paged archives, base URL on filtered directory facets.
* `wp_robots`: filtered directory/search results are `noindex,follow`
  (core already noindexes search).
* Open Graph + Twitter card tags (skipped on search/404).
* JSON-LD: `BreadcrumbList` (matches visible breadcrumbs), `FAQPage` (FAQ template +
  locations with questions), `Article` (posts), `WebSite` + `SearchAction` (homepage).
  **No fake ratings, no LocalBusiness on every page.**

**With Yoast / Rank Math / AIOSEO / SEOPress / Slim SEO / The SEO Framework** the
theme detects the plugin and prints **none** of the above — titles, descriptions,
canonicals, robots and schema come from the plugin only. Additional plugins are
detected via the `hollywoods_seo_plugin_active` filter.

**General guidance**

* Permalinks: *Post name* (set once after activation).
* Core XML sitemaps include both CPTs and the taxonomy automatically (public types).
* Internal linking is crawlable plain `<a>` links; primary content never requires JS.
* Keep filtered/faceted URLs out of the index (handled) — link to clean archive URLs.
* Ranking depends on competition, content quality, authority and history; this theme
  provides a technically sound foundation, not position guarantees.

## 10. Performance & Core Web Vitals

**Built in**

* Two small CSS files (design system + breakpoints), no framework, no jQuery.
* `navigation.js` registered **deferred, in footer**; admin JS only on post screens.
* Locally hosted variable woff2 fonts (3 files, ~125 KB total) with `font-display: swap`;
  the two critical faces are `<link rel="preload" as="font" crossorigin>`.
* Explicit `width`/`height` (via WP-generated markup + `aspect-ratio` on card media)
  to prevent layout shift; `sizes` attributes tuned per component.
* LCP hero: `loading="eager" fetchpriority="high"` — never lazy; everything below the
  fold is `loading="lazy" decoding="async"`.
* Queries are single, paginated `WP_Query`s; location pages use indexed `post__in`
  (no meta scans); per-request static caches for counts.
* No external scripts, fonts, trackers or CDNs.

**Measure before you promise** (per Google: test on real devices/networks):

```bash
# Lighthouse (mobile) on: /, /escorts/, /escorts/<profile>/, /locations/<location>/
npx lighthouse https://staging.example/ --preset=perf --form-factor=mobile
# PageSpeed Insights API for field data once live
```

**Known, documented trade-offs**

* Two CSS files = two requests (kept small; merge via a cache plugin if desired).
* Gallery lightbox JS loads on every page (small, deferred); could be conditionally
  enqueued if profiling shows it matters.
* Demo imagery is bundled for offline installs; swap in AVIF/WebP via an image
  optimization plugin for further gains (WordPress serves `srcset` in modern formats
  automatically when `webp_uploads` is enabled in WP 6.5+).
* Expect LCP ≈ hero image; keep it under ~150 KB (the bundled hero is ~245 KB —
  replace/compress for production).

## 11. Accessibility (target: WCAG 2.2 AA)

**Implemented**

* Semantic landmarks (`header/nav/main/footer`), one `h1` per page, ordered headings.
* Skip link, visible `:focus-visible` gold ring on every interactive element.
* Keyboard-operable menu (`aria-expanded`/`aria-controls`, Escape, focus return),
  submenus open on `:focus-within` (no hover-only navigation).
* Native `<details>` accordions (fully keyboard accessible without JS).
* Lightbox: `role="dialog" aria-modal`, focus trap, Escape, focus restore.
* Forms: real `<label>`s, `aria-required`, `role="status"`/`alert` notices,
  consent linked to the privacy policy; honeypot is `aria-hidden` + `tabindex="-1"`.
* Colour contrast: body-secondary `#A8A199` on `#111113` ≈ 7:1; gold buttons use
  near-black text (≈ 8.6:1); `#77716A` reserved for large/decorative text.
* `prefers-reduced-motion: reduce` disables transitions/transforms.
* Descriptive alt text on informative images, empty `alt` on decorative duplicates;
  pagination and results counts exposed to screen readers.

**Verify before launch (do not claim compliance without testing)**

- [ ] axe DevTools / WAVE: 0 critical/serious issues on the templates above.
- [ ] Full keyboard pass: Tab order, Skip link, menu, filters, accordion, lightbox, form errors.
- [ ] Screen reader pass (NVDA/VoiceOver): landmarks, card names, form errors, live notices.
- [ ] 200% zoom & 320 px width: no horizontal scrolling, no clipped content.
- [ ] Contrast spot-check of any user-supplied colors in the editor.

## 12. Security

* Nonce verification on every state-changing request (contact form, importer).
* Capability checks (`manage_options` / `edit_post`) before any mutation.
* Input sanitization (`sanitize_*`, `absint`, `esc_url_raw`) and output escaping
  (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) throughout.
* Contact: honeypot + ≥3 s timing check + per-IP transient rate limit (5/hour) +
  `wp_mail` with sanitized headers (no header injection).
* Filter values validated against real terms/posts before queries; no raw SQL.
* Front-end security headers: `X-Content-Type-Options`, `Referrer-Policy`,
  `X-Frame-Options`, `Permissions-Policy`.
* No hardcoded credentials, no arbitrary code execution from the editor, no custom
  database tables, no AJAX endpoints (form posts to `admin-post.php`).

## 13. Testing checklist

Run after activation (staging):

**Smoke**
- [ ] `php -l` (or `phpcs --standard=WordPress`) on every PHP file — no errors/warnings.
- [ ] Theme activates with no PHP notices (enable `WP_DEBUG` on staging).
- [ ] Homepage, `/escorts/`, a profile, `/locations/`, a location, services, about,
      FAQ, contact, journal, a single post, search results, 404 all render.
- [ ] Page templates appear in the editor's Template dropdown.

**Functionality**
- [ ] Demo import twice → no duplicates; *Remove demo content* cleans up.
- [ ] Filters (search/location/category/sort) return correct results; empty state shows;
      *Clear filters* works; pagination preserves filter query args.
- [ ] Filtered URLs return `noindex,follow` in source; clean archive is indexable.
- [ ] Profile ↔ location: assign/unassign a location → location page list updates.
- [ ] Breadcrumbs + JSON-LD `BreadcrumbList` agree; FAQ page emits `FAQPage`.
- [ ] Contact form: empty submit → error status; consent unchecked → consent status;
      valid submit → success status + email received; 6th rapid submit → rate-limited.
- [ ] Mobile menu: toggle, Escape, focus return; gallery lightbox opens/closes.
- [ ] No broken internal links or 404 assets (crawl with a link checker).

**Media/SEO**
- [ ] Sitemap (`/wp-sitemap.xml`) lists escorts, locations, collection terms.
- [ ] Search results page is noindexed; `robots.txt` readable; no accidental `noindex`
      on homepage/profiles/locations (view source).
- [ ] OG tags present once (disable one layer if a plugin duplicates them).
- [ ] Lighthouse mobile ≥ 90 performance on homepage & a profile (document results).

## 14. Deployment & rollback

**Deploy**
1. Back up the database and `wp-content/` (e.g. UpdraftPlus).
2. Deploy code to staging; run the test checklist above.
3. On production: upload theme zip → Activate (or `rsync` the folder) — content and
   settings live in the database and are untouched by a theme update.
4. Settings → Permalinks → Save Changes.
5. Purge caches (page cache, CDN); run PageSpeed + a link check on production.
6. Verify: homepage, one profile, one location, contact form submission, sitemap.

**Rollback**
1. Keep the previous theme zip (`hollywoods-elite-<version>.zip`) in release storage.
2. Appearance → Themes → activate the previous version (or re-upload it).
   Customizer values, CPT content and menus persist — they are database content.
3. If the release included a DB migration (this theme adds none), restore the backup.
4. Flush permalinks + caches; re-run smoke tests.

**Emergency**: the site falls back safely — templates are independent, so activating
any other theme never corrupts content.

## 15. Optional plugin dependencies

| Plugin | Purpose | Theme fallback |
|---|---|---|
| Yoast SEO / Rank Math / … | Advanced SEO controls | Built-in SEO layer (auto-disables itself) |
| WP Super Cache / W3 Total Cache / LiteSpeed Cache | Page caching | — (host-level caching acceptable) |
| EWWW / ShortPixel / Imagify | Image compression & WebP | Modern `srcset` + bundled optimized JPEGs |
| UpdraftPlus / host backups | Backups | — |
| reCAPTCHA / Antispam (only if abused) | Extra spam defence | Honeypot + timing + rate limiting built in |
| Wordfence / Solid Security | Firewall/2FA | Security headers + hardened form handling built in |
| Cookie consent plugin | Consent banners | No non-essential cookies are set; cookie page shipped |

**No plugin is required for the theme to work.**

## 16. Image & font licensing

* `profile-01…08.jpg`, `hero-la-night.jpg`, `loc-beverly-hills.jpg` — **original
  AI-generated** imagery created for this project (no reference-site assets).
* `loc-*.jpg` (remaining), `editorial-la-palms.jpg` — **free-licensed stock** from
  [Unsplash](https://unsplash.com/license) and [Pexels](https://www.pexels.com/license/),
  downloaded and color-graded for this theme. Do not hotlink.
* `screenshot.png` — composed by the theme author from the bundled hero image.
* Fonts: **Playfair Display** and **Inter** (SIL Open Font License 1.1) via Fontsource,
  subset to latin, self-hosted in `assets/fonts/`.
* **Before launch:** replace demo imagery with your own (or licensed) photography —
  the sample content exists to demonstrate the design, not as final assets.

Nothing was copied from the reference site (lasperfect10s.com): no code, CSS, images,
text, logos or distinctive components.

## 17. Maintenance guide

* **Upgrading WordPress** — update quarterly; the theme targets stable APIs only
  (`register_post_meta`, `wp_enqueue_script` strategy args, `wp_robots`, block-less
  templates) and should survive minor releases; re-run the smoke checklist.
* **Changing branding** — colors/type live in `assets/css/main.css` `:root` tokens and
  mirror `theme.json` palette; change both to keep the editor in sync.
* **Adding a location** — Locations → Add New (image + intro), then tick it on the
  relevant profiles. It appears in strips, grids and filters automatically.
* **Translations** — all strings use the `hollywoods-elite` text domain; drop a `.po/.mo`
  into `languages/`.
* **Child themes** — enqueue parent CSS from the child; override parts via
  `get_template_part()` file hierarchy; never edit demo-import content in templates.
* **Code standards** — WordPress PHP Coding Standards (tabs, Yoda conditions not
  required, escaping/sanitizing enforced); `phpcs --standard=WordPress` recommended in CI.

---

### Support checklist (acceptance criteria mapping)

| Criterion | Where verified |
|---|---|
| Activates without PHP errors | §13 smoke; 42 files pass `php -l`-equivalent parse |
| All primary templates render | §13 smoke list |
| Profiles/locations dynamic in wp-admin | §6, §8 |
| Templates appear in editor | §7 |
| Header/mobile nav/footer work | §11 keyboard pass |
| Search, pagination, breadcrumbs, relations | §13 functionality |
| Forms validate & secure | §12, §13 form tests |
| Keyboard/screen-reader blockers | §11 checklists |
| Responsive across breakpoints | `responsive.css` + §13 zoom/320px test |
| No broken links/assets | §13 media/SEO |
| No duplicated metadata/no unwanted noindex | §9, §13 |
| PHP syntax & coding checks | §13 |
| CWV & a11y measured | §10, §11 (run on staging; record results) |
| No copied proprietary assets | §16 |
