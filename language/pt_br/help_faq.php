<?php
/**
 * @copyright (c) Mundo phpBB
 * @license GPL-2.0-only
 * Visibility Center — bloco do FAQ do fórum (faq.php).
 */
if (!defined('IN_PHPBB'))
{
	exit;
}
$lang = array_merge($lang ?? [], [
	'VC_FAQ_BLOCK' => 'Descobrir tópicos',
	'VC_FAQ_DISCOVERY_QUESTION' => 'O que é a página Descobrir tópicos?',
	'VC_FAQ_DISCOVERY_ANSWER' => 'É uma página que reúne, em um só lugar, os tópicos mais ativos, populares e recentes do fórum. Para abri-la, use o link <strong>Descobrir tópicos</strong> na barra de navegação. Você pode ver todos os fóruns de uma vez ou filtrar por um fórum específico.',
	'VC_FAQ_RANKINGS_QUESTION' => 'Como os tópicos da página Descobrir tópicos são escolhidos?',
	'VC_FAQ_RANKINGS_ANSWER' => 'Os rankings usam os contadores do próprio fórum: número de visualizações, número de respostas e data da última mensagem. <strong>Ativos recentemente</strong> mostra tópicos com mensagens nos últimos 7 dias; <strong>Redescobrir tópicos antigos</strong> mostra tópicos bastante visualizados sem novas mensagens há mais de seis meses; <strong>Populares sem respostas</strong> mostra tópicos muito lidos que ainda esperam uma resposta. Nenhum dado de mecanismos de busca é usado.',
	'VC_FAQ_TRENDS_QUESTION' => 'O que significam as seções Em alta?',
	'VC_FAQ_TRENDS_ANSWER' => 'Elas mostram os tópicos cujo número de visualizações mais cresceu nos últimos 7 ou 30 dias, com base em uma contagem diária. Visualizações não são visitantes únicos: a mesma pessoa pode contar mais de uma vez.',
	'VC_FAQ_RELATED_QUESTION' => 'Como os Tópicos relacionados são escolhidos?',
	'VC_FAQ_RELATED_ANSWER' => 'Abaixo das mensagens de alguns tópicos aparece uma lista de <strong>Tópicos relacionados</strong>. Ela é montada comparando as palavras do título do tópico com os títulos de outros tópicos com atividade recente. A comparação é feita por palavras, não pelo assunto, por isso nem toda sugestão será exatamente sobre o mesmo tema.',
	'VC_FAQ_PRIVATE_QUESTION' => 'Por que alguns tópicos que eu consigo ler não aparecem nessas listas?',
	'VC_FAQ_PRIVATE_ANSWER' => 'A página Descobrir tópicos e os Tópicos relacionados mostram apenas conteúdo público, ou seja, tópicos que qualquer visitante pode ler sem se registrar. Tópicos de fóruns restritos a membros, grupos ou protegidos por senha nunca aparecem nessas listas, mesmo para quem tem acesso a eles.',
	'VC_FAQ_TITLES_QUESTION' => 'Como ajudar meu tópico a ser encontrado?',
	'VC_FAQ_TITLES_ANSWER' => 'Use um título claro e descritivo, com as palavras que alguém usaria para procurar o assunto. Títulos como “Ajuda” ou “Dúvida” dificultam as sugestões de tópicos relacionados e a localização do tópico nos mecanismos de busca. Explicar o problema na primeira mensagem também ajuda.',
]);
