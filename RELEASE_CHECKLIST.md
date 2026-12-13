# Release checklist — 3.3.0

This release is a submission candidate, not an officially validated release.

## Local checks

- PHP syntax lint, JSON/YAML parsing, language key parity and migration dependency checks.
- Regression checks for integration URLs, CSV parsing and report comparison.
- Verify that all auto-increment columns use a null default.
- Text extractor unit cases (plain `<t>`, safe `<r>`, quotes/hidden/custom BBCodes, legacy storage).
- Compile every template with Twig 2 (phpBB tags stubbed) and check language keys used by templates.

## Required runtime checks before submission

- Run the official phpBB Extension Pre Validator (EPV).
- Test clean installation, upgrade from 2.9.0, disable/re-enable and data purge on a disposable phpBB 3.3.19 board.
- Repeat on PHP 7.4, 8.2 and 8.3 with supported database engines; verify strict MySQL/MariaDB mode.
- Verify guest, registered, bot and administrator permissions, password-protected ancestors and unapproved posts.
- Inspect public HTML, sitemap XML, JSON-LD, ACP forms, templates, responsive layout and cron execution.
- Confirm the ACP and discovery stylesheets load (view source: `acp_visibilitycenter.css` / `discovery.css` in `<head>`).
- Confirm bot sessions (e.g. Google [Bot]) receive metadata only on guest-readable forums.
- Bot monitoring: send guest requests with GPTBot, ClaudeBot, YandexBot and AhrefsBot user agents and confirm they are recorded in the right category; register missing crawlers from the Bots tab and confirm they appear in ACP > Spiders/Robots and get bot sessions.
- Test the discovery page and related block on prosilver and at least one third-party style.
- Test Search Console with a restricted service account and PHP cURL/OpenSSL; test HTML diagnostics with PHP DOM.
- Open the Help tab and every contextual Help button; check faq.php with discovery/related on and off.
- Check concurrency, database query performance and large-board batch processing.
- Verify compatibility with other SEO extensions; avoid duplicate metadata and conflicting canonicals.

3.3.0 adds migration v330 (two columns on `vc_bot_visits`); test upgrade from 3.2.0 and from 2.9.0, and purge. Preserve existing data during upgrade. Outstanding limitations documented in README remain applicable. Do not publish credentials, reports or private board data with validation logs.
