<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');
$projects = data_load('projects');

$longVideos = long_videos($videos['items'] ?? []);
$projectItems = $projects['items'] ?? [];
$subscribers = (int) ($profile['stats']['subscribers'] ?? 0);
$avatar = avatar_path($profile['avatar'] ?? null);

$linkById = [];
foreach ($links['items'] ?? [] as $item) {
    $linkById[$item['id'] ?? ''] = $item;
}

$telegramUrl = $linkById['telegram']['url'] ?? 'https://t.me/engeneer_13';
$youtubeUrl = $linkById['youtube']['url'] ?? 'https://www.youtube.com/@german.chanel';

$pageTitle = 'О проекте — ' . ($profile['name'] ?? 'Олег Герман');
$pageDescription = 'Олег Герман — инженер-разработчик. Разработки, оборудование и процесс в Telegram и на YouTube, собранные на одном сайте.';
$active = '/about.php';

require SRC_ROOT . '/templates/header.php';
?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow mono">О проекте</p>
        <h1><?= e($profile['name'] ?? 'Олег Герман') ?></h1>
        <p class="page-lead">
            Инженер-разработчик. Показываю разработки, оборудование и процесс:
            в Telegram — заметки и материалы, на YouTube — длинные видео и разборы.
        </p>
        <div class="page-meta mono">
            <span><?= e(number_format($subscribers, 0, '.', ' ')) ?> подписчиков в Telegram</span>
            <span class="dot-sep" aria-hidden="true">·</span>
            <span><?= e(count($longVideos)) ?> длинных видео</span>
            <span class="dot-sep" aria-hidden="true">·</span>
            <span><?= e(count($projectItems)) ?> работ в подборке</span>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container about-grid">
        <div class="about-copy">
            <h2>Показываю дело, а не обещания</h2>
            <p>
                Этот сайт собирает в одном месте то, что уже живёт в канале «Engineer»
                и на YouTube «Олег German»: разработки, оборудование, документацию,
                ремонт и полевые проверки. Без воды и маркетингового пафоса —
                только то, что можно проверить руками.
            </p>
            <p>
                Главная страница — живой поток: свежие новости из Telegram, длинные видео
                без Shorts и подборка работ. Подробные ленты лежат на отдельных страницах,
                а связаться проще всего через телеграм-группу.
            </p>
            <p>
                Технически сайт намеренно простой: PHP, JSON вместо базы данных
                и Python-скрипты синхронизации. Никаких API-ключей и лишних зависимостей —
                страницу можно собрать и перенести копированием папки.
            </p>

            <div class="hero-actions" style="margin-top: 24px;">
                <a class="btn btn-primary" href="/#feed">Смотреть поток</a>
                <a class="btn btn-ghost" href="/contacts.php">Контакты</a>
            </div>
        </div>

        <ul class="fact-list">
            <?php if ($avatar !== null): ?>
                <li>
                    <span class="fact-label mono">Фото</span>
                    <span class="fact-value">
                        <img src="<?= e($avatar) ?>" alt="<?= e($profile['name'] ?? 'Олег Герман') ?>" width="54" height="54" style="border-radius: 50%; vertical-align: middle; margin-right: 8px;">
                        <?= e($profile['name'] ?? 'Олег Герман') ?>
                    </span>
                </li>
            <?php endif; ?>
            <li>
                <span class="fact-label mono">Роль</span>
                <span class="fact-value"><?= e($profile['role'] ?? '') ?></span>
            </li>
            <li>
                <span class="fact-label mono">Канал</span>
                <span class="fact-value">Telegram «Engineer»</span>
            </li>
            <li>
                <span class="fact-label mono">Видео</span>
                <span class="fact-value">YouTube «Олег German»</span>
            </li>
            <li>
                <span class="fact-label mono">Тематика</span>
                <span class="fact-value">Разработки и оборудование</span>
            </li>
            <li>
                <span class="fact-label mono">Поток</span>
                <span class="fact-value">Новости · видео · работы</span>
            </li>
        </ul>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Где следить</p>
                <h2>Каналы</h2>
            </div>
        </div>

        <div class="grid grid-links">
            <a class="link-card" href="<?= e($telegramUrl) ?>" target="_blank" rel="noopener">
                <span class="link-badge badge-telegram"><?= social_icon('telegram') ?></span>
                <span class="link-card-body">
                    <span class="link-card-title">Telegram-канал</span>
                    <span class="link-card-sub">@engeneer_13 — новости и материалы</span>
                </span>
                <span class="link-arrow" aria-hidden="true">↗</span>
            </a>

            <a class="link-card" href="<?= e($linkById['telegram-group']['url'] ?? $telegramUrl) ?>" target="_blank" rel="noopener">
                <span class="link-badge badge-telegram"><?= social_icon('telegram') ?></span>
                <span class="link-card-body">
                    <span class="link-card-title">Телеграм-группа</span>
                    <span class="link-card-sub">Обсуждения и вопросы</span>
                </span>
                <span class="link-arrow" aria-hidden="true">↗</span>
            </a>

            <a class="link-card" href="<?= e($youtubeUrl) ?>" target="_blank" rel="noopener">
                <span class="link-badge badge-youtube"><?= social_icon('youtube') ?></span>
                <span class="link-card-body">
                    <span class="link-card-title">YouTube</span>
                    <span class="link-card-sub">Олег German — длинные видео</span>
                </span>
                <span class="link-arrow" aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
