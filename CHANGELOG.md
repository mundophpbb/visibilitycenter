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

No schema or configuration changes; no new migration.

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
