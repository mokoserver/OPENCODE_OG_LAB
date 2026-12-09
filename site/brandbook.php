<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');

$name = $profile['name'] ?? 'Олег Герман';

$pageTitle = 'Брендбук — ' . $name;
$pageDescription = 'Дизайн-система сайта: логотип, палитра, типографика, сетка, компоненты и правила тона.';
$active = '/brandbook.php';
$extraCss = ['/assets/css/brandbook.css'];
$extraJs = ['/assets/js/brandbook.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="bb-hero">
    <div class="container bb-hero-grid">
        <div class="bb-hero-copy">
            <p class="bb-kicker mono">Брендбук · редакция 1 · 12.2026</p>
            <h1 class="bb-title">Инженерная<br>система</h1>
            <p class="bb-lead">
                Тёмная палитра, синий сигнал и честная типографика. Здесь — правила,
                по которым собираются сайт, видео и любые материалы. Без маркетингового
                шума: только то, что можно проверить.
            </p>
            <div class="bb-actions">
                <a class="btn btn-primary" href="#logo">Смотреть правила</a>
                <a class="btn btn-ghost" href="#tokens">CSS-токены</a>
            </div>
            <div class="bb-meta mono">
                <span>1 акцент</span>
                <span>2 шрифта</span>
                <span>16:1 контраст</span>
            </div>
        </div>

        <div class="bb-art" aria-hidden="true">
            <span class="bb-art-ring bb-art-ring-outer"></span>
            <span class="bb-art-ring bb-art-ring-inner"></span>
            <span class="bb-art-axis bb-art-axis-x"></span>
            <span class="bb-art-axis bb-art-axis-y"></span>
            <img class="bb-art-logo" src="/assets/img/logo-512.png" alt="" width="320" height="320">
            <span class="bb-art-label bb-art-label-top mono">Ø 512</span>
            <span class="bb-art-label bb-art-label-right mono">#4EA1FF</span>
            <span class="bb-art-label bb-art-label-bottom mono">1 : 1</span>
        </div>
    </div>
</section>

<div class="container bb-layout">
    <aside class="bb-side">
        <p class="bb-side-title mono">Разделы</p>
        <nav class="bb-side-nav" aria-label="Разделы брендбука">
            <a href="#logo"><span>01</span> Логотип</a>
            <a href="#color"><span>02</span> Цвет</a>
            <a href="#type"><span>03</span> Типографика</a>
            <a href="#grid"><span>04</span> Сетка</a>
            <a href="#components"><span>05</span> Компоненты</a>
            <a href="#tone"><span>06</span> Тон</a>
            <a href="#apply"><span>07</span> Применение</a>
            <a href="#tokens"><span>08</span> Токены</a>
        </nav>
        <a class="bb-side-download" href="/assets/img/logo-512.png" download>Скачать логотип ↓</a>
    </aside>

    <div class="bb-content">

        <section class="bb-section" id="logo">
            <header class="bb-head">
                <p class="bb-num mono">01</p>
                <div>
                    <h2>Логотип</h2>
                    <p class="bb-sub">
                        Круглый портрет — единственная форма знака. Кольцо — фирменный сигнал,
                        а не декор: оно отделяет знак от фона и держит оптический центр.
                    </p>
                </div>
            </header>

            <div class="bb-logo-grid">
                <figure class="bb-tile bb-tile-dark">
                    <img src="/assets/img/logo-512.png" alt="Логотип на тёмном фоне" width="180" height="180">
                    <figcaption class="mono">На тёмном · основной вариант</figcaption>
                </figure>
                <figure class="bb-tile bb-tile-light">
                    <img src="/assets/img/logo-512.png" alt="Логотип на светлом фоне" width="180" height="180">
                    <figcaption class="mono">На светлом · допустимо</figcaption>
                </figure>
            </div>

            <div class="bb-rules">
                <div class="bb-rule">
                    <span class="mono">01</span>
                    <strong>Только круг</strong>
                    <p>Никаких квадратов со скруглением и вырезок по фигуре. Круг — часть знака.</p>
                </div>
                <div class="bb-rule">
                    <span class="mono">02</span>
                    <strong>Кольцо #4EA1FF</strong>
                    <p>Толщина около 1.8% диаметра. Цвет не меняем, градиенты не добавляем.</p>
                </div>
                <div class="bb-rule">
                    <span class="mono">03</span>
                    <strong>Минимум 32 px</strong>
                    <p>Меньше — используем favicon-версию: портрет без кольца на тёмной подложке.</p>
                </div>
                <div class="bb-rule">
                    <span class="mono">04</span>
                    <strong>Поле ¼ диаметра</strong>
                    <p>Столько свободного места оставляем вокруг знака. Ничего не прижимаем к кольцу.</p>
                </div>
            </div>

            <div class="bb-sizes">
                <div class="bb-size"><img src="/assets/img/logo-512.png" alt="" width="96" height="96"><span class="mono">96 px</span></div>
                <div class="bb-size"><img src="/assets/img/logo-512.png" alt="" width="64" height="64"><span class="mono">64 px</span></div>
                <div class="bb-size"><img src="/assets/img/logo-96.png" alt="" width="42" height="42"><span class="mono">42 px · шапка</span></div>
                <div class="bb-size"><img src="/assets/img/favicon.png" alt="" width="32" height="32"><span class="mono">32 px · favicon</span></div>
            </div>

            <div class="bb-donts">
                <div class="bb-dont">
                    <div class="bb-dont-visual"><img class="is-stretched" src="/assets/img/logo-96.png" alt="" width="64" height="64"></div>
                    <p><strong>✕ Не растягивать</strong><br>Пропорции 1:1 — всегда.</p>
                </div>
                <div class="bb-dont">
                    <div class="bb-dont-visual"><img class="is-recolored" src="/assets/img/logo-96.png" alt="" width="64" height="64"></div>
                    <p><strong>✕ Не перекрашивать</strong><br>Кольцо остаётся синим.</p>
                </div>
                <div class="bb-dont">
                    <div class="bb-dont-visual is-busy"><img src="/assets/img/logo-96.png" alt="" width="64" height="64"></div>
                    <p><strong>✕ Не на пёстром</strong><br>Нужен спокойный фон или подложка.</p>
                </div>
            </div>
        </section>

        <section class="bb-section" id="color">
            <header class="bb-head">
                <p class="bb-num mono">02</p>
                <div>
                    <h2>Цвет</h2>
                    <p class="bb-sub">
                        Один сильный акцент на почти чёрном. Синий — сигнал действия,
                        янтарный — только для внимания и статуса. Остальное — фон и текст.
                    </p>
                </div>
            </header>

            <div class="bb-swatches">
                <?php
                $swatches = [
                    ['Фон', '#0d1117', 'rgb(13 17 23)'],
                    ['Панель', '#161b22', 'rgb(22 27 34)'],
                    ['Панель 2', '#1c2430', 'rgb(28 36 48)'],
                    ['Граница', '#2a3441', 'rgb(42 52 65)'],
                    ['Текст', '#e6edf3', 'rgb(230 237 243)'],
                    ['Вторичный', '#8b98a9', 'rgb(139 152 169)'],
                    ['Акцент', '#4ea1ff', 'rgb(78 161 255)'],
                    ['Акцент 2', '#f0a43a', 'rgb(240 164 58)'],
                    ['Успех', '#3fb950', 'rgb(63 185 80)'],
                ];
                foreach ($swatches as [$swName, $hex, $rgb]):
                ?>
                    <button class="bb-swatch" type="button" data-copy="<?= e($hex) ?>" title="Скопировать <?= e($hex) ?>">
                        <span class="bb-swatch-chip" style="--sw: <?= e($hex) ?>"></span>
                        <span class="bb-swatch-name"><?= e($swName) ?></span>
                        <span class="bb-swatch-hex mono"><?= e(strtoupper($hex)) ?> · <?= e($rgb) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="bb-ratio" aria-label="Пропорции цвета">
                <span style="width: 70%; background: #0d1117; color: #8b98a9;">70% фон</span>
                <span style="width: 25%; background: #1c2430; color: #c9d6e4;">25% панели</span>
                <span style="width: 5%; background: #4ea1ff; color: #06121f;">5%</span>
            </div>
            <p class="bb-note mono">Синий — сигнал, а не заливка. Если акцента больше 10% — он перестаёт работать.</p>

            <table class="bb-table">
                <thead>
                    <tr><th>Пара</th><th>Контраст</th><th>Уровень</th></tr>
                </thead>
                <tbody>
                    <tr><td>Текст на фоне</td><td>16.02 : 1</td><td>AAA</td></tr>
                    <tr><td>Вторичный текст на фоне</td><td>6.45 : 1</td><td>AA</td></tr>
                    <tr><td>Акцент на фоне</td><td>7.09 : 1</td><td>AAA</td></tr>
                    <tr><td>Акцент на панели</td><td>6.48 : 1</td><td>AA</td></tr>
                </tbody>
            </table>
        </section>

        <section class="bb-section" id="type">
            <header class="bb-head">
                <p class="bb-num mono">03</p>
                <div>
                    <h2>Типографика</h2>
                    <p class="bb-sub">
                        Заголовки — гротеск, метки и цифры — моноширинный. Два шрифта,
                        системные стеки, без загрузки веб-шрифтов: страница не платит
                        сотни килобайт за одну букву.
                    </p>
                </div>
            </header>

            <div class="bb-specimen">
                <span class="bb-specimen-label mono">Inter · 600 · −0.03em</span>
                <p>Инженер видит систему</p>
            </div>

            <div class="bb-scale">
                <div class="bb-scale-row">
                    <span class="bb-s-64">Инженер</span>
                    <span class="bb-scale-meta mono">Display · 64 / 1.0</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-44">Разработки и оборудование</span>
                    <span class="bb-scale-meta mono">H1 · 44 / 1.1</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-32">Свежее в канале</span>
                    <span class="bb-scale-meta mono">H2 · 32 / 1.2</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-22">GPS для локомотива</span>
                    <span class="bb-scale-meta mono">H3 · 22 / 1.3</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-16">Плата держит 12 В, потребление — 40 мА.</span>
                    <span class="bb-scale-meta mono">Body · 16 / 1.6</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-13">8 октября 2026 · 253 просмотра</span>
                    <span class="bb-scale-meta mono">Small · 13 / 1.5</span>
                </div>
                <div class="bb-scale-row">
                    <span class="bb-s-mono mono">@engeneer_13 · 93.125.99.128 · 12.2026</span>
                    <span class="bb-scale-meta mono">Mono · 12 / 1.4</span>
                </div>
            </div>

            <div class="bb-rules">
                <div class="bb-rule">
                    <strong>Заголовки — sans</strong>
                    <p>Inter или Segoe UI. Жирность 600–700, трекинг отрицательный.</p>
                </div>
                <div class="bb-rule">
                    <strong>Метки — mono</strong>
                    <p>Даты, просмотры, бейджи, подписи к чертежам. JetBrains Mono или Consolas.</p>
                </div>
                <div class="bb-rule">
                    <strong>Не больше двух</strong>
                    <p>Третий шрифт не появляется даже «для красоты». Иерархия — размером и цветом.</p>
                </div>
            </div>
        </section>

        <section class="bb-section" id="grid">
            <header class="bb-head">
                <p class="bb-num mono">04</p>
                <div>
                    <h2>Сетка и ритм</h2>
                    <p class="bb-sub">
                        Контейнер 1180 px, поля 24 px, 12 колонок. Отступы кратны четырём:
                        так проще держать ритм и не спорить о пикселях.
                    </p>
                </div>
            </header>

            <div class="bb-grid-vis" aria-hidden="true">
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <span class="mono"><?= $i ?></span>
                <?php endfor; ?>
            </div>
            <p class="bb-note mono">1180 px · 12 колонок · gap 20 px · padding 24 px</p>

            <div class="bb-space">
                <?php foreach ([4, 8, 12, 16, 24, 32, 48, 64, 96] as $space): ?>
                    <div class="bb-space-row">
                        <span class="mono"><?= $space ?> px</span>
                        <span class="bb-space-bar" style="width: <?= (int) round($space / 96 * 100) ?>%"></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="bb-radii">
                <div class="bb-radius"><span class="bb-radius-chip is-10"></span><span class="mono">10 · метки</span></div>
                <div class="bb-radius"><span class="bb-radius-chip is-16"></span><span class="mono">16 · карточки</span></div>
                <div class="bb-radius"><span class="bb-radius-chip is-28"></span><span class="mono">28 · крупные блоки</span></div>
                <div class="bb-radius"><span class="bb-radius-chip is-pill"></span><span class="mono">999 · кнопки</span></div>
            </div>
        </section>

        <section class="bb-section" id="components">
            <header class="bb-head">
                <p class="bb-num mono">05</p>
                <div>
                    <h2>Компоненты</h2>
                    <p class="bb-sub">
                        Минимальный набор: кнопки, бейджи, карточка, ссылка, таблица.
                        Всё остальное собирается из них.
                    </p>
                </div>
            </header>

            <div class="bb-demo">
                <span class="bb-demo-label mono">Кнопки</span>
                <a class="btn btn-primary" href="#components">Смотреть видео</a>
                <a class="btn btn-ghost" href="#components">Telegram-канал</a>
                <button class="btn btn-primary" type="button" disabled>Недоступно</button>
            </div>

            <div class="bb-demo">
                <span class="bb-demo-label mono">Бейджи</span>
                <span class="bb-badge bb-badge-tg">TG</span>
                <span class="bb-badge bb-badge-yt">YT</span>
                <span class="bb-badge bb-badge-pdf">PDF</span>
                <span class="bb-badge">разработки</span>
                <span class="bb-badge bb-badge-accent">новое</span>
            </div>

            <div class="bb-demo bb-demo-cards">
                <span class="bb-demo-label mono">Карточка</span>
                <article class="bb-card">
                    <div class="bb-card-media">
                        <img src="/assets/img/logo-96.png" alt="" width="64" height="64">
                        <span class="bb-card-chip mono">проект</span>
                    </div>
                    <div class="bb-card-body">
                        <p class="bb-card-meta mono">разработка · 2026</p>
                        <h3>GPS для локомотива</h3>
                        <p>Плата, прошивка и корпус: от схемы до полевых испытаний.</p>
                        <a href="#components">Открыть проект →</a>
                    </div>
                </article>
                <article class="bb-card">
                    <div class="bb-card-media is-alt">
                        <img src="/assets/img/logo-96.png" alt="" width="64" height="64">
                        <span class="bb-card-chip mono">видео</span>
                    </div>
                    <div class="bb-card-body">
                        <p class="bb-card-meta mono">YouTube · 4 ноября</p>
                        <h3>Проблемы после горе-ремонтников</h3>
                        <p>Разбираем s80/70 и показываем, что было сделано не так.</p>
                        <a href="#components">Смотреть →</a>
                    </div>
                </article>
            </div>

            <div class="bb-demo">
                <span class="bb-demo-label mono">Ссылка-строка</span>
                <a class="bb-linkrow" href="https://t.me/engeneer_13" target="_blank" rel="noopener">
                    <span class="bb-linkrow-badge">TG</span>
                    <span class="bb-linkrow-body">
                        <strong>Telegram-канал</strong>
                        <span>@engeneer_13 — разработки и оборудование</span>
                    </span>
                    <span class="bb-linkrow-arrow" aria-hidden="true">↗</span>
                </a>
            </div>

            <table class="bb-table">
                <thead>
                    <tr><th>Параметр</th><th>Значение</th><th>Статус</th></tr>
                </thead>
                <tbody>
                    <tr><td>Стек</td><td>PHP 8 · JSON · без БД</td><td>работает</td></tr>
                    <tr><td>Палитра</td><td>1 акцент + 2 служебных</td><td>утверждена</td></tr>
                    <tr><td>Шрифты</td><td>системные, 0 загрузок</td><td>работает</td></tr>
                </tbody>
            </table>
        </section>

        <section class="bb-section" id="tone">
            <header class="bb-head">
                <p class="bb-num mono">06</p>
                <div>
                    <h2>Тон</h2>
                    <p class="bb-sub">
                        Инженерно, конкретно, с уважением к читателю. Показываем и то,
                        что получилось, и то, что сломалось. Без продающего пафоса.
                    </p>
                </div>
            </header>

            <div class="bb-principles">
                <div class="bb-rule">
                    <span class="mono">01</span>
                    <strong>Факт вместо оценки</strong>
                    <p>«12 В, 40 мА» сильнее, чем «высокая эффективность».</p>
                </div>
                <div class="bb-rule">
                    <span class="mono">02</span>
                    <strong>Коротко</strong>
                    <p>Одно предложение — одна мысль. Лишние слова режем.</p>
                </div>
                <div class="bb-rule">
                    <span class="mono">03</span>
                    <strong>Честно</strong>
                    <p>Ошибки и ограничения называем прямо. Это часть работы.</p>
                </div>
            </div>

            <div class="bb-tone">
                <div class="bb-quote">
                    <span class="mono">Да</span>
                    <p>«Плата держит 12 В, потребление — 40 мА. Проверил осциллографом.»</p>
                </div>
                <div class="bb-quote bb-quote-bad">
                    <span class="mono">Нет</span>
                    <p>«Инновационное решение, не имеющее аналогов!»</p>
                </div>
                <div class="bb-quote">
                    <span class="mono">Да</span>
                    <p>«Не заработало с первого раза — показываю, где ошибся.»</p>
                </div>
                <div class="bb-quote bb-quote-bad">
                    <span class="mono">Нет</span>
                    <p>«Всё идеально, просто поверьте.»</p>
                </div>
            </div>

            <div class="bb-words">
                <div>
                    <p class="bb-words-title mono">Используем</p>
                    <div class="bb-word-list">
                        <span>разработка</span><span>плата</span><span>схема</span>
                        <span>замер</span><span>проверил</span><span>работает</span>
                    </div>
                </div>
                <div>
                    <p class="bb-words-title mono">Не используем</p>
                    <div class="bb-word-list is-bad">
                        <span>инновационный</span><span>уникальный</span><span>революционный</span>
                        <span>синергия</span><span>экосистема</span><span>лидер рынка</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="bb-section" id="apply">
            <header class="bb-head">
                <p class="bb-num mono">07</p>
                <div>
                    <h2>Применение</h2>
                    <p class="bb-sub">
                        Один знак — разные носители: шапка сайта, аватар, favicon,
                        карточка для соцсетей. Ничего не перерисовываем вручную.
                    </p>
                </div>
            </header>

            <div class="bb-app-header">
                <div class="bb-app-brand">
                    <img src="/assets/img/logo-96.png" alt="" width="36" height="36">
                    <div>
                        <strong><?= e($name) ?></strong>
                        <span class="mono">инженер-разработчик</span>
                    </div>
                </div>
                <nav class="bb-app-nav mono" aria-label="Пример навигации">
                    <span>Главная</span><span>Блог</span><span>Видео</span><span>Брендбук</span><span>Связь</span>
                </nav>
            </div>
            <p class="bb-note mono">Шапка: логотип 42 px, имя 15 px, роль 12 px mono.</p>

            <div class="bb-avatars">
                <div class="bb-avatar"><img src="/assets/img/logo-512.png" alt="" width="96" height="96"><span class="mono">96</span></div>
                <div class="bb-avatar"><img src="/assets/img/logo-512.png" alt="" width="64" height="64"><span class="mono">64</span></div>
                <div class="bb-avatar"><img src="/assets/img/favicon.png" alt="" width="32" height="32"><span class="mono">32</span></div>
                <div class="bb-avatar"><img src="/assets/img/apple-touch-icon.png" alt="" width="48" height="48"><span class="mono">180 · iOS</span></div>
            </div>

            <div class="bb-og">
                <img src="/assets/img/logo-512.png" alt="" width="160" height="160">
                <div class="bb-og-copy">
                    <p class="mono">og-lab.ru</p>
                    <h3><?= e($name) ?></h3>
                    <p>Разработки, оборудование и инженерия — без воды.</p>
                </div>
                <span class="bb-og-url mono">1200 × 630</span>
            </div>
            <p class="bb-note mono">Карточка для соцсетей: тёмный фон, знак слева, имя и тезис справа.</p>
        </section>

        <section class="bb-section" id="tokens">
            <header class="bb-head">
                <p class="bb-num mono">08</p>
                <div>
                    <h2>Токены и файлы</h2>
                    <p class="bb-sub">
                        Всё, что нужно, чтобы собрать макет: переменные CSS и готовые
                        файлы логотипа. Одна палитра, один набор.
                    </p>
                </div>
            </header>

            <div class="bb-code">
                <button class="bb-copy mono" type="button" data-copy-from="#tokens-code">Копировать</button>
<pre id="tokens-code"><code><span class="c">/* Палитра и ритм */</span>
:root {
  --bg: #0d1117;
  --panel: #161b22;
  --panel-2: #1c2430;
  --border: #2a3441;
  --text: #e6edf3;
  --muted: #8b98a9;
  --accent: #4ea1ff;
  --accent-2: #f0a43a;
  --success: #3fb950;

  --radius-sm: 10px;
  --radius: 16px;
  --container: 1180px;

  --font-sans: Inter, "Segoe UI", system-ui, sans-serif;
  --font-mono: "JetBrains Mono", Consolas, monospace;
}</code></pre>
            </div>

            <div class="bb-downloads">
                <a class="bb-download" href="/assets/img/logo-512.png" download>
                    <strong>logo-512.png</strong><span class="mono">PNG · 512</span>
                </a>
                <a class="bb-download" href="/assets/img/logo-96.png" download>
                    <strong>logo-96.png</strong><span class="mono">PNG · 96</span>
                </a>
                <a class="bb-download" href="/assets/img/favicon.png" download>
                    <strong>favicon.png</strong><span class="mono">PNG · 64</span>
                </a>
                <a class="bb-download" href="/assets/img/apple-touch-icon.png" download>
                    <strong>apple-touch-icon.png</strong><span class="mono">PNG · 180</span>
                </a>
                <a class="bb-download" href="/assets/img/avatar.jpg" download>
                    <strong>avatar.jpg</strong><span class="mono">JPEG · 640</span>
                </a>
            </div>

            <p class="bb-note mono">
                Исходник: assets/src/portrait-source.png · генератор: scripts/make_logo.py.
                Файлы не правятся руками — набор пересобирается одной командой.
            </p>
        </section>

    </div>
</div>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
