<?php
namespace mundophpbb\visibilitycenter\migrations;
class v100 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}
	public function update_data()
	{
		return [
			['config.add', ['vc_enabled', 0]],
			['config.add', ['vc_description', 1]],
			['config.add', ['vc_og', 1]],
			['config.add', ['vc_canonical', 0]],
			['module.add', ['acp', 'ACP_CAT_DOT_MODS', 'ACP_VC_TITLE']],
			['module.add', ['acp', 'ACP_VC_TITLE', ['module_basename' => '\mundophpbb\visibilitycenter\acp\main_module', 'modes' => ['settings']]]],
		];
	}
}
