# Sitemap Module (generic, no configs folder)

Self-contained HTML sitemap module. Legacy `sitemap.php` (Orbit API) and portable `sitemap-module.php` are separate.

## URLs

| URL | Output | File |
|-----|--------|------|
| `/sitemap` | HTML page | `sitemap-page.php` + `inc/sitemap/` |
| `/sitemap.xml` | XML (Google) | `sitemap.php` (original Orbit code) |

Optional portable XML (multi-brand `.env`):

| URL | File |
|-----|------|
| `/sitemap.xml` | `sitemap-module.php` — change `.htaccess` rewrite target |

## Module files

```
inc/sitemap/
├── sitemap-api.php           Brand CMS API (services + blogs)
├── sitemap-url.php           Absolute URLs ($base_url / .env)
├── sitemap-helpers.php       Auto-discover pages + grouping
├── sitemap-brand-config.php  Defaults from .env (no configs/ folder)
├── sitemap-integration.php   Routing + SEO helpers
├── sitemap-page-shell.php    Banner + CSS
└── sitemap-html-render.php   Link grid
```

Root: `sitemap.php` (legacy XML), `sitemap-module.php` (portable XML), `sitemap-page.php` (HTML)

## .env (per brand)

```env
SITEMAP_BRAND_SLUG=orbitbookpublishers
ORBIT_BRAND_SLUG=orbitbookpublishers
SITEMAP_PUBLIC_FOLDER=orbit-new
```

Local (optional explicit override):

```env
SITEMAP_API_BASE=http://127.0.0.1:8000/api/v1
```

Live:

```env
SITEMAP_API_BASE=https://brand.checkyourproject.co/api/v1
SITEMAP_PUBLIC_FOLDER=
```

Optional:

```env
SITEMAP_AUTO_DISCOVER=1
SITEMAP_SECTION_COLOR=rgb(81 223 207)
SITEMAP_PUBLIC_BASE=https://example.com/orbit-new
BRIEF_BRAND_WEBSITE=https://example.com/orbit-new
```

## How pages are discovered

1. **Company paths** — home, blogs, location, privacy, terms, sitemap
2. **Auto-discover** — scans project root `*.php` for book services only (`book-*`, `audio-book-services`, `author-website-services`)
3. **API locations** — CMS services tree
4. **API blogs** — published blog posts

New root `book-my-page.php` → automatically appears in sitemap after refresh. Other root PHP files (briefs, backups, `_index`, etc.) are ignored.

## New brand deploy

1. Copy `inc/sitemap/` + `sitemap-module.php` + `sitemap-page.php`
2. Set `.env` (`SITEMAP_BRAND_SLUG`, `SITEMAP_PUBLIC_FOLDER`, API URL)
3. Add hooks in `index.php`, `.htaccess`, `footer.php`, `head.php` (see below)

### index.php

```php
require_once __DIR__ . '/inc/sitemap/sitemap-integration.php';
$page = sitemap_resolve_page($page);
```

### .htaccess

```apache
RewriteRule ^sitemap\.xml$ sitemap.php [L,QSA]
RewriteRule ^sitemap/?$ index.php/sitemap-page [L,QSA]
```

### head.php

```php
require_once __DIR__ . '/sitemap/sitemap-integration.php';
// ...
} elseif (sitemap_is_html_page($pageSlug)) {
    $sitemapMeta = sitemap_seo_meta();
    // assign $class, $title, $discription, $robots, $script
```

### footer.php

```html
<a href="sitemap">Sitemap</a>
```
