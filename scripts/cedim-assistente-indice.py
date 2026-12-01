#!/usr/bin/env python3
"""Rigenera l'indice di pagine e articoli dentro assets/js/cedim-assistente.js.

Uso (dalla cartella del sito, con il sito avviato in locale):
    php -S localhost:8080 router.php            # in un altro terminale
    python3 scripts/cedim-assistente-indice.py  [http://localhost:8080]
Da rilanciare quando si aggiungono o rinominano articoli o pagine."""
import glob, html, json, os, re, sys, urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.chdir(ROOT)
BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
JS = 'assets/js/cedim-assistente.js'

PAGINE = [
    ('/chi-siamo.php', "L'associazione"), ('/funzionamento.php', "L'associazione"),
    ('/domande-frequenti-f-a-q.php', 'Domande frequenti'),
    ('/servizi/malpratica-medica.php', 'Servizi'), ('/servizi/errata-diagnosi.php', 'Servizi'),
    ('/servizi/risarcimento-da-trasfusione-sangue-infetto.php', 'Servizi'),
    ('/associazione/adesione.php', "L'associazione"), ('/associazione/codice-etico.php', "L'associazione"),
    ('/associazione/sedi-operative.php', "L'associazione"), ('/associazione/staff-tecnico-scientifico.php', "L'associazione"),
    ('/associazione/partners-cedim.php', "L'associazione"), ('/associazione/normativa.php', 'Normativa'),
    ('/associazione/news.php', 'News'), ('/associazione/blog.php', 'Blog'),
]
for f in sorted(glob.glob('content/partials/news-*.html')):
    PAGINE.append(('/associazione/news-articolo.php?slug=' + os.path.basename(f)[5:-5], 'News'))
for f in sorted(glob.glob('content/partials/blog-*.html')):
    PAGINE.append(('/associazione/blog-articolo.php?slug=' + os.path.basename(f)[5:-5], 'Blog'))

def pulisci(t):
    return html.unescape(re.sub(r'\s+', ' ', t)).strip()

indice = []
for u, c in PAGINE:
    try:
        s = urllib.request.urlopen(BASE + u, timeout=20).read().decode('utf-8', 'replace')
    except Exception as e:
        print('Salto', u, e)
        continue
    m = re.search(r'<title>(.*?)</title>', s, re.S)
    t = pulisci(m.group(1)) if m else u
    t = re.split(r'\s+[|—–-]\s+(CEDIM|Corte Europea)', t)[0].strip()
    h1 = re.search(r'<h1[^>]*>(.*?)</h1>', s, re.S)
    if h1:
        th = pulisci(re.sub(r'<[^>]+>', ' ', h1.group(1)))
        if 6 < len(th) < 120 and u.find('slug=') > 0:
            t = th
    t = {'Trasfusione': 'Risarcimento da trasfusione di sangue infetto', 'Staff': 'Staff tecnico scientifico',
         'Funzionamento': 'Come funziona', 'Partners': 'Partners di CEDIM'}.get(t, t)
    if t.isupper():
        t = t.capitalize()
    m = re.search(r'<meta name="description" content="([^"]*)"', s)
    d = pulisci(m.group(1)) if m else ''
    corpo = re.search(r'<main[^>]*>(.*?)</main>', s, re.S)
    b = corpo.group(1) if corpo else s
    b = re.sub(r'<script.*?</script>|<style.*?</style>|<aside.*?</aside>|<nav.*?</nav>', ' ', b, flags=re.S)
    # toglie il riquadro "Parla subito con CEDIM" e i titoli: serve l'inizio del testo vero
    art = re.search(r'<div class="cedim-article[^"]*">(.*)', b, re.S)
    if art:
        b = art.group(1)
    b = re.sub(r'<h1[^>]*>.*?</h1>', ' ', b, flags=re.S)
    b = pulisci(re.sub(r'<[^>]+>', ' ', b))
    if b.startswith(t):
        b = b[len(t):].strip()
    indice.append({'t': t, 'u': u, 'd': d[:160], 'c': c, 'b': b[:240]})

js = open(JS, encoding='utf-8').read()
nuovo = 'var INDICE = ' + json.dumps(indice, ensure_ascii=False) + ';'
js2, n = re.subn(r'var INDICE = .*?;\n', lambda m: nuovo + '\n', js, count=1, flags=re.S)
if n != 1:
    sys.exit('Riga "var INDICE = ..." non trovata in ' + JS)
open(JS, 'w', encoding='utf-8').write(js2)
print('Indice aggiornato:', len(indice), 'pagine e articoli')
