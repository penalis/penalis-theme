# AGENTS.md — Penalis Theme

Repository-specific guide for AI agents working in `/home/erland/penalis/penalis-theme/`.

## Overview

- **Purpose:** Lightweight Classic/Hybrid WordPress editorial theme for `penalis.com`, replacing Atlas + Atlas Child + Atlas Core with zero frontend jQuery, zero AdSense, native dual Light/Dark mode, and full coexistence with Elementor / Elementor Pro.
- **Symlink:** `/home/erland/penalis/wp-penalis/wp-content/themes/penalis-theme` -> `/home/erland/penalis/penalis-theme`.
- **Language rules:** Code, comments, docs, and Git commits in **English**; user-facing UI strings in **Indonesian**.

## Key Conventions

- **Design tokens:** All colors live in `assets/css/tokens.css` under `--pn-*` custom properties (`:root` light and `html[data-theme="dark"]` dark). Avoid hardcoded colors in component stylesheets.
- **Cache safety:** Dark mode uses a tiny inline `<head>` bootstrapper (`inc/dark-mode.php`) reading `localStorage` (`penalis_theme`) + `prefers-color-scheme`, keeping HTML 100% cacheable under WP Super Cache + Redis.
- **Plugin integration:**
  - Post views use `Penalis_Views::get_views()` and `orderby => 'post_views'` (from `penalis-platform`), with graceful fallback.
  - Single post exposes `penalis_after_article_content` hook and stays compatible with `Penalis_Article_Share`.
  - `penalis-platform` (`/dashboard/`, `/author/`, `/kalimat-hari-ini/`, `/panduan/`) and `penalis-event` (`/event/*`) wrap themselves in `get_header()` / `get_footer()`.
- **Elementor Pro coexistence:** `inc/elementor-compat.php` registers core Theme Builder locations (`single`, `archive`) while `header.php`, `footer.php`, and `front-page.php` remain native.
- **Verification:** Always run PHP syntax lint (`find . -name '*.php' -exec php -l {} +`) and verify rendered routes on `http://localhost:2121`.
