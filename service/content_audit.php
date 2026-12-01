<?php
namespace mundophpbb\visibilitycenter\service;

class content_audit
{
	private $db;
	private $template;

	public function __construct($db, $template)
	{
		$this->db = $db;
		$this->template = $template;
	}

	public function run($sort, $min_views, $days, $min_chars, $user)
	{
		$this->template->assign_var('VC_CONTENT_RUN', true);
		$ids = (new public_scope($this->db))->forum_ids();
		if ($ids === null)
		{
			$this->template->assign_var('VC_CONTENT_FAILED', true);
			return;
		}
		$counts = ['UNANSWERED' => 0, 'STALE' => 0, 'SHORT' => 0, 'DUPLICATE' => 0];
		$rows = [];
		$hashes = [];
		$cutoff = time() - $days * 86400;
		if ($ids)
		{
			$sql = 'SELECT t.topic_id, t.forum_id, t.topic_title, t.topic_views, t.topic_posts_approved, t.topic_last_post_time, p.post_text
				FROM ' . TOPICS_TABLE . ' t
				JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id
				WHERE ' . $this->db->sql_in_set('t.forum_id', $ids) . '
					AND t.topic_visibility = ' . (int) ITEM_APPROVED . '
					AND p.post_visibility = ' . (int) ITEM_APPROVED . '
					AND t.topic_moved_id = 0
				ORDER BY ' . ($sort === 'recent' ? 't.topic_id DESC' : 't.topic_views DESC, t.topic_id DESC');
			$result = $this->db->sql_query_limit($sql, 500);
			while ($row = $this->db->sql_fetchrow($result))
			{
				// Skip markup-heavy posts rather than estimating their visible length incorrectly.
				$text = text_extractor::plain($row['post_text']);
				$plain = $text !== null;
				$text = (string) $text;
				$length = utf8_strlen($text);
				$hash = $plain && $length >= 100 ? hash('sha256', utf8_strtolower($text)) : '';
				if ($hash !== '')
				{
					$hashes[$hash] = ($hashes[$hash] ?? 0) + 1;
				}
				$row['hash'] = $hash;
				$row['short'] = $plain && $length < $min_chars;
				unset($row['post_text']);
				$rows[] = $row;
			}
			$this->db->sql_freeresult($result);
		}
		foreach ($rows as $row)
		{
			$popular = (int) $row['topic_views'] >= $min_views;
			$flags = ['UNANSWERED' => $popular && (int) $row['topic_posts_approved'] === 1, 'STALE' => $popular && (int) $row['topic_last_post_time'] < $cutoff, 'SHORT' => $row['short'], 'DUPLICATE' => $row['hash'] !== '' && $hashes[$row['hash']] > 1];
			foreach ($flags as $key => $flag)
			{
				$counts[$key] += (int) $flag;
			}
			if (in_array(true, $flags, true))
			{
				$this->template->assign_block_vars('vc_content_rows', array_merge($flags, ['TITLE' => html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'), 'URL' => rtrim(generate_board_url(), '/') . '/viewtopic.' . $GLOBALS['phpEx'] . '?f=' . (int) $row['forum_id'] . '&t=' . (int) $row['topic_id'], 'VIEWS' => (int) $row['topic_views'], 'REPLIES' => max(0, (int) $row['topic_posts_approved'] - 1), 'LAST' => $user->format_date((int) $row['topic_last_post_time'])]));
			}
		}
		$this->template->assign_var('VC_CONTENT_SAMPLE', count($rows));
		foreach ($counts as $key => $count)
		{
			$this->template->assign_var('VC_CONTENT_' . $key, $count);
		}
	}
}
