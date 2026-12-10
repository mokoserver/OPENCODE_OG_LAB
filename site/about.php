<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');

$longVideos = long_videos($videos['items'] ?? []);
$postItems = $posts['items'] ?? [];
$avatar = avatar_path($profile['avatar'] ?? null);

$linkById = [];
foreach ($links['items'] ?? [] as $item) {
    $linkById[$item['id'] ?? ''] = $item;
}

$telegramUrl = $linkById['telegram']['url'] ?? 'https://t.me/engeneer_13';
$youtubeUrl = $linkById['youtube']['url'] ?? 'https://www.youtube.com/@german.chanel';

// Свежие фото из ленты канала — для мультимедиа-блока.
$gallery = [];
foreach ($postItems as $post) {
    foreach ($post['photos'] ?? [] as $photo) {
        $gallery[] = ['src' => $photo, 'url' => $post['url'] ?? $telegramUrl];
        if (count($gallery) >= 6) {
            break 2;
        }
    }
}

$pageTitle = 'О проекте — ' . ($profile['name'] ?? 'Олег Герман');
$pageDescription = 'Личный блог инженера Олега Германа: разработки, оборудование, ремонт и измерения — в Telegram и на YouTube.';
$active = '/about.php';
$extraCss = ['/assets/css/about.css'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="page-head about-head">
    <div class="container">
        <p class="eyebrow mono">О проекте</p>
        <h1>Личный блог инженера</h1>
        <p class="page-lead">
            Здесь я показываю свою работу так, как она есть: платы, приборы, ремонт
            и полевые испытания. Без презентаций и рекламных обещаний.
        </p>
    </div>
</section>

<section class="section section-tight">
    <div class="container about-story">
        <div class="about-story-text">
            <h2>Привет! Меня зовут Олег</h2>
            <p>
                Я инженер-разработчик, и этот сайт — мой личный блог. В Telegram-канале
                «Engineer» я делюсь разработками и оборудованием: фото с рабочего стола,
                схемы, документация и материалы, которые обычно остаются «за кадром».
                На YouTube-канале «Олег German» выходят длинные видео — разборы,
                ремонт и измерения показываю целиком, с ошибками и переделками.
            </p>
            <p>
                Темы канала самые разные: навигация и GPS на кораблях серии s70/80,
                блоки питания Б5-43А и их пульсации, модули Tektronix 7000-й серии,
                векторный анализатор NanoVNA, SDR-приёмники и ремонт частотомера.
                Если тема отзывается — заходите на каналы: в телеграм-группе можно
                задать вопрос, а в канале лежат все материалы и документы.
            </p>
            <p>
                Сайт собирает всё в одном месте: свежие записи из Telegram, длинные видео
                без Shorts и подборку работ. Контент подтягивается автоматически,
                поэтому здесь всегда то, что вышло последним.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e($telegramUrl) ?>" target="_blank" rel="noopener">
                    Telegram-канал
                </a>
                <a class="btn btn-ghost" href="<?= e($linkById['telegram-group']['url'] ?? $telegramUrl) ?>" target="_blank" rel="noopener">
                    Телеграм-группа
                </a>
                <a class="btn btn-ghost" href="<?= e($youtubeUrl) ?>" target="_blank" rel="noopener">
                    YouTube
                </a>
            </div>
        </div>

        <figure class="about-portrait">
            <?php if ($avatar !== null): ?>
                <img src="<?= e($avatar) ?>" alt="<?= e($profile['name'] ?? 'Олег Герман') ?>" width="520" height="520">
            <?php else: ?>
                <span class="about-portrait-fallback"><?= e(initials($profile['name'] ?? 'Олег Герман')) ?></span>
            <?php endif; ?>
            <figcaption class="mono">Олег Герман · @engeneer_13</figcaption>
        </figure>
    </div>
</section>

<?php if (!empty($gallery)): ?>
<section class="section section-tight">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Фото</p>
                <h2>С рабочего стола</h2>
            </div>
            <a class="section-link" href="/blog.php">Все записи <span aria-hidden="true">→</span></a>
        </div>

        <div class="about-gallery">
            <?php foreach ($gallery as $item): ?>
                <a class="about-gallery-item" href="<?= e($item['url']) ?>" target="_blank" rel="noopener" aria-label="Открыть пост в Telegram">
                    <img src="<?= e($item['src']) ?>" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($longVideos)): ?>
<section class="section section-tight">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Видео</p>
                <h2>Свежие разборы</h2>
            </div>
            <a class="section-link" href="/video.php">Все видео <span aria-hidden="true">→</span></a>
        </div>

        <div class="grid grid-videos about-videos">
            <?php foreach (array_slice($longVideos, 0, 3) as $video): ?>
                <?php require SRC_ROOT . '/templates/video-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-tight about-channels">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Где следить</p>
                <h2>Каналы и группа</h2>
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
