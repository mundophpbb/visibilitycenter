<?php
namespace mundophpbb\visibilitycenter\service;

/**
 * Known crawler user agent signatures, independent of phpBB's bots table.
 *
 * Each entry: [display name, user agent token (case-insensitive substring), category].
 * Entries are checked in order, so more specific tokens must come before generic ones
 * (e.g. "Googlebot-Image" before "Googlebot"). Tokens use the same substring semantics
 * as phpBB's bot_agent field, so they can be registered in ACP > Bots as they are.
 */
class bot_catalog
{
	const CATEGORIES = ['search', 'ai', 'seo', 'social', 'archive', 'other'];

	private static $list = [
		// AI crawlers, assistants and training-data collectors
		['GPTBot', 'GPTBot', 'ai'],
		['ChatGPT-User', 'ChatGPT-User', 'ai'],
		['OAI-SearchBot', 'OAI-SearchBot', 'ai'],
		['ClaudeBot', 'ClaudeBot', 'ai'],
		['Claude-User', 'Claude-User', 'ai'],
		['Claude-SearchBot', 'Claude-SearchBot', 'ai'],
		['Anthropic AI', 'anthropic-ai', 'ai'],
		['Claude-Web', 'Claude-Web', 'ai'],
		['PerplexityBot', 'PerplexityBot', 'ai'],
		['Perplexity-User', 'Perplexity-User', 'ai'],
		['Google-CloudVertexBot', 'Google-CloudVertexBot', 'ai'],
		['Meta External Agent', 'meta-externalagent', 'ai'],
		['Meta External Fetcher', 'meta-externalfetcher', 'ai'],
		['FacebookBot', 'FacebookBot', 'ai'],
		['Bytespider', 'Bytespider', 'ai'],
		['Amazonbot', 'Amazonbot', 'ai'],
		['Common Crawl', 'CCBot', 'ai'],
		['Cohere AI', 'cohere-ai', 'ai'],
		['Cohere Training', 'cohere-training-data-crawler', 'ai'],
		['MistralAI-User', 'MistralAI-User', 'ai'],
		['DuckAssistBot', 'DuckAssistBot', 'ai'],
		['YouBot', 'YouBot', 'ai'],
		['Diffbot', 'Diffbot', 'ai'],
		['AI2Bot', 'AI2Bot', 'ai'],
		['Timpibot', 'Timpibot', 'ai'],
		['ImagesiftBot', 'ImagesiftBot', 'ai'],
		['Omgili', 'omgili', 'ai'],
		['Webzio', 'Webzio', 'ai'],
		['Kangaroo Bot', 'Kangaroo Bot', 'ai'],
		['PanguBot', 'PanguBot', 'ai'],
		['iAsk Spider', 'iaskspider', 'ai'],
		['Novellum', 'Novellum', 'ai'],
		['QualifiedBot', 'QualifiedBot', 'ai'],
		['Brightbot', 'Brightbot', 'ai'],
		['TikTokSpider', 'TikTokSpider', 'ai'],

		// Search engines (specific Google/Bing agents first)
		['Google AdsBot', 'AdsBot-Google', 'search'],
		['Google Image', 'Googlebot-Image', 'search'],
		['Google Video', 'Googlebot-Video', 'search'],
		['Google News', 'Googlebot-News', 'search'],
		['Google StoreBot', 'Storebot-Google', 'search'],
		['Google Inspection Tool', 'Google-InspectionTool', 'search'],
		['GoogleOther', 'GoogleOther', 'search'],
		['Google Feedfetcher', 'FeedFetcher-Google', 'search'],
		['Google AdSense', 'Mediapartners-Google', 'search'],
		['Google', 'Googlebot', 'search'],
		['Bing Preview', 'BingPreview', 'search'],
		['Bing Ads', 'adidxbot', 'search'],
		['Bing', 'bingbot', 'search'],
		['MSN', 'msnbot', 'search'],
		['Yandex', 'YandexBot', 'search'],
		['Yandex Images', 'YandexImages', 'search'],
		['Baidu', 'Baiduspider', 'search'],
		['DuckDuckGo', 'DuckDuckBot', 'search'],
		['Apple', 'Applebot', 'search'],
		['Yahoo Slurp', 'Slurp', 'search'],
		['Yahoo Japan', 'Y!J', 'search'],
		['Petal (Huawei)', 'PetalBot', 'search'],
		['Seznam', 'SeznamBot', 'search'],
		['Naver', 'Yeti', 'search'],
		['Sogou', 'Sogou web spider', 'search'],
		['360 Search', '360Spider', 'search'],
		['Qwant', 'Qwantbot', 'search'],
		['Qwant (Qwantify)', 'Qwantify', 'search'],
		['Mojeek', 'MojeekBot', 'search'],
		['Coc Coc', 'coccocbot', 'search'],
		['Exalead', 'Exabot', 'search'],
		['Brave Search', 'Bravebot', 'search'],
		['Daum', 'Daumoa', 'search'],
		['Seekport', 'Seekport', 'search'],
		['Marginalia', 'search.marginalia.nu', 'search'],
		['Ecosia', 'EcosiaBot', 'search'],

		// SEO, backlink and site audit tools
		['Ahrefs', 'AhrefsBot', 'seo'],
		['Ahrefs Site Audit', 'AhrefsSiteAudit', 'seo'],
		['Semrush', 'SemrushBot', 'seo'],
		['Semrush Site Audit', 'SiteAuditBot', 'seo'],
		['Majestic-12', 'MJ12bot', 'seo'],
		['Moz DotBot', 'DotBot', 'seo'],
		['Moz Rogerbot', 'rogerbot', 'seo'],
		['BLEXBot', 'BLEXBot', 'seo'],
		['Serpstat', 'SerpstatBot', 'seo'],
		['DataForSEO', 'DataForSeoBot', 'seo'],
		['Screaming Frog', 'Screaming Frog', 'seo'],
		['Barkrowler', 'Barkrowler', 'seo'],
		['MegaIndex', 'MegaIndex', 'seo'],
		['Linkdex', 'linkdexbot', 'seo'],
		['SEOkicks', 'SEOkicks', 'seo'],
		['Sitebulb', 'Sitebulb', 'seo'],
		['SEranking', 'SERankingBacklinksBot', 'seo'],
		['Seobility', 'Seobility', 'seo'],
		['Awario', 'AwarioBot', 'seo'],

		// Social networks and link previews
		['Facebook', 'facebookexternalhit', 'social'],
		['Facebook Catalog', 'facebookcatalog', 'social'],
		['X (Twitter)', 'Twitterbot', 'social'],
		['LinkedIn', 'LinkedInBot', 'social'],
		['Pinterest', 'Pinterestbot', 'social'],
		['Slack', 'Slackbot', 'social'],
		['Discord', 'Discordbot', 'social'],
		['Telegram', 'TelegramBot', 'social'],
		['WhatsApp', 'WhatsApp', 'social'],
		['Reddit', 'redditbot', 'social'],
		['Skype', 'SkypeUriPreview', 'social'],
		['Embedly', 'Embedly', 'social'],
		['Mastodon', 'Mastodon', 'social'],
		['Bluesky', 'Bluesky', 'social'],
		['Iframely', 'Iframely', 'social'],

		// Archives
		['Internet Archive', 'archive.org_bot', 'archive'],
		['Alexa / Wayback', 'ia_archiver', 'archive'],
		['Heritrix', 'heritrix', 'archive'],

		// Scanners and monitors
		['Censys', 'CensysInspect', 'other'],
		['UptimeRobot', 'UptimeRobot', 'other'],
	];

	/**
	 * @return array[] [name, agent, category]
	 */
	public static function all()
	{
		return self::$list;
	}

	/**
	 * Identify a user agent.
	 *
	 * @param string $agent   User agent string
	 * @param bool   $generic Also accept unknown agents that call themselves bot/crawler/spider
	 * @return array|null ['name' => string, 'agent' => string, 'category' => string]
	 */
	public static function match($agent, $generic = true)
	{
		$agent = (string) $agent;
		if ($agent === '')
		{
			return null;
		}
		foreach (self::$list as $row)
		{
			if (stripos($agent, $row[1]) !== false)
			{
				return ['name' => $row[0], 'agent' => $row[1], 'category' => $row[2]];
			}
		}
		if ($generic && preg_match('#(?:^|[\s;(+/])([A-Za-z][A-Za-z0-9._-]{1,40}?(?:bot|crawler|spider|scraper|fetcher))(?=[\s/;)+:,]|$)#i', $agent, $m))
		{
			$name = $m[1];
			// Too short to identify anything, or a device/brand name rather than a crawler.
			if (strlen($name) > 3 && !in_array(strtolower($name), ['cubot', 'robot', 'webspider'], true))
			{
				return ['name' => $name, 'agent' => $name, 'category' => 'other'];
			}
		}
		return null;
	}

	/**
	 * Best-effort category for a phpBB bot account name ("Google [Bot]") or stored name.
	 */
	/**
	 * "Google [Bot]" -> "Google", so phpBB bot accounts and catalogue names line up.
	 */
	public static function clean_name($name)
	{
		$clean = trim(preg_replace('#\s*\[(?:bot|spider|crawler)\]$#i', '', (string) $name));
		return $clean !== '' ? $clean : (string) $name;
	}

	public static function category_for_name($name)
	{
		$name = self::clean_name($name);
		if ($name === '')
		{
			return 'other';
		}
		foreach (self::$list as $row)
		{
			if (strcasecmp($row[0], $name) === 0 || strcasecmp($row[1], $name) === 0)
			{
				return $row[2];
			}
		}
		$match = self::match($name, false);
		if ($match)
		{
			return $match['category'];
		}
		// phpBB default accounts such as "Yahoo [Bot]" or "MSN NewsBlogs": compare the first word.
		$first = strtolower(strtok($name, ' '));
		foreach (self::$list as $row)
		{
			if (strlen($first) > 2 && strtolower(strtok($row[0], ' ')) === $first)
			{
				return $row[2];
			}
		}
		return 'other';
	}
}
