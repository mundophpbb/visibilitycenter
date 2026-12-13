<?php
if (!defined('IN_PHPBB')) { exit; }
$lang = array_merge($lang ?? [], [
	'ACP_VISIBILITYCENTER_TITLE' => 'Visibility Center',
	'ACP_VC_TITLE' => 'Visibility Center', // legacy module name until migration v311 runs
	'ACP_VISIBILITYCENTER_SETTINGS' => 'Configurações de visibilidade',
	'VC_INTRO' => 'Metadados, sitemaps, auditorias e relatórios para o conteúdo que visitantes podem ler. Os metadados são emitidos para visitantes e robôs de busca reconhecidos. Desative recursos duplicados em outras extensões SEO.',
	'VC_ENABLED' => 'Ativar recursos da extensão',
	'VC_DESCRIPTION' => 'Meta descrições',
	'VC_OG' => 'Metadados Open Graph',
	'VC_CANONICAL' => 'URLs canônicas (experimental)',
	'VC_CANONICAL_EXPLAIN' => 'Mantenha desativado se outra extensão gerar URLs canônicas.',
	'VC_SCHEMA' => 'Dados estruturados de discussão (experimental)',
	'VC_SAVED' => 'Configurações salvas.',
	'VC_SITEMAP' => 'Sitemap XML',
	'VC_SITEMAP_EXPLAIN' => 'Inclui somente conteúdo acessível a visitantes. Gere o índice pelo link abaixo.',
	'VC_SITEMAP_URL' => 'Endereço do sitemap',
]);
