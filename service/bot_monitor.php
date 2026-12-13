<?php
namespace mundophpbb\visibilitycenter\service;

class bot_monitor
{
	private $db;
	private $config;
	private $table;

	public function __construct($db, $config, $prefix)
	{
		$this->db = $db;
		$this->config = $config;
		$this->table = $prefix . 'vc_bot_visits';
	}

	/**
	 * Identify the current visitor as a crawler.
	 *
	 * phpBB bot sessions (ACP > Bots) are always accepted. Guest sessions are accepted when
	 * the user agent matches the extension's own catalogue, so crawlers that phpBB does not
	 * know about (AI crawlers, newer search engines, SEO tools) are also counted.
	 *
	 * @return array|null ['name', 'category', 'bot_id']
	 */
	public function identify($user)
	{
		$agent = isset($user->browser) ? (string) $user->browser : '';
		$is_bot = !empty($user->data['is_bot']);
		if (!$is_bot && (int) $user->data['user_id'] !== ANONYMOUS)
		{
			return null;
		}
		$match = bot_catalog::match($agent, true);
		if ($is_bot)
		{
			$name = $match && $match['category'] !== 'other' ? $match['name'] : bot_catalog::clean_name($user->data['username']);
			$category = $match ? $match['category'] : bot_catalog::category_for_name($user->data['username']);
			return ['name' => $name, 'category' => $category, 'bot_id' => (int) $user->data['user_id']];
		}
		if (!$match)
		{
			return null;
		}
		return ['name' => $match['name'], 'category' => $match['category'], 'bot_id' => 0];
	}

	public function record($user, $forum, $type, $id)
	{
		if (empty($this->config['vc_enabled']) || empty($this->config['vc_bots']) || !empty($this->config['board_disable']) || $id <= 0)
		{
			return;
		}
		$bot = $this->identify($user);
		if (!$bot)
		{
			return;
		}
		$scope = (new public_scope($this->db))->forum_ids();
		if (!$scope || !in_array((int) $forum, $scope, true))
		{
			return;
		}
		// Until migration v330 has run (files replaced without re-enabling), the name columns
		// do not exist: only phpBB bot accounts can be stored, exactly as before 3.3.0.
		$names = !empty($this->config['vc_bots_names']);
		if (!$names && !$bot['bot_id'])
		{
			return;
		}
		$this->cleanup();
		$data = [
			'bot_id' => (int) $bot['bot_id'],
			'visit_time' => time(),
			'page_type' => (int) $type,
			'page_id' => (int) $id,
		];
		if ($names)
		{
			$data['bot_name'] = utf8_substr($bot['name'], 0, 100);
			$data['bot_category'] = $bot['category'];
		}
		$this->db->sql_query('INSERT INTO ' . $this->table . ' ' . $this->db->sql_build_array('INSERT', $data));
	}

	public function cleanup($force = false)
	{
		$now = time();
		if ($force || (empty($this->config['vc_maintenance']) && (int) $this->config['vc_bots_cleanup'] < $now - 3600))
		{
			$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE visit_time < ' . (int) ($now - 30 * 86400));
			$this->config->set('vc_bots_cleanup', $now, false);
		}
	}

	public function clear()
	{
		$this->db->sql_query('DELETE FROM ' . $this->table);
	}

	/**
	 * Display name and category of a stored row. Rows recorded before 3.3.0 have no
	 * name/category and fall back to the phpBB bot account.
	 */
	private function describe(array $row)
	{
		$name = isset($row['bot_name']) ? (string) $row['bot_name'] : '';
		if ($name === '')
		{
			$name = $row['username'] !== null && $row['username'] !== '' ? bot_catalog::clean_name($row['username']) : '#' . (int) $row['bot_id'];
		}
		$category = isset($row['bot_category']) ? (string) $row['bot_category'] : '';
		if (!in_array($category, bot_catalog::CATEGORIES, true))
		{
			$category = bot_catalog::category_for_name($name);
		}
		return [$name, $category];
	}

	public function report($template, $user, $filter = '')
	{
		$this->cleanup();
		$filter = in_array($filter, bot_catalog::CATEGORIES, true) ? $filter : '';
		$cutoff = time() - 30 * 86400;

		if (!empty($this->config['vc_bots_names']))
		{
			$sql = 'SELECT v.bot_id, v.bot_name, v.bot_category, u.username, COUNT(v.visit_id) AS visits, MAX(v.visit_time) AS last_visit
				FROM ' . $this->table . ' v
				LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = v.bot_id
				WHERE v.visit_time >= ' . (int) $cutoff . '
				GROUP BY v.bot_id, v.bot_name, v.bot_category, u.username';
		}
		else
		{
			// Migration v330 not run yet: the name columns do not exist.
			$sql = 'SELECT v.bot_id, u.username, COUNT(v.visit_id) AS visits, MAX(v.visit_time) AS last_visit
				FROM ' . $this->table . ' v
				LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = v.bot_id
				WHERE v.visit_time >= ' . (int) $cutoff . '
				GROUP BY v.bot_id, u.username';
		}
		$result = $this->db->sql_query($sql);
		$bots = [];
		$totals = array_fill_keys(bot_catalog::CATEGORIES, ['visits' => 0, 'bots' => []]);
		while ($row = $this->db->sql_fetchrow($result))
		{
			list($name, $category) = $this->describe($row);
			$key = utf8_strtolower($name);
			if (!isset($bots[$key]))
			{
				$bots[$key] = ['name' => $name, 'category' => $category, 'visits' => 0, 'last' => 0, 'phpbb' => false];
			}
			$bots[$key]['visits'] += (int) $row['visits'];
			$bots[$key]['last'] = max($bots[$key]['last'], (int) $row['last_visit']);
			$bots[$key]['phpbb'] = $bots[$key]['phpbb'] || (int) $row['bot_id'] > 0;
			$totals[$category]['visits'] += (int) $row['visits'];
			$totals[$category]['bots'][$key] = true;
		}
		$this->db->sql_freeresult($result);

		uasort($bots, function ($a, $b) {
			return $b['visits'] <=> $a['visits'] ?: strcasecmp($a['name'], $b['name']);
		});
		$shown = 0;
		foreach ($bots as $bot)
		{
			if ($filter !== '' && $bot['category'] !== $filter)
			{
				continue;
			}
			if (++$shown > 200)
			{
				break;
			}
			$template->assign_block_vars('vc_bots_rows', [
				'NAME' => $bot['name'],
				'CATEGORY' => $bot['category'],
				'PHPBB' => $bot['phpbb'],
				'COUNT' => $bot['visits'],
				'LAST' => $user->format_date($bot['last']),
			]);
		}
		foreach ($totals as $category => $data)
		{
			$template->assign_block_vars('vc_bot_categories', [
				'KEY' => $category,
				'VISITS' => $data['visits'],
				'BOTS' => count($data['bots']),
				'ACTIVE' => $category === $filter,
			]);
		}
		$template->assign_vars([
			'VC_BOTS_FILTER' => $filter,
			'VC_BOTS_TOTAL' => array_sum(array_column($totals, 'visits')),
			'VC_BOTS_DISTINCT' => count($bots),
		]);

		$sql = 'SELECT v.*, u.username FROM ' . $this->table . ' v LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = v.bot_id WHERE v.visit_time >= ' . (int) $cutoff . ' ORDER BY v.visit_id DESC';
		// Legacy rows have no stored category, so the filter is applied in PHP over a bounded window.
		$result = $this->db->sql_query_limit($sql, $filter !== '' ? 2000 : 100);
		$shown = 0;
		while ($row = $this->db->sql_fetchrow($result))
		{
			list($name, $category) = $this->describe($row);
			if ($filter !== '' && $category !== $filter)
			{
				continue;
			}
			$template->assign_block_vars('vc_bot_visits', [
				'NAME' => $name,
				'CATEGORY' => $category,
				'TIME' => $user->format_date((int) $row['visit_time']),
				'TOPIC' => (int) $row['page_type'] === 1,
				'ID' => (int) $row['page_id'],
			]);
			if (++$shown >= 100)
			{
				break;
			}
		}
		$this->db->sql_freeresult($result);
	}
}
