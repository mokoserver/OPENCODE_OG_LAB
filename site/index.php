<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');
$projects = data_load('projects');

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

<?php
$_feedPage = paginate_items($longVideos, (int) ($_GET['page'] ?? 1), 6);
$feedVideos = $_feedPage['items'];
?>
<section class="section feed-section" id="feed">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Поток · YouTube без Shorts</p>
                <h2>Видео с описанием</h2>
            </div>
            <p class="feed-hint mono">
                <?= e($_feedPage['total']) ?> видео · страница <?= e($_feedPage['page']) ?> из <?= e($_feedPage['totalPages']) ?>
            </p>
        </div>

        <?php if (!empty($feedVideos)): ?>
            <div class="grid grid-videos grid-videos--home">
                <?php foreach ($feedVideos as $video): ?>
                    <?php require SRC_ROOT . '/templates/video-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php
            $paginationBase = '/';
            $currentPage = $_feedPage['page'];
            $totalPages = $_feedPage['totalPages'];
            $paginationAnchor = '#feed';
            require SRC_ROOT . '/templates/pagination.php';
            ?>
        <?php else: ?>
            <p class="empty">Длинных видео в ленте пока нет — канал ведёт в основном Shorts.</p>
        <?php endif; ?>

        <p class="feed-more">
            <a href="<?= e($youtubeUrl) ?>" target="_blank" rel="noopener">Канал на YouTube <span aria-hidden="true">↗</span></a>
            · <a href="/video.php">Все видео</a>
            · <a href="/blog.php">Новости из Telegram</a>
        </p>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
