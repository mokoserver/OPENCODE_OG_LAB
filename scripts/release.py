#!/usr/bin/env python3
"""Обязательный релиз проекта: деплой + коммит + пуш.

Правило из AGENTS.md: любая правка не завершена, пока не сделан коммит,
пуш на GitHub и выгрузка на хостинг.

Использование:
    python scripts/release.py -m "Что сделано"
    python scripts/release.py -m "Что сделано" --no-deploy
"""

from __future__ import annotations

import argparse
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent


def run(args: list[str], *, check: bool = True) -> subprocess.CompletedProcess[str]:
    print(f"\n$ {' '.join(args)}")
    return subprocess.run(args, cwd=ROOT, text=True, check=check)


def main() -> int:
    parser = argparse.ArgumentParser(description="Релиз: деплой, коммит, пуш")
    parser.add_argument("-m", "--message", required=True, help="текст коммита")
    parser.add_argument("--no-deploy", action="store_true", help="пропустить выгрузку на хостинг")
    args = parser.parse_args()

    if not (ROOT / ".git").exists():
        print("Нет .git — сначала git init", file=sys.stderr)
        return 1

    if not args.no_deploy:
        print("\n== Статическая сборка ==")
        build = subprocess.run(
            [sys.executable, str(ROOT / "scripts" / "build_static.py")],
            cwd=ROOT,
        )
        if build.returncode != 0:
            print("[release] статическая сборка не прошла, релиз прерван", file=sys.stderr)
            return 1

        result = subprocess.run(
            [sys.executable, str(ROOT / "scripts" / "deploy.py")],
            cwd=ROOT,
        )
        if result.returncode != 0:
            print("[release] деплой не прошёл, релиз прерван", file=sys.stderr)
            return 1

    run(["git", "add", "-A"])
    status = subprocess.run(
        ["git", "status", "--porcelain"],
        cwd=ROOT,
        capture_output=True,
        text=True,
        check=True,
    ).stdout.strip()

    if status:
        run(["git", "commit", "-q", "-m", args.message])
        print("[release] коммит создан")
    else:
        print("[release] изменений для коммита нет")

    run(["git", "push", "origin", "master"])
    run(["git", "status", "-sb"])

    print("\n[release] готово: сайт на хостинге, код на GitHub")
    print("Проверьте живой сайт: https://og-lab.ru")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
