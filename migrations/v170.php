<?php
namespace mundophpbb\visibilitycenter\migrations;
class v170 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v160'];
	}
	public function update_data()
	{
		$data = [['config.add', ['vc_discovery', 0]], ['config.add', ['vc_discovery_limit', 5]]];
		foreach (['active', 'popular', 'discussed', 'rediscover', 'unanswered', 'recent'] as $key)
		{
			$data[] = ['config.add', ['vc_discovery_' . $key, 1]];
		}
		return $data;
	}
}
