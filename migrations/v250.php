<?php
namespace mundophpbb\visibilitycenter\migrations;

class v250 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v240'];
	}

	public function update_schema()
	{
		return ['add_tables' => [$this->table_prefix . 'vc_view_history' => [
			'COLUMNS' => ['topic_id' => ['UINT', 0], 'sample_day' => ['UINT', 0], 'views' => ['UINT', 0]],
			'PRIMARY_KEY' => ['sample_day', 'topic_id'],
			'KEYS' => ['topic_day' => ['INDEX', ['topic_id', 'sample_day']]],
		]]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'vc_view_history']];
	}

	public function update_data()
	{
		return [['config.add', ['vc_trends', 0]], ['config.add', ['vc_trends_public', 0]], ['config.add', ['vc_trends_retention', 60]], ['config.add', ['vc_trends_day', 0]], ['config.add', ['vc_trends_cursor', 0]], ['config.add', ['vc_trends_done', 0]], ['config.add', ['vc_trends_last', 0]]];
	}
}
