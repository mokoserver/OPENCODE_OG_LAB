#!/usr/bin/env python3
"""Синхронизация ленты Telegram-канала в data/posts.json.

Источник — публичное превью: https://t.me/s/<channel>.
Лента тянется постранично (?before=<id>), медиа скачивается локально
в site/assets/img/tg/, потому что CDN-ссылки telesco.pe протухают (404).

Без API-ключей. Базовая часть — только stdlib; если установлен Pillow,
картинки дополнительно сжимаются до ширины 900 px.
"""

from __future__ import annotations

import io
import json
import re
import sys
import urllib.error
import urllib.request
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime, timezone
from html import unescape
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DATA_DIR = ROOT / "data"
CACHE_DIR = DATA_DIR / "cache"
SOURCES_FILE = DATA_DIR / "sources.json"
OUT_FILE = DATA_DIR / "posts.json"
MEDIA_DIR = ROOT / "site" / "assets" / "img" / "tg"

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


def fetch_bytes(url: str) -> bytes:
    request = urllib.request.Request(
        url,
        headers={
            "User-Agent": USER_AGENT,
            "Accept-Language": "ru,en;q=0.9",
            "Accept": "text/html,application/xhtml+xml,image/*",
        },
    )
    with urllib.request.urlopen(request, timeout=30) as response:
        return response.read()


def fetch(url: str) -> str:
    return fetch_bytes(url).decode("utf-8", errors="replace")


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

        # Все фоны внутри поста: фото альбомов и обложки видео — в порядке документа.
        # Оставляем только медиа с CDN (эмодзи-фоны не трогаем).
        photos: list[str] = []
        for url in re.findall(r"background-image:url\('([^']+)'\)", block):
            if "/file/" in url and url not in photos:
                photos.append(url)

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
                "number": int(post_number),
                "url": f"https://t.me/{post_channel}/{post_number}",
                "date": date,
                "text": text,
                "photos": photos,
                "documents": documents,
                "has_video": has_video,
                "views": views,
            }
        )

    posts.sort(key=lambda item: item["date"], reverse=True)
    seen: set[str] = set()
    unique: list[dict] = []
    for post in posts:
        if post["id"] in seen:
            continue
        seen.add(post["id"])
        unique.append(post)

    return unique


def collect_posts(channel: str, limit: int) -> list[dict]:
    """Превью отдаёт ~3-6 сообщений за раз — ходим по ?before= назад."""
    collected: list[dict] = []
    seen: set[str] = set()
    before: int | None = None
    source_url = f"https://t.me/s/{channel}"

    for _page in range(30):
        url = source_url if before is None else f"{source_url}?before={before}"
        try:
            html = fetch(url)
        except (urllib.error.URLError, TimeoutError) as exc:
            print(f"[telegram] пропуск страницы {url}: {exc}", file=sys.stderr)
            break

        batch = parse_posts(html, channel)
        fresh = [post for post in batch if post["id"] not in seen]
        for post in fresh:
            seen.add(post["id"])
            collected.append(post)

        if not batch or not fresh or len(collected) >= limit:
            break

        before = min(post["number"] for post in batch)

    collected.sort(key=lambda item: item["date"], reverse=True)
    return collected[:limit]


def shrink_image(raw: bytes) -> bytes:
    try:
        from PIL import Image
    except ImportError:
        return raw

    try:
        image = Image.open(io.BytesIO(raw)).convert("RGB")
    except Exception:
        return raw

    if image.width > 900:
        height = round(image.height * 900 / image.width)
        image = image.resize((900, height), Image.LANCZOS)

    buffer = io.BytesIO()
    image.save(buffer, format="JPEG", quality=82, optimize=True, progressive=True)
    return buffer.getvalue()


def download_media(url: str, post_number: int, index: int) -> str | None:
    target = MEDIA_DIR / f"{post_number}-{index}.jpg"
    if target.is_file() and target.stat().st_size > 8_000:
        return f"/assets/img/tg/{target.name}"

    try:
        raw = fetch_bytes(url)
    except (urllib.error.URLError, TimeoutError, ValueError):
        return None

    if len(raw) < 4_000 or raw[:2] != b"\xff\xd8":
        return None

    MEDIA_DIR.mkdir(parents=True, exist_ok=True)
    target.write_bytes(shrink_image(raw))
    return f"/assets/img/tg/{target.name}"


def localize_media(posts: list[dict], per_post: int) -> list[dict]:
    jobs: list[tuple[int, int, str]] = []
    for post in posts:
        for index, url in enumerate(post["photos"][:per_post]):
            jobs.append((post["number"], index, url))

    results: dict[tuple[int, int], str] = {}
    if jobs:
        def work(job: tuple[int, int, str]) -> tuple[tuple[int, int], str | None]:
            number, index, url = job
            return (number, index), download_media(url, number, index)

        with ThreadPoolExecutor(max_workers=6) as pool:
            for key, local in pool.map(work, jobs):
                if local:
                    results[key] = local

    for post in posts:
        local_photos = [
            results[(post["number"], index)]
            for index in range(min(per_post, len(post["photos"])))
            if (post["number"], index) in results
        ]
        if local_photos:
            post["photos"] = local_photos

    return posts


def sync() -> int:
    config = load_config()
    channel = config.get("channel", "engeneer_13").lstrip("@")
    limit = int(config.get("limit", 24))
    per_post = int(config.get("media_per_post", 4))
    source_url = f"https://t.me/s/{channel}"

    posts = collect_posts(channel, limit)
    if not posts:
        print("[telegram] не удалось получить посты", file=sys.stderr)
        return 1

    CACHE_DIR.mkdir(parents=True, exist_ok=True)
    posts = localize_media(posts, per_post)

    for post in posts:
        post.pop("number", None)

    posts.sort(key=lambda item: item["date"], reverse=True)
    updated = datetime.now(timezone.utc).isoformat(timespec="seconds")
    if OUT_FILE.is_file():
        try:
            old = json.loads(OUT_FILE.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError):
            old = {}
        if old.get("items") == posts:
            updated = old.get("updated", updated)
            payload = {
                "source": source_url,
                "updated": updated,
                "count": len(posts),
                "items": posts,
            }
            if old == payload:
                print(f"[telegram] без изменений ({len(posts)}), файл не перезаписан")
                return 0

    payload = {
        "source": source_url,
        "updated": updated,
        "count": len(posts),
        "items": posts,
    }

    OUT_FILE.write_text(
        json.dumps(payload, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    with_photos = sum(1 for post in posts if post["photos"])
    print(
        f"[telegram] сохранено постов: {len(posts)} (с фото: {with_photos}) "
        f"-> {OUT_FILE.relative_to(ROOT)}"
    )
    return 0


if __name__ == "__main__":
    raise SystemExit(sync())
