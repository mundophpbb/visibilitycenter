<?php
namespace mundophpbb\visibilitycenter\service;

class related
{
	private $db;
	public function __construct($db)
	{
		$this->db = $db;
	}
	public static function tokens($title)
	{
		$words = preg_split('/[^\p{L}\p{N}]+/u', utf8_strtolower(html_entity_decode($title, ENT_QUOTES, 'UTF-8')), -1, PREG_SPLIT_NO_EMPTY);
		return array_values(array_unique(array_filter($words ?: [], function ($word) {
			return utf8_strlen($word) >= 4 && !in_array($word, ['para', 'como', 'sobre', 'with', 'from', 'this', 'that', 'have', 'what', 'quando', 'forum', 'phpbb'], true);
		})));
	}
	public function candidates($ids, $forum, $topic, $title, $limit, $auth = null)
	{
		if (!$ids || !in_array((int) $forum, $ids, true))
		{
			return [];
		}
		$words = self::tokens($title);
		if (!$words)
		{
			return [];
		}
		$sql = 'SELECT topic_id, forum_id, topic_title FROM ' . TOPICS_TABLE . '
			WHERE ' . $this->db->sql_in_set('forum_id', $ids) . '
			AND topic_visibility = ' . (int) ITEM_APPROVED . '
			AND topic_moved_id = 0 AND topic_id <> ' . (int) $topic . '
			ORDER BY topic_last_post_time DESC, topic_id DESC';
		$result = $this->db->sql_query_limit($sql, 500);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			if ($auth && (!$auth->acl_get('f_read', (int) $row['forum_id']) || !$auth->acl_get('f_list', (int) $row['forum_id'])))
			{
				continue;
			}
			$other = self::tokens($row['topic_title']);
			$common = count(array_intersect($words, $other));
			if ($common)
			{
				$row['score'] = $common / count(array_unique(array_merge($words, $other)));
				$rows[] = $row;
			}
		}
		$this->db->sql_freeresult($result);
		usort($rows, function ($a, $b) { return ($b['score'] <=> $a['score']) ?: ((int) $b['topic_id'] <=> (int) $a['topic_id']); });
		return array_slice($rows, 0, $limit);
	}
	public function report($template, $topic, $limit)
	{
		$template->assign_var('VC_LINK_RUN', true);
		$ids = (new public_scope($this->db))->forum_ids();
		if (!$ids || !$topic)
		{
			return;
		}
		$sql = 'SELECT topic_id, forum_id, topic_title FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic . ' AND topic_visibility = ' . (int) ITEM_APPROVED . ' AND topic_moved_id = 0 AND ' . $this->db->sql_in_set('forum_id', $ids);
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if (!$row)
		{
			return;
		}
		$template->assign_var('VC_LINK_FOUND', true);
		$this->assign($template, $this->candidates($ids, $row['forum_id'], $topic, $row['topic_title'], $limit));
	}
	public function assign($template, $rows)
	{
		foreach ($rows as $row)
		{
			$template->assign_block_vars('vc_related', ['TITLE' => html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'), 'FORUM_ID' => (int) $row['forum_id'], 'URL' => rtrim(generate_board_url(), '/') . '/viewtopic.' . $GLOBALS['phpEx'] . '?f=' . (int) $row['forum_id'] . '&t=' . (int) $row['topic_id']]);
		}
	}
}
