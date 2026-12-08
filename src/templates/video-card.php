<?php
/** @var array $video */
?>
<article class="card video-card" data-reveal>
    <a class="video-media" href="<?= e($video['url'] ?? '#') ?>" target="_blank" rel="noopener">
        <?php if (!empty($video['thumbnail'])): ?>
            <img src="<?= e($video['thumbnail']) ?>" alt="" loading="lazy" decoding="async">
        <?php endif; ?>
        <span class="play-badge" aria-hidden="true">▶</span>
    </a>

    <div class="card-body">
        <div class="card-meta mono">
            <span class="video-label">YouTube</span>
            <time datetime="<?= e($video['date'] ?? '') ?>"><?= e(ru_date($video['date'] ?? '')) ?></time>
        </div>
        <h3 class="video-title">
            <a href="<?= e($video['url'] ?? '#') ?>" target="_blank" rel="noopener"><?= e($video['title'] ?? 'Без названия') ?></a>
        </h3>
    </div>
</article>
