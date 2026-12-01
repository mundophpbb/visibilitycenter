<?php
namespace mundophpbb\visibilitycenter\service;

class audit
{
	private $db;
	private $config;
	private $template;

	public function __construct($db, $config, $template)
	{
		$this->db = $db;
		$this->config = $config;
		$this->template = $template;
	}

	public function run()
	{
		$this->template->assign_var('VC_AUDIT_RUN', true);
		$ids = (new public_scope($this->db))->forum_ids();
		if ($ids === null)
		{
			$this->template->assign_var('VC_AUDIT_FAILED', true);
			return;
		}
		$where = $ids ? $this->db->sql_in_set('t.forum_id', $ids) : '1 = 0';
		$from = ' FROM ' . TOPICS_TABLE . ' t INNER JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id WHERE ' . $where . ' AND t.topic_visibility = ' . (int) ITEM_APPROVED . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND t.topic_moved_id = 0';
		$result = $this->db->sql_query('SELECT COUNT(*) AS total' . $from);
		$total = (int) $this->db->sql_fetchfield('total');
		$this->db->sql_freeresult($result);
		$result = $this->db->sql_query_limit('SELECT t.topic_id, t.forum_id, t.topic_title, p.post_text' . $from . ' ORDER BY t.topic_id DESC', 500);
		$rows = [];
		$counts = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$title = trim(html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'));
			$key = utf8_strtolower(preg_replace('/\s+/u', ' ', $title));
			$counts[$key] = ($counts[$key] ?? 0) + 1;
			$plain = text_extractor::plain($row['post_text']);
			$rows[] = ['id' => (int) $row['topic_id'], 'forum' => (int) $row['forum_id'], 'title' => $title, 'key' => $key, 'fallback' => $plain === null, 'empty' => $plain === ''];
		}
		$this->db->sql_freeresult($result);
		$short = $duplicate = $fallback = $empty = 0;
		foreach ($rows as $row)
		{
			$is_short = utf8_strlen($row['title']) < 15;
			$is_duplicate = $counts[$row['key']] > 1;
			$short += (int) $is_short;
			$duplicate += (int) $is_duplicate;
			$fallback += (int) $row['fallback'];
			$empty += (int) $row['empty'];
			if ($is_short || $is_duplicate || $row['fallback'] || $row['empty'])
			{
				$this->template->assign_block_vars('vc_findings', ['TITLE' => $row['title'], 'URL' => rtrim(generate_board_url(), '/') . '/viewtopic.' . $GLOBALS['phpEx'] . '?f=' . $row['forum'] . '&t=' . $row['id'], 'SHORT' => $is_short, 'DUPLICATE' => $is_duplicate, 'FALLBACK' => $row['fallback'], 'EMPTY' => $row['empty']]);
			}
		}
		$this->template->assign_vars(['VC_AUDIT_TOTAL' => $total, 'VC_AUDIT_FORUMS' => count($ids), 'VC_AUDIT_SAMPLE' => count($rows), 'VC_AUDIT_SHORT' => $short, 'VC_AUDIT_DUPLICATE' => $duplicate, 'VC_AUDIT_FALLBACK' => $fallback, 'VC_AUDIT_EMPTY' => $empty, 'VC_AUDIT_BOARD_DISABLED' => !empty($this->config['board_disable'])]);
	}
}
