<?php
/** @var array $site */
/** @var array $profile */
/** @var array $links */
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-about">
            <div class="footer-brand">
                <span class="brand-mark" aria-hidden="true">
                    <img src="/assets/img/logo-96.png" alt="" width="42" height="42">
                </span>
                <div>
                    <div class="footer-name"><?= e($profile['name'] ?? 'Олег Герман') ?></div>
                    <div class="footer-role"><?= e($profile['role'] ?? '') ?></div>
                </div>
            </div>
            <p class="footer-note"><?= e($site['description'] ?? $site['footer_note'] ?? '') ?></p>
            <p class="footer-note footer-note--muted"><?= e($site['footer_note'] ?? '') ?></p>
        </div>

        <nav class="footer-col" aria-label="Навигация в подвале">
            <p class="footer-col-title mono">Навигация</p>
            <?php foreach ($site['nav'] ?? [] as $item): ?>
                <a href="<?= e($item['href'] ?? '/') ?>"><?= e($item['title'] ?? '') ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="footer-col">
            <p class="footer-col-title mono">Каналы</p>
            <?php foreach (visible_links($links) as $link): ?>
                <?php $icon = social_icon($link['accent'] ?? ''); ?>
                <a class="footer-link" href="<?= e($link['url'] ?? '#') ?>" target="_blank" rel="noopener">
                    <span class="link-badge badge-<?= e($link['accent'] ?? 'default') ?>">
                        <?php if ($icon !== ''): ?>
                            <?= $icon ?>
                        <?php else: ?>
                            <?= e($link['badge'] ?? '') ?>
                        <?php endif; ?>
                    </span>
                    <span>
                        <?= e($link['title'] ?? '') ?>
                        <?php if (!empty($link['subtitle'])): ?>
                            <span class="footer-link-sub"><?= e($link['subtitle']) ?></span>
                        <?php endif; ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="footer-col">
            <p class="footer-col-title mono">Сервис</p>
            <a href="/contacts.php">Контакты</a>
            <a href="/blog.php">Все новости</a>
            <a href="/video.php">Все видео</a>
            <a href="/brandbook.php">Брендбук</a>
        </div>
    </div>

    <div class="container footer-meta">
        <span>© <?= date('Y') ?> <?= e($profile['name'] ?? 'Олег Герман') ?></span>
        <div class="footer-meta-right">
            <a class="footer-brandbook" href="/brandbook.php">Брендбук</a>
            <?php if (!empty($posts['updated'])): ?>
                <span class="mono">Лента обновлена: <?= e(ru_date($posts['updated'])) ?></span>
            <?php endif; ?>
        </div>
    </div>
</footer>

<script src="<?= e(asset_url('/assets/js/main.js')) ?>" defer></script>
<?php foreach (($extraJs ?? []) as $jsSrc): ?>
<script src="<?= e(asset_url($jsSrc)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
