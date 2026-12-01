<?php
namespace mundophpbb\visibilitycenter\service;

/** Collect explicitly public sitemap URLs from trusted installed extensions. */
class integrations
{
	private $dispatcher;

	public function __construct($dispatcher)
	{
		$this->dispatcher = $dispatcher;
	}

	public function collect($base)
	{
		$entries = [];
		$event = $this->dispatcher->trigger_event('mundophpbb.visibilitycenter.collect_public_urls', compact('entries'));
		$urls = [];
		foreach (is_array($event['entries']) ? array_slice($event['entries'], 0, 1000) : [] as $entry)
		{
			if (!is_array($entry) || ($entry['guest_public'] ?? false) !== true || !isset($entry['url']) || !is_string($entry['url']))
			{
				continue;
			}
			$url = $entry['url'];
			if (self::valid_url($url, $base))
			{
				$urls[$url] = $url;
			}
		}
		return array_values($urls);
	}

	public static function valid_url($url, $base)
	{
		if (strlen($url) > 2048 || strpos($url, rtrim($base, '/') . '/') !== 0 || preg_match('/[\x00-\x20\x7f\\\\]/', $url) || !filter_var($url, FILTER_VALIDATE_URL))
		{
			return false;
		}
		$parts = parse_url($url);
		if (!is_array($parts) || isset($parts['fragment']) || isset($parts['user']) || isset($parts['pass']))
		{
			return false;
		}
		$path = rawurldecode($parts['path'] ?? '');
		if (preg_match('/[\x00-\x20\x7f]/', $path))
		{
			return false;
		}
		if (preg_match('~(?:^|/)\.{1,2}(?:/|$)|[\\\\%]~', $path))
		{
			return false;
		}
		// Inspect parameter names before PHP normalizes or truncates them.
		foreach (preg_split('/[&;]/', $parts['query'] ?? '') as $parameter)
		{
			$name = strtolower(urldecode(explode('=', $parameter, 2)[0]));
			if (preg_match('/^(?:sid|token|auth|password|key|access_token|refresh_token|form_token)(?:$|\[)/', $name))
			{
				return false;
			}
		}
		parse_str($parts['query'] ?? '', $query);
		foreach (['sid', 'token', 'auth', 'password', 'key'] as $key)
		{
			if (array_key_exists($key, array_change_key_case($query, CASE_LOWER)))
			{
				return false;
			}
		}
		return true;
	}
}
