<?php
namespace mundophpbb\visibilitycenter\event;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
class listener implements EventSubscriberInterface
{
	private $config;
	private $template;
	private $auth;
	private $db;
	private $user;
	private $root;
	private $ext;
	private $monitor;
	private $helper;
	private $language;
	private $public_ids;
	public function __construct($config, $template, $auth, $db, $user, $root, $ext, $monitor, $helper, $language)
	{
		$this->config = $config;
		$this->template = $template;
		$this->auth = $auth;
		$this->db = $db;
		$this->user = $user;
		$this->root = $root;
		$this->ext = $ext;
		$this->monitor = $monitor;
		$this->helper = $helper;
		$this->language = $language;
	}
	public static function getSubscribedEvents()
	{
		return ['core.page_header' => 'navigation', 'core.viewtopic_modify_page_title' => 'topic', 'core.viewforum_modify_page_title' => 'forum'];
	}
	public function navigation()
	{
		if ($this->config['vc_enabled'] && $this->config['vc_discovery'] && !$this->config['board_disable'])
		{
			$this->language->add_lang('discovery', 'mundophpbb/visibilitycenter');
			$this->template->assign_var('U_VC_DISCOVERY', $this->helper->route('mundophpbb_visibilitycenter_discovery'));
		}
	}
	/**
	 * Metadata is emitted for guests and recognised phpBB bot sessions (search engine crawlers).
	 * Content is still restricted to forums readable by the anonymous user, so bots never
	 * receive metadata for content a guest could not see.
	 */
	private function viewer_eligible()
	{
		return (int) $this->user->data['user_id'] === ANONYMOUS || !empty($this->user->data['is_bot']);
	}
	private function allowed($forum)
	{
		return !empty($this->config['vc_enabled']) && empty($this->config['board_disable']) && $this->viewer_eligible() && $forum > 0 && $this->auth->acl_get('f_read', $forum) && $this->auth->acl_get('f_list', $forum) && in_array((int) $forum, $this->public_ids(), true);
	}
	private function public_ids()
	{
		if ($this->public_ids === null)
		{
			$this->public_ids = (new \mundophpbb\visibilitycenter\service\public_scope($this->db))->forum_ids() ?? [];
		}
		return $this->public_ids;
	}
	private function plain($value)
	{
		$value = preg_replace('#<[^>]*>#u', ' ', $value);
		$value = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
		$value = strip_tags($value);
		$value = preg_replace('/\s+/u', ' ', $value);
		return trim((string) $value);
	}
	private function emit($title, $description, $path, $start, $type = 'website')
	{
		$description = $this->plain($description);
		if (utf8_strlen($description) > 160)
		{
			$description = utf8_substr($description, 0, 157) . '...';
		}
		$url = rtrim(generate_board_url(), '/') . '/' . $path . ($start > 0 ? '&start=' . (int) $start : '');
		$this->template->assign_vars([
			'VC_META_DESCRIPTION' => !empty($this->config['vc_description']) ? $description : '',
			'VC_META_OG' => !empty($this->config['vc_og']),
			'VC_META_CANONICAL' => !empty($this->config['vc_canonical']),
			'VC_META_TITLE' => $this->plain($title),
			'VC_META_SUMMARY' => $description,
			'VC_META_URL' => $url,
			'VC_META_TYPE' => $type,
			'VC_META_SITE' => $this->plain((string) $this->config['sitename']),
		]);
	}
	public function forum($event)
	{
		$data = $event['forum_data'];
		$id = (int) $event['forum_id'];
		if ((int) $data['forum_type'] === FORUM_POST && $this->auth->acl_get('f_read', $id))
		{
			$this->monitor->record($this->user, $id, 0, $id);
		}
		if (!$this->allowed($id) || !isset($data['forum_password']) || $data['forum_password'] !== '' || (int) $data['forum_type'] !== FORUM_POST)
		{
			return;
		}
		$this->emit($event['page_title'], $data['forum_desc'], 'viewforum.' . $this->ext . '?f=' . $id, $event['start']);
	}
	public function topic($event)
	{
		$data = $event['topic_data'];
		$id = (int) $event['forum_id'];
		if ((int) $data['topic_visibility'] === ITEM_APPROVED && (int) $data['forum_id'] === $id && empty($data['topic_moved_id']) && $this->auth->acl_get('f_read', $id))
		{
			$this->monitor->record($this->user, $id, 1, (int) $data['topic_id']);
		}
		if (!empty($this->config['vc_enabled']) && !empty($this->config['vc_related']) && empty($this->config['board_disable']) && (int) $data['topic_visibility'] === ITEM_APPROVED && (int) $data['forum_id'] === $id && empty($data['topic_moved_id']) && $this->auth->acl_get('f_read', $id))
		{
			$ids = $this->public_ids();
			$related = new \mundophpbb\visibilitycenter\service\related($this->db);
			$rows = $related->candidates($ids, $id, (int) $data['topic_id'], $data['topic_title'], max(1, min(10, (int) $this->config['vc_related_limit'])), $this->auth);
			if ($rows)
			{
				$this->language->add_lang('discovery', 'mundophpbb/visibilitycenter');
				$related->assign($this->template, $rows);
				$this->template->assign_var('VC_RELATED_CSS', true);
			}
		}
		if (!$this->allowed($id) || !isset($data['forum_password']) || $data['forum_password'] !== '' || (int) $data['topic_visibility'] !== ITEM_APPROVED || (int) $data['forum_id'] !== $id || !empty($data['topic_moved_id']))
		{
			return;
		}
		if (empty($this->config['vc_description']) && empty($this->config['vc_og']) && empty($this->config['vc_canonical']) && empty($this->config['vc_schema']))
		{
			return;
		}
		$sql = 'SELECT post_text FROM ' . POSTS_TABLE . ' WHERE post_id = ' . (int) $data['topic_first_post_id'] . ' AND topic_id = ' . (int) $data['topic_id'] . ' AND forum_id = ' . (int) $id . ' AND post_visibility = ' . (int) ITEM_APPROVED;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if (!$row)
		{
			return;
		}
		// Convert plain or safely formatted posts; otherwise use the public topic title as a conservative fallback.
		$text = \mundophpbb\visibilitycenter\service\text_extractor::plain($row['post_text']);
		if ($text === null || $text === '')
		{
			$text = $data['topic_title'];
		}
		if (!empty($this->config['vc_schema']) && (int) $event['start'] === 0)
		{
			$this->schema($data, $event['post_list'], $id);
		}
		$this->emit($event['page_title'], $text, 'viewtopic.' . $this->ext . '?f=' . $id . '&t=' . (int) $data['topic_id'], $event['start'], 'article');
	}
	private function schema($topic, $post_list, $forum_id)
	{
		$ids = array_values(array_unique(array_map('intval', (array) $post_list)));
		$first = (int) $topic['topic_first_post_id'];
		if (!$ids || !in_array($first, $ids, true) || count($ids) > 200)
		{
			return;
		}
		$sql = 'SELECT p.post_id, p.post_text, p.post_time, p.post_username, p.poster_id, u.username
			FROM ' . POSTS_TABLE . ' p
			LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = p.poster_id
			WHERE p.topic_id = ' . (int) $topic['topic_id'] . '
			AND p.forum_id = ' . (int) $forum_id . '
			AND p.post_visibility = ' . (int) ITEM_APPROVED . '
			AND ' . $this->db->sql_in_set('p.post_id', $ids);
		$result = $this->db->sql_query($sql);
		$posts = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			// Skip formatted content that cannot be converted safely (quotes, hidden or custom BBCodes).
			$text = \mundophpbb\visibilitycenter\service\text_extractor::plain($row['post_text']);
			if ($text === null)
			{
				continue;
			}
			$name = $this->plain((int) $row['poster_id'] === ANONYMOUS && $row['post_username'] !== '' ? $row['post_username'] : (string) $row['username']);
			if ($text === '' || $name === '' || (int) $row['post_time'] <= 0)
			{
				continue;
			}
			$posts[(int) $row['post_id']] = [
				'@type' => 'Comment',
				'author' => ['@type' => 'Person', 'name' => $name],
				'datePublished' => gmdate('c', (int) $row['post_time']),
				'text' => $text,
			];
		}
		$this->db->sql_freeresult($result);
		if (!isset($posts[$first]))
		{
			return;
		}
		$url = rtrim(generate_board_url(), '/') . '/viewtopic.' . $this->ext . '?f=' . (int) $forum_id . '&t=' . (int) $topic['topic_id'];
		$schema = $posts[$first];
		$schema['@context'] = 'https://schema.org';
		$schema['@type'] = 'DiscussionForumPosting';
		$schema['headline'] = $this->plain($topic['topic_title']);
		$schema['url'] = $url;
		$schema['interactionStatistic'] = [
			['@type' => 'InteractionCounter', 'interactionType' => 'https://schema.org/CommentAction', 'userInteractionCount' => max(0, (int) ($topic['topic_posts_approved'] ?? 1) - 1)],
			['@type' => 'InteractionCounter', 'interactionType' => 'https://schema.org/ViewAction', 'userInteractionCount' => max(0, (int) ($topic['topic_views'] ?? 0))],
		];
		foreach ($ids as $id)
		{
			if ($id !== $first && isset($posts[$id]))
			{
				$posts[$id]['url'] = $url . '&p=' . $id . '#p' . $id;
				$schema['comment'][] = $posts[$id];
			}
		}
		$json = json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
		if ($json !== false)
		{
			$this->template->assign_var('VC_SCHEMA_JSON', $json);
		}
	}

}
