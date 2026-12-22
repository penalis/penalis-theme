=== Penalis Theme ===
Contributors: penalis
Tags: blog, news, editorial, two-columns, right-sidebar, custom-menu, featured-images, threaded-comments, dark-mode
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.7.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight WordPress theme for literary magazines and editorial publications.

== Description ==

Penalis Theme includes a magazine-style homepage, light and dark modes, and
built-in About and Contact templates. It was originally built for Penalis, an
Indonesian literary community.

= Features =

* Editorial homepage with a lead story, recent posts, category links, and a sidebar.
* The active writers section ranks up to six community writers by published works in the last 30 days, excluding editorial accounts and suspended accounts.
* Article layouts with featured images, author profiles, and comments.
* On single posts, **Tulisan Lainnya** shows up to eight articles from the current post's primary category. The sidebar hides the core WordPress Search widget.
* Responsive navigation with desktop dropdowns, a mobile drawer, and site search.
* Light and dark modes with support for system preferences and a theme toggle.
* Penalis Podcast sidebar playlist supporting up to four YouTube episodes (full URLs or video IDs) with zero-iframe click-to-play loading and an optional channel link.
* About and Contact templates with a team directory and an email form.

The theme uses Plus Jakarta Sans and includes Indonesian interface copy.

= Optional Integrations =

* `penalis-platform` adds a homepage preview of up to three newest active #KalimatHariIni entries. The preview links to the full directory, where readers can share entries. The plugin also supplies author badges and view counts elsewhere in the theme.
* `penalis-platform` and `penalis-event` together add a homepage announcement while event registration is open.
* Simple Cloudflare Turnstile adds CAPTCHA verification to the contact form when active and configured.

== Installation ==

1. Download the theme ZIP from [GitHub Releases](https://github.com/penalis/penalis-theme/releases).
2. In WordPress admin, go to **Appearance → Themes → Add New → Upload Theme**, upload the ZIP, and activate **Penalis Theme**.
3. If you use a static homepage, select it under **Settings → Reading** and leave its page template set to **Default**.
4. Under **Appearance → Menus**, assign menus to the header, mobile drawer, and footer.
5. Open **Appearance → Customize → Pengaturan Penalis Theme** to configure the footer, contact links, team members, and podcast embed.
6. Under **Beranda: Artikel Redaksi → Akun Redaksi**, check the Author accounts whose posts should appear in the editorial sidebar and be excluded from the homepage hero and **Jelajahi Karya**. Use **Judul** to set the sidebar and archive heading.
7. To enable **Lihat semua artikel**, publish a public page with the slug `artikel` and the **Artikel Redaksi** template. It lists all selected accounts' published articles with pagination.

Use pretty permalinks. To set up an About or Contact page, create a page in the
WordPress block editor and select the **Tentang Penalis** or **Kontak Kami**
template. The contact form sends submissions to the site's administration email
address through WordPress mail.

== Frequently Asked Questions ==

= Can I use the theme on a standard WordPress installation? =

Yes. The theme's core layouts and page templates work with WordPress alone.
The theme uses PHP, CSS, and vanilla JavaScript with no build step.

= How does dark mode work with page caching? =

The browser resolves the saved theme preference or system setting before
rendering. The same cached HTML serves visitors in light and dark mode.

= How does the contact form handle attachments? =

The theme validates attachments, stages them temporarily for delivery, and
cleans up the staged files after WordPress mail completes.

== Changelog ==

= 1.7.0 =

* Feature: Display cache-safe interactive `#KalimatHariIni` reactions inside the homepage live strip (`template-parts/home/daily-quotes-strip.php`) when `penalis-platform` `v2.20.0+` (`Penalis_Daily_Quote_Reactions::render_controls()`) is active, with aligned flex-column card layouts across the 3-column grid.

= 1.6.1 =

* Replace the default logged-in comment notice with a concise `Berkomentar sebagai <Nama> · Logout` bar without the `/wp-admin/profile.php` link, and route `must_log_in` prompts to the Penalis dashboard when active.
* Simplify the guest comment notice to `Alamat email tidak akan dipublikasikan.` and remove redundant `*` asterisks from required field placeholders.

= 1.6.0 =

* Register a dedicated `footer_legal_menu` (`Menu Legal (Footer Bawah)`) navigation menu location for bottom-right legal links.
* Redesign the bottom footer bar with a two-line left-aligned copyright block and top-aligned horizontal legal links on desktop, stacking centered on mobile.
* Permanently remove the DMCA and Seedbacklink footer badges, styles, and Customizer toggle.

= 1.5.0 =

* Upgrade the homepage Penalis Podcast widget to a unified vertical playlist card supporting up to four YouTube episodes (accepting full URLs or video IDs), an optional YouTube channel link, and zero-iframe click-to-play switching.
* Make Contact form IP rate limiting atomic and proxy-aware using persistent object cache counters with a MySQL `GET_LOCK` fixed-window fallback.
* Decouple optional `penalis-platform` and `penalis-event` integrations behind explicit filters and helper guards.
* Standardize PHP code to WordPress Coding Standards (`composer check`), add plain-PHP unit tests, update WordPress compatibility headers to 7.2, and migrate release deployment to `scripts/deploy-release.sh`.

= 1.4.0 =

* Add a configurable editorial feed for selected Author accounts and a paginated `/artikel/` archive template. Separate editorial posts from the homepage community feed and show categories and views in the editorial sidebar.
* Rank active community writers by published works in the last 30 days and place the directory link below the ranking on mobile.
* Limit related posts to the current post's primary category and show them only on single posts. Hide the duplicate Search widget in the public sidebar.
* Update GitHub links to the Penalis organization.

= 1.3.0 =
* Add optional Simple Cloudflare Turnstile verification to the contact form.
* Refresh the homepage #KalimatHariIni cards with the author and publish time above the full text. Keep sharing in the quote directory.
* Update WordPress admin bar branding and the admin footer text.
* Reorganize the project documentation and installation guide.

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
