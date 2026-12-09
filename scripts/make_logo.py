#!/usr/bin/env python3
"""Сборка логотипа из исходного портрета.

Вход:  assets/src/portrait-source.png (640x640)
Выход: site/assets/img/
    logo-512.png          круглый логотип с кольцом, прозрачный фон
    logo-96.png           версия для шапки (ретина)
    favicon.png           64x64, тёмный скруглённый квадрат
    apple-touch-icon.png  180x180
    avatar.jpg            640x640, квадратный кроп для главной

Запуск: python scripts/make_logo.py
"""

from __future__ import annotations

from pathlib import Path

from PIL import Image, ImageDraw

ROOT = Path(__file__).resolve().parent.parent
SOURCE = ROOT / "assets" / "src" / "portrait-source.png"
OUT_DIR = ROOT / "site" / "assets" / "img"

# Кроп: убираем размытые полосы по бокам, берём голову и плечи.
CROP_BOX = (110, 0, 482, 372)

ACCENT = (78, 161, 255, 255)       # #4ea1ff
DARK = (13, 17, 23, 255)           # #0d1117

# Внутренняя отрисовка в 4x, чтобы края круга были гладкими.
SCALE = 4
BASE = 1024
CANVAS = BASE * SCALE


def circular_photo(source: Image.Image, size: int) -> Image.Image:
    photo = source.crop(CROP_BOX).resize((size, size), Image.LANCZOS)
    mask = Image.new("L", (size, size), 0)
    ImageDraw.Draw(mask).ellipse((0, 0, size - 1, size - 1), fill=255)
    photo.putalpha(mask)
    return photo


def build_logo(source: Image.Image) -> Image.Image:
    canvas = Image.new("RGBA", (CANVAS, CANVAS), (0, 0, 0, 0))

    photo_size = int(CANVAS * 0.92)
    photo = circular_photo(source, photo_size)
    offset = (CANVAS - photo_size) // 2
    canvas.alpha_composite(photo, (offset, offset))

    draw = ImageDraw.Draw(canvas)
    ring_inset = int(CANVAS * 0.016)
    ring_width = int(CANVAS * 0.018)
    draw.ellipse(
        (ring_inset, ring_inset, CANVAS - ring_inset, CANVAS - ring_inset),
        outline=ACCENT,
        width=ring_width,
    )

    return canvas.resize((512, 512), Image.LANCZOS)


def build_icon(source: Image.Image, size: int) -> Image.Image:
    canvas = Image.new("RGBA", (CANVAS, CANVAS), (0, 0, 0, 0))
    draw = ImageDraw.Draw(canvas)

    radius = int(CANVAS * 0.22)
    draw.rounded_rectangle((0, 0, CANVAS - 1, CANVAS - 1), radius=radius, fill=DARK)

    photo_size = int(CANVAS * 0.78)
    photo = circular_photo(source, photo_size)
    offset = (CANVAS - photo_size) // 2
    canvas.alpha_composite(photo, (offset, offset))

    ring_pad = int(CANVAS * 0.012)
    ring_width = int(CANVAS * 0.02)
    box = (
        offset - ring_pad,
        offset - ring_pad,
        offset + photo_size + ring_pad,
        offset + photo_size + ring_pad,
    )
    draw.ellipse(box, outline=ACCENT, width=ring_width)

    return canvas.resize((size, size), Image.LANCZOS)


def main() -> int:
    if not SOURCE.is_file():
        print(f"Нет исходника: {SOURCE}")
        return 1

    OUT_DIR.mkdir(parents=True, exist_ok=True)
    source = Image.open(SOURCE).convert("RGB")

    logo = build_logo(source)
    logo.save(OUT_DIR / "logo-512.png", optimize=True)
    logo.resize((96, 96), Image.LANCZOS).save(OUT_DIR / "logo-96.png", optimize=True)

    build_icon(source, 64).save(OUT_DIR / "favicon.png", optimize=True)
    build_icon(source, 180).save(OUT_DIR / "apple-touch-icon.png", optimize=True)

    avatar = source.crop(CROP_BOX).resize((640, 640), Image.LANCZOS)
    avatar.save(OUT_DIR / "avatar.jpg", quality=90, optimize=True, progressive=True)

    for name in ("logo-512.png", "logo-96.png", "favicon.png", "apple-touch-icon.png", "avatar.jpg"):
        path = OUT_DIR / name
        print(f"{name}: {path.stat().st_size} Б")

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
