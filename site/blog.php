<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');

$postItems = $posts['items'] ?? [];

$pageTitle = 'Блог — ' . ($profile['name'] ?? 'Олег Герман');
$pageDescription = 'Лента Telegram-канала @engeneer_13: разработки, оборудование, фото и материалы.';
$active = '/#feed';
$jsonLdExtra = seo_blog($postItems, $profile['name'] ?? 'Олег Герман');

require SRC_ROOT . '/templates/header.php';
?>

<section class="page-head">
    <div class="container tg-feed-wrap">
        <p class="eyebrow mono">Telegram · @engeneer_13</p>
        <h1>Блог</h1>
        <p class="page-lead">
            Лента канала «Engineer» как в самом Telegram: текст, фотографии и документы.
            Свежие записи — сверху.
        </p>
        <div class="page-meta mono">
            <span><?= e(count($postItems)) ?> <?= e(plural_ru(count($postItems), ['запись', 'записи', 'записей'])) ?></span>
            <?php if (!empty($posts['updated'])): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span>обновлено <?= e(ru_date($posts['updated'])) ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container tg-feed-wrap">
        <?php if (!empty($postItems)): ?>
            <div class="tg-feed" id="blog-feed">
                <?php foreach ($postItems as $post): ?>
                    <?php require SRC_ROOT . '/templates/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php
            $loadMoreTarget = 'blog-feed';
            $loadMoreBatch = 10;
            require SRC_ROOT . '/templates/load-more.php';
            ?>
        <?php else: ?>
            <p class="empty">
                Лента пока пуста. Запустите <code>python scripts/build.py</code> — скрипт подтянет посты из Telegram.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
