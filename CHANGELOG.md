## 3.3.0

### Added
- Crawler catalogue (`service/bot_catalog.php`) with more than 100 user agent signatures in six categories: search engines, artificial intelligence (GPTBot, ChatGPT-User, OAI-SearchBot, ClaudeBot, Claude-User, PerplexityBot, Google-CloudVertexBot, Meta, Bytespider, Amazonbot, CCBot, …), SEO tools, social/link previews, web archives and others.
- Bot monitoring now records crawlers that phpBB treats as guests when their user agent matches the catalogue, or announces itself as a bot/crawler/spider (category "Other crawlers"). Previously only phpBB bot accounts were recorded, so most boards saw only Google, Bing and Majestic.
- Bot tab: totals per category with filter, category badges, marker for crawlers not registered in phpBB.
- "Crawlers phpBB does not recognise": lists catalogue crawlers that match no phpBB bot agent and registers the selected ones in phpBB's bots table (Bots group, active, no IP; same as the core page), with admin log entries.

### Changed
- Visits store the identified crawler name and category. phpBB bot accounts are shown without the " [Bot]" suffix so old and new records of the same crawler are merged.

### Fixed
- EPV: the `mundophpbb.visibilitycenter.collect_public_urls` event now uses the standard phpBB event form (`$vars = array(...)` + `extract(trigger_event(...))`) with its docblock. Listener contract unchanged: listeners still modify `$event['entries']`.
- "Delete data" (purge) failed with `CANNOT_REMOVE_MODULE`: reverting v311 renamed the ACP mode back to `ACP_VC_SETTINGS`, but v100's revert looks it up by the title in `acp/main_info.php`, so the mode was skipped and the category could not be removed. v311 now only renames the category back. In addition, `ext.php` removes the extension's ACP mode rows through the module manager before every purge step, which also completes purges that were already interrupted by this error.
- EPV: bot report queries no longer build column lists from variables.

- Duplicate canonical tags for guests and bots: phpBB 3.3 already outputs `<link rel="canonical">` on viewtopic/viewforum (`U_CANONICAL`), and the extension added a second one with a different URL (`viewtopic.php?f=…&t=…`). The extension's canonical is now only printed when the page has none.
- Topic URLs in `og:url`, JSON-LD, the sitemap, the discovery page and related topics now use phpBB's canonical form `viewtopic.php?t=…`, so each topic has a single address.

### Upgrade
- Migration `v330` adds `bot_name` and `bot_category` to `vc_bot_visits`. Disable and enable the extension after replacing the files. Until the migration runs, only phpBB bot accounts are recorded, as before.

## 3.2.0

### Added
- Built-in help: new **Help** tab (Support group) with the complete extension guide (21 sections) and the Google Search Console tutorial (10 sections), generated from `docs/*.txt` into `language/{en,pt_br}/acp_help.php` by `docs/build_help.py`.
- Contextual **Help** button on every ACP page, linking to the matching section; "Learn more" links on the Search Console API, history and error boxes.
- Board FAQ block "Discovering topics" (faq.php) explaining the discovery page, rankings, trends, related topics and public-only scope. Only questions for enabled features are shown; the block is hidden when neither discovery nor related topics is active.
- Search Console API errors now show the likely cause (credentials file, cURL, private key, network, rejected credentials, access denied, rate limit, Google unavailable, property, period, unexpected response).
- Warning when the API connection works but no authorised property is returned.
- `docs/` folder with the guide and tutorial in Portuguese and English.

### Fixed
- Saving an API report to history while the history was full (or storage otherwise failed) hid the retrieved report behind a generic API error. The report is now shown and only the history warning appears, as with CSV imports.

No schema changes; no new migration.

## 3.1.2

- Self-healing: when the Visibility Center ACP page is opened and migration v311 has not run yet (files replaced without disabling/enabling), the extension renames its own module rows and clears the ACP menu cache once.
- Legacy ACP_VC_TITLE language key kept (no core collision) so the category name never shows as a raw key. ACP_VC_SETTINGS stays removed because it belongs to phpBB core.

## 3.1.1

- Fix: ACP_VC_SETTINGS is also phpBB core's "Spambot countermeasures" language key; the extension overrode it and renamed that core ACP page. Keys renamed to ACP_VISIBILITYCENTER_TITLE / ACP_VISIBILITYCENTER_SETTINGS; migration v311 updates only this extension's module rows.
- Slightly smaller ACP font sizes.

# Changelog

## 3.1.0 - 2026-12-01

### Fixed
- ACP and discovery stylesheets were never loaded: `INCLUDECSS` ran after `overall_header.html` had already printed `{$STYLESHEETS}`. Assets are now declared before the header.
- Metadata, JSON-LD and the content audits treated every phpBB 3.2+ post as "formatted" because stored text is always s9e XML (`<t>`/`<r>`). A new `text_extractor` service converts plain posts and posts limited to harmless inline BBCodes; quotes, code, images, attachments and custom/conditional BBCodes still fall back to the title.
- Topic and forum titles were HTML-escaped twice (stored escaped + `|e` with autoescape off) on the discovery page, related-topics block, trends ranking and reference map.
- The public related-topics block loaded the whole ACP language file; it now uses the discovery language file.
- Saving a CSV report to history no longer reports the CSV itself as invalid when only storage failed (missing period, full history).
- Opening a corrupted stored report no longer raises PHP warnings; stored payloads are validated.
- Report comparison accepts the two reports in either order.

### Changed
- Metadata (description, Open Graph, canonical, JSON-LD) is also emitted for recognised phpBB bot sessions, still restricted to guest-readable forums. Previously search engines identified as bots received no metadata.
- Open Graph: topics use `og:type=article`; added `og:site_name` and `twitter:card`.
- JSON-LD adds `interactionStatistic` (reply and view counters).
- Guest forum scope is cached per request instead of being rebuilt for every call (listener, bot monitor, related topics).
- Discovery page: breadcrumb entry, selected forum in the heading, ranked rows with icons and `<time>` elements.

### Interface
- Redesigned ACP: header with status, sidebar navigation with icons, overview dashboard (public forums/topics, active features, quick links with copy buttons), grouped settings with Yes/No switches and explanations, statistic cards, badges, progress bars, empty states and a guarded "delete data" area. Delete buttons stay disabled until confirmed (progressive enhancement, server-side checks unchanged).
- Redesigned discovery page and related-topics block using the active style's native colours.

### Validation
- Search Console credentials are read from the `VC_GOOGLE_CREDENTIALS` constant (defined in `config.php`) instead of `getenv()`, which EPV rejects. **Upgrade note:** boards that used the environment variable must add `define('VC_GOOGLE_CREDENTIALS', '/absolute/path/key.json');` to `config.php`.
- Sitemap XML escaping uses `utf8_htmlspecialchars()` instead of native `htmlspecialchars()`.
- License file renamed to `license.txt`; `composer.json` indented with tabs.

No schema changes; no new migration.

## 3.0.0

- Harden integration URL parameter and decoded path validation.
- Validate Search Console credentials and response structures; use the newer cURL protocol option when available.
- Require consistent forum IDs when reading source posts and scanning links.
- Make integer SQL boundaries explicit in trends and link-map queries.
- Bound imported position values and add release regression checks and deployment checklist.
- Preserve existing migrations and data; no schema changes.

## 2.9.0

- Group all ACP sections by purpose and add responsive navigation.
- Add overview and Search Console metric cards, responsive table containers and form styling.
- Refine the public discovery layout with responsive columns and forum filters.

## 2.8.0

- Add read-only SEO compatibility diagnostics for pasted public HTML and optional robots.txt.
- Report duplicate metadata, canonical differences, crawler directives, session URLs and JSON-LD issues.

## 2.7.0

- Add optional read-only Search Console API using server-side service account credentials, property listing and manual report retrieval.
- Prevent comparisons between reports with different recorded properties.

## 2.6.1

- Fixed the invalid default value on the auto-incrementing search report primary key in migration v260.

## 2.6.0

- Add optional persistent Search Console reports with explicit periods, duplicate fingerprints and individual deletion.
- Add comparisons of non-overlapping reports of the same type and click changes for matching entries.

## 2.5.0

- Add daily UTC view snapshots in cron batches of 500 public topics.
- Add 7/30-day growth rankings in ACP and optional discovery sections.
- Add configurable retention and incremental migration.

## 2.4.0

- Add persistent topic reference map with resumable manual batches, incoming/outgoing counts, candidate orphan filtering and related suggestions.
- Revalidate public visibility when displaying reference counts.

## 2.3.0

- Added a read-only internal reference audit with manual batches, target filters and missing/moved record diagnostics.

## 2.2.0

- Add resumable public-topic batch audit with persistent aggregate history and optimistic cursor updates.
- Add ACP progress, manual batch execution and confirmed history deletion.

## 2.1.0

- Add native hourly maintenance cron for expired crawler records.
- Add ACP maintenance settings, last execution timestamps and manual cleanup.
- Keep request-based cleanup when automatic maintenance is disabled.

## 2.0.0

- Organize ACP tools into server-side tabs and add an effective configuration overview.
- Load crawler reports only on the crawler tab.
- Apply anonymous forum ancestry checks to metadata and suppress output when the board is disabled.
- Reuse public scope within the listener request and skip unnecessary post queries.
- Bound sitemap index size and include topic last activity dates.
- Preserve existing migrations and settings.

## 1.9.0

- Add opt-in sitemap integration event for trusted extension providers.
- Validate and deduplicate local public URL declarations.
- Add incremental configuration migration.

## 1.8.0

- Added ACP-only Search Console CSV analysis for query and page reports.
- Added imported-row totals, weighted CTR and position, and review opportunities.
- No persistence or API credentials; existing migrations unchanged.

## 1.7.0

- Added an optional public discovery center with six configurable sections, forum filters and navigation link.
- Public and current-session ACL checks; approved topics only.
- Added incremental migration v170.

## 1.6.0
- Added optional public related-topic block and ACP internal linking suggestions by topic ID.
- Added configurable recommendation count and bounded title matching with public ACL checks.
- Added migration v160; no post modifications.

## 1.5.0
- Added read-only content audit with configurable popularity, inactivity and plain text length thresholds.
- Added exact normalized first-post duplicate detection within a bounded sample.
- Added public topic links and editorial findings in the ACP.

## 1.4.0

- Added optional bot account monitoring for public forum and topic page events.
- Added ACP visit summaries, recent events, and confirmed record deletion.
- Added 30-day retention with opportunistic cleanup; no IP addresses or user agents stored.

## 1.3.0

- Added on-demand read-only ACP technical audit with guest ACL scope, configuration overview and bounded topic checks.
- Shared public forum scope with sitemap.
- Added localized audit results.

## 1.2.0

- Add optional XML sitemap index, forum listing and paginated topic listings.
- Evaluate anonymous ACL independently of the requesting session.
- Exclude password-protected ancestry, moved topics and unapproved first posts.
- Add ACP sitemap controls and URL.

## 1.1.0

- Add optional DiscussionForumPosting JSON-LD for eligible public first-page topics and plain-text replies.
- Escape JSON for safe embedding and preserve existing settings.

## 1.0.0
- Initial ACP settings and migration.
- Anonymous public forum and topic metadata.
- Optional Open Graph and experimental canonical URLs.
- English and Brazilian Portuguese translations.
- Features disabled by default.
