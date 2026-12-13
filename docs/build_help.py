# Visibility Center: converts the BBCode guide and the Search Console tutorial into the ACP help language file.
# Usage (from the extension folder):
#   python3 docs/build_help.py language/pt_br/acp_help.php docs/guia_pt_br.txt docs/tutorial_gsc_pt_br.txt
#   python3 docs/build_help.py language/en/acp_help.php docs/guide_en.txt docs/tutorial_gsc_en.txt
import re, sys, html

PARTS = [
    ('GUIDE', ['INTRO', 'INSTALL', 'OVERVIEW', 'SETTINGS', 'METADATA', 'SITEMAP', 'DISCOVERY', 'RELATED',
               'AUDIT', 'CONTENT', 'BATCH', 'SEO', 'LINKS', 'BROKEN', 'MAP', 'BOTS', 'TRENDS', 'MAINTENANCE',
               'INTEGRATIONS', 'DATA', 'TROUBLE']),
    ('GSC', ['GSC_ABOUT', 'GSC_REGISTER', 'GSC_VERIFY', 'GSC_SITEMAP', 'GSC_METRICS', 'GSC_CSV', 'GSC_API',
             'GSC_HISTORY', 'GSC_DISCONNECT', 'GSC_TROUBLE']),
]


def inline(t):
    t = re.sub(r'\[b\](.*?)\[/b\]', r'<strong>\1</strong>', t, flags=re.S)
    t = re.sub(r'\[i\](.*?)\[/i\]', r'<em>\1</em>', t, flags=re.S)
    t = re.sub(r'\[color=(#[0-9A-Fa-f]{6})\](.*?)\[/color\]', r'<span style="color:\1">\2</span>', t, flags=re.S)
    t = re.sub(r'\[url=(https?://[^\]]+)\](.*?)\[/url\]', r'<a href="\1" target="_blank" rel="noopener">\2</a>', t, flags=re.S)
    t = re.sub(r'\[/?size(=\d+)?\]', '', t)
    return t


def body(text):
    text = html.escape(text.strip(), quote=False)
    codes = []

    def keep(m):
        codes.append('<pre class="vc-help-code">' + m.group(1).strip('\n') + '</pre>')
        return f'@@CODE{len(codes) - 1}@@'
    text = re.sub(r'\[code\](.*?)\[/code\]', keep, text, flags=re.S)
    out = []
    for block in re.split(r'\n\s*\n', text):
        block = block.strip()
        if not block:
            continue
        if re.fullmatch(r'@@CODE\d+@@', block):
            out.append(block)
            continue
        step = re.fullmatch(r'\[b\]\[size=120\](.*?)\[/size\]\[/b\]', block, flags=re.S)
        if step:
            out.append('<h4>' + inline(step.group(1)) + '</h4>')
            continue
        sub = re.fullmatch(r'\[b\]([^\[]*?)\[/b\]', block, flags=re.S)
        if sub:
            out.append('<h5>' + sub.group(1) + '</h5>')
            continue
        lm = re.fullmatch(r'\[list(=1)?\](.*?)\[/list\]', block, flags=re.S)
        if lm:
            tag = 'ol' if lm.group(1) else 'ul'
            items = [i.strip() for i in lm.group(2).split('[*]') if i.strip()]
            out.append(f'<{tag}>' + ''.join('<li>' + inline(i).replace('\n', ' ') + '</li>' for i in items) + f'</{tag}>')
            continue
        assert '[list' not in block and '[*]' not in block, block[:80]
        out.append('<p>' + inline(block).replace('\n', '<br>') + '</p>')
    result = '\n'.join(out)
    result = re.sub(r'@@CODE(\d+)@@', lambda m: codes[int(m.group(1))], result)
    assert '[' not in re.sub(r'<pre.*?</pre>', '', result, flags=re.S).replace('[...]', '').replace("['", '').replace('[]', ''), result[:200]
    return result


def parse(path, slugs):
    src = open(path, encoding='utf8').read()
    title = re.search(r'\[b\]\[size=150\](.*?)\[/size\]\[/b\]', src).group(1).strip()
    parts = re.split(r'\[b\]\[size=130\](\d+)\. (.*?)\[/size\]\[/b\]', src)
    intro = body(re.sub(r'\[b\]\[size=150\].*?\[/size\]\[/b\]', '', parts[0], flags=re.S))
    entries = []
    for i in range(1, len(parts), 3):
        num, name, content = int(parts[i]), parts[i + 1].strip(), parts[i + 2]
        assert num == len(entries) + 1, (path, num)
        entries.append((slugs[num - 1], num, name, body(content)))
    assert len(entries) == len(slugs), (path, len(entries), len(slugs))
    return title, intro, entries


q = lambda s: "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"
out, sources = sys.argv[1], sys.argv[2:]
assert len(sources) == len(PARTS)
php = ["<?php", "/**", " * Visibility Center — ACP help. Generated from docs/*.txt by docs/build_help.py; edit the guide or tutorial and rebuild.", " */",
       "if (!defined('IN_PHPBB')) { exit; }", "if (empty($lang) || !is_array($lang)) { $lang = []; }", "", "$lang = array_merge($lang, ["]
php.append("\t'VC_HELP_PARTS' => " + q(','.join(p[0] for p in PARTS)) + ",")
total = 0
for (part, slugs), path in zip(PARTS, sources):
    title, intro, entries = parse(path, slugs)
    php.append(f"\t'VC_HELP_PART_{part}' => {q(title)},")
    php.append(f"\t'VC_HELP_PART_{part}_INTRO' => {q(intro)},")
    php.append(f"\t'VC_HELP_PART_{part}_SECTIONS' => {q(','.join(e[0] for e in entries))},")
    for slug, num, name, b in entries:
        php.append(f"\t'VC_HELP_{slug}_TITLE' => {q(name)},")
        php.append(f"\t'VC_HELP_{slug}_BODY' => {q(b)},")
    total += len(entries)
php.append("]);")
open(out, 'w', encoding='utf8').write('\n'.join(php) + '\n')
print(out, total, 'sections')
