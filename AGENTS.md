# AGENTS.md — Penalis Theme

Orientation for AI agents working on **Penalis Theme**. Keep the theme build-free (pure PHP, CSS, and vanilla JavaScript). Follow Profile A WordPress coding standards (`phpcs.xml.dist`) and follow the workspace `AGENTS.md` for environment and release rules.

---

## 1. Overview & Language Convention

- **Role:** Custom editorial WordPress theme for Penalis (*Penalis Komunitas Seni*): magazine homepage, Light/Dark mode, Editorial Articles feed, About page, and Contact page with email attachment form.
- **Language convention:**
  - **Code, comments, docs, and commit messages:** **English**.
  - **Public UI, Customizer labels, and validation messages:** **Indonesian**.
- **Code style:** Profile A WordPress coding standards (`phpcs.xml.dist`), tab indentation, `array()` syntax, `penalis_theme_` / `Penalis_Theme_` prefixing, zero CSS/JS build steps.

---

## 2. Architecture & File Map

```text
penalis-theme/
├── style.css                      # Theme header & metadata (PENALIS_THEME_VERSION source)
├── functions.php                  # Constant (PENALIS_THEME_VERSION) & module loader
├── theme.json                     # Block Editor styling & layout config
├── front-page.php, single.php, archive.php, page.php, search.php, 404.php
├── template-about.php, template-contact.php, template-editorial.php
├── inc/
│   ├── setup.php                  # Theme supports, menus, localization
│   ├── assets.php                 # Style & script enqueueing
│   ├── customizer.php             # Customizer panels & settings
│   ├── dark-mode.php              # Pre-paint Light/Dark theme bootstrap
│   ├── queries.php                # Homepage, editorial feed, and plugin integration queries
│   ├── contact-form.php           # Native Contact form handler, Turnstile, hybrid rate limiter
│   ├── comments-helper.php, site-utilities.php, template-tags.php
│   ├── elementor-compat.php       # Conditional Elementor Pro Theme Builder fallback
│   └── class-editorial-authors-control.php
├── template-parts/                # Reusable header, home, single, about, card partials
├── assets/
│   ├── css/tokens.css             # Shared --pn-* design tokens (light + html[data-theme="dark"])
│   └── js/theme.js, contact.js, editorial-authors-control.js
├── tests/run-tests.php            # Plain-PHP unit tests
└── scripts/deploy-release.sh      # Atomic VPS release deployment script
```

---

## 3. Implementation Rules & Plugin Integrations

- Define shared colors as `--pn-*` tokens in `assets/css/tokens.css`, with light values in `:root` and dark values in `html[data-theme="dark"]`. Use Plus Jakarta Sans across theme UI and prose.
- Keep theme preference client-side so cached public HTML works in both modes. Preserve the early `inc/dark-mode.php` bootstrap, the `penalis_theme` storage key, and the `prefers-color-scheme` fallback.
- When closing the mobile drawer or search modal, move focus out before setting `aria-hidden="true"`. Keep `inert` in sync with the open state.
- **Optional sibling plugin integrations (`inc/queries.php` & templates):**
  - Guard every optional plugin API call with `class_exists()`, `method_exists()`, or `function_exists()`. Preserve the theme fallback for contributors and popular posts.
  - Show up to three newest active `#KalimatHariIni` entries on the homepage; hide the section when unavailable or empty. Keep sharing in the full directory.
  - Show the event announcement only when `penalis-event` returns an event open for registration. Preserve the `penalis_after_article_content` hook for article sharing and reactions.
- **Compatibility (`inc/elementor-compat.php`):** Handles Elementor Pro Theme Builder locations when available. Keep the homepage and the built-in About and Contact templates rendering natively; preserve dequeue of unused Elementor assets and editor-preview exemptions.

---

## 4. Security & Runtime Invariants

- Preserve `DONOTCACHEPAGE` on the Contact page and `Cache-Control: no-store, private` on the Contact page and form responses.
- In `inc/contact-form.php`, preserve nonce verification, honeypot check, signed minimum-time token, hybrid atomic IP rate limiting (object cache `wp_cache_add()`/`wp_cache_incr()` with MySQL `GET_LOCK` fixed-window transient fallback), and attachment MIME/extension/size checks.
- Verify Cloudflare Turnstile when enabled before staging attachments and honor whitelist/failover rules.
- Send contact submissions via `wp_mail()` with the visitor address in `Reply-To` and the site's configured sender; always clean up staged temp files inside `finally`.

---

## 5. Verification Gates & Release Checklist

Run all checks from the theme root before committing or tagging a release:

```bash
composer check
find . -name '*.php' -not -path './.git/*' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
node --check assets/js/theme.js assets/js/contact.js assets/js/editorial-authors-control.js
bash -n scripts/deploy-release.sh
```

Release checklist (only when explicitly asked):
1. Keep semantic version aligned across `style.css` (`Version:`), `functions.php` (`PENALIS_THEME_VERSION`), and `readme.txt` (`Stable tag:` + `== Changelog ==`).
2. Never commit, push, or touch production unless explicitly requested.
