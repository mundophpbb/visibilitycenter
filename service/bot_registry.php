<?php
namespace mundophpbb\visibilitycenter\service;

/**
 * Compares the extension's crawler catalogue with phpBB's bots table (ACP > General > Spiders/Robots)
 * and, on request, registers the missing crawlers there the same way the core page does.
 * Registered crawlers get phpBB bot sessions: no session IDs in links, bot permissions, and
 * the extension's metadata.
 */
class bot_registry
{
	private $db;
	private $config;
	private $cache;
	private $root;
	private $ext;

	public function __construct($db, $config, $cache, $root, $ext)
	{
		$this->db = $db;
		$this->config = $config;
		$this->cache = $cache;
		$this->root = $root;
		$this->ext = $ext;
	}

	/**
	 * @return string[] bot_agent values currently registered in phpBB
	 */
	private function phpbb_agents()
	{
		$agents = [];
		$result = $this->db->sql_query('SELECT bot_agent FROM ' . BOTS_TABLE);
		while ($row = $this->db->sql_fetchrow($result))
		{
			if ((string) $row['bot_agent'] !== '')
			{
				$agents[] = (string) $row['bot_agent'];
			}
		}
		$this->db->sql_freeresult($result);
		return $agents;
	}

	/**
	 * True when a user agent containing $token would already be detected by one of phpBB's
	 * registered agents (same matching rule as phpbb\session).
	 */
	private function covered($token, array $agents)
	{
		foreach ($agents as $agent)
		{
			// phpBB agents often carry the version slash ("bingbot/"), so test the token with it too.
			$pattern = '#' . str_replace('\*', '.*?', preg_quote($agent, '#')) . '#i';
			if (preg_match($pattern, $token) || preg_match($pattern, $token . '/') || stripos($agent, $token) !== false)
			{
				return true;
			}
		}
		return false;
	}

	/**
	 * @return array[] catalogue entries not yet detected by phpBB: [name, agent, category]
	 */
	public function missing()
	{
		$agents = $this->phpbb_agents();
		$missing = [];
		foreach (bot_catalog::all() as $row)
		{
			if (!$this->covered($row[1], $agents))
			{
				$missing[] = $row;
			}
		}
		return $missing;
	}

	/**
	 * Register the selected catalogue agents as phpBB bots.
	 *
	 * @param string[] $tokens bot_agent tokens chosen in the ACP
	 * @return string[] names of the bots added
	 */
	public function add(array $tokens)
	{
		$tokens = array_map('strval', $tokens);
		$selected = [];
		foreach ($this->missing() as $row)
		{
			if (in_array($row[1], $tokens, true))
			{
				$selected[] = $row;
			}
		}
		if (!$selected)
		{
			return [];
		}

		$sql = 'SELECT group_id, group_colour FROM ' . GROUPS_TABLE . " WHERE group_name = 'BOTS' AND group_type = " . GROUP_SPECIAL;
		$result = $this->db->sql_query($sql);
		$group = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if (!$group)
		{
			throw new \RuntimeException('VC_BOTS_REG_NO_GROUP');
		}
		if (!function_exists('user_add'))
		{
			include $this->root . 'includes/functions_user.' . $this->ext;
		}

		$added = [];
		foreach ($selected as $row)
		{
			$username = $row[0] . ' [Bot]';
			$sql = 'SELECT user_id FROM ' . USERS_TABLE . " WHERE username_clean = '" . $this->db->sql_escape(utf8_clean_string($username)) . "'";
			$result = $this->db->sql_query($sql);
			$exists = (bool) $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			if ($exists)
			{
				continue;
			}
			$user_id = user_add([
				'user_type' => (int) USER_IGNORE,
				'group_id' => (int) $group['group_id'],
				'username' => $username,
				'user_regdate' => time(),
				'user_password' => '',
				'user_colour' => (string) $group['group_colour'],
				'user_email' => '',
				'user_lang' => (string) $this->config['default_lang'],
				'user_style' => (int) $this->config['default_style'],
				'user_allow_massemail' => 0,
			]);
			if (!$user_id)
			{
				continue;
			}
			$this->db->sql_query('INSERT INTO ' . BOTS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
				'bot_active' => 1,
				'bot_name' => $username,
				'user_id' => (int) $user_id,
				'bot_agent' => $row[1],
				'bot_ip' => '',
			]));
			$added[] = $username;
		}
		if ($added)
		{
			$this->cache->destroy('_bots');
		}
		return $added;
	}
}
