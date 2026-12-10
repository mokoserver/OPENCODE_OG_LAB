<?php
/** @var string $paginationBase */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var string $paginationAnchor */
/** @var string $paginationParam */

if (($totalPages ?? 1) > 1):
    $makeUrl = static function (int $page) use ($paginationBase, $paginationAnchor, $paginationParam): string {
        $separator = str_contains($paginationBase, '?') ? '&' : '?';
        return $paginationBase . $separator . urlencode($paginationParam ?? 'page') . '=' . $page . ($paginationAnchor ?? '');
    };

    $pages = [];
    foreach (range(1, $totalPages) as $page) {
        if ($page === 1 || $page === $totalPages || abs($page - $currentPage) <= 1) {
            $pages[] = $page;
        }
    }
    $pages = array_values(array_unique($pages));
?>
    <nav class="pagination" aria-label="Страницы ленты">
        <?php if ($currentPage > 1): ?>
            <a class="pagination-arrow" href="<?= e($makeUrl($currentPage - 1)) ?>" aria-label="Предыдущая страница">←</a>
        <?php else: ?>
            <span class="pagination-arrow is-disabled" aria-hidden="true">←</span>
        <?php endif; ?>

        <?php $previous = 0; ?>
        <?php foreach ($pages as $page): ?>
            <?php if ($page - $previous > 1): ?>
                <span class="pagination-gap mono" aria-hidden="true">…</span>
            <?php endif; ?>
            <?php if ($page === $currentPage): ?>
                <span class="pagination-page is-current mono" aria-current="page"><?= (int) $page ?></span>
            <?php else: ?>
                <a class="pagination-page mono" href="<?= e($makeUrl($page)) ?>"><?= (int) $page ?></a>
            <?php endif; ?>
            <?php $previous = $page; ?>
        <?php endforeach; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a class="pagination-arrow" href="<?= e($makeUrl($currentPage + 1)) ?>" aria-label="Следующая страница">→</a>
        <?php else: ?>
            <span class="pagination-arrow is-disabled" aria-hidden="true">→</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
