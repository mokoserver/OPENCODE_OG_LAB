#!/usr/bin/env python3
"""Синхронизация YouTube в data/videos.json — только длинные видео, без Shorts.

Основной источник — вкладка Videos канала (ytInitialData): оттуда берём
videoRenderer с длительностью. Shorts лежат в shortsLockupViewModel и в RSS,
поэтому RSS используем только как запасной вариант и отфильтровываем /shorts/.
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

    for pattern in (
        r'"channelId":"(UC[\w-]{22})"',
        r'<meta itemprop="channelId" content="(UC[\w-]{22})"',
        r"channel_id=(UC[\w-]{22})",
    ):
        match = re.search(pattern, html)
        if match:
            return match.group(1)
    return ""


def extract_initial_data(html: str) -> dict | None:
    marker = "var ytInitialData = "
    start = html.find(marker)
    if start < 0:
        return None

    cursor = start + len(marker)
    start_brace = html.find("{", cursor)
    if start_brace < 0:
        return None

    depth = 0
    in_string = False
    escaped = False
    for pos in range(start_brace, len(html)):
        ch = html[pos]
        if in_string:
            if escaped:
                escaped = False
            elif ch == "\\":
                escaped = True
            elif ch == '"':
                in_string = False
            continue
        if ch == '"':
            in_string = True
        elif ch == "{":
            depth += 1
        elif ch == "}":
            depth -= 1
            if depth == 0:
                try:
                    return json.loads(html[start_brace : pos + 1])
                except json.JSONDecodeError:
                    return None
    return None


def text_of(node: object) -> str:
    if isinstance(node, dict):
        simple = node.get("simpleText")
        if isinstance(simple, str):
            return simple
        runs = node.get("runs")
        if isinstance(runs, list):
            return "".join(
                str(run.get("text", "")) for run in runs if isinstance(run, dict)
            )
    return ""


def clean_thumbnail(urls: list[str], video_id: str) -> str:
    for candidate in reversed(urls):
        clean = candidate.split("?", 1)[0]
        if "/vi/" in clean:
            return clean
    return f"https://i.ytimg.com/vi/{video_id}/hqdefault.jpg"


def collect_renderers(node: object, out: list[dict]) -> None:
    if isinstance(node, dict):
        renderer = node.get("videoRenderer")
        if isinstance(renderer, dict) and renderer.get("videoId"):
            out.append(renderer)
        for value in node.values():
            collect_renderers(value, out)
    elif isinstance(node, list):
        for item in node:
            collect_renderers(item, out)


def collect_lockups(node: object, out: list[dict]) -> None:
    if isinstance(node, dict):
        lockup = node.get("lockupViewModel")
        if isinstance(lockup, dict):
            out.append(lockup)
        for value in node.values():
            collect_lockups(value, out)
    elif isinstance(node, list):
        for item in node:
            collect_lockups(item, out)


def parse_lockup(lockup: dict) -> dict | None:
    video_id = str(lockup.get("contentId", ""))
    content_type = str(lockup.get("contentType", ""))
    if not video_id:
        return None

    image_block = lockup.get("contentImage", {})
    thumb_model = image_block.get("thumbnailViewModel", {}) if isinstance(image_block, dict) else {}
    sources = []
    image = thumb_model.get("image", {}) if isinstance(thumb_model, dict) else {}
    if isinstance(image, dict):
        sources = image.get("sources", []) or []

    thumb_urls = [
        str(src.get("url", ""))
        for src in sources
        if isinstance(src, dict) and src.get("url")
    ]

    duration = ""
    for overlay in thumb_model.get("overlays", []) or []:
        if not isinstance(overlay, dict):
            continue
        bottom = overlay.get("thumbnailBottomOverlayViewModel", {})
        if not isinstance(bottom, dict):
            continue
        for badge in bottom.get("badges", []) or []:
            if isinstance(badge, dict):
                model = badge.get("thumbnailBadgeViewModel", {})
                if isinstance(model, dict) and model.get("text"):
                    duration = str(model["text"]).strip()
                    break
        if duration:
            break

    metadata = lockup.get("metadata", {})
    metadata_model = (
        metadata.get("lockupMetadataViewModel", {}) if isinstance(metadata, dict) else {}
    )
    title_block = metadata_model.get("title", {}) if isinstance(metadata_model, dict) else {}
    title = str(title_block.get("content", "")).strip() if isinstance(title_block, dict) else ""

    views = ""
    published_text = ""
    rows_block = metadata_model.get("metadata", {}) if isinstance(metadata_model, dict) else {}
    rows_model = rows_block.get("contentMetadataViewModel", {}) if isinstance(rows_block, dict) else {}
    rows = rows_model.get("metadataRows", []) if isinstance(rows_model, dict) else []
    parts: list[dict] = []
    for row in rows or []:
        if isinstance(row, dict):
            parts.extend(p for p in row.get("metadataParts", []) or [] if isinstance(p, dict))
    if parts:
        first = parts[0].get("text", {}) if isinstance(parts[0], dict) else {}
        if isinstance(first, dict):
            views = str(first.get("accessibilityLabel") or first.get("content") or "").strip()
    if len(parts) > 1:
        second = parts[1].get("text", {}) if isinstance(parts[1], dict) else {}
        if isinstance(second, dict):
            published_text = str(second.get("content") or "").strip()

    return {
        "id": video_id,
        "content_type": content_type,
        "title": title,
        "duration": duration,
        "views": views,
        "published_text": published_text,
        "thumbnail": clean_thumbnail(thumb_urls, video_id),
    }


def duration_seconds(duration: str) -> int:
    parts = duration.strip().split(":")
    try:
        numbers = [int(part) for part in parts]
    except ValueError:
        return 0
    total = 0
    for number in numbers:
        total = total * 60 + number
    return total


def videos_from_data(data: object) -> list[dict]:
    """Длинные видео из lockupViewModel любого ответа (страница или продолжение)."""
    lockups: list[dict] = []
    collect_lockups(data, lockups)

    videos: list[dict] = []
    seen: set[str] = set()
    for lockup in lockups:
        parsed = parse_lockup(lockup)
        if not parsed or not parsed["duration"]:
            continue
        if parsed["content_type"] not in ("", "LOCKUP_CONTENT_TYPE_VIDEO"):
            continue
        if duration_seconds(parsed["duration"]) <= 60:
            continue
        if parsed["id"] in seen:
            continue
        seen.add(parsed["id"])
        videos.append(
            {
                "id": parsed["id"],
                "url": f"https://www.youtube.com/watch?v={parsed['id']}",
                "title": parsed["title"],
                "date": "",
                "published_text": parsed["published_text"],
                "duration": parsed["duration"],
                "views": parsed["views"],
                "thumbnail": parsed["thumbnail"],
                "description": "",
                "is_short": False,
            }
        )
    return videos


def find_continuation_token(node: object) -> str:
    if isinstance(node, dict):
        renderer = node.get("continuationItemRenderer")
        if isinstance(renderer, dict):
            endpoint = renderer.get("continuationEndpoint", {})
            if isinstance(endpoint, dict):
                command = endpoint.get("continuationCommand", {})
                if isinstance(command, dict) and command.get("token"):
                    return str(command["token"])
        for value in node.values():
            found = find_continuation_token(value)
            if found:
                return found
    elif isinstance(node, list):
        for item in node:
            found = find_continuation_token(item)
            if found:
                return found
    return ""


def fetch_continuation(token: str) -> dict | None:
    payload = {
        "context": {
            "client": {
                "clientName": "WEB",
                "clientVersion": "2.20260101.00.00",
                "hl": "ru",
                "gl": "RU",
            }
        },
        "continuation": token,
    }
    request = urllib.request.Request(
        "https://www.youtube.com/youtubei/v1/browse?key=AIzaSyAO_FJ2Slq9qT_nekEVHEKDI8zyGICZVGw",
        data=json.dumps(payload).encode("utf-8"),
        headers={
            "User-Agent": USER_AGENT,
            "Content-Type": "application/json",
            "Origin": "https://www.youtube.com",
            "Referer": "https://www.youtube.com/",
        },
    )
    try:
        with urllib.request.urlopen(request, timeout=30) as response:
            return json.loads(response.read().decode("utf-8", errors="replace"))
    except (urllib.error.URLError, TimeoutError, json.JSONDecodeError):
        return None


def parse_videos_tab(html: str) -> list[dict]:
    data = extract_initial_data(html)
    if not data:
        return []

    videos = videos_from_data(data)
    if videos:
        return videos

    # Старый формат: videoRenderer.
    renderers: list[dict] = []
    collect_renderers(data, renderers)

    videos: list[dict] = []
    seen: set[str] = set()
    for renderer in renderers:
        video_id = str(renderer.get("videoId", ""))
        if not video_id or video_id in seen:
            continue

        duration = text_of(renderer.get("lengthText"))
        if not duration:
            # Без длительности это не обычное видео из вкладки Videos.
            continue

        seen.add(video_id)

        thumb_urls: list[str] = []
        thumbs = renderer.get("thumbnail", {})
        if isinstance(thumbs, dict):
            for thumb in thumbs.get("thumbnails", []) or []:
                if isinstance(thumb, dict) and thumb.get("url"):
                    thumb_urls.append(str(thumb["url"]))

        videos.append(
            {
                "id": video_id,
                "url": f"https://www.youtube.com/watch?v={video_id}",
                "title": text_of(renderer.get("title")).strip(),
                "date": "",
                "published_text": text_of(renderer.get("publishedTimeText")).strip(),
                "duration": duration.strip(),
                "views": text_of(renderer.get("viewCountText")).strip(),
                "thumbnail": clean_thumbnail(thumb_urls, video_id),
                "description": "",
                "is_short": False,
            }
        )

    return videos


def parse_feed(xml_bytes: bytes) -> tuple[list[dict], int]:
    root = ET.fromstring(xml_bytes)
    videos: list[dict] = []
    excluded = 0

    for entry in root.findall("atom:entry", NAMESPACES):
        video_id = entry.findtext("yt:videoId", default="", namespaces=NAMESPACES)
        if not video_id:
            continue

        link_el = entry.find("atom:link", NAMESPACES)
        url = (
            link_el.get("href")
            if link_el is not None
            else f"https://www.youtube.com/watch?v={video_id}"
        )
        if "/shorts/" in url:
            excluded += 1
            continue

        thumb_el = entry.find("media:group/media:thumbnail", NAMESPACES)
        thumbnail = (
            thumb_el.get("url")
            if thumb_el is not None
            else f"https://i.ytimg.com/vi/{video_id}/hqdefault.jpg"
        )

        videos.append(
            {
                "id": video_id,
                "url": f"https://www.youtube.com/watch?v={video_id}",
                "title": (entry.findtext("atom:title", default="", namespaces=NAMESPACES) or "").strip(),
                "date": entry.findtext("atom:published", default="", namespaces=NAMESPACES),
                "published_text": "",
                "duration": "",
                "views": "",
                "thumbnail": thumbnail,
                "description": (
                    entry.findtext(
                        "media:group/media:description",
                        default="",
                        namespaces=NAMESPACES,
                    )
                    or ""
                ).strip(),
                "is_short": False,
            }
        )

    videos.sort(key=lambda item: item["date"], reverse=True)
    return videos, excluded


def find_short_description(node: object) -> str:
    if isinstance(node, dict):
        details = node.get("videoDetails")
        if isinstance(details, dict) and details.get("shortDescription"):
            return str(details["shortDescription"]).strip()
        for value in node.values():
            found = find_short_description(value)
            if found:
                return found
    elif isinstance(node, list):
        for item in node:
            found = find_short_description(item)
            if found:
                return found
    return ""


def extract_description_from_html(html: str) -> str:
    match = re.search(r'"shortDescription"\s*:\s*"((?:\\.|[^"\\])*)"', html)
    if not match:
        return ""
    try:
        return json.loads('"' + match.group(1) + '"')
    except json.JSONDecodeError:
        return ""


def fetch_description(video_id: str) -> str:
    cache_dir = CACHE_DIR / "descriptions"
    cache_file = cache_dir / f"{video_id}.txt"
    if cache_file.is_file():
        return cache_file.read_text(encoding="utf-8", errors="replace").strip()

    try:
        url = f"https://www.youtube.com/watch?v={video_id}&hl=ru"
        html = fetch(url).decode("utf-8", errors="replace")
    except (urllib.error.URLError, TimeoutError):
        return ""

    description = extract_description_from_html(html)
    if not description:
        data = extract_initial_data(html)
        description = find_short_description(data) if data else ""
    description = re.sub(r"\s+", " ", description).strip()[:1200]

    if description:
        cache_dir.mkdir(parents=True, exist_ok=True)
        cache_file.write_text(description, encoding="utf-8")
    return description


def enrich_descriptions(videos: list[dict]) -> list[dict]:
    """Добираем описания со страниц видео. Параллельно, с кешем на диске."""
    from concurrent.futures import ThreadPoolExecutor

    def needs(video: dict) -> bool:
        return not (video.get("description") or "").strip()

    missing = [video for video in videos if needs(video)]
    if not missing:
        return videos

    with ThreadPoolExecutor(max_workers=8) as pool:
        descriptions = list(pool.map(lambda v: fetch_description(v["id"]), missing))

    by_id = {video["id"]: text for video, text in zip(missing, descriptions)}
    for video in videos:
        if needs(video):
            video["description"] = by_id.get(video["id"], "")
    return videos


def sync() -> int:
    config = load_config()
    handle = config.get("handle", "@german.chanel")
    if not handle.startswith("@"):
        handle = f"@{handle}"
    limit = int(config.get("limit", 30))
    channel_id = (config.get("channel_id") or "").strip()

    videos: list[dict] = []
    excluded_shorts = 0
    source = ""

    try:
        videos_url = f"https://www.youtube.com/{handle}/videos"
        html = fetch(videos_url).decode("utf-8", errors="replace")
        CACHE_DIR.mkdir(parents=True, exist_ok=True)
        (CACHE_DIR / "youtube-videos.html").write_text(html, encoding="utf-8")

        videos = parse_videos_tab(html)
        source = videos_url

        # Страницы по continuation-токену, пока не наберём лимит.
        data = extract_initial_data(html)
        token = find_continuation_token(data) if data else ""
        seen_ids = {video["id"] for video in videos}
        for _page in range(12):
            if not token or len(videos) >= limit:
                break
            page_data = fetch_continuation(token)
            if not page_data:
                break
            fresh = [
                video
                for video in videos_from_data(page_data)
                if video["id"] not in seen_ids
            ]
            if not fresh:
                break
            for video in fresh:
                seen_ids.add(video["id"])
                videos.append(video)
            token = find_continuation_token(page_data)
    except (urllib.error.URLError, TimeoutError) as exc:
        print(f"[youtube] вкладка Videos недоступна: {exc}", file=sys.stderr)

    if len(videos) < 3:
        try:
            if not channel_id:
                channel_id = resolve_channel_id(handle)
            if not channel_id:
                print("[youtube] не удалось определить channel_id", file=sys.stderr)
                return 1

            feed_url = f"https://www.youtube.com/feeds/videos.xml?channel_id={channel_id}"
            xml_bytes = fetch(feed_url)
            (CACHE_DIR / "youtube.xml").write_bytes(xml_bytes)
            rss_videos, excluded_shorts = parse_feed(xml_bytes)
            if len(rss_videos) > len(videos):
                videos = rss_videos
            source = feed_url
        except (urllib.error.URLError, TimeoutError, ET.ParseError) as exc:
            print(f"[youtube] RSS недоступен: {exc}", file=sys.stderr)
            if not videos:
                return 1

    videos = enrich_descriptions(videos[:limit])
    updated = datetime.now(timezone.utc).isoformat(timespec="seconds")
    if OUT_FILE.is_file():
        try:
            old = json.loads(OUT_FILE.read_text(encoding="utf-8"))
        except (OSError, json.JSONDecodeError):
            old = {}
        if old.get("items") == videos:
            updated = old.get("updated", updated)
            payload = {
                "source": source,
                "channel_id": channel_id,
                "updated": updated,
                "count": len(videos),
                "shorts_excluded": excluded_shorts,
                "items": videos,
            }
            if old == payload:
                print(f"[youtube] без изменений ({len(videos)}), файл не перезаписан")
                return 0

    payload = {
        "source": source,
        "channel_id": channel_id,
        "updated": updated,
        "count": len(videos),
        "shorts_excluded": excluded_shorts,
        "items": videos,
    }

    OUT_FILE.write_text(
        json.dumps(payload, ensure_ascii=False, indent=2) + "\n",
        encoding="utf-8",
    )
    print(f"[youtube] сохранено длинных видео: {len(videos)} -> {OUT_FILE.relative_to(ROOT)}")
    return 0


if __name__ == "__main__":
    raise SystemExit(sync())
