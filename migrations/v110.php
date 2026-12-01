<?php
namespace mundophpbb\visibilitycenter\migrations;
class v110 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v100'];
	}
	public function update_data()
	{
		return [['config.add', ['vc_schema', 0]]];
	}
}
