<?php
namespace mundophpbb\visibilitycenter\acp;
class main_info
{
	public function module()
	{
		return ['filename' => '\mundophpbb\visibilitycenter\acp\main_module', 'title' => 'ACP_VISIBILITYCENTER_TITLE', 'modes' => ['settings' => ['title' => 'ACP_VISIBILITYCENTER_SETTINGS', 'auth' => 'ext_mundophpbb/visibilitycenter && acl_a_board', 'cat' => ['ACP_VISIBILITYCENTER_TITLE']]]];
	}
}
