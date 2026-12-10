<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');

$videoItems = long_videos($videos['items'] ?? []);
$pagination = paginate_items($videoItems, (int) ($_GET['page'] ?? 1), 9);
$videoItems = $pagination['items'];

$pageTitle = 'Видео — ' . ($site['title'] ?? 'Олег Герман');
$pageDescription = 'Длинные видео Олега Герман без Shorts: разработки, оборудование, обзоры и процессы.';
$active = '/#feed';

require SRC_ROOT . '/templates/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow mono">YouTube · @german.chanel</p>
        <h1>Видео</h1>
        <p class="page-lead">
            Длинные видео без Shorts: разработки, оборудование и разборы.
            Каждый ролик открывается на YouTube, а обсуждение и материалы — в Telegram.
        </p>
        <div class="page-meta mono">
            <span><?= e($pagination['total']) ?> видео без Shorts</span>
            <?php if (!empty($videos['updated'])): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span>обновлено <?= e(ru_date($videos['updated'])) ?></span>
            <?php endif; ?>
            <span class="dot-sep" aria-hidden="true">·</span>
            <span>страница <?= e($pagination['page']) ?> из <?= e($pagination['totalPages']) ?></span>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <?php if (!empty($videoItems)): ?>
            <div class="grid grid-videos">
                <?php foreach ($videoItems as $video): ?>
                    <?php require SRC_ROOT . '/templates/video-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php
            $paginationBase = '/video.php';
            $currentPage = $pagination['page'];
            $totalPages = $pagination['totalPages'];
            $paginationAnchor = '';
            require SRC_ROOT . '/templates/pagination.php';
            ?>
        <?php else: ?>
            <p class="empty">
                Видео пока не загружены. Запустите <code>python scripts/build.py</code> — скрипт подтянет длинные видео с канала.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
