<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$projects = data_load('projects');

$items = $projects['items'] ?? [];
$total = count($items);
$totalLabel = str_pad((string) $total, 2, '0', STR_PAD_LEFT);

$categories = [];
foreach ($items as $item) {
    $slug = $item['category_slug'] ?? 'other';
    if (!isset($categories[$slug])) {
        $categories[$slug] = ['title' => $item['category'] ?? 'Другое', 'count' => 0];
    }
    $categories[$slug]['count']++;
}

$linkById = [];
foreach ($links['items'] ?? [] as $link) {
    $linkById[$link['id'] ?? ''] = $link;
}

$telegramUrl = $linkById['telegram']['url'] ?? 'https://t.me/engeneer_13';
$youtubeUrl = $linkById['youtube']['url'] ?? 'https://www.youtube.com/@german.chanel';

$pageTitle = 'Работы — ' . ($profile['name'] ?? 'Олег Герман');
$pageDescription = 'Разработки и разборы: навигация, ремонт, модернизация и диагностика оборудования.';
$active = '/projects/';
$extraCss = ['/assets/css/projects.css'];
$extraJs = ['/assets/js/projects.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="pr-intro">
    <div class="container">
        <p class="pr-kicker mono">Портфолио · 2026</p>
        <div class="pr-intro-grid">
            <h1 class="pr-title">Разработки</h1>
            <div class="pr-intro-side">
                <p class="pr-lead">
                    Реальные работы из канала: навигация, ремонт, модернизация и диагностика.
                    Каждая — с разбором в видео и подробностями в Telegram.
                </p>
                <p class="pr-stats mono">
                    <span><?= e($totalLabel) ?> работ</span>
                    <span><?= e(count($categories)) ?> направления</span>
                    <span>2026</span>
                </p>
            </div>
        </div>
    </div>
</section>

<div class="pr-ticker" aria-hidden="true">
    <div class="pr-ticker-track">
        <?php for ($pass = 0; $pass < 2; $pass++): ?>
            <?php foreach (['Навигация', 'Ремонт', 'Модернизация', 'Диагностика', 'Документация', 'Оборудование'] as $word): ?>
                <span><?= e($word) ?></span><i>·</i>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>

<?php if (!empty($items)): ?>
<section class="pr-showcase" data-showcase tabindex="0" aria-roledescription="карусель" aria-label="Избранные работы">
    <div class="container pr-showcase-grid">
        <ol class="pr-index" aria-label="Список работ">
            <?php foreach ($items as $i => $item): ?>
                <?php $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
                <li>
                    <button class="pr-index-btn<?= $i === 0 ? ' is-active' : '' ?>" type="button" data-index="<?= $i ?>" aria-label="Показать: <?= e($item['title'] ?? '') ?>">
                        <span><?= $num ?></span>
                        <span class="pr-index-line" aria-hidden="true"></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="pr-stage">
            <div class="pr-slides">
                <?php foreach ($items as $i => $item): ?>
                    <?php
                    $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
                    $short = $item['short_title'] ?? ($item['title'] ?? '');
                    $isFirst = $i === 0;
                    ?>
                    <article
                        class="pr-slide<?= $isFirst ? ' is-active' : '' ?>"
                        data-slide="<?= $i ?>"
                        data-num="<?= $num ?>"
                        aria-hidden="<?= $isFirst ? 'false' : 'true' ?>"
                        <?= $isFirst ? '' : 'inert' ?>
                    >
                        <p class="pr-slide-cat mono"><?= e($item['category'] ?? '') ?> · <?= e($item['year'] ?? '') ?></p>
                        <h2 class="pr-slide-title"><?= e($short) ?></h2>
                        <p class="pr-slide-summary"><?= e($item['summary'] ?? '') ?></p>
                        <div class="pr-tags">
                            <?php foreach ($item['tags'] ?? [] as $tag): ?>
                                <span><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <a class="pr-slide-link" href="<?= e($item['url'] ?? '#') ?>" target="_blank" rel="noopener">
                            <?= ($item['source'] ?? '') === 'YouTube' ? 'Смотреть разбор' : 'Открыть материал' ?>
                            <span aria-hidden="true">↗</span>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="pr-foot">
                <div class="pr-controls">
                    <button type="button" data-prev aria-label="Предыдущая работа">←</button>
                    <button type="button" data-next aria-label="Следующая работа">→</button>
                </div>
                <p class="pr-counter mono" aria-live="polite">
                    <span data-current>01</span> / <?= e($totalLabel) ?>
                </p>
                <a class="pr-scroll" href="#all">Все работы ↓</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="pr-all" id="all">
    <div class="container">
        <div class="pr-all-head">
            <h2>Все работы</h2>
            <?php if (!empty($items)): ?>
                <div class="pr-filters" role="group" aria-label="Фильтр работ">
                    <button class="pr-filter is-active" type="button" data-filter="all">
                        Все <span><?= e($totalLabel) ?></span>
                    </button>
                    <?php foreach ($categories as $slug => $category): ?>
                        <button class="pr-filter" type="button" data-filter="<?= e($slug) ?>">
                            <?= e($category['title']) ?> <span><?= str_pad((string) $category['count'], 2, '0', STR_PAD_LEFT) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($items)): ?>
            <div class="pr-grid">
                <?php foreach ($items as $i => $item): ?>
                    <?php $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
                    <a
                        class="pr-card"
                        href="<?= e($item['url'] ?? '#') ?>"
                        target="_blank"
                        rel="noopener"
                        data-category="<?= e($item['category_slug'] ?? 'other') ?>"
                    >
                        <div class="pr-card-media<?= empty($item['cover']) ? ' is-empty' : '' ?>">
                            <?php if (!empty($item['cover'])): ?>
                                <img src="<?= e($item['cover']) ?>" alt="<?= e($item['title'] ?? 'Работа Олега Германа') ?>" loading="lazy" decoding="async">
                            <?php else: ?>
                                <img src="/assets/img/logo-96.png" alt="" width="88" height="88">
                            <?php endif; ?>
                            <span class="pr-card-num mono"><?= $num ?></span>
                            <span class="pr-card-arrow" aria-hidden="true">↗</span>
                        </div>
                        <div class="pr-card-body">
                            <p class="pr-card-meta mono"><?= e($item['category'] ?? '') ?> · <?= e($item['year'] ?? '') ?></p>
                            <h3><?= e($item['title'] ?? '') ?></h3>
                            <p><?= e($item['summary'] ?? '') ?></p>
                            <div class="pr-tags">
                                <?php foreach ($item['tags'] ?? [] as $tag): ?>
                                    <span><?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <p class="pr-empty" hidden>По этому направлению пока нет работ.</p>
        <?php else: ?>
            <p class="empty">Работы скоро появятся. Пока — смотрите <a href="/video/">видео</a>.</p>
        <?php endif; ?>
    </div>
</section>

<section class="pr-cta">
    <div class="container">
        <div class="pr-cta-inner">
            <div>
                <h2>Больше — в канале</h2>
                <p>Разборы, документация и текущие работы выходят в Telegram и на YouTube.</p>
            </div>
            <div class="pr-cta-actions">
                <a class="btn btn-primary" href="<?= e($telegramUrl) ?>" target="_blank" rel="noopener">Telegram</a>
                <a class="btn btn-ghost" href="<?= e($youtubeUrl) ?>" target="_blank" rel="noopener">YouTube</a>
            </div>
        </div>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
