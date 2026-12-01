<?php
namespace mundophpbb\visibilitycenter\acp;
class main_info
{
	public function module()
	{
		return ['filename' => '\mundophpbb\visibilitycenter\acp\main_module', 'title' => 'ACP_VC_TITLE', 'modes' => ['settings' => ['title' => 'ACP_VC_SETTINGS', 'auth' => 'ext_mundophpbb/visibilitycenter && acl_a_board', 'cat' => ['ACP_VC_TITLE']]]];
	}
}
