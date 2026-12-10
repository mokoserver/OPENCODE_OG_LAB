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
$jsonLdExtra = seo_video_list($longVideos, 10, 'Видео Олега Германа');
$extraCss = ['/assets/css/home.css'];
$extraJs = ['/assets/js/pcb.js', '/assets/js/home.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="hero hero--pcb">
    <canvas id="pcb-canvas" aria-hidden="true"></canvas>
    <div class="container hero-narrow">
        <h1 class="visually-hidden">Олег Герман — инженер-разработчик</h1>

        <div class="hero-switch" role="group" aria-label="Что показать в ленте">
            <div class="hero-switch-info">
                <svg class="rf-bg" viewBox="0 0 320 190" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
                    <defs>
                        <pattern id="vias-info" width="14" height="12" patternUnits="userSpaceOnUse">
                            <circle cx="7" cy="6" r="2.2" fill="#d9a441"/>
                        </pattern>
                    </defs>
                    <path d="M196 14h56v12h-38v12h38" fill="none" stroke="#d9a441" stroke-width="2" opacity="0.7"/>
                    <path d="M252 38v20" stroke="#d9a441" stroke-width="2" opacity="0.7"/>
                    <circle cx="252" cy="62" r="3.2" fill="#d9a441"/>
                    <path d="M18 44h46v18" fill="none" stroke="#5b8db8" stroke-width="1.6" opacity="0.5"/>
                    <path d="M18 138h284" stroke="#c97e3f" stroke-width="2.4" opacity="0.65"/>
                    <circle cx="74" cy="138" r="3.2" fill="#d9a441"/>
                    <circle cx="146" cy="138" r="3.2" fill="#d9a441"/>
                    <circle cx="232" cy="138" r="2.8" fill="#d9a441"/>
                    <rect x="0" y="174" width="320" height="12" fill="url(#vias-info)" opacity="0.5"/>
                </svg>
                <strong>Инженерия, которую видно</strong>
                <span>Разработки, оборудование и процесс без воды: заметки — в Telegram, видео — на YouTube.</span>
            </div>

            <button
                class="hero-switch-btn hero-switch-btn--rf<?= $feedMode === 'video' ? ' is-active' : '' ?>"
                type="button"
                data-feed-switch="video"
                aria-pressed="<?= $feedMode === 'video' ? 'true' : 'false' ?>"
            >
                <svg class="rf-bg" viewBox="0 0 320 190" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
                    <defs>
                        <pattern id="vias-video" width="14" height="12" patternUnits="userSpaceOnUse">
                            <circle cx="7" cy="6" r="2.2" fill="#d9a441"/>
                        </pattern>
                    </defs>
                    <path d="M196 14h56v12h-38v12h38" fill="none" stroke="#d9a441" stroke-width="2" opacity="0.75"/>
                    <path d="M252 38v20" stroke="#d9a441" stroke-width="2" opacity="0.75"/>
                    <circle cx="252" cy="62" r="3.2" fill="#d9a441"/>
                    <path d="M18 44h46v18" fill="none" stroke="#5b8db8" stroke-width="1.6" opacity="0.55"/>
                    <circle cx="64" cy="66" r="3" fill="#5b8db8" opacity="0.7"/>
                    <path d="M286 62v76" stroke="#5b8db8" stroke-width="1.6" opacity="0.55"/>
                    <path d="M18 138h284" stroke="#c97e3f" stroke-width="2.4" opacity="0.8"/>
                    <circle cx="74" cy="138" r="3.4" fill="#d9a441"/>
                    <circle cx="146" cy="138" r="3.4" fill="#d9a441"/>
                    <circle cx="222" cy="138" r="2.6" fill="#d9a441"/>
                    <circle cx="232" cy="138" r="2.6" fill="#d9a441"/>
                    <circle cx="242" cy="138" r="2.6" fill="#d9a441"/>
                    <rect x="0" y="174" width="320" height="12" fill="url(#vias-video)" opacity="0.5"/>
                </svg>
                <span class="rf-main">
                    <span class="rf-icon badge-youtube"><?= social_icon('youtube') ?></span>
                    <span class="hero-switch-body">
                        <strong>YouTube · Видео</strong>
                    </span>
                </span>
                </button>

            <button
                class="hero-switch-btn hero-switch-btn--blog<?= $feedMode === 'blog' ? ' is-active' : '' ?>"
                type="button"
                data-feed-switch="blog"
                aria-pressed="<?= $feedMode === 'blog' ? 'true' : 'false' ?>"
            >
                <svg class="rf-bg" viewBox="0 0 320 190" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
                    <defs>
                        <pattern id="vias-blog" width="14" height="12" patternUnits="userSpaceOnUse">
                            <circle cx="7" cy="6" r="2.2" fill="#d9a441"/>
                        </pattern>
                    </defs>
                    <path d="M68 14h38v12H80v12h26" fill="none" stroke="#d9a441" stroke-width="2" opacity="0.75"/>
                    <circle cx="106" cy="38" r="3" fill="#d9a441"/>
                    <path d="M286 30h-44v20" fill="none" stroke="#6fbf9a" stroke-width="1.6" opacity="0.55"/>
                    <circle cx="242" cy="54" r="3" fill="#6fbf9a" opacity="0.7"/>
                    <path d="M30 62v76" stroke="#6fbf9a" stroke-width="1.6" opacity="0.55"/>
                    <path d="M18 138h284" stroke="#c97e3f" stroke-width="2.4" opacity="0.8"/>
                    <path d="M38 138h16M94 138h18" stroke="#c8ccd2" stroke-width="2"/>
                    <circle cx="74" cy="138" r="3" fill="#d9a441"/>
                    <circle cx="139" cy="138" r="2.4" fill="#d9a441"/>
                    <circle cx="145" cy="138" r="2.4" fill="#d9a441"/>
                    <circle cx="151" cy="138" r="2.4" fill="#d9a441"/>
                    <path d="M220 138h28" stroke="#c8ccd2" stroke-width="1.8"/>
                    <circle cx="234" cy="138" r="2.8" fill="#d9a441"/>
                    <rect x="0" y="174" width="320" height="12" fill="url(#vias-blog)" opacity="0.5"/>
                </svg>
                <span class="rf-main">
                    <span class="rf-icon badge-telegram"><?= social_icon('telegram') ?></span>
                    <span class="hero-switch-body">
                        <strong>Telegram · Блог</strong>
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
