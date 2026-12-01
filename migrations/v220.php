<?php
namespace mundophpbb\visibilitycenter\migrations;

class v220 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v210'];
	}

	public function update_schema()
	{
		return ['add_tables' => [$this->table_prefix . 'vc_audit_runs' => [
			'COLUMNS' => [
				'run_id' => ['UINT', null, 'auto_increment'],
				'created_at' => ['TIMESTAMP', 0],
				'cursor_id' => ['UINT', 0],
				'upper_id' => ['UINT', 0],
				'expected' => ['UINT', 0],
				'scanned' => ['UINT', 0],
				'short_title' => ['UINT', 0],
				'empty_post' => ['UINT', 0],
				'fallback' => ['UINT', 0],
				'unanswered' => ['UINT', 0],
				'stale' => ['UINT', 0],
				'short_content' => ['UINT', 0],
				'finished' => ['BOOL', 0],
			],
			'PRIMARY_KEY' => 'run_id',
		]]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'vc_audit_runs']];
	}
}
