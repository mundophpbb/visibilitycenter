<?php
/**
 * Visibility Center — ACP help. Generated from docs/*.txt by docs/build_help.py; edit the guide or tutorial and rebuild.
 */
if (!defined('IN_PHPBB')) { exit; }
if (empty($lang) || !is_array($lang)) { $lang = []; }

$lang = array_merge($lang, [
	'VC_HELP_PARTS' => 'GUIDE,GSC',
	'VC_HELP_PART_GUIDE' => 'Visibility Center 3.3.0 guide',
	'VC_HELP_PART_GUIDE_INTRO' => '<p>This guide explains every area of Visibility Center in the ACP: what each option does, how to read the results and what to do when something does not work. Google Search Console setup has its own tutorial, also available in the extension\'s Help tab.</p>',
	'VC_HELP_PART_GUIDE_SECTIONS' => 'INTRO,INSTALL,OVERVIEW,SETTINGS,METADATA,SITEMAP,DISCOVERY,RELATED,AUDIT,CONTENT,BATCH,SEO,LINKS,BROKEN,MAP,BOTS,TRENDS,MAINTENANCE,INTEGRATIONS,DATA,TROUBLE',
	'VC_HELP_INTRO_TITLE' => 'What Visibility Center is',
	'VC_HELP_INTRO_BODY' => '<p>Visibility Center brings together, in a single extension, tools that improve how the board\'s public content is presented to search engines and to visitors:</p>
<ul><li>Metadata: meta description, Open Graph, canonical URL and JSON-LD structured data.</li><li>An XML sitemap with public forums and topics.</li><li>A public discovery page and a related topics block.</li><li>Technical, content and internal link audits, all read-only.</li><li>Crawler monitoring, view trends and Google Search Console report analysis.</li></ul>
<p>One rule applies to every feature: Visibility Center only treats as "public" what an unregistered visitor can read. Forums the Guests group cannot read, password-protected forums (or forums inside one), unapproved topics and moved topics never reach metadata, the sitemap, discovery or audits.</p>
<p>No feature changes posts, topics or permissions. Audits only read data and suggest things to review.</p>',
	'VC_HELP_INSTALL_TITLE' => 'Installing and updating',
	'VC_HELP_INSTALL_BODY' => '<h5>Requirements</h5>
<ul><li>phpBB 3.3.x.</li><li>PHP 7.4 or later.</li><li>The PHP DOM extension, only for the SEO compatibility tab.</li><li>The PHP cURL and OpenSSL extensions, only for the Google Search Console API.</li></ul>
<h5>Installing</h5>
<ol><li>Upload the folder to ext/mundophpbb/visibilitycenter.</li><li>In the ACP, open Customise &gt; Manage extensions.</li><li>Enable Visibility Center.</li><li>Open Extensions &gt; Visibility Center.</li></ol>
<p>After installation every public feature is off. Only automatic maintenance is on. Nothing changes on the board until you turn on the master switch and the options you want.</p>
<h5>Updating</h5>
<ol><li>Disable the extension in Manage extensions (do not use Delete data).</li><li>Replace the files in ext/mundophpbb/visibilitycenter.</li><li>Enable the extension again.</li></ol>
<p>Settings, saved reports and history are kept. Version 3.3.0 adds two columns to the bot visits table, so disable and enable the extension when upgrading to run the migration.</p>
<p>If you used the Search Console API in version 3.0.0, the credentials path has been set in config.php since 3.1.0. See the Google Search Console tutorial.</p>
<h5>Permission</h5>
<p>Access to Visibility Center requires the administrator permission to change board settings (a_board).</p>',
	'VC_HELP_OVERVIEW_TITLE' => 'Overview',
	'VC_HELP_OVERVIEW_BODY' => '<p>The Overview is the extension\'s first page and shows the real state of each feature.</p>
<ul><li>Eligible forums: forums a guest can read.</li><li>Public topics: approved, non-moved topics in those forums.</li><li>Active features: how many features are actually working.</li></ul>
<p>In the Effective status list each feature appears as:</p>
<ul><li>On: the option is on and so is the master switch.</li><li>Paused: the option is on, but the master switch is off or the board is disabled.</li><li>Off: the option is off.</li></ul>
<p>Quick links holds the sitemap and discovery page addresses, with buttons to copy and open them. The Open button only appears when the feature is active.</p>
<p>An active feature does not guarantee indexing: it only provides information to search engines.</p>',
	'VC_HELP_SETTINGS_TITLE' => 'Visibility settings',
	'VC_HELP_SETTINGS_BODY' => '<p>Options are grouped in five boxes. After changing them, click Submit.</p>
<h5>General</h5>
<ul><li>Enable extension features: the master switch. When off, no public feature works, even if other options are ticked. ACP tools remain available.</li></ul>
<h5>Metadata and structured data</h5>
<ul><li>Meta descriptions: a summary of up to 160 characters for forums and topics.</li><li>Open Graph metadata: title, summary, address and site name for previews on social networks and messengers.</li><li>Discussion forum structured data (experimental): a DiscussionForumPosting JSON-LD block.</li><li>Canonical URLs (experimental): declares the main address of each page.</li></ul>
<h5>Sitemap</h5>
<ul><li>Sitemap XML: generates the sitemap index.</li><li>Extension sitemap integrations: includes addresses declared by other extensions. Only enable it if you know which extensions provide them.</li></ul>
<h5>Related topics and crawlers</h5>
<ul><li>Related topics and Maximum related topics (1 to 10).</li><li>Bot monitoring.</li></ul>
<h5>Discovery center</h5>
<ul><li>Enable discovery center, the sections shown and Topics per section (1 to 20).</li></ul>
<h5>Avoid overlap with other extensions</h5>
<p>If another SEO extension already outputs meta descriptions, Open Graph, canonical URLs, JSON-LD or a sitemap, turn off the matching feature in one of them. Two canonical tags or two JSON-LD blocks of the same type can confuse search engines. The SEO compatibility tab helps detect such duplicates.</p>',
	'VC_HELP_METADATA_TITLE' => 'Metadata and structured data',
	'VC_HELP_METADATA_BODY' => '<h5>Who receives metadata</h5>
<p>Metadata is generated for unregistered visitors and for bots recognised by phpBB (accounts in the Bots group). Signed-in users do not receive it. To check the result, open the board in a private window and view the page source.</p>
<p>It is only output on regular forums (not categories or links) and on approved topics in public forums.</p>
<h5>Where the description comes from</h5>
<ul><li>For forums, the forum description.</li><li>For topics, the text of the first post.</li></ul>
<p>The text is converted to plain text when the post contains only text and basic formatting: bold, italic, underline, strike, colour, size, links, e-mail, lists, smilies and emoji. Posts with quotes, code, images, attachments or custom BBCodes (such as spoiler or hide) are not converted, so that hidden content is never exposed. In those cases the topic title is used as the description.</p>
<h5>Open Graph</h5>
<p>Topics use og:type=article and forums use website. og:site_name and a Twitter/X summary card are also included. The extension does not set a preview image.</p>
<h5>Structured data</h5>
<p>The JSON-LD block is generated only on a topic\'s first page. It includes the title, author, date, first post text, the replies on that page that can be converted, and reply and view counters. If the first post cannot be converted, no block is generated.</p>
<p>You can validate the output with Google\'s <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener">Rich Results Test</a>.</p>
<h5>Canonical URL</h5>
<p>phpBB 3.3 already outputs the canonical tag of forums and topics (viewforum.php?f=… and viewtopic.php?t=…). When it is present, the extension adds none, avoiding two canonicals on the same page; the option only acts on pages without one. og:url, JSON-LD, the sitemap and the discovery and related-topic links use the same form (viewtopic.php?t=…), so search engines see a single address per topic. Keep this option off if you use extensions that rewrite URLs or already output canonical tags.</p>',
	'VC_HELP_SITEMAP_TITLE' => 'XML sitemap',
	'VC_HELP_SITEMAP_BODY' => '<p>With the master switch and Sitemap XML on, the index is available at an address like:</p>
<pre class="vc-help-code">https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>
<p>The index points to:</p>
<ul><li>forums.xml: every public forum.</li><li>1.xml, 2.xml…: public topics, up to 1,000 per file, with the last post date.</li><li>extensions.xml: addresses from other extensions, only when integrations are on.</li></ul>
<p>The XML is generated on demand, always with guest permissions, even when you are signed in. There is no cache: permission changes show up immediately.</p>
<p>Each topic\'s modification date is its last post, not later edits.</p>
<p>When the feature is off or the board is disabled, the address returns a 404 error. If guest permissions cannot be loaded, it returns a 503 error.</p>
<p>To submit the sitemap to Google, follow the Google Search Console tutorial. You can also declare it in robots.txt:</p>
<pre class="vc-help-code">Sitemap: https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>',
	'VC_HELP_DISCOVERY_TITLE' => 'Discovery center',
	'VC_HELP_DISCOVERY_BODY' => '<p>The discovery center is a public page with topic rankings. When enabled, a Discover topics link appears in the board\'s navigation bar.</p>
<p>Available sections:</p>
<ul><li>Recently active: topics with posts in the last 7 days.</li><li>Most viewed: highest view counts.</li><li>Most discussed: most replies.</li><li>Rediscover older topics: no activity for over 180 days and at least 100 views.</li><li>Popular topics without replies: no replies and at least 100 views.</li><li>Newest topics: the most recent ones.</li><li>Trending (7 and 30 days): view growth, when trends are on and marked as public.</li></ul>
<p>Each section shows 1 to 20 topics, according to Topics per section. Visitors can filter by forum.</p>
<p>The page respects the viewer\'s permissions within the set of public forums: a signed-in member never sees topics from private forums there, even with access to them. Rankings use phpBB\'s own counters, not search engine data.</p>',
	'VC_HELP_RELATED_TITLE' => 'Related topics',
	'VC_HELP_RELATED_BODY' => '<p>With this option on, a Related topics block appears below the posts of public topics, for every reader.</p>
<p>Suggestions compare the words of the title (4 letters or more) with the titles of up to 500 recently active public topics. Matching is by words, not meaning: very short or generic titles produce few suggestions. When nothing matches, the block is not shown.</p>
<p>Descriptive titles improve both suggestions and search presence.</p>',
	'VC_HELP_AUDIT_TITLE' => 'Technical audit',
	'VC_HELP_AUDIT_BODY' => '<p>Checks up to 500 of the newest public topics and reports:</p>
<ul><li>Titles shorter than 15 characters.</li><li>Duplicate titles within the sample.</li><li>Topics whose description falls back to the title because the first post has formatting that cannot be converted.</li><li>First posts without text.</li></ul>
<p>The result also lists the current metadata and sitemap settings. Click Run audit to refresh; nothing is stored.</p>
<p>Findings are heuristics: a short title or a title-based description is not an error, just something to review.</p>',
	'VC_HELP_CONTENT_TITLE' => 'Content audit',
	'VC_HELP_CONTENT_BODY' => '<p>Gives editorial suggestions for up to 500 public topics, chosen among the most viewed or the newest. Filters let you set:</p>
<ul><li>Minimum views for a topic to count as popular.</li><li>Days without activity for a topic to count as inactive.</li><li>Minimum plain text characters.</li></ul>
<p>Possible findings:</p>
<ul><li>Popular without replies: a good candidate for a staff reply.</li><li>Popular but inactive: may deserve an update.</li><li>Short plain text: the first post has little content.</li><li>Matching first post text: identical posts within the sample, such as copies or templates.</li></ul>
<p>Posts with quotes, code, images or custom BBCodes are left out of the length and identical-text checks. Views are cumulative, not unique visitors.</p>',
	'VC_HELP_BATCH_TITLE' => 'Batch audit',
	'VC_HELP_BATCH_BODY' => '<p>Scans every public topic in batches of 100, without the 500-topic limit of the other audits.</p>
<ol><li>Click Start audit.</li><li>Click Process next batch as many times as needed.</li><li>Follow the progress bar until Completed appears.</li></ol>
<p>Progress is saved: leaving the page only pauses the scan, which can be resumed later. The 20 most recent runs are shown, with totals only. Fixed criteria: 100 views, 180 days and 100 characters. Duplicate title or text detection is not part of this audit.</p>
<p>The expected total is estimated at the start; if topics are created or permissions change during the run, the percentage may shift. To delete a run, tick Confirm deletion and click Delete.</p>',
	'VC_HELP_SEO_TITLE' => 'SEO compatibility',
	'VC_HELP_SEO_BODY' => '<p>Helps find conflicts between Visibility Center, the style and other extensions, using a page\'s HTML.</p>
<ol><li>Open a public board page in a private window.</li><li>View the source (Ctrl+U in most browsers) and copy all of it.</li><li>Paste it into Page source.</li><li>Optionally paste the site\'s robots.txt.</li><li>Click Run audit.</li></ol>
<p>It reports: missing or repeated meta descriptions, several canonical tags or different values, empty canonical, noindex and nofollow directives, links with a session ID (sid), invalid or repeated JSON-LD blocks, Disallow: / rules and sitemap declarations in robots.txt.</p>
<p>Copy the page source, not the page text or the HTML from the browser inspector, which scripts have already modified. Nothing is stored and no request is made. Results are hints: the extension does not check HTTP headers or crawler-specific rules.</p>',
	'VC_HELP_LINKS_TITLE' => 'Internal linking suggestions',
	'VC_HELP_LINKS_BODY' => '<p>Enter a public topic ID (the number after t= in the address) and click Run audit. The extension lists up to 10 topics with similar titles, which can be cited in the topic to strengthen internal links.</p>
<p>The criterion is the same as the related topics block. If the topic is not public, the message Public topic not found appears.</p>',
	'VC_HELP_BROKEN_TITLE' => 'Broken internal links',
	'VC_HELP_BROKEN_BODY' => '<p>Searches approved public posts for links to topics, posts, forums or attachments of the board itself that no longer exist, and for links to moved topics.</p>
<ol><li>Choose a target type or All types.</li><li>Click Start scan.</li><li>Use Process next batch to move forward 100 posts at a time.</li></ol>
<p>Results show only the current batch and are not stored. The Source post column links to the post containing the link.</p>
<p>Only native board addresses are recognised. No HTTP requests are made: the extension does not test external sites, whether attachment files physically exist or whether the target is public. Each batch shows up to 200 findings and considers up to 100 addresses per post.</p>',
	'VC_HELP_MAP_TITLE' => 'Topic reference map',
	'VC_HELP_MAP_BODY' => '<p>Shows how many different topics cite each topic (incoming references) and how many each topic cites (outgoing references).</p>
<ol><li>Click Start audit.</li><li>Click Process next batch until the scan is complete.</li><li>Use the No detected incoming references filter to see topics no other topic cites.</li><li>Click Related suggestions on a topic\'s row to see topics with similar titles that could cite it.</li></ol>
<p>The map is stored in the database. To rebuild it after many changes, delete it with confirmation and start again.</p>
<p>A topic without references is a candidate, not a confirmed orphan: navigation links, rewritten addresses and edits made after the scan are not considered. Permissions are checked again when results are displayed.</p>',
	'VC_HELP_BOTS_TITLE' => 'Bot monitoring',
	'VC_HELP_BOTS_BODY' => '<p>Records crawler visits to public forums and topics. The tab shows totals per category, visits per crawler over the last 30 days and the 100 most recent events. Click a category to filter the tables.</p>
<p>Crawlers are recognised in two ways:</p>
<ul><li>phpBB bots (General &gt; Spiders/Robots): recognised by the user agent and IP registered there.</li><li>The extension catalogue: more than 100 user agent signatures, recognised even when phpBB treats the visitor as a guest. It covers search engines (Google, Bing, Yandex, Baidu, DuckDuckGo, Apple, Petal, Seznam, Naver…), AI crawlers (GPTBot, ChatGPT-User, OAI-SearchBot, ClaudeBot, PerplexityBot, Google-CloudVertexBot, Meta, Bytespider, Amazonbot, Common Crawl…), SEO tools (Ahrefs, Semrush, Majestic, Moz…), social networks and link previews (Facebook, X, LinkedIn, WhatsApp, Telegram, Discord…) and web archives.</li></ul>
<p>Visitors whose user agent calls itself a bot, crawler or spider but is not in the catalogue appear under Other crawlers with the name they announce. Crawlers marked with an asterisk were recognised by the catalogue only: phpBB treats them as guests.</p>
<h5>Crawlers phpBB does not recognise</h5>
<p>This box lists catalogue crawlers that match no user agent registered in phpBB. Tick the ones you want and click Register selected in phpBB. They are created as on the General &gt; Spiders/Robots page (Bots group, active, no IP), so phpBB serves them links without session IDs and lists them in Who is online. Search engines and AI are pre-selected. To remove or deactivate a registered bot, use phpBB\'s Spiders/Robots page.</p>
<p>Identity is not independently verified: anyone can use a search engine\'s or AI crawler\'s user agent.</p>
<p>Only the identified crawler name and category, the phpBB bot account (when there is one), date, page type and page ID are stored; IP addresses and full user agents are not. Records last 30 days. On boards with heavy bot traffic, keep an eye on table growth.</p>
<p>To delete everything, tick the confirmation in the Delete data area and click Clear records.</p>',
	'VC_HELP_TRENDS_TITLE' => 'View trends',
	'VC_HELP_TRENDS_BODY' => '<p>Stores a daily sample of each public topic\'s view counter and shows which grew the most over 7 and 30 days.</p>
<ol><li>Set Collect daily view snapshots to Yes.</li><li>Optionally set Show trends in discovery to Yes.</li><li>Adjust Retention (31 to 365 days; default 60).</li><li>Click Submit.</li></ol>
<p>Collection is done by phpBB cron, in batches of up to 500 topics, at most once per minute, restarting with each new UTC day. Rankings compare yesterday\'s sample with the one 7 or 30 days earlier, so they only appear after 8 and 31 days of collection.</p>
<p>Topics missing one of the samples or with no growth are not shown. On large boards with little traffic, cron may not finish the day; in that case set up the system cron in phpBB. Incomplete days are not filled in later.</p>',
	'VC_HELP_MAINTENANCE_TITLE' => 'Maintenance',
	'VC_HELP_MAINTENANCE_BODY' => '<p>Maintenance removes bot records older than 30 days.</p>
<ul><li>Automatic maintenance: a phpBB cron task run at most once per hour. On by default. It works even when bot monitoring is off.</li><li>Clean expired records now: runs the cleanup immediately without deleting recent records.</li></ul>
<p>With automatic maintenance off, cleanup still happens during bot visits and when opening the bots tab in the ACP, at most once per hour.</p>
<p>The page shows the last cron run and the last cleanup. If the cron date never changes, check that phpBB cron is working.</p>',
	'VC_HELP_INTEGRATIONS_TITLE' => 'Integration with other extensions',
	'VC_HELP_INTEGRATIONS_BODY' => '<p>Other extensions can add public addresses to the sitemap, such as portal or gallery pages. This section is for developers.</p>
<p>The provider extension listens to the mundophpbb.visibilitycenter.collect_public_urls event and appends items to the entries array:</p>
<pre class="vc-help-code">public function collect_public_urls($event)
{
    $entries = $event[\'entries\'];
    foreach ($this-&gt;get_guest_accessible_urls() as $url)
    {
        $entries[] = [\'url\' =&gt; $url, \'guest_public\' =&gt; true];
    }
    $event[\'entries\'] = $entries;
}</pre>
<p>get_guest_accessible_urls() is only an example: each provider calculates its own addresses using guest permissions, never the current user\'s.</p>
<p>Rules enforced by Visibility Center:</p>
<ul><li>Only items with guest_public set to true are accepted.</li><li>The address must be absolute and start with the board address.</li><li>Addresses with a fragment (#), user and password, relative paths or parameters such as sid, token, key and password are discarded.</li><li>Up to 1,000 items are considered; duplicates are removed.</li></ul>
<p>The extension trusts the provider\'s declaration: it does not test actual access or the HTTP status. After installing a trusted provider, enable Extension sitemap integrations. Without providers, extensions.xml is empty, which is expected.</p>',
	'VC_HELP_DATA_TITLE' => 'Stored data and privacy',
	'VC_HELP_DATA_BODY' => '<p>Visibility Center stores only:</p>
<ul><li>Bot visits: account, date, page type and ID, for 30 days.</li><li>Batch audits: totals only, no topic list.</li><li>Reference map: pairs of topic IDs.</li><li>Daily view samples: topic ID, day and counter, for the chosen retention.</li><li>Search Console reports saved to history.</li></ul>
<p>No personal user data is collected and no external request is made, except the Google API request started manually by the administrator.</p>
<p>To remove everything, disable the extension and use Delete data in Manage extensions. The extension\'s tables and settings are removed; the config.php constant, if present, must be removed by hand.</p>',
	'VC_HELP_TROUBLE_TITLE' => 'Troubleshooting',
	'VC_HELP_TROUBLE_BODY' => '<h5>Metadata does not appear in the page source</h5>
<ul><li>Make sure you are signed out (private window) and the master switch is on.</li><li>Check that the Guests group can see and read the forum and every forum above it.</li><li>Password-protected forums and a disabled board receive no metadata.</li><li>Purge the phpBB cache after replacing style files.</li></ul>
<h5>The description equals the title</h5>
<p>The first post contains formatting that cannot be converted safely. See the metadata section.</p>
<h5>The Discover topics link does not appear</h5>
<p>The discovery center and the master switch must both be on. Styles very different from prosilver may lack the navigation bar insertion point; the page address still works and can be added to the menu by hand.</p>
<h5>The Overview shows "—" for eligible forums</h5>
<p>The Anonymous user\'s permissions could not be loaded. Check that the Anonymous account exists and belongs to the Guests group.</p>
<h5>Trends stay empty</h5>
<p>Samples from both compared days are needed. Wait at least 8 days of collection for the 7-day ranking and 31 days for the 30-day one. Also check that Last collection keeps moving.</p>
<h5>SEO compatibility shows an error</h5>
<p>The pasted code may exceed 2 MiB or be empty, or PHP may lack the DOM extension.</p>
<h5>The category name appears as an upper-case key</h5>
<p>This happens when files were replaced without disabling and re-enabling the extension. Open the Visibility Center page once: the extension fixes the names automatically. If it persists, disable and re-enable the extension.</p>',
	'VC_HELP_PART_GSC' => 'Tutorial — Setting up Google Search Console in Visibility Center',
	'VC_HELP_PART_GSC_INTRO' => '<p>In this tutorial we will set up Google Search Console, register the board\'s sitemap and use the analysis tools provided by Visibility Center.</p>
<p>Revised for Visibility Center 3.2.0. If you used the API integration in version 3.0.0, read Step 7 of section 7: the credentials path is now defined in config.php instead of an environment variable.</p>',
	'VC_HELP_PART_GSC_SECTIONS' => 'GSC_ABOUT,GSC_REGISTER,GSC_VERIFY,GSC_SITEMAP,GSC_METRICS,GSC_CSV,GSC_API,GSC_HISTORY,GSC_DISCONNECT,GSC_TROUBLE',
	'VC_HELP_GSC_ABOUT_TITLE' => 'What is Google Search Console?',
	'VC_HELP_GSC_ABOUT_BODY' => '<p>Google Search Console is a free Google tool that lets administrators follow how their sites appear in search results.</p>
<p>With it you can:</p>
<ul><li>Find out which pages appear in Google searches.</li><li>See the keywords visitors used.</li><li>Track clicks and impressions.</li><li>See the average position of pages in search results.</li><li>Identify indexing problems.</li><li>Submit sitemaps.</li><li>Inspect individual URLs.</li><li>Identify crawling problems.</li><li>Follow the evolution of the site\'s visibility.</li></ul>
<p>Visibility Center complements this tool by letting you analyse, store and compare performance reports directly in the phpBB administration control panel.</p>',
	'VC_HELP_GSC_REGISTER_TITLE' => 'Registering your board in Google Search Console',
	'VC_HELP_GSC_REGISTER_BODY' => '<ol><li>Go to: <a href="https://search.google.com/search-console" target="_blank" rel="noopener">Google Search Console</a></li><li>Sign in with your Google account.</li><li>Click Add property.</li><li>Choose one of the registration methods offered.</li></ol>
<h5>Domain property</h5>
<p>Example:</p>
<pre class="vc-help-code">example.com</pre>
<p>This option covers every subdomain and protocol of the domain. Verification is done through DNS.</p>
<h5>URL-prefix property</h5>
<p>Example:</p>
<pre class="vc-help-code">https://example.com/forum/</pre>
<p>This option tracks one specific address, including its protocol and path.</p>
<p>Verification can use any method Google offers, such as an HTML file, a meta tag or DNS.</p>
<h5>Which one should I choose?</h5>
<p>If you can manage your domain\'s DNS, a domain property is a good choice to follow the whole site.</p>
<p>If you want to follow only a board installed in a subfolder, use a URL-prefix property.</p>',
	'VC_HELP_GSC_VERIFY_TITLE' => 'Verifying the property',
	'VC_HELP_GSC_VERIFY_BODY' => '<p>To verify with a DNS record:</p>
<ol><li>Copy the TXT record provided by Google.</li><li>Open your domain\'s DNS management panel.</li><li>Add a new TXT record.</li><li>Enter the name and value as instructed by Google.</li><li>Save the record.</li><li>Return to Google Search Console.</li><li>Click Verify.</li></ol>
<p>DNS propagation may take some time.</p>
<p>If you use HTML file verification, upload the file provided by Google to the location shown during verification.</p>
<p>Do not remove the file or record after the property is confirmed: Google may check for it again.</p>
<p>Official documentation: <a href="https://support.google.com/webmasters/answer/9008080?hl=en" target="_blank" rel="noopener">Verify your site ownership</a></p>',
	'VC_HELP_GSC_SITEMAP_TITLE' => 'Setting up the Visibility Center sitemap',
	'VC_HELP_GSC_SITEMAP_BODY' => '<p>A sitemap is an XML file that helps search engines discover a site\'s public content.</p>
<p>Visibility Center automatically generates a sitemap index containing the forums and topics an unregistered visitor can read. Password-protected forums, unapproved topics and moved topics are left out.</p>
<p>To enable it:</p>
<ol><li>Open the phpBB ACP.</li><li>Go to Extensions &gt; Visibility Center.</li><li>In the sidebar, under General, click Visibility settings.</li><li>In the General group, set Enable extension features to Yes.</li><li>In the Sitemap group, set Sitemap XML to Yes.</li><li>Click Submit.</li><li>Go back to the Overview and use the Copy button next to Sitemap URL.</li></ol>
<p>The address usually looks like this:</p>
<pre class="vc-help-code">https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>
<p>It depends on your domain and phpBB folder. Always use the address shown by the extension.</p>
<h5>Submitting the sitemap to Google</h5>
<ol><li>Open Google Search Console.</li><li>Select the board\'s property.</li><li>Open the Sitemaps section.</li><li>Enter the sitemap address as requested by Google.</li><li>Click Submit.</li><li>Check the processing result later.</li></ol>
<p>Before submitting, open the sitemap address in a private browser window and make sure the XML loads without signing in. A 404 error means one of the two options above is off or the board is disabled.</p>
<p>You do not need to submit every XML file listed in the index. The index points to one forums file and to topic files with up to 1,000 addresses each.</p>
<p><strong>Important:</strong> submitting a sitemap helps pages get discovered, but does not guarantee they will all be indexed.</p>',
	'VC_HELP_GSC_METRICS_TITLE' => 'Understanding Google Search Console metrics',
	'VC_HELP_GSC_METRICS_BODY' => '<h5>Impressions</h5>
<p>The number of times Google counted a result from your site as shown in searches, following the rules of each result type.</p>
<h5>Clicks</h5>
<p>The clicks counted on search results that took users to the site.</p>
<h5>CTR — Click Through Rate</h5>
<p>The ratio between clicks and impressions.</p>
<p>Example:</p>
<pre class="vc-help-code">Impressions: 10,000
Clicks: 500

CTR: 5%</pre>
<p>A low CTR may suggest reviewing titles and descriptions, although it also depends on position, search type and user intent.</p>
<h5>Average position</h5>
<p>The average position of the site\'s or page\'s top result, according to the grouping used in the report.</p>
<p>A numerically lower average position usually means better ranking.</p>
<h5>Queries</h5>
<p>The terms users searched for that produced performance data for the site.</p>
<h5>Pages</h5>
<p>The site addresses associated with performance data in search results.</p>',
	'VC_HELP_GSC_CSV_TITLE' => 'Using manual CSV import',
	'VC_HELP_GSC_CSV_BODY' => '<p>This is the simplest way to use Google Search Console data in Visibility Center.</p>
<p>No API setup or Google Cloud credentials are needed. The import makes no connection to Google.</p>
<h5>Exporting the reports</h5>
<ol><li>Open Google Search Console.</li><li>Select the board\'s property.</li><li>Open Performance &gt; Search results.</li><li>Choose the period and write down the start and end dates.</li><li>Check the filters applied.</li><li>Click Export.</li><li>Choose CSV.</li><li>Extract the files from the package Google provides.</li></ol>
<p>Depending on the language, you will find files named like:</p>
<ul><li>Queries.csv or Consultas.csv — search queries.</li><li>Pages.csv or Páginas.csv — pages.</li><li>Countries.csv — countries.</li><li>Devices.csv — devices.</li><li>Chart.csv — chart data.</li></ul>
<p>Visibility Center only accepts the queries and pages reports. Country, device and chart files are rejected.</p>
<p>The file must be UTF-8, up to 2 MiB and up to 1,000 rows. English and Portuguese headers are recognised, and both comma and semicolon work as separators.</p>
<h5>Importing into Visibility Center</h5>
<ol><li>Open the phpBB ACP.</li><li>Go to Extensions &gt; Visibility Center.</li><li>In the sidebar, under Analytics, click Google Search Console.</li><li>In the Import CSV export box, select the queries or pages file.</li><li>Enter the start and end of the exported period.</li><li>Optionally tick Save report to history.</li><li>Click Analyze report.</li></ol>
<p>Dates are only required when the report is saved to history. If they are missing, the analysis is still shown and only the save fails, with a warning.</p>
<p>The extension shows metrics calculated from the imported rows:</p>
<ul><li>Imported rows, summed clicks and impressions.</li><li>CTR calculated from the totals.</li><li>Average position weighted by each row\'s impressions.</li><li>The Review opportunity column, flagged on rows with at least 100 impressions and a CTR below 2%.</li></ul>
<p>Totals cover only the rows in the file, not the whole property. Google limits exports to the most relevant rows, so numbers may be lower than those in the Search Console chart.</p>',
	'VC_HELP_GSC_API_TITLE' => 'Setting up the direct API integration',
	'VC_HELP_GSC_API_BODY' => '<p>The direct integration retrieves Google Search Console data without exporting CSV files by hand.</p>
<p>This feature is optional and recommended for administrators who can access the hosting server\'s files.</p>
<h5>Requirements</h5>
<ul><li>A property set up in Google Search Console.</li><li>A Google account with administrative access to the property.</li><li>A Google Cloud project.</li><li>Google Search Console API enabled.</li><li>A service account.</li><li>PHP with the cURL and OpenSSL extensions.</li><li>Permission to edit phpBB\'s config.php and to store a file outside the public folder.</li><li>Outgoing HTTPS connections allowed by the server.</li></ul>
<h4>Step 1 — Create a Google Cloud project</h4>
<ol><li>Go to: <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">Google Cloud Console</a></li><li>Click the project selector.</li><li>Choose New project.</li><li>Enter a project name.</li></ol>
<p>Example:</p>
<pre class="vc-help-code">Visibility Center</pre>
<p>Finish creating it and select the new project.</p>
<h4>Step 2 — Enable the API</h4>
<ol><li>In Google Cloud Console, open APIs &amp; Services.</li><li>Open the API Library.</li><li>Search for Google Search Console API.</li><li>Select the API.</li><li>Click Enable.</li></ol>
<p>Direct link: <a href="https://console.cloud.google.com/apis/library/searchconsole.googleapis.com" target="_blank" rel="noopener">Google Search Console API</a></p>
<h4>Step 3 — Create a service account</h4>
<ol><li>In Google Cloud Console, open IAM &amp; Admin.</li><li>Select Service Accounts.</li><li>Click Create service account.</li><li>Enter a name.</li><li>Finish creating it.</li></ol>
<p>Example name:</p>
<pre class="vc-help-code">visibility-center</pre>
<p>An address like this will be created:</p>
<pre class="vc-help-code">visibility-center@project-name.iam.gserviceaccount.com</pre>
<p>This address is used to grant access to the Search Console property.</p>
<p>The service account does not need broad administrative roles in the Google Cloud project just to read Search Console reports.</p>
<h4>Step 4 — Generate the JSON credentials</h4>
<ol><li>Select the service account you created.</li><li>Open the Keys tab.</li><li>Click Add key.</li><li>Choose Create new key.</li><li>Choose JSON.</li><li>Click Create.</li><li>Save the file somewhere safe.</li></ol>
<p>If key creation is blocked by an organisation policy, ask the person responsible or use manual CSV import.</p>
<p><strong><span style="color:#BF0000">WARNING: the JSON file contains a private key and must not be shared, published or pushed to a GitHub repository.</span></strong></p>
<h4>Step 5 — Authorise the service account in Search Console</h4>
<p>Creating the service account in Google Cloud does not give it access to the board\'s data.</p>
<p>You must authorise it on the matching property.</p>
<ol><li>Open Google Search Console.</li><li>Select the board\'s property.</li><li>Open Settings.</li><li>Open Users and permissions.</li><li>Click Add user.</li><li>Enter the service account address.</li><li>Grant Restricted permission, which is enough to read performance reports.</li><li>Save.</li></ol>
<p>The service account does not need to own the property. Visibility Center accepts properties where the account is an owner, full user or restricted user; properties that are only pending verification are not listed.</p>
<p>Visibility Center uses this OAuth 2.0 scope:</p>
<pre class="vc-help-code">https://www.googleapis.com/auth/webmasters.readonly</pre>
<p>This limits the integration to authorised read operations.</p>
<h4>Step 6 — Store the JSON file on the server</h4>
<p>Store the credentials file outside the hosting account\'s public folder.</p>
<p>Example layout:</p>
<pre class="vc-help-code">/home/user/
    private/
        google-search-console.json
    public_html/
        forum/
            ext/
            styles/
            config.php</pre>
<p>In this example the credentials file is outside public_html.</p>
<p>Make sure only the administrator and the PHP process can read the file. On Linux servers, permissions such as 600 or 640 are usually suitable, depending on the user that runs PHP.</p>
<p>Do not upload the JSON file to the extension folder, the attachments folder, a public folder or a Git repository. The file must be at most 64 KiB, which fits any key generated by Google.</p>
<h4>Step 7 — Enter the path in config.php</h4>
<p>Since version 3.1.0, Visibility Center reads the credentials path from the constant:</p>
<pre class="vc-help-code">VC_GOOGLE_CREDENTIALS</pre>
<p>Define it in config.php, in the phpBB root folder. Open the file in a text editor and add a line at the end with the absolute path of the JSON file:</p>
<pre class="vc-help-code">define(\'VC_GOOGLE_CREDENTIALS\', \'/home/user/private/google-search-console.json\');</pre>
<p>When editing config.php:</p>
<ul><li>Keep a copy of the file before changing it.</li><li>Use single quotes and end the line with a semicolon.</li><li>If the file ends with the PHP closing tag, put the line before it.</li><li>Save the file as UTF-8 without BOM.</li></ul>
<p>No server restart or cache purge is needed: the constant applies on the next page load.</p>
<h5>Upgrading from version 3.0.0</h5>
<p>Version 3.0.0 used the VC_GOOGLE_CREDENTIALS environment variable, set in PHP-FPM (env[...]) or Apache (SetEnv). It is no longer read because phpBB\'s official extension validator does not allow environment variable access. After upgrading, add the line above to config.php; the old server setting can be removed.</p>
<h4>Step 8 — Test the connection in Visibility Center</h4>
<p>When setup is complete:</p>
<ol><li>Open the phpBB ACP.</li><li>Go to Extensions &gt; Visibility Center.</li><li>In the sidebar, under Analytics, click Google Search Console.</li><li>Find the Google Search Console API box.</li><li>Click Test connection and list properties.</li><li>Check that Connection successful appears and that the authorised properties are listed.</li></ol>
<p>The report form only appears after a successful test, because the property list is fetched from Google on each test.</p>
<p>Examples of property identifiers:</p>
<pre class="vc-help-code">sc-domain:example.com</pre>
<p>or:</p>
<pre class="vc-help-code">https://example.com/forum/</pre>
<p>The identifier must match the property registered in Google Search Console exactly.</p>
<h4>Step 9 — Retrieve a report</h4>
<ol><li>Select the property.</li><li>Enter the period start.</li><li>Enter the period end.</li><li>Under Report type, choose Search queries or Pages.</li><li>Optionally tick Save report to history.</li><li>Click Retrieve report.</li></ol>
<p>The extension opens a secure connection to Google and shows the data returned by the API in the same format as the CSV import.</p>
<p>Query details:</p>
<ul><li>Up to 1,000 rows are returned, in Google\'s order.</li><li>Only web search results are included.</li><li>Only finalised data is requested. The two or three most recent days are usually not final yet and may be empty.</li><li>Totals cover the returned rows, not the whole property.</li><li>When saved to history, the report also records the property it came from.</li></ul>
<p>Retrieval is always started by the administrator. Visibility Center does not sync data in the background, does not store access tokens and makes no request to Google outside this page.</p>',
	'VC_HELP_GSC_HISTORY_TITLE' => 'Report history and comparison',
	'VC_HELP_GSC_HISTORY_BODY' => '<p>Reports imported from CSV or retrieved through the API can be stored for later comparison.</p>
<h5>Saving</h5>
<p>Tick Save report to history before analysing or retrieving the report and enter the actual period dates. History holds up to 100 reports. An identical report with the same period is recognised and not duplicated; in that case the message Report saved or already present appears.</p>
<h5>Opening and deleting</h5>
<p>In the Report history box each entry shows its number, period and type. Use Open report to display its metrics and rows again. To delete one, tick Confirm deletion and click Delete; the button stays disabled until you confirm.</p>
<h5>Comparing</h5>
<ol><li>Under Previous period, choose the older report.</li><li>Under Recent period, choose the newer report.</li><li>Click Compare reports.</li></ol>
<p>The order does not matter: the earlier period is always used as the baseline. A comparison is only accepted when:</p>
<ul><li>Both reports have the same type (queries with queries, pages with pages).</li><li>The periods do not overlap.</li><li>Both reports belong to the same property. API reports record the property and CSV reports do not, so a CSV report cannot be compared with an API report.</li></ul>
<p>The result shows the change in clicks, impressions, CTR (in percentage points) and average position, followed by click changes for queries or pages present in both reports. Entries present in only one report are not treated as zero clicks; they are simply left out.</p>
<p>For fair comparisons, use periods of the same length and the same Search Console filters. Remember that for average position a negative change is an improvement.</p>',
	'VC_HELP_GSC_DISCONNECT_TITLE' => 'Disconnecting and protecting the integration',
	'VC_HELP_GSC_DISCONNECT_BODY' => '<p>To turn the API integration off:</p>
<ol><li>Remove the define(\'VC_GOOGLE_CREDENTIALS\', ...) line from config.php.</li><li>In Search Console, under Settings &gt; Users and permissions, remove the service account.</li><li>In Google Cloud, delete the service account key or the account itself.</li><li>Delete the JSON file from the server.</li></ol>
<p>Reports already saved remain available and can be deleted one by one. They are stored only in the board database and shown only to administrators with access to Visibility Center.</p>
<p>If you suspect the key was exposed, delete it immediately in Google Cloud and create a new one.</p>',
	'VC_HELP_GSC_TROUBLE_TITLE' => 'Common problems',
	'VC_HELP_GSC_TROUBLE_BODY' => '<p>Since version 3.2.0, when an API request fails Visibility Center shows the likely reason right below the error message.</p>
<h5>"Invalid or unsupported CSV report"</h5>
<ul><li>Make sure the file is the queries or pages report, not countries, devices or chart.</li><li>Do not open and save the file in Excel before importing: it may change the encoding and separator.</li><li>Check the 2 MiB and 1,000-row limits.</li></ul>
<h5>"Unable to process history"</h5>
<ul><li>Enter both dates when saving, with the end on or after the start.</li><li>History may be full: delete old reports.</li><li>When comparing, check type, overlapping periods and property.</li></ul>
<h5>Credentials file not found or invalid</h5>
<ul><li>Check that the line was added to the right config.php and that the path is absolute.</li><li>Make sure PHP can read the file and its folder.</li><li>Use the original JSON file generated by Google, of the service account type.</li><li>On hosts with open_basedir, the file\'s folder must be among the allowed paths.</li></ul>
<h5>No connection to Google</h5>
<p>The server could not open an outgoing HTTPS connection. Ask your host about firewall, DNS or outbound blocking.</p>
<h5>Credentials rejected by Google</h5>
<p>The key may have been deleted or disabled, or the server clock may be off. Create a new key and check the server time.</p>
<h5>Access denied</h5>
<p>The API may not be enabled in the project, or the service account was not added to the property. Repeat Steps 2 and 5.</p>
<h5>No property listed</h5>
<p>The connection worked but the service account has no access to any verified property. Add the service account address under Users and permissions.</p>
<h5>Empty report</h5>
<p>There may be no finalised data in the period. Choose a period ending at least three days before today.</p>
<h5>Rate limit</h5>
<p>Google has temporarily limited requests. Wait a few minutes and try again.</p>
<p>Official documentation: <a href="https://developers.google.com/webmaster-tools/v1/how-tos/search_analytics" target="_blank" rel="noopener">Search Analytics API</a></p>',
]);
