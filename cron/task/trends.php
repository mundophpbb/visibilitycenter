<?php
namespace mundophpbb\visibilitycenter\cron\task;

class trends extends \phpbb\cron\task\base
{
	private $config, $trends;

	public function __construct($config, $trends)
	{
		$this->config = $config;
		$this->trends = $trends;
	}

	public function is_runnable()
	{
		return $this->config['vc_enabled'] && $this->config['vc_trends'] && !$this->config['board_disable'];
	}

	public function should_run()
	{
		return (int) $this->config['vc_trends_last'] <= time() - 60 && ((int) $this->config['vc_trends_day'] !== $this->trends->day() || !$this->config['vc_trends_done']);
	}

	public function run()
	{
		if ($this->is_runnable() && $this->should_run())
		{
			$this->trends->collect();
		}
	}
}
