#!/usr/bin/env python3
"""Сборка контента: запускает синхронизацию Telegram и YouTube и печатает отчёт."""

from __future__ import annotations

import json
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SCRIPTS = (
    ROOT / "scripts" / "sync_telegram.py",
    ROOT / "scripts" / "sync_youtube.py",
)


def read_count(name: str) -> int:
    path = ROOT / "data" / f"{name}.json"
    try:
        with path.open(encoding="utf-8") as fh:
            return len(json.load(fh).get("items", []))
    except (OSError, json.JSONDecodeError):
        return 0


def main() -> int:
    failures = 0
    for script in SCRIPTS:
        print(f"\n== {script.name} ==")
        code = subprocess.call([sys.executable, str(script)], cwd=ROOT)
        if code != 0:
            failures += 1
            print(f"[build] {script.name} завершился с кодом {code}", file=sys.stderr)

    print("\n== Итог ==")
    print(f"Постов Telegram: {read_count('posts')}")
    print(f"Видео YouTube:  {read_count('videos')}")

    if failures:
        print("\n[build] часть источников недоступна, данные могли остаться прежними.")
        return 1

    print("\n[build] готово. Запуск сайта: php -S localhost:8080 -t site")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
