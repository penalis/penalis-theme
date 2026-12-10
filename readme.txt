=== Penalis Theme ===
Contributors: penalis
Tags: blog, news, editorial, two-columns, right-sidebar, custom-menu, featured-images, threaded-comments, dark-mode
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.2
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight Classic/Hybrid editorial WordPress theme for Penalis with dual Light/Dark mode, zero frontend jQuery, native About & Contact templates, and Elementor Pro coexistence.

== Description ==

Penalis Theme is a custom-built, lightweight Classic/Hybrid editorial WordPress theme created specifically for the Penalis literary community (penalis.com). It replaces Atlas, Atlas Child, and Atlas Core with a clean modular PHP architecture, zero frontend jQuery, zero AdSense code, and 100% Plus Jakarta Sans typography.

Key features:

* **Editorial Magazine Modern Homepage (`front-page.php`).** Features an asymmetric 60/40 hero displaying the 6 latest published works (1 lead article + 5 **Karya Terbaru** items), conditional live **#KalimatHariIni** strip from `penalis-platform`, conditional open **Penalis Event** announcement banner from `penalis-event`, 65/35 split main feed (**Jelajahi Karya** with category quick-filter bar and pagination + sticky right sidebar with `01`–`05` **Paling Banyak Dibaca**, YouTube Lite **Penalis Podcast** facade, and writer CTA), and a ranked **Penulis Aktif Teratas** (`#1`–`#6`) strip.
* **Floating Panel Header & Accessible Mobile Drawer.** Boxed floating panel header aligned with the page container, multi-level desktop dropdowns, WAI-ARIA compliant off-canvas mobile navigation drawer and search modal (with `inert` and focus restoration), Indonesian date indicator, and a Light/Dark toggle.
* **Cache-Safe Dual Light/Dark Mode.** Powered by CSS custom properties (`assets/css/tokens.css`) and a tiny inline `<head>` bootstrapper (`inc/dark-mode.php`) reading `localStorage` and `prefers-color-scheme` before first paint. HTML stays 100% cacheable under WP Super Cache + Redis without flash of wrong theme.
* **Deep `penalis-platform` & `penalis-event` Integration.** Reads lifetime views from `Penalis_Views`, exposes the `penalis_after_article_content` hook for `Penalis_Article_Share` & reactions, renders live Verified & Senator badges from `Penalis_Authors` on single-post author boxes and homepage modules, and wraps plugin frontend pages seamlessly via `get_header()` / `get_footer()`.
* **Native `Tentang Penalis` Page Template (`template-about.php`).** Combines Gutenberg narrative copy with a unified single-card **Tim Penalis** showcase (2 featured founders on top + 3-column senator grid below) hydrated live from WordPress user profiles and configured in Customizer (`username | Peran | Divisi`).
* **Native `Kontak Kami` Page Template (`template-contact.php`).** Two-column layout pairing Gutenberg intro copy and WhatsApp/Instagram/Email cards with a secure vanilla-JS AJAX email form (`wp_mail()`, compatible with FluentSMTP and Zoho Mail) featuring `DONOTCACHEPAGE` + `Cache-Control: no-store, private`, WP nonce, honeypot, HMAC minimum-time trap, transient IP rate limiting (5 sends / 15 min), strict MIME/extension attachment validation (max 3 files, 5 MB/file, 10 MB total), and immediate temp-file deletion.
* **Optional contact CAPTCHA.** Simple Cloudflare Turnstile renders and verifies the contact CAPTCHA when active and configured. The email form continues to use its built-in spam checks when the plugin is inactive.
* **Elementor & Elementor Pro Coexistence.** Supports remaining Elementor pages (including Dark Mode overrides in `assets/css/elementor-compat.css`) while dequeuing all Elementor frontend CSS/JS on native templates (`front-page.php`, `template-about.php`, `template-contact.php`).

== Installation ==

1. Upload `penalis-theme-<version>.zip` via **Appearance → Themes → Add New → Upload Theme**, or place the `penalis-theme` folder inside `wp-content/themes/penalis-theme/`.
2. Activate **Penalis Theme** under **Appearance → Themes**.
3. Assign your navigation menus under **Appearance → Menus** (`main_menu`, `mobile_menu`, `footer_menu`).
4. Configure Podcast, Footer/Contact info, GA4 Measurement ID, and About Team entries under **Appearance → Customize → Pengaturan Penalis Theme**.
5. For the **Tentang Penalis** and **Kontak Kami** pages, switch to the WordPress Block Editor, write the narrative/intro paragraphs, and select the matching Page Template.

== Frequently Asked Questions ==

= Does Penalis Theme require jQuery or a Node build step? =

No. All frontend JavaScript (`assets/js/theme.js` and `assets/js/contact.js`) is plain deferred vanilla JS with zero dependencies, and CSS is authored directly as clean modular stylesheets.

= Does Dark Mode work with WP Super Cache and Redis? =

Yes. Theme preference is resolved on the client via an inline `<head>` script before first paint (`html[data-theme="dark"]`) rather than PHP cookies or server-side HTML variants, so cached pages serve safely to both light-mode and dark-mode visitors.

= Does the Contact Form store uploaded attachments on the server? =

No. Uploaded attachments are validated against a strict extension and MIME whitelist, staged into an isolated temporary directory strictly for `wp_mail()`, and immediately deleted inside a `finally` block once `wp_mail()` returns.

= Can Penalis Theme run without `penalis-platform` or `penalis-event`? =

Yes. Every plugin integration is guarded with `class_exists()` and `method_exists()` checks and degrades gracefully to standard WordPress queries and fallbacks.

== Changelog ==

= 1.2.0 =
* Feature: Add a monthly **Anambul (Instagram)** embed widget (`template-parts/home/instagram-embed.php`) to the homepage right sidebar above Penalis Podcast, configurable via **Customizer → Pengaturan Penalis Theme → Beranda: Anambul (Instagram)** with automatic URL/shortcode parsing, responsive `4:5` container-query sizing (`125cqw + 225px`), and clean hide-when-empty behavior.
* Feature: Add dedicated **Email Redaksi** (`redaktur@penalis.com`) and **Email Admin** (`admin@penalis.com`) Customizer settings and display both email channels on the Contact page (`template-contact.php`), while keeping the single Admin email in the footer.
* Improvement: Add the official Instagram link (`@penaliscom`) to the footer contact list (`footer.php`), link the footer phone number directly to WhatsApp (`wa.me`), and upgrade the WhatsApp icon (`inc/template-tags.php`) to a crisp filled WhatsApp mark across both the footer and Contact page.

= 1.1.0 =
* Feature: Synchronize homepage feed pagination (`inc/queries.php`, `latest-feed.php`) with WordPress `Settings → Reading → posts_per_page` via `pre_get_posts` and `found_posts` offset adjustment so Rank Math titles, pagination counts, and final page boundaries stay 100% aligned with zero duplicate posts.
* Feature: Add automated production VPS deployment job (`deploy`) to `.github/workflows/release.yml` using atomic symlink swap, `penalis-post-deploy`, live HTTP smoke checks (`/`, `/tentang/`, `/kontak/`), automatic rollback on failure, and 5-release retention.
* Improvement: Replace text pagination labels (`Sebelumnya` / `Berikutnya`) with square SVG chevron buttons (`chevron-left` / `chevron-right` + accessible `screen-reader-text`), and use WordPress's native `paginate_links()` base/format so page 1 links directly to `/` (or the clean archive root) instead of `/page/1/`.
* Polish: Streamline **Penulis Aktif Teratas** (`contributors-strip.php`) by removing `@username` and right-side pills in favor of showing published work counts directly below each writer's name, remove verified icons from homepage `#KalimatHariIni` cards (`daily-quotes-strip.php`), and refresh the sidebar writer CTA copy (`writer-cta.php`) to **Bergabung dengan Penalis**.

= 1.0.0 =
* Initial production release of **Penalis Theme**.
* Feature: Editorial Magazine Modern `front-page.php` with 6-post asymmetric hero, live `#KalimatHariIni` strip, open Penalis Event banner, `Jelajahi Karya` feed with category quick-filter bar, sticky sidebar (`01`–`05` popular ranked, YouTube Lite podcast embed, writer CTA), and ranked `#1`–`#6` **Penulis Aktif Teratas**.
* Feature: Floating panel header, multi-level desktop dropdowns, and WAI-ARIA accessible mobile drawer & search modal (`inert` + focus restoration).
* Feature: Cache-safe native Dual Light/Dark Mode with FOUC-free `<head>` bootstrapper and Elementor dark-mode coexistence stylesheet.
* Feature: Single article template with `penalis_after_article_content` hook, Atlas-inspired **Ditulis oleh** author box with live Verified & Senator badges, and localized Indonesian comments form without URL field.
* Feature: Native **Tentang Penalis** (`template-about.php`) page template with unified single-card **Tim Penalis** showcase hydrated from WordPress profiles and configured in Customizer.
* Feature: Native **Kontak Kami** (`template-contact.php`) two-column page template with secure vanilla-JS AJAX email form (`wp_mail()`, FluentSMTP/Zoho compatible, honeypot, HMAC time trap, transient IP rate limit, strict attachment validation, and immediate temp-file cleanup).
* Feature: Lightweight WordPress Customizer panel (`Pengaturan Penalis Theme`) replacing Redux Framework.
