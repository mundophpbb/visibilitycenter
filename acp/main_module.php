<?php
namespace mundophpbb\visibilitycenter\acp;
class main_module
{
	public $u_action;
	public $tpl_name;
	public $page_title;
	public function main($id, $mode)
	{
		global $config, $request, $template, $language, $auth, $db, $user, $phpbb_container, $table_prefix, $cache, $phpbb_root_path, $phpbb_admin_path, $phpEx, $phpbb_log;
		$language->add_lang('acp_visibilitycenter', 'mundophpbb/visibilitycenter');
		if (!$auth->acl_get('a_board'))
		{
			trigger_error('NO_ADMIN');
		}
		$this->repair_module_names();
		$this->tpl_name = 'acp_visibilitycenter';
		$this->page_title = 'ACP_VISIBILITYCENTER_SETTINGS';
		add_form_key('mundophpbb_visibilitycenter');
		$tabs = ['overview' => 'VC_OVERVIEW', 'settings' => 'ACP_VISIBILITYCENTER_SETTINGS', 'audit' => 'VC_AUDIT', 'content' => 'VC_CONTENT', 'bots' => 'VC_BOTS', 'links' => 'VC_LINK_AUDIT', 'search' => 'VC_SEARCH_TITLE', 'maintenance' => 'VC_MAINTENANCE', 'batch' => 'VC_BATCH', 'broken' => 'VC_BROKEN', 'map' => 'VC_MAP', 'trends' => 'VC_TRENDS', 'seo' => 'VC_SEO_TITLE', 'help' => 'VC_HELP'];
		$tab = $request->variable('vc_tab', 'overview');
		if (!isset($tabs[$tab]))
		{
			$tab = 'overview';
		}
		foreach (['submit' => 'settings', 'vc_audit' => 'audit', 'vc_broken_scan' => 'broken', 'vc_broken_next' => 'broken', 'vc_content_audit' => 'content', 'vc_bots_clear' => 'bots', 'vc_bots_register' => 'bots', 'vc_link_audit' => 'links', 'vc_search_import' => 'search', 'vc_search_compare' => 'search', 'vc_search_delete' => 'search', 'vc_search_open' => 'search', 'vc_maintenance_save' => 'maintenance', 'vc_maintenance_run' => 'maintenance'] as $action => $target)
		{
			if ($request->is_set_post($action))
			{
				$tab = $target;
				break;
			}
		}
		$icons = ['overview' => 'fa-tachometer', 'settings' => 'fa-sliders', 'maintenance' => 'fa-wrench', 'audit' => 'fa-check-square-o', 'content' => 'fa-file-text-o', 'batch' => 'fa-tasks', 'seo' => 'fa-code', 'links' => 'fa-link', 'broken' => 'fa-chain-broken', 'map' => 'fa-sitemap', 'bots' => 'fa-android', 'trends' => 'fa-line-chart', 'search' => 'fa-google', 'help' => 'fa-question-circle'];
		$groups = [
			'VC_GROUP_GENERAL' => ['overview', 'settings', 'maintenance'],
			'VC_GROUP_AUDIT' => ['audit', 'content', 'batch', 'seo'],
			'VC_GROUP_LINKS' => ['links', 'broken', 'map'],
			'VC_GROUP_ANALYTICS' => ['bots', 'trends', 'search'],
			'VC_GROUP_SUPPORT' => ['help'],
		];
		foreach ($groups as $group => $keys)
		{
			$template->assign_block_vars('vc_groups', ['TITLE' => $language->lang($group), 'KEY' => strtolower(substr($group, 9))]);
			foreach ($keys as $key)
			{
				$template->assign_block_vars('vc_groups.tabs', ['TITLE' => $language->lang($tabs[$key]), 'URL' => $this->u_action . '&amp;vc_tab=' . $key, 'ACTIVE' => $key === $tab, 'ICON' => $icons[$key]]);
			}
		}
		$base_action = $this->u_action;
		$this->u_action .= '&amp;vc_tab=' . $tab;
		// Contextual help: each tab links to its section of the built-in guide.
		$topics = ['overview' => 'OVERVIEW', 'settings' => 'SETTINGS', 'maintenance' => 'MAINTENANCE', 'audit' => 'AUDIT', 'content' => 'CONTENT', 'batch' => 'BATCH', 'seo' => 'SEO', 'links' => 'LINKS', 'broken' => 'BROKEN', 'map' => 'MAP', 'bots' => 'BOTS', 'trends' => 'TRENDS', 'search' => 'GSC_CSV'];
		$help_url = $base_action . '&amp;vc_tab=help';
		$template->assign_vars([
			'U_VC_HELP' => $help_url,
			'U_VC_HELP_TOPIC' => isset($topics[$tab]) ? $help_url . '#vc-help-' . strtolower($topics[$tab]) : '',
			'U_VC_HELP_GSC_API' => $help_url . '#vc-help-gsc_api',
			'U_VC_HELP_GSC_HISTORY' => $help_url . '#vc-help-gsc_history',
			'U_VC_HELP_GSC_TROUBLE' => $help_url . '#vc-help-gsc_trouble',
		]);
		$version = '';
		try
		{
			$version = (string) $phpbb_container->get('ext.manager')->create_extension_metadata_manager('mundophpbb/visibilitycenter')->get_metadata('version');
		}
		catch (\Exception $e)
		{
			$version = '';
		}
		$template->assign_vars(['VC_TAB' => $tab, 'VC_TAB_TITLE' => $language->lang($tabs[$tab]), 'VC_TAB_ICON' => $icons[$tab], 'VC_BOARD_DISABLED' => !empty($config['board_disable']), 'VC_VERSION' => $version, 'VC_ENABLED' => (bool) $config['vc_enabled']]);

		if ($tab === 'help')
		{
			$this->help($language, $template);
			return;
		}

		if ($tab === 'seo' && $request->is_set_post('vc_seo_scan'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
			try
			{
				$html = html_entity_decode($request->variable('vc_seo_html', '', true), ENT_QUOTES, 'UTF-8');
				$robots = html_entity_decode($request->variable('vc_seo_robots', '', true), ENT_QUOTES, 'UTF-8');
				$rows = (new \mundophpbb\visibilitycenter\service\seo_diagnostics())->inspect($html, $robots);
				foreach ($rows as $row) { $template->assign_block_vars('vc_seo_rows', $row); }
				$template->assign_var('VC_SEO_DONE', true);
			}
			catch (\RuntimeException | \InvalidArgumentException $e) { $template->assign_var('VC_SEO_ERROR', true); }
		}

		if ($tab === 'trends')
		{
			if ($request->is_set_post('vc_trends_save'))
			{
				if (!check_form_key('mundophpbb_visibilitycenter'))
				{
					trigger_error('FORM_INVALID');
				}
				$config->set('vc_trends', (int) (bool) $request->variable('vc_trends', 0));
				$config->set('vc_trends_public', (int) (bool) $request->variable('vc_trends_public', 0));
				$config->set('vc_trends_retention', max(31, min(365, $request->variable('vc_trends_retention', 60))));
				trigger_error($language->lang('VC_SAVED') . adm_back_link($this->u_action));
			}
			$trends = $phpbb_container->get('mundophpbb.visibilitycenter.trends');
			$template->assign_vars(['VC_TRENDS_ENABLED' => (bool) $config['vc_trends'], 'VC_TRENDS_PUBLIC' => (bool) $config['vc_trends_public'], 'VC_TRENDS_RETENTION' => (int) $config['vc_trends_retention'], 'VC_TRENDS_CURSOR' => (int) $config['vc_trends_cursor'], 'VC_TRENDS_LAST' => $config['vc_trends_last'] ? $user->format_date((int) $config['vc_trends_last']) : $language->lang('VC_MAINTENANCE_NEVER')]);
			$ids = (new \mundophpbb\visibilitycenter\service\public_scope($db))->forum_ids();
			foreach ([7, 30] as $days)
			{
				$template->assign_block_vars('vc_trend_periods', ['DAYS' => $days]);
				foreach ($trends->ranking($ids, $days, 30) as $row)
				{
					$template->assign_block_vars('vc_trend_periods.topics', ['TITLE' => html_entity_decode($row['topic_title'], ENT_QUOTES, 'UTF-8'), 'URL' => rtrim(generate_board_url(), '/') . '/viewtopic.' . $GLOBALS['phpEx'] . '?f=' . (int) $row['forum_id'] . '&t=' . (int) $row['topic_id'], 'VIEWS' => (int) $row['topic_views'], 'GROWTH' => (int) $row['growth']]);
				}
			}
		}

		if ($request->is_set_post('vc_search_import'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			try
			{
				$file = $request->file('vc_search_file');
				if (!isset($file['error'], $file['tmp_name'], $file['size']) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152 || !is_uploaded_file($file['tmp_name']))
				{
					throw new \InvalidArgumentException('Invalid upload');
				}
				$csv = file_get_contents($file['tmp_name'], false, null, 0, 2097153);
				if ($csv === false) { throw new \InvalidArgumentException('Read failed'); }
				$report = (new \mundophpbb\visibilitycenter\service\search_report())->parse($csv);
				if ($request->variable('vc_search_store', 0))
				{
					try
					{
						(new \mundophpbb\visibilitycenter\service\search_history($db, $table_prefix))->save($report, $request->variable('vc_search_start', ''), $request->variable('vc_search_end', ''));
						$template->assign_var('VC_HISTORY_SAVED', true);
					}
					catch (\InvalidArgumentException $e)
					{
						// The report itself is valid; only storage failed (missing period, full history, ...).
						$template->assign_var('VC_HISTORY_ERROR', true);
					}
				}
				$template->assign_var('VC_SEARCH_RESULT', true);
				foreach (['COUNT', 'CLICKS', 'IMPRESSIONS', 'CTR', 'POSITION', 'TYPE'] as $metric)
				{
					$template->assign_var('VC_SEARCH_' . $metric, $report[$metric]);
				}
				foreach ($report['ROWS'] as $row)
				{
					$template->assign_block_vars('vc_search_rows', $row);
				}
			}
			catch (\InvalidArgumentException $e)
			{
				$template->assign_var('VC_SEARCH_ERROR', true);
			}
		}


		if ($tab === 'search' && ($request->is_set_post('vc_api_test') || $request->is_set_post('vc_api_import')))
		{
			if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
			try
			{
				$api = new \mundophpbb\visibilitycenter\service\search_api();
				$token = $api->token();
				$sites = $api->sites($token);
				$allowed = [];
				foreach ($sites as $site)
				{
					if (!in_array($site['permissionLevel'] ?? '', ['siteOwner', 'siteFullUser', 'siteRestrictedUser'], true)) { continue; }
					$allowed[] = $site['siteUrl'];
					$template->assign_block_vars('vc_api_sites', ['URL' => $site['siteUrl']]);
				}
				$template->assign_var('VC_API_OK', true);
				if ($request->is_set_post('vc_api_import'))
				{
					$site = $request->variable('vc_api_site', '', true);
					if (!in_array($site, $allowed, true)) { throw new \InvalidArgumentException('property'); }
					$start = $request->variable('vc_api_start', '');
					$end = $request->variable('vc_api_end', '');
					$report = $api->report($token, $site, $start, $end, $request->variable('vc_api_type', 'queries'));
					$template->assign_var('VC_SEARCH_RESULT', true);
					foreach (['COUNT', 'CLICKS', 'IMPRESSIONS', 'CTR', 'POSITION', 'TYPE'] as $metric) { $template->assign_var('VC_SEARCH_' . $metric, $report[$metric]); }
					foreach ($report['ROWS'] as $row) { $template->assign_block_vars('vc_search_rows', $row); }
					if ($request->variable('vc_api_store', 0))
					{
						try
						{
							$report['PROPERTY'] = $site;
							(new \mundophpbb\visibilitycenter\service\search_history($db, $table_prefix))->save($report, $start, $end);
							$template->assign_var('VC_API_SAVED', true);
						}
						catch (\InvalidArgumentException $e)
						{
							// The report was retrieved and is shown; only storage failed (full history, ...).
							$template->assign_var('VC_HISTORY_ERROR', true);
						}
					}
				}
			}
			catch (\RuntimeException | \InvalidArgumentException $e)
			{
				$template->assign_vars(['VC_API_ERROR' => true, 'VC_API_REASON' => $language->lang(\mundophpbb\visibilitycenter\service\search_api::reason($e))]);
			}
		}

		if ($tab === 'search')
		{
			$history = new \mundophpbb\visibilitycenter\service\search_history($db, $table_prefix);
			try
			{
				if ($request->is_set_post('vc_search_delete') || $request->is_set_post('vc_search_compare') || $request->is_set_post('vc_search_open'))
				{
					if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
					if ($request->is_set_post('vc_search_delete'))
					{
						if (!$request->variable('vc_search_confirm', 0)) { trigger_error('FORM_INVALID'); }
						$history->remove($request->variable('vc_search_id', 0));
					}
					else if ($request->is_set_post('vc_search_open'))
					{
						$report = $history::payload($history->get($request->variable('vc_search_id', 0)));
						$template->assign_var('VC_SEARCH_RESULT', true);
						foreach (['COUNT', 'CLICKS', 'IMPRESSIONS', 'CTR', 'POSITION', 'TYPE'] as $metric) { $template->assign_var('VC_SEARCH_' . $metric, $report[$metric]); }
						foreach ($report['ROWS'] as $row) { $template->assign_block_vars('vc_search_rows', $row); }
					}
					else
					{
						$comparison = $history->compare($history->get($request->variable('vc_search_old', 0)), $history->get($request->variable('vc_search_new', 0)));
						foreach ($comparison['metrics'] as $row) { $template->assign_block_vars('vc_history_metrics', $row); }
						foreach ($comparison['items'] as $row) { $template->assign_block_vars('vc_history_items', $row); }
					}
				}
			}
			catch (\InvalidArgumentException $e) { $template->assign_var('VC_HISTORY_ERROR', true); }
			foreach ($history->listing() as $row) { $template->assign_block_vars('vc_history_reports', array_change_key_case($row, CASE_UPPER)); }
		}

		$keys = ['integrations', 'enabled', 'description', 'og', 'canonical', 'schema', 'sitemap', 'bots', 'related', 'discovery', 'discovery_active', 'discovery_popular', 'discovery_discussed', 'discovery_rediscover', 'discovery_unanswered', 'discovery_recent'];
		if ($request->is_set_post('submit'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			foreach ($keys as $key)
			{
				$config->set('vc_' . $key, (int) (bool) $request->variable('vc_' . $key, 0));
			}
			$config->set('vc_discovery_limit', max(1, min(20, $request->variable('vc_discovery_limit', 5))));
			$config->set('vc_related_limit', max(1, min(10, $request->variable('vc_related_limit', 5))));
			trigger_error($language->lang('VC_SAVED') . adm_back_link($this->u_action));
		}
		if ($request->is_set_post('vc_audit'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			(new \mundophpbb\visibilitycenter\service\audit($db, $config, $template))->run();
		}

		$sort = $request->variable('vc_content_sort', 'popular') === 'recent' ? 'recent' : 'popular';
		$views = max(1, min(10000000, $request->variable('vc_content_views', 100)));
		$days = max(1, min(3650, $request->variable('vc_content_days', 180)));
		$chars = max(1, min(5000, $request->variable('vc_content_chars', 100)));
		$template->assign_vars(['VC_CONTENT_RECENT' => $sort === 'recent', 'VC_CONTENT_VIEWS' => $views, 'VC_CONTENT_DAYS' => $days, 'VC_CONTENT_CHARS' => $chars]);
		if ($request->is_set_post('vc_content_audit'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			(new \mundophpbb\visibilitycenter\service\content_audit($db, $template))->run($sort, $views, $days, $chars, $user);
		}

		$template->assign_var('VC_DISCOVERY_LIMIT', (int) $config['vc_discovery_limit']);
		$template->assign_var('VC_RELATED_LIMIT', (int) $config['vc_related_limit']);
		if ($request->is_set_post('vc_link_audit'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			(new \mundophpbb\visibilitycenter\service\related($db))->report($template, $request->variable('vc_link_topic', 0), 10);
		}
		if ($tab === 'broken' && ($request->is_set_post('vc_broken_scan') || $request->is_set_post('vc_broken_next')))
		{
			if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
			$filter = $request->variable('vc_broken_filter', 'all');
			if (!in_array($filter, ['all', 'topic', 'post', 'forum', 'attachment'], true)) { $filter = 'all'; }
			if (empty($config['board_disable']))
			{
				(new \mundophpbb\visibilitycenter\service\broken_links($db))->scan($template, max(0, $request->variable('vc_broken_next', 0)), $filter, generate_board_url(), $GLOBALS['phpEx']);
			}
		}
		if ($tab === 'map' && empty($config['board_disable']))
		{
			$map = new \mundophpbb\visibilitycenter\service\link_map($db, $table_prefix);
			if ($request->is_set_post('vc_map_start') || $request->is_set_post('vc_map_step') || $request->is_set_post('vc_map_delete'))
			{
				if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
				if ($request->is_set_post('vc_map_start')) { $map->start(); }
				else if ($request->is_set_post('vc_map_delete'))
				{
					if (!$request->variable('vc_map_confirm', 0)) { trigger_error('FORM_INVALID'); }
					$map->remove($request->variable('vc_map_id', 0));
				}
				else { $map->step($request->variable('vc_map_id', 0), $request->variable('vc_map_cursor', 0), generate_board_url(), $GLOBALS['phpEx']); }
			}
			$filter = $request->variable('vc_map_filter', 'orphan') === 'all' ? 'all' : 'orphan';
			$map->report($template, $filter, max(0, $request->variable('vc_map_after', 0)), generate_board_url(), $GLOBALS['phpEx']);
			if ($request->is_set_post('vc_map_suggest'))
			{
				if (!check_form_key('mundophpbb_visibilitycenter')) { trigger_error('FORM_INVALID'); }
				(new \mundophpbb\visibilitycenter\service\related($db))->report($template, $request->variable('vc_map_suggest', 0), 5);
			}
		}
		if ($tab === 'batch')
		{
			$batch = new \mundophpbb\visibilitycenter\service\batch_audit($db, $table_prefix . 'vc_audit_runs', $config);
			if ($request->is_set_post('vc_batch_start') || $request->is_set_post('vc_batch_step') || $request->is_set_post('vc_batch_delete'))
			{
				if (!check_form_key('mundophpbb_visibilitycenter'))
				{
					trigger_error('FORM_INVALID');
				}
				try
				{
					if ($request->is_set_post('vc_batch_start'))
					{
						$batch->start();
					}
					else if ($request->is_set_post('vc_batch_delete'))
					{
						if (!$request->variable('vc_batch_confirm', 0))
						{
							trigger_error('FORM_INVALID');
						}
						$batch->remove($request->variable('vc_batch_id', 0));
					}
					else
					{
						$batch->step($request->variable('vc_batch_id', 0), $request->variable('vc_batch_cursor', 0));
					}
				}
				catch (\RuntimeException $e)
				{
					$template->assign_var('VC_BATCH_ERROR', true);
				}
			}
			$batch->report($template, $user);
		}
		$monitor = $phpbb_container->get('mundophpbb.visibilitycenter.bot_monitor');
		if ($request->is_set_post('vc_maintenance_save') || $request->is_set_post('vc_maintenance_run'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			if ($request->is_set_post('vc_maintenance_save'))
			{
				$config->set('vc_maintenance', (int) (bool) $request->variable('vc_maintenance', 0));
			}
			else
			{
				$monitor->cleanup(true);
			}
			trigger_error($language->lang('VC_SAVED') . adm_back_link($this->u_action));
		}
		$template->assign_vars([
			'VC_MAINTENANCE_ENABLED' => !empty($config['vc_maintenance']),
			'VC_MAINTENANCE_LAST' => (int) $config['vc_maintenance_last_gc'] ? $user->format_date((int) $config['vc_maintenance_last_gc']) : $language->lang('VC_MAINTENANCE_NEVER'),
			'VC_MAINTENANCE_CLEANUP' => (int) $config['vc_bots_cleanup'] ? $user->format_date((int) $config['vc_bots_cleanup']) : $language->lang('VC_MAINTENANCE_NEVER'),
		]);
		if ($request->is_set_post('vc_bots_clear'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			if (!$request->variable('vc_bots_confirm', 0))
			{
				trigger_error('FORM_INVALID');
			}
			$monitor->clear();
			trigger_error($language->lang('VC_BOTS_CLEARED') . adm_back_link($this->u_action));
		}
		$registry = new \mundophpbb\visibilitycenter\service\bot_registry($db, $config, $cache, $phpbb_root_path, $phpEx);
		if ($request->is_set_post('vc_bots_register'))
		{
			if (!check_form_key('mundophpbb_visibilitycenter'))
			{
				trigger_error('FORM_INVALID');
			}
			$tokens = $request->variable('vc_bot_agents', [''], true);
			try
			{
				$added = $registry->add(array_filter($tokens, 'strlen'));
			}
			catch (\RuntimeException $e)
			{
				trigger_error($language->lang($e->getMessage()) . adm_back_link($this->u_action), E_USER_WARNING);
			}
			foreach ($added as $name)
			{
				$phpbb_log->add('admin', $user->data['user_id'], $user->ip, 'LOG_BOT_ADDED', false, [$name]);
			}
			trigger_error(($added ? $language->lang('VC_BOTS_REG_DONE', count($added), implode(', ', $added)) : $language->lang('VC_BOTS_REG_NONE')) . adm_back_link($this->u_action));
		}
		if ($tab === 'bots')
		{
			$filter = $request->variable('vc_bot_cat', '');
			$monitor->report($template, $user, $filter);
			$template->assign_var('U_VC_BOTS_BASE', $this->u_action);
			foreach ($registry->missing() as $row)
			{
				$template->assign_block_vars('vc_bots_missing', [
					'NAME' => $row[0],
					'AGENT' => $row[1],
					'CATEGORY' => $row[2],
					'CHECKED' => in_array($row[2], ['search', 'ai'], true),
				]);
			}
			$template->assign_var('U_VC_PHPBB_BOTS', append_sid($phpbb_admin_path . 'index.' . $phpEx, 'i=acp_bots&amp;mode=bots'));
		}
		foreach ($keys as $key)
		{
			$template->assign_var('VC_' . strtoupper($key), (bool) $config['vc_' . $key]);
		}
		if ($tab === 'settings')
		{
			$sections = [
				'VC_SET_GENERAL' => ['fa-power-off', ['enabled']],
				'VC_SET_META' => ['fa-tags', ['description', 'og', 'schema', 'canonical']],
				'VC_SET_SITEMAP' => ['fa-sitemap', ['sitemap', 'integrations']],
				'VC_SET_ENGAGEMENT' => ['fa-random', ['related', 'bots']],
				'VC_SET_DISCOVERY' => ['fa-compass', ['discovery', 'discovery_active', 'discovery_popular', 'discovery_discussed', 'discovery_rediscover', 'discovery_unanswered', 'discovery_recent']],
			];
			foreach ($sections as $title => $section)
			{
				$template->assign_block_vars('vc_setting_groups', ['TITLE' => $language->lang($title), 'ICON' => $section[0], 'KEY' => strtolower(substr($title, 7))]);
				foreach ($section[1] as $key)
				{
					$name = 'VC_' . strtoupper($key);
					$template->assign_block_vars('vc_setting_groups.items', [
						'NAME' => 'vc_' . $key,
						'LABEL' => $language->lang($name),
						'EXPLAIN' => $language->is_set($name . '_EXPLAIN') ? $language->lang($name . '_EXPLAIN') : '',
						'VALUE' => (bool) $config['vc_' . $key],
					]);
				}
			}
		}
		if ($tab === 'overview')
		{
			$ids = (new \mundophpbb\visibilitycenter\service\public_scope($db))->forum_ids();
			$topics = 0;
			if ($ids)
			{
				$result = $db->sql_query('SELECT COUNT(topic_id) AS total FROM ' . TOPICS_TABLE . ' WHERE ' . $db->sql_in_set('forum_id', $ids) . ' AND topic_visibility = ' . (int) ITEM_APPROVED . ' AND topic_moved_id = 0');
				$topics = (int) $db->sql_fetchfield('total');
				$db->sql_freeresult($result);
			}
			$active = 0;
			$features = ['description', 'og', 'schema', 'canonical', 'sitemap', 'integrations', 'related', 'discovery', 'bots', 'trends'];
			foreach ($features as $key)
			{
				$on = !empty($config['vc_' . $key]) && !empty($config['vc_enabled']) && empty($config['board_disable']);
				$active += (int) $on;
				$template->assign_block_vars('vc_features', ['LABEL' => $language->lang('VC_' . strtoupper($key)), 'ON' => $on, 'CONFIGURED' => !empty($config['vc_' . $key])]);
			}
			$template->assign_vars([
				'VC_STAT_FORUMS' => $ids === null ? '—' : count($ids),
				'VC_STAT_TOPICS' => $topics,
				'VC_STAT_ACTIVE' => $active,
				'VC_STAT_FEATURES' => count($features),
				'VC_SCOPE_FAILED' => $ids === null,
				'U_VC_DISCOVERY_PUBLIC' => rtrim(generate_board_url(), '/') . '/app.' . $GLOBALS['phpEx'] . '/visibility/discover',
				'U_VC_TAB_SETTINGS' => str_replace('&amp;vc_tab=overview', '&amp;vc_tab=settings', $this->u_action),
			]);
		}
		$template->assign_vars(['U_ACTION' => $this->u_action, 'VC_SITEMAP_URL' => rtrim(generate_board_url(), '/') . '/app.' . $GLOBALS['phpEx'] . '/visibility/sitemap/index.xml']);
	}

	/**
	 * Built-in help, generated from docs/*.txt into language/<iso>/acp_help.php.
	 */
	private function help($language, $template)
	{
		$language->add_lang('acp_help', 'mundophpbb/visibilitycenter');
		foreach (explode(',', $language->lang('VC_HELP_PARTS')) as $part)
		{
			$template->assign_block_vars('vc_help_parts', [
				'ID' => 'vc-help-part-' . strtolower($part),
				'TITLE' => $language->lang('VC_HELP_PART_' . $part),
				'INTRO' => $language->lang('VC_HELP_PART_' . $part . '_INTRO'),
			]);
			foreach (explode(',', $language->lang('VC_HELP_PART_' . $part . '_SECTIONS')) as $number => $slug)
			{
				$template->assign_block_vars('vc_help_parts.sections', [
					'ID' => 'vc-help-' . strtolower($slug),
					'NUMBER' => $number + 1,
					'TITLE' => $language->lang('VC_HELP_' . $slug . '_TITLE'),
					'BODY' => $language->lang('VC_HELP_' . $slug . '_BODY'),
				]);
			}
		}
	}

	/**
	 * Self-healing for boards where migration v311 has not run yet (files replaced without
	 * disabling/enabling the extension). The old ACP_VC_SETTINGS key belongs to phpBB core
	 * ("Spambot countermeasures"); only this extension's own module rows are renamed.
	 */
	private function repair_module_names()
	{
		global $config, $db, $cache;
		if (!empty($config['vc_module_keys_v2']))
		{
			return;
		}
		$db->sql_query('UPDATE ' . MODULES_TABLE . " SET module_langname = 'ACP_VISIBILITYCENTER_TITLE'
			WHERE module_class = 'acp' AND module_basename = '' AND module_langname = 'ACP_VC_TITLE'");
		$db->sql_query('UPDATE ' . MODULES_TABLE . " SET module_langname = 'ACP_VISIBILITYCENTER_SETTINGS'
			WHERE module_class = 'acp' AND " . $db->sql_in_set('module_basename', ['\\mundophpbb\\visibilitycenter\\acp\\main_module', 'mundophpbb\\visibilitycenter\\acp\\main_module']) . " AND module_langname = 'ACP_VC_SETTINGS'");
		$cache->destroy('_modules_acp');
		$cache->destroy('sql', MODULES_TABLE);
		$config->set('vc_module_keys_v2', 1);
	}
}
