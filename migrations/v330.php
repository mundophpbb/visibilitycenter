<?php
namespace mundophpbb\visibilitycenter\migrations;

/**
 * 3.3.0: bot visits store the identified crawler name and category, so crawlers that are
 * not phpBB bot accounts (AI crawlers, newer search engines, SEO tools) can be recorded.
 */
class v330 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return $this->db_tools->sql_column_exists($this->table_prefix . 'vc_bot_visits', 'bot_category');
	}

	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v311'];
	}

	public function update_schema()
	{
		return ['add_columns' => [$this->table_prefix . 'vc_bot_visits' => [
			'bot_name' => ['VCHAR:100', ''],
			'bot_category' => ['VCHAR:16', ''],
		]]];
	}

	public function update_data()
	{
		return [['config.add', ['vc_bots_names', 1]]];
	}

	public function revert_data()
	{
		return [['config.remove', ['vc_bots_names']]];
	}

	public function revert_schema()
	{
		return ['drop_columns' => [$this->table_prefix . 'vc_bot_visits' => ['bot_name', 'bot_category']]];
	}
}
