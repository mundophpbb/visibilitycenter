<?php
/**
 * @copyright (c) Mundo phpBB
 * @license GPL-2.0-only
 * Visibility Center — board FAQ block (faq.php).
 */
if (!defined('IN_PHPBB'))
{
	exit;
}
$lang = array_merge($lang ?? [], [
	'VC_FAQ_BLOCK' => 'Discovering topics',
	'VC_FAQ_DISCOVERY_QUESTION' => 'What is the Discover topics page?',
	'VC_FAQ_DISCOVERY_ANSWER' => 'It is a page that brings together the board’s most active, popular and recent topics. To open it, use the <strong>Discover topics</strong> link in the navigation bar. You can browse all forums at once or filter by a single forum.',
	'VC_FAQ_RANKINGS_QUESTION' => 'How are topics on the Discover topics page chosen?',
	'VC_FAQ_RANKINGS_ANSWER' => 'Rankings use the board’s own counters: views, replies and the date of the last post. <strong>Recently active</strong> lists topics with posts in the last 7 days; <strong>Rediscover older topics</strong> lists well-viewed topics with no new posts for over six months; <strong>Popular topics without replies</strong> lists widely read topics still waiting for an answer. No search engine data is used.',
	'VC_FAQ_TRENDS_QUESTION' => 'What do the Trending sections mean?',
	'VC_FAQ_TRENDS_ANSWER' => 'They list the topics whose view count grew the most over the last 7 or 30 days, based on a daily count. Views are not unique visitors: the same person may be counted more than once.',
	'VC_FAQ_RELATED_QUESTION' => 'How are Related topics chosen?',
	'VC_FAQ_RELATED_ANSWER' => 'Below the posts of some topics you will see a list of <strong>Related topics</strong>. It is built by comparing the words in the topic title with the titles of other recently active topics. Matching is by words, not by subject, so not every suggestion will be about exactly the same thing.',
	'VC_FAQ_PRIVATE_QUESTION' => 'Why don’t some topics I can read appear in these lists?',
	'VC_FAQ_PRIVATE_ANSWER' => 'The Discover topics page and Related topics only show public content, meaning topics any visitor can read without registering. Topics in forums restricted to members, groups or protected by a password never appear in these lists, even for people who can access them.',
	'VC_FAQ_TITLES_QUESTION' => 'How can I help my topic be found?',
	'VC_FAQ_TITLES_ANSWER' => 'Use a clear, descriptive title with the words someone would use to look for the subject. Titles like “Help” or “Question” make related topic suggestions and search engine discovery harder. Explaining the problem in the first post also helps.',
]);
