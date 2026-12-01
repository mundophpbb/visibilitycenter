<?php
namespace mundophpbb\visibilitycenter\migrations;

class v240 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v220'];
	}

	public function update_schema()
	{
		return ['add_tables' => [
			$this->table_prefix . 'vc_link_runs' => [
				'COLUMNS' => ['run_id' => ['UINT', null, 'auto_increment'], 'created_at' => ['TIMESTAMP', 0], 'cursor_id' => ['UINT', 0], 'upper_id' => ['UINT', 0], 'scanned' => ['UINT', 0], 'expected' => ['UINT', 0], 'finished' => ['BOOL', 0], 'limited' => ['BOOL', 0]],
				'PRIMARY_KEY' => 'run_id',
			],
			$this->table_prefix . 'vc_link_edges' => [
				'COLUMNS' => ['run_id' => ['UINT', 0], 'source_post' => ['UINT', 0], 'source_topic' => ['UINT', 0], 'target_topic' => ['UINT', 0]],
				'PRIMARY_KEY' => ['run_id', 'source_post', 'target_topic'],
				'KEYS' => ['incoming' => ['INDEX', ['run_id', 'target_topic']], 'outgoing' => ['INDEX', ['run_id', 'source_topic']]],
			],
		]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'vc_link_edges', $this->table_prefix . 'vc_link_runs']];
	}
}
