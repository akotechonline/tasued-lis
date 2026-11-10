# Development

## Local setup

Any local WordPress works, for example [LocalWP](https://localwp.com/), [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) or MAMP.

1. Symlink or copy `tasued-lis/` into `wp-content/themes/`.
2. Activate the theme.
3. Run **Appearance → TASUED LIS Setup → Build my website**. This gives you a complete site with sample records to work against.
4. While editing CSS or JS, set `define( 'SCRIPT_DEBUG', true );` in `wp-config.php`. The theme then loads `theme.css` instead of the minified copy.

## Conventions

- **Prefixes:**
  - Functions, hooks and options start with `tl_`.
  - Post types start with `tl_`.
  - Post meta keys start with `_tl_`.
  - Classes start with `TL_`.
  - CSS classes start with `tl-` and follow BEM (`tl-card__title`, `tl-card--featured`).
- **Coding standard:** WordPress Coding Standards (tabs, Yoda conditions, escaping late, sanitising early). Any rule exception is marked inline with `phpcs:ignore` and a reason.
- **Text domain:** every user-facing string is translatable with the `tasued-lis` text domain.
- **One concern per file** in `inc/`. A new feature gets its own module, required from `functions.php`.
- **Fields are declarative.** To add a field, add one line to the content type's array in `inc/fields.php`. Saving, sanitising and the admin UI follow from its type.
- **Plain language in the admin.** Labels and help text are written for department staff, not developers.

## Versioning and releases

The theme uses semantic-style versions (`MAJOR.MINOR.PATCH`). The version appears in two places, and `scripts/build.sh` refuses to build if they differ:

- `style.css` → `Version:`
- `functions.php` → `TL_VERSION`. It is also used as the cache-busting query string on assets.

To make a release:

```bash
# 1. Bump the version in style.css and functions.php
# 2. Add an entry to CHANGELOG.md
./scripts/build.sh                     # regenerates theme.min.css, writes dist/tasued-lis-<version>.zip
git commit -am "Release 1.9.7"
git tag v1.9.7
```

## Deployment

Upload the built zip in **Appearance → Themes → Add New → Upload Theme** (choose *Replace current with uploaded*). With SSH access, use WP-CLI:

```bash
scp dist/tasued-lis-<version>.zip user@host:~/
ssh user@host "cd ~/public_html && wp theme install ~/tasued-lis-<version>.zip --force"
```

Page content lives in the database (Elementor data), not in the theme. Updating the theme never overwrites what editors have built. After changes that affect Elementor output, clear Elementor's generated CSS: **Elementor → Tools → Regenerate CSS & Data**. Then clear any page cache.

Before a risky change on a live site, take a backup from **Appearance → Backup & Move**.

## Checking a change

- Run `php -l` on edited PHP files.
- Test pages at 390 px (mobile), 768 px and 1440 px.
- Tab through the page: every control should be reachable and show a visible focus ring.
- Replace an image with a very tall and a very wide one; the frame should not change shape.
- With Yoast SEO or Rank Math active, check that the theme's SEO output steps aside (only one set of meta tags).
