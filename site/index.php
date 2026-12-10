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
                    <circle cx="74" cy="138" r="11" fill="rgba(8,18,28,0.45)" stroke="#c97e3f" stroke-width="5"/>
                    <circle cx="74" cy="138" r="11" fill="none" stroke="#e8a35c" stroke-width="5" stroke-dasharray="3 5"/>
                    <rect x="136" y="116" width="20" height="24" rx="2" fill="#17456e" stroke="#c8ccd2" stroke-width="1.3"/>
                    <ellipse cx="146" cy="116.5" rx="10" ry="3" fill="#c8ccd2"/>
                    <path d="M136 126h20" stroke="#e6edf3" stroke-width="2.4"/>
                    <circle cx="146" cy="138" r="3.4" fill="#d9a441"/>
                    <rect x="214" y="114" width="36" height="22" rx="1.5" fill="#101418" stroke="#8b98a9" stroke-width="1.2"/>
                    <path d="M222 136v5M232 136v5M242 136v5" stroke="#c8ccd2" stroke-width="1.8"/>
                    <circle cx="222" cy="138" r="2.6" fill="#d9a441"/>
                    <circle cx="232" cy="138" r="2.6" fill="#d9a441"/>
                    <circle cx="242" cy="138" r="2.6" fill="#d9a441"/>
                    <circle cx="221" cy="120" r="1.6" fill="#d9a441"/>
                    <text x="74" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#dbeafe" opacity="0.72">TOROID</text>
                    <text x="146" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#dbeafe" opacity="0.72">470µF</text>
                    <text x="232" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#dbeafe" opacity="0.72">MMIC</text>
                    <rect x="0" y="174" width="320" height="12" fill="url(#vias-video)" opacity="0.5"/>
                </svg>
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
                    <rect x="54" y="130" width="40" height="15" rx="7.5" fill="#c9a876" stroke="#8a6f47" stroke-width="1.2"/>
                    <path d="M64 130v15M72 130v15M82 130v15" stroke="#8c2f26" stroke-width="2.6"/>
                    <path d="M88 130v15" stroke="#d9a441" stroke-width="2"/>
                    <circle cx="74" cy="138" r="3" fill="#d9a441"/>
                    <rect x="132" y="116" width="26" height="19" rx="1.5" fill="#101418" stroke="#8b98a9" stroke-width="1.2"/>
                    <path d="M139 135v6M145 135v6M151 135v6" stroke="#c8ccd2" stroke-width="1.8"/>
                    <circle cx="139" cy="138" r="2.4" fill="#d9a441"/>
                    <circle cx="145" cy="138" r="2.4" fill="#d9a441"/>
                    <circle cx="151" cy="138" r="2.4" fill="#d9a441"/>
                    <circle cx="137" cy="121" r="1.4" fill="#d9a441"/>
                    <path d="M224 138v-12a10 10 0 0 1 20 0v12Z" fill="#7a1d16" stroke="#ff8a75" stroke-width="1.3"/>
                    <path d="M228 126c1-3.4 2.8-4.8 5.5-5" stroke="#ffb59d" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M220 138h28" stroke="#c8ccd2" stroke-width="1.8"/>
                    <circle cx="234" cy="138" r="2.8" fill="#d9a441"/>
                    <text x="74" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#d8f3e5" opacity="0.72">R · 10K</text>
                    <text x="145" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#d8f3e5" opacity="0.72">SOT-23</text>
                    <text x="234" y="164" text-anchor="middle" font-family="monospace" font-size="8.5" letter-spacing="1.5" fill="#d8f3e5" opacity="0.72">LED</text>
                    <rect x="0" y="174" width="320" height="12" fill="url(#vias-blog)" opacity="0.5"/>
                </svg>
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
