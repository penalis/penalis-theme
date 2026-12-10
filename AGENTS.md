# AGENTS.md — Penalis Theme

Repository-specific guide for AI agents working in `/home/erland/penalis/penalis-theme/`.

---

## 1. Overview

- **Purpose:** Lightweight Classic/Hybrid WordPress editorial theme for `penalis.com`, replacing Atlas + Atlas Child + Atlas Core with zero frontend jQuery, zero AdSense, 100% **Plus Jakarta Sans** typography, native dual Light/Dark mode, and seamless Elementor / Elementor Pro coexistence for a gradual off-ramp.
- **GitHub Remote:** `git@github.com:erlandv/penalis-theme.git`
- **Local Symlink:** `/home/erland/penalis/wp-penalis/wp-content/themes/penalis-theme` -> `/home/erland/penalis/penalis-theme`.
- **Language rules:** Code, comments, docs, and Git commits in **English**; user-facing UI strings, Customizer labels, and validation messages in **Indonesian**.

---

## 2. Architecture & File Map

```text
penalis-theme/
├── style.css                      # Theme header & version metadata
├── functions.php                  # Theme constants & inc/ loader
├── theme.json                     # Block editor typography & palette alignment
├── front-page.php                 # Editorial Magazine Modern homepage
├── header.php / footer.php        # Floating panel header & editorial footer shell
├── single.php / page.php          # Single post & standard page templates
├── archive.php / search.php       # Taxonomy/date/author fallback & search results
├── 404.php / index.php            # Fallback templates
├── comments.php / searchform.php  # Indonesian comments (no URL field) & search form
├── template-about.php             # Native "Tentang Penalis" page template
├── template-contact.php           # Native "Kontak Kami" 2-col page template
├── inc/
│   ├── setup.php                  # Theme supports, image sizes, nav menus
│   ├── assets.php                 # Conditional CSS/JS enqueue + cache-busting filemtime
│   ├── dark-mode.php              # FOUC-free inline <head> theme bootstrapper
│   ├── customizer.php             # Pengaturan Penalis Theme (Podcast, Footer/Kontak, GA4, Tim)
│   ├── queries.php                # Reusable WP_Query builders & plugin/team data bridges
│   ├── template-tags.php          # SVG wordmark, UI icons, Indonesian dates, post meta, pagination
│   ├── comments-helper.php        # Strips URL field, localizes cookies opt-in, comment callback
│   ├── contact-form.php           # Secure AJAX wp_mail() handler, anti-spam, attachment cleanup
│   ├── elementor-compat.php       # Theme Builder locations & native-template asset bypass
│   └── site-utilities.php         # GA4 head snippet & lightweight utilities
├── template-parts/
│   ├── header/                    # site-header.php, mobile-drawer.php, search-modal.php
│   ├── home/                      # hero-editorial, daily-quotes-strip, open-event-banner,
│   │                              # latest-feed, popular-ranked, podcast-embed, writer-cta,
│   │                              # contributors-strip
│   ├── single/                    # article-header.php, article-body.php, author-box.php
│   ├── about/                     # member-card.php (minimalist portrait item)
│   ├── cards/                     # card-list.php, card-sidebar.php
│   └── content-none.php           # Empty state
└── assets/
    ├── css/                       # tokens.css, base.css, layout.css, components.css,
    │                              # single.css, about.css, contact.css, elementor-compat.css
    └── js/                        # theme.js (drawer/modal/dark-mode/YouTube), contact.js
```

---

## 3. Core Invariants & Conventions

- **Design Tokens:** All colors live in `assets/css/tokens.css` under `--pn-*` custom properties (`:root` light and `html[data-theme="dark"]` dark). Avoid hardcoded colors in component stylesheets unless explicitly paired with a dark-mode rule.
- **Typography:** 100% **Plus Jakarta Sans** across headings, prose, and UI controls.
- **Cache Safety (WP Super Cache + Redis):**
  - Dark mode resolves purely client-side via `inc/dark-mode.php` (`localStorage` key `penalis_theme` + `prefers-color-scheme`), keeping public HTML cacheable.
  - `template-contact.php` emits `DONOTCACHEPAGE` and `Cache-Control: no-store, private` via `inc/contact-form.php` so nonces and HMAC timestamp tokens are never served stale.
- **Contact Form Security (`inc/contact-form.php`):**
  - Uses `wp_mail()` without overriding `From:` so FluentSMTP / Zoho Mail authenticated sender headers remain intact; visitor address goes in `Reply-To:`.
  - Enforces WP nonce, honeypot (`website_url`), signed minimum-time token (2s–12h), transient IP rate limit (5 requests / 15 min), and strict attachment limits (max 3 files, 5 MB/file, 10 MB total, whitelisted extensions & MIME types via `wp_check_filetype_and_ext()`).
  - Uses Simple Cloudflare Turnstile's widget and server-side verification when configured. The contact endpoint follows the plugin's whitelist and failover policies, verifies before staging attachments, and works with its built-in checks when the plugin is inactive.
  - Temporary uploaded attachments are always deleted inside a `finally` block right after `wp_mail()`.
- **Plugin Integrations (all guarded with `class_exists()` / `method_exists()`):**
  - `Penalis_Views`: post view counts and `orderby => 'post_views'` on `popular-ranked.php`.
  - `Penalis_Authors`: Verified & Senator inline SVG badges (`author-box.php`, `contributors-strip.php`) and top-writers directory query.
  - `Penalis_Daily_Quotes`: conditional `#KalimatHariIni` homepage preview of up to three newest active entries. The full directory provides sharing.
  - `Penalis_Dashboard::open_event_announcement()`: conditional open event banner on homepage.
  - `Penalis_Article_Share`: single post exposes `penalis_after_article_content` hook.
- **Elementor Coexistence:** `inc/elementor-compat.php` registers Theme Builder locations (`single`, `archive`) while `header.php`, `footer.php`, `front-page.php`, `template-about.php`, and `template-contact.php` render natively and dequeue unused Elementor frontend assets.
- **Accessibility:** Modals and drawers (`assets/js/theme.js`) must move focus out *before* setting `aria-hidden="true"` and toggle `inert` cleanly.

---

## 4. Release & Verification Checklist

- Keep version numbers strictly synchronized across all 3 places before tagging `vX.Y.Z`:
  1. `style.css` (`Version: X.Y.Z`)
  2. `functions.php` (`PENALIS_THEME_VERSION`)
  3. `readme.txt` (`Stable tag: X.Y.Z` + changelog entry `= X.Y.Z =`)
- Local verification before committing or tagging:
  ```bash
  find . -name '*.php' -not -path './.git/*' -exec php -l {} +
  node --check assets/js/theme.js
  node --check assets/js/contact.js
  ```
- Pushing a `v*` tag triggers `.github/workflows/release.yml`, which verifies version alignment, lints PHP & JS, builds a clean `penalis-theme-<version>.zip` (excluding dev files), creates a GitHub Release, and atomically deploys to the production VPS (`/var/www/penalis/releases/penalis-theme/current`) with `penalis-post-deploy`, live HTTP smoke checks (`/`, `/tentang/`, `/kontak/`), and automatic rollback on failure.
