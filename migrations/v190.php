<?php
namespace mundophpbb\visibilitycenter\migrations;

class v190 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v170'];
	}

	public function update_data()
	{
		return [['config.add', ['vc_integrations', 0]]];
	}
}
