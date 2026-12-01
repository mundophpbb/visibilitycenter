<?php
if (!defined('IN_PHPBB'))
{
	exit;
}
if (empty($lang) || !is_array($lang))
{
	$lang = [];
}
$lang = array_merge($lang, [
	'VC_DISC_TITLE' => 'Discover topics',
	'VC_DISC_INTRO' => 'The most active, popular and trending public discussions, in one place.',
	'VC_DISC_FILTER' => 'Filter by forum',
	'VC_DISC_ALL' => 'All forums',
	'VC_DISC_VIEWS' => 'Views',
	'VC_DISC_REPLIES' => 'Replies',
	'VC_DISC_EMPTY' => 'No topics available.',
	'VC_DISC_ACTIVE' => 'Recently active (7 days)',
	'VC_DISC_POPULAR' => 'Most viewed',
	'VC_DISC_DISCUSSED' => 'Most discussed',
	'VC_DISC_REDISCOVER' => 'Rediscover older topics',
	'VC_DISC_UNANSWERED' => 'Popular topics without replies',
	'VC_DISC_RECENT' => 'Newest topics',
	'VC_DISC_TREND_7' => 'Trending: 7 days',
	'VC_DISC_TREND_30' => 'Trending: 30 days',
	'VC_DISC_GROWTH' => 'View growth',

	// 3.1.0
	'VC_DISC_LAST' => 'Last activity',
	'VC_DISC_NOTE' => 'Rankings use the board\'s own counters (views, replies and activity), not search engine data.',
	'VC_RELATED_TOPICS' => 'Related topics',
]);
