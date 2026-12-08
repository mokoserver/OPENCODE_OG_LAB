#!/usr/bin/env python3
"""Синхронизация ленты YouTube-канала в data/videos.json.

Канал определяется по handle из data/sources.json, channel_id — автоматически
со страницы канала. Данные берутся из публичного RSS-фида, без API-ключа.
"""

from __future__ import annotations

import json
import re
import sys
import urllib.error
import urllib.request
import xml.etree.ElementTree as ET
from datetime import datetime, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DATA_DIR = ROOT / "data"
CACHE_DIR = DATA_DIR / "cache"
SOURCES_FILE = DATA_DIR / "sources.json"
OUT_FILE = DATA_DIR / "videos.json"

USER_AGENT = (
    "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
    "AppleWebKit/537.36 (KHTML, like Gecko) "
    "Chrome/124.0 Safari/537.36"
)

NAMESPACES = {
    "atom": "http://www.w3.org/2005/Atom",
    "yt": "http://www.youtube.com/xml/schemas/2015",
    "media": "http://search.yahoo.com/mrss/",
}


def load_config() -> dict:
    if not SOURCES_FILE.is_file():
        return {}
    with SOURCES_FILE.open(encoding="utf-8") as fh:
        return json.load(fh).get("youtube", {})


def fetch(url: str) -> bytes:
    request = urllib.request.Request(
        url,
        headers={
            "User-Agent": USER_AGENT,
            "Accept-Language": "ru,en;q=0.9",
        },
    )
    with urllib.request.urlopen(request, timeout=30) as response:
        return response.read()


def resolve_channel_id(handle: str) -> str:
    handle = handle if handle.startswith("@") else f"@{handle}"
    url = f"https://www.youtube.com/{handle}"
    html = fetch(url).decode("utf-8", errors="replace")

    patterns = (
        r'"channelId":"(UC[\w-]{22})"',
        r'<meta itemprop="channelId" content="(UC[\w-]{22})"',
        r"channel_id=(UC[\w-]{22})",
    )
    for pattern in patterns:
        match = re.search(pattern, html)
        if match:
            return match.group(1)
    return ""


def parse_feed(xml_bytes: bytes) -> list[dict]:
    root = ET.fromstring(xml_bytes)
    videos: list[dict] = []

    for entry in root.findall("atom:entry", NAMESPACES):
        video_id = entry.findtext("yt:videoId", default="", namespaces=NAMESPACES)
        if not video_id:
            continue

        title = entry.findtext("atom:title", default="", namespaces=NAMESPACES)
        published = entry.findtext("atom:published", default="", namespaces=NAMESPACES)

        link_el = entry.find("atom:link", NAMESPACES)
        url = link_el.get("href") if link_el is not None else f"https://www.youtube.com/watch?v={video_id}"

        thumb_el = entry.find("media:group/media:thumbnail", NAMESPACES)
        thumbnail = (
            thumb_el.get("url")
            if thumb_el is not None
            else f"https://i.ytimg.com/vi/{video_id}/hqdefault.jpg"
        )

        description = entry.findtext(
            "media:group/media:description", default="", namespaces=NAMESPACES
        )

        videos.append(
            {
                "id": video_id,
                "url": url,
                "title": title.strip(),
                "date": published,
                "thumbnail": thumbnail,
                "description": (description or "").strip(),
            }
        )

    videos.sort(key=lambda item: item["date"], reverse=True)
    return videos


def sync() -> int:
    config = load_config()
    handle = config.get("handle", "@german.chanel")
    limit = int(config.get("limit", 30))
    channel_id = (config.get("channel_id") or "").strip()

    try:
        if not channel_id:
            channel_id = resolve_channel_id(handle)
        if not channel_id:
            print("[youtube] не удалось определить channel_id", file=sys.stderr)
            return 1

        feed_url = f"https://www.youtube.com/feeds/videos.xml?channel_id={channel_id}"
        xml_bytes = fetch(feed_url)
    except (urllib.error.URLError, TimeoutError) as exc:
        print(f"[youtube] ошибка загрузки: {exc}", file=sys.stderr)
        return 1

    CACHE_DIR.mkdir(parents=True, exist_ok=True)
    (CACHE_DIR / "youtube.xml").write_bytes(xml_bytes)

    videos = parse_feed(xml_bytes)[:limit]
    payload = {
        "source": feed_url,
        "channel_id": channel_id,
        "updated": datetime.now(timezone.utc).isoformat(timespec="seconds"),
        "count": len(videos),
        "items": videos,
    }

    OUT_FILE.write_text(
        json.dumps(payload, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"[youtube] сохранено видео: {len(videos)} -> {OUT_FILE.relative_to(ROOT)}")
    return 0


if __name__ == "__main__":
    raise SystemExit(sync())
