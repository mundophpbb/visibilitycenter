<?php
namespace mundophpbb\visibilitycenter\migrations;

class v260 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v250'];
	}

	public function update_schema()
	{
		return ['add_tables' => [$this->table_prefix . 'vc_search_reports' => [
			'COLUMNS' => ['report_id' => ['UINT', null, 'auto_increment'], 'fingerprint' => ['VCHAR:64', ''], 'period_start' => ['VCHAR:10', ''], 'period_end' => ['VCHAR:10', ''], 'report_type' => ['VCHAR:10', ''], 'payload' => ['MTEXT_UNI', '']],
			'PRIMARY_KEY' => 'report_id', 'KEYS' => ['fingerprint' => ['UNIQUE', 'fingerprint']],
		]]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'vc_search_reports']];
	}
}
