# Penalis Theme

A lightweight, self-contained Classic/Hybrid WordPress editorial theme built specifically for the [Penalis](https://penalis.com) literary community.

Penalis Theme replaces Atlas, Atlas Child, and Atlas Core with a clean, zero-jQuery, zero-AdSense PHP theme featuring 100% **Plus Jakarta Sans** typography, native **Dual Light/Dark Mode**, deep live integrations with `penalis-platform` and `penalis-event`, and seamless Elementor Pro coexistence for a gradual off-ramp.

---

## Key Features

- **Editorial Magazine Homepage (`front-page.php`)** — Asymmetric 60/40 hero displaying the 6 newest published works (1 lead feature + 5 compact **Karya Terbaru** items with author & publish date), conditional live **#KalimatHariIni** strip (bridged from `penalis-platform`), conditional open-registration **Penalis Event** announcement banner (bridged from `penalis-event`), 65/35 split feed (**Jelajahi Karya** with category quick-filter bar and pagination + sticky right sidebar with `01`–`05` **Paling Banyak Dibaca**, YouTube Lite **Penalis Podcast** facade, and writer CTA), and a ranked **Penulis Aktif Teratas** (`#1`–`#6`) showcase.
  - The **#KalimatHariIni** preview shows up to three newest active entries, with the author's avatar, linked name, and relative publish time above the full text. The **Lihat semua →** link opens the full directory, where sharing is available.
- **Floating Panel Header & Accessible Navigation** — Boxed floating panel header aligned with the main content container, multi-level desktop dropdowns, WAI-ARIA compliant off-canvas mobile drawer and search modal (with `inert` & focus restoration), Indonesian date display, and a persistent Light/Dark toggle.
- **Native Dual Light/Dark Mode (Cache-Safe)** — All theme colors are centralized in CSS custom properties (`assets/css/tokens.css`) under `:root` and `html[data-theme="dark"]`. A tiny inline `<head>` bootstrapper (`inc/dark-mode.php`) resolves `localStorage` (`penalis_theme`) and `prefers-color-scheme` before first paint to prevent FOUC while keeping HTML 100% compatible with WP Super Cache and Redis.
- **Zero Frontend jQuery & Zero AdSense** — All interactive behaviors (`assets/js/theme.js` and `assets/js/contact.js`) are written in deferred vanilla JavaScript. No ad slots, no `user-select: none` prose restrictions, and no legacy HTML minifier hacks.
- **Single Article Experience & Indonesian Comments** — Clean reading layout with Rank Math primary category pills, `penalis_after_article_content` hook for `Penalis_Article_Share` & reactions, Atlas-inspired **Ditulis oleh** author box with live Verified & Senator badges from `Penalis_Authors`, and a localized Indonesian comment form without the Website/URL field.
- **Native Page Templates (Elementor Off-Ramp)**:
  - **`Tentang Penalis` (`template-about.php`)** — Gutenberg editorial narrative paired with a unified single-card **Tim Penalis** showcase (2 featured founders on top + 3-column senator grid below) hydrated live from WordPress user profiles and configured via Customizer (`username | Peran | Divisi`).
  - **`Kontak Kami` (`template-contact.php`)** — Two-column desktop layout (Gutenberg intro + WhatsApp/Instagram/Email channel cards on the left; AJAX email form on the right) sending via `wp_mail()` (FluentSMTP / Zoho Mail compatible) with `DONOTCACHEPAGE` + `Cache-Control: no-store, private`, WP nonce, honeypot, HMAC minimum-time trap, transient IP rate limiting (5 sends / 15 min), strict MIME/extension validation (max 3 files, 5 MB/file, 10 MB total), and immediate temp-file cleanup. The form also uses Simple Cloudflare Turnstile when active and configured, including its whitelist and outage settings.
- **Native Customizer (`Pengaturan Penalis Theme`)** — Lightweight `theme_mod` settings replacing Redux Framework: **Beranda: Penalis Podcast**, **Footer & Kontak** (about text, WhatsApp, Instagram, email, copyright, footer badges), **Analitik (GA4)**, and **Halaman Tentang: Tim Penalis**.
- **Elementor & Elementor Pro Coexistence** — Registers core Elementor Pro Theme Builder locations (`inc/elementor-compat.php`) and applies dark-mode compatibility styles (`assets/css/elementor-compat.css`) to remaining Elementor pages while dequeuing all Elementor frontend assets on native theme templates (`front-page.php`, `template-about.php`, `template-contact.php`).

---

## Requirements

| Component | Version | Notes |
| --- | --- | --- |
| WordPress | 6.4+ | Requires pretty permalinks enabled |
| PHP | 8.2+ | Production runtime |
| Node.js | 22+ (optional) | Used only for `node --check` JS syntax verification in CI/local dev; no build step required |

---

## Quick Start

### Option A: Install from a Release ZIP

1. Download `penalis-theme-<version>.zip` from
   [GitHub Releases](https://github.com/erlandv/penalis-theme/releases).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**,
   upload the ZIP, and activate **Penalis Theme**.
3. Assign your menus under **Appearance → Menus** (`main_menu`, `mobile_menu`,
   and `footer_menu`).
4. Review theme settings under **Appearance → Customize → Pengaturan Penalis Theme**.

### Option B: Install from Source

```bash
git clone https://github.com/erlandv/penalis-theme.git
```

Copy or symlink the theme directory into `wp-content/themes/penalis-theme/` and
activate **Penalis Theme** in **Appearance → Themes**. No build step is required.

---

## Production Migration Notes (Off-Ramping Atlas & Elementor)

When rolling out Penalis Theme on `penalis.com`:

1. **Homepage:** Set the static Front Page template to `Default` so `front-page.php` renders natively without Elementor overhead.
2. **About Page (`/tentang/`):** Switch back to the WordPress Block Editor, set the title to **Tentang Penalis**, keep only the narrative paragraphs, and assign the **Tentang Penalis** page template.
3. **Contact Page (`/kontak/`):** Switch back to the WordPress Block Editor, keep only the short intro paragraph, and assign the **Kontak Kami** page template.
4. **Legacy Cleanup:** Deactivate `atlas-core`, disable any legacy AdSense snippets, verify **Settings → Permalinks**, and purge **WP Super Cache** + Redis object cache.

---

## Development & Quality Checks

```bash
# PHP syntax lint across all theme templates and modules
find . -name '*.php' -not -path './.git/*' -exec php -l {} +

# Plain JavaScript syntax check
node --check assets/js/theme.js
node --check assets/js/contact.js
```

---

## Documentation

- [**WordPress Readme & Changelog (`readme.txt`)**](readme.txt) — Installation
  guide, FAQ, and release changelog.
- [**AI Agent Orientation (`AGENTS.md`)**](AGENTS.md) — Architecture, design
  tokens, plugin bridges, cache invariants, and working conventions.

---

## License

Licensed under the [GNU General Public License v2.0 or later](license.txt).
