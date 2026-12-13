<?php
namespace mundophpbb\visibilitycenter\service;

class search_api
{
	private function request(string $url, array $headers, ?string $body = null): array
	{
		if (!function_exists('curl_init')) { throw new \RuntimeException('curl'); }
		$handle = curl_init($url);
		if ($handle === false) { throw new \RuntimeException('curl'); }
		$data = '';
		curl_setopt_array($handle, [CURLOPT_HTTPHEADER => $headers, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 20, CURLOPT_FOLLOWLOCATION => false, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_WRITEFUNCTION => static function ($handle, $chunk) use (&$data) {
			if (strlen($data) + strlen($chunk) > 4000000) { return 0; }
			$data .= $chunk;
			return strlen($chunk);
		}]);
		if (defined('CURLOPT_PROTOCOLS_STR'))
		{
			curl_setopt($handle, CURLOPT_PROTOCOLS_STR, 'https');
		}
		else
		{
			curl_setopt($handle, CURLOPT_PROTOCOLS, CURLPROTO_HTTPS);
		}
		if ($body !== null) { curl_setopt($handle, CURLOPT_POST, true); curl_setopt($handle, CURLOPT_POSTFIELDS, $body); }
		$ok = curl_exec($handle);
		$status = curl_getinfo($handle, CURLINFO_HTTP_CODE);
		unset($handle);
		if (!$ok || $status !== 200) { throw new \RuntimeException('HTTP ' . (int) $status); }
		$result = json_decode($data, true);
		if (!is_array($result)) { throw new \RuntimeException('JSON'); }
		return $result;
	}

	/**
	 * Language key describing the likely cause of a failed request, for the ACP error message.
	 */
	public static function reason(\Exception $e): string
	{
		$message = $e->getMessage();
		if ($e instanceof \InvalidArgumentException)
		{
			return $message === 'property' ? 'VC_API_REASON_PROPERTY' : 'VC_API_REASON_PERIOD';
		}
		if ($message === 'credentials')
		{
			return 'VC_API_REASON_CREDENTIALS';
		}
		if ($message === 'curl')
		{
			return 'VC_API_REASON_CURL';
		}
		if ($message === 'signature')
		{
			return 'VC_API_REASON_KEY';
		}
		if (preg_match('/^(token )?HTTP (\d+)$/D', $message, $match))
		{
			$status = (int) $match[2];
			if ($status === 0)
			{
				return 'VC_API_REASON_NETWORK';
			}
			if ($match[1] !== '' || $status === 401)
			{
				return 'VC_API_REASON_REJECTED';
			}
			if ($status === 403 || $status === 404)
			{
				return 'VC_API_REASON_DENIED';
			}
			if ($status === 429)
			{
				return 'VC_API_REASON_QUOTA';
			}
			if ($status >= 500)
			{
				return 'VC_API_REASON_GOOGLE';
			}
		}
		return 'VC_API_REASON_RESPONSE';
	}

	private static function encode(string $value): string
	{
		return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
	}

	public function token(): string
	{
		$path = defined('VC_GOOGLE_CREDENTIALS') ? (string) constant('VC_GOOGLE_CREDENTIALS') : '';
		if (!$path || !is_file($path) || !is_readable($path) || filesize($path) > 65536 || !function_exists('openssl_sign')) { throw new \RuntimeException('credentials'); }
		$key = json_decode(file_get_contents($path), true);
		if (!is_array($key) || ($key['type'] ?? '') !== 'service_account' || !is_string($key['client_email'] ?? null) || !filter_var($key['client_email'], FILTER_VALIDATE_EMAIL) || !is_string($key['private_key'] ?? null) || $key['private_key'] === '') { throw new \RuntimeException('credentials'); }
		$now = time();
		$jwt = self::encode('{"alg":"RS256","typ":"JWT"}') . '.' . self::encode(json_encode(['iss' => $key['client_email'], 'scope' => 'https://www.googleapis.com/auth/webmasters.readonly', 'aud' => 'https://oauth2.googleapis.com/token', 'iat' => $now, 'exp' => $now + 3600]));
		if (!openssl_sign($jwt, $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) { throw new \RuntimeException('signature'); }
		try
		{
			$response = $this->request('https://oauth2.googleapis.com/token', ['Content-Type: application/x-www-form-urlencoded'], http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt . '.' . self::encode($signature)]));
		}
		catch (\RuntimeException $e)
		{
			// Mark failures of the token exchange so they can be told apart from data requests.
			throw strpos($e->getMessage(), 'HTTP ') === 0 ? new \RuntimeException('token ' . $e->getMessage()) : $e;
		}
		if (empty($response['access_token']) || !is_string($response['access_token']) || preg_match('/[\r\n]/', $response['access_token'])) { throw new \RuntimeException('token'); }
		return $response['access_token'];
	}

	public function sites(string $token): array
	{
		$sites = $this->request('https://www.googleapis.com/webmasters/v3/sites', ['Authorization: Bearer ' . $token])['siteEntry'] ?? [];
		if (!is_array($sites)) { throw new \RuntimeException('sites'); }
		return array_values(array_filter($sites, static function ($site) { return is_array($site) && is_string($site['siteUrl'] ?? null) && is_string($site['permissionLevel'] ?? null); }));
	}

	public function report(string $token, string $site, string $start, string $end, string $type): array
	{
		if (!search_history::valid_date($start) || !search_history::valid_date($end) || $start > $end || !in_array($type, ['queries', 'pages'], true)) { throw new \InvalidArgumentException('period'); }
		$response = $this->request('https://www.googleapis.com/webmasters/v3/sites/' . rawurlencode($site) . '/searchAnalytics/query', ['Authorization: Bearer ' . $token, 'Content-Type: application/json'], json_encode(['startDate' => $start, 'endDate' => $end, 'dimensions' => [$type === 'queries' ? 'query' : 'page'], 'type' => 'web', 'dataState' => 'final', 'rowLimit' => 1000]));
		$stream = fopen('php://temp', 'w+');
		try
		{
			fputcsv($stream, [$type === 'queries' ? 'Queries' : 'Pages', 'Clicks', 'Impressions', 'CTR', 'Position'], ',', '"', '');
			$rows = $response['rows'] ?? [];
			if (!is_array($rows) || count($rows) > 1000) { throw new \RuntimeException('rows'); }
			foreach ($rows as $row)
			{
				if (!is_array($row) || !is_array($row['keys'] ?? null) || !is_string($row['keys'][0] ?? null) || !is_numeric($row['clicks'] ?? null) || !is_numeric($row['impressions'] ?? null) || !is_numeric($row['ctr'] ?? null) || !is_numeric($row['position'] ?? null)) { throw new \RuntimeException('row'); }
				fputcsv($stream, [$row['keys'][0], $row['clicks'], $row['impressions'], sprintf('%.8F', $row['ctr'] * 100), sprintf('%.8F', $row['position'])], ',', '"', '');
			}
			rewind($stream);
			return (new search_report())->parse(stream_get_contents($stream));
		}
		finally { fclose($stream); }
	}
}
