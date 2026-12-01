<?php
namespace mundophpbb\visibilitycenter;
class ext extends \phpbb\extension\base
{
	public function is_enableable()
	{
		return PHP_VERSION_ID >= 70400 && phpbb_version_compare($this->container->get('config')['version'], '3.3.0', '>=') && phpbb_version_compare($this->container->get('config')['version'], '4.0.0-dev', '<');
	}
}
