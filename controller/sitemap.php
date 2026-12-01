<?php
namespace mundophpbb\visibilitycenter\controller;

use Symfony\Component\HttpFoundation\Response;

class sitemap
{
	private $config;
	private $db;
	private $ext;
	private $integrations;

	public function __construct($config, $db, $ext, $integrations)
	{
		$this->config = $config;
		$this->db = $db;
		$this->ext = $ext;
		$this->integrations = $integrations;
	}

	private function response($body, $status = 200)
	{
		return new Response($body, $status, ['Content-Type' => 'application/xml; charset=UTF-8', 'Cache-Control' => 'no-store, private']);
	}

	private function escape($value)
	{
		return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
	}

	public function index($part = 'index')
	{
		if (empty($this->config['vc_enabled']) || empty($this->config['vc_sitemap']) || !empty($this->config['board_disable']))
		{
			return $this->response('<error/>', 404);
		}
		$ids = (new \mundophpbb\visibilitycenter\service\public_scope($this->db))->forum_ids();
		if ($ids === null)
		{
			return $this->response('<error/>', 503);
		}
		$base = rtrim(generate_board_url(), '/');
		$header = '<?xml version="1.0" encoding="UTF-8"?>';
		$where = $ids ? $this->db->sql_in_set('t.forum_id', $ids) : '1 = 0';
		$from = ' FROM ' . TOPICS_TABLE . ' t INNER JOIN ' . POSTS_TABLE . ' p ON p.post_id = t.topic_first_post_id AND p.topic_id = t.topic_id AND p.forum_id = t.forum_id WHERE ' . $where . ' AND t.topic_visibility = ' . (int) ITEM_APPROVED . ' AND p.post_visibility = ' . (int) ITEM_APPROVED . ' AND t.topic_moved_id = 0';
		if ($part === 'index')
		{
			$sql = 'SELECT COUNT(*) AS total' . $from;
			$result = $this->db->sql_query($sql);
			$total = (int) $this->db->sql_fetchfield('total');
			$this->db->sql_freeresult($result);
			$xml = $header . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
			$pages = min(49998, (int) ceil($total / 1000));
			$parts = ['forums'];
			if (!empty($this->config['vc_integrations']))
			{
				$parts[] = 'extensions';
			}
			foreach (array_merge($parts, $pages ? range(1, $pages) : []) as $page)
			{
				$xml .= '<sitemap><loc>' . $this->escape($base . '/app.' . $this->ext . '/visibility/sitemap/' . $page . '.xml') . '</loc></sitemap>';
			}
			return $this->response($xml . '</sitemapindex>');
		}
		$xml = $header . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
		if ($part === 'extensions')
		{
			if (empty($this->config['vc_integrations']))
			{
				return $this->response('<error/>', 404);
			}
			foreach ($this->integrations->collect($base) as $url)
			{
				$xml .= '<url><loc>' . $this->escape($url) . '</loc></url>';
			}
		}
		else if ($part === 'forums')
		{
			foreach ($ids as $id)
			{
				$xml .= '<url><loc>' . $this->escape($base . '/viewforum.' . $this->ext . '?f=' . $id) . '</loc></url>';
			}
		}
		else
		{
			if (!ctype_digit((string) $part) || (int) $part < 1 || (int) $part > 50000)
			{
				return $this->response('<error/>', 404);
			}
			$sql = 'SELECT t.topic_id, t.forum_id, t.topic_last_post_time' . $from . ' ORDER BY t.topic_id ASC';
			$result = $this->db->sql_query_limit($sql, 1000, ((int) $part - 1) * 1000);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$xml .= '<url><loc>' . $this->escape($base . '/viewtopic.' . $this->ext . '?f=' . (int) $row['forum_id'] . '&t=' . (int) $row['topic_id']) . '</loc>';
				if ((int) $row['topic_last_post_time'] > 0)
				{
					$xml .= '<lastmod>' . gmdate('Y-m-d', (int) $row['topic_last_post_time']) . '</lastmod>';
				}
				$xml .= '</url>';
			}
			$this->db->sql_freeresult($result);
		}
		return $this->response($xml . '</urlset>');
	}
}
