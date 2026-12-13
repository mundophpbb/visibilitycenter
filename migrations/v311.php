<?php
namespace mundophpbb\visibilitycenter\migrations;

/**
 * Renames the ACP module language keys. The former ACP_VC_SETTINGS key is also
 * phpBB core's "Spambot countermeasures" key, so overriding it renamed that core page.
 * Only this extension's own module rows are touched.
 */
class v311 extends \phpbb\db\migration\migration
{
	public static function depends_on()
	{
		return ['\\mundophpbb\\visibilitycenter\\migrations\\v260'];
	}

	public function update_data()
	{
		return [
			['custom', [[$this, 'rename_forward']]],
			['config.add', ['vc_module_keys_v2', 1]],
		];
	}

	public function revert_data()
	{
		return [
			['custom', [[$this, 'rename_back']]],
			['config.remove', ['vc_module_keys_v2']],
		];
	}

	public function rename_forward()
	{
		$this->rename('ACP_VC_TITLE', 'ACP_VISIBILITYCENTER_TITLE', 'ACP_VC_SETTINGS', 'ACP_VISIBILITYCENTER_SETTINGS');
	}

	public function rename_back()
	{
		// Only the category goes back to the name v100 removes. The mode row keeps
		// ACP_VISIBILITYCENTER_SETTINGS: v100's revert looks the mode up by the title in
		// acp/main_info.php, and a renamed-back mode was skipped, leaving the category
		// with a child (CANNOT_REMOVE_MODULE on "Delete data").
		// (Passing the old key as the source also repairs a mode already renamed back.)
		$this->rename('ACP_VISIBILITYCENTER_TITLE', 'ACP_VC_TITLE', 'ACP_VC_SETTINGS', 'ACP_VISIBILITYCENTER_SETTINGS');
	}

	private function rename($old_cat, $new_cat, $old_mode, $new_mode)
	{
		$table = $this->table_prefix . 'modules';
		// Category row created by this extension (no basename; core has no such key).
		$this->db->sql_query('UPDATE ' . $table . " SET module_langname = '" . $this->db->sql_escape($new_cat) . "'
			WHERE module_class = 'acp' AND module_basename = '' AND module_langname = '" . $this->db->sql_escape($old_cat) . "'");
		// Mode row: restricted to this extension's module class, never the core captcha module.
		$this->db->sql_query('UPDATE ' . $table . " SET module_langname = '" . $this->db->sql_escape($new_mode) . "'
			WHERE module_class = 'acp' AND " . $this->db->sql_in_set('module_basename', ['\\mundophpbb\\visibilitycenter\\acp\\main_module', 'mundophpbb\\visibilitycenter\\acp\\main_module']) . " AND module_langname = '" . $this->db->sql_escape($old_mode) . "'");
	}
}
