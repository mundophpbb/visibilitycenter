<?php
namespace mundophpbb\visibilitycenter\service;

class link_map
{
	private $db;
	private $runs;
	private $edges;
	private $ids;

	public function __construct($db, $prefix)
	{
		$this->db = $db;
		$this->runs = $prefix . 'vc_link_runs';
		$this->edges = $prefix . 'vc_link_edges';
		$this->ids = (new public_scope($db))->forum_ids();
	}

	private function eligible($alias)
	{
		return $alias . '.topic_visibility = ' . (int) ITEM_APPROVED . ' AND ' . $alias . '.topic_moved_id = 0 AND ' . ($this->ids ? $this->db->sql_in_set($alias . '.forum_id', $this->ids) : '1 = 0');
	}

	private function posts()
	{
		return ' FROM ' . POSTS_TABLE . ' p JOIN ' . TOPICS_TABLE . ' t ON t.topic_id = p.topic_id AND t.forum_id = p.forum_id WHERE p.post_visibility = ' . (int) ITEM_APPROVED . ' AND ' . $this->eligible('t');
	}

	private function rows($sql, $limit = 0)
	{
		$result = $limit ? $this->db->sql_query_limit($sql, $limit) : $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result)) { $rows[] = $row; }
		$this->db->sql_freeresult($result);
		return $rows;
	}

	public function latest()
	{
		return $this->rows('SELECT * FROM ' . $this->runs . ' ORDER BY run_id DESC', 1)[0] ?? null;
	}

	public function start()
	{
		if ($this->ids === null || $this->latest()) { return; }
		$row = $this->rows('SELECT COUNT(*) AS total, MAX(p.post_id) AS upper_id' . $this->posts())[0];
		$data = ['created_at' => time(), 'expected' => (int) $row['total'], 'upper_id' => (int) $row['upper_id'], 'finished' => (int) !$row['total']];
		$this->db->sql_query('INSERT INTO ' . $this->runs . ' ' . $this->db->sql_build_array('INSERT', $data));
	}

	public function step($id, $cursor, $board, $extension)
	{
		$run = $this->latest();
		if ($this->ids === null || !$run || (int) $run['run_id'] !== $id || (int) $run['cursor_id'] !== $cursor || $run['finished']) { return; }
		$posts = $this->rows('SELECT p.post_id, p.topic_id, p.post_text' . $this->posts() . ' AND p.post_id > ' . (int) $cursor . ' AND p.post_id <= ' . (int) $run['upper_id'] . ' ORDER BY p.post_id ASC', 100);
		$parser = new broken_links($this->db);
		$refs = $targets = [];
		$last = $cursor;
		$limited = (int) $run['limited'];
		foreach ($posts as $post)
		{
			$last = (int) $post['post_id'];
			preg_match_all('~(?:https?://|//|(?:\\./)?viewtopic\\.' . preg_quote($extension, '~') . '\\?)[^\\s<>"\\x27\\[\\]]+~iu', $post['post_text'], $matches);
			if (count($matches[0]) > 100) { $limited = 1; }
			foreach (array_slice($matches[0], 0, 100) as $url)
			{
				$target = $parser->target(rtrim($url, '.,);'), $board, $extension);
				if (!$target || !in_array($target[0], ['topic', 'post'], true)) { continue; }
				$targets[$target[0]][$target[1]] = $target[1];
				$refs[$last][$target[0] . ':' . $target[1]] = $target;
			}
		}
		$resolved = [];
		foreach ($targets as $type => $values)
		{
			foreach (array_chunk($values, 200) as $chunk)
			{
				$sql = $type === 'post' ? 'SELECT p.post_id AS ref_id, p.topic_id' . $this->posts() . ' AND ' . $this->db->sql_in_set('p.post_id', $chunk) : 'SELECT t.topic_id AS ref_id, t.topic_id FROM ' . TOPICS_TABLE . ' t WHERE ' . $this->eligible('t') . ' AND ' . $this->db->sql_in_set('t.topic_id', $chunk);
				foreach ($this->rows($sql) as $row) { $resolved[$type][(int) $row['ref_id']] = (int) $row['topic_id']; }
			}
		}
		$edges = [];
		foreach ($posts as $post)
		{
			foreach ($refs[(int) $post['post_id']] ?? [] as $ref)
			{
				$target = $resolved[$ref[0]][$ref[1]] ?? 0;
				if ($target && $target !== (int) $post['topic_id']) { $edges[$post['post_id'] . ':' . $target] = ['run_id' => $id, 'source_post' => (int) $post['post_id'], 'source_topic' => (int) $post['topic_id'], 'target_topic' => $target]; }
			}
		}
		$data = ['cursor_id' => $last, 'scanned' => (int) $run['scanned'] + count($posts), 'finished' => (int) (count($posts) < 100 || $last >= (int) $run['upper_id']), 'limited' => $limited];
		$this->db->sql_transaction('begin');
		$this->db->sql_query('UPDATE ' . $this->runs . ' SET ' . $this->db->sql_build_array('UPDATE', $data) . ' WHERE run_id = ' . (int) $id . ' AND cursor_id = ' . (int) $cursor . ' AND finished = 0');
		if ($this->db->sql_affectedrows() && $edges) { foreach (array_chunk(array_values($edges), 200) as $chunk) { $this->db->sql_multi_insert($this->edges, $chunk); } }
		$this->db->sql_transaction('commit');
	}

	public function remove($id)
	{
		$this->db->sql_transaction('begin');
		$this->db->sql_query('DELETE FROM ' . $this->runs . ' WHERE run_id = ' . (int) $id);
		$this->db->sql_query('DELETE FROM ' . $this->edges . ' WHERE run_id = ' . (int) $id);
		$this->db->sql_transaction('commit');
	}

	public function report($template, $filter, $after, $board, $extension)
	{
		$run = $this->latest();
		if (!$run || $this->ids === null) { return; }
		$template->assign_vars(['VC_MAP_RUN' => true, 'VC_MAP_ID' => (int) $run['run_id'], 'VC_MAP_CURSOR' => (int) $run['cursor_id'], 'VC_MAP_SCANNED' => (int) $run['scanned'], 'VC_MAP_EXPECTED' => (int) $run['expected'], 'VC_MAP_DONE' => (bool) $run['finished'], 'VC_MAP_LIMITED' => (bool) $run['limited'], 'VC_MAP_PROGRESS' => $run['finished'] ? 100 : min(99, (int) floor(100 * $run['scanned'] / max(1, $run['expected'])))]);
		if (!$run['finished']) { return; }
		$id = (int) $run['run_id'];
		$edge_scope = ' FROM ' . $this->edges . ' e JOIN ' . POSTS_TABLE . ' p ON p.post_id = e.source_post AND p.topic_id = e.source_topic JOIN ' . TOPICS_TABLE . ' s ON s.topic_id = e.source_topic AND s.forum_id = p.forum_id JOIN ' . TOPICS_TABLE . ' d ON d.topic_id = e.target_topic WHERE e.run_id = ' . (int) $id . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND ' . $this->eligible('s') . ' AND ' . $this->eligible('d');
		$incoming = '(SELECT COUNT(DISTINCT e.source_topic)' . $edge_scope . ' AND e.target_topic = t.topic_id)';
		$outgoing = '(SELECT COUNT(DISTINCT e.target_topic)' . $edge_scope . ' AND e.source_topic = t.topic_id)';
		$sql = 'SELECT t.topic_id, t.topic_title, ' . $incoming . ' AS incoming, ' . $outgoing . ' AS outgoing FROM ' . TOPICS_TABLE . ' t WHERE ' . $this->eligible('t') . ' AND t.topic_id > ' . (int) $after;
		if ($filter === 'orphan') { $sql .= ' AND ' . $incoming . ' = 0'; }
		$rows = $this->rows($sql . ' ORDER BY t.topic_id ASC', 51);
		foreach (array_slice($rows, 0, 50) as $row)
		{
			$after = (int) $row['topic_id'];
			$template->assign_block_vars('vc_map_rows', ['ID' => $after, 'TITLE' => html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'), 'INCOMING' => (int) $row['incoming'], 'OUTGOING' => (int) $row['outgoing'], 'URL' => rtrim($board, '/') . '/viewtopic.' . $extension . '?t=' . $after]);
		}
		$template->assign_vars(['VC_MAP_MORE' => count($rows) > 50, 'VC_MAP_AFTER' => $after, 'VC_MAP_FILTER' => $filter]);
	}
}
