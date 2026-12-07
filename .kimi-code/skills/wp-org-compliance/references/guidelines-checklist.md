# WordPress.org guidelines checklist — Make it Static Publisher

Detailed 1:1 map of the official
[detailed plugin guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)
(last updated March 2024) plus the review-team expectations from the pre-review email.
For each item: the rule, how this plugin complies today, and what to re-check when code
changes. Run through this before any submission or release.

Legend: ✅ compliant today · ⚠️ compliant but easy to regress · 📌 process rule (not code)

## The 18 guidelines

### 1. GPL compatibility ✅
Rule: everything shipped (code, data, images, bundled libraries) must be GPL or
GPL-compatible; "GPLv2 or later" recommended.
Status: `LICENSE` is GPLv2+; readme `License:` header matches; no bundled third-party code.
Check when: adding any asset, font, image, or library.

### 2. Developer responsibility for contents and actions ✅
Rule: the developer is responsible for every file, and must comply with the terms of any
third-party service/API used.
Status: no bundled third-party libraries; the only external system is the user's own
self-hosted Make it Static service (user-configured URL).
Check when: integrating any new external service or copying code from elsewhere.

### 3. Stable version available from the directory 📌
Rule: the directory must carry the current stable code; don't let an external channel
(GitHub Releases, etc.) become the real distribution while SVN goes stale.
Status: `deploy.yml` pushes every published GitHub Release to SVN; the release ZIP is
generated from the same tag.
Check when: changing the release process.

### 4. Human-readable code ✅
Rule: no obfuscation/minification-only code; source (and build tools) must be available.
Status: no build step at all — hand-written PHP and vanilla JS ship as source.
Check when: ever tempted to add a bundler/minifier — ship the source alongside or don't.

### 5. No trialware ✅
Rule: no locked/paid functionality, no trials, no quotas.
Status: every feature is free and local.
Check when: adding settings/features — never gate functionality behind payment.

### 6. Serviceware ✅
Rule: plugins may act as an interface to an external service if the service provides real
functionality, is documented in the readme (preferably with a Terms-of-Use link), and all
plugin code stays in the plugin.
Status: the plugin is a client of the user's own self-hosted Make it Static service
(FastAPI + worker); the readme documents it and links the service repo. No license-key
validation, no code offloading.
Check when: changing what runs server-side vs in the plugin, or how the readme describes
the service.

### 7. No tracking without consent ✅
Rule: no contacting external servers without explicit opt-in; no data collection; no
offloading unrelated assets.
Status: zero telemetry; the only outbound HTTP goes to the user-configured service URL
(this is hard rule 7 in SKILL.md).
Check when: adding any `wp_remote_*` call — it must target the configured service only.

### 8. No executable code via third-party systems ✅
Rule: no remotely served JS/CSS (except fonts), no self-updaters from outside wp.org, no
iframed admin pages.
Status: all assets ship in the plugin; updates come from the directory only.
Check when: adding any asset URL that is not `MISPUB_PLUGIN_URL`.

### 9. Nothing illegal, dishonest, or offensive ✅
Rule: no SEO manipulation, no fake reviews, no resource abuse, follow community codes.
Status: nothing applicable; keep it that way (this also covers review-thread honesty).

### 10. No credits/links on the public site without opt-in ✅
Rule: "Powered by" credits must be opt-in and off by default.
Status: the plugin outputs nothing on the public-facing site.
Check when: ever adding front-end output.

### 11. Do not hijack the admin dashboard ⚠️
Rule: notices/alerts limited in scope, dismissible or self-resolving, must say how to fix
the situation; no ads; no persistent nags.
Status: `render_notices()` shows a job-running or last-job-failed notice only, links to the
jobs screen, is suppressed on the plugin's own screen, and disappears when the condition
resolves. Admin-bar node only exists while a job runs.
Check when: adding ANY admin notice, metabox, or dashboard widget — scope it to the
plugin's screens or to a resolvable condition.

### 12. Readmes must not spam ⚠️
Rule: max 5 tags, no competitor tags, no affiliate links without disclosure, no keyword
stuffing; readmes are for humans.
Status: exactly 5 tags (`static, static site, cache, performance, deployment`); no
affiliate links.
Check when: editing readme tags or description — never exceed 5 tags.

### 13. Use WordPress' default libraries ✅
Rule: never bundle libraries WordPress already ships (jQuery, etc.); register against the
core handles.
Status: JS is vanilla or uses `wp.*` globals (`wp.plugins`, `wp.element`) declared as
script dependencies.
Check when: adding any JS dependency — check the core default-scripts list first.

### 14. Infrequent SVN commits 📌
Rule: SVN is a release repository; every commit regenerates ZIPs; no rapid-fire tweaks.
Status: SVN is only ever written by `deploy.yml` on GitHub Release publish; humans never
commit to SVN directly.
Check when: changing the deploy workflow.

### 15. Version numbers increment every release 📌
Rule: users are only notified on version bumps; trunk readme must reflect the current
version.
Status: enforced by the release gate (version trio + changelog entries — see SKILL.md).
Check when: every release (the `verify` job fails otherwise). Gotcha learned on the first
deploy: git tags carry a leading `v` (`v1.0.0`) but the SVN tag directory and the readme
`Stable tag:` must be the bare version (`1.0.0`) — `deploy.yml` strips the `v` before
passing `VERSION` to the 10up actions. A mismatched SVN tag makes wp.org warn
"The Stable Tag field is invalid … /trunk/ will be used instead."

### 16. Complete plugin at submission 📌
Rule: names cannot be "reserved"; the submitted ZIP must be the full working plugin.
Status: first submission shipped the complete, tested plugin.
Check when: submitting major new features — submit what works, not scaffolding.

### 17. Respect trademarks and project names ⚠️
Rule: a third-party trademark/project name may not be the first term of the name/slug;
integrations use the "X for Y" pattern; original branding recommended.
Status: "Make it Static" is our own brand (the self-hosted service of the same name);
the unrelated 2018 plugin named "make-it-static" is closed and abandoned. Display name
"Make it Static Publisher", slug `make-it-static-publisher` (reserved by wp.org).
Check when: renaming anything, or adding integrations with third-party products (their
names go at the END: "… for WooCommerce", never first).

### 18. The Plugins Team's reserved rights 📌
Rule: the team may update guidelines, close plugins, and act for public safety; keep the
wp.org contact e-mail current and monitored (no auto-replies).
Status: submission contact is the owner's address; review threads answered promptly.
Check when: changing ownership/maintainers.

## Review-team expectations (pre-review email lessons)

These came from the actual pre-review of this plugin — treat them as hard requirements:

1. **Enqueue, never print.** All JS/CSS goes through `wp_enqueue_script/style` +
   `wp_add_inline_script/style`. Real case: the admin-bar spinner `<style>` block was
   flagged (`class-mis-admin.php`) and converted to a src-less registered handle +
   `wp_add_inline_style`.
2. **Prefix ≥ 4 chars, distinctive.** `mis_` (3 chars) was rejected; everything is now
   `mispub_`/`MISPUB_` (hard rule 2 in SKILL.md).
3. **Contributors = the owning account.** `readme.txt` `Contributors:` must contain the
   wp.org username that owns the submission (`daniloriedel`), or the plugin won't be
   linked to its owner.
4. **Distinctive naming.** The automated pre-review flags generic/trademark-similar names;
   expect an AI-generated name block and be ready to justify the brand (see guideline 17).
5. **Text domain = slug**, including JS i18n (`wp.i18n.__` calls) and `registerPlugin()`
   slugs — a mismatch in `mis-editor.js` was caught in this repo.
6. **Reply etiquette**: reply in the same thread, keep it short, make meaningful progress
   between rounds (partial fixes risk rejection), and explicitly state any desired slug
   change in the reply (slugs are immutable after approval).

## Pre-submission checklist (ordered)

1. Code rules: hard rules 1–7 in `SKILL.md` (text domain, prefix, POT, escaping,
   annotations, package hygiene, no third-party calls).
2. Docs: readme tags ≤ 5; `Contributors:` includes the owner account; changelog entries in
   `readme.txt` + `CHANGELOG.md`; service description accurate (guideline 6).
3. Verify locally: PHPCS Core + Extra, Plugin Check in the POC (read the full report, not
   the exit code), `php -l`, `node --check` — commands in `SKILL.md`.
4. Package: ZIP root folder `make-it-static-publisher/`; no dev files, no `.DS_Store`
   (`.distignore` is the source of truth).
5. Process: version trio aligned; tag pushed; CI green on the tag; release stays draft
   until wp.org approval; publish release only after approval.
