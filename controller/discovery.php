<?php
namespace mundophpbb\visibilitycenter\controller;

use Symfony\Component\HttpFoundation\Response;

class discovery
{
	private $config, $db, $auth, $request, $template, $helper, $language, $user, $root, $ext, $trends;

	public function __construct($config, $db, $auth, $request, $template, $helper, $language, $user, $root, $ext, $trends)
	{
		$this->config = $config;
		$this->db = $db;
		$this->auth = $auth;
		$this->request = $request;
		$this->template = $template;
		$this->helper = $helper;
		$this->language = $language;
		$this->user = $user;
		$this->root = $root;
		$this->ext = $ext;
		$this->trends = $trends;
	}

	public function index()
	{
		if (!$this->config['vc_enabled'] || !$this->config['vc_discovery'] || $this->config['board_disable'])
		{
			return new Response('', 404, ['Cache-Control' => 'no-store']);
		}
		$this->language->add_lang('discovery', 'mundophpbb/visibilitycenter');
		$ids = (new \mundophpbb\visibilitycenter\service\public_scope($this->db))->forum_ids();
		if ($ids === null)
		{
			return new Response('', 503, ['Cache-Control' => 'no-store']);
		}
		$ids = array_values(array_filter($ids, function ($id) { return $this->auth->acl_get('f_read', $id) && $this->auth->acl_get('f_list', $id); }));
		$selected = $this->request->variable('f', 0);
		if ($selected && !in_array($selected, $ids, true))
		{
			return new Response('', 404, ['Cache-Control' => 'no-store']);
		}
		$url = $this->helper->route('mundophpbb_visibilitycenter_discovery');
		$this->template->assign_vars(['U_VC_ALL' => $url, 'VC_FILTERED' => (bool) $selected]);
		$this->template->assign_block_vars('navlinks', ['FORUM_NAME' => $this->language->lang('VC_DISC_TITLE'), 'BREADCRUMB_NAME' => $this->language->lang('VC_DISC_TITLE'), 'U_VIEW_FORUM' => $url, 'U_BREADCRUMB' => $url]);
		if ($ids)
		{
			$sql = 'SELECT forum_id, forum_name FROM ' . FORUMS_TABLE . ' WHERE ' . $this->db->sql_in_set('forum_id', $ids) . ' ORDER BY left_id';
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$name = html_entity_decode($row['forum_name'], ENT_QUOTES, 'UTF-8');
				if ($selected === (int) $row['forum_id'])
				{
					$this->template->assign_var('VC_FORUM_NAME', $name);
				}
				$this->template->assign_block_vars('vc_forums', ['NAME' => $name, 'URL' => $this->helper->route('mundophpbb_visibilitycenter_discovery', ['f' => (int) $row['forum_id']]), 'SELECTED' => $selected === (int) $row['forum_id']]);
			}
			$this->db->sql_freeresult($result);
		}
		$where = $ids ? $this->db->sql_in_set('t.forum_id', $selected ? [$selected] : $ids) : '1 = 0';
		$base = ' FROM ' . TOPICS_TABLE . ' t INNER JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id WHERE ' . $where . ' AND t.topic_visibility = ' . (int) ITEM_APPROVED . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND t.topic_moved_id = 0';
		$now = time();
		$icons = ['active' => 'fa-bolt', 'popular' => 'fa-fire', 'discussed' => 'fa-comments', 'rediscover' => 'fa-history', 'unanswered' => 'fa-question-circle', 'recent' => 'fa-clock-o', 'trend_7' => 'fa-line-chart', 'trend_30' => 'fa-area-chart'];
		$sections = [
			'active' => [' AND t.topic_last_post_time >= ' . (int) ($now - 7 * 86400), 't.topic_last_post_time DESC'],
			'popular' => ['', 't.topic_views DESC'],
			'discussed' => [' AND t.topic_posts_approved > 1', 't.topic_posts_approved DESC'],
			'rediscover' => [' AND t.topic_last_post_time < ' . (int) ($now - 180 * 86400) . ' AND t.topic_views >= 100', 't.topic_views DESC'],
			'unanswered' => [' AND t.topic_posts_approved = 1 AND t.topic_views >= 100', 't.topic_views DESC'],
			'recent' => ['', 't.topic_time DESC'],
		];
		foreach ($sections as $key => $criteria)
		{
			if (!$this->config['vc_discovery_' . $key])
			{
				continue;
			}
			$this->template->assign_block_vars('vc_sections', ['KEY' => $key, 'ICON' => $icons[$key], 'TITLE' => $this->language->lang('VC_DISC_' . strtoupper($key))]);
			$sql = 'SELECT t.topic_id, t.forum_id, t.topic_title, t.topic_views, t.topic_posts_approved, t.topic_last_post_time' . $base . $criteria[0] . ' ORDER BY ' . $criteria[1] . ', t.topic_id DESC';
			$result = $this->db->sql_query_limit($sql, max(1, min(20, (int) $this->config['vc_discovery_limit'])));
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->template->assign_block_vars('vc_sections.topics', $this->topic_row($row));
			}
			$this->db->sql_freeresult($result);
		}
		if ($this->config['vc_trends_public'] && $this->config['vc_trends'])
		{
			foreach ([7, 30] as $days)
			{
				$this->template->assign_block_vars('vc_sections', ['KEY' => 'trend_' . $days, 'ICON' => $icons['trend_' . $days], 'TITLE' => $this->language->lang('VC_DISC_TREND_' . $days)]);
				foreach ($this->trends->ranking($selected ? [$selected] : $ids, $days, (int) $this->config['vc_discovery_limit']) as $row)
				{
					$this->template->assign_block_vars('vc_sections.topics', $this->topic_row($row) + ['GROWTH' => (int) $row['growth']]);
				}
			}
		}
		$this->template->assign_var('VC_DISC_LIMIT', max(1, min(20, (int) $this->config['vc_discovery_limit'])));
		$response = $this->helper->render('@mundophpbb_visibilitycenter/discovery.html', $this->language->lang('VC_DISC_TITLE'));
		$response->headers->set('Cache-Control', 'private, no-store');
		return $response;
	}

	/** Template data for one topic row. Stored titles are HTML-escaped by phpBB; decode once so the template escapes exactly once. */
	private function topic_row(array $row)
	{
		$last = (int) $row['topic_last_post_time'];
		return [
			'TITLE' => html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'),
			'URL' => append_sid($this->root . 'viewtopic.' . $this->ext, 'f=' . (int) $row['forum_id'] . '&amp;t=' . (int) $row['topic_id']),
			'VIEWS' => (int) $row['topic_views'],
			'REPLIES' => max(0, (int) $row['topic_posts_approved'] - 1),
			'LAST' => $this->user->format_date($last),
			'LAST_ISO' => gmdate('c', $last),
		];
	}
}
