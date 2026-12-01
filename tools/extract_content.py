#!/usr/bin/env python3
"""Estrae <section class="article-content"> dalle pagine Joomla salvate in /tmp."""
import re
import sys
from pathlib import Path

def extract(path: Path):
    html = path.read_text(encoding="utf-8", errors="replace")
    m = re.search(
        r'<section\s+class="article-content[^"]*"[^>]*>(.*?)</section>',
        html,
        re.DOTALL | re.IGNORECASE,
    )
    if not m:
        return None
    body = m.group(1).strip()
    # Normalizza path immagini Joomla -> assets locali
    body = body.replace('src="/images/', 'src="/assets/images/')
    body = body.replace('href="/', 'href="/')
    return body

def main():
    if len(sys.argv) < 2:
        print("Usage: extract_content.py <file.html>")
        sys.exit(1)
    p = Path(sys.argv[1])
    out = extract(p)
    if out is None:
        print("NO_MATCH", file=sys.stderr)
        sys.exit(2)
    print(out)

if __name__ == "__main__":
    main()
