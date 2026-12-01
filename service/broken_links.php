<?php
namespace mundophpbb\visibilitycenter\service;

class broken_links
{
	private $db;

	public function __construct($db)
	{
		$this->db = $db;
	}

	public function target($url, $board, $extension)
	{
		$url = html_entity_decode($url, ENT_QUOTES, 'UTF-8');
		$base = parse_url($board);
		if (strpos($url, '//') === 0)
		{
			$url = $base['scheme'] . ':' . $url;
		}
		$parts = parse_url($url);
		if (!$parts || empty($parts['path']) || isset($parts['user']) || isset($parts['pass']))
		{
			return null;
		}
		if (isset($parts['scheme']) || isset($parts['host']))
		{
			if (empty($parts['host']) || empty($parts['scheme']) || strtolower($parts['scheme']) !== strtolower($base['scheme']) || strcasecmp($parts['host'], $base['host']) || ($parts['port'] ?? null) !== ($base['port'] ?? null))
			{
				return null;
			}
		}
		$root = rtrim($base['path'] ?? '', '/') . '/';
		$path = $parts['path'];
		if (strpos($path, './') === 0)
		{
			$path = substr($path, 2);
		}
		if (isset($parts['host']) || strpos($path, '/') === 0)
		{
			if (strpos($path, $root) !== 0) { return null; }
			$path = substr($path, strlen($root));
		}
		$query = [];
		parse_str($parts['query'] ?? '', $query);
		$types = ['viewtopic.' . $extension => ['p' => 'post', 't' => 'topic'], 'viewforum.' . $extension => ['f' => 'forum'], 'download/file.' . $extension => ['id' => 'attachment']];
		foreach ($types[$path] ?? [] as $key => $type)
		{
			if (isset($query[$key]))
			{
				$value = $query[$key];
				if (!is_string($value) || !ctype_digit($value) || (int) $value < 1 || strlen($value) > 10 || (float) $value > 2147483647) { return null; }
				return [$type, (int) $value];
			}
		}
		return null;
	}

	public function scan($template, $cursor, $filter, $board, $extension)
	{
		$ids = (new public_scope($this->db))->forum_ids();
		$template->assign_vars(['VC_BROKEN_RESULT' => true, 'VC_BROKEN_CURSOR' => $cursor, 'VC_BROKEN_FILTER' => $filter]);
		if (!$ids) { return; }
		$sql = 'SELECT p.post_id, p.post_text FROM ' . POSTS_TABLE . ' p JOIN ' . TOPICS_TABLE . ' t ON t.topic_id = p.topic_id AND t.forum_id = p.forum_id WHERE p.post_id > ' . (int) $cursor . ' AND p.post_visibility = ' . ITEM_APPROVED . ' AND t.topic_visibility = ' . ITEM_APPROVED . ' AND t.topic_moved_id = 0 AND ' . $this->db->sql_in_set('p.forum_id', $ids) . ' AND ' . $this->db->sql_in_set('t.forum_id', $ids) . ' ORDER BY p.post_id ASC';
		$result = $this->db->sql_query_limit($sql, 101);
		$posts = [];
		while ($row = $this->db->sql_fetchrow($result)) { $posts[] = $row; }
		$this->db->sql_freeresult($result);
		$more = count($posts) > 100;
		$posts = array_slice($posts, 0, 100);
		$refs = [];
		$targets = [];
		$limited = false;
		foreach ($posts as $post)
		{
			$cursor = (int) $post['post_id'];
			preg_match_all('~(?:https?://|//|(?:\./)?(?:viewtopic|viewforum)\.' . preg_quote($extension, '~') . '\\?|(?:\./)?download/file\.' . preg_quote($extension, '~') . '\\?)[^\s<>"\x27\[\]]+~iu', $post['post_text'], $matches);
			if (count($matches[0]) > 100) { $limited = true; }
			foreach (array_slice($matches[0], 0, 100) as $url)
			{
				$target = $this->target(rtrim($url, '.,);'), $board, $extension);
				if (!$target) { continue; }
				list($type, $id) = $target;
				$targets[$type][$id] = $id;
				$refs[$cursor][$type . ':' . $id] = $target;
			}
		}
		$found = [];
		$tables = ['topic' => [TOPICS_TABLE, 'topic_id', 'topic_moved_id'], 'post' => [POSTS_TABLE, 'post_id', ''], 'forum' => [FORUMS_TABLE, 'forum_id', ''], 'attachment' => [ATTACHMENTS_TABLE, 'attach_id', '']];
		foreach ($targets as $type => $values)
		{
			list($table, $key, $extra) = $tables[$type];
			foreach (array_chunk($values, 200) as $chunk)
			{
				$sql = 'SELECT ' . $key . ($extra ? ', ' . $extra : '') . ' FROM ' . $table . ' WHERE ' . $this->db->sql_in_set($key, $chunk);
				$result = $this->db->sql_query($sql);
				while ($row = $this->db->sql_fetchrow($result)) { $found[$type][(int) $row[$key]] = $extra && (int) $row[$extra] ? 'moved' : 'exists'; }
				$this->db->sql_freeresult($result);
			}
		}
		$count = 0;
		$checked = 0;
		foreach ($refs as $post_id => $links)
		{
			foreach ($links as $target)
			{
				list($type, $id) = $target;
				$checked++;
				$status = $found[$type][$id] ?? 'missing';
				if ($status === 'exists' || ($filter !== 'all' && $filter !== $type)) { continue; }
				$count++;
				if ($count <= 200)
				{
					$template->assign_block_vars('vc_broken_rows', ['SOURCE' => $post_id, 'URL' => rtrim($board, '/') . '/viewtopic.' . $extension . '?p=' . $post_id . '#p' . $post_id, 'TYPE' => 'VC_BROKEN_' . strtoupper($type), 'TARGET' => $id, 'STATUS' => 'VC_BROKEN_' . strtoupper($status)]);
				}
			}
		}
		$template->assign_vars(['VC_BROKEN_CURSOR' => $cursor, 'VC_BROKEN_MORE' => $more, 'VC_BROKEN_POSTS' => count($posts), 'VC_BROKEN_CHECKED' => $checked, 'VC_BROKEN_COUNT' => $count, 'VC_BROKEN_LIMITED' => $limited || $count > 200]);
	}
}
