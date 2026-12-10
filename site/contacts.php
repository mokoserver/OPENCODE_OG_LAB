<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$site = data_load('site');
$profile = data_load('profile');
$links = data_load('links');
$posts = data_load('posts');

$siteLinks = visible_links($links);
$avatar = avatar_path($profile['avatar'] ?? null);

$pageTitle = 'Контакты — ' . ($profile['name'] ?? 'Олег Герман');
$pageDescription = 'Как связаться с Олегом Германом: Telegram-канал, телеграм-группа и YouTube.';
$active = '/contacts.php';
$extraCss = ['/assets/css/contacts.css'];
$extraJs = ['/assets/js/contacts.js'];

require SRC_ROOT . '/templates/header.php';
?>

<section class="page-head contacts-head">
    <div class="container contacts-head-grid">
        <div>
            <p class="eyebrow mono">Контакты</p>
            <h1>Связаться</h1>
            <p class="page-lead">
                Быстрее всего — Telegram-группа: вопросы, обсуждения и материалы.
                Канал — для новостей, YouTube — для длинных видео и разборов.
            </p>
        </div>

        <aside class="contact-person">
            <?php if ($avatar !== null): ?>
                <img src="<?= e($avatar) ?>" alt="" width="88" height="88">
            <?php else: ?>
                <span class="contact-avatar-fallback"><?= e(initials($profile['name'] ?? 'Олег Герман')) ?></span>
            <?php endif; ?>
            <div>
                <strong><?= e($profile['name'] ?? 'Олег Герман') ?></strong>
                <span><?= e($profile['role'] ?? '') ?></span>
                <span class="mono contact-handle">@engeneer_13</span>
            </div>
        </aside>
    </div>
</section>

<section class="section section-tight contacts-section">
    <div class="container">
        <div class="contacts-grid">
            <?php foreach ($siteLinks as $link): ?>
                <?php $icon = social_icon($link['accent'] ?? ''); ?>
                <article class="contact-card">
                    <a class="contact-card-main" href="<?= e($link['url'] ?? '#') ?>" target="_blank" rel="noopener">
                        <span class="contact-icon badge-<?= e($link['accent'] ?? 'default') ?>">
                            <?php if ($icon !== ''): ?>
                                <?= $icon ?>
                            <?php else: ?>
                                <?= e($link['badge'] ?? '') ?>
                            <?php endif; ?>
                        </span>
                        <span>
                            <strong><?= e($link['title'] ?? '') ?></strong>
                            <span><?= e($link['subtitle'] ?? '') ?></span>
                        </span>
                        <span class="contact-arrow" aria-hidden="true">↗</span>
                    </a>
                    <?php if (!empty($link['url'])): ?>
                        <button class="contact-copy mono" type="button" data-copy="<?= e($link['url']) ?>">
                            Копировать ссылку
                        </button>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="contacts-notes">
            <div class="contact-note">
                <p class="mono">01</p>
                <h2>Вопрос по разработке</h2>
                <p>Пишите в телеграм-группу: там контекст канала, файлы и обсуждения.</p>
            </div>
            <div class="contact-note">
                <p class="mono">02</p>
                <h2>Видео и разборы</h2>
                <p>Длинные ролики — на YouTube. Shorts в ленту сайта не попадают.</p>
            </div>
            <div class="contact-note">
                <p class="mono">03</p>
                <h2>Свежие материалы</h2>
                <p>Новости, фото и документы — в Telegram-канале «Engineer».</p>
            </div>
        </div>
    </div>
</section>

<div class="bb-toast" role="status" aria-live="polite"></div>

<?php require SRC_ROOT . '/templates/footer.php'; ?>
