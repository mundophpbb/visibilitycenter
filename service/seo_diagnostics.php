<?php
namespace mundophpbb\visibilitycenter\service;

class seo_diagnostics
{
	public function inspect($html, $robots)
	{
		if (strlen($html) > 2097152 || strlen($robots) > 262144 || trim($html) === '')
		{
			throw new \InvalidArgumentException('Invalid input size');
		}
		if (!class_exists('DOMDocument'))
		{
			throw new \RuntimeException('DOM unavailable');
		}
		$doc = new \DOMDocument();
		if (!$doc->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING))
		{
			throw new \InvalidArgumentException('Invalid HTML');
		}
		$findings = [];
		$add = function ($key, $count) use (&$findings)
		{
			if ($count > 0)
			{
				$findings[] = ['KEY' => 'VC_SEO_' . $key, 'COUNT' => $count];
			}
		};
		$descriptions = 0;
		$canonicals = [];
		$noindex = $nofollow = $sessions = $invalid = 0;
		foreach ($doc->getElementsByTagName('meta') as $node)
		{
			$name = strtolower(trim($node->getAttribute('name')));
			if ($name === 'description') { $descriptions++; }
			if (in_array($name, ['robots', 'googlebot', 'bingbot'], true))
			{
				$tokens = preg_split('/[\s,]+/', strtolower($node->getAttribute('content')));
				$noindex += (int) (in_array('noindex', $tokens, true) || in_array('none', $tokens, true));
				$nofollow += (int) (in_array('nofollow', $tokens, true) || in_array('none', $tokens, true));
			}
		}
		foreach ($doc->getElementsByTagName('link') as $node)
		{
			if (in_array('canonical', preg_split('/\s+/', strtolower(trim($node->getAttribute('rel')))), true))
			{
				$canonicals[] = trim($node->getAttribute('href'));
			}
		}
		foreach (['a', 'link'] as $tag)
		{
			foreach ($doc->getElementsByTagName($tag) as $node)
			{
				$query = parse_url($node->getAttribute('href'), PHP_URL_QUERY);
				if (is_string($query) && preg_match('/(?:^|[&;])sid=/i', rawurldecode($query))) { $sessions++; }
			}
		}
		$schemas = [];
		foreach ($doc->getElementsByTagName('script') as $node)
		{
			if (strtolower(trim($node->getAttribute('type'))) !== 'application/ld+json') { continue; }
			$data = json_decode($node->textContent, true, 64);
			if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) { $invalid++; continue; }
			$hash = hash('sha256', json_encode($data));
			$schemas[$hash] = ($schemas[$hash] ?? 0) + 1;
		}
		$add('DESCRIPTION_MISSING', (int) ($descriptions === 0));
		$add('DESCRIPTION_DUPLICATE', $descriptions > 1 ? $descriptions : 0);
		$add('CANONICAL_DUPLICATE', count($canonicals) > 1 ? count($canonicals) : 0);
		$add('CANONICAL_CONFLICT', count(array_unique($canonicals)) > 1 ? count(array_unique($canonicals)) : 0);
		$add('CANONICAL_EMPTY', count(array_filter($canonicals, function ($url) { return $url === ''; })));
		$add('NOINDEX', $noindex);
		$add('NOFOLLOW', $nofollow);
		$add('SID', $sessions);
		$add('JSON_INVALID', $invalid);
		$add('JSON_DUPLICATE', array_sum(array_map(function ($count) { return max(0, $count - 1); }, $schemas)));
		$rules = self::robots_rules($robots);
		$add('ROBOTS_BLOCK', $rules['block']);
		$add('ROBOTS_SITEMAP', $rules['sitemap']);
		return $findings;
	}

	public static function robots_rules($robots)
	{
		$result = ['block' => 0, 'sitemap' => 0];
		foreach (preg_split('/\r\n|\r|\n/', $robots) as $line)
		{
			$line = trim(explode('#', $line, 2)[0]);
			if (preg_match('/^disallow\s*:\s*\/$/i', $line)) { $result['block']++; }
			if (preg_match('/^sitemap\s*:\s*\S+/i', $line)) { $result['sitemap']++; }
		}
		return $result;
	}
}
