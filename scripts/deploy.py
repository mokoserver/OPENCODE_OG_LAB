#!/usr/bin/env python3
"""Выгрузка сайта на SFTP.

Читает настройки из .env (MOKO_FTP_*). Раскладка на сервере:

    <MOKO_FTP_PATH>/
        index.php, blog.php, video.php, bootstrap.php, .htaccess
        assets/...
        src/...
        data/*.json

Запуск:

    python scripts/deploy.py --dry-run   # показать, что уедет
    python scripts/deploy.py             # выгрузить

Секреты не печатаются и в git не попадают (.env в .gitignore).
"""

from __future__ import annotations

import argparse
import posixpath
import sys
from pathlib import Path

try:
    import paramiko
except ImportError:
    print("Нужен paramiko: python -m pip install paramiko", file=sys.stderr)
    raise SystemExit(1)

ROOT = Path(__file__).resolve().parent.parent
ENV_FILE = ROOT / ".env"


def load_env(path: Path) -> dict[str, str]:
    if not path.is_file():
        print(f"Не найден {path.name}. Создайте его с ключами MOKO_FTP_*.", file=sys.stderr)
        raise SystemExit(1)

    values: dict[str, str] = {}
    for raw_line in path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        value = value.strip()
        if len(value) >= 2 and value[0] == value[-1] and value[0] in ("'", '"'):
            value = value[1:-1]
        values[key.strip()] = value
    return values


def require(env: dict[str, str], key: str) -> str:
    value = env.get(key, "").strip()
    if not value:
        print(f"В .env не задан {key}", file=sys.stderr)
        raise SystemExit(1)
    return value


def collect_files() -> list[tuple[Path, str]]:
    """Пара (локальный файл, путь относительно docroot).

    Если собран dist/ (статика) — выгружаем его. Иначе — legacy-раскладка PHP.
    """
    dist = ROOT / "dist"
    if (dist / "index.html").is_file():
        items: list[tuple[Path, str]] = []
        for path in sorted(dist.rglob("*")):
            if path.is_file() and "__pycache__" not in path.parts:
                items.append((path, path.relative_to(dist).as_posix()))
        return items

    items: list[tuple[Path, str]] = []

    def add(local_root: Path, remote_prefix: str) -> None:
        for path in sorted(local_root.rglob("*")):
            if not path.is_file() or "__pycache__" in path.parts:
                continue
            relative = path.relative_to(local_root).as_posix()
            items.append((path, remote_prefix + relative))

    add(ROOT / "site", "")
    add(ROOT / "src", "src/")

    for path in sorted((ROOT / "data").glob("*.json")):
        items.append((path, f"data/{path.name}"))

    return items


def ensure_dir(sftp: paramiko.SFTPClient, path: str, created: set[str]) -> None:
    if path in ("", "/") or path in created:
        return

    parent = posixpath.dirname(path.rstrip("/"))
    if parent and parent != path:
        ensure_dir(sftp, parent, created)

    try:
        sftp.stat(path)
    except FileNotFoundError:
        sftp.mkdir(path, mode=0o755)
    created.add(path)


def connect(env: dict[str, str]) -> paramiko.SSHClient:
    client = paramiko.SSHClient()
    client.load_system_host_keys()
    client.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    client.connect(
        hostname=require(env, "MOKO_FTP_HOST"),
        port=int(env.get("MOKO_FTP_PORT", "22") or 22),
        username=require(env, "MOKO_FTP_USER"),
        password=require(env, "MOKO_FTP_PASS"),
        timeout=30,
        banner_timeout=30,
        auth_timeout=30,
        look_for_keys=False,
        allow_agent=False,
    )
    return client


def main() -> int:
    parser = argparse.ArgumentParser(description="Выгрузка сайта на SFTP")
    parser.add_argument("--dry-run", action="store_true", help="только показать файлы")
    args = parser.parse_args()

    env = load_env(ENV_FILE)
    protocol = env.get("MOKO_FTP_PROTOCOL", "sftp").strip().lower()
    if protocol != "sftp":
        print(f"Скрипт поддерживает только SFTP, в .env указано: {protocol}", file=sys.stderr)
        return 1

    remote_root = require(env, "MOKO_FTP_PATH").rstrip("/")
    files = collect_files()

    print(f"Хост: {require(env, 'MOKO_FTP_HOST')}:{env.get('MOKO_FTP_PORT', '22')}")
    print(f"Каталог: {remote_root}")
    print(f"Файлов: {len(files)}\n")

    if args.dry_run:
        for local, relative in files:
            print(f"  {relative}")
        total = sum(local.stat().st_size for local, _ in files)
        print(f"\nИтого: {total / 1024:.1f} КБ")
        return 0

    client = connect(env)
    created: set[str] = set()
    uploaded = 0
    failed: list[str] = []
    total_bytes = 0

    try:
        sftp = client.open_sftp()
        ensure_dir(sftp, remote_root, created)

        for local, relative in files:
            remote = posixpath.join(remote_root, relative)
            try:
                ensure_dir(sftp, posixpath.dirname(remote), created)
                size = local.stat().st_size
                try:
                    if sftp.stat(remote).st_size == size:
                        uploaded += 1
                        total_bytes += size
                        print(f"  = {relative} (без изменений)")
                        continue
                except FileNotFoundError:
                    pass
                sftp.put(str(local), remote)
                total_bytes += size
                uploaded += 1
                print(f"  + {relative} ({size} Б)")
            except Exception as exc:  # noqa: BLE001 — продолжаем остальные файлы
                failed.append(relative)
                print(f"  ! {relative}: {exc}", file=sys.stderr)

        sftp.close()
    finally:
        client.close()

    print(f"\nЗагружено: {uploaded} из {len(files)}, {total_bytes / 1024:.1f} КБ")
    if failed:
        print("Ошибки: " + ", ".join(failed), file=sys.stderr)
        return 1

    print(f"Готово: {remote_root}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
