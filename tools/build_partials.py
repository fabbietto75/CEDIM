#!/usr/bin/env python3
"""Genera partial HTML in content/partials/ dai file scaricati in /tmp/cedim_*.html"""
import re
import os
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "content" / "partials"
OUT.mkdir(parents=True, exist_ok=True)

TMP = Path("/tmp")

# Mappa file tmp -> nome partial (senza .php)
MAP = [
    ("cedim_chi-siamo.html", "chi-siamo", "article"),
    ("cedim_funzionamento.html", "funzionamento", "article"),
    ("cedim_domande-frequenti-f-a-q.html", "faq", "article"),
    ("cedim_associazione_adesione.html", "adesione", "article"),
    ("cedim_associazione_codice-etico.html", "codice-etico", "article"),
    ("cedim_associazione_staff-tecnico-scientifico.html", "staff", "article"),
    ("cedim_associazione_sedi-operative.html", "sedi-operative", "article"),
    ("cedim_associazione_partners-cedim.html", "partners", "article"),
    ("cedim_associazione_normativa.html", "normativa", "article"),
    ("cedim_associazione_blog.html", "blog", "t3"),
    ("cedim_associazione_news.html", "news", "t3"),
    ("cedim_servizi_malpratica-medica.html", "malpratica-medica", "article"),
    ("cedim_servizi_errata-diagnosi.html", "errata-diagnosi", "article"),
    ("cedim_servizi_risarcimento-da-trasfusione-sangue-infetto.html", "trasfusione", "article"),
    ("cedim_contatti-legacy_contatti.html", "contatti", "article"),
    ("cedim_contattaci_privacy-cookies.html", "privacy-contattaci", "article"),
    ("cedim_home_privacy-cookies.html", "privacy-home", "article"),
]


def rewrite_links(html: str) -> str:
    """Converte link .html del sito Joomla in percorsi .php locali."""
    repl = [
        (r'href="/"', 'href="/index.php"'),
        (r'href="/index.html"', 'href="/index.php"'),
        (r'href="/chi-siamo.html"', 'href="/chi-siamo.php"'),
        (r'href="/funzionamento.html"', 'href="/funzionamento.php"'),
        (r'href="/domande-frequenti-f-a-q.html"', 'href="/domande-frequenti-f-a-q.php"'),
        (r'href="/contattaci.html"', 'href="/contatti-legacy/contatti.php"'),
        (r'href="/associazione/adesione.html"', 'href="/associazione/adesione.php"'),
        (r'href="/associazione/codice-etico.html"', 'href="/associazione/codice-etico.php"'),
        (r'href="/associazione/staff-tecnico-scientifico.html"', 'href="/associazione/staff-tecnico-scientifico.php"'),
        (r'href="/associazione/sedi-operative.html"', 'href="/associazione/sedi-operative.php"'),
        (r'href="/associazione/partners-cedim.html"', 'href="/associazione/partners-cedim.php"'),
        (r'href="/associazione/normativa.html"', 'href="/associazione/normativa.php"'),
        (r'href="/associazione/blog.html"', 'href="/associazione/blog.php"'),
        (r'href="/associazione/news.html"', 'href="/associazione/news.php"'),
        (r'href="/servizi/malpratica-medica.html"', 'href="/servizi/malpratica-medica.php"'),
        (r'href="/servizi/errata-diagnosi.html"', 'href="/servizi/errata-diagnosi.php"'),
        (r'href="/servizi/risarcimento-da-trasfusione-sangue-infetto.html"', 'href="/servizi/risarcimento-da-trasfusione-sangue-infetto.php"'),
        (r'href="/contatti-legacy/contatti.html"', 'href="/contatti-legacy/contatti.php"'),
        (r'href="/contattaci/privacy-cookies.html"', 'href="/contattaci/privacy-cookies.php"'),
        (r'href="/home/privacy-cookies.html"', 'href="/home/privacy-cookies.php"'),
    ]
    for a, b in repl:
        html = html.replace(a, b)
    # Articoli: stessi path .html del sito Joomla (non convertire in .php)
    html = re.sub(
        r'href="/associazione/news-articolo\.php\?slug=([^"&]+)',
        r'href="/associazione/news/\1.html',
        html,
    )
    html = re.sub(
        r'href="/associazione/blog-articolo\.php\?slug=([^"&]+)',
        r'href="/associazione/blog/\1.html',
        html,
    )

    def _assoc_serv_html_to_php(m: re.Match[str]) -> str:
        prefix, rest = m.group(1), m.group(2)
        if prefix == "associazione" and (
            rest.startswith("news/") or rest.startswith("blog/")
        ):
            return m.group(0)
        return f'href="/{prefix}/{rest}.php"'

    # generico .html -> .php (esclusi /associazione/news/*.html e /associazione/blog/*.html)
    html = re.sub(
        r'href="/(associazione|servizi)/([^"]+)\.html"',
        _assoc_serv_html_to_php,
        html,
    )
    html = re.sub(r'src="/images/', 'src="/assets/images/', html)
    html = re.sub(r"src='/images/", "src='/assets/images/", html)
    return html


def extract_article(html: str) -> str:
    """Preferisce l'intero <article> (testata + immagine + testo), senza aside."""
    m = re.search(
        r"<article[^>]*>([\s\S]*?)</article>\s*<!-- //Article -->",
        html,
        re.IGNORECASE,
    )
    if not m:
        m = re.search(r"<article[^>]*>([\s\S]*?)</article>", html, re.IGNORECASE)
    if m:
        art = m.group(1)
        art = re.sub(r"<aside[\s\S]*?</aside>", "", art, flags=re.IGNORECASE)
        art = re.sub(
            r'<div class="btn-group[^"]*"[\s\S]*?</ul>\s*</div>\s*</div>',
            "",
            art,
            flags=re.IGNORECASE,
        )
        art = re.sub(
            r'<header class="article-header[^"]*"[\s\S]*?</header>',
            "",
            art,
            count=1,
            flags=re.IGNORECASE,
        )
        return art.strip()
    m = re.search(
        r'<section\s+class="article-content[^"]*"[^>]*>(.*?)</section>',
        html,
        re.DOTALL | re.IGNORECASE,
    )
    if m:
        return m.group(1).strip()
    return "<p>Contenuto non disponibile.</p>"


def extract_t3(html: str) -> str:
    m = re.search(
        r'<div id="t3-content"[^>]*>(.*?)<!-- //MAIN CONTENT -->',
        html,
        re.DOTALL,
    )
    if m:
        return m.group(1).strip()
    return extract_article(html)


def main():
    for tmp_name, slug, mode in MAP:
        p = TMP / tmp_name
        if not p.exists():
            print("MISSING", tmp_name)
            continue
        html = p.read_text(encoding="utf-8", errors="replace")
        if mode == "t3":
            body = extract_t3(html)
        else:
            body = extract_article(html)
        body = rewrite_links(body)
        out = OUT / f"{slug}.html"
        out.write_text(body, encoding="utf-8")
        print("OK", slug, len(body))


if __name__ == "__main__":
    main()
