<?php
namespace mundophpbb\visibilitycenter\service;

class search_report
{
	public function parse(string $csv): array
	{
		if (strlen($csv) > 2097152 || !preg_match('//u', $csv))
		{
			throw new \InvalidArgumentException('Invalid input');
		}
		$csv = preg_replace('/^\xEF\xBB\xBF/', '', $csv);
		$stream = fopen('php://temp', 'w+');
		try
		{
			fwrite($stream, $csv);
			rewind($stream);
			$header = fgetcsv($stream, 0, ',', '"', '');
			$delimiter = ',';
			if (count($header ?: []) !== 5)
			{
				$delimiter = ';';
				rewind($stream);
				$header = fgetcsv($stream, 0, $delimiter, '"', '');
			}
			$header = array_map('trim', $header ?: []);
			$types = ['Top queries' => 'queries', 'Queries' => 'queries', 'Principais consultas' => 'queries', 'Consultas' => 'queries', 'Top pages' => 'pages', 'Pages' => 'pages', 'Principais páginas' => 'pages', 'Páginas' => 'pages'];
			if (count($header) !== 5 || !isset($types[$header[0]]) || !in_array($header[1], ['Clicks', 'Cliques'], true) || !in_array($header[2], ['Impressions', 'Impressões'], true) || $header[3] !== 'CTR' || !in_array($header[4], ['Position', 'Average position', 'Posição', 'Posição média'], true))
			{
				throw new \InvalidArgumentException('Invalid header');
			}
			$rows = [];
			$clicks = $impressions = $weighted = 0;
			while (($row = fgetcsv($stream, 0, $delimiter, '"', '')) !== false)
			{
				if ($row === [null]) { continue; }
				if (count($row) !== 5 || count($rows) >= 1000) { throw new \InvalidArgumentException('Invalid row'); }
				[$label, $c, $i, $ctr, $position] = array_map('trim', $row);
				$position = str_replace(',', '.', $position);
				if ($label === '' || strlen($label) > 4096 || isset($rows[$label]) || !preg_match('/^[0-9]{1,12}$/D', $c) || !preg_match('/^[0-9]{1,12}$/D', $i) || !preg_match('/^[0-9]+(?:\.[0-9]+)?$/D', $position) || !is_finite((float) $position) || (float) $position > 1000000 || (int) $c > (int) $i || !preg_match('/^[0-9]+(?:[.,][0-9]+)?%?$/D', $ctr))
				{
					throw new \InvalidArgumentException('Invalid values');
				}
				$c = (int) $c; $i = (int) $i; $position = (float) $position;
				$rate = $i ? 100 * $c / $i : 0;
				$rows[$label] = ['LABEL' => $label, 'CLICKS' => $c, 'IMPRESSIONS' => $i, 'CTR' => round($rate, 2), 'POSITION' => round($position, 2), 'OPPORTUNITY' => $i >= 100 && $rate < 2];
				$clicks += $c; $impressions += $i; $weighted += $position * $i;
			}
			if (!$rows) { throw new \InvalidArgumentException('Empty report'); }
			$rows = array_values($rows);
			usort($rows, static function ($a, $b) { return $b['IMPRESSIONS'] <=> $a['IMPRESSIONS']; });
			return ['TYPE' => $types[$header[0]], 'COUNT' => count($rows), 'CLICKS' => $clicks, 'IMPRESSIONS' => $impressions, 'CTR' => $impressions ? round(100 * $clicks / $impressions, 2) : 0, 'POSITION' => $impressions ? round($weighted / $impressions, 2) : 0, 'ROWS' => $rows];
		}
		finally { fclose($stream); }
	}
}
