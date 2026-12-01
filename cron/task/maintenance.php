<?php
namespace mundophpbb\visibilitycenter\cron\task;

class maintenance extends \phpbb\cron\task\base
{
	private $config;
	private $monitor;

	public function __construct($config, $monitor)
	{
		$this->config = $config;
		$this->monitor = $monitor;
	}

	public function is_runnable()
	{
		return !empty($this->config['vc_maintenance']);
	}

	public function should_run()
	{
		return (int) $this->config['vc_maintenance_last_gc'] <= time() - 3600;
	}

	public function run()
	{
		if ($this->is_runnable() && $this->should_run())
		{
			$this->monitor->cleanup(true);
			$this->config->set('vc_maintenance_last_gc', time(), false);
		}
	}
}
