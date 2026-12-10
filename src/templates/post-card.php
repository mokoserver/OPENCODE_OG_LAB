<?php
/** @var array $post */
$text = $post['text'] ?? '';
$photos = $post['photos'] ?? [];
$documents = $post['documents'] ?? [];
$photoCount = count($photos);
$hasVideo = !empty($post['has_video']);
?>
<article class="tg-post load-more-item">
    <header class="tg-post-head">
        <img class="tg-post-avatar" src="/assets/img/logo-96.png" alt="" width="44" height="44">
        <div class="tg-post-author">
            <strong>Engineer</strong>
            <span class="mono">@engeneer_13</span>
        </div>
        <time class="tg-post-time mono" datetime="<?= e($post['date'] ?? '') ?>">
            <?= e(ru_date($post['date'] ?? '')) ?>
        </time>
    </header>

    <?php if ($text !== ''): ?>
        <p class="tg-post-text"><?= nl2br(e($text)) ?></p>
    <?php endif; ?>

    <?php if (!empty($documents)): ?>
        <div class="tg-post-docs">
            <?php foreach ($documents as $document): ?>
                <?php
                $extension = strtoupper(pathinfo((string) ($document['title'] ?? ''), PATHINFO_EXTENSION));
                $extension = $extension !== '' ? $extension : 'FILE';
                ?>
                <a class="tg-doc" href="<?= e($post['url'] ?? '#') ?>" target="_blank" rel="noopener">
                    <span class="tg-doc-badge mono"><?= e($extension) ?></span>
                    <span class="tg-doc-body">
                        <span class="tg-doc-name"><?= e($document['title'] ?? 'Файл') ?></span>
                        <?php if (!empty($document['extra'])): ?>
                            <span class="tg-doc-extra mono"><?= e($document['extra']) ?></span>
                        <?php endif; ?>
                    </span>
                    <span class="tg-doc-arrow" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($photoCount > 0): ?>
        <div class="tg-gallery tg-gallery--<?= min($photoCount, 4) ?>">
            <?php foreach ($photos as $index => $photo): ?>
                <a
                    class="tg-gallery-item<?= $index === 3 && $photoCount > 4 ? ' tg-gallery-item--more' : '' ?>"
                    href="<?= e($post['url'] ?? '#') ?>"
                    target="_blank"
                    rel="noopener"
                    aria-label="Открыть пост в Telegram"
                >
                    <img src="<?= e($photo) ?>" alt="<?= e(short_text($text !== '' ? $text : 'Фото из Telegram-канала Engineer', 90)) ?>" loading="lazy" decoding="async" referrerpolicy="no-referrer">
                    <?php if ($index === 0 && $hasVideo): ?>
                        <span class="play-badge" aria-hidden="true">▶</span>
                    <?php endif; ?>
                    <?php if ($index === 3 && $photoCount > 4): ?>
                        <span class="tg-gallery-more mono">+<?= (int) ($photoCount - 4) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php elseif ($hasVideo): ?>
        <a class="tg-video-placeholder" href="<?= e($post['url'] ?? '#') ?>" target="_blank" rel="noopener">
            <span class="play-badge" aria-hidden="true">▶</span>
            <span>Видео в Telegram</span>
        </a>
    <?php elseif ($text === ''): ?>
        <p class="tg-post-text tg-post-text--muted">Пост из канала — смотрите оригинал в Telegram.</p>
    <?php endif; ?>

    <footer class="tg-post-foot mono">
        <?php if (!empty($post['views']) && $post['views'] !== '0'): ?>
            <span><?= e($post['views']) ?> просмотров</span>
        <?php endif; ?>
        <a href="<?= e($post['url'] ?? '#') ?>" target="_blank" rel="noopener">
            Открыть в Telegram <span aria-hidden="true">↗</span>
        </a>
    </footer>
</article>
