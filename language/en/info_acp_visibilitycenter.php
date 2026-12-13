<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
	'ACP_VISIBILITYCENTER_TITLE' => 'Visibility Center',
	'ACP_VC_TITLE' => 'Visibility Center', // legacy module name until migration v311 runs
	'ACP_VISIBILITYCENTER_SETTINGS' => 'Visibility settings',
	'VC_INTRO' => 'Metadata, sitemaps, audits and reports for content that guests can read. Metadata is emitted for guests and recognised search engine bots. Disable overlapping features in other SEO extensions.',
	'VC_ENABLED' => 'Enable extension features',
	'VC_DESCRIPTION' => 'Meta descriptions',
	'VC_OG' => 'Open Graph metadata',
	'VC_CANONICAL' => 'Canonical URLs (experimental)',
	'VC_CANONICAL_EXPLAIN' => 'Keep disabled if another extension generates canonical URLs.',
	'VC_SCHEMA' => 'Discussion forum structured data (experimental)',
	'VC_SAVED' => 'Settings saved.',
	'VC_SITEMAP' => 'Sitemap XML',
	'VC_SITEMAP_EXPLAIN' => 'Includes only guest-accessible content. Open the index using the link below.',
	'VC_SITEMAP_URL' => 'Sitemap URL',
]);
