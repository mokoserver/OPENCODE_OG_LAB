<?php

declare(strict_types=1);

require __DIR__ . '/../src/lib/data.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');

$postItems = $posts['items'] ?? [];
$avatar = avatar_path($profile['avatar'] ?? null);

$pageTitle = 'Блог — ' . ($site['title'] ?? 'Олег Герман');
$pageDescription = 'Лента Telegram-канала @engeneer_13: разработки, оборудование и материалы.';
$active = '/blog.php';

require __DIR__ . '/../src/templates/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow mono">Telegram · @engeneer_13</p>
        <h1>Блог</h1>
        <p class="page-lead">
            Полная лента канала «Engineer»: заметки, фотографии и видео.
            Свежие записи — сверху, каждая ведёт в оригинал в Telegram.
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
    <div class="container">
        <?php if (!empty($postItems)): ?>
            <div class="grid grid-posts">
                <?php foreach ($postItems as $post): ?>
                    <?php $full = true; ?>
                    <?php require __DIR__ . '/../src/templates/post-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">
                Лента пока пуста. Запустите <code>python scripts/build.py</code> — скрипт подтянет посты из Telegram.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../src/templates/footer.php'; ?>
