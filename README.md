# Сайт Олега Герман

Личная страница инженера-разработчика. Лента из Telegram и YouTube, разработки, контакты.

- Сайт: **https://og-lab.ru**
- Telegram: [@engeneer_13](https://t.me/engeneer_13) — «Engineer», разработки и оборудование
- YouTube: [@german.chanel](https://www.youtube.com/@german.chanel) — «Олег German»

## Быстрый старт

```powershell
# 1. Подтянуть свежий контент (нужен интернет)
python scripts/build.py

# 2. Запустить сайт локально (с красивыми URL через router.php)
php -S localhost:8123 -t site router.php

# 3. Открыть http://localhost:8080
```

Если порт 8080 занят, возьмите другой: `php -S localhost:8123 -t site`.

Требования: PHP 8.0+ (проверено на 8.3, `mbstring` не обязателен), Python 3.10+ (проверено на 3.12).

## Как это устроено

```
Telegram (t.me/s/…) ──┐
                      ├─ python scripts/ ──> data/*.json ──> PHP-шаблоны ──> HTML
YouTube RSS ──────────┘
```

- **Источники** настраиваются в `data/sources.json`.
- **Синхронизация** складывает посты и видео в `data/posts.json` и `data/videos.json`.
- **PHP** читает JSON и рендерит страницы. Базы нет — сайт можно переносить простым копированием.
- **Кэш** сырых ответов — в `data/cache/` (в git не попадает).

## Структура

| Путь | Назначение |
|---|---|
| `AGENTS.md` | Протокол работы агента (читать первым) |
| `memory/CONTEXT.md` | Снимок: кто, что, где остановились |
| `memory/PREFERENCES.md` | Вкусы и правила Джонни |
| `memory/LOG.md` | Лог работы по датам |
| `docs/00-brief.md` | Бриф проекта |
| `docs/01-brand.md` | Брендбук |
| `docs/02-sitemap.md` | Структура сайта |
| `docs/03-decisions.md` | Журнал решений (ADR) |
| `site/` | Корень сайта (`index.php`, `blog.php`, `video.php`) |
| `site/assets/` | CSS, JS, картинки, шрифты |
| `src/lib/` | PHP-хелперы |
| `src/templates/` | Общие шаблоны |
| `data/` | JSON-данные сайта |
| `scripts/` | Python-скрипты синхронизации |
| `assets/` | Исходники медиа |

## Страницы

- `/` — главная: узкий PCB-hero с кнопками Видео/Блог, лента с переключателем и кнопкой «Показать ещё»
- `/about.php` — о проекте: текст, факты, каналы
- `/contacts.php` — контакты: канал, группа, YouTube, копирование ссылок
- `/blog.php` — полная лента Telegram
- `/video.php` — длинные видео без Shorts
- `/brandbook.php` — брендбук (мелкая ссылка в подвале)
- `/projects.php` — портфолио (черновик, не в меню)

## Обновление контента

```powershell
python scripts/sync_telegram.py   # только Telegram
python scripts/sync_youtube.py    # только YouTube
python scripts/build.py           # всё сразу + отчёт
```

Скрипты не требуют зависимостей: `urllib`, `re`, `json`, `xml.etree` из стандартной библиотеки.

## Публикация на хостинг

Сайт живёт на **https://og-lab.ru**. Параметры SFTP лежат в `.env` (ключи `MOKO_FTP_*`), в git он не попадает.

```powershell
# посмотреть, что уедет
python scripts/deploy.py --dry-run

# выгрузить
python scripts/deploy.py
```

Раскладка на сервере:

```
<MOKO_FTP_PATH>/        ← docroot домена
    index.php, blog.php, video.php, bootstrap.php, .htaccess
    assets/…
    src/…               ← PHP-библиотека и шаблоны
    data/*.json         ← контент
```

Скрипт использует `paramiko` (`pip install paramiko`). Прямой доступ к `data/*.json` и `src/` закрыт через `.htaccess`.

Типовой цикл обновления:

```powershell
python scripts/build.py     # свежие посты и видео
python scripts/deploy.py    # выгрузка на сайт
```

## Автоматическое обновление

Сайт сам подтягивает свежий контент по расписанию. На машине разработки
нужно один раз установить задачу планировщика Windows (ежедневно в 10:00):

```powershell
powershell -ExecutionPolicy Bypass -File scripts\install_autoupdate.ps1
```

Что происходит в назначенное время (`scripts/auto_update.ps1`):

1. Синхронизация Telegram (до 60 постов, медиа скачивается локально) и YouTube
   (до 90 длинных видео постранично, без Shorts, с описаниями).
2. Если контент изменился — коммит, пуш на GitHub и выгрузка на хостинг.
3. Если изменений нет — ничего не деплоится.

Лог — в `logs/autoupdate.log`. Снять задачу:
`Unregister-ScheduledTask -TaskName OG-Lab-AutoUpdate`.
