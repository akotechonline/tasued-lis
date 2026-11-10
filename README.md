# TASUED LIS — Department Website Platform

A custom WordPress theme and content platform for the **Department of Library and Information Science, Tai Solarin Federal University of Education (TASUED)**. It turns WordPress into a departmental knowledge platform with a research repository, people directory, events, alumni, paid downloads, built-in forms and one-click site setup. Every page stays editable in free Elementor.

**Live preview:** [akotech.org/lis](https://akotech.org/lis/)

> Built **pro bono**: designed, developed and documented for free, for the good of humanity, as a contribution to the department.

![Home page](docs/screenshots/home.jpg)

| | |
|---|---|
| ![Research repository](docs/screenshots/research-repository.jpg) | ![Lecturers directory](docs/screenshots/lecturers.jpg) |
| ![Home on mobile](docs/screenshots/home-mobile.jpg) | ![Lecturers on mobile](docs/screenshots/lecturers-mobile.jpg) |

---

## Highlights

- **Structured content, not just pages.** 14 custom post types (people, research outputs, publications, projects, events, achievements, best graduating students, executive councils, alumni stories, courses, FAQs, history milestones, opportunities and digital collections), plus a shared *Research area* taxonomy that links them.
- **Institutional repository.** Theses, dissertations, projects and staff publications have catalogue records and access levels (open, embargoed and restricted). They also get download statistics, APA and BibTeX citations, and search and browse. A public submission workflow uses moderation and email notifications.
- **39 custom Elementor widgets.** These cover page sections (hero, stats, cards, steps, FAQs, timeline, forms and more) and live listings of every content type. Editors build pages by drag and drop, without touching code.
- **One-click setup.** *Appearance → TASUED LIS Setup* installs Elementor, then builds every page, the menus, the header and footer templates, the media and sample records. Sample content is flagged and can be removed in one click.
- **Payments.** Paid downloads and donations through **Paystack**, verified by webhook signature (HMAC-SHA512). After payment, buyers get private, time-limited download links. Paid files are served only through PHP.
- **Built-in forms and records.** Enquiry, news submission, alumni registration and problem reports, with no form plugin. Messages, purchases, donations and downloads are kept in one place, with CSV export and personal-data export and erase for requests under the **Nigeria Data Protection Act**.
- **Security without plugins.** Login lockouts and hidden usernames. XML-RPC is off, and the site sends safe headers. Server rules protect sensitive files, and a status page shows what is active. If a security plugin is detected, the lockout steps aside.
- **Content protection.** The site stays free to read and cite. AI-training crawlers, site copiers and bulk scrapers are refused, and the department's rights are stated in machine-readable form.
- **Backup and move.** One-file backups of the database, media and plugins. A backup can be restored on the same server or a new one, with web addresses and table prefix rewritten automatically.
- **SEO.** Titles, descriptions, social cards and schema.org structured data for the department, people, events, theses, publications, news, FAQs and breadcrumbs. These switch off automatically when Yoast SEO or Rank Math is active.
- **Accessibility and performance.** The site targets WCAG 2.2 AA colour contrast. It has keyboard navigation, a skip link, visible focus and reduced-motion support. Pages built only from theme sections load no jQuery and no Elementor scripts (about 150 KB saved). Images are lazy-loaded, fonts use swap loading, and the theme ships a minified stylesheet.
- **Branded admin experience.** Branded login screens, emails and dashboard, plus an illustrated website manual for non-technical staff.

## Tech stack

| Layer | Technology |
|---|---|
| CMS | WordPress 6.3+ (tested to 7.1) |
| Language | PHP 7.4+ (no Composer dependencies) |
| Page builder | Elementor (free); custom widgets extend `\Elementor\Widget_Base` |
| Front end | Vanilla JavaScript (no frameworks, no jQuery), hand-written CSS with custom properties |
| Payments | Paystack REST API and webhooks |
| Tooling | WP-CLI for deployment, Bash and Python build script |

## Repository layout

```
.
├── tasued-lis/              # The WordPress theme (this folder is what gets installed)
│   ├── functions.php        # Bootstrap: constants and module loading
│   ├── style.css            # Theme header (name, version, requirements)
│   ├── inc/                 # Feature modules, one concern per file
│   │   ├── widgets/         # Elementor widgets: base classes, sections, listings
│   │   └── …                # content types, fields, repository, store, forms, security…
│   ├── assets/
│   │   ├── css/             # theme.css (source), theme.min.css (built), admin.css
│   │   ├── js/              # theme.js (front end), admin.js
│   │   └── media/           # Default images used by the one-click setup
│   └── *.php                # Template hierarchy: header, footer, page, single, 404…
├── docs/
│   ├── ARCHITECTURE.md      # How the theme is organised and why
│   ├── DEVELOPMENT.md       # Local workflow, coding conventions, build and release
│   └── screenshots/
├── scripts/build.sh         # Minify CSS, check versions, package dist/tasued-lis-<version>.zip
├── CHANGELOG.md
└── LICENSE                  # GPL-2.0-or-later
```

## Getting started

**Requirements:** WordPress 6.3 or later, PHP 7.4 or later, and the free Elementor plugin (the theme offers to install it).

1. Build the package:
   ```bash
   ./scripts/build.sh            # → dist/tasued-lis-1.9.6.zip
   ```
2. Install it in WordPress: **Appearance → Themes → Add New → Upload Theme**. You can also use WP-CLI:
   ```bash
   wp theme install dist/tasued-lis-1.9.6.zip --activate --force
   ```
3. Open **Appearance → TASUED LIS Setup**:
   1. Install Elementor.
   2. Click **Build my website**.
4. Fill in **Appearance → Department Profile**: logo, contacts, social links and payment keys. These values appear site-wide.
5. Replace the sample records with verified information, then remove the rest with **Remove sample records**.

Editors don't need to read code. The full guide to editing each part of the site is in [`tasued-lis/readme.txt`](tasued-lis/readme.txt).

## Documentation

- [Architecture](docs/ARCHITECTURE.md): modules, data model, rendering, integrations and security model.
- [Development](docs/DEVELOPMENT.md): workflow, conventions, build and deployment.
- [Changelog](CHANGELOG.md).

## Author

**Rasheed Akorede Adigun** — designer and lead developer.

## License

[GPL-2.0-or-later](LICENSE), as required for WordPress themes. The department's name, logo and photographs are not covered by this license.
