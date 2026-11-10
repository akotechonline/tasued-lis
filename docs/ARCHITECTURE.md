# Architecture

This document explains how the TASUED LIS theme is put together: what each module does, how data flows, and the reasoning behind the main design decisions.

## Design goals

1. **Editable by non-developers.** Department staff manage everything from the WordPress dashboard: records in plain forms and page layouts in free Elementor. No change should need a developer.
2. **Few dependencies.** The theme has no Composer packages and no front-end framework, and it needs no form, SEO or security plugin. The only required plugin is free Elementor. This keeps the site cheap to host and easy to hand over.
3. **Structured data first.** People, research and events are records with fields, not text pasted into pages. The same record feeds its own page, every listing, search, the repository and the structured data that search engines read.
4. **Safe defaults.** Security, privacy (Nigeria Data Protection Act) and accessibility are built in, not left to plugins.

## Bootstrap

`functions.php` defines `TL_VERSION`, `TL_DIR` and `TL_URI`, then loads one module per concern from `inc/`. Each module registers its own hooks, so a feature can be read and changed in one file.

Demo and import data are large and only needed during setup:
- `demo-data.php`
- `demo-content-2.php`
- `demo-layouts.php`
- `official-data.php`

These files are loaded only by the importer, never on normal requests.

## Modules

| Module | Responsibility |
|---|---|
| `helpers.php` | Small shared utilities (asset URLs, minified-asset selection, formatting). |
| `options.php` | **Department Profile** settings page. All site-wide facts live in one option, `tl_profile`, and are read with `tl_opt( $key )`, which caches them for the request. Facts include the name, contacts, HOD, social links, verification tags and Paystack keys. |
| `setup.php` | Theme supports, menus, image sizes, asset loading, and performance work: deferred scripts, unused core styles dequeued, emoji scripts removed. |
| `content-types.php` | 14 custom post types, plus the shared `Research area` taxonomy that links people, research, publications, projects, courses, collections and news. |
| `fields.php` | Declarative meta boxes. Each field is one line: `key => array( label, type, help, options )`. Values are stored as `_tl_{key}` post meta. There are 13 field types, including media, file, gallery, date and person/people pickers. |
| `singles.php`, `archives.php` | Templates for single records and for taxonomy, news and search archives. The theme draws the facts. A record can optionally add an Elementor body underneath. |
| `template-tags.php` | Reusable UI pieces (cards, lists, badges) shared by widgets, archives and search. |
| `widgets/` | Elementor integration (see below). |
| `elementor.php` | Registers the widget categories and widgets, enables Elementor on custom post types, and maps Elementor defaults to the theme's fonts and colours. |
| `site-parts.php` | Header and footer as Elementor documents (`tl_part`), with a built-in fallback until one is published, plus the `[tl_sitemap]` shortcode. |
| `repository.php` | Institutional repository: catalogue records, access levels (open, embargoed, restricted), download counting, APA and BibTeX citations, and search and browse. |
| `research-submit.php` | Public submission of research (`[tl_research_submit]`). Each submission becomes a pending record; editors approve or decline it, and the submitter is emailed at each step. |
| `forms.php` | Built-in forms (enquiry, news submission, alumni registration, problem reports). Messages are stored as `tl_submission` posts and emailed to the department. |
| `store.php` | Paid downloads and donations through Paystack. Orders are stored as `tl_order` posts. |
| `records.php` | One admin view of messages, purchases, donations and downloads, with filters, totals, CSV export and personal-data export and erase by email. |
| `seo.php` | Titles, meta descriptions, Open Graph cards and JSON-LD structured data. Switches off when Yoast SEO or Rank Math is active. |
| `security.php` | Login lockouts, hidden usernames, XML-RPC off, security headers, `.htaccess` rules for sensitive files, and a status page. |
| `protection.php` | Refuses AI-training crawlers, site copiers and scrapers, and publishes machine-readable rights statements. Normal reading and citing stay free. |
| `backup.php` | Full-site backups (database, uploads, plugins) to a single zip, with restore on the same or another server. |
| `branding.php` | Branded login screens, transactional emails and dashboard. |
| `credits.php` | Footer credit and Credits page. |
| `importer.php`, `plugins.php`, `pdf.php` | One-click setup, the Elementor install prompt, and a minimal PDF writer that creates demonstration full-text files. |

## Elementor widgets

`widgets/base.php` defines two abstract classes:

- **`TL_Widget_Base`** extends `\Elementor\Widget_Base`. It provides shared controls (section heading, eyebrow, alignment, background tint, spacing) and shared rendering helpers, so each widget only declares what is unique to it.
- **`TL_Listing_Widget`** extends `TL_Widget_Base`. It adds query controls (content type, group or taxonomy filter, count, columns, order) for widgets that list records.

On top of these:

- `sections.php` holds **28 section widgets**: hero, page header, stats, cards, steps, call to action, contact, forms, ticker, logos, spotlight, FAQs, timeline, and the site header and footer, among others.
- `listings.php` holds **11 listing widgets**: people, research, projects, publications, events, news, achievements, graduates, alumni, opportunities and collections.

Every widget appears in two Elementor panel groups, *TASUED LIS: page sections* and *TASUED LIS: header and footer*.

Because listing widgets query live records, adding a lecturer or an event in the dashboard updates every page that lists them. Nobody has to edit those pages.

Heading text supports two small conveniences:
- `*stars*` highlight words in the accent colour.
- Tokens such as `{department}`, `{hod}` and `{email}` are filled from the Department Profile.

## Front end

- **CSS:** `assets/css/theme.css` is hand-written, built on CSS custom properties (colour, type scale, spacing, radius), and mobile-first. `theme.min.css` is generated by `scripts/build.sh`. The theme loads the minified file when it exists and `SCRIPT_DEBUG` is off; this logic is in `tl_min()` in `setup.php`.
- **JavaScript:** `assets/js/theme.js` is one dependency-free script, loaded with `defer`. It handles the header and mega menu, search, filters, tabs, counters, reveal-on-scroll, copy buttons and the lightbox. On pages built only from theme widgets, no jQuery or Elementor front-end scripts are loaded.
- **Images:** every image slot uses a fixed aspect ratio with `object-fit`, so editors can replace a photo of any shape without breaking the layout. Portrait crops favour the upper part of the image so faces stay in frame.
- **Accessibility:**
  - Skip link, landmarks, visible focus, and fully keyboard-operable menus, tabs and lightbox.
  - `prefers-reduced-motion` is respected.
  - Colour pairs meet WCAG 2.2 AA.

## Payments flow (Paystack)

1. The buyer submits an email address. The theme creates a pending `tl_order` with a unique reference and initialises a transaction through the Paystack REST API.
2. Paystack redirects back. The theme verifies the transaction server-side through `/transaction/verify/{reference}`, without trusting the redirect.
3. The webhook endpoint accepts events only when the `x-paystack-signature` header matches an HMAC-SHA512 of the raw body, computed with the secret key (checked with `hash_equals`).
4. Paid files live in a private folder and are streamed through PHP only for a verified order, within the download window (`TL_DL_DAYS`). The buyer receives the link on screen and by email.

Secret keys are entered in the Department Profile and stored in the database. They are never committed to code.

## Security model

- **Login:** failed attempts are counted per IP in transients. A lockout starts at 20 minutes and doubles with each repeat in the same day, up to 24 hours. It steps aside if a dedicated security plugin is active.
- **Enumeration:** author archives and REST user listings don't expose usernames.
- **Hardening:** XML-RPC is disabled. Responses send security headers. Server rules deny direct access to sensitive files. Backup and private download folders contain `Require all denied`.
- **Input and output:** all input is sanitised with WordPress APIs and all output escaped (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`). Every form and admin action is protected with nonces and capability checks.
- **Privacy:** personal data from forms and orders can be exported or erased by email address from *Records*, supporting requests under the Nigeria Data Protection Act.

## Data portability

`backup.php` writes the database, uploads and plugins into one zip in `wp-content/uploads/tl-backups`. That folder is closed to the web. A restore first backs up the current site, then imports the zip and rewrites URLs and the table prefix for the target server, so the same file moves the site between hosts.
