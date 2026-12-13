<?php
namespace mundophpbb\visibilitycenter;
class ext extends \phpbb\extension\base
{
	public function is_enableable()
	{
		return PHP_VERSION_ID >= 70400 && phpbb_version_compare($this->container->get('config')['version'], '3.3.0', '>=') && phpbb_version_compare($this->container->get('config')['version'], '4.0.0-dev', '<');
	}

	/**
	 * Before each purge step, remove this extension's ACP mode rows through the module manager.
	 *
	 * The category created by v100 can only be removed once it has no children. Before 3.3.0,
	 * reverting v311 renamed the mode to a key v100's revert does not look for, so the mode
	 * was skipped and the category removal failed with CANNOT_REMOVE_MODULE. The migrator
	 * resumes an interrupted purge at the failing step, so the mode must be removed here,
	 * whatever its current language key.
	 */
	public function purge_step($old_state)
	{
		$this->remove_mode_modules();
		return parent::purge_step($old_state);
	}

	private function remove_mode_modules()
	{
		$db = $this->container->get('dbal.conn');
		$table = $this->container->getParameter('core.table_prefix') . 'modules';
		$sql = 'SELECT module_id FROM ' . $table . "
			WHERE module_class = 'acp'
				AND " . $db->sql_in_set('module_basename', ['\\mundophpbb\\visibilitycenter\\acp\\main_module', 'mundophpbb\\visibilitycenter\\acp\\main_module']) . '
			ORDER BY left_id DESC';
		$result = $db->sql_query($sql);
		$ids = [];
		while ($row = $db->sql_fetchrow($result))
		{
			$ids[] = (int) $row['module_id'];
		}
		$db->sql_freeresult($result);
		if (!$ids)
		{
			return;
		}
		$manager = $this->container->get('module.manager');
		foreach ($ids as $id)
		{
			try
			{
				$manager->delete_module($id, 'acp');
			}
			catch (\phpbb\module\exception\module_exception $e)
			{
				// Leave it to the migrator; it reports its own error.
			}
		}
		$manager->remove_cache_file('acp');
	}
}
