<?php
/** @var array $video */
$duration = $video['duration'] ?? '';
$publishedText = $video['published_text'] ?? '';
$views = $video['views'] ?? '';
?>
<article class="card video-card load-more-item" data-reveal>
    <a class="video-media" href="<?= e($video['url'] ?? '#') ?>" target="_blank" rel="noopener">
        <?php if (!empty($video['thumbnail'])): ?>
            <img src="<?= e($video['thumbnail']) ?>" alt="<?= e($video['title'] ?? 'Видео Олега Германа') ?>" loading="lazy" decoding="async">
        <?php endif; ?>
        <span class="play-badge" aria-hidden="true">▶</span>
        <?php if ($duration !== ''): ?>
            <span class="video-duration mono"><?= e($duration) ?></span>
        <?php endif; ?>
    </a>

    <div class="card-body">
        <div class="card-meta mono">
            <span class="video-label">YouTube</span>
            <?php if (!empty($video['date'])): ?>
                <time datetime="<?= e($video['date']) ?>"><?= e(ru_date($video['date'])) ?></time>
            <?php elseif ($publishedText !== ''): ?>
                <span><?= e($publishedText) ?></span>
            <?php endif; ?>
            <?php if ($views !== ''): ?>
                <span class="dot-sep" aria-hidden="true">·</span>
                <span><?= e($views) ?></span>
            <?php endif; ?>
        </div>
        <h3 class="video-title">
            <a href="<?= e($video['url'] ?? '#') ?>" target="_blank" rel="noopener"><?= e($video['title'] ?? 'Без названия') ?></a>
        </h3>
        <?php if (!empty($video['description'])): ?>
            <p class="video-desc"><?= e(short_text((string) $video['description'], 210)) ?></p>
        <?php endif; ?>
        <a class="card-link" href="<?= e($video['url'] ?? '#') ?>" target="_blank" rel="noopener">
            Смотреть на YouTube <span aria-hidden="true">↗</span>
        </a>
    </div>
</article>
