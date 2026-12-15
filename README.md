# Penalis Theme

Penalis Theme is a lightweight WordPress theme for literary magazines and
editorial publications. It includes a magazine-style homepage, light and dark
modes, and built-in About and Contact templates. It was originally built for
[Penalis](https://penalis.com), an Indonesian literary community.

## Getting Started

Requires WordPress 6.4 or later, PHP 8.2 or later, and pretty permalinks.

1. Download the theme ZIP from [GitHub Releases](https://github.com/penalis/penalis-theme/releases).
2. In WordPress admin, go to **Appearance → Themes → Add New → Upload Theme**,
   upload the ZIP, and activate **Penalis Theme**.
3. If you use a static homepage, select it under **Settings → Reading** and
   leave its page template set to **Default**.
4. Under **Appearance → Menus**, assign menus to the header, mobile drawer,
   and footer.
5. Open **Appearance → Customize → Pengaturan Penalis Theme** to configure the
   footer, contact links, team members, and podcast embed.
6. Under **Beranda: Artikel Redaksi → Akun Redaksi**, check the Author accounts
   that publish editorial articles. The sidebar shows their five latest published
   posts with their primary category, publication date, and view count. The
   homepage hero and **Jelajahi Karya** exclude posts from these accounts. With no
   accounts selected, the homepage shows **Paling Banyak Dibaca**.
   Use **Judul** in the same section to set the sidebar and archive heading.
7. To enable **Lihat semua artikel**, publish a public page titled **Artikel Redaksi**
   with the slug `artikel` and the **Artikel Redaksi** page template.
   The page lists published articles from the selected accounts with pagination.

To set up the About or Contact page, create a page in the WordPress block editor
and select the **Tentang Penalis** or **Kontak Kami** template. Contact form
submissions are sent to the site's administration email address through WordPress
mail.

## Features

- **Editorial homepage** with a lead story, recent posts, category links, and a
  sidebar for editorial content.
- **Active community writers** ranks up to six eligible `penalis_writer` and
  `contributor` accounts by works published in the last 30 days. The latest
  publication breaks ranking ties. Accounts with the `author` role and
  suspended accounts are excluded.
- **Article layouts** with featured images, author profiles, and comments.
  The **Tulisan Lainnya** sidebar on single posts shows up to eight articles
  from the current post's primary category. The public sidebar hides the core
  WordPress Search widget. Search remains available in the header and footer.
- **Responsive navigation** with desktop dropdowns, a mobile drawer, and site search.
- **Light and dark modes** with support for system preferences and a theme toggle.
- **Penalis Podcast playlist** in the editorial sidebar supports up to four
  YouTube episodes (accepting full URLs or video IDs) using a zero-iframe
  click-to-play vertical playlist card with an optional YouTube channel link.
- **Built-in page templates** for an About page with a team directory and a
  Contact page with an email form.

The theme uses Plus Jakarta Sans and includes Indonesian interface copy.

## Optional Integrations

- **`penalis-platform`** adds the **#KalimatHariIni** preview with up to three
  newest active entries, plus author badges and view counts elsewhere in the
  theme. The preview links to the full directory, where readers can share entries.
- **`penalis-platform` and `penalis-event`** together add a homepage announcement
  while event registration is open.

## Development & Quality Checks

Clone the repository into your WordPress installation's `wp-content/themes/` directory and activate **Penalis Theme**. The theme uses pure PHP, CSS, and vanilla JavaScript with no frontend build step.

```bash
# Install WPCS dev tooling (PHPCS)
composer install

# Run WordPress Coding Standards + unit tests
composer check

# PHP syntax lint across shipped & test PHP files
find . -name '*.php' -not -path './.git/*' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l

# Vanilla JS syntax checks & deploy script syntax
node --check assets/js/theme.js assets/js/contact.js assets/js/editorial-authors-control.js
bash -n scripts/deploy-release.sh
```

## Documentation

- [**AI Agent & Architecture Guide**](AGENTS.md) — directory layout, CSS token contract, plugin integration guards, security invariants, and verification gates.
- [**Changelog**](readme.txt) — release history in WordPress `readme.txt` format.

## License

[GNU General Public License v2.0 or later](license.txt).
