<?php
namespace mundophpbb\visibilitycenter\migrations;
class v120 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v110'];
	}
	public function update_data()
	{
		return [['config.add', ['vc_sitemap', 0]]];
	}
}
