---
name: wp-org-compliance
description: WordPress.org compliance for this plugin — the 18 official directory guidelines mapped to this codebase, review-team expectations, text domain, prefix, i18n, escaping, Plugin Check annotations, version alignment, release gate, and the pre-submission verification checklist
type: prompt
whenToUse: When writing or modifying plugin PHP/JS code, preparing a release, submitting to WordPress.org, renaming anything user-facing, or when the wp.org plugin scanner/reviewer flags findings
---

# WordPress.org compliance — Make it Static Publisher

This plugin ships to the WordPress.org Plugin Directory under the slug
**`make-it-static-publisher`** (GitHub repo `driedel/make-it-static-publisher`). The
original slug/name `make-it-static` is unavailable — a third-party plugin closed since
2018 owns it. Directory slugs and display names are never reused, even for closed plugins.

Verify everything below **before any submission or release**. The GitHub Actions release
gate re-checks the version trio automatically; run the local checks yourself when changing
code.

## Hard rules

1. **Text domain = slug.** Every i18n call (`__`, `_e`, `_x`, `_n`, `esc_html__`,
   `esc_html_e`, `esc_attr__`, `esc_html_x`, …) uses `'make-it-static-publisher'` as its
   last argument, and the plugin header has `Text Domain: make-it-static-publisher`.
   Internal identifiers are NOT the text domain and must never be renamed to match it.
2. **Distinctive prefix ≥ 4 chars.** WordPress.org review rejects 3-character prefixes,
   so every PHP symbol/string uses `mispub_`/`MISPUB_`: the `mispub_settings` option,
   the `mispub_jobs` table, `mispub_*` hooks/transients/AJAX actions/WP_Error codes,
   `MISPUB_*` classes and constants, and the `mispub-jobs` admin page slug. The original
   `mis_`/`MIS_` prefix was rejected for this reason — never reintroduce it.
   Deliberate keep-list (do NOT rename these): file names `class-mis-*.php`, CSS
   classes/ids and keyframes (`mis-*`, e.g. `.mis-badge`, `#mis-republish-site`,
   `@keyframes mis-spin`), the settings page slug `make-it-static` (plus its
   `settings_page_make-it-static` hook and `options-general.php?page=make-it-static`
   URLs), the `MAKE_IT_STATIC_HMAC_SECRET` constant, Docker/service names like
   `make-it-static-api`, the `MakeItStaticBot/1.0` user agent, and the text domain
   itself.
3. **Regenerate the POT** after adding/changing strings:
   `docker run --rm -v "$PWD:/plugin" wordpress:cli wp i18n make-pot /plugin /plugin/languages/make-it-static-publisher.pot --domain=make-it-static-publisher`
   Keep translators comments on every string with placeholders.
4. **Escape on output** (`esc_html__`, `esc_attr`, `esc_url`, …). Known-accepted patterns
   that carry justified `phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped`
   annotations (do NOT remove them): `echo` of `render_detail_section()` (HTML assembled
   from escaped parts) and `printf` of integers via `%d` (`$attempts`, `$remaining`).
5. **Custom-table queries** (`includes/class-mis-job-store.php`) carry justified ignores:
   `WordPress.DB.DirectDatabaseQuery.DirectQuery`/`NoCaching` (no higher-level API for
   custom tables; the 30 s poller must read fresh rows) and
   `PluginCheck.Security.DirectDB.UnescapedDBParameter` (table name derives from
   `$wpdb->prefix` only). `uninstall.php`'s `DROP TABLE` carries the `SchemaChange` ignore.
   Never silence a Plugin Check finding without a reason in the annotation.
6. **Package hygiene** (`.distignore` is the source of truth): dev files (`.github`,
   `AGENTS.md`, `.kimi-code`, dotfiles, README/CHANGELOG) must stay excluded; never ship
   `.DS_Store`. The plugin ZIP root folder must be `make-it-static-publisher/`.
7. **No telemetry, no third-party calls**: the only outbound HTTP goes to the user-configured
   service URL. Keep it that way.

## Official guidelines map (1–18)

Condensed map of the
[detailed plugin guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/).
The full per-guideline checklist — rule, current compliance status, and what to re-check —
lives in `${KIMI_SKILL_DIR}/references/guidelines-checklist.md`; read it before any
submission or release.

| # | Guideline | This plugin |
|---|---|---|
| 1 | GPL-compatible everything | GPLv2+ `LICENSE`; no bundled third-party code |
| 2 | Responsible for contents/services | Only external system = user's own self-hosted service |
| 3 | Stable version in the directory | `deploy.yml` syncs SVN on every release |
| 4 | Human-readable code | No build step; never ship minified-only assets |
| 5 | No trialware | All features free; never gate functionality |
| 6 | Serviceware allowed if documented | Self-hosted service documented in readme with link |
| 7 | No tracking without consent | Zero telemetry; only the configured service URL (hard rule 7) |
| 8 | No third-party executable code | All assets local; updates only from wp.org |
| 9 | Nothing illegal/dishonest | Also applies to review-thread honesty |
| 10 | No front-end credits without opt-in | Plugin outputs nothing on the public site |
| 11 | No admin hijack | Notices scoped to job state, self-resolving, suppressed on own screen; never ads/nags |
| 12 | Readme no spam | Exactly 5 tags (the max); no affiliate links |
| 13 | Use WP default libraries | Vanilla JS / `wp.*` globals only; never bundle core libs |
| 14 | Infrequent SVN commits | SVN written only by the release workflow |
| 15 | Version bump per release | Enforced by the release gate (version trio) |
| 16 | Complete plugin at submission | Submit working code only |
| 17 | Respect trademarks | Own brand first; third-party names only as "X for Y" at the end |
| 18 | Team's reserved rights | Keep the wp.org contact e-mail current and monitored |

## Review-team expectations (learned in the actual pre-review)

Treat these as hard requirements — each one was flagged on this plugin:

1. **Enqueue, never print**: all CSS/JS via `wp_enqueue_*` / `wp_add_inline_*`; an inline
   `<style>` block was flagged and converted (admin-bar spinner).
2. **Distinctive prefix ≥ 4 chars** (hard rule 2 — `mis_` was rejected).
3. **`Contributors:` in readme.txt must include the owning wp.org account** or the plugin
   is not linked to its owner.
4. **Text domain = slug everywhere**, including JS `wp.i18n.__` calls and
   `registerPlugin()` slugs (a mismatch in `mis-editor.js` was caught here).
5. **Distinctive naming**: expect an AI-generated name/trademark block in pre-reviews; be
   ready to justify the brand (guideline 17 context is in the checklist).
6. **Review etiquette**: reply in the same thread, briefly; make meaningful progress
   between rounds; declare any slug change explicitly in the reply (immutable after
   approval).

## Version alignment (release gate)

Three values must match exactly (the deploy workflow fails otherwise):

- `Version:` header and `MISPUB_VERSION` in `make-it-static.php`
- `Stable tag:` in `readme.txt`
- the git tag (`vX.Y.Z`, no `v` in the other two)

Both changelogs need an entry per release: `= X.Y.Z =` in `readme.txt`
(`== Changelog ==` and `== Upgrade Notice ==`) and `[X.Y.Z] - DATE` in `CHANGELOG.md`.

## Release / submission process

1. CI (`ci.yml`) gates every push to `main`, every PR, and every `v*` tag: PHPCS
   WordPress-Core, PHPCS WordPress-Extra (security sniffs, warnings non-blocking), and the
   official WordPress Plugin Check.
2. **First submission** of a new plugin requires manual approval at
   https://wordpress.org/plugins/developers/add (upload the ZIP); the SVN repo only exists
   after approval. Subsequent releases go through the GitHub Release → `deploy.yml`.
3. Publishing a GitHub Release triggers `deploy.yml`, whose `verify` job (version trio +
   PHPCS) must pass before the SVN deploy and asset sync run. Never create the release
   before wp.org approval.
4. Display name ("Make it Static Publisher") lives in the `Plugin Name:` header and the
   `=== … ===` line of `readme.txt`; in-dashboard menus may keep the shorter brand text.

## Pre-submission checklist

Ordered gate before any submission or release (details in
`${KIMI_SKILL_DIR}/references/guidelines-checklist.md`):

1. **Code** — hard rules 1–7 above.
2. **Docs** — readme tags ≤ 5, `Contributors:` includes the owner account, changelog
   entries on both files, service description accurate.
3. **Verify** — PHPCS Core + Extra, Plugin Check in the POC (read the full report, not the
   exit code), `php -l`, `node --check` (commands below).
4. **Package** — ZIP root `make-it-static-publisher/`, no dev files, no `.DS_Store`.
5. **Process** — version trio aligned, tag pushed, CI green on the tag, release stays
   draft until wp.org approval.

## Verifying locally

Host has no PHP/wp-cli — run checks in Docker or in the POC (plugin bind-mounted):

```bash
# PHPCS (Core = blocking, Extra = security sniffs, warnings OK)
docker run --rm -v "$PWD:/app" -w /app composer:2 sh -c \
  'composer global config --no-plugins allow-plugins.dealerdirect/phpcodesniffer-composer-installer true && \
   composer global require --no-interaction squizlabs/php_codesniffer dealerdirect/phpcodesniffer-composer-installer wp-coding-standards/wpcs && \
   export PATH="$(composer global config home --absolute | cut -d\" -f2)/vendor/bin:$PATH" && \
   phpcs --standard=WordPress-Core --extensions=php --ignore=.wordpress-org,.git,node_modules,vendor . && \
   phpcs --standard=WordPress-Extra --extensions=php --ignore=.wordpress-org,.git,node_modules,vendor --runtime-set ignore_warnings_on_exit 1 .'

# Plugin Check (official scanner) — in the POC, plugin dir = make-it-static-publisher
cd ../make-it-an-poc && docker compose exec -T wpcli wp --allow-root --path=/var/www/html \
  plugin check make-it-static-publisher --format=csv
```

Known Plugin Check quirks: warnings do not fail `wp plugin check` (CI stays green) — read
the report, don't just the exit code; `uninstall.php` only honors **trailing** same-line
`phpcs:ignore` annotations; expected leftover warnings in a dev checkout are the dev-file
ones (`.github`, `AGENTS.md`, dotfiles) that `.distignore` keeps out of the package.
