<?php
/** @var array $site */
/** @var array $profile */
/** @var array $links */
?>
</main>

<footer class="site-footer" id="contacts">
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
            <p class="footer-note"><?= e($site['footer_note'] ?? '') ?></p>
        </div>

        <nav class="footer-nav" aria-label="Навигация в подвале">
            <?php foreach ($site['nav'] ?? [] as $item): ?>
                <a href="<?= e($item['href'] ?? '/') ?>"><?= e($item['title'] ?? '') ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="footer-links">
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
                    <?= e($link['title'] ?? '') ?>
                </a>
            <?php endforeach; ?>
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
