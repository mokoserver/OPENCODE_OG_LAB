#!/usr/bin/env python3
"""Генерация OG-картинки 1200x630: site/assets/img/og.jpg.

Запуск: python scripts/make_og.py
"""

from __future__ import annotations

import random
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parent.parent
LOGO = ROOT / "site" / "assets" / "img" / "logo-512.png"
OUT = ROOT / "site" / "assets" / "img" / "og.jpg"

W, H = 1200, 630
BG = (13, 17, 23)
ACCENT = (78, 161, 255)
GOLD = (217, 164, 65)


def font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    candidates = [
        Path(r"C:\Windows\Fonts\segoeuib.ttf" if bold else r"C:\Windows\Fonts\segoeui.ttf"),
        Path(r"C:\Windows\Fonts\arialbd.ttf" if bold else r"C:\Windows\Fonts\arial.ttf"),
        Path("/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf" if bold else "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"),
    ]
    for path in candidates:
        if path.is_file():
            return ImageFont.truetype(str(path), size=size)
    return ImageFont.load_default()


def draw_traces(draw: ImageDraw.ImageDraw) -> None:
    random.seed(42)
    for _ in range(26):
        x = random.randint(30, W - 180)
        y = random.randint(30, H - 60)
        points = [(x, y)]
        horizontal = random.random() > 0.5
        for _seg in range(random.randint(2, 4)):
            length = random.randint(50, 190)
            if horizontal:
                points.append((points[-1][0] + length, points[-1][1]))
            else:
                points.append((points[-1][0], points[-1][1] + length))
            horizontal = not horizontal
        draw.line(points, fill=(38, 60, 88), width=3)
        for px, py in points[::2]:
            draw.ellipse((px - 5, py - 5, px + 5, py + 5), fill=(30, 48, 70), outline=ACCENT, width=1)


def main() -> int:
    image = Image.new("RGB", (W, H), BG)
    draw = ImageDraw.Draw(image, "RGBA")

    # Мягкое свечение справа сверху.
    glow = Image.new("RGB", (W, H), BG)
    glow_draw = ImageDraw.Draw(glow)
    glow_draw.ellipse((760, -260, 1420, 320), fill=(16, 38, 62))
    image = Image.blend(image, glow, 0.55)
    draw = ImageDraw.Draw(image, "RGBA")

    draw_traces(draw)

    # Золотой меандр в правом верхнем углу.
    draw.line([(930, 56), (1080, 56), (1080, 84), (980, 84), (980, 112), (1080, 112)], fill=GOLD, width=4)

    # Логотип слева.
    logo = Image.open(LOGO).convert("RGBA").resize((360, 360), Image.LANCZOS)
    image.paste(logo, (84, 135), logo)
    draw = ImageDraw.Draw(image, "RGBA")

    # Текст справа.
    x = 500
    draw.text((x, 150), "ОЛЕГ ГЕРМАН", font=font(68, bold=True), fill=(230, 237, 243))
    draw.text((x, 238), "Инженер-разработчик", font=font(34), fill=ACCENT)
    draw.rectangle((x, 300, x + 72, 306), fill=GOLD)
    draw.text((x, 332), "Разработки, оборудование", font=font(30), fill=(180, 196, 214))
    draw.text((x, 374), "и инженерия — без воды", font=font(30), fill=(180, 196, 214))
    draw.text((x, 456), "og-lab.ru", font=font(24, bold=True), fill=(139, 152, 169))

    OUT.parent.mkdir(parents=True, exist_ok=True)
    image.save(OUT, quality=90, optimize=True, progressive=True)
    print(f"OG: {OUT} ({OUT.stat().st_size} Б)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
