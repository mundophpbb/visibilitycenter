<?php
namespace mundophpbb\visibilitycenter\service;

class batch_audit
{
	private $db;
	private $table;
	private $config;

	public function __construct($db, $table, $config)
	{
		$this->db = $db;
		$this->table = $table;
		$this->config = $config;
	}

	private function scope()
	{
		$ids = (new public_scope($this->db))->forum_ids();
		if ($ids === null || !empty($this->config['board_disable']))
		{
			throw new \RuntimeException('Public scope unavailable');
		}
		return ' FROM ' . TOPICS_TABLE . ' t JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id WHERE ' . ($ids ? $this->db->sql_in_set('t.forum_id', $ids) : '1 = 0') . ' AND t.topic_visibility = ' . (int) ITEM_APPROVED . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND t.topic_moved_id = 0';
	}

	public function start()
	{
		$from = $this->scope();
		$result = $this->db->sql_query('SELECT COUNT(*) AS total, MAX(t.topic_id) AS upper_id' . $from);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		$data = ['created_at' => time(), 'expected' => (int) $row['total'], 'upper_id' => (int) $row['upper_id'], 'finished' => (int) !$row['total']];
		$this->db->sql_query('INSERT INTO ' . $this->table . ' ' . $this->db->sql_build_array('INSERT', $data));
	}

	public function step($id, $cursor)
	{
		$from = $this->scope();
		$result = $this->db->sql_query('SELECT * FROM ' . $this->table . ' WHERE run_id = ' . (int) $id);
		$run = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if (!$run || $run['finished'] || (int) $run['cursor_id'] !== $cursor)
		{
			return;
		}
		$keys = ['scanned', 'short_title', 'empty_post', 'fallback', 'unanswered', 'stale', 'short_content'];
		$data = [];
		foreach ($keys as $key)
		{
			$data[$key] = (int) $run[$key];
		}
		$result = $this->db->sql_query_limit('SELECT t.topic_id, t.topic_title, t.topic_views, t.topic_posts_approved, t.topic_last_post_time, p.post_text' . $from . ' AND t.topic_id > ' . (int) $cursor . ' AND t.topic_id <= ' . (int) $run['upper_id'] . ' ORDER BY t.topic_id ASC', 100);
		$last = $cursor;
		$count = 0;
		while ($row = $this->db->sql_fetchrow($result))
		{
			$last = (int) $row['topic_id'];
			$count++;
			$text = text_extractor::plain($row['post_text']);
			$plain = $text !== null;
			$data['scanned']++;
			$data['short_title'] += (int) (utf8_strlen(trim(html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'))) < 15);
			$data['empty_post'] += (int) ($text === '');
			$data['fallback'] += (int) !$plain;
			$data['unanswered'] += (int) ((int) $row['topic_views'] >= 100 && (int) $row['topic_posts_approved'] === 1);
			$data['stale'] += (int) ((int) $row['topic_views'] >= 100 && (int) $row['topic_last_post_time'] < (int) $run['created_at'] - 180 * 86400);
			$data['short_content'] += (int) ($plain && utf8_strlen($text) < 100);
		}
		$this->db->sql_freeresult($result);
		$data['cursor_id'] = $last;
		$data['finished'] = (int) ($count < 100 || $last >= (int) $run['upper_id']);
		// Compare the original cursor to prevent double counting on repeated or concurrent submissions.
		$this->db->sql_query('UPDATE ' . $this->table . ' SET ' . $this->db->sql_build_array('UPDATE', $data) . ' WHERE run_id = ' . (int) $id . ' AND cursor_id = ' . (int) $cursor . ' AND finished = 0');
	}

	public function report($template, $user)
	{
		$result = $this->db->sql_query_limit('SELECT * FROM ' . $this->table . ' ORDER BY run_id DESC', 20);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$data = array_change_key_case($row, CASE_UPPER);
			$data['DATE'] = $user->format_date((int) $row['created_at']);
			$data['PROGRESS'] = $row['finished'] ? 100 : min(99, (int) floor(100 * $row['scanned'] / max(1, $row['expected'])));
			$template->assign_block_vars('vc_batch_runs', $data);
		}
		$this->db->sql_freeresult($result);
	}

	public function remove($id)
	{
		$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE run_id = ' . (int) $id);
	}
}
