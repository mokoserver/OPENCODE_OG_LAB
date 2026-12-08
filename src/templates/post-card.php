<?php
/** @var array $post */
$full = $full ?? false;
$text = $post['text'] ?? '';
$photos = $post['photos'] ?? [];
$documents = $post['documents'] ?? [];
$photoCount = count($photos);
$hasVideo = !empty($post['has_video']);
?>
<article class="card post-card" data-reveal>
    <a class="post-media" href="<?= e($post['url'] ?? '#') ?>" target="_blank" rel="noopener" aria-label="Открыть пост в Telegram">
        <?php if ($photoCount > 0): ?>
            <img src="<?= e($photos[0]) ?>" alt="" loading="lazy" decoding="async">
        <?php elseif (!empty($documents)): ?>
            <?php
            $document = $documents[0];
            $extension = strtoupper(pathinfo((string) ($document['title'] ?? ''), PATHINFO_EXTENSION));
            $extension = $extension !== '' ? $extension : 'FILE';
            ?>
            <span class="doc-placeholder">
                <span class="doc-badge mono"><?= e($extension) ?></span>
                <span class="doc-name"><?= e($document['title'] ?? 'Файл') ?></span>
                <?php if (!empty($document['extra'])): ?>
                    <span class="doc-size mono"><?= e($document['extra']) ?></span>
                <?php endif; ?>
                <?php if (count($documents) > 1): ?>
                    <span class="doc-size mono">+ ещё <?= (int) (count($documents) - 1) ?></span>
                <?php endif; ?>
            </span>
        <?php elseif ($hasVideo): ?>
            <span class="media-placeholder">Видео в Telegram</span>
        <?php else: ?>
            <span class="media-placeholder">Заметка</span>
        <?php endif; ?>

        <?php if ($photoCount > 1): ?>
            <span class="photo-count mono"><?= (int) $photoCount ?> фото</span>
        <?php endif; ?>

        <?php if ($hasVideo): ?>
            <span class="play-badge" aria-hidden="true">▶</span>
        <?php endif; ?>
    </a>

    <div class="card-body">
        <div class="card-meta mono">
            <time datetime="<?= e($post['date'] ?? '') ?>"><?= e(ru_date($post['date'] ?? '')) ?></time>
            <?php if (!empty($post['views']) && $post['views'] !== '0'): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span><?= e($post['views']) ?> просм.</span>
            <?php endif; ?>
        </div>

        <?php if ($text !== ''): ?>
            <p class="card-text"><?= nl2br(e($full ? $text : short_text($text, 320))) ?></p>
        <?php elseif (!$full): ?>
            <p class="card-text card-text--muted">Пост с медиаматериалами — смотреть в Telegram.</p>
        <?php endif; ?>

        <a class="card-link" href="<?= e($post['url'] ?? '#') ?>" target="_blank" rel="noopener">
            Открыть в Telegram <span aria-hidden="true">→</span>
        </a>
    </div>
</article>
