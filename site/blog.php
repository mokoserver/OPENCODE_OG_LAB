<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');

$allPosts = $posts['items'] ?? [];
$pagination = paginate_items($allPosts, (int) ($_GET['page'] ?? 1), 5);
$postItems = $pagination['items'];

$pageTitle = 'Блог — ' . ($site['title'] ?? 'Олег Герман');
$pageDescription = 'Лента Telegram-канала @engeneer_13: разработки, оборудование, фото и материалы.';
$active = '/#feed';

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
            <span><?= e($pagination['total']) ?> <?= e(plural_ru($pagination['total'], ['запись', 'записи', 'записей'])) ?></span>
            <?php if (!empty($posts['updated'])): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span>обновлено <?= e(ru_date($posts['updated'])) ?></span>
            <?php endif; ?>
            <span class="dot-sep" aria-hidden="true">·</span>
            <span>страница <?= e($pagination['page']) ?> из <?= e($pagination['totalPages']) ?></span>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container tg-feed-wrap">
        <?php if (!empty($postItems)): ?>
            <div class="tg-feed">
                <?php foreach ($postItems as $post): ?>
                    <?php require SRC_ROOT . '/templates/post-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php
            $paginationBase = '/blog.php';
            $currentPage = $pagination['page'];
            $totalPages = $pagination['totalPages'];
            $paginationAnchor = '';
            require SRC_ROOT . '/templates/pagination.php';
            ?>
        <?php else: ?>
            <p class="empty">
                Лента пока пуста. Запустите <code>python scripts/build.py</code> — скрипт подтянет посты из Telegram.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
