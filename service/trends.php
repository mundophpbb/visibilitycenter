<?php
namespace mundophpbb\visibilitycenter\service;

class trends
{
	private $db, $config, $table;

	public function __construct($db, $config, $prefix)
	{
		$this->db = $db;
		$this->config = $config;
		$this->table = $prefix . 'vc_view_history';
	}

	public function day()
	{
		return (int) floor(time() / 86400);
	}

	private function scope($ids)
	{
		return ($ids ? $this->db->sql_in_set('t.forum_id', $ids) : '1 = 0') . ' AND t.topic_visibility = ' . (int) ITEM_APPROVED . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND t.topic_moved_id = 0';
	}

	private function source()
	{
		return TOPICS_TABLE . ' t JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id';
	}

	public function collect()
	{
		if (!$this->config['vc_trends'] || !$this->config['vc_enabled'] || $this->config['board_disable'])
		{
			return;
		}
		$ids = (new public_scope($this->db))->forum_ids();
		if ($ids === null)
		{
			return;
		}
		$day = $this->day();
		if ((int) $this->config['vc_trends_day'] !== $day)
		{
			$this->config->set('vc_trends_cursor', 0, false);
			$this->config->set('vc_trends_done', 0, false);
			$this->config->set('vc_trends_day', $day, false);
		}
		if ($this->config['vc_trends_done'])
		{
			return;
		}
		$cursor = (int) $this->config['vc_trends_cursor'];
		$sql = 'SELECT t.topic_id, t.topic_views FROM ' . $this->source() . ' WHERE ' . $this->scope($ids) . ' AND t.topic_id > ' . (int) $cursor . ' ORDER BY t.topic_id ASC';
		$result = $this->db->sql_query_limit($sql, 500);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$cursor = (int) $row['topic_id'];
			$rows[] = ['sample_day' => $day, 'topic_id' => $cursor, 'views' => (int) $row['topic_views']];
		}
		$this->db->sql_freeresult($result);
		$this->db->sql_transaction('begin');
		if ($rows)
		{
			$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE sample_day = ' . (int) $day . ' AND ' . $this->db->sql_in_set('topic_id', array_column($rows, 'topic_id')));
			$this->db->sql_multi_insert($this->table, $rows);
		}
		$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE sample_day < ' . (int) ($day - max(31, min(365, (int) $this->config['vc_trends_retention'])) + 1));
		$this->db->sql_transaction('commit');
		$this->config->set('vc_trends_cursor', $cursor, false);
		$this->config->set('vc_trends_last', time(), false);
		$this->config->set('vc_trends_done', count($rows) < 500 ? 1 : 0, false);
	}

	public function ranking($ids, $days, $limit)
	{
		if (!$ids || !$this->config['vc_trends'] || $this->config['board_disable'])
		{
			return [];
		}
		$days = $days === 30 ? 30 : 7;
		$end = $this->day() - 1;
		$start = $end - $days;
		$sql = 'SELECT t.topic_id, t.forum_id, t.topic_title, t.topic_views, t.topic_posts_approved, t.topic_last_post_time, (b.views - a.views) AS growth FROM ' . $this->source() . ' JOIN ' . $this->table . ' a ON a.topic_id = t.topic_id AND a.sample_day = ' . (int) $start . ' JOIN ' . $this->table . ' b ON b.topic_id = t.topic_id AND b.sample_day = ' . (int) $end . ' WHERE ' . $this->scope($ids) . ' AND b.views > a.views ORDER BY growth DESC, t.topic_id ASC';
		$result = $this->db->sql_query_limit($sql, max(1, min(100, (int) $limit)));
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);
		return $rows;
	}
}
