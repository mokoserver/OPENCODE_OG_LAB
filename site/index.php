<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');

$longVideos = long_videos($videos['items'] ?? []);
$allPosts = $posts['items'] ?? [];

$feedMode = 'video';

$pageTitle = $site['title'] ?? 'Олег Герман — инженер-разработчик';
$pageDescription = $site['description'] ?? '';
$active = '/';
$extraCss = ['/assets/css/home.css'];
$extraJs = ['/assets/js/pcb.js', '/assets/js/home.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="hero hero--pcb">
    <canvas id="pcb-canvas" aria-hidden="true"></canvas>
    <div class="container hero-narrow">
        <h1 class="visually-hidden">Олег Герман — инженер-разработчик</h1>

        <div class="hero-switch" role="group" aria-label="Что показать в ленте">
            <button
                class="hero-switch-btn hero-switch-btn--rf<?= $feedMode === 'video' ? ' is-active' : '' ?>"
                type="button"
                data-feed-switch="video"
                aria-pressed="<?= $feedMode === 'video' ? 'true' : 'false' ?>"
            >
                <span class="rf-top">
                    <span class="rf-silkscreen mono">RF-01 · СВЧ</span>
                    <span class="rf-led" aria-hidden="true"></span>
                </span>
                <span class="rf-main">
                    <span class="rf-icon badge-youtube"><?= social_icon('youtube') ?></span>
                    <span class="hero-switch-body">
                        <strong>Видео</strong>
                        <span><?= e(count($longVideos)) ?> длинных роликов с описанием</span>
                    </span>
                </span>
                <span class="rf-edge" aria-hidden="true"></span>
            </button>

            <button
                class="hero-switch-btn hero-switch-btn--blog<?= $feedMode === 'blog' ? ' is-active' : '' ?>"
                type="button"
                data-feed-switch="blog"
                aria-pressed="<?= $feedMode === 'blog' ? 'true' : 'false' ?>"
            >
                <span class="rf-top">
                    <span class="rf-silkscreen mono">MOD-02 · LOG</span>
                    <span class="rf-led" aria-hidden="true"></span>
                </span>
                <span class="rf-main">
                    <span class="rf-icon badge-telegram"><?= social_icon('telegram') ?></span>
                    <span class="hero-switch-body">
                        <strong>Блог</strong>
                        <span><?= e(count($allPosts)) ?> записей из Telegram</span>
                    </span>
                </span>
                <span class="rf-edge" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</section>

<section class="section feed-section" id="feed">
    <div class="container">
        <div class="feed-panel" data-feed-panel="video"<?= $feedMode === 'video' ? '' : ' hidden' ?>>
            <?php if (!empty($longVideos)): ?>
                <div class="grid grid-videos grid-videos--home" id="home-video-feed">
                    <?php foreach ($longVideos as $video): ?>
                        <?php require SRC_ROOT . '/templates/video-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php
                $loadMoreTarget = 'home-video-feed';
                $loadMoreBatch = 12;
                require SRC_ROOT . '/templates/load-more.php';
                ?>
            <?php else: ?>
                <p class="empty">Длинных видео в ленте пока нет — канал ведёт в основном Shorts.</p>
            <?php endif; ?>
        </div>

        <div class="feed-panel" data-feed-panel="blog"<?= $feedMode === 'blog' ? '' : ' hidden' ?>>
            <?php if (!empty($allPosts)): ?>
                <div class="tg-feed tg-feed-wrap" id="home-blog-feed">
                    <?php foreach ($allPosts as $post): ?>
                        <?php require SRC_ROOT . '/templates/post-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php
                $loadMoreTarget = 'home-blog-feed';
                $loadMoreBatch = 10;
                require SRC_ROOT . '/templates/load-more.php';
                ?>
            <?php else: ?>
                <p class="empty">Лента пока пуста. Запустите <code>python scripts/build.py</code>.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
