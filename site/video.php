<?php

declare(strict_types=1);

require __DIR__ . '/../src/lib/data.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');

$videoItems = $videos['items'] ?? [];

$pageTitle = 'Видео — ' . ($site['title'] ?? 'Олег Герман');
$pageDescription = 'Видео Олега Герман: разработки, оборудование, обзоры и процессы.';
$active = '/video.php';

require __DIR__ . '/../src/templates/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow mono">YouTube · @german.chanel</p>
        <h1>Видео</h1>
        <p class="page-lead">
            Разработки и оборудование в видеоформате. Каждый ролик открывается на YouTube,
            а обсуждение и материалы — в Telegram-канале.
        </p>
        <div class="page-meta mono">
            <span><?= e(count($videoItems)) ?> <?= e(plural_ru(count($videoItems), ['видео', 'видео', 'видео'])) ?></span>
            <?php if (!empty($videos['updated'])): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span>обновлено <?= e(ru_date($videos['updated'])) ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <?php if (!empty($videoItems)): ?>
            <div class="grid grid-videos">
                <?php foreach ($videoItems as $video): ?>
                    <?php require __DIR__ . '/../src/templates/video-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">
                Видео пока не загружены. Запустите <code>python scripts/build.py</code> — скрипт подтянет RSS канала.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../src/templates/footer.php'; ?>
