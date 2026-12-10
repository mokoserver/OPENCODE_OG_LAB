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
                <span class="rf-parts" aria-hidden="true">
                    <span class="rf-part">
                        <svg viewBox="0 0 28 28" fill="none"><circle cx="14" cy="14" r="8.5" stroke="#c97e3f" stroke-width="5"/><circle cx="14" cy="14" r="8.5" stroke="#e8a35c" stroke-width="5" stroke-dasharray="3 5"/><path d="M14 5.5v17M5.5 14h17" stroke="#0a1420" stroke-width="1.4"/></svg>
                        <span class="mono">TOROID</span>
                    </span>
                    <span class="rf-part">
                        <svg viewBox="0 0 28 28" fill="none"><rect x="9" y="6" width="11" height="18" rx="2" fill="#17456e" stroke="#c8ccd2" stroke-width="1.4"/><ellipse cx="14.5" cy="6.5" rx="5.5" ry="2.4" fill="#c8ccd2"/><path d="M9 12h11" stroke="#e6edf3" stroke-width="2.4"/><path d="M14.5 16v4M12.5 18h4" stroke="#e6edf3" stroke-width="1.4"/></svg>
                        <span class="mono">470µF</span>
                    </span>
                    <span class="rf-part">
                        <svg viewBox="0 0 28 28" fill="none"><rect x="8" y="7" width="12" height="14" rx="1.5" fill="#101418" stroke="#8b98a9" stroke-width="1.2"/><path d="M8 10H4.5M8 14H4.5M8 18H4.5M20 10h3.5M20 14h3.5M20 18h3.5" stroke="#c8ccd2" stroke-width="1.6"/><circle cx="11.5" cy="10.5" r="1.3" fill="#d9a441"/></svg>
                        <span class="mono">MMIC</span>
                    </span>
                </span>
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
                <span class="rf-parts" aria-hidden="true">
                    <span class="rf-part">
                        <svg viewBox="0 0 36 28" fill="none"><path d="M2 14h6M28 14h6" stroke="#c8ccd2" stroke-width="1.6"/><rect x="8" y="9" width="20" height="10" rx="5" fill="#c9a876" stroke="#8a6f47" stroke-width="1.2"/><path d="M13 9v10M18 9v10M24 9v10" stroke="#8c2f26" stroke-width="2.6"/><path d="M26.5 9v10" stroke="#d9a441" stroke-width="2"/></svg>
                        <span class="mono">R · 10K</span>
                    </span>
                    <span class="rf-part">
                        <svg viewBox="0 0 28 28" fill="none"><rect x="8" y="9" width="12" height="11" rx="1.5" fill="#101418" stroke="#8b98a9" stroke-width="1.2"/><path d="M11 20v4M14 20v4.5M17 20v4" stroke="#c8ccd2" stroke-width="1.8"/><circle cx="11" cy="12.5" r="1.2" fill="#d9a441"/></svg>
                        <span class="mono">SOT-23</span>
                    </span>
                    <span class="rf-part">
                        <svg viewBox="0 0 28 28" fill="none"><path d="M9 24v-8a5 5 0 0 1 10 0v8Z" fill="#7a1d16" stroke="#ff8a75" stroke-width="1.3"/><path d="M7 24h14" stroke="#c8ccd2" stroke-width="1.8"/><path d="M11 12.5c.8-2 2.1-2.8 3.5-2.8" stroke="#ffb59d" stroke-width="1.5" stroke-linecap="round"/></svg>
                        <span class="mono">LED</span>
                    </span>
                </span>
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
