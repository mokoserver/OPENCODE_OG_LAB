<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');
$videos = data_load('videos');
$projects = data_load('projects');

$postItems = $posts['items'] ?? [];
$videoItems = $videos['items'] ?? [];
$projectItems = $projects['items'] ?? [];
$siteLinks = visible_links($links);

$linkById = [];
foreach ($links['items'] ?? [] as $item) {
    $linkById[$item['id'] ?? ''] = $item;
}

$subscribers = (int) ($profile['stats']['subscribers'] ?? 0);
$avatar = avatar_path($profile['avatar'] ?? null);

$pageTitle = $site['title'] ?? 'Олег Герман — инженер-разработчик';
$pageDescription = $site['description'] ?? '';
$active = '/';
$extraCss = ['/assets/css/projects.css'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow mono">Инженер · разработки · оборудование</p>
            <h1 class="hero-title"><?= e($profile['name'] ?? 'Олег Герман') ?></h1>
            <p class="hero-tagline"><?= e($profile['tagline'] ?? '') ?></p>
            <p class="hero-bio"><?= e($profile['bio'] ?? '') ?></p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="/video.php">Смотреть видео</a>
                <a class="btn btn-ghost" href="<?= e($linkById['telegram']['url'] ?? 'https://t.me/engeneer_13') ?>" target="_blank" rel="noopener">
                    Telegram-канал
                </a>
            </div>

            <dl class="stats">
                <div class="stat">
                    <dt>Подписчики</dt>
                    <dd><?= e(number_format($subscribers, 0, '.', ' ')) ?></dd>
                </div>
                <div class="stat">
                    <dt>Видео</dt>
                    <dd><?= e(number_format(count($videoItems), 0, '.', ' ')) ?></dd>
                </div>
                <div class="stat">
                    <dt>Постов в ленте</dt>
                    <dd><?= e(number_format(count($postItems), 0, '.', ' ')) ?></dd>
                </div>
            </dl>
        </div>

        <aside class="hero-aside" aria-hidden="true">
            <div class="avatar-card">
                <?php if ($avatar !== null): ?>
                    <img class="avatar" src="<?= e($avatar) ?>" alt="<?= e($profile['name'] ?? 'Олег Герман') ?>" width="320" height="320">
                <?php else: ?>
                    <div class="avatar avatar-fallback"><?= e(initials($profile['name'] ?? 'Олег Герман')) ?></div>
                <?php endif; ?>
                <div class="avatar-caption mono">
                    <span class="pulse" aria-hidden="true"></span>
                    @engeneer_13
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="section" id="about">
    <div class="container about-grid">
        <div class="about-copy">
            <p class="eyebrow mono">О проекте</p>
            <h2>Инженерия, которую видно</h2>
            <p>
                Здесь собраны разработки, оборудование и материалы, которые Олег показывает
                в Telegram и на YouTube. Сайт — точка входа: свежие посты, видео и все способы связи.
            </p>
            <p>
                Без баз данных и лишних зависимостей: контент обновляется скриптом,
                страницы собираются на PHP, данные лежат в обычных JSON-файлах.
            </p>
        </div>

        <ul class="fact-list">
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
                <span class="fact-label mono">Связь</span>
                <span class="fact-value">Чат и форум в Telegram</span>
            </li>
        </ul>
    </div>
</section>

<?php if (!empty($projectItems)): ?>
<section class="section" id="works">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Портфолио</p>
                <h2>Работы</h2>
            </div>
            <a class="section-link" href="/projects.php">Все работы <span aria-hidden="true">→</span></a>
        </div>

        <div class="pr-grid pr-grid--home">
            <?php foreach (array_slice($projectItems, 0, 4) as $i => $item): ?>
                <?php $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?>
                <a class="pr-card pr-card--compact" href="<?= e($item['url'] ?? '#') ?>" target="_blank" rel="noopener">
                    <div class="pr-card-media<?= empty($item['cover']) ? ' is-empty' : '' ?>">
                        <?php if (!empty($item['cover'])): ?>
                            <img src="<?= e($item['cover']) ?>" alt="" loading="lazy" decoding="async">
                        <?php else: ?>
                            <img src="/assets/img/logo-96.png" alt="" width="72" height="72">
                        <?php endif; ?>
                        <span class="pr-card-num mono"><?= $num ?></span>
                        <span class="pr-card-arrow" aria-hidden="true">↗</span>
                    </div>
                    <div class="pr-card-body">
                        <p class="pr-card-meta mono"><?= e($item['category'] ?? '') ?> · <?= e($item['year'] ?? '') ?></p>
                        <h3><?= e($item['title'] ?? '') ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="blog">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Telegram</p>
                <h2>Свежее в канале</h2>
            </div>
            <?php if (!empty($postItems)): ?>
                <a class="section-link" href="/blog.php">Все посты <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </div>

        <?php if (!empty($postItems)): ?>
            <div class="grid grid-posts">
                <?php foreach (array_slice($postItems, 0, 6) as $post): ?>
                    <?php require SRC_ROOT . '/templates/post-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Лента пока пуста. Запустите <code>python scripts/build.py</code>.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="video">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">YouTube</p>
                <h2>Последние видео</h2>
            </div>
            <?php if (!empty($videoItems)): ?>
                <a class="section-link" href="/video.php">Все видео <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </div>

        <?php if (!empty($videoItems)): ?>
            <div class="grid grid-videos">
                <?php foreach (array_slice($videoItems, 0, 4) as $video): ?>
                    <?php require SRC_ROOT . '/templates/video-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Видео пока не загружены. Запустите <code>python scripts/build.py</code>.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section" id="link-list">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="eyebrow mono">Связь</p>
                <h2>Где меня найти</h2>
            </div>
        </div>

        <div class="grid grid-links">
            <?php foreach ($siteLinks as $link): ?>
                <a class="link-card" href="<?= e($link['url'] ?? '#') ?>" target="_blank" rel="noopener">
                    <span class="link-badge badge-<?= e($link['accent'] ?? 'default') ?>"><?= e($link['badge'] ?? '') ?></span>
                    <span class="link-card-body">
                        <span class="link-card-title"><?= e($link['title'] ?? '') ?></span>
                        <span class="link-card-sub"><?= e($link['subtitle'] ?? '') ?></span>
                    </span>
                    <span class="link-arrow" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
