<?php
namespace mundophpbb\visibilitycenter\service;

class public_scope
{
	private $db;

	/** Request-level cache: guest permissions and the forum tree do not change within one request. */
	private static $cache = null;
	private static $cached = false;

	public function __construct($db)
	{
		$this->db = $db;
	}

	/** Clear the request cache, e.g. after permission changes in long-running processes. */
	public static function reset()
	{
		self::$cache = null;
		self::$cached = false;
	}

	/**
	 * @return int[]|null Guest-readable postable forum IDs, or null when guest data is unavailable
	 */
	public function forum_ids()
	{
		if (self::$cached)
		{
			return self::$cache;
		}
		self::$cache = $this->load();
		self::$cached = true;
		return self::$cache;
	}

	private function load()
	{
		$guest = new \phpbb\auth\auth();
		$data = $guest->obtain_user_data(ANONYMOUS);
		if (!$data)
		{
			return null;
		}
		$guest->acl($data);
		$sql = 'SELECT forum_id, parent_id, forum_password, forum_type FROM ' . FORUMS_TABLE;
		$result = $this->db->sql_query($sql);
		$forums = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$forums[(int) $row['forum_id']] = $row;
		}
		$this->db->sql_freeresult($result);
		$ids = [];
		foreach ($forums as $id => $forum)
		{
			if ((int) $forum['forum_type'] !== FORUM_POST || !$guest->acl_get('f_read', $id))
			{
				continue;
			}
			$current = $id;
			$seen = [];
			while ($current && isset($forums[$current]) && !isset($seen[$current]) && $forums[$current]['forum_password'] === '' && $guest->acl_get('f_list', $current))
			{
				$seen[$current] = true;
				$current = (int) $forums[$current]['parent_id'];
			}
			if (!$current)
			{
				$ids[] = $id;
			}
		}
		return $ids;
	}
}
