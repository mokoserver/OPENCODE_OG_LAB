#!/usr/bin/env python3
"""Синхронизация ленты Telegram-канала в data/posts.json.

Источник — публичное превью канала: https://t.me/s/<channel>.
Без API-ключей и сторонних библиотек (только stdlib).
"""

from __future__ import annotations

import json
import re
import sys
import urllib.error
import urllib.request
from datetime import datetime, timezone
from html import unescape
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DATA_DIR = ROOT / "data"
CACHE_DIR = DATA_DIR / "cache"
SOURCES_FILE = DATA_DIR / "sources.json"
OUT_FILE = DATA_DIR / "posts.json"

USER_AGENT = (
    "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
    "AppleWebKit/537.36 (KHTML, like Gecko) "
    "Chrome/124.0 Safari/537.36"
)


def load_config() -> dict:
    if not SOURCES_FILE.is_file():
        return {}
    with SOURCES_FILE.open(encoding="utf-8") as fh:
        return json.load(fh).get("telegram", {})


def fetch(url: str) -> str:
    request = urllib.request.Request(
        url,
        headers={
            "User-Agent": USER_AGENT,
            "Accept-Language": "ru,en;q=0.9",
            "Accept": "text/html,application/xhtml+xml",
        },
    )
    with urllib.request.urlopen(request, timeout=30) as response:
        return response.read().decode("utf-8", errors="replace")


def strip_html(raw: str) -> str:
    text = re.sub(r"<br\s*/?>", "\n", raw)
    text = re.sub(r"<[^>]+>", "", text)
    text = unescape(text)
    text = re.sub(r"[ \t]+\n", "\n", text)
    text = re.sub(r"\n{3,}", "\n\n", text)
    return text.strip()


def parse_posts(html: str, channel: str) -> list[dict]:
    blocks = re.split(r'<div class="tgme_widget_message_wrap', html)
    posts: list[dict] = []

    for block in blocks[1:]:
        post_match = re.search(r'data-post="([^"/]+)/(\d+)"', block)
        if not post_match:
            continue

        post_channel, post_number = post_match.group(1), post_match.group(2)

        time_match = re.search(r'<time[^>]+datetime="([^"]+)"', block)
        date = time_match.group(1) if time_match else ""

        text_match = re.search(
            r'<div class="tgme_widget_message_text[^"]*"[^>]*>(.*?)</div>',
            block,
            re.S,
        )
        text = strip_html(text_match.group(1)) if text_match else ""

        photos = re.findall(
            r"tgme_widget_message_photo_wrap[^>]*?background-image:url\('([^']+)'\)",
            block,
        )
        views_match = re.search(r'tgme_widget_message_views">([^<]+)<', block)
        views = views_match.group(1).strip() if views_match else ""

        doc_titles = re.findall(
            r'<div class="tgme_widget_message_document_title[^"]*"[^>]*>(.*?)</div>',
            block,
            re.S,
        )
        doc_extras = re.findall(
            r'<div class="tgme_widget_message_document_extra[^"]*"[^>]*>(.*?)</div>',
            block,
            re.S,
        )
        documents = [
            {
                "title": strip_html(title),
                "extra": strip_html(doc_extras[index]) if index < len(doc_extras) else "",
            }
            for index, title in enumerate(doc_titles)
        ]

        has_video = "message_video_player" in block or "roundvideo_player" in block

        if not text and not photos and not has_video and not documents:
            continue

        posts.append(
            {
                "id": f"{post_channel}/{post_number}",
                "url": f"https://t.me/{post_channel}/{post_number}",
                "date": date,
                "text": text,
                "photos": photos,
                "documents": documents,
                "has_video": has_video,
                "views": views,
            }
        )

    # Свежие сверху, без дублей.
    posts.sort(key=lambda item: item["date"], reverse=True)
    seen: set[str] = set()
    unique: list[dict] = []
    for post in posts:
        if post["id"] in seen:
            continue
        seen.add(post["id"])
        unique.append(post)

    return unique


def sync() -> int:
    config = load_config()
    channel = config.get("channel", "engeneer_13").lstrip("@")
    limit = int(config.get("limit", 60))
    source_url = f"https://t.me/s/{channel}"

    try:
        html = fetch(source_url)
    except (urllib.error.URLError, TimeoutError) as exc:
        print(f"[telegram] ошибка загрузки: {exc}", file=sys.stderr)
        return 1

    CACHE_DIR.mkdir(parents=True, exist_ok=True)
    (CACHE_DIR / "telegram.html").write_text(html, encoding="utf-8")

    posts = parse_posts(html, channel)[:limit]
    payload = {
        "source": source_url,
        "updated": datetime.now(timezone.utc).isoformat(timespec="seconds"),
        "count": len(posts),
        "items": posts,
    }

    OUT_FILE.write_text(
        json.dumps(payload, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"[telegram] сохранено постов: {len(posts)} -> {OUT_FILE.relative_to(ROOT)}")
    return 0


if __name__ == "__main__":
    raise SystemExit(sync())
