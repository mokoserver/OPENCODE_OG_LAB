<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');
$projects = data_load('projects');

$postItems = $posts['items'] ?? [];
$longVideos = long_videos($videos['items'] ?? []);
$projectItems = $projects['items'] ?? [];
$siteLinks = visible_links($links);

$linkById = [];
foreach ($links['items'] ?? [] as $item) {
    $linkById[$item['id'] ?? ''] = $item;
}

$telegramUrl = $linkById['telegram']['url'] ?? 'https://t.me/engeneer_13';
$youtubeUrl = $linkById['youtube']['url'] ?? 'https://www.youtube.com/@german.chanel';
$subscribers = (int) ($profile['stats']['subscribers'] ?? 0);
$avatar = avatar_path($profile['avatar'] ?? null);

$pageTitle = $site['title'] ?? 'Олег Герман — инженер-разработчик';
$pageDescription = $site['description'] ?? '';
$active = '/';
$extraCss = ['/assets/css/home.css'];
$extraJs = ['/assets/js/pcb.js', '/assets/js/home.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="hero hero--pcb">
    <canvas id="pcb-canvas" aria-hidden="true"></canvas>
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow mono">Олег Герман · инженер-разработчик</p>
            <h1 class="hero-title">Инженерия,<br>которую видно</h1>
            <p class="hero-tagline"><?= e($profile['tagline'] ?? '') ?></p>
            <p class="hero-bio"><?= e($profile['bio'] ?? '') ?></p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="#feed">Свежий поток</a>
                <a class="btn btn-ghost" href="/contacts.php">Связаться</a>
            </div>

            <dl class="stats">
                <div class="stat">
                    <dt>Подписчики TG</dt>
                    <dd><?= e(number_format($subscribers, 0, '.', ' ')) ?></dd>
                </div>
                <div class="stat">
                    <dt>Видео без Shorts</dt>
                    <dd><?= e(count($longVideos)) ?></dd>
                </div>
                <div class="stat">
                    <dt>Работ</dt>
                    <dd><?= e(str_pad((string) count($projectItems), 2, '0', STR_PAD_LEFT)) ?></dd>
                </div>
            </dl>
        </div>

        <aside class="hero-board-wrap">
            <div class="hero-board" id="hero-board">
                <span class="board-silkscreen board-silkscreen--tl mono">OG-LAB · REV 2.1</span>
                <span class="board-silkscreen board-silkscreen--br mono">12V ⎓</span>
                <span class="board-silkscreen board-silkscreen--bl mono">J1 · «Engineer»</span>

                <button class="board-node" type="button" style="--x:12%;--y:18%" data-readout="GPS · приёмник · антенна на крыше" aria-label="Узел GPS">GPS</button>
                <button class="board-node" type="button" style="--x:84%;--y:22%" data-readout="12V · питание платы · стабилизатор" aria-label="Узел питания 12 вольт">12V</button>
                <button class="board-node" type="button" style="--x:10%;--y:78%" data-readout="TX/RX · связь с модулем · 115200" aria-label="Узел связи">TX</button>
                <button class="board-node" type="button" style="--x:86%;--y:76%" data-readout="S70/80 · кораблик · ходовые испытания" aria-label="Узел S70">S70</button>

                <div class="chip" aria-hidden="true">
                    <span class="chip-pins chip-pins--left"></span>
                    <span class="chip-pins chip-pins--right"></span>
                    <span class="chip-dot"></span>
                    <span class="chip-body">
                        <?php if ($avatar !== null): ?>
                            <img src="<?= e($avatar) ?>" alt="<?= e($profile['name'] ?? 'Олег Герман') ?>" width="320" height="320">
                        <?php else: ?>
                            <span class="chip-fallback"><?= e(initials($profile['name'] ?? 'Олег Герман')) ?></span>
                        <?php endif; ?>
                    </span>
                    <span class="chip-label mono">GERMAN · DEV</span>
                </div>

                <p class="board-readout mono" data-readout-line role="status">Наведите курсор на плату — узлы кликабельны</p>
            </div>
        </aside>
    </div>
</section>

<section class="section feed-section" id="feed">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Поток</p>
                <h2>Новости, видео и работы</h2>
            </div>
            <p class="feed-hint mono">TG · YouTube · проекты — в одном месте</p>
        </div>

        <div class="feed-tabs" data-tabs>
            <div class="feed-tabbar" role="tablist" aria-label="Ленты сайта">
                <button class="feed-tab is-active" type="button" role="tab" id="tab-news" aria-selected="true" aria-controls="panel-news" data-tab="news">
                    <span class="feed-tab-icon badge-telegram"><?= social_icon('telegram') ?></span>
                    Новости
                    <span class="feed-tab-count mono"><?= e(count($postItems)) ?></span>
                </button>
                <button class="feed-tab" type="button" role="tab" id="tab-video" aria-selected="false" aria-controls="panel-video" data-tab="video" tabindex="-1">
                    <span class="feed-tab-icon badge-youtube"><?= social_icon('youtube') ?></span>
                    Видео
                    <span class="feed-tab-count mono"><?= e(count($longVideos)) ?></span>
                </button>
                <button class="feed-tab" type="button" role="tab" id="tab-projects" aria-selected="false" aria-controls="panel-projects" data-tab="projects" tabindex="-1">
                    <span class="feed-tab-icon feed-tab-icon--plain mono">01</span>
                    Работы
                    <span class="feed-tab-count mono"><?= e(str_pad((string) count($projectItems), 2, '0', STR_PAD_LEFT)) ?></span>
                </button>
            </div>

            <div class="feed-panel is-active" role="tabpanel" id="panel-news" aria-labelledby="tab-news" data-panel="news">
                <?php if (!empty($postItems)): ?>
                    <div class="grid grid-posts">
                        <?php foreach (array_slice($postItems, 0, 6) as $post): ?>
                            <?php require SRC_ROOT . '/templates/post-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <p class="feed-more"><a href="/blog.php">Все новости из Telegram <span aria-hidden="true">→</span></a></p>
                <?php else: ?>
                    <p class="empty">Лента пока пуста. Запустите <code>python scripts/build.py</code>.</p>
                <?php endif; ?>
            </div>

            <div class="feed-panel" role="tabpanel" id="panel-video" aria-labelledby="tab-video" data-panel="video" hidden>
                <?php if (!empty($longVideos)): ?>
                    <div class="grid grid-videos grid-videos--home">
                        <?php foreach (array_slice($longVideos, 0, 6) as $video): ?>
                            <?php require SRC_ROOT . '/templates/video-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <p class="feed-more"><a href="/video.php">Все длинные видео <span aria-hidden="true">→</span></a></p>
                <?php else: ?>
                    <p class="empty">Длинных видео в ленте пока нет — канал ведёт в основном Shorts.</p>
                <?php endif; ?>
            </div>

            <div class="feed-panel" role="tabpanel" id="panel-projects" aria-labelledby="tab-projects" data-panel="projects" hidden>
                <?php if (!empty($projectItems)): ?>
                    <div class="grid grid-projects-home">
                        <?php foreach (array_slice($projectItems, 0, 4) as $i => $item): ?>
                            <?php $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
                            <article class="card project-card">
                                <a class="project-cover" href="<?= e($item['url'] ?? '#') ?>" target="_blank" rel="noopener">
                                    <?php if (!empty($item['cover'])): ?>
                                        <img src="<?= e($item['cover']) ?>" alt="" loading="lazy" decoding="async">
                                    <?php endif; ?>
                                    <span class="project-num mono"><?= $num ?></span>
                                </a>
                                <div class="card-body">
                                    <div class="card-meta mono">
                                        <span><?= e($item['category'] ?? '') ?></span>
                                        <span class="dot-sep" aria-hidden="true">·</span>
                                        <span><?= e($item['year'] ?? '') ?></span>
                                    </div>
                                    <h3 class="video-title">
                                        <a href="<?= e($item['url'] ?? '#') ?>" target="_blank" rel="noopener"><?= e($item['title'] ?? '') ?></a>
                                    </h3>
                                    <p class="card-text card-text--muted"><?= e(short_text((string) ($item['summary'] ?? ''), 120)) ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="feed-more"><a href="/projects.php">Все работы <span aria-hidden="true">→</span></a></p>
                <?php else: ?>
                    <p class="empty">Работы скоро появятся.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section about-section" id="about">
    <div class="container about-grid">
        <div class="about-copy">
            <p class="eyebrow mono">О проекте</p>
            <h2>Показываю дело, а не обещания</h2>
            <p>
                Здесь собраны разработки, оборудование и материалы, которые Олег показывает
                в Telegram и на YouTube. Сайт — точка входа: свежий поток, длинные видео и все способы связи.
            </p>
            <p>
                Без баз данных и лишних зависимостей: контент обновляется скриптом,
                страницы собираются на PHP, данные лежат в обычных JSON-файлах.
            </p>
            <p>
                <a href="/contacts.php">Страница контактов →</a>
            </p>
        </div>

        <ul class="fact-list">
            <li>
                <span class="fact-label mono">Канал</span>
                <span class="fact-value">Telegram «Engineer»</span>
            </li>
            <li>
                <span class="fact-label mono">Видео</span>
                <span class="fact-value">YouTube «Олег German»</span>
            </li>
            <li>
                <span class="fact-label mono">Тематика</span>
                <span class="fact-value">Разработки и оборудование</span>
            </li>
            <li>
                <span class="fact-label mono">Лента</span>
                <span class="fact-value">Новости · видео · работы</span>
            </li>
        </ul>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
