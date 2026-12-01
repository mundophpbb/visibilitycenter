<?php
namespace mundophpbb\visibilitycenter\migrations;

class v210 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v190'];
	}

	public function update_data()
	{
		return [
			['config.add', ['vc_maintenance', 1]],
			['config.add', ['vc_maintenance_last_gc', 0, true]],
		];
	}
}
