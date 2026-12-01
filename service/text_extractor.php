<?php
namespace mundophpbb\visibilitycenter\service;

/**
 * Extract conservative plain text from phpBB stored post text.
 *
 * phpBB 3.2+ stores every post as s9e XML: plain posts use a <t> root and
 * formatted posts use an <r> root. Only plain posts and posts limited to a
 * whitelist of harmless inline BBCodes are converted; anything else (quotes,
 * code, images, attachments, custom or conditional BBCodes) returns null so
 * callers can fall back to the topic title.
 */
class text_extractor
{
	/** Element names allowed inside an <r> root. Case-sensitive: lowercase s/e/i are s9e markup markers. */
	const SAFE_ELEMENTS = ['r', 't', 's', 'e', 'i', 'br', 'p', 'B', 'I', 'U', 'S', 'COLOR', 'SIZE', 'URL', 'EMAIL', 'E', 'EMOJI', 'LIST', 'LI', '*'];

	/**
	 * @param string $stored Raw post_text column value
	 * @return string|null Plain text, empty string for empty posts, or null when the post cannot be safely converted
	 */
	public static function plain($stored)
	{
		$stored = trim((string) $stored);
		if ($stored === '')
		{
			return '';
		}
		if (preg_match('#^<t>(.*)</t>$#s', $stored, $match))
		{
			if (strpos($match[1], '<') !== false && preg_match('#<(?!br\s*/>)#', $match[1]))
			{
				return null;
			}
			return self::finish($match[1]);
		}
		if (preg_match('#^<r>(.*)</r>$#s', $stored, $match))
		{
			if (!preg_match_all('#</?([A-Za-z*][A-Za-z0-9_*]*)#', $match[1], $names))
			{
				return self::finish($match[1]);
			}
			foreach (array_unique($names[1]) as $name)
			{
				if (!in_array($name, self::SAFE_ELEMENTS, true))
				{
					return null;
				}
			}
			// Drop BBCode source markers and ignored text; keep visible content.
			$body = preg_replace('#<([sei])>.*?</\1>#s', '', $match[1]);
			return $body === null ? null : self::finish($body);
		}
		// Legacy (pre-3.2) storage: accept only text without BBCode or HTML markers.
		if (strpos($stored, '<') !== false || strpos($stored, '[') !== false)
		{
			return null;
		}
		return self::finish($stored);
	}

	private static function finish($text)
	{
		$text = preg_replace('#<br\s*/?>|</p>|</LI>#i', ' ', $text);
		$text = strip_tags((string) $text);
		$text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
		$text = preg_replace('/\s+/u', ' ', $text);
		return trim((string) $text);
	}
}
