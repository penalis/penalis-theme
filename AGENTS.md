# AGENTS.md — Penalis Theme

Penalis Theme is an editorial WordPress theme built with PHP, CSS, and vanilla
JavaScript. Keep it build-free. Use English for code, comments, documentation,
and commit messages. Use Indonesian for public UI, Customizer labels, and
validation messages.

## Architecture

| Area | Start here |
| --- | --- |
| Editorial homepage & archive | `front-page.php`, `template-parts/home/`, `template-editorial.php`, `inc/class-editorial-authors-control.php` |
| Article, About, and Contact templates | `single.php`, `template-parts/single/`, `template-about.php`, `template-contact.php` |
| Theme setup, asset loading, and site settings | `functions.php`, `inc/setup.php`, `inc/assets.php`, `inc/customizer.php` |
| Queries and plugin integrations | `inc/queries.php` |
| Design tokens and Block Editor styling | `assets/css/tokens.css`, `theme.json` |
| Browser interactions | `assets/js/theme.js`, `assets/js/contact.js` |

## Implementation Rules

- Define shared colors as `--pn-*` tokens in `assets/css/tokens.css`, with light
  values in `:root` and dark values in `html[data-theme="dark"]`. Use Plus
  Jakarta Sans across theme UI and prose.
- Keep theme preference client-side so cached public HTML works in both modes.
  Preserve the early `inc/dark-mode.php` bootstrap, the `penalis_theme` storage
  key, and the `prefers-color-scheme` fallback.
- When closing the mobile drawer or search modal, move focus out before setting
  `aria-hidden="true"`. Keep `inert` in sync with the open state.
- Preserve `DONOTCACHEPAGE` on the Contact page and `Cache-Control: no-store, private`
  on the Contact page and form responses. In `inc/contact-form.php`, preserve
  nonce, honeypot, signed timing, rate-limit, and attachment checks. Verify
  Turnstile when enabled before staging attachments and honor the plugin's
  whitelist and failover behavior. Use `wp_mail()` with the visitor address in
  `Reply-To` and the site's configured sender. Clean up staged files in `finally`.

## Plugin Integrations

- Guard calls to optional plugin APIs with `class_exists()`, `method_exists()`,
  or `function_exists()` as appropriate. Preserve the theme fallback for
  contributors and popular posts.
- Show up to three newest active `#KalimatHariIni` entries on the homepage.
  Hide the section when the integration is unavailable or returns no entries.
  Keep sharing in the full directory.
- Show the event announcement only when the integration returns an event open
  for registration. Preserve the `penalis_after_article_content` hook for
  article sharing and reactions.

## Compatibility

`inc/elementor-compat.php` handles Elementor Pro Theme Builder locations when
available. Keep the homepage and the built-in About and Contact templates
rendering natively. Preserve the dequeue of unused Elementor assets on those
templates and the exception for editor previews.

## Verification and Releases

Run the coding standards, tests, and syntax checks from the theme directory before committing or tagging.

```bash
composer check
find . -name '*.php' -not -path './.git/*' -not -path './vendor/*' -exec php -l {} +
node --check assets/js/theme.js
node --check assets/js/contact.js
node --check assets/js/editorial-authors-control.js
```

Before tagging a release, synchronize `Version` in `style.css`,
`PENALIS_THEME_VERSION` in `functions.php`, and `Stable tag` in `readme.txt`.
Add the corresponding changelog entry in `readme.txt`.

See the [release workflow](.github/workflows/release.yml) for automated checks
and packaging. Follow the workspace guide for local setup and release
authorization.
