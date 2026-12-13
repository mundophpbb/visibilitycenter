<?php
/**
 * @copyright (c) Mundo phpBB
 * @license GPL-2.0-only
 */
namespace mundophpbb\visibilitycenter\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Adds a "Discovering topics" block to the board FAQ (faq.php), before the "phpBB issues"
 * block, when the public discovery page or the related topics block is active.
 * Only the questions for enabled features are shown.
 */
class help_listener implements EventSubscriberInterface
{
	protected $manager;
	protected $language;
	protected $config;
	protected $added = false;

	public function __construct($manager, $language, $config)
	{
		$this->manager = $manager;
		$this->language = $language;
		$this->config = $config;
	}

	public static function getSubscribedEvents()
	{
		return ['core.help_manager_add_block_before' => 'add_block'];
	}

	/** Question keys in display order, each with the condition that makes it relevant. */
	public function questions()
	{
		$c = $this->config;
		if (empty($c['vc_enabled']) || !empty($c['board_disable']))
		{
			return [];
		}
		$discovery = !empty($c['vc_discovery']);
		$related = !empty($c['vc_related']);
		$conditions = [
			'DISCOVERY' => $discovery,
			'RANKINGS' => $discovery,
			'TRENDS' => $discovery && !empty($c['vc_trends']) && !empty($c['vc_trends_public']),
			'RELATED' => $related,
			'PRIVATE' => $discovery || $related,
			'TITLES' => $discovery || $related,
		];
		return array_keys(array_filter($conditions));
	}

	public function add_block($event)
	{
		if ($this->added || $event['block_name'] !== 'HELP_FAQ_BLOCK_ISSUES')
		{
			return;
		}
		$keys = $this->questions();
		if (!$keys)
		{
			return;
		}
		$this->added = true;
		$this->language->add_lang('help_faq', 'mundophpbb/visibilitycenter');
		$questions = [];
		foreach ($keys as $key)
		{
			$questions['VC_FAQ_' . $key . '_QUESTION'] = 'VC_FAQ_' . $key . '_ANSWER';
		}
		$this->manager->add_block('VC_FAQ_BLOCK', false, $questions);
	}
}
