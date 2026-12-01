<?php
namespace mundophpbb\visibilitycenter\migrations;
class v160 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v140'];
	}
	public function update_data()
	{
		return [['config.add', ['vc_related', 0]], ['config.add', ['vc_related_limit', 5]]];
	}
}
