<?php
namespace mundophpbb\visibilitycenter\service;

class search_history
{
	private $db;
	private $table;

	public function __construct($db, string $prefix)
	{
		$this->db = $db;
		$this->table = $prefix . 'vc_search_reports';
	}

	public static function valid_date(string $date): bool
	{
		return preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) && checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4));
	}

	public function save(array $report, string $start, string $end): void
	{
		if (!self::valid_date($start) || !self::valid_date($end) || $start > $end)
		{
			throw new \InvalidArgumentException('Invalid period');
		}
		usort($report['ROWS'], static function ($a, $b) { return strcmp($a['LABEL'], $b['LABEL']); });
		$payload = json_encode($report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		if ($payload === false || strlen($payload) > 2500000)
		{
			throw new \InvalidArgumentException('Invalid payload');
		}
		$hash = hash('sha256', $start . $end . $payload);
		$sql = 'SELECT report_id FROM ' . $this->table . " WHERE fingerprint = '" . $this->db->sql_escape($hash) . "'";
		$result = $this->db->sql_query($sql);
		$exists = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if ($exists) { return; }
		$sql = 'SELECT COUNT(*) AS total FROM ' . $this->table;
		$result = $this->db->sql_query($sql);
		$total = (int) $this->db->sql_fetchfield('total');
		$this->db->sql_freeresult($result);
		if ($total >= 100) { throw new \InvalidArgumentException('History full'); }
		$this->db->sql_return_on_error(true);
		$ok = $this->db->sql_query('INSERT INTO ' . $this->table . ' ' . $this->db->sql_build_array('INSERT', ['fingerprint' => $hash, 'period_start' => $start, 'period_end' => $end, 'report_type' => $report['TYPE'], 'payload' => $payload]));
		$this->db->sql_return_on_error(false);
		if ($ok === false) { throw new \InvalidArgumentException('Save failed'); }
	}

	public function remove(int $id): void
	{
		$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE report_id = ' . (int) $id);
	}

	public function get(int $id): array
	{
		$result = $this->db->sql_query('SELECT * FROM ' . $this->table . ' WHERE report_id = ' . (int) $id);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		if (!$row) { throw new \InvalidArgumentException('Missing report'); }
		return $row;
	}

	/** Decode and validate a stored report payload. */
	public static function payload(array $row): array
	{
		$data = json_decode((string) ($row['payload'] ?? ''), true);
		if (!is_array($data) || !isset($data['TYPE'], $data['COUNT'], $data['CLICKS'], $data['IMPRESSIONS'], $data['CTR'], $data['POSITION'], $data['ROWS']) || !is_array($data['ROWS']))
		{
			throw new \InvalidArgumentException('Corrupted report');
		}
		return $data;
	}

	public function listing(): array
	{
		$result = $this->db->sql_query_limit('SELECT report_id, period_start, period_end, report_type FROM ' . $this->table . ' ORDER BY period_end DESC, report_id DESC', 100);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);
		return $rows;
	}

	public static function compare(array $old, array $new): array
	{
		// Accept the two reports in either order; the earlier period is always the baseline.
		if ($old['period_start'] > $new['period_start'])
		{
			[$old, $new] = [$new, $old];
		}
		if ($old['report_type'] !== $new['report_type'] || $old['period_end'] >= $new['period_start'])
		{
			throw new \InvalidArgumentException('Incompatible periods');
		}
		$a = self::payload($old);
		$b = self::payload($new);
		if (($a['PROPERTY'] ?? '') !== ($b['PROPERTY'] ?? '')) { throw new \InvalidArgumentException('Different properties'); }
		$metrics = [];
		foreach (['CLICKS', 'IMPRESSIONS', 'CTR', 'POSITION'] as $key)
		{
			$metrics[] = ['KEY' => 'VC_SEARCH_' . $key, 'OLD' => $a[$key], 'NEW' => $b[$key], 'DELTA' => round($b[$key] - $a[$key], 2)];
		}
		$index = array_column($a['ROWS'], null, 'LABEL');
		$items = [];
		foreach ($b['ROWS'] as $row)
		{
			if (isset($index[$row['LABEL']]))
			{
				$previous = $index[$row['LABEL']];
				$items[] = ['LABEL' => $row['LABEL'], 'OLD' => $previous['CLICKS'], 'NEW' => $row['CLICKS'], 'DELTA' => $row['CLICKS'] - $previous['CLICKS']];
			}
		}
		usort($items, static function ($a, $b) { return abs($b['DELTA']) <=> abs($a['DELTA']); });
		return ['metrics' => $metrics, 'items' => $items];
	}
}
