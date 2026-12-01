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

	public function record($user, $forum, $type, $id)
	{
		if (empty($this->config['vc_enabled']) || empty($this->config['vc_bots']) || !empty($this->config['board_disable']) || empty($user->data['is_bot']) || $id <= 0)
		{
			return;
		}
		$scope = (new public_scope($this->db))->forum_ids();
		if (!$scope || !in_array((int) $forum, $scope, true))
		{
			return;
		}
		$this->cleanup();
		$this->db->sql_query('INSERT INTO ' . $this->table . ' ' . $this->db->sql_build_array('INSERT', [
			'bot_id' => (int) $user->data['user_id'],
			'visit_time' => time(),
			'page_type' => (int) $type,
			'page_id' => (int) $id,
		]));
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

	public function report($template, $user)
	{
		$this->cleanup();
		$cutoff = time() - 30 * 86400;
		$sql = 'SELECT v.bot_id, u.username, COUNT(v.visit_id) AS visits, MAX(v.visit_time) AS last_visit FROM ' . $this->table . ' v LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = v.bot_id WHERE v.visit_time >= ' . (int) $cutoff . ' GROUP BY v.bot_id, u.username ORDER BY visits DESC';
		$result = $this->db->sql_query_limit($sql, 100);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$template->assign_block_vars('vc_bots_rows', ['NAME' => $row['username'] ?: '#' . (int) $row['bot_id'], 'COUNT' => (int) $row['visits'], 'LAST' => $user->format_date((int) $row['last_visit'])]);
		}
		$this->db->sql_freeresult($result);
		$sql = 'SELECT v.*, u.username FROM ' . $this->table . ' v LEFT JOIN ' . USERS_TABLE . ' u ON u.user_id = v.bot_id WHERE v.visit_time >= ' . (int) $cutoff . ' ORDER BY v.visit_id DESC';
		$result = $this->db->sql_query_limit($sql, 100);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$template->assign_block_vars('vc_bot_visits', ['NAME' => $row['username'] ?: '#' . (int) $row['bot_id'], 'TIME' => $user->format_date((int) $row['visit_time']), 'TOPIC' => (int) $row['page_type'] === 1, 'ID' => (int) $row['page_id']]);
		}
		$this->db->sql_freeresult($result);
	}
}
