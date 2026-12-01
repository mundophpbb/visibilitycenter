<?php
namespace mundophpbb\visibilitycenter\migrations;

class v140 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v120'];
	}

	public function update_schema()
	{
		return ['add_tables' => [$this->table_prefix . 'vc_bot_visits' => [
			'COLUMNS' => [
				'visit_id' => ['UINT', null, 'auto_increment'],
				'bot_id' => ['UINT', 0],
				'visit_time' => ['TIMESTAMP', 0],
				'page_type' => ['UINT', 0],
				'page_id' => ['UINT', 0],
			],
			'PRIMARY_KEY' => 'visit_id',
			'KEYS' => ['visit_time' => ['INDEX', 'visit_time']],
		]]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'vc_bot_visits']];
	}

	public function update_data()
	{
		return [['config.add', ['vc_bots', 0]], ['config.add', ['vc_bots_cleanup', 0, true]]];
	}
}
