<?php
if (!defined('IN_PHPBB'))
{
	exit;
}
if (empty($lang) || !is_array($lang))
{
	$lang = [];
}
$lang = array_merge($lang, [
	'VC_DISC_TITLE' => 'Descobrir tópicos',
	'VC_DISC_INTRO' => 'As discussões públicas mais ativas, populares e em alta, reunidas em um só lugar.',
	'VC_DISC_FILTER' => 'Filtrar por fórum',
	'VC_DISC_ALL' => 'Todos os fóruns',
	'VC_DISC_VIEWS' => 'Visualizações',
	'VC_DISC_REPLIES' => 'Respostas',
	'VC_DISC_EMPTY' => 'Nenhum tópico disponível.',
	'VC_DISC_ACTIVE' => 'Ativos recentemente (7 dias)',
	'VC_DISC_POPULAR' => 'Mais visualizados',
	'VC_DISC_DISCUSSED' => 'Mais discutidos',
	'VC_DISC_REDISCOVER' => 'Redescobrir tópicos antigos',
	'VC_DISC_UNANSWERED' => 'Populares sem respostas',
	'VC_DISC_RECENT' => 'Tópicos recentes',
	'VC_DISC_TREND_7' => 'Em alta: 7 dias',
	'VC_DISC_TREND_30' => 'Em alta: 30 dias',
	'VC_DISC_GROWTH' => 'Crescimento de visualizações',

	// 3.1.0
	'VC_DISC_LAST' => 'Última atividade',
	'VC_DISC_NOTE' => 'Os rankings usam os contadores do próprio fórum (visualizações, respostas e atividade), não dados de buscadores.',
	'VC_RELATED_TOPICS' => 'Tópicos relacionados',
]);
