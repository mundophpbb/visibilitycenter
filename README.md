# Visibility Center

Install under `ext/mundophpbb/visibilitycenter`, enable in ACP > Customise, then configure under Extensions > Visibility Center. Requires phpBB 3.3.x and PHP 7.4+. Public visibility features are disabled by default; maintenance is enabled by default. Test anonymously. Canonical URLs are experimental and disabled by default; avoid overlapping SEO extensions.

Metadata is emitted for guests and for recognised phpBB bot sessions (search engine crawlers), and only for forums that the anonymous user can read, so bots never receive metadata about content a guest could not see. Registered users do not receive it. Runtime integration and EPV validation remain required.

### Text extraction

phpBB 3.2+ stores posts as s9e XML. Descriptions, JSON-LD and the content audits use `service/text_extractor.php`, which converts plain posts and posts limited to simple inline BBCodes (bold, italic, underline, strike, colour, size, links, e-mail, lists, smilies, emoji). Posts containing quotes, code, images, attachments or any other/custom BBCode (for example hide or spoiler tags) are not converted: the topic title is used instead.

License: GPL-2.0-only.

## Structured data

Enable the experimental option in the ACP. Only first-page views by guests or recognised bots and approved posts that the text extractor can convert are eligible. The block includes reply and view counters (`interactionStatistic`). Later pages are not supported. Disable overlapping schema extensions.

## Sitemap
Enable the master switch and sitemap option. Submit the index URL shown in ACP to search engines. XML is generated on demand without persistent caching, using anonymous ACL even for authenticated requests. Topic pages contain up to 1000 URLs. Topic `lastmod` reflects the last post time, not later edits. Extension URLs can be added through the integration event described below.

### Technical audit

Run the audit from the Technical audit ACP tab. It counts eligible forums and topics and checks up to 500 newest topic IDs for short or duplicate titles, empty first posts and posts whose description falls back to the title. Findings are local heuristics, not indexation evidence. No persistent data or migration is required.

## Bot monitoring

Enable the main switch and bot monitoring in the ACP. Counts represent observed page events, not verified crawler identity or successful HTTP responses. Only guest-accessible forums are considered. Since 3.3.0 a visit is recorded for phpBB bot accounts and also for guest sessions whose user agent matches the extension's crawler catalogue (`service/bot_catalog.php`: search engines, AI crawlers, SEO tools, social previews, web archives) or announces itself as a bot/crawler/spider. Records contain the identified crawler name and category, the phpBB bot account ID (0 for catalogue-only crawlers), timestamp, page type and ID; no IP address or full user-agent is stored. Cleanup is opportunistic (on eligible visits or ACP access), with 30-day retention and hourly cleanup checks. Reports show totals per category, up to 200 crawlers and 100 recent events, filterable by category. The tab also lists catalogue crawlers that phpBB's bots table does not detect and can register the selected ones as phpBB bots (same fields as ACP > Spiders/Robots; logged as LOG_BOT_ADDED). The ACP can clear all records. High traffic boards should monitor database growth.

## Content audit
Run the content audit in the ACP. Choose up to 500 newest or most viewed public topics and adjust thresholds. Results are advisory; no posts are changed. Duplicate detection is exact normalized plain text within the sample only; posts the text extractor cannot convert are skipped. No new migration is required.

## Related topics
Enable the optional block in ACP and choose 1–10 recommendations. The ACP linking tool accepts a public topic ID and suggests matches among 500 recently active public topics. Matching is lexical, not semantic; no existing links are crawled and no persistent cache is used.

## Discovery center

Enable discovery in ACP settings. Select sections and 1–20 topics per section. The public page uses current forum counters, with recent activity as a proxy, not measured trends. Older popular topics use 180 days and 100 views. No persistent cache or external calls.

## Search Console

Export the performance report as CSV in Google Search Console, extract the ZIP, and upload the queries or pages CSV in the ACP. English and Brazilian Portuguese headers are supported. UTF-8, up to 2 MiB and 1,000 rows. Totals apply only to imported rows. Reports are stored only when the history option is ticked (see below); CSV import makes no API connection.

## Extension integration (1.9.0)

Enable extension sitemap integrations in the ACP only after reviewing installed providers. The sitemap index then includes `extensions.xml`. No provider is bundled; an empty sitemap is expected until a provider registers URLs.

Subscribe to `mundophpbb.visibilitycenter.collect_public_urls` in a phpBB event listener. The event exposes an `entries` array. Append entries and assign the array back to the event. Example listener method (the public URL list must be calculated independently using anonymous permissions, not the current session):

```php
public function collect_public_urls($event)
{
    $entries = $event['entries'];
    foreach ($this->get_guest_accessible_urls() as $url)
    {
        $entries[] = ['url' => $url, 'guest_public' => true];
    }
    $event['entries'] = $entries;
}
```

The example assumes a provider implements `get_guest_accessible_urls()`; it is not a built-in method. Providers must exclude private, unapproved, password-protected, tokenized and session-specific content and return canonical absolute board URLs. Never use current-user permissions as a substitute for anonymous access checks. Visibility Center trusts the provider's explicit public declaration; URL validation does not verify access rights or HTTP status. No external requests are made. At most 1,000 declarations are considered per request; duplicates and invalid URLs are discarded. The integration sitemap is generated on demand and is disabled by default.

## ACP navigation (2.0.0)

The overview reports effective configuration status, not actual indexing. Settings, technical audit, content audit, crawler monitoring, links and search reports have separate server-side tabs. Topic sitemap lastmod reflects recorded last post activity, not all edits. Existing audit sample limits and on-demand generation remain unchanged.

## Maintenance

The ACP Maintenance tab controls the native hourly cron task. It removes crawler records older than 30 days even when monitoring is disabled. The actual schedule depends on phpBB cron execution. Manual cleanup preserves unexpired records. When automatic maintenance is disabled, the previous request-based cleanup remains active.

## Batch audit

Open the Batch audit ACP tab, start a run and process batches of 100 topics manually. Progress is saved; leaving the page pauses processing. The latest 20 runs are displayed with aggregate counters only. The initial count is an estimate if content or permissions change during a run. No duplicate detection, automated execution or per-topic findings are included. Delete runs with the confirmation checkbox.

## Broken internal links

Use the Broken internal links ACP tab to scan public approved posts in batches of 100. Results are temporary; continue with the next batch button. Only native board URLs are supported. Existing records are not tested for anonymous accessibility, attachment file presence or HTTP status. No external requests are performed.

## Topic reference map

Use the Topic reference map ACP tab to start and process batches of 100 public approved posts. The map stores IDs only, excludes self-links and resolves native topic and post URLs. Counts represent distinct source or target topics. Results are available after completion and paginated in groups of 50. A topic with no detected incoming references is a candidate, not a confirmed orphan: navigation links, rewritten URLs and later edits are not covered. Current permissions are rechecked when displaying results. Delete the map with confirmation to rebuild it. No HTTP requests or automatic post edits are performed.

## View trends

Enable collection in the Trends ACP tab. Cron collects up to 500 eligible topics per run, at most once per minute. A new UTC day starts a new scan. Rankings compare exact snapshots from yesterday and 7 or 30 days earlier; missing samples and non-positive differences are omitted. Retention is 31–365 days (default 60); cleanup runs during collection. Public rankings are optional. Counters are phpBB views, not unique visitors. Large forums may need frequent system cron execution; incomplete days are not backfilled.

### Search report history

Select the optional save checkbox and enter the actual export period. Up to 100 reports are accepted in normal sequential use. Identical normalized reports with the same period are deduplicated. Compare non-overlapping periods of the same type; use the same property, filters and duration. Only matching entries are compared individually; missing entries are not assumed to have zero clicks. Stored search data is administrator-only and can be deleted individually. No Google API connection is required.

### Search Console API

Enable the Search Console API in Google Cloud, create a service account, and grant its email read access to the intended Search Console property. Store its JSON key outside the public web root with restrictive permissions and define its absolute path in phpBB's `config.php`, e.g. `define('VC_GOOGLE_CREDENTIALS', '/secure/path/service-account.json');`. PHP cURL and OpenSSL are required only for this optional feature. In ACP > Search Console, test the connection, select a property and dates, and retrieve a query or page report. Up to 1,000 rows of finalized web search data are returned; totals are not property-wide totals. Remove the constant and revoke the key or property access to disconnect. No automatic API synchronization is provided. CSV reports remain available; stored API reports cannot be compared with CSV reports lacking property metadata.

## SEO compatibility diagnostics

Open a public page as a guest and copy its source HTML into the SEO compatibility tab. Optionally paste robots.txt. PHP DOM is required for this feature. No network requests or input storage. Canonical differences are literal, JSON-LD duplication checks identical decoded blocks, and robots rules are hints rather than an agent-specific evaluation. HTTP headers, live indexing and extension attribution are not inspected.

### Interface (3.1.0)

The ACP has a header with the effective status, a sidebar grouped by purpose, an overview dashboard with quick links, grouped settings with Yes/No switches, statistic cards, badges and progress bars. Delete buttons stay disabled until the confirmation checkbox is ticked (JavaScript enhancement only; the server still validates the checkbox). The public discovery page and related-topics block use the active style's native colours (`panel`, `forabg`, `row bg1/bg2`, `button`) and responsive columns. No database changes are required.

## Built-in help (3.2.0)

The ACP has a Help tab with the complete guide and the Google Search Console tutorial, and every page has a contextual Help button. The text comes from the BBCode sources in `docs/` (the same text can be posted as forum topics). After editing them, rebuild the language files from the extension folder:

```
python3 docs/build_help.py language/pt_br/acp_help.php docs/guia_pt_br.txt docs/tutorial_gsc_pt_br.txt
python3 docs/build_help.py language/en/acp_help.php docs/guide_en.txt docs/tutorial_gsc_en.txt
```

Section numbers must stay sequential; the script maps each number to a fixed anchor used by the contextual Help buttons.

When the discovery page or related topics are enabled, a "Discovering topics" block is added to the board FAQ (`faq.php`), with questions only for the enabled features.

## Release verification

See RELEASE_CHECKLIST.md for pre-submission checks and outstanding runtime tests.
