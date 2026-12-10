#!/usr/bin/env python3
"""Статическая сборка сайта в dist/ с красивыми URL.

Каждая PHP-страница рендерится через CLI в HTML:
    index.php    -> dist/index.html
    about.php    -> dist/about/index.html
    blog.php     -> dist/blog/index.html
    video.php    -> dist/video/index.html
    contacts.php -> dist/contacts/index.html
    brandbook.php-> dist/brandbook/index.html
    projects.php -> dist/projects/index.html

Плюс копируются assets и пишется .htaccess (кеш, DirectoryIndex, 404).
На хостинге PHP после этого вообще не выполняется — отдаётся статика.

Запуск: python scripts/build_static.py
"""

from __future__ import annotations

import shutil
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SITE = ROOT / "site"
DIST = ROOT / "dist"

PAGES = {
    "index.php": "",
    "about.php": "about/",
    "blog.php": "blog/",
    "video.php": "video/",
    "contacts.php": "contacts/",
    "brandbook.php": "brandbook/",
    "projects.php": "projects/",
}

HTACCESS = """# Статическая версия сайта: PHP на хостинге не выполняется.
DirectoryIndex index.html
ErrorDocument 404 /404.html
Options -Indexes

<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 30 days"
    ExpiresByType application/javascript "access plus 30 days"
    ExpiresByType image/jpeg "access plus 30 days"
    ExpiresByType image/png "access plus 30 days"
    ExpiresByType image/svg+xml "access plus 30 days"
    ExpiresByType text/html "access plus 0 seconds"
</IfModule>
"""

NOT_FOUND = """<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Страница не найдена — Олег Герман</title>
<meta name="robots" content="noindex">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<main class="container" style="padding: 96px 24px; text-align: center;">
  <p class="mono" style="color: var(--muted);">404</p>
  <h1 style="font-size: 2.4rem; margin: 12px 0;">Такой страницы нет</h1>
  <p style="color: var(--muted);">Возможно, адрес устарел. Начните с главной:</p>
  <p><a href="/">На главную</a></p>
</main>
</body>
</html>
"""

ROBOTS = """User-agent: *
Allow: /
Sitemap: https://og-lab.ru/sitemap.xml
"""


def render_page(page: Path) -> str:
    result = subprocess.run(
        ["php", str(page)],
        cwd=ROOT,
        capture_output=True,
        check=False,
    )
    if result.returncode != 0:
        stderr = result.stderr.decode("utf-8", errors="replace").strip()
        raise RuntimeError(f"{page.name}: PHP завершился с кодом {result.returncode}\n{stderr}")
    return result.stdout.decode("utf-8", errors="replace")


def main() -> int:
    if DIST.exists():
        shutil.rmtree(DIST)
    DIST.mkdir(parents=True)

    total = 0
    for page_name, route in PAGES.items():
        html = render_page(SITE / page_name)
        canonical = f'<link rel="canonical" href="https://og-lab.ru/{route}">'
        html = html.replace(
            '<link rel="canonical" href="https://og-lab.ru/">',
            canonical,
        )
        html = html.replace(
            '<meta property="og:url" content="https://og-lab.ru/">',
            f'<meta property="og:url" content="https://og-lab.ru/{route}">',
        )
        target = DIST / route / "index.html"
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_text(html, encoding="utf-8")
        size = target.stat().st_size
        total += size
        print(f"  {route or '/'} -> {size} Б")

    shutil.copytree(SITE / "assets", DIST / "assets")
    (DIST / ".htaccess").write_text(HTACCESS, encoding="utf-8")
    (DIST / "404.html").write_text(NOT_FOUND, encoding="utf-8")
    (DIST / "robots.txt").write_text(ROBOTS, encoding="utf-8")

    today = __import__("datetime").date.today().isoformat()
    urls = "\n".join(
        f"  <url><loc>https://og-lab.ru/{route}</loc><lastmod>{today}</lastmod></url>"
        for route in PAGES.values()
    )
    sitemap = (
        '<?xml version="1.0" encoding="UTF-8"?>\n'
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
        f"{urls}\n</urlset>\n"
    )
    (DIST / "sitemap.xml").write_text(sitemap, encoding="utf-8")

    files = [p for p in DIST.rglob("*") if p.is_file()]
    size_kb = sum(p.stat().st_size for p in files) / 1024
    print(f"\nСтатика готова: {len(files)} файлов, {size_kb:.0f} КБ в dist/")
    return 0


if __name__ == "__main__":
    try:
        raise SystemExit(main())
    except RuntimeError as exc:
        print(f"[static] {exc}", file=sys.stderr)
        raise SystemExit(1)
