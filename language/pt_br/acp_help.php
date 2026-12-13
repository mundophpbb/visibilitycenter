<?php
/**
 * Visibility Center — ACP help. Generated from docs/*.txt by docs/build_help.py; edit the guide or tutorial and rebuild.
 */
if (!defined('IN_PHPBB')) { exit; }
if (empty($lang) || !is_array($lang)) { $lang = []; }

$lang = array_merge($lang, [
	'VC_HELP_PARTS' => 'GUIDE,GSC',
	'VC_HELP_PART_GUIDE' => 'Guia do Visibility Center 3.3.0',
	'VC_HELP_PART_GUIDE_INTRO' => '<p>Este guia explica cada área do Visibility Center no ACP: o que cada opção faz, como interpretar os resultados e o que fazer quando algo não funciona. A configuração do Google Search Console tem um tutorial próprio, também disponível na aba Ajuda da extensão.</p>',
	'VC_HELP_PART_GUIDE_SECTIONS' => 'INTRO,INSTALL,OVERVIEW,SETTINGS,METADATA,SITEMAP,DISCOVERY,RELATED,AUDIT,CONTENT,BATCH,SEO,LINKS,BROKEN,MAP,BOTS,TRENDS,MAINTENANCE,INTEGRATIONS,DATA,TROUBLE',
	'VC_HELP_INTRO_TITLE' => 'O que é o Visibility Center',
	'VC_HELP_INTRO_BODY' => '<p>O Visibility Center reúne, em uma única extensão, ferramentas para melhorar a forma como o conteúdo público do fórum é apresentado aos mecanismos de busca e aos próprios visitantes:</p>
<ul><li>Metadados: meta description, Open Graph, URL canônica e dados estruturados JSON-LD.</li><li>Sitemap XML com fóruns e tópicos públicos.</li><li>Uma página pública de descoberta e um bloco de tópicos relacionados.</li><li>Auditorias técnicas, de conteúdo e de links internos, todas somente de leitura.</li><li>Monitoramento de robôs, tendências de visualizações e análise de relatórios do Google Search Console.</li></ul>
<p>Um princípio vale para todos os recursos: o Visibility Center considera "público" apenas o que um visitante não registrado consegue ler. Fóruns sem permissão de leitura para o grupo Visitantes, fóruns protegidos por senha (ou dentro de um fórum protegido), tópicos não aprovados e tópicos movidos nunca entram em metadados, sitemap, descoberta ou auditorias.</p>
<p>Nenhum recurso altera mensagens, tópicos ou permissões. As auditorias apenas leem dados e sugerem pontos de revisão.</p>',
	'VC_HELP_INSTALL_TITLE' => 'Instalação e atualização',
	'VC_HELP_INSTALL_BODY' => '<h5>Requisitos</h5>
<ul><li>phpBB 3.3.x.</li><li>PHP 7.4 ou superior.</li><li>Extensão PHP DOM, apenas para a aba Compatibilidade SEO.</li><li>Extensões PHP cURL e OpenSSL, apenas para a API do Google Search Console.</li></ul>
<h5>Instalação</h5>
<ol><li>Envie a pasta para ext/mundophpbb/visibilitycenter.</li><li>No ACP, abra Personalizar &gt; Gerenciar extensões.</li><li>Ative o Visibility Center.</li><li>Abra Extensões &gt; Visibility Center.</li></ol>
<p>Após a instalação, todos os recursos públicos estão desligados. Apenas a manutenção automática vem ativada. Nada muda no fórum até você ligar o interruptor geral e as opções desejadas.</p>
<h5>Atualização</h5>
<ol><li>Desative a extensão em Gerenciar extensões (não use Excluir dados).</li><li>Substitua os arquivos da pasta ext/mundophpbb/visibilitycenter.</li><li>Ative a extensão novamente.</li></ol>
<p>Configurações, relatórios salvos e históricos são preservados. A versão 3.3.0 adiciona duas colunas à tabela de visitas de robôs; por isso, desative e ative a extensão ao atualizar para que a migração seja executada.</p>
<p>Se você usava a API do Search Console na versão 3.0.0, o caminho das credenciais passou a ser definido no config.php a partir da 3.1.0. Veja o tutorial do Google Search Console.</p>
<h5>Permissão</h5>
<p>O acesso ao Visibility Center exige a permissão de administrador que permite alterar as configurações do fórum (a_board).</p>',
	'VC_HELP_OVERVIEW_TITLE' => 'Visão geral',
	'VC_HELP_OVERVIEW_BODY' => '<p>A Visão geral é a primeira página da extensão e mostra o estado real dos recursos.</p>
<ul><li>Fóruns elegíveis: fóruns que um visitante consegue ler.</li><li>Tópicos públicos: tópicos aprovados e não movidos nesses fóruns.</li><li>Recursos ativos: quantos recursos estão efetivamente funcionando.</li></ul>
<p>Na lista Situação efetiva, cada recurso aparece como:</p>
<ul><li>Ativo: a opção está ligada e o interruptor geral também.</li><li>Pausado: a opção está ligada, mas o interruptor geral está desligado ou o fórum está desativado.</li><li>Inativo: a opção está desligada.</li></ul>
<p>Em Links rápidos ficam os endereços do sitemap e da página de descoberta, com botões para copiar e abrir. O botão Abrir só aparece quando o recurso está ativo.</p>
<p>Um recurso ativo não garante indexação: ele apenas fornece as informações aos buscadores.</p>',
	'VC_HELP_SETTINGS_TITLE' => 'Configurações de visibilidade',
	'VC_HELP_SETTINGS_BODY' => '<p>As opções estão agrupadas em cinco quadros. Depois de alterar, clique em Enviar.</p>
<h5>Geral</h5>
<ul><li>Ativar recursos da extensão: interruptor geral. Desligado, nenhum recurso público funciona, mesmo que as demais opções estejam marcadas. As ferramentas do ACP continuam disponíveis.</li></ul>
<h5>Metadados e dados estruturados</h5>
<ul><li>Meta descrições: resumo de até 160 caracteres para fóruns e tópicos.</li><li>Metadados Open Graph: título, resumo, endereço e nome do site para pré-visualizações em redes sociais e mensageiros.</li><li>Dados estruturados de discussão (experimental): bloco JSON-LD do tipo DiscussionForumPosting.</li><li>URLs canônicas (experimental): indica o endereço principal de cada página.</li></ul>
<h5>Sitemap</h5>
<ul><li>Sitemap XML: gera o índice de sitemaps.</li><li>Integrações de extensões no sitemap: inclui endereços declarados por outras extensões. Ative apenas se souber quais extensões fornecem esses endereços.</li></ul>
<h5>Tópicos relacionados e robôs</h5>
<ul><li>Tópicos relacionados e Máximo de tópicos relacionados (1 a 10).</li><li>Monitoramento de robôs.</li></ul>
<h5>Central de descoberta</h5>
<ul><li>Ativar central de descoberta, as seções exibidas e Tópicos por seção (1 a 20).</li></ul>
<h5>Evite duplicidade com outras extensões</h5>
<p>Se outra extensão de SEO já gera meta description, Open Graph, URL canônica, JSON-LD ou sitemap, desative o recurso equivalente em uma das duas. Duas tags canônicas ou dois blocos JSON-LD do mesmo tipo podem confundir os buscadores. A aba Compatibilidade SEO ajuda a detectar essas repetições.</p>',
	'VC_HELP_METADATA_TITLE' => 'Metadados e dados estruturados',
	'VC_HELP_METADATA_BODY' => '<h5>Quem recebe os metadados</h5>
<p>Os metadados são gerados para visitantes não registrados e para robôs reconhecidos pelo phpBB (contas do grupo Robôs). Usuários conectados não os recebem. Para conferir o resultado, abra o fórum em uma janela anônima e exiba o código-fonte da página.</p>
<p>São emitidos apenas em fóruns comuns (não em categorias nem links) e em tópicos aprovados de fóruns públicos.</p>
<h5>De onde vem a descrição</h5>
<ul><li>Em fóruns, da descrição do fórum.</li><li>Em tópicos, do texto da primeira mensagem.</li></ul>
<p>O texto é convertido em texto simples quando a mensagem contém apenas texto e formatação básica: negrito, itálico, sublinhado, tachado, cor, tamanho, links, e-mail, listas, smilies e emojis. Mensagens com citações, código, imagens, anexos ou BBCodes personalizados (como spoiler ou hide) não são convertidas, para evitar expor conteúdo oculto. Nesses casos, o título do tópico é usado como descrição.</p>
<h5>Open Graph</h5>
<p>Tópicos usam og:type=article e fóruns, website. Também são incluídos og:site_name e um cartão de resumo para o Twitter/X. A extensão não define imagem de pré-visualização.</p>
<h5>Dados estruturados</h5>
<p>O bloco JSON-LD é gerado somente na primeira página do tópico. Ele inclui o título, o autor, a data, o texto da primeira mensagem, as respostas visíveis nessa página que puderem ser convertidas e os contadores de respostas e visualizações. Se a primeira mensagem não puder ser convertida, o bloco não é gerado.</p>
<p>Você pode validar o resultado com o <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener">Teste de pesquisa aprimorada</a> do Google.</p>
<h5>URL canônica</h5>
<p>O phpBB 3.3 já gera a tag canônica de fóruns e tópicos (viewforum.php?f=… e viewtopic.php?t=…). Quando ela existe, a extensão não gera outra, evitando duas canônicas na mesma página; a opção só atua em páginas sem canônica. O og:url, o JSON-LD, o sitemap e os links da descoberta e dos tópicos relacionados usam o mesmo formato (viewtopic.php?t=…), para que os buscadores vejam um único endereço por tópico. Mantenha esta opção desligada se usar extensões que reescrevem URLs ou que já geram tags canônicas.</p>',
	'VC_HELP_SITEMAP_TITLE' => 'Sitemap XML',
	'VC_HELP_SITEMAP_BODY' => '<p>Com o interruptor geral e a opção Sitemap XML ligados, o índice fica disponível em um endereço como:</p>
<pre class="vc-help-code">https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>
<p>O índice aponta para:</p>
<ul><li>forums.xml: todos os fóruns públicos.</li><li>1.xml, 2.xml…: tópicos públicos, até 1.000 por arquivo, com a data da última mensagem.</li><li>extensions.xml: endereços de outras extensões, apenas quando as integrações estão ativas.</li></ul>
<p>O XML é gerado na hora, sempre com as permissões de visitante, mesmo que você esteja conectado. Não há cache: alterações de permissão aparecem imediatamente.</p>
<p>A data de modificação de cada tópico corresponde à última mensagem, e não a edições posteriores.</p>
<p>Quando o recurso está desligado ou o fórum está desativado, o endereço responde com erro 404. Se as permissões de visitante não puderem ser carregadas, responde com erro 503.</p>
<p>Para enviar o sitemap ao Google, siga o tutorial do Google Search Console. Você também pode declará-lo no robots.txt:</p>
<pre class="vc-help-code">Sitemap: https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>',
	'VC_HELP_DISCOVERY_TITLE' => 'Central de descoberta',
	'VC_HELP_DISCOVERY_BODY' => '<p>A central de descoberta é uma página pública que reúne rankings de tópicos. Quando ativa, um link Descobrir tópicos aparece na barra de navegação do fórum.</p>
<p>Seções disponíveis:</p>
<ul><li>Ativos recentemente: tópicos com mensagens nos últimos 7 dias.</li><li>Mais visualizados: maior número de visualizações.</li><li>Mais discutidos: maior número de respostas.</li><li>Redescobrir tópicos antigos: sem atividade há mais de 180 dias e com pelo menos 100 visualizações.</li><li>Populares sem respostas: nenhuma resposta e pelo menos 100 visualizações.</li><li>Tópicos recentes: os mais novos.</li><li>Em alta (7 e 30 dias): crescimento de visualizações, quando as tendências estão ativas e marcadas como públicas.</li></ul>
<p>Cada seção mostra de 1 a 20 tópicos, conforme a opção Tópicos por seção. O visitante pode filtrar por fórum.</p>
<p>A página respeita as permissões de quem a visualiza, dentro do conjunto de fóruns públicos: um membro conectado não vê ali tópicos de fóruns privados, mesmo que tenha acesso a eles. Os rankings usam os contadores do próprio phpBB, não dados de buscadores.</p>',
	'VC_HELP_RELATED_TITLE' => 'Tópicos relacionados',
	'VC_HELP_RELATED_BODY' => '<p>Com a opção ativa, um bloco Tópicos relacionados aparece abaixo das mensagens de tópicos públicos, para todos os leitores.</p>
<p>As sugestões comparam as palavras do título (com 4 letras ou mais) com os títulos de até 500 tópicos públicos com atividade recente. A comparação é por palavras, não por significado: títulos muito curtos ou genéricos produzem poucas sugestões. Quando não há nenhuma correspondência, o bloco não aparece.</p>
<p>Títulos descritivos melhoram tanto as sugestões quanto a presença nos buscadores.</p>',
	'VC_HELP_AUDIT_TITLE' => 'Auditoria técnica',
	'VC_HELP_AUDIT_BODY' => '<p>Verifica até 500 dos tópicos públicos mais recentes e aponta:</p>
<ul><li>Títulos com menos de 15 caracteres.</li><li>Títulos duplicados dentro da amostra.</li><li>Tópicos em que a descrição usa o título, porque a primeira mensagem tem formatação que não pode ser convertida.</li><li>Primeira mensagem sem texto.</li></ul>
<p>O resultado também lista as configurações atuais de metadados e sitemap. Clique em Executar auditoria para atualizar; nada é gravado.</p>
<p>Os achados são heurísticas: um título curto ou uma descrição baseada no título não são erros, apenas pontos a revisar.</p>',
	'VC_HELP_CONTENT_TITLE' => 'Auditoria de conteúdo',
	'VC_HELP_CONTENT_BODY' => '<p>Oferece sugestões editoriais para até 500 tópicos públicos, escolhidos entre os mais visualizados ou os mais recentes. Os filtros permitem ajustar:</p>
<ul><li>Mínimo de visualizações para considerar um tópico popular.</li><li>Dias sem atividade para considerar um tópico parado.</li><li>Mínimo de caracteres em texto simples.</li></ul>
<p>Achados possíveis:</p>
<ul><li>Popular sem respostas: um bom candidato a receber uma resposta da equipe.</li><li>Popular sem atividade recente: pode merecer uma atualização.</li><li>Texto simples curto: a primeira mensagem tem pouco conteúdo.</li><li>Texto inicial idêntico: mensagens iguais dentro da amostra, como cópias ou modelos.</li></ul>
<p>Mensagens com citações, código, imagens ou BBCodes personalizados ficam fora das verificações de tamanho e de texto idêntico. Visualizações são acumuladas, não visitantes únicos.</p>',
	'VC_HELP_BATCH_TITLE' => 'Auditoria em lotes',
	'VC_HELP_BATCH_BODY' => '<p>Analisa todos os tópicos públicos, em lotes de 100, sem o limite de 500 das outras auditorias.</p>
<ol><li>Clique em Iniciar auditoria.</li><li>Clique em Processar próximo lote quantas vezes for necessário.</li><li>Acompanhe a barra de progresso até aparecer Concluída.</li></ol>
<p>O progresso fica salvo: sair da página apenas pausa a análise, que pode ser retomada depois. São exibidas as 20 análises mais recentes, apenas com totais. Critérios fixos: 100 visualizações, 180 dias e 100 caracteres. A detecção de títulos ou textos duplicados não faz parte desta auditoria.</p>
<p>O total esperado é estimado no início; se tópicos forem criados ou permissões mudarem durante a análise, a porcentagem pode variar. Para excluir uma análise, marque Confirmar exclusão e clique em Excluir.</p>',
	'VC_HELP_SEO_TITLE' => 'Compatibilidade SEO',
	'VC_HELP_SEO_BODY' => '<p>Ajuda a encontrar conflitos entre o Visibility Center, o estilo e outras extensões, a partir do HTML de uma página.</p>
<ol><li>Abra uma página pública do fórum em uma janela anônima.</li><li>Exiba o código-fonte (Ctrl+U na maioria dos navegadores) e copie tudo.</li><li>Cole no campo Código-fonte da página.</li><li>Opcionalmente, cole o conteúdo do robots.txt do site.</li><li>Clique em Executar auditoria.</li></ol>
<p>São apontados: meta description ausente ou repetida, várias tags canônicas ou valores diferentes, canônica vazia, diretivas noindex e nofollow, links com identificador de sessão (sid), blocos JSON-LD inválidos ou repetidos, regras Disallow: / e declarações de sitemap no robots.txt.</p>
<p>Copie o código-fonte, e não o texto da página nem o HTML do inspetor do navegador, que já foi modificado por scripts. Nada é armazenado e nenhuma requisição é feita. Os resultados são indícios: a extensão não verifica cabeçalhos HTTP nem regras específicas de cada robô.</p>',
	'VC_HELP_LINKS_TITLE' => 'Sugestões de links internos',
	'VC_HELP_LINKS_BODY' => '<p>Informe o ID de um tópico público (o número após t= no endereço) e clique em Executar auditoria. A extensão lista até 10 tópicos com títulos semelhantes, que podem ser citados no tópico para fortalecer os links internos.</p>
<p>O critério é o mesmo do bloco de tópicos relacionados. Se o tópico não for público, aparece a mensagem Tópico público não encontrado.</p>',
	'VC_HELP_BROKEN_TITLE' => 'Links internos quebrados',
	'VC_HELP_BROKEN_BODY' => '<p>Procura, em mensagens públicas aprovadas, links para tópicos, mensagens, fóruns ou anexos do próprio fórum que não existem mais, além de links para tópicos movidos.</p>
<ol><li>Escolha o tipo de destino ou Todos os tipos.</li><li>Clique em Iniciar análise.</li><li>Use Processar próximo lote para avançar de 100 em 100 mensagens.</li></ol>
<p>Os resultados mostram apenas o lote atual e não são guardados. A coluna Mensagem de origem leva à mensagem que contém o link.</p>
<p>Apenas endereços nativos do fórum são reconhecidos. Não são feitas requisições HTTP: a extensão não testa sites externos, a existência física de arquivos de anexo nem se o destino é público. Cada lote mostra até 200 ocorrências e considera até 100 endereços por mensagem.</p>',
	'VC_HELP_MAP_TITLE' => 'Mapa de referências entre tópicos',
	'VC_HELP_MAP_BODY' => '<p>Mostra quantos tópicos diferentes citam cada tópico (referências recebidas) e quantos cada tópico cita (referências enviadas).</p>
<ol><li>Clique em Iniciar auditoria.</li><li>Clique em Processar próximo lote até a análise ser concluída.</li><li>Use o filtro Sem referências recebidas detectadas para ver tópicos que nenhum outro cita.</li><li>Clique em Sugestões relacionadas, na linha de um tópico, para ver tópicos com títulos semelhantes que poderiam citá-lo.</li></ol>
<p>O mapa fica salvo no banco de dados. Para reconstruí-lo depois de muitas mudanças, exclua-o com confirmação e inicie novamente.</p>
<p>Um tópico sem referências é um candidato, não um órfão confirmado: links de navegação, endereços reescritos e edições posteriores à análise não são considerados. As permissões são conferidas novamente ao exibir o resultado.</p>',
	'VC_HELP_BOTS_TITLE' => 'Monitoramento de robôs',
	'VC_HELP_BOTS_BODY' => '<p>Registra visitas de robôs a fóruns e tópicos públicos. A aba mostra os totais por categoria, as visitas por robô nos últimos 30 dias e os 100 eventos mais recentes. Clique em uma categoria para filtrar as tabelas.</p>
<p>Os robôs são reconhecidos de duas formas:</p>
<ul><li>Robôs cadastrados no phpBB (Geral &gt; Robôs): reconhecidos pelo user agent e pelo IP cadastrados ali.</li><li>Catálogo da extensão: mais de 100 assinaturas de user agent, reconhecidas mesmo quando o phpBB trata o visitante como convidado. Incluem buscadores (Google, Bing, Yandex, Baidu, DuckDuckGo, Apple, Petal, Seznam, Naver…), robôs de IA (GPTBot, ChatGPT-User, OAI-SearchBot, ClaudeBot, PerplexityBot, Google-CloudVertexBot, Meta, Bytespider, Amazonbot, Common Crawl…), ferramentas de SEO (Ahrefs, Semrush, Majestic, Moz…), redes sociais e prévias de link (Facebook, X, LinkedIn, WhatsApp, Telegram, Discord…) e arquivos da web.</li></ul>
<p>Visitantes cujo user agent se identifica como bot, crawler ou spider, mas que não estão no catálogo, aparecem em Outros robôs com o nome informado por eles. Robôs marcados com asterisco foram reconhecidos só pelo catálogo: para o phpBB eles são convidados.</p>
<h5>Robôs que o phpBB não reconhece</h5>
<p>O quadro lista os robôs do catálogo que não correspondem a nenhum user agent cadastrado no phpBB. Marque os desejados e clique em Cadastrar selecionados no phpBB. Eles são criados como na página Geral &gt; Robôs (grupo Robôs, ativos, sem IP), o que faz o phpBB gerar links sem identificador de sessão para eles e mostrá-los em Quem está online. Buscadores e IA vêm marcados. Para remover ou desativar um robô cadastrado, use a página Robôs do phpBB.</p>
<p>A identidade não é verificada de forma independente: qualquer um pode usar o user agent de um buscador ou de um robô de IA.</p>
<p>São gravados apenas o nome e a categoria do robô identificado, a conta do robô no phpBB (quando existe), a data, o tipo e o ID da página; IPs e user agents completos não são armazenados. Os registros duram 30 dias. Em fóruns com muito tráfego de robôs, acompanhe o crescimento da tabela.</p>
<p>Para apagar tudo, marque a confirmação na área Excluir dados e clique em Limpar registros.</p>',
	'VC_HELP_TRENDS_TITLE' => 'Tendências de visualizações',
	'VC_HELP_TRENDS_BODY' => '<p>Guarda uma amostra diária do contador de visualizações dos tópicos públicos e mostra quais mais cresceram em 7 e 30 dias.</p>
<ol><li>Marque Sim em Coletar amostras diárias de visualizações.</li><li>Opcionalmente, marque Exibir tendências na descoberta.</li><li>Ajuste a Retenção (31 a 365 dias; padrão 60).</li><li>Clique em Enviar.</li></ol>
<p>A coleta é feita pelo cron do phpBB, em lotes de até 500 tópicos, no máximo uma vez por minuto, recomeçando a cada novo dia UTC. Os rankings comparam a amostra de ontem com a de 7 ou 30 dias antes, por isso só aparecem depois de 8 e 31 dias de coleta.</p>
<p>Tópicos sem uma das amostras ou sem crescimento não aparecem. Em fóruns grandes com pouco tráfego, o cron pode não completar o dia; nesse caso, configure o cron do sistema no phpBB. Dias incompletos não são preenchidos depois.</p>',
	'VC_HELP_MAINTENANCE_TITLE' => 'Manutenção',
	'VC_HELP_MAINTENANCE_BODY' => '<p>A manutenção remove registros de robôs com mais de 30 dias.</p>
<ul><li>Manutenção automática: tarefa do cron do phpBB executada no máximo uma vez por hora. Ativada por padrão. Funciona mesmo com o monitoramento de robôs desligado.</li><li>Limpar registros expirados agora: executa a limpeza imediatamente, sem apagar registros recentes.</li></ul>
<p>Com a manutenção automática desligada, a limpeza continua acontecendo durante visitas de robôs e ao abrir a aba de robôs no ACP, no máximo uma vez por hora.</p>
<p>A página mostra a última execução do cron e a última limpeza. Se a data do cron nunca muda, verifique se o cron do phpBB está funcionando.</p>',
	'VC_HELP_INTEGRATIONS_TITLE' => 'Integração com outras extensões',
	'VC_HELP_INTEGRATIONS_BODY' => '<p>Outras extensões podem acrescentar endereços públicos ao sitemap, como páginas de um portal ou de uma galeria. Esta seção é voltada a desenvolvedores.</p>
<p>A extensão provedora escuta o evento mundophpbb.visibilitycenter.collect_public_urls e acrescenta itens ao array entries:</p>
<pre class="vc-help-code">public function collect_public_urls($event)
{
    $entries = $event[\'entries\'];
    foreach ($this-&gt;get_guest_accessible_urls() as $url)
    {
        $entries[] = [\'url\' =&gt; $url, \'guest_public\' =&gt; true];
    }
    $event[\'entries\'] = $entries;
}</pre>
<p>O método get_guest_accessible_urls() é apenas um exemplo: cada provedora calcula seus próprios endereços usando as permissões de visitante, nunca as do usuário atual.</p>
<p>Regras aplicadas pelo Visibility Center:</p>
<ul><li>Apenas itens com guest_public igual a true são aceitos.</li><li>O endereço precisa ser absoluto e começar pelo endereço do fórum.</li><li>Endereços com âncora (#), usuário e senha, caminhos relativos ou parâmetros como sid, token, key e password são descartados.</li><li>São considerados até 1.000 itens; duplicados são removidos.</li></ul>
<p>A extensão confia na declaração da provedora: ela não testa o acesso real nem o código HTTP. Depois de instalar uma provedora confiável, ative Integrações de extensões no sitemap. Sem provedoras, o extensions.xml fica vazio, o que é esperado.</p>',
	'VC_HELP_DATA_TITLE' => 'Dados armazenados e privacidade',
	'VC_HELP_DATA_BODY' => '<p>O Visibility Center grava apenas:</p>
<ul><li>Visitas de robôs: conta, data, tipo e ID da página, por 30 dias.</li><li>Auditorias em lotes: apenas totais, sem lista de tópicos.</li><li>Mapa de referências: pares de IDs de tópicos.</li><li>Amostras diárias de visualizações: ID do tópico, dia e contador, pelo tempo de retenção escolhido.</li><li>Relatórios do Search Console salvos no histórico.</li></ul>
<p>Nenhum dado pessoal de usuários é coletado, e nenhuma requisição externa é feita, exceto a consulta à API do Google iniciada manualmente pelo administrador.</p>
<p>Para remover tudo, desative a extensão e use Excluir dados em Gerenciar extensões. As tabelas e configurações da extensão são apagadas; a constante do config.php, se existir, deve ser removida manualmente.</p>',
	'VC_HELP_TROUBLE_TITLE' => 'Solução de problemas',
	'VC_HELP_TROUBLE_BODY' => '<h5>Os metadados não aparecem no código-fonte</h5>
<ul><li>Confira se está desconectado (janela anônima) e se o interruptor geral está ligado.</li><li>Verifique se o grupo Visitantes pode ver e ler o fórum e todos os fóruns acima dele.</li><li>Fóruns com senha e o fórum desativado não recebem metadados.</li><li>Limpe o cache do phpBB após trocar arquivos do estilo.</li></ul>
<h5>A descrição é igual ao título</h5>
<p>A primeira mensagem contém formatação que não pode ser convertida com segurança. Veja a seção de metadados.</p>
<h5>O link Descobrir tópicos não aparece</h5>
<p>A central de descoberta e o interruptor geral precisam estar ativos. Estilos muito diferentes do prosilver podem não ter o ponto de inserção na barra de navegação; o endereço da página continua funcionando e pode ser adicionado ao menu manualmente.</p>
<h5>A Visão geral mostra "—" em Fóruns elegíveis</h5>
<p>As permissões do usuário Anônimo não puderam ser carregadas. Verifique se a conta Anônimo existe e se pertence ao grupo Visitantes.</p>
<h5>As tendências ficam vazias</h5>
<p>São necessárias amostras dos dois dias comparados. Aguarde pelo menos 8 dias de coleta para o ranking de 7 dias, e 31 dias para o de 30 dias. Confira também se a data em Última coleta avança.</p>
<h5>A Compatibilidade SEO mostra um erro</h5>
<p>O código colado pode ultrapassar 2 MiB, estar vazio ou o PHP pode não ter a extensão DOM.</p>
<h5>O nome da categoria aparece como uma chave em maiúsculas</h5>
<p>Acontece quando os arquivos foram substituídos sem desativar e reativar a extensão. Abra a página do Visibility Center uma vez: a extensão corrige os nomes automaticamente. Se persistir, desative e reative a extensão.</p>',
	'VC_HELP_PART_GSC' => 'Tutorial — Configurando o Google Search Console no Visibility Center',
	'VC_HELP_PART_GSC_INTRO' => '<p>Neste tutorial, vamos aprender a configurar o Google Search Console, registrar o sitemap do fórum e utilizar os recursos de análise disponibilizados pelo Visibility Center.</p>
<p>Revisado para o Visibility Center 3.2.0. Se você usava a integração com a API na versão 3.0.0, leia a Etapa 7 da seção 7: o caminho das credenciais agora é definido no config.php, e não mais em uma variável de ambiente.</p>',
	'VC_HELP_PART_GSC_SECTIONS' => 'GSC_ABOUT,GSC_REGISTER,GSC_VERIFY,GSC_SITEMAP,GSC_METRICS,GSC_CSV,GSC_API,GSC_HISTORY,GSC_DISCONNECT,GSC_TROUBLE',
	'VC_HELP_GSC_ABOUT_TITLE' => 'O que é o Google Search Console?',
	'VC_HELP_GSC_ABOUT_BODY' => '<p>O Google Search Console é uma ferramenta gratuita disponibilizada pelo Google que permite aos administradores acompanhar a presença de seus sites nos resultados de pesquisa.</p>
<p>Com essa ferramenta, é possível:</p>
<ul><li>Descobrir quais páginas aparecem nas pesquisas do Google.</li><li>Conhecer as palavras-chave utilizadas pelos visitantes.</li><li>Acompanhar cliques e impressões.</li><li>Conhecer a posição média das páginas nos resultados de pesquisa.</li><li>Identificar problemas de indexação.</li><li>Enviar sitemaps.</li><li>Inspecionar URLs individuais.</li><li>Identificar problemas de rastreamento.</li><li>Acompanhar a evolução da visibilidade do site.</li></ul>
<p>O Visibility Center complementa essa ferramenta, permitindo analisar, guardar e comparar relatórios de desempenho diretamente no painel administrativo do phpBB.</p>',
	'VC_HELP_GSC_REGISTER_TITLE' => 'Registrando seu fórum no Google Search Console',
	'VC_HELP_GSC_REGISTER_BODY' => '<ol><li>Acesse: <a href="https://search.google.com/search-console" target="_blank" rel="noopener">Google Search Console</a></li><li>Entre utilizando sua conta Google.</li><li>Clique em Adicionar propriedade.</li><li>Escolha um dos métodos de registro apresentados.</li></ol>
<h5>Propriedade de domínio</h5>
<p>Exemplo:</p>
<pre class="vc-help-code">example.com</pre>
<p>Essa opção engloba todos os subdomínios e protocolos do domínio. A verificação é realizada através do DNS.</p>
<h5>Propriedade de prefixo de URL</h5>
<p>Exemplo:</p>
<pre class="vc-help-code">https://example.com/forum/</pre>
<p>Essa opção permite acompanhar um endereço específico, incluindo seu protocolo e caminho.</p>
<p>A verificação poderá ser realizada através dos métodos disponibilizados pelo Google, como arquivo HTML, meta tag ou DNS.</p>
<h5>Qual opção escolher?</h5>
<p>Se você possui acesso ao gerenciamento de DNS do seu domínio, a propriedade de domínio é uma boa escolha para acompanhar todo o site.</p>
<p>Caso queira acompanhar especificamente o fórum instalado em um subdiretório, poderá utilizar a propriedade de prefixo de URL.</p>',
	'VC_HELP_GSC_VERIFY_TITLE' => 'Verificando a propriedade',
	'VC_HELP_GSC_VERIFY_BODY' => '<p>Para utilizar a verificação através de um registro DNS:</p>
<ol><li>Copie o registro TXT fornecido pelo Google.</li><li>Acesse o painel de gerenciamento DNS do seu domínio.</li><li>Adicione um novo registro do tipo TXT.</li><li>Informe o nome e o valor conforme as instruções do Google.</li><li>Salve o registro.</li><li>Retorne ao Google Search Console.</li><li>Clique em Verificar.</li></ol>
<p>A propagação do DNS poderá levar algum tempo.</p>
<p>Caso utilize a verificação por arquivo HTML, envie o arquivo fornecido pelo Google para o local indicado durante a verificação.</p>
<p>Não remova o arquivo ou registro utilizado após confirmar a propriedade, pois o Google poderá verificar novamente sua existência.</p>
<p>Documentação oficial: <a href="https://support.google.com/webmasters/answer/9008080?hl=pt-BR" target="_blank" rel="noopener">Verificar a propriedade de um site</a></p>',
	'VC_HELP_GSC_SITEMAP_TITLE' => 'Configurando o sitemap do Visibility Center',
	'VC_HELP_GSC_SITEMAP_BODY' => '<p>O sitemap é um arquivo XML que auxilia os mecanismos de pesquisa na descoberta dos conteúdos públicos de um site.</p>
<p>O Visibility Center gera automaticamente um índice de sitemaps contendo os fóruns e tópicos que um visitante não registrado consegue ler. Fóruns protegidos por senha, tópicos não aprovados e tópicos movidos ficam de fora.</p>
<p>Para habilitar:</p>
<ol><li>Acesse o ACP do phpBB.</li><li>Abra Extensões &gt; Visibility Center.</li><li>No menu lateral, em Geral, clique em Configurações de visibilidade.</li><li>No grupo Geral, marque Sim em Ativar recursos da extensão.</li><li>No grupo Sitemap, marque Sim em Sitemap XML.</li><li>Clique em Enviar.</li><li>Volte à Visão geral e use o botão Copiar ao lado de Endereço do sitemap.</li></ol>
<p>O endereço normalmente seguirá um formato semelhante a este:</p>
<pre class="vc-help-code">https://example.com/forum/app.php/visibility/sitemap/index.xml</pre>
<p>O endereço poderá variar conforme o domínio e a pasta do seu phpBB. Utilize sempre o endereço apresentado pela extensão.</p>
<h5>Enviando o sitemap ao Google</h5>
<ol><li>Acesse o Google Search Console.</li><li>Selecione a propriedade correspondente ao fórum.</li><li>Abra a seção Sitemaps.</li><li>Informe o endereço do sitemap conforme solicitado pelo Google.</li><li>Clique em Enviar.</li><li>Acompanhe posteriormente o resultado do processamento.</li></ol>
<p>Antes de enviar, recomendamos abrir o endereço do sitemap em uma janela anônima do navegador e verificar se o XML está acessível sem autenticação. Se aparecer um erro 404, confira se as duas opções acima estão ativas e se o fórum não está desativado.</p>
<p>Não é necessário enviar individualmente todos os arquivos XML que fazem parte do índice principal. O índice aponta para um arquivo de fóruns e para arquivos de tópicos com até 1.000 endereços cada.</p>
<p><strong>Importante:</strong> o envio de um sitemap facilita a descoberta das páginas, mas não garante que todas serão indexadas.</p>',
	'VC_HELP_GSC_METRICS_TITLE' => 'Entendendo as métricas do Google Search Console',
	'VC_HELP_GSC_METRICS_BODY' => '<h5>Impressões</h5>
<p>Representam as ocorrências contabilizadas pelo Google em que um resultado relacionado ao seu site foi apresentado nas pesquisas, conforme as regras de cada tipo de resultado.</p>
<h5>Cliques</h5>
<p>Representam os cliques contabilizados nos resultados de pesquisa que direcionam os usuários para o site.</p>
<h5>CTR — Click Through Rate</h5>
<p>Representa a proporção entre cliques e impressões.</p>
<p>Exemplo:</p>
<pre class="vc-help-code">Impressões: 10.000
Cliques: 500

CTR: 5%</pre>
<p>Um CTR baixo pode indicar uma oportunidade de revisão dos títulos e descrições, embora também dependa da posição, do tipo de pesquisa e da intenção dos usuários.</p>
<h5>Posição média</h5>
<p>Representa a posição média do resultado mais bem posicionado do site ou da página, conforme o agrupamento utilizado no relatório.</p>
<p>Uma posição média numericamente menor geralmente representa uma melhora no posicionamento.</p>
<h5>Consultas</h5>
<p>São os termos pesquisados pelos usuários que geraram informações de desempenho para o site.</p>
<h5>Páginas</h5>
<p>São os endereços do site associados aos dados de desempenho nos resultados de pesquisa.</p>',
	'VC_HELP_GSC_CSV_TITLE' => 'Utilizando a importação manual de CSV',
	'VC_HELP_GSC_CSV_BODY' => '<p>Este é o método mais simples para utilizar os recursos do Google Search Console no Visibility Center.</p>
<p>Não é necessário configurar uma API ou criar credenciais no Google Cloud. A importação não faz nenhuma conexão com o Google.</p>
<h5>Exportando os relatórios</h5>
<ol><li>Acesse o Google Search Console.</li><li>Selecione a propriedade do fórum.</li><li>Abra Desempenho &gt; Resultados da pesquisa.</li><li>Escolha o período desejado e anote as datas inicial e final.</li><li>Verifique os filtros aplicados.</li><li>Clique em Exportar.</li><li>Selecione a opção CSV.</li><li>Extraia os arquivos do pacote disponibilizado pelo Google.</li></ol>
<p>Dependendo do idioma utilizado, poderão ser encontrados arquivos com nomes semelhantes a:</p>
<ul><li>Queries.csv ou Consultas.csv — Consultas de pesquisa.</li><li>Pages.csv ou Páginas.csv — Páginas.</li><li>Countries.csv — Países.</li><li>Devices.csv — Dispositivos.</li><li>Chart.csv — Dados do gráfico.</li></ul>
<p>O Visibility Center aceita apenas os relatórios de consultas e de páginas. Os arquivos de países, dispositivos e gráfico são recusados.</p>
<p>O arquivo deve estar em UTF-8, com até 2 MiB e até 1.000 linhas. Cabeçalhos em inglês e em português são reconhecidos, e tanto vírgula quanto ponto e vírgula funcionam como separador.</p>
<h5>Importando no Visibility Center</h5>
<ol><li>Acesse o ACP do phpBB.</li><li>Abra Extensões &gt; Visibility Center.</li><li>No menu lateral, em Análises, clique em Google Search Console.</li><li>No quadro Importar exportação CSV, selecione o arquivo de consultas ou de páginas.</li><li>Informe o início e o fim do período exportado.</li><li>Opcionalmente, marque Salvar relatório no histórico.</li><li>Clique em Analisar relatório.</li></ol>
<p>As datas só são obrigatórias quando o relatório for salvo no histórico. Se faltarem, a análise é exibida normalmente e apenas o salvamento falha, com um aviso.</p>
<p>A extensão apresentará as métricas calculadas a partir dos registros importados:</p>
<ul><li>Linhas importadas, cliques e impressões somados.</li><li>CTR calculado sobre os totais.</li><li>Posição média ponderada pelas impressões de cada linha.</li><li>A coluna Oportunidade de revisão, marcada em linhas com pelo menos 100 impressões e CTR inferior a 2%.</li></ul>
<p>Os totais se referem apenas às linhas presentes no arquivo, e não à propriedade inteira. O Google limita a exportação às linhas mais relevantes, por isso os números podem ser menores que os exibidos no gráfico do Search Console.</p>',
	'VC_HELP_GSC_API_TITLE' => 'Configurando a integração direta com a API',
	'VC_HELP_GSC_API_BODY' => '<p>A integração direta permite consultar os dados do Google Search Console sem precisar exportar arquivos CSV manualmente.</p>
<p>Este recurso é opcional e recomendado para administradores que possuem acesso aos arquivos do servidor de hospedagem.</p>
<h5>Requisitos</h5>
<ul><li>Uma propriedade configurada no Google Search Console.</li><li>Uma conta Google com acesso administrativo à propriedade.</li><li>Um projeto no Google Cloud.</li><li>Google Search Console API habilitada.</li><li>Uma conta de serviço.</li><li>PHP com as extensões cURL e OpenSSL disponíveis.</li><li>Permissão para editar o arquivo config.php do phpBB e para guardar um arquivo fora da pasta pública.</li><li>Conexão HTTPS de saída permitida pelo servidor.</li></ul>
<h4>Etapa 1 — Criar um projeto no Google Cloud</h4>
<ol><li>Acesse: <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">Google Cloud Console</a></li><li>Clique no seletor de projetos.</li><li>Selecione Novo projeto.</li><li>Informe um nome para o projeto.</li></ol>
<p>Exemplo:</p>
<pre class="vc-help-code">Visibility Center</pre>
<p>Conclua a criação e selecione o novo projeto.</p>
<h4>Etapa 2 — Habilitar a API</h4>
<ol><li>No Google Cloud Console, acesse APIs e serviços.</li><li>Abra a Biblioteca de APIs.</li><li>Pesquise por Google Search Console API.</li><li>Selecione a API.</li><li>Clique em Ativar.</li></ol>
<p>Acesso direto: <a href="https://console.cloud.google.com/apis/library/searchconsole.googleapis.com" target="_blank" rel="noopener">Google Search Console API</a></p>
<h4>Etapa 3 — Criar uma conta de serviço</h4>
<ol><li>No Google Cloud Console, acesse IAM e administrador.</li><li>Selecione Contas de serviço.</li><li>Clique em Criar conta de serviço.</li><li>Informe um nome.</li><li>Conclua a criação.</li></ol>
<p>Exemplo de nome:</p>
<pre class="vc-help-code">visibility-center</pre>
<p>Será criado um endereço semelhante a:</p>
<pre class="vc-help-code">visibility-center@nome-do-projeto.iam.gserviceaccount.com</pre>
<p>Esse endereço será utilizado para conceder acesso à propriedade do Search Console.</p>
<p>Não é necessário conceder papéis administrativos amplos à conta de serviço no projeto Google Cloud apenas para consultar os relatórios do Search Console.</p>
<h4>Etapa 4 — Gerar as credenciais JSON</h4>
<ol><li>Selecione a conta de serviço criada.</li><li>Acesse a aba Chaves.</li><li>Clique em Adicionar chave.</li><li>Selecione Criar nova chave.</li><li>Escolha o formato JSON.</li><li>Clique em Criar.</li><li>Salve o arquivo em um local seguro.</li></ol>
<p>Caso a criação de chaves esteja bloqueada por uma política da organização, consulte o administrador responsável ou utilize a importação manual de CSV.</p>
<p><strong><span style="color:#BF0000">ATENÇÃO: o arquivo JSON contém uma chave privada e não deve ser compartilhado, publicado ou enviado para um repositório GitHub.</span></strong></p>
<h4>Etapa 5 — Autorizar a conta de serviço no Search Console</h4>
<p>A criação da conta de serviço no Google Cloud não concede automaticamente acesso aos dados do fórum.</p>
<p>É necessário autorizar essa conta na propriedade correspondente.</p>
<ol><li>Acesse o Google Search Console.</li><li>Selecione a propriedade do fórum.</li><li>Abra Configurações.</li><li>Acesse Usuários e permissões.</li><li>Clique em Adicionar usuário.</li><li>Informe o endereço da conta de serviço.</li><li>Conceda a permissão Restrita, suficiente para consultar os relatórios de desempenho.</li><li>Salve.</li></ol>
<p>Não é necessário tornar a conta de serviço proprietária da propriedade. O Visibility Center aceita propriedades em que a conta seja proprietária, usuário completo ou usuário restrito; propriedades apenas pendentes de verificação não aparecem na lista.</p>
<p>O Visibility Center utiliza o seguinte escopo OAuth 2.0:</p>
<pre class="vc-help-code">https://www.googleapis.com/auth/webmasters.readonly</pre>
<p>Isso limita a integração às operações de leitura autorizadas.</p>
<h4>Etapa 6 — Armazenar o arquivo JSON no servidor</h4>
<p>O arquivo de credenciais deverá ser armazenado fora do diretório público da hospedagem.</p>
<p>Exemplo de estrutura:</p>
<pre class="vc-help-code">/home/usuario/
    private/
        google-search-console.json
    public_html/
        forum/
            ext/
            styles/
            config.php</pre>
<p>Nesse exemplo, o arquivo de credenciais está fora do diretório public_html.</p>
<p>Certifique-se de que apenas o usuário responsável pela administração e o processo PHP autorizado possam ler o arquivo. Em servidores Linux, permissões como 600 ou 640 costumam ser adequadas, conforme o usuário que executa o PHP.</p>
<p>Não envie o JSON para o diretório da extensão, pasta de anexos, diretório público ou repositório Git. O arquivo deve ter no máximo 64 KiB, o que corresponde a qualquer chave gerada pelo Google.</p>
<h4>Etapa 7 — Informar o caminho no config.php</h4>
<p>A partir da versão 3.1.0, o Visibility Center lê o caminho das credenciais da constante:</p>
<pre class="vc-help-code">VC_GOOGLE_CREDENTIALS</pre>
<p>Ela deve ser definida no arquivo config.php, na pasta raiz do phpBB. Abra o arquivo em um editor de texto e acrescente uma linha ao final, com o caminho absoluto do arquivo JSON:</p>
<pre class="vc-help-code">define(\'VC_GOOGLE_CREDENTIALS\', \'/home/usuario/private/google-search-console.json\');</pre>
<p>Cuidados ao editar o config.php:</p>
<ul><li>Faça uma cópia do arquivo antes de alterá-lo.</li><li>Use aspas simples e termine a linha com ponto e vírgula.</li><li>Se o arquivo terminar com a marca de fechamento do PHP, coloque a linha antes dela.</li><li>Salve o arquivo em UTF-8 sem BOM.</li></ul>
<p>Não é necessário reiniciar o servidor nem limpar o cache: a constante passa a valer no próximo carregamento de página.</p>
<h5>Atualizando a partir da versão 3.0.0</h5>
<p>A versão 3.0.0 usava a variável de ambiente VC_GOOGLE_CREDENTIALS, configurada no PHP-FPM (env[...]) ou no Apache (SetEnv). Essa variável deixou de ser lida porque o validador oficial de extensões do phpBB não permite o acesso a variáveis de ambiente. Depois de atualizar, acrescente a linha acima ao config.php; a configuração antiga do servidor pode ser removida.</p>
<h4>Etapa 8 — Testar a conexão no Visibility Center</h4>
<p>Após concluir a configuração:</p>
<ol><li>Acesse o ACP do phpBB.</li><li>Abra Extensões &gt; Visibility Center.</li><li>No menu lateral, em Análises, clique em Google Search Console.</li><li>Localize o quadro API do Google Search Console.</li><li>Clique em Testar conexão e listar propriedades.</li><li>Verifique se aparece a mensagem Conexão bem-sucedida e se as propriedades autorizadas são apresentadas.</li></ol>
<p>O formulário de consulta só aparece depois de um teste bem-sucedido, porque a lista de propriedades é obtida do Google a cada teste.</p>
<p>Exemplos de identificadores de propriedades:</p>
<pre class="vc-help-code">sc-domain:example.com</pre>
<p>ou:</p>
<pre class="vc-help-code">https://example.com/forum/</pre>
<p>O identificador deverá corresponder exatamente à propriedade registrada no Google Search Console.</p>
<h4>Etapa 9 — Consultar um relatório</h4>
<ol><li>Selecione a propriedade.</li><li>Informe o início do período.</li><li>Informe o fim do período.</li><li>Em Tipo de relatório, escolha Consultas de pesquisa ou Páginas.</li><li>Opcionalmente, marque Salvar relatório no histórico.</li><li>Clique em Obter relatório.</li></ol>
<p>A extensão estabelecerá uma conexão segura com o Google e apresentará as informações retornadas pela API, no mesmo formato da importação de CSV.</p>
<p>Detalhes da consulta:</p>
<ul><li>São retornadas até 1.000 linhas, ordenadas pelo Google.</li><li>São considerados apenas resultados da pesquisa na Web.</li><li>Somente dados finalizados são solicitados. Os dois ou três dias mais recentes normalmente ainda não estão finalizados e podem vir vazios.</li><li>Os totais exibidos se referem às linhas retornadas, e não à propriedade inteira.</li><li>Quando salvo no histórico, o relatório guarda também a propriedade consultada.</li></ul>
<p>A consulta é sempre iniciada manualmente pelo administrador. O Visibility Center não sincroniza dados em segundo plano, não guarda tokens de acesso e não faz nenhuma requisição ao Google fora dessa página.</p>',
	'VC_HELP_GSC_HISTORY_TITLE' => 'Histórico e comparação de relatórios',
	'VC_HELP_GSC_HISTORY_BODY' => '<p>Relatórios importados por CSV ou obtidos pela API podem ser guardados para comparação posterior.</p>
<h5>Salvando</h5>
<p>Marque Salvar relatório no histórico antes de analisar ou obter o relatório e informe as datas reais do período. O histórico aceita até 100 relatórios. Um relatório idêntico com o mesmo período é reconhecido e não é duplicado; nesse caso aparece a mensagem Relatório salvo ou já existente.</p>
<h5>Abrindo e excluindo</h5>
<p>No quadro Histórico de relatórios, cada item mostra o número, o período e o tipo. Use Abrir relatório para exibir novamente as métricas e as linhas. Para excluir, marque Confirmar exclusão e clique em Excluir; o botão permanece desativado até a confirmação.</p>
<h5>Comparando</h5>
<ol><li>Em Período anterior, escolha o relatório mais antigo.</li><li>Em Período recente, escolha o relatório mais novo.</li><li>Clique em Comparar relatórios.</li></ol>
<p>A ordem não importa: a extensão sempre usa o período mais antigo como base. A comparação só é aceita quando:</p>
<ul><li>Os dois relatórios são do mesmo tipo (consultas com consultas, páginas com páginas).</li><li>Os períodos não se sobrepõem.</li><li>Os relatórios pertencem à mesma propriedade. Relatórios da API guardam a propriedade e relatórios CSV não, por isso um relatório CSV não pode ser comparado com um relatório da API.</li></ul>
<p>O resultado mostra a variação de cliques, impressões, CTR (em pontos percentuais) e posição média, seguida da variação de cliques das consultas ou páginas presentes nos dois relatórios. Itens que aparecem em apenas um deles não são considerados com zero cliques; simplesmente ficam fora da lista.</p>
<p>Para comparações justas, use períodos de mesma duração e os mesmos filtros no Search Console. Lembre-se de que, na posição média, uma variação negativa é uma melhora.</p>',
	'VC_HELP_GSC_DISCONNECT_TITLE' => 'Desconectando e protegendo a integração',
	'VC_HELP_GSC_DISCONNECT_BODY' => '<p>Para desligar a integração com a API:</p>
<ol><li>Remova a linha define(\'VC_GOOGLE_CREDENTIALS\', ...) do config.php.</li><li>No Search Console, em Configurações &gt; Usuários e permissões, remova a conta de serviço.</li><li>No Google Cloud, exclua a chave da conta de serviço ou a própria conta.</li><li>Apague o arquivo JSON do servidor.</li></ol>
<p>Os relatórios já salvos no histórico continuam disponíveis e podem ser excluídos individualmente. Eles ficam apenas no banco de dados do fórum e só são exibidos a administradores com acesso ao Visibility Center.</p>
<p>Se suspeitar que a chave foi exposta, exclua-a imediatamente no Google Cloud e gere outra.</p>',
	'VC_HELP_GSC_TROUBLE_TITLE' => 'Problemas comuns',
	'VC_HELP_GSC_TROUBLE_BODY' => '<p>A partir da versão 3.2.0, quando a consulta à API falha, o Visibility Center mostra o motivo provável logo abaixo da mensagem de erro.</p>
<h5>"Relatório CSV inválido ou incompatível"</h5>
<ul><li>Confira se o arquivo é o de consultas ou o de páginas, e não o de países, dispositivos ou gráfico.</li><li>Não abra e salve o arquivo no Excel antes de importar: ele pode mudar a codificação e o separador.</li><li>Verifique os limites de 2 MiB e 1.000 linhas.</li></ul>
<h5>"Não foi possível processar o histórico"</h5>
<ul><li>Informe as datas inicial e final ao salvar, com a final igual ou posterior à inicial.</li><li>O histórico pode estar cheio: exclua relatórios antigos.</li><li>Na comparação, confira o tipo, a sobreposição de períodos e a propriedade.</li></ul>
<h5>Arquivo de credenciais não encontrado ou inválido</h5>
<ul><li>Confira se a linha foi acrescentada ao config.php correto e se o caminho é absoluto.</li><li>Verifique se o PHP tem permissão de leitura no arquivo e na pasta.</li><li>Use o arquivo JSON original gerado pelo Google, do tipo conta de serviço.</li><li>Em hospedagens com open_basedir, a pasta do arquivo precisa estar entre os caminhos permitidos.</li></ul>
<h5>Sem conexão com o Google</h5>
<p>O servidor não conseguiu abrir uma conexão HTTPS de saída. Consulte a hospedagem sobre firewall, DNS ou bloqueio de saída.</p>
<h5>Credenciais recusadas pelo Google</h5>
<p>A chave pode ter sido excluída ou desativada, ou o relógio do servidor pode estar adiantado ou atrasado. Gere uma nova chave e confira a hora do servidor.</p>
<h5>Acesso negado</h5>
<p>A API pode não estar ativada no projeto, ou a conta de serviço não foi adicionada à propriedade. Repita as Etapas 2 e 5.</p>
<h5>Nenhuma propriedade listada</h5>
<p>A conexão funcionou, mas a conta de serviço não tem acesso a nenhuma propriedade verificada. Adicione o endereço da conta de serviço em Usuários e permissões.</p>
<h5>Relatório vazio</h5>
<p>Pode não haver dados finalizados no período. Escolha um período que termine pelo menos três dias antes da data atual.</p>
<h5>Limite de requisições</h5>
<p>O Google limitou temporariamente as consultas. Aguarde alguns minutos e tente novamente.</p>
<p>Documentação oficial: <a href="https://developers.google.com/webmaster-tools/v1/how-tos/search_analytics" target="_blank" rel="noopener">Search Analytics API</a></p>',
]);
